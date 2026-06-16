<?php require_once 'header.php'; 

$message_sent = false;
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    if(empty($name) || empty($email) || empty($message)){
        $error = "Заполните обязательные поля!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Некорректный E-mail!";
    } else {

        $to = "atelle@example.ru"; 
        $subject = "Сообщение с сайта Ателье от $name";
        $body = "Имя: $name\n";
        $body .= "Email: $email\n";
        $body .= "Сообщение:\n$message";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        if(mail($to, $subject, $body, $headers)){
            $message_sent = true;
        } else {
            $error = "Ошибка отправки. Попробуйте позже.";
        }
    }
}
?>

<style>
    .contacts-container {
        max-width: 900px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .contacts-title {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 30px;
    }
    .contacts-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    .contact-info, .contact-form {
        background: #f9f9f9;
        padding: 25px;
        border-radius: 5px;
        border: 1px solid #ddd;
    }
    .contact-info h3, .contact-form h3 {
        color: #2c3e50;
        margin-top: 0;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #4ca1af;
    }
    .info-item {
        margin: 15px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .info-item span {
        color: #666;
        font-size: 15px;
    }
    .info-item strong {
        color: #2c3e50;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #2c3e50;
        font-weight: 500;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 3px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .form-group textarea {
        resize: vertical;
        min-height: 120px;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #4ca1af;
    }
    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #25d6ad;
        color: #2c3e50;
        border: none;
        border-radius: 3px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-submit:hover {
        background: #a0fbea;
    }
    .message {
        padding: 15px;
        border-radius: 3px;
        margin-bottom: 20px;
        text-align: center;
    }
    .message.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .message.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    @media (max-width: 768px) {
        .contacts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contacts-container">
    <h2 class="contacts-title">Контакты</h2>
    
    <?php if($message_sent): ?>
        <div class="message success">
            ✅ Сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.
        </div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="message error">
            ❌ <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <div class="contacts-grid">
        <div class="contact-info">
            <h3>📍 Наша информация</h3>
            
            <div class="info-item">
                <span>📍</span>
                <strong>Адрес:</strong>
                <span>г. Санкт-Петербург, ул. Примерная, д. 10</span>
            </div>
            
            <div class="info-item">
                <span>📞</span>
                <strong>Телефон:</strong>
                <span>+7 (999) 000-00-00</span>
            </div>
            
            <div class="info-item">
                <span>📧</span>
                <strong>Email:</strong>
                <span>atelle@example.ru</span>
            </div>
            
            <div class="info-item">
                <span>🕐</span>
                <strong>Режим работы:</strong>
                <span>Пн-Пт: 9:00 - 21:00<br>Сб-Вс: выходной</span>
            </div>
        </div>
        
        <div class="contact-form">
            <h3>Напишите нам!</h3>
            
            <form method="POST">
                <div class="form-group">
                    <label for="name">Имя *</label>
                    <input type="text" id="name" name="name" 
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" 
                           placeholder="Ваше имя" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                           placeholder="example@mail.ru" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Сообщение *</label>
                    <textarea id="message" name="message" 
                              placeholder="Ваш вопрос или пожелание..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>
                
                <button type="submit" class="btn-submit">Отправить сообщение</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>