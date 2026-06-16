<?php 
require_once 'header.php'; 
if(!isset($_SESSION['client_id'])) { header("Location: login.php"); exit; }

$id = $_SESSION['client_id'];
$client = $conn->query("SELECT * FROM клиенты WHERE id = $id")->fetch_assoc();

$message = '';
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])){
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    if(empty($name) || empty($surname) || empty($email)){
        $error = "Заполните обязательные поля!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Некорректный E-mail!";
    } else {
        $stmt = $conn->prepare("UPDATE клиенты SET имя = ?, фамилия = ?, email = ?, телефон = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $surname, $email, $phone, $id);
        if($stmt->execute()){
            $message = "✅ Данные обновлены!";
            $client = $conn->query("SELECT * FROM клиенты WHERE id = $id")->fetch_assoc();
            $_SESSION['client_name'] = $name;
        } else {
            $error = "Ошибка: " . $conn->error;
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])){
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($old_password) || empty($new_password) || empty($confirm_password)){
        $error = "Заполните все поля!";
    } elseif($new_password !== $confirm_password){
        $error = "Новые пароли не совпадают!";
    } elseif(!password_verify($old_password, $client['пароль'])){
        $error = "Неверный текущий пароль!";
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE клиенты SET пароль = ? WHERE id = ?");
        $stmt->bind_param("si", $new_hash, $id);
        if($stmt->execute()){
            $message = "✅ Пароль успешно изменён!";
        } else {
            $error = "Ошибка: " . $conn->error;
        }
    }
}
?>

<style>
    .profile-container { max-width: 800px; margin: 0 auto; padding: 20px; }
    .profile-title { color: #2c3e50; margin-bottom: 20px; }

    .profile-card {
        background: #f5f5f5;
        padding: 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
        margin-bottom: 25px;
    }
    .profile-card h3 {
        color: #2c3e50;
        margin: 0 0 15px 0;
        font-size: 1.3em;
    }
    .info-row {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: #666;
        font-weight: 500;
    }
    .info-value {
        color: #2c3e50;
        font-weight: bold;
        float: right;
    }
    .btn-edit {
        background: #4ca1af;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 3px;
        cursor: pointer;
        font-weight: bold;
        margin-top: 15px;
    }
    .btn-edit:hover {
        background: #3d8b99;
    }
    
    .edit-forms {
        display: none;
        margin-bottom: 25px;
    }
    .edit-forms.active {
        display: block;
    }
    .form-section {
        background: #f5f5f5;
        padding: 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
        margin-bottom: 15px;
    }
    .form-section h3 {
        color: #2c3e50;
        margin: 0 0 15px 0;
        font-size: 1.3em;
    }
    .form-group {
        margin-bottom: 12px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #2c3e50;
        font-weight: 500;
    }
    .form-group input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 3px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .form-group input:focus {
        outline: none;
        border-color: #4ca1af;
    }
    .btn-save {
        background: #4ca1af;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 3px;
        cursor: pointer;
        font-weight: bold;
        margin-right: 10px;
    }
    .btn-save:hover {
        background: #3d8b99;
    }
    .btn-cancel {
        background: #95a5a6;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 3px;
        cursor: pointer;
        font-weight: bold;
    }
    .btn-cancel:hover {
        background: #7f8c8d;
    }
    
    .message {
        padding: 10px 15px;
        border-radius: 3px;
        margin-bottom: 15px;
        text-align: center;
    }
    .message.success {
        background: #d4edda;
        color: #155724;
    }
    .message.error {
        background: #f8d7da;
        color: #721c24;
    }
    
    .orders-section {
        margin-top: 25px;
    }
    .orders-section h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }
    .order-card {
        border: 1px solid #ddd;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
        background: #fafafa;
    }
    .order-card h4 {
        color: #2c3e50;
        margin: 0 0 10px 0;
    }
    .order-items {
        background: #f5f5f5;
        padding: 10px;
        margin: 10px 0;
        border-radius: 3px;
    }
    .order-items p {
        margin: 5px 0;
        font-size: 14px;
    }
</style>

<div class="profile-container">
    <h2 class="profile-title"> Личный кабинет</h2>
    
    <?php if($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="profile-card">
        <h3>Данные профиля</h3>
        <div class="info-row">
            <span class="info-label">ФИО:</span>
            <span class="info-value"><?= htmlspecialchars($client['фамилия'] . ' ' . $client['имя']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">E-mail:</span>
            <span class="info-value"><?= htmlspecialchars($client['email']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Телефон:</span>
            <span class="info-value"><?= htmlspecialchars($client['телефон'] ?? 'Не указан') ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Дата регистрации:</span>
            <span class="info-value"><?= $client['дата_регистрации'] ?></span>
        </div>
        
        <button type="button" class="btn-edit" onclick="toggleEdit()">✎ Редактировать</button>
    </div>
    
    <div class="edit-forms" id="editForms">
        <div class="form-section">
            <h3>📝 Изменить данные</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Фамилия *</label>
                    <input type="text" name="surname" value="<?= htmlspecialchars($client['фамилия']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Имя *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($client['имя']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>E-mail *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($client['телефон']) ?>">
                </div>
                
                <button type="submit" name="update_profile" class="btn-save">💾 Сохранить</button>
                <button type="button" class="btn-cancel" onclick="toggleEdit()">✕ Отмена</button>
            </form>
        </div>
        
        <div class="form-section">
            <h3>Смена пароля</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Текущий пароль *</label>
                    <input type="password" name="old_password" placeholder="Введите текущий пароль" required>
                </div>
                
                <div class="form-group">
                    <label>Новый пароль *</label>
                    <input type="password" name="new_password" placeholder="Придумайте новый пароль" required>
                </div>
                
                <div class="form-group">
                    <label>Подтвердите пароль *</label>
                    <input type="password" name="confirm_password" placeholder="Повторите новый пароль" required>
                </div>
                
                <button type="submit" name="change_password" class="btn-save">🔑 Изменить пароль</button>
                <button type="button" class="btn-cancel" onclick="toggleEdit()">✕ Отмена</button>
            </form>
        </div>
    </div>
    
    <div class="orders-section">
        <h3>📋 Мои заказы</h3>
        <?php
        $orders = $conn->query("SELECT * FROM заказы WHERE клиент_id = $id ORDER BY id DESC");
        if($orders->num_rows > 0){
            while($o = $orders->fetch_assoc()){
                echo "<div class='order-card'>";
                echo "<h4>Заказ №{$o['id']} от {$o['дата_заказа']}</h4>";
                echo "<p><strong>Статус:</strong> {$o['статус']}</p>";
                echo "<p><strong>Сумма:</strong> {$o['общая_сумма']} руб.</p>";
                
                echo "<div class='order-items'>";
                echo "<strong>Состав:</strong><br>";
                $items = $conn->query("SELECT состав_заказа.*, услуги.название, ткани.название as ткань, ткани.цвет 
                                       FROM состав_заказа 
                                       JOIN услуги ON состав_заказа.услуга_id = услуги.id 
                                       LEFT JOIN ткани ON состав_заказа.ткань_id = ткани.id 
                                       WHERE заказ_id = {$o['id']}");
                while($i = $items->fetch_assoc()){
                    $ткань = $i['ткань'] ? "{$i['ткань']} ({$i['цвет']})" : "Не выбрана";
                    echo "<p>• {$i['название']} × {$i['количество']} шт. | Ткань: $ткань</p>";
                }
                echo "</div>";
                
                if($o['комментарий']){
                    echo "<p><strong>Комментарий:</strong> " . htmlspecialchars($o['комментарий']) . "</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<p>Заказов пока нет</p>";
        }
        ?>
    </div>
</div>

<script>
    function toggleEdit() {
        const forms = document.getElementById('editForms');
        const card = document.querySelector('.profile-card');
        
        if(forms.classList.contains('active')) {
            forms.classList.remove('active');
            card.style.display = 'block';
        } else {
            forms.classList.add('active');
            card.style.display = 'none';
        }
    }
</script>

<?php require_once 'footer.php'; ?>