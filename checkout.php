<?php require_once 'header.php'; 

if(!isset($_SESSION['client_id'])){
    echo "<div style='text-align:center; padding:40px;'>";
    echo "<h3>⚠️ Для заказа необходимо войти</h3>";
    echo "<a href='login.php' class='btn btn-success'>Войти</a>";
    echo "</div>";
    require_once 'footer.php';
    exit;
}

if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$fabrics = $conn->query("SELECT * FROM ткани ORDER BY название");

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm'])){
    $client_id = $_SESSION['client_id'];
    $comment = trim($_POST['comment']);
    $total = $_POST['total'];
    
    $conn->begin_transaction();
    
    try {
        $stmt = $conn->prepare("INSERT INTO заказы (клиент_id, дата_заказа, статус, общая_сумма, комментарий) VALUES (?, NOW(), 'Новый', ?, ?)");
        $stmt->bind_param("ids", $client_id, $total, $comment);
        $stmt->execute();
        $order_id = $conn->insert_id;
      
        $stmt_item = $conn->prepare("INSERT INTO состав_заказа (заказ_id, услуга_id, ткань_id, количество, цена_в_заказе) VALUES (?, ?, ?, ?, ?)");
        
        foreach($_SESSION['cart'] as $service_id => $item){
            $qty = $item['quantity'];
            $price = $item['price'];
            $fabric_id = $_POST['fabric'][$service_id] ?? null;
            $stmt_item->bind_param("iiids", $order_id, $service_id, $fabric_id, $qty, $price);
            $stmt_item->execute();
        }
        
        $conn->commit();
        unset($_SESSION['cart']);
        
        echo "<div style='text-align:center; padding:40px;'>";
        echo "<h3 style='color:#27ae60;'>✅ Заказ №$order_id оформлен!</h3>";
        echo "<a href='profile.php' class='btn btn-secondary'>В кабинет</a> ";
        echo "<a href='services.php' class='btn btn-success'>Ещё услуги</a>";
        echo "</div>";
        
        require_once 'footer.php';
        exit;
        
    } catch (Exception $e) {
        $conn->rollback();
        echo "<div style='text-align:center; padding:40px; color:red;'>Ошибка: " . $e->getMessage() . "</div>";
        require_once 'footer.php';
        exit;
    }
}

$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['quantity'];
}
?>

<style>
    .checkout-box { max-width: 700px; margin: 30px auto; background: #f9f9f9; padding: 25px; border-radius: 5px; }
    .checkout-box h2 { color: #2c3e50; text-align: center; margin-bottom: 20px; }
    .order-item { background: white; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 3px; }
    .order-item h4 { margin: 0 0 10px 0; color: #2c3e50; }
    .form-row { display: flex; gap: 15px; margin: 10px 0; align-items: center; flex-wrap: wrap; }
    .form-row label { font-weight: bold; color: #666; }
    .form-row select, .form-row textarea { padding: 8px; border: 1px solid #ddd; border-radius: 3px; }
    .form-row select { min-width: 200px; }
    .form-row textarea { width: 100%; resize: vertical; }
    .total-row { text-align: right; font-size: 1.3em; font-weight: bold; padding: 15px; background: #fff; border-top: 2px solid #2c3e50; margin-top: 20px; }
    .btn-submit { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 3px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 15px; }
    .btn-submit:hover { background: #219a52; }
    .btn-back { display: block; text-align: center; padding: 10px; margin-top: 10px; background: #95a5a6; color: white; text-decoration: none; border-radius: 3px; }
</style>

<div class="checkout-box">
    <h2>Оформление заказа</h2>
    
    <form method="POST">
        <?php foreach($_SESSION['cart'] as $id => $item): ?>
        <div class="order-item">
            <h4><?= htmlspecialchars($item['name']) ?></h4>
            <div class="form-row">
                <label>Количество:</label>
                <span><?= $item['quantity'] ?> шт.</span>
            </div>
            <div class="form-row">
                <label>Цена:</label>
                <span><?= $item['price'] ?> руб.</span>
            </div>
            <div class="form-row">
                <label>Ткань:</label>
                <select name="fabric[<?= $id ?>]" required>
                    <option value="">-- Выберите ткань --</option>
                    <?php 
                    $fabrics->data_seek(0);
                    while($f = $fabrics->fetch_assoc()): 
                    ?>
                    <option value="<?= $f['id'] ?>">
                        <?= $f['название'] ?> (<?= $f['цвет'] ?>) - <?= $f['цена_за_метр'] ?> руб./м
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Метров ткани:</label>
                <input type="number" name="meters[<?= $id ?>]" min="0" step="0.5" placeholder="0" style="width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 3px;">
            </div>
            <div style="text-align: right; font-weight: bold;">
                Сумма: <?= $item['price'] * $item['quantity'] ?> руб.
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="form-row" style="flex-direction: column; align-items: stretch;">
            <label>Комментарий к заказу:</label>
            <textarea name="comment" rows="3" placeholder="Пожелания, сроки..."></textarea>
        </div>
        
        <input type="hidden" name="total" value="<?= $total ?>">
        <div class="total-row">Итого: <?= $total ?> руб.</div>
        
        <button type="submit" name="confirm" class="btn-submit">✅ Подтвердить заказ</button>
        <a href="cart.php" class="btn-back">← Назад</a>
    </form>
</div>

<?php require_once 'footer.php'; ?>