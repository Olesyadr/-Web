<?php require_once 'header.php'; ?>

<style>
    .welcome {
        text-align: center;
        padding: 40px 20px;
        background: #053d37;
        color: white;
        border-radius: 5px;
        margin-bottom: 30px;
    }
    .welcome h1 { margin: 0 0 10px 0; }
    .welcome p { margin: 0; opacity: 0.9; }

    .info-box {
        background: #f5f5f5;
        padding: 25px;
        border-radius: 5px;
        margin-bottom: 30px;
        border-left: 4px solid #288074;
    }
    .info-box h2 { margin-top: 0; color: #053d37; }
    .info-box ul { margin: 15px 0; padding-left: 20px; }
    .info-box li { margin: 8px 0; }

    .services {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }
    .service-item {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 5px;
        text-align: center;
    }
    .service-item h3 { color: #2c3e50; margin: 0 0 10px 0; }
    .service-item a {
        color: #4ca1af;
        text-decoration: none;
        font-weight: bold;
    }
    .service-item a:hover { text-decoration: underline; }

    .cta {
        text-align: center;
        padding: 30px;
        background: #053d37;
        color: white;
        border-radius: 5px;
        margin: 30px 0;
    }
    .cta a {
        display: inline-block;
        padding: 10px 25px;
        margin: 10px;
        background: #0ff1bc;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 3px;
        font-weight: bold;
    }
    .cta a:hover { background: #a0fbea; }

    .news {
        border: 1px solid #eee;
        padding: 25px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .news h2 { margin-top: 0; color: #053d37; }
    .news-item {
        background: #f9f9f9;
        padding: 15px;
        margin: 15px 0;
        border-left: 3px solid #4ca1af;
    }
    .news-item h4 { margin: 0 0 5px 0; color: #2c3e50; }
    .news-item small { color: #888; }
    .news a { color: #4ca1af; text-decoration: none; font-weight: bold; }
</style>

<div class="welcome">
    <h1> Ателье "Модель"</h1>
    <p>Индивидуальный пошив и ремонт одежды</p>
</div>


<div class="news">
    <h2>📰 Новости</h2>
    <?php
    $news_result = $conn->query("SELECT * FROM новости ORDER BY дата_публикации DESC LIMIT 3");
    if($news_result && $news_result->num_rows > 0){
        while($news = $news_result->fetch_assoc()){
            echo "<div class='news-item'>";
            echo "<h4>{$news['заголовок']}</h4>";
            echo "<small>{$news['дата_публикации']}</small>";
            echo "<p>" . mb_substr($news['текст'], 0, 100) . "...</p>";
            echo "</div>";
        }
        echo "<a href='news.php'>Все новости →</a>";
    } else {
        echo "<p>Новостей пока нет.</p>";
    }
    ?>
</div>

<div class="info-box">
    <h2>Наши услуги</h2>
    <div class="services">
        <div class="service-item">
            <h3>Пошив платьев</h3>
            <p>Вечерние, свадебные, повседневные</p>
            <a href="services.php">Подробнее →</a>
        </div>
        <div class="service-item">
            <h3>Пошив костюмов</h3>
            <p>Мужские и женские костюмы</p>
            <a href="services.php">Подробнее →</a>
        </div>
        <div class="service-item">
            <h3>Ремонт одежды</h3>
            <p>Подшивка, молнии, реставрация</p>
            <a href="services.php">Подробнее →</a>
        </div>
    </div>
</div>

<div class="cta">
    <h2>Запишитесь на примерку</h2>
    <p>Оставьте заявку и мы свяжемся с вами</p>
    <a href="contacts.php">📞 Контакты</a>
    <a href="register.php">📝 Регистрация</a>
</div>


<?php require_once 'footer.php'; ?>