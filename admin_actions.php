<?php 
require_once 'config.php'; 
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['inline_edit'])){
    $table = $_POST['table'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $tab = $_POST['tab'] ?? 'clients';
    
    if($id <= 0){
        $_SESSION['message'] = "❌ Ошибка: неверный ID!";
        header("Location: admin.php?tab=" . $tab);
        exit;
    }
    
    if($table == 'services'){
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        
        if(!empty($name) && !empty($category)){
            $stmt = $conn->prepare("UPDATE услуги SET название = ?, цена = ?, категория = ? WHERE id = ?");
            $stmt->bind_param("sdssi", $name, $price, $category, $id);
            if($stmt->execute()){
                $_SESSION['message'] = "✅ Услуга обновлена!";
            } else {
                $_SESSION['message'] = "❌ Ошибка БД: " . $conn->error;
            }
        } else {
            $_SESSION['message'] = "❌ Заполните обязательные поля!";
        }
        header("Location: admin.php?tab=services");
        exit;
    }
    
    elseif($table == 'clients'){
        $surname = trim($_POST['surname'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        if(!empty($name) && !empty($email)){
            $stmt = $conn->prepare("UPDATE клиенты SET фамилия = ?, имя = ?, email = ?, телефон = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $surname, $name, $email, $phone, $id);
            if($stmt->execute()){
                $_SESSION['message'] = "✅ Клиент обновлён!";
            } else {
                $_SESSION['message'] = "❌ Ошибка БД: " . $conn->error;
            }
        } else {
            $_SESSION['message'] = "❌ Заполните обязательные поля!";
        }
        header("Location: admin.php?tab=clients");
        exit;
    }
    
    elseif($table == 'fabrics'){
        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        
        if(!empty($name) && !empty($color)){
            $stmt = $conn->prepare("UPDATE ткани SET название = ?, цвет = ?, цена_за_метр = ? WHERE id = ?");
            $stmt->bind_param("ssdi", $name, $color, $price, $id);
            if($stmt->execute()){
                $_SESSION['message'] = "✅ Ткань обновлена!";
            } else {
                $_SESSION['message'] = "❌ Ошибка БД: " . $conn->error;
            }
        } else {
            $_SESSION['message'] = "❌ Заполните обязательные поля!";
        }
        header("Location: admin.php?tab=fabrics");
        exit;
    }

    elseif($table == 'orders'){
        $status = $_POST['status'] ?? 'Новый';
        $comment = trim($_POST['comment'] ?? '');
        $stmt = $conn->prepare("UPDATE заказы SET статус = ?, комментарий = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $comment, $id);
        $stmt->execute();
        $_SESSION['message'] = "✅ Заказ обновлён!";
        header("Location: admin.php?tab=orders");
        exit;
    }
    
    elseif($table == 'news'){
        $title = trim($_POST['title'] ?? '');
        $text = trim($_POST['text'] ?? '');
        if(!empty($title)){
            $stmt = $conn->prepare("UPDATE новости SET заголовок = ?, текст = ? WHERE id = ?");
            $stmt->bind_param("ssi", $title, $text, $id);
            $stmt->execute();
            $_SESSION['message'] = "✅ Новость обновлена!";
        }
        header("Location: admin.php?tab=news");
        exit;
    }
    
    $_SESSION['message'] = "❌ Ошибка обработки!";
    header("Location: admin.php?tab=" . $tab);
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_price_change'])){
    $change = (float)($_POST['price_change'] ?? 0);
    $type = $_POST['change_type'] ?? 'add';
    
    $service_ids = [];
    if(isset($_POST['service_ids'])){
        if(is_array($_POST['service_ids'])){
            $service_ids = $_POST['service_ids'];
        } else {
            $service_ids = [$_POST['service_ids']];
        }
    }
    
    if(!empty($service_ids) && $change != 0){
        $count = 0;
        foreach($service_ids as $id){
            $id = (int)$id;
            if($id > 0){
                if($type == 'add'){
                    $conn->query("UPDATE услуги SET цена = цена + $change WHERE id = $id");
                } elseif($type == 'subtract'){
                    $conn->query("UPDATE услуги SET цена = цена - $change WHERE id = $id");
                } elseif($type == 'multiply'){
                    $conn->query("UPDATE услуги SET цена = цена * $change WHERE id = $id");
                }
                $count++;
            }
        }
        $_SESSION['message'] = "✅ Цены обновлены для $count услуг!";
    } else {
        $_SESSION['message'] = "❌ Выберите услуги и укажите сумму!";
    }
    header("Location: admin.php?tab=services");
    exit;
}

if(isset($_GET['delete_order'])){
    $id = (int)$_GET['delete_order'];
    $conn->query("DELETE FROM состав_заказа WHERE заказ_id = $id");
    $conn->query("DELETE FROM заказы WHERE id = $id");
    $_SESSION['message'] = "✅ Заказ удалён!";
    header("Location: admin.php?tab=orders");
    exit;
}
if(isset($_GET['delete_service'])){
    $conn->query("DELETE FROM услуги WHERE id = ".(int)$_GET['delete_service']);
    $_SESSION['message'] = "✅ Услуга удалена!";
    header("Location: admin.php?tab=services");
    exit;
}
if(isset($_GET['delete_news'])){
    $conn->query("DELETE FROM новости WHERE id = ".(int)$_GET['delete_news']);
    $_SESSION['message'] = "✅ Новость удалена!";
    header("Location: admin.php?tab=news");
    exit;
}

if(isset($_GET['add_service']) || isset($_GET['edit_service'])){
    $s = isset($_GET['edit_service']) ? $conn->query("SELECT * FROM услуги WHERE id=".(int)$_GET['edit_service'])->fetch_assoc() : null;
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if(!empty($name) && !empty($category)){
            if($s){
                $stmt = $conn->prepare("UPDATE услуги SET название = ?, цена = ?, категория = ?, описание = ? WHERE id = ?");
                $stmt->bind_param("sdssi", $name, $price, $category, $desc, $_GET['edit_service']);
            } else {
                $stmt = $conn->prepare("INSERT INTO услуги (название, цена, категория, описание) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sdss", $name, $price, $category, $desc);
            }
            $stmt->execute();
            $_SESSION['message'] = $s ? "✅ Услуга обновлена!" : "✅ Услуга добавлена!";
        }
        header("Location: admin.php?tab=services");
        exit;
    }
    ?>
    <!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title><?= $s ? 'Редактирование' : 'Добавление' ?> услуги</title>
    <style>body{font-family:Arial;margin:0;background:#f5f5f5;}.form-box{max-width:600px;margin:50px auto;background:white;padding:30px;border-radius:5px;}.form-group{margin-bottom:15px;}.form-group label{display:block;margin-bottom:5px;font-weight:bold;}.form-group input,.form-group select,.form-group textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:3px;box-sizing:border-box;}.btn{padding:10px 20px;border:none;border-radius:3px;cursor:pointer;text-decoration:none;display:inline-block;}.btn-save{background:#27ae60;color:white;}.btn-cancel{background:#95a5a6;color:white;}</style></head>
    <body><div class="form-box"><h2><?= $s ? '✏️' : '➕' ?> <?= $s ? 'Редактирование' : 'Добавление' ?> услуги</h2>
    <form method="POST"><div class="form-group"><label>Название *</label><input type="text" name="name" value="<?= htmlspecialchars($s['название'] ?? '') ?>" required></div>
    <div class="form-group"><label>Цена *</label><input type="number" name="price" step="0.01" value="<?= $s['цена'] ?? '' ?>" required></div>
    <div class="form-group"><label>Категория *</label><select name="category" required><option value="">-- Выберите --</option><option value="Пошив" <?= ($s['категория']??'')=='Пошив'?'selected':'' ?>>Пошив</option><option value="Ремонт" <?= ($s['категория']??'')=='Ремонт'?'selected':'' ?>>Ремонт</option><option value="Консультация" <?= ($s['категория']??'')=='Консультация'?'selected':'' ?>>Консультация</option><option value="Реставрация" <?= ($s['категория']??'')=='Реставрация'?'selected':'' ?>>Реставрация</option></select></div>
    <div class="form-group"><label>Описание</label><textarea name="description" rows="3"><?= htmlspecialchars($s['описание'] ?? '') ?></textarea></div>
    <button type="submit" class="btn btn-save">💾 Сохранить</button><a href="admin.php?tab=services" class="btn btn-cancel">✕ Отмена</a></form></div></body></html>
    <?php exit;
}

if(isset($_GET['add_fabric']) || isset($_GET['edit_fabric'])){
    $f = isset($_GET['edit_fabric']) ? $conn->query("SELECT * FROM ткани WHERE id=".(int)$_GET['edit_fabric'])->fetch_assoc() : null;
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (float)($_POST['stock'] ?? 0);
        if(!empty($name) && !empty($color)){
            if($f){
                $stmt = $conn->prepare("UPDATE ткани SET название = ?, цвет = ?, цена_за_метр = ?, остаток_метров = ? WHERE id = ?");
                $stmt->bind_param("ssddi", $name, $color, $price, $stock, $_GET['edit_fabric']);
            } else {
                $stmt = $conn->prepare("INSERT INTO ткани (название, цвет, цена_за_метр, остаток_метров) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssdd", $name, $color, $price, $stock);
            }
            $stmt->execute();
            $_SESSION['message'] = $f ? "✅ Ткань обновлена!" : "✅ Ткань добавлена!";
        }
        header("Location: admin.php?tab=fabrics");
        exit;
    }
    ?>
    <!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title><?= $f ? 'Редактирование' : 'Добавление' ?> ткани</title>
    <style>body{font-family:Arial;margin:0;background:#f5f5f5;}.form-box{max-width:600px;margin:50px auto;background:white;padding:30px;border-radius:5px;}.form-group{margin-bottom:15px;}.form-group label{display:block;margin-bottom:5px;font-weight:bold;}.form-group input{width:100%;padding:10px;border:1px solid #ddd;border-radius:3px;box-sizing:border-box;}.btn{padding:10px 20px;border:none;border-radius:3px;cursor:pointer;text-decoration:none;display:inline-block;}.btn-save{background:#27ae60;color:white;}.btn-cancel{background:#95a5a6;color:white;}</style></head>
    <body><div class="form-box"><h2><?= $f ? '✏️' : '➕' ?> <?= $f ? 'Редактирование' : 'Добавление' ?> ткани</h2>
    <form method="POST"><div class="form-group"><label>Название *</label><input type="text" name="name" value="<?= htmlspecialchars($f['название'] ?? '') ?>" required></div>
    <div class="form-group"><label>Цвет *</label><input type="text" name="color" value="<?= htmlspecialchars($f['цвет'] ?? '') ?>" required></div>
    <div class="form-group"><label>Цена за метр *</label><input type="number" name="price" step="0.01" value="<?= $f['цена_за_метр'] ?? '' ?>" required></div>
    <div class="form-group"><label>Остаток (м) *</label><input type="number" name="stock" step="0.5" value="<?= $f['остаток_метров'] ?? '' ?>" required></div>
    <button type="submit" class="btn btn-save">💾 Сохранить</button><a href="admin.php?tab=fabrics" class="btn btn-cancel">✕ Отмена</a></form></div></body></html>
    <?php exit;
}

if(isset($_GET['add_news']) || isset($_GET['edit_news'])){
    $n = isset($_GET['edit_news']) ? $conn->query("SELECT * FROM новости WHERE id=".(int)$_GET['edit_news'])->fetch_assoc() : null;
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $title = trim($_POST['title'] ?? '');
        $text = trim($_POST['text'] ?? '');
        if(!empty($title)){
            if($n){
                $stmt = $conn->prepare("UPDATE новости SET заголовок = ?, текст = ? WHERE id = ?");
                $stmt->bind_param("ssi", $title, $text, $_GET['edit_news']);
            } else {
                $stmt = $conn->prepare("INSERT INTO новости (заголовок, текст) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $text);
            }
            $stmt->execute();
            $_SESSION['message'] = $n ? "✅ Новость обновлена!" : "✅ Новость добавлена!";
        }
        header("Location: admin.php?tab=news");
        exit;
    }
    ?>
    <!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title><?= $n ? 'Редактирование' : 'Добавление' ?> новости</title>
    <style>body{font-family:Arial;margin:0;background:#f5f5f5;}.form-box{max-width:600px;margin:50px auto;background:white;padding:30px;border-radius:5px;}.form-group{margin-bottom:15px;}.form-group label{display:block;margin-bottom:5px;font-weight:bold;}.form-group input,.form-group textarea{width:100%;padding:10px;border:1px solid #ddd;border-radius:3px;box-sizing:border-box;}.btn{padding:10px 20px;border:none;border-radius:3px;cursor:pointer;text-decoration:none;display:inline-block;}.btn-save{background:#27ae60;color:white;}.btn-cancel{background:#95a5a6;color:white;}</style></head>
    <body><div class="form-box"><h2><?= $n ? '✏️' : '➕' ?> <?= $n ? 'Редактирование' : 'Добавление' ?> новости</h2>
    <form method="POST"><div class="form-group"><label>Заголовок *</label><input type="text" name="title" value="<?= htmlspecialchars($n['заголовок'] ?? '') ?>" required></div>
    <div class="form-group"><label>Текст *</label><textarea name="text" rows="5" required><?= htmlspecialchars($n['текст'] ?? '') ?></textarea></div>
    <button type="submit" class="btn btn-save">💾 Сохранить</button><a href="admin.php?tab=news" class="btn btn-cancel">✕ Отмена</a></form></div></body></html>
    <?php exit;
}

header("Location: admin.php");
exit;
?>