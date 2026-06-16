<?php require_once 'header.php'; ?>

<style>
    .services-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .services-header h2 {
        color: #2c3e50;
    }

    .search-form {
        background: #f5f5f5;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 25px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .search-form input,
    .search-form select {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 3px;
        font-size: 14px;
    }
    .search-form button {
        padding: 8px 20px;
        background: #0d7669;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }
    .search-form button:hover {
        background: #4ca1af;
    }
    
    .services-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #ddd;
        padding: 15px 20px;
        background: white;
    }
    
    .item-info {
        flex: 1;
    }
    
    .item h4 {
        color: #2c3e50;
        margin: 0 0 5px 0;
        font-size: 1.2em;
    }
    
    .item p {
        color: #666;
        margin: 3px 0;
        font-size: 14px;
    }
    
    .item .price {
        color: #2c3e50;
        font-weight: bold;
        font-size: 1.1em;
    }
    
    .item-action {
        margin-left: 20px;
    }
    
    .item button {
        padding: 8px 20px;
        background: #4ca1af;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }
    .item button:hover {
        background: #2c3e50;
    }
    
    .no-results {
        text-align: center;
        padding: 30px;
        color: #888;
    }
    
    @media (max-width: 600px) {
        .item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .item-action {
            margin-left: 0;
            width: 100%;
        }
        .item button {
            width: 100%;
        }
    }
</style>

<div class="services-header">
    <h2>Наши услуги</h2>
</div>

<form method="GET" class="search-form">
    <input type="text" name="search" placeholder="Поиск..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    
    <select name="category">
        <option value="">Все категории</option>
        <option value="Пошив">Пошив</option>
        <option value="Ремонт">Ремонт</option>
        <option value="Консультация">Консультация</option>
        <option value="Реставрация">Реставрация</option>
    </select>
    
    <select name="sort">
        <option value="">По умолчанию</option>
        <option value="asc" <?= ($_GET['sort'] ?? '') == 'asc' ? 'selected' : '' ?>>Цена: по возрастанию</option>
        <option value="desc" <?= ($_GET['sort'] ?? '') == 'desc' ? 'selected' : '' ?>>Цена: по убыванию</option>
    </select>
    
    <button type="submit">Найти</button>
    
    <?php if(!empty($_GET['category']) || !empty($_GET['search']) || !empty($_GET['sort'])): ?>
        <a href="services.php" style="padding: 8px 15px; color: #2c3e50; text-decoration: none;">Сбросить</a>
    <?php endif; ?>
</form>

<div class="services-list">
<?php
    $sql = "SELECT * FROM услуги WHERE 1=1";
    
    if(!empty($_GET['search'])){
        $s = $conn->real_escape_string($_GET['search']);
        $sql .= " AND название LIKE '%$s%'";
    }
    
    if(!empty($_GET['category'])){
        $c = $conn->real_escape_string($_GET['category']);
        $sql .= " AND категория = '$c'";
    }
    
    if(!empty($_GET['sort'])){
        $sort = $_GET['sort'];
        if($sort == 'asc'){
            $sql .= " ORDER BY цена ASC";
        } elseif($sort == 'desc'){
            $sql .= " ORDER BY цена DESC";
        }
    }
    
    $res = $conn->query($sql);
    
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<div class='item'>";
            
            echo "<div class='item-info'>";
            echo "<h4>{$row['название']}</h4>";
            echo "<p>{$row['описание']}</p>";
            echo "<p class='price'>Цена: {$row['цена']} руб.</p>";
            echo "</div>";
            
            echo "<div class='item-action'>";
            echo "<form method='POST' action='cart.php'>";
            echo "<input type='hidden' name='service_id' value='{$row['id']}'>";
            echo "<input type='hidden' name='price' value='{$row['цена']}'>";
            echo "<input type='hidden' name='name' value='{$row['название']}'>";
            echo "<button type='submit'>В корзину</button>";
            echo "</form>";
            echo "</div>";
            
            echo "</div>";
        }
    } else {
        echo "<div class='no-results'>";
        echo "<p>Ничего не найдено</p>";
        echo "</div>";
    }
?>
</div>

<?php require_once 'footer.php'; ?>