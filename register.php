<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
$customErrors = [];

function customErrorHandler($errno, $errstr, $errfile, $errline) {
    global $customErrors;
    $typeMap = [
        E_WARNING    => 'Предупреждение (Warning)',
        E_NOTICE     => 'Замечание (Notice)',
        E_USER_WARNING  => 'Пользовательское предупреждение',
        E_USER_NOTICE   => 'Пользовательское замечание',
        E_USER_ERROR    => 'Пользовательская ошибка'
    ];
    $typeName = $typeMap[$errno] ?? 'Неизвестная ошибка';
    $msg = "<div class='error-message'><strong>[$typeName]</strong> " . htmlspecialchars($errstr) . 
           "<br><small>Файл: " . htmlspecialchars(basename($errfile)) . ", Строка: $errline</small></div>";
    $customErrors[] = $msg;
    return true;
}
set_error_handler("customErrorHandler");

function customExceptionHandler($exception) {
    global $customErrors;
    $customErrors[] = "<div class='error-message'><strong>[Исключение]</strong> " . 
                      htmlspecialchars($exception->getMessage()) . 
                      "<br><small>Файл: " . htmlspecialchars(basename($exception->getFile())) . 
                      ", Строка: " . $exception->getLine() . "</small></div>";
}
set_exception_handler("customExceptionHandler");

function customShutdownHandler() {
    global $customErrors;
    $error = error_get_last();
    if ($error && ($error['type'] & (E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR))) {
        $customErrors[] = "<div class='error-message'><strong>[Фатальная ошибка]</strong> " . 
                          htmlspecialchars($error['message']) . 
                          "<br><small>Файл: " . htmlspecialchars(basename($error['file'])) . 
                          ", Строка: " . $error['line'] . "</small></div>";
    }
}
register_shutdown_function("customShutdownHandler");

if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

require_once 'header.php';

if (!isset($_SESSION['captcha_answer']) || $_SERVER['REQUEST_METHOD'] == 'GET') {
    $num1 = rand(1, 10);
    $num2 = rand(1, 10);
    $_SESSION['captcha_answer'] = $num1 + $num2;
    $_SESSION['captcha_question'] = "$num1 + $num2";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $name     = trim($_POST['name'] ?? '');
    $surname  = trim($_POST['surname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $captcha  = trim($_POST['captcha'] ?? '');

    $errors = [];
if (!empty($login) && preg_match('/[а-яА-ЯёЁ]/u', $login)) {
    trigger_error("Логин не должен содержать русские буквы! Введено: '" . htmlspecialchars($login) . "'", E_USER_WARNING);
    $errors[] = "Логин не должен содержать русские буквы!";
}

    if (empty($login) || strlen($login) < 3) $errors[] = "Логин должен содержать минимум 3 символа.";
    if (empty($password) || strlen($password) < 6) $errors[] = "Пароль должен содержать минимум 6 символов.";
    if (empty($name) || empty($surname)) $errors[] = "Имя и фамилия обязательны.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Некорректный формат E-mail.";
    if (!empty($phone) && !preg_match('/^\+?[0-9\s\-\(\)]{7,18}$/', $phone)) $errors[] = "Некорректный формат телефона.";
    
    if (empty($captcha) || $captcha != ($_SESSION['captcha_answer'] ?? null)) {
        $errors[] = "Неверно решён пример! Попробуйте ещё раз.";
        $num1 = rand(1, 10); $num2 = rand(1, 10);
        $_SESSION['captcha_answer'] = $num1 + $num2;
        $_SESSION['captcha_question'] = "$num1 + $num2";
    }

    if (empty($errors) && !empty($login) && isset($conn)) {
        try {
            $checkStmt = $conn->prepare("SELECT id FROM клиенты WHERE логин = ?");
            $checkStmt->bind_param("s", $login);
            $checkStmt->execute();
            if ($checkStmt->get_result()->num_rows > 0) {
                $errors[] = "Этот логин уже занят!";
            }
            $checkStmt->close();
        } catch (mysqli_sql_exception $e) {
            trigger_error("Ошибка проверки логина: " . $e->getMessage(), E_USER_WARNING);
        }
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<div class='error-message'>$error</div>";
        }
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = mysqli_prepare($conn, "INSERT INTO клиенты (логин, пароль, имя, фамилия, email, телефон) VALUES (?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            $errors[] = "Ошибка подготовки запроса:(код $errorCode) " . mysqli_error($conn);
        } else {
            if (!mysqli_stmt_bind_param($stmt, "ssssss", $login, $password_hash, $name, $surname, $email, $phone)) {
                $errors[] = "Ошибка связывания параметров: " . mysqli_error($conn);
            } else {
               if (!mysqli_stmt_execute($stmt)) {
    $errorCode = mysqli_stmt_errno($stmt);  
    $errorMsg = mysqli_stmt_error($stmt);   
    
    if ($errorCode == 1062) {
        $errors[] = "Такой логин уже существует! Выберите другой. (код $errorCode)";
    } elseif ($errorCode == 1406) {
        $errors[] = "Превышена максимальная длина одного из полей (код $errorCode): $errorMsg";
    } elseif ($errorCode == 1048) {
        $errors[] = "Обязательное поле не может быть пустым (код $errorCode).";
    } elseif ($errorCode == 1064) {
        $errors[] = "Ошибка синтаксиса SQL запроса (код $errorCode). Проверьте имена полей.";
    } elseif ($errorCode == 1054) {
        $errors[] = "Неизвестное поле в базе данных (код $errorCode). Проверьте структуру таблицы.";
    } else {
        $errors[] = "Ошибка выполнения запроса (код $errorCode): $errorMsg";
    }
                } else {
                    unset($_SESSION['captcha_answer']);
                    unset($_SESSION['captcha_question']);
                    echo "<div class='success-message'>Регистрация успешна! <a href='login.php'>Войти</a></div>";
                }
            }
            mysqli_stmt_close($stmt);
        }

        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<div class='error-message'>" . htmlspecialchars($error) . "</div>";
            }
        }
    }
}
//Искусственная ошибка
//trigger_error("Тест: пользовательский обработчик работает!", E_USER_WARNING);

//Ошибка при делении на ноль
// $test = 10 / 0;

// Обращение к несуществующему индексу
// $arr = [];
// echo $arr['несуществующий_ключ'];

if (!empty($customErrors)) {
    foreach ($customErrors as $err) {
        echo $err;
    }
}


?>

<style>
.auth-container { display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 20px; }
.auth-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); width: 100%; max-width: 550px; border-top: 4px solid #25d6ad; }
.auth-box h2 { text-align: center; color: #2c3e50; margin-bottom: 30px; font-size: 1.8em; }
.auth-form .form-group { margin-bottom: 20px; }
.auth-form label { display: block; margin-bottom: 8px; color: #2c3e50; font-weight: 500; }
.auth-form input, .auth-form textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; box-sizing: border-box; transition: border-color 0.3s; }
.auth-form input:focus, .auth-form textarea:focus { outline: none; border-color: #4ca1af; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
@media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }
.captcha-box { background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #048f73; }
.captcha-question { font-size: 1.3em; font-weight: bold; color: #2c3e50; text-align: center; margin-bottom: 10px; padding: 10px; background: white; border-radius: 3px; letter-spacing: 3px; }
.captcha-input { width: 100px !important; text-align: center; font-size: 16px !important; font-weight: bold; }
.btn-auth { width: 100%; padding: 14px; background: #25d6ad; color: #2c3e50; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
.btn-auth:hover { background: #a0fbea; }
.auth-links { text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee; }
.auth-links a { color: #4ca1af; text-decoration: none; font-weight: bold; }
.auth-links a:hover { text-decoration: underline; }
.error-message { background: #ffe6e6; color: #c0392b; padding: 12px 20px; border-radius: 5px; margin: 15px 20px; border-left: 4px solid #c0392b; }
.success-message { background: #e6ffe6; color: #27ae60; padding: 12px 20px; border-radius: 5px; margin: 15px 20px; border-left: 4px solid #27ae60; }
.success-message a { color: #27ae60; font-weight: bold; }
</style>

<div class="auth-container">
    <div class="auth-box">
        <h2>Регистрация клиента</h2>
        <form method="POST" class="auth-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="login">Логин *</label>
                    <input type="text" id="login" name="login" placeholder="Придумайте логин" required>
                </div>
                <div class="form-group">
                    <label for="password">Пароль *</label>
                    <input type="password" id="password" name="password" placeholder="Придумайте пароль" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Имя *</label>
                    <input type="text" id="name" name="name" placeholder="Ваше имя" required>
                </div>
                <div class="form-group">
                    <label for="surname">Фамилия *</label>
                    <input type="text" id="surname" name="surname" placeholder="Ваша фамилия" required>
                </div>
            </div>
            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" id="email" name="email" placeholder="example@mail.ru" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="text" id="phone" name="phone" placeholder="+7 (___) ___-__-__">
            </div>
            <div class="captcha-box">
                <label>Решите пример</label>
                <div class="captcha-question"><?= htmlspecialchars($_SESSION['captcha_question'] ?? '') ?> = ?</div>
                <input type="number" class="captcha-input" name="captcha" placeholder="Ответ" required>
            </div>
            <button type="submit" class="btn-auth">Зарегистрироваться</button>
        </form>
        <div class="auth-links">
            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>