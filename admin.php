<?php 
require_once 'config.php'; 
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }
if(isset($_GET['logout'])){ session_unset(); header("Location: admin_login.php"); exit; }
$tab = $_GET['tab'] ?? 'orders';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <style>
        body{font-family:Arial;margin:0;background:#f5f5f5;}
        .header{background:#2c3e50;color:white;padding:15px;display:flex;justify-content:space-between;}
        .header a{color:white;text-decoration:none;margin-left:15px;}
        .container{max-width:1200px;margin:20px auto;padding:20px;background:white;}
        .tabs{display:flex;gap:5px;margin-bottom:20px;flex-wrap:wrap;}
        .tab{padding:10px 20px;background:#ddd;text-decoration:none;color:#333;border-radius:3px;}
        .tab.active{background:#2c3e50;color:white;}
        table{width:100%;border-collapse:collapse;}
        th,td{padding:10px;border:1px solid #ddd;text-align:left;}
        th{background:#f5f5f5;}
        .btn{padding:6px 12px;border:none;border-radius:3px;cursor:pointer;text-decoration:none;display:inline-block;font-size:13px;}
        .btn-edit{background:#4ca1af;color:white;}
        .btn-save{background:#27ae60;color:white;}
        .btn-cancel{background:#95a5a6;color:white;}
        .btn-delete{background:#e74c3c;color:white;}
        .btn-add{background:#27ae60;color:white;margin-bottom:15px;}
        .btn-bulk{background:#f39c12;color:white;}
        .message{background:#d4edda;color:#155724;padding:10px;border-radius:3px;margin-bottom:15px;}
        .edit-input{display:none;}
        .edit-input.active{display:inline-block;}
        .view-text{display:inline-block;}
        .view-text.hidden{display:none;}
        .edit-input input,.edit-input select{padding:5px;border:1px solid #ddd;border-radius:3px;}
        .filter-bar{background:#f9f9f9;padding:15px;border-radius:5px;margin-bottom:20px;display:flex;gap:15px;align-items:center;flex-wrap:wrap;}
        .bulk-actions{background:#fff3cd;padding:15px;border-radius:5px;margin-bottom:20px;display:none;}
        .bulk-actions.active{display:block;}
        .checkbox-col{width:40px;text-align:center;}
        .action-col{width:180px;text-align:center;}
    </style>
</head>
<body>
    <div class="header">
        <h1>⚙️ Админ-панель</h1>
        <div><span>👤 <?= $_SESSION['admin_name'] ?></span><a href="admin.php">Главная</a><a href="admin.php?logout=1">Выход</a></div>
    </div>
    <div class="container">
        <?php if(isset($_SESSION['message'])): ?><div class="message"><?= $_SESSION['message'] ?></div><?php unset($_SESSION['message']); endif; ?>
        
        <div class="tabs">
            <a href="admin.php?tab=orders" class="tab <?= $tab=='orders'?'active':'' ?>">📦 Заказы</a>
            <a href="admin.php?tab=clients" class="tab <?= $tab=='clients'?'active':'' ?>">👥 Клиенты</a>
            <a href="admin.php?tab=services" class="tab <?= $tab=='services'?'active':'' ?>">✂️ Услуги</a>
            <a href="admin.php?tab=fabrics" class="tab <?= $tab=='fabrics'?'active':'' ?>">🧵 Ткани</a>
            <a href="admin.php?tab=news" class="tab <?= $tab=='news'?'active':'' ?>">📰 Новости</a>
        </div>

       <?php if($tab == 'orders'): ?>
    <h2>Заказы клиентов</h2>
    <table>
        <tr><th>№</th><th>Клиент</th><th>Дата</th><th>Сумма</th><th>Статус</th><th>Действия</th></tr>
        <?php
        $orders = $conn->query("SELECT заказы.*, клиенты.фамилия, клиенты.имя FROM заказы JOIN клиенты ON заказы.клиент_id = клиенты.id ORDER BY заказы.id DESC");
        while($o = $orders->fetch_assoc()):
        ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><span class="view-text"><?= $o['фамилия'] ?> <?= $o['имя'] ?></span></td>
            <td><span class="view-text"><?= $o['дата_заказа'] ?></span></td>
            <td><span class="view-text"><?= $o['общая_сумма'] ?> руб.</span></td>
            <td><span class="view-text"><?= $o['статус'] ?></span></td>
            <td>
                <button type="button" class="btn btn-edit" onclick="toggleEdit(this, <?= $o['id'] ?>, '<?= $o['статус'] ?>', '<?= htmlspecialchars($o['комментарий'], ENT_QUOTES) ?>')">✎ Изменить</button>
                <a href="admin_actions.php?delete_order=<?= $o['id'] ?>" class="btn btn-delete" onclick="return confirm('Удалить?')">🗑️</a>
            </td>
        </tr>
        <tr class="edit-row" id="edit-<?= $o['id'] ?>" style="display:none;">
            <td colspan="6">
                <form method="POST" action="admin_actions.php" style="display:flex;gap:10px;align-items:center;">
                    <input type="hidden" name="inline_edit" value="1">
                    <input type="hidden" name="table" value="orders">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                    <input type="hidden" name="tab" value="orders">
                    <select name="status" style="width:150px;" required>
                        <option value="Новый" <?= $o['статус']=='Новый'?'selected':'' ?>>Новый</option>
                        <option value="В работе" <?= $o['статус']=='В работе'?'selected':'' ?>>В работе</option>
                        <option value="Готов" <?= $o['статус']=='Готов'?'selected':'' ?>>Готов</option>
                        <option value="Выдан" <?= $o['статус']=='Выдан'?'selected':'' ?>>Выдан</option>
                        <option value="Отменён" <?= $o['статус']=='Отменён'?'selected':'' ?>>Отменён</option>
                    </select>
                    <input type="text" name="comment" value="<?= htmlspecialchars($o['комментарий']) ?>" placeholder="Комментарий" style="width:300px;">
                    <button type="submit" class="btn btn-save">💾 Сохранить</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?= $o['id'] ?>)">✕ Отмена</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

        <?php elseif($tab == 'clients'): ?>
    <h2>Клиенты</h2>
    <table>
        <tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Действия</th></tr>
        <?php
        $clients = $conn->query("SELECT * FROM клиенты ORDER BY id DESC");
        while($c = $clients->fetch_assoc()):
        ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><span class="view-text"><?= htmlspecialchars($c['фамилия']) ?></span></td>
            <td><span class="view-text"><?= htmlspecialchars($c['имя']) ?></span></td>
            <td><span class="view-text"><?= htmlspecialchars($c['email']) ?></span></td>
            <td><span class="view-text"><?= htmlspecialchars($c['телефон']) ?></span></td>
            <td>
                <button type="button" class="btn btn-edit" onclick="toggleEdit(this, <?= $c['id'] ?>, '<?= htmlspecialchars($c['фамилия'], ENT_QUOTES) ?>', '<?= htmlspecialchars($c['имя'], ENT_QUOTES) ?>', '<?= htmlspecialchars($c['email'], ENT_QUOTES) ?>', '<?= htmlspecialchars($c['телефон'], ENT_QUOTES) ?>')">✎ Изменить</button>
            </td>
        </tr>
        <tr class="edit-row" id="edit-<?= $c['id'] ?>" style="display:none;">
            <td colspan="6">
                <form method="POST" action="admin_actions.php" style="display:flex;gap:10px;align-items:center;">
                    <input type="hidden" name="inline_edit" value="1">
                    <input type="hidden" name="table" value="clients">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="tab" value="clients">
                    <input type="text" name="surname" value="<?= htmlspecialchars($c['фамилия']) ?>" style="width:120px;" required>
                    <input type="text" name="name" value="<?= htmlspecialchars($c['имя']) ?>" style="width:120px;" required>
                    <input type="email" name="email" value="<?= htmlspecialchars($c['email']) ?>" style="width:150px;" required>
                    <input type="text" name="phone" value="<?= htmlspecialchars($c['телефон']) ?>" style="width:120px;">
                    <button type="submit" class="btn btn-save">💾 Сохранить</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?= $c['id'] ?>)">✕ Отмена</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

<?php elseif($tab == 'services'): ?>
    <h2>Услуги</h2>
    <div class="filter-bar">
        <label>🔍 Фильтр:</label>
        <select id="categoryFilter" onchange="filterServices()">
            <option value="">Все категории</option>
            <option value="Пошив">Пошив</option>
            <option value="Ремонт">Ремонт</option>
            <option value="Консультация">Консультация</option>
            <option value="Реставрация">Реставрация</option>
        </select>
        <button type="button" class="btn btn-bulk" onclick="toggleBulk()">📊 Массовое изменение цен</button>
        <a href="admin_actions.php?add_service=1" class="btn btn-add">+ Добавить</a>
    </div>
    
    <div class="bulk-actions" id="bulkActions">
        <form method="POST" action="admin_actions.php">
            <input type="hidden" name="bulk_price_change" value="1">
            <label>Выбрано: <span id="selectedCount">0</span></label>
            <select name="change_type">
                <option value="add">Увеличить на</option>
                <option value="subtract">Уменьшить на</option>
                <option value="multiply">Умножить на</option>
            </select>
            <input type="number" name="price_change" step="0.01" placeholder="Сумма" required style="width:100px;">
            <button type="submit" class="btn btn-save">💾 Применить</button>
            <button type="button" class="btn btn-cancel" onclick="toggleBulk()">✕ Отмена</button>
        </form>
    </div>
    
    <table>
        <tr>
            <th class="checkbox-col"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
            <th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Действия</th>
        </tr>
        <?php
        $services = $conn->query("SELECT * FROM услуги ORDER BY id DESC");
        while($s = $services->fetch_assoc()):
        ?>
        <tr data-category="<?= htmlspecialchars($s['категория']) ?>">
            <td class="checkbox-col">
                <input type="checkbox" value="<?= $s['id'] ?>" class="service-checkbox" onchange="updateCount()">
            </td>
            <td><?= $s['id'] ?></td>
            <td><span class="view-text"><?= htmlspecialchars($s['название']) ?></span></td>
            <td><span class="view-text"><?= htmlspecialchars($s['категория']) ?></span></td>
            <td><span class="view-text"><?= $s['цена'] ?> руб.</span></td>
            <td>
                <button type="button" class="btn btn-edit" onclick="toggleEdit(this, <?= $s['id'] ?>, '<?= htmlspecialchars($s['название'], ENT_QUOTES) ?>', '<?= $s['категория'] ?>', <?= $s['цена'] ?>)">✎ Изменить</button>
                <a href="admin_actions.php?delete_service=<?= $s['id'] ?>" class="btn btn-delete" onclick="return confirm('Удалить?')">🗑️</a>
            </td>
        </tr>
        <tr class="edit-row" id="edit-<?= $s['id'] ?>" style="display:none;">
            <td colspan="6">
                <form method="POST" action="admin_actions.php" style="display:flex;gap:10px;align-items:center;">
                    <input type="hidden" name="inline_edit" value="1">
                    <input type="hidden" name="table" value="services">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <input type="hidden" name="tab" value="services">
                    <input type="text" name="name" value="<?= htmlspecialchars($s['название']) ?>" style="width:150px;" required>
                    <select name="category" style="width:120px;" required>
                        <option value="Пошив" <?= $s['категория']=='Пошив'?'selected':'' ?>>Пошив</option>
                        <option value="Ремонт" <?= $s['категория']=='Ремонт'?'selected':'' ?>>Ремонт</option>
                        <option value="Консультация" <?= $s['категория']=='Консультация'?'selected':'' ?>>Консультация</option>
                        <option value="Реставрация" <?= $s['категория']=='Реставрация'?'selected':'' ?>>Реставрация</option>
                    </select>
                    <input type="number" name="price" step="0.01" value="<?= $s['цена'] ?>" style="width:80px;" required>
                    <button type="submit" class="btn btn-save">💾 Сохранить</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?= $s['id'] ?>)">✕ Отмена</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

        <?php elseif($tab == 'fabrics'): ?>
    <h2>Ткани</h2>
    <a href="admin_actions.php?add_fabric=1" class="btn btn-add">+ Добавить</a>
    <table>
        <tr><th>ID</th><th>Название</th><th>Цвет</th><th>Цена/м</th><th>Действия</th></tr>
        <?php
        $fabrics = $conn->query("SELECT * FROM ткани ORDER BY id DESC");
        while($f = $fabrics->fetch_assoc()):
        ?>
        <tr>
            <td><?= $f['id'] ?></td>
            <td><span class="view-text"><?= htmlspecialchars($f['название']) ?></span></td>
            <td><span class="view-text"><?= htmlspecialchars($f['цвет']) ?></span></td>
            <td><span class="view-text"><?= $f['цена_за_метр'] ?> руб.</span></td>
            <td>
                <button type="button" class="btn btn-edit" onclick="toggleEdit(this, <?= $f['id'] ?>, '<?= htmlspecialchars($f['название'], ENT_QUOTES) ?>', '<?= htmlspecialchars($f['цвет'], ENT_QUOTES) ?>', <?= $f['цена_за_метр'] ?>)">✎ Изменить</button>
            </td>
        </tr>
        <tr class="edit-row" id="edit-<?= $f['id'] ?>" style="display:none;">
            <td colspan="5">
                <form method="POST" action="admin_actions.php" style="display:flex;gap:10px;align-items:center;">
                    <input type="hidden" name="inline_edit" value="1">
                    <input type="hidden" name="table" value="fabrics">
                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                    <input type="hidden" name="tab" value="fabrics">
                    <input type="text" name="name" value="<?= htmlspecialchars($f['название']) ?>" style="width:120px;" required>
                    <input type="text" name="color" value="<?= htmlspecialchars($f['цвет']) ?>" style="width:100px;" required>
                    <input type="number" name="price" step="0.01" value="<?= $f['цена_за_метр'] ?>" style="width:80px;" required>
                    <button type="submit" class="btn btn-save">💾 Сохранить</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?= $f['id'] ?>)">✕ Отмена</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

      <?php elseif($tab == 'news'): ?>
    <h2>Новости</h2>
    <a href="admin_actions.php?add_news=1" class="btn btn-add">+ Добавить</a>
    <table>
        <tr><th>ID</th><th>Заголовок</th><th>Дата</th><th>Действия</th></tr>
        <?php
        $news = $conn->query("SELECT * FROM новости ORDER BY дата_публикации DESC");
        while($n = $news->fetch_assoc()):
        ?>
        <tr>
            <td><?= $n['id'] ?></td>
            <td><span class="view-text"><?= htmlspecialchars($n['заголовок']) ?></span></td>
            <td><span class="view-text"><?= $n['дата_публикации'] ?></span></td>
            <td>
                <button type="button" class="btn btn-edit" onclick="toggleEdit(this, <?= $n['id'] ?>, '<?= htmlspecialchars($n['заголовок'], ENT_QUOTES) ?>', '<?= htmlspecialchars($n['текст'], ENT_QUOTES) ?>')">✎ Изменить</button>
                <a href="admin_actions.php?delete_news=<?= $n['id'] ?>" class="btn btn-delete" onclick="return confirm('Удалить?')">🗑️</a>
            </td>
        </tr>
        <tr class="edit-row" id="edit-<?= $n['id'] ?>" style="display:none;">
            <td colspan="4">
                <form method="POST" action="admin_actions.php" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <input type="hidden" name="inline_edit" value="1">
                    <input type="hidden" name="table" value="news">
                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
                    <input type="hidden" name="tab" value="news">
                    <input type="text" name="title" value="<?= htmlspecialchars($n['заголовок']) ?>" placeholder="Заголовок" style="width:300px;" required>
                    <textarea name="text" placeholder="Текст" style="width:100%;height:80px;"><?= htmlspecialchars($n['текст']) ?></textarea>
                    <button type="submit" class="btn btn-save">💾 Сохранить</button>
                    <button type="button" class="btn btn-cancel" onclick="cancelEdit(<?= $n['id'] ?>)">✕ Отмена</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
        <?php endif; ?>
    </div>
    
    <script>
    function toggleEdit(btn, id, field1, field2, field3, field4){
        const row = btn.closest('tr');
        const editRow = document.getElementById('edit-' + id);
        
        if(btn && btn.textContent.includes('Изменить')){я
            row.style.display = 'none';
            if(editRow) editRow.style.display = 'table-row';
        }
    }

    function cancelEdit(id){
        const editRow = document.getElementById('edit-' + id);
        const viewRow = editRow.previousElementSibling;
        if(editRow) editRow.style.display = 'none';
        if(viewRow) viewRow.style.display = 'table-row';
    }
    
    function filterServices(){
        const cat = document.getElementById('categoryFilter').value;
        document.querySelectorAll('tbody tr').forEach(r => {
            if(r.dataset.category && !r.classList.contains('edit-row')){
                r.style.display = (cat && r.dataset.category !== cat) ? 'none' : '';
            }
        });
    }

    function toggleBulk(){ document.getElementById('bulkActions').classList.toggle('active'); }
    function toggleAll(cb){ document.querySelectorAll('.service-checkbox').forEach(c => c.checked = cb.checked); updateCount(); }
    function updateCount(){
        const checkboxes = document.querySelectorAll('.service-checkbox:checked');
        document.getElementById('selectedCount').textContent = checkboxes.length;
        const bulkForm = document.querySelector('#bulkActions form');
        bulkForm.querySelectorAll('input[name="service_ids[]"]').forEach(i => i.remove());
        checkboxes.forEach(cb => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'service_ids[]';
            hidden.value = cb.value;
            bulkForm.appendChild(hidden);
        });
    }
</script>
</body>
</html>