<?php require_once 'header.php'; ?>
<h2>Новости ателье</h2>
<div class="news-container">
    <?php
    $result = $conn->query("SELECT * FROM новости ORDER BY дата_публикации DESC");
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<article class='news-item'>";
            echo "<h3>{$row['заголовок']}</h3>";
            echo "<small>Опубликовано: {$row['дата_публикации']}</small>";
            if(!empty($row['картинка'])){
                echo "<img src='{$row['картинка']}' alt='news' style='max-width:200px;'>";
            }
            echo "<p>{$row['текст']}</p>";
            echo "</article><hr>";
        }
    } else {
        echo "<p>Новостей пока нет.</p>";
    }
    ?>
</div>
<?php require_once 'footer.php'; ?>