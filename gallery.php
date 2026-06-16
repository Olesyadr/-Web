<?php require_once 'header.php'; ?>

<style>
    .gallery-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    .gallery-title { text-align: center; color: #2c3e50; margin-bottom: 30px; }
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }
    .gallery-item {
        background: white;
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
    }
    .gallery-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    .gallery-info { padding: 15px; }
    .gallery-info h3 { margin: 0 0 10px 0; color: #2c3e50; }
    .gallery-info p { color: #666; margin: 5px 0; font-size: 14px; }
    .no-photos {
        text-align: center;
        padding: 40px;
        color: #888;
        grid-column: 1 / -1;
    }
</style>

<div class="gallery-container">
    <h2 class="gallery-title">Галерея наших работ</h2>
    
    <div class="gallery-grid">
        <?php
        $result = $conn->query("SELECT * FROM услуги WHERE фото IS NOT NULL AND фото != ''");
        
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()):
        ?>
        <div class="gallery-item">
            <img src="<?= htmlspecialchars($row['фото']) ?>" 
                 alt="<?= htmlspecialchars($row['название']) ?>"
                 onerror="this.style.display='none'">
            <div class="gallery-info">
                <h3><?= htmlspecialchars($row['название']) ?></h3>
                <p><strong>Категория:</strong> <?= htmlspecialchars($row['категория']) ?></p>
                <p><strong>Цена:</strong> <?= $row['цена'] ?> руб.</p>
                <?php if($row['описание']): ?>
                <p><?= htmlspecialchars($row['описание']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php 
            endwhile;
        } else {
            echo "<div class='no-photos'><h3>Фото пока нет</h3></div>";
        }
        ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>