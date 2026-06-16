<?php require_once 'header.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if(empty($login) || empty($password)){
        echo "<div class='error-message'>Заполните все поля!</div>";
    } else {
        $stmt = $conn->prepare("SELECT id, пароль, имя FROM клиенты WHERE логин = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($row = $result->fetch_assoc()){
            if(password_verify($password, $row['пароль'])){
                $_SESSION['client_id'] = $row['id'];
                $_SESSION['client_name'] = $row['имя'];
                $_SESSION['client_login'] = $login;
                header("Location: profile.php");
                exit;
            } else {
                echo "<div class='error-message'>Неверный пароль!</div>";
            }
        } else {
            echo "<div class='error-message'>Пользователь не найден!</div>";
        }
    }
}
?>

<style>
    .auth-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 60vh;
        padding: 20px;
    }
    .auth-box {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 450px;
        border-top: 4px solid #25d6ad;
    }
    .auth-box h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
        font-size: 1.8em;
    }
    .auth-form .form-group {
        margin-bottom: 20px;
    }
    .auth-form label {
        display: block;
        margin-bottom: 8px;
        color: #2c3e50;
        font-weight: 500;
    }
    .auth-form input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }
    .auth-form input:focus {
        outline: none;
        border-color: #4ca1af;
    }
    .btn-auth {
        width: 100%;
        padding: 14px;
        background: #25d6ad;
        color: #2c3e50;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }
    .btn-auth:hover {
        background: #a0fbea;
    }
    .auth-links {
        text-align: center;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .auth-links a {
        color: #4ca1af;
        text-decoration: none;
        font-weight: bold;
    }
    .auth-links a:hover {
        text-decoration: underline;
    }
    .error-message {
        background: #ffe6e6;
        color: #c0392b;
        padding: 12px 20px;
        border-radius: 5px;
        margin: 15px 20px;
        border-left: 4px solid #c0392b;
    }
    .success-message {
        background: #e6ffe6;
        color: #27ae60;
        padding: 12px 20px;
        border-radius: 5px;
        margin: 15px 20px;
        border-left: 4px solid #27ae60;
    }
</style>

<div class="auth-container">
    <div class="auth-box">
        <h2>Вход в кабинет</h2>
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" placeholder="Введите ваш логин" required>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" placeholder="Введите ваш пароль" required>
            </div>
            
            <button type="submit" class="btn-auth">Войти</button>
        </form>
        
        <div class="auth-links">
            <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>