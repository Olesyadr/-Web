<?php 
require_once 'header.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['service_id'])){
    $id = $_POST['service_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = [];
    }
    
    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['quantity']++;
    } else {

        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
    }
    
    $added = true;
}

if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

if(isset($_GET['clear'])){
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

if(isset($_POST['update_cart'])){
    if(isset($_POST['qty']) && is_array($_POST['qty'])){
        foreach($_POST['qty'] as $id => $qty){
            if($qty > 0 && isset($_SESSION['cart'][$id])){
                $_SESSION['cart'][$id]['quantity'] = $qty;
            } elseif($qty <= 0){
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: cart.php");
    exit;
}
?>

<style>
    .cart-container { max-width: 900px; margin: 0 auto; }
    .cart-title { text-align: center; color: #2c3e50; margin-bottom: 20px; }
    .message { padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
    .message.success { background: #d4edda; color: #155724; }
    .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    .cart-table th { background: #f5f5f5; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; }
    .cart-table td { padding: 12px; border-bottom: 1px solid #eee; }
    .cart-table input[type="number"] { width: 60px; padding: 5px; }
    .cart-total { text-align: right; font-size: 1.3em; font-weight: bold; color: #2c3e50; padding: 15px; background: #f9f9f9; }
    .cart-actions { display: flex; justify-content: space-between; margin-top: 20px; flex-wrap: wrap; gap: 10px; }
    .btn { padding: 10px 20px; text-decoration: none; border-radius: 3px; font-weight: bold; display: inline-block; border: none; cursor: pointer; }
    .btn-danger { background: #e74c3c; color: white; }
    .btn-success { background: #27ae60; color: white; }
    .btn-secondary { background: #95a5a6; color: white; }
    .empty-cart { text-align: center; padding: 40px; color: #888; }
</style>

<div class="cart-container">
    <h2 class="cart-title">Корзина</h2>
    
    <?php if(isset($added)): ?>
        <div class="message success">✅ Товар добавлен в корзину!</div>
    <?php endif; ?>
    
    <?php if(!empty($_SESSION['cart'])): ?>
        <form method="POST">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Услуга</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach($_SESSION['cart'] as $id => $item): 
                        $sum = $item['price'] * $item['quantity'];
                        $total += $sum;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= $item['price'] ?> руб.</td>
                        <td>
                            <input type="number" name="qty[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1">
                        </td>
                        <td><?= $sum ?> руб.</td>
                        <td>
                            <a href="cart.php?remove=<?= $id ?>" style="color: #e74c3c;">✕ Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="cart-total">
                Итого: <?= $total ?> руб.
            </div>
            
            <div class="cart-actions">
                <div>
                    <button type="submit" name="update_cart" class="btn btn-secondary">Обновить</button>
                    <a href="cart.php?clear=1" class="btn btn-danger" onclick="return confirm('Очистить корзину?')">Очистить</a>
                </div>
                <a href="checkout.php" class="btn btn-success">Оформить заказ →</a>
            </div>
        </form>
    <?php else: ?>
        <div class="empty-cart">
            <h3>Корзина пуста</h3>
            <p>Добавьте услуги из <a href="services.php" style="color: #4ca1af;">каталога</a></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>