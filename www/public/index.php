<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Получаем настройки пользователя
$username = htmlspecialchars($_COOKIE['username'] ?? 'Guest');
$theme = htmlspecialchars($_COOKIE['theme'] ?? 'light');
$language = htmlspecialchars($_COOKIE['language'] ?? 'ru');

// Загрузка языка
$lang_file = "../lang/{$language}.php";
$lang = file_exists($lang_file) ? require $lang_file : require '../lang/ru.php';

// Получаем меню и группируем его по категориям
$dishes_stmt = $pdo->query("SELECT * FROM dishes WHERE is_available = 1 ORDER BY category, name");
$all_dishes = $dishes_stmt->fetchAll(PDO::FETCH_ASSOC);

$menu_by_category = [];
foreach ($all_dishes as $dish) {
    $menu_by_category[$dish['category']][] = $dish;
}
?>
<!DOCTYPE html>
<html lang="<?= $language ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title'] ?></title>
    <!-- Подключаем премиальные шрифты -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="theme-<?= $theme ?>">

<!-- Навигация -->
<nav class="navbar">
    <div class="container nav-container">
        <div class="logo">Gourmet<span>.</span></div>
        <div class="nav-links">
            <a href="#menu"><?= $lang['our_menu'] ?></a>
            <a href="#reservation">Бронь</a>
            <a href="#cabinet">Кабинет</a>
            <?php if ($username !== 'Guest'): ?>
                <span class="user-greeting">Hi, <?= $username ?></span>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section (Обложка) -->
<header id="hero" class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="sub-headline">Est. 2024</span>
        <h1><?= $lang['title'] ?></h1>
        <p class="hero-text"><?= $lang['main_header'] ?></p>
        <a href="#reservation" class="btn-gold">Забронировать стол</a>
    </div>
</header>

<main>
    <!-- Секция Меню (Ресторанный вид) -->
    <section id="menu" class="section-padding">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-subtitle">Вкусовые впечатления</span>
                <h2><?= $lang['our_menu'] ?></h2>
                <div class="separator-line"></div>
            </div>

            <div class="menu-layout">
                <?php foreach ($menu_by_category as $category => $items): ?>
                    <div class="menu-category">
                        <h3 class="category-title"><?= htmlspecialchars($category) ?></h3>
                        <div class="menu-items-list">
                            <?php foreach ($items as $dish): ?>
                                <div class="menu-item">
                                    <div class="menu-item-header">
                                        <span class="dish-name"><?= htmlspecialchars($dish['name']) ?></span>
                                        <span class="dish-line"></span>
                                        <span class="dish-price"><?= number_format($dish['price'], 0) ?> €</span>
                                    </div>
                                    <div class="menu-item-desc">
                                        <?= htmlspecialchars($dish['description']) ?>
                                        <span class="time-badge"><?= $dish['preparation_time'] ?> мин</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Секция Бронирования (Элегантная форма) -->
    <section id="reservation" class="section-dark section-padding">
        <div class="container">
            <div class="reservation-grid">
                <div class="reservation-info">
                    <h2>Забронировать стол</h2>
                    <p>Оставьте заявку, и мы подготовим для вас лучший столик у окна.</p>
                    <ul class="contact-details">
                        <li>Пн - Вс: 12:00 - 23:00</li>
                        <li>+7 (999) 000-00-00</li>
                    </ul>
                </div>
                <div class="reservation-form-wrapper">
                    <form method="POST" action="/admin/book.php" class="elegant-form">
                        <div class="form-row">
                            <div class="input-group">
                                <input type="text" id="name" name="name" placeholder=" " required>
                                <label for="name">Ваше имя</label>
                            </div>
                            <div class="input-group">
                                <input type="tel" id="phone" name="phone" placeholder=" " required>
                                <label for="phone">Телефон</label>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="input-group">
                                <select id="guests" name="guests" required>
                                    <option value="" disabled selected>Кол-во гостей</option>
                                    <option value="1">1 персона</option>
                                    <option value="2">2 персоны</option>
                                    <option value="3">3 персоны</option>
                                    <option value="4">4+ персоны</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <input type="datetime-local" id="date" name="reservation_date" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-gold btn-block">Подтвердить бронь</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Личный кабинет (Настройки и PDF) -->
    <!-- Оформлен как технический футер -->
    <section id="cabinet" class="cabinet-section">
        <div class="container">
            <div class="cabinet-grid">

                <!-- Блок настроек -->
                <div class="cabinet-block">
                    <h4><?= $lang['settings'] ?></h4>
                    <form action="settings.php" method="POST" class="settings-mini-form">
                        <div class="form-group-mini">
                            <label>Имя:</label>
                            <input type="text" name="username" value="<?= $username === 'Guest' ? '' : $username ?>" placeholder="Гость">
                        </div>
                        <div class="form-group-mini">
                            <label>Тема:</label>
                            <select name="theme">
                                <option value="light" <?= $theme == 'light' ? 'selected' : '' ?>>Светлая (День)</option>
                                <option value="dark" <?= $theme == 'dark' ? 'selected' : '' ?>>Темная (Вечер)</option>
                            </select>
                        </div>
                        <div class="form-group-mini">
                            <label>Язык:</label>
                            <select name="language">
                                <option value="ru" <?= $language == 'ru' ? 'selected' : '' ?>>Русский</option>
                                <option value="en" <?= $language == 'en' ? 'selected' : '' ?>>English</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-outline">Сохранить</button>
                    </form>
                </div>

                <!-- Блок PDF -->
                <div class="cabinet-block">
                    <h4><?= $lang['upload_pdf'] ?></h4>
                    <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-mini-form">
                        <label class="file-upload-custom">
                            <input type="file" name="pdf_file" accept="application/pdf" required>
                            <span>Выбрать PDF</span>
                        </label>
                        <button type="submit" class="btn-outline">Загрузить</button>
                    </form>
                    <div class="files-link">
                        <a href="/files.php"><?= $lang['view_files'] ?> →</a>
                    </div>
                </div>

                <!-- Админка -->
                <div class="cabinet-block">
                    <h4>Администрирование</h4>
                    <p>Доступ для персонала</p>
                    <a href="/admin/" class="btn-outline">Войти в админку</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> Gourmet Restaurant. All rights reserved.</p>
    </div>
</footer>
</body>
</html>