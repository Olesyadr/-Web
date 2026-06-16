<?php 
require_once 'config.php'; 
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($_POST['login'] === 'admin' && $_POST['password'] === 'admin123'){
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Администратор';
        header("Location: admin.php");
        exit;
    }
    $error = "Неверный логин или пароль!";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход администратора</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 0; }
        .login-box { max-width: 400px; margin: 100px auto; background: white; padding: 30px; border-radius: 5px; }
        .login-box h2 { text-align: center; color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 3px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #2c3e50; color: white; border: none; border-radius: 3px; cursor: pointer; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 3px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 Вход администратора</h2>
        <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><input type="text" name="login" placeholder="Логин" required></div>
            <div class="form-group"><input type="password" name="password" placeholder="Пароль" required></div>
            <button type="submit" class="btn">Войти</button>
        </form>
    </div>
</body>
</html>