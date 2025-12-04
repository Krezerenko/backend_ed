<?php
// Отключаем кэширование WSDL для разработки
ini_set("soap.wsdl_cache_enabled", "0");
// Указываем, что ответ будет в формате XML
header("Content-Type: text/xml; charset=utf-8");

require_once '../includes/db_connect.php';

// --- 1. АУТЕНТИФИКАЦИЯ (Basic Auth) ---
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Restaurant SOAP API"');
    header('HTTP/1.0 401 Unauthorized');
    exit;
}

$auth_user = $_SERVER['PHP_AUTH_USER'];
$auth_pass = $_SERVER['PHP_AUTH_PW'];

// Проверяем пользователя в БД
$stmt = $pdo->prepare("SELECT * FROM http_auth_users WHERE username = ? AND password_hash = SHA1(?)");
$stmt->execute([$auth_user, $auth_pass]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !in_array($user['role'], ['admin', 'manager'])) {
    header('HTTP/1.0 403 Forbidden');
    echo "Access Denied";
    exit;
}

// --- 2. КЛАСС СЕРВИСА (Логика CRUD) ---
class RestaurantService {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // --- READ (Список): Получить все блюда ---
    public function getDishes() {
        $stmt = $this->pdo->query("SELECT * FROM dishes ORDER BY category, name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- READ (Один): Получить блюдо по ID ---
    public function getDish($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM dishes WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            throw new SoapFault("Server", "Блюдо с ID $id не найдено.");
        }
        return $data;
    }

    // --- CREATE: Создать новое блюдо ---
    public function createDish($params) {
        // Проверка обязательных полей
        if (!isset($params->name) || !isset($params->price) || !isset($params->category)) {
            throw new SoapFault("Client", "Не заполнены обязательные поля (name, price, category).");
        }

        $name = $params->name;
        $desc = $params->description ?? '';
        $price = $params->price;
        $time = $params->preparation_time ?? 15;
        $category = $params->category;

        $sql = "INSERT INTO dishes (name, description, price, preparation_time, category) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        try {
            $stmt->execute([$name, $desc, $price, $time, $category]);
            return [
                "status" => "success",
                "message" => "Блюдо успешно создано",
                "id" => $this->pdo->lastInsertId()
            ];
        } catch (PDOException $e) {
            throw new SoapFault("Server", "Ошибка БД: " . $e->getMessage());
        }
    }

    // --- UPDATE: Обновить существующее блюдо ---
    public function updateDish($params) {
        if (!isset($params->id)) {
            throw new SoapFault("Client", "Для обновления требуется указать ID.");
        }

        // Сначала проверяем, существует ли блюдо
        $currStmt = $this->pdo->prepare("SELECT * FROM dishes WHERE id = ?");
        $currStmt->execute([$params->id]);
        $currentDish = $currStmt->fetch(PDO::FETCH_ASSOC);

        if (!$currentDish) {
            throw new SoapFault("Server", "Блюдо с ID {$params->id} не найдено.");
        }

        // Берем новые значения или оставляем старые, если поле не передано
        $name = $params->name ?? $currentDish['name'];
        $desc = $params->description ?? $currentDish['description'];
        $price = $params->price ?? $currentDish['price'];
        $time = $params->preparation_time ?? $currentDish['preparation_time'];
        $category = $params->category ?? $currentDish['category'];
        $is_available = $params->is_available ?? $currentDish['is_available'];

        $sql = "UPDATE dishes SET name=?, description=?, price=?, preparation_time=?, category=?, is_available=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);

        try {
            $stmt->execute([$name, $desc, $price, $time, $category, $is_available, $params->id]);
            return [
                "status" => "success",
                "message" => "Блюдо обновлено"
            ];
        } catch (PDOException $e) {
            throw new SoapFault("Server", "Ошибка обновления: " . $e->getMessage());
        }
    }

    // --- DELETE: Удалить блюдо ---
    public function deleteDish($id) {
        // Проверяем существование
        $check = $this->pdo->prepare("SELECT id FROM dishes WHERE id = ?");
        $check->execute([$id]);
        if (!$check->fetch()) {
            throw new SoapFault("Server", "Блюдо с ID $id не найдено.");
        }

        $stmt = $this->pdo->prepare("DELETE FROM dishes WHERE id = ?");
        $stmt->execute([$id]);

        return [
            "status" => "success",
            "message" => "Блюдо удалено"
        ];
    }
}

// --- 3. ЗАПУСК SOAP СЕРВЕРА ---
try {
    $options = [
        'uri' => 'http://localhost/api/soap',
        'encoding' => 'UTF-8'
    ];

    $server = new SoapServer(null, $options);
    $server->setClass('RestaurantService');
    $server->handle();
} catch (Exception $e) {
    echo "Fatal SOAP Error: " . $e->getMessage();
}
?>