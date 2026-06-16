<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ателье "Модель"</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            background-color: #fafafa; 
            color: #333333;
        }
        header { 
            background-color: #288074; 
            color: #fff; 
            padding: 15px 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        header .logo { font-size: 1.5em; font-weight: bold; }
        header nav a { 
            color: #fff; 
            text-decoration: none; 
            margin: 0 10px; 
            font-weight: 500;
        }
        header nav a:hover { color: #83f7f5; }
        main { 
            padding: 20px; 
            max-width: 1200px; 
            margin: 0 auto; 
            background: #fff; 
            min-height: 80vh; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        footer { 
            background-color: #288074; 
            color: #fff; 
            text-align: center; 
            padding: 15px; 
            margin-top: 20px; 
        }
        input, textarea, select, button { 
            padding: 10px; 
            margin: 5px 0; 
            width: 100%; 
            box-sizing: border-box; 
            max-width: 400px;
        }
        button { 
            background-color: #a90ff1; 
            border: none; 
            cursor: pointer; 
            font-weight: bold;
        }
        button:hover { background-color: #a412f3; }
        .news-item, .service-card { 
            border: 1px solid #ddd; 
            padding: 15px; 
            margin-bottom: 15px; 
            border-radius: 5px; 
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #0b524c; color: white; }
    </style>
</head>
<body>
    <header>
        <div class="logo"> Ателье "Модель"</div>
        <nav>
            <a href="index.php">Главная</a>
            <a href="services.php">Услуги</a>
            <a href="gallery.php">Галерея</a>
            <a href="news.php">Новости</a>
            <a href="contacts.php">Контакты</a>
            <?php if(isset($_SESSION['client_id'])): ?>
                <a href="profile.php">Кабинет (<?= $_SESSION['client_name'] ?>)</a>
                <a href="cart.php">Корзина</a>
                <a href="logout.php">Выход</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>