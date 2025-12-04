<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is authenticated and has admin role
if (!isset($_SERVER['PHP_AUTH_USER']) || !check_admin_role($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Restaurant Admin"');
    http_response_code(401);
    echo 'Требуется аутентификация администратора.';
    exit;
}

function check_admin_role($username) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT role FROM http_auth_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    return $user && in_array($user['role'], ['admin', 'manager']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель ресторана</title>
    <link href="../css/style.css" rel="stylesheet">
</head>
<body class="light">
    <header>
        <div class="container">
            <h1>Админ-панель - Ресторан Гурме</h1>
            <nav>
                <a href="/">Главная сайта</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section id="admin-dashboard">
            <h2>Панель управления рестораном</h2>
            <div class="admin-stats">
                <div class="stat-card">
                    <h3>Всего блюд</h3>
                    <p>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM dishes");
                        echo $stmt->fetch()['count'];
                        ?>
                    </p>
                </div>
                <div class="stat-card">
                    <h3>Бронирования сегодня</h3>
                    <p>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM reservations WHERE DATE(reservation_date) = CURDATE()");
                        echo $stmt->fetch()['count'];
                        ?>
                    </p>
                </div>
                <div class="stat-card">
                    <h3>Активные пользователи</h3>
                    <p>
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM http_auth_users WHERE role = 'client'");
                        echo $stmt->fetch()['count'];
                        ?>
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>