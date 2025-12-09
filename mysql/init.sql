CREATE DATABASE IF NOT EXISTS restaurant;
USE restaurant;

CREATE TABLE IF NOT EXISTS http_auth_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    role ENUM('admin', 'manager', 'client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS dishes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    preparation_time INT NOT NULL COMMENT 'Время приготовления в минутах',
    category VARCHAR(50) NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(100),
    guests_count INT NOT NULL,
    reservation_date DATETIME NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT,
    dish_id INT NOT NULL,
    quantity INT NOT NULL,
    special_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id),
    FOREIGN KEY (dish_id) REFERENCES dishes(id)
);

-- Insert initial data
INSERT INTO http_auth_users (username, password_hash, email, full_name, role) VALUES
('admin', SHA1('admin123'), 'admin@restaurant.local', 'Администратор Системы', 'admin'),
('manager', SHA1('manager123'), 'manager@restaurant.local', 'Менеджер Ресторана', 'manager'),
('chef', SHA1('chef123'), 'chef@restaurant.local', 'Шеф-повар', 'manager'),
('client1', SHA1('client123'), 'client1@example.com', 'Постоянный Клиент', 'client');

INSERT INTO dishes (name, description, price, preparation_time, category) VALUES
('Стейк Рибай', 'Премиальный стейк из мраморной говядины с овощами гриль и соусом демиглас', 25.00, 20, 'Основные блюда'),
('Цезарь с креветками', 'Салат с тигровыми креветками, соусом цезарь, пармезаном и крутонами', 15.00, 10, 'Салаты'),
('Тирамису', 'Классический итальянский десерт с кофе маскарпоне и какао', 8.00, 5, 'Десерты'),
('Том-ям', 'Острый тайский суп с креветками, грибами и кокосовым молоком', 12.00, 15, 'Супы'),
('Брускетта с томатами', 'Итальянская закуска на хлебе чиабатта с томатами, базиликом и оливковым маслом', 6.00, 5, 'Закуски'),
('Мохито', 'Освежающий коктейль с белым ромом, лаймом, мятой и содовой', 7.00, 5, 'Напитки'),
('Паста Карбонара', 'Спагетти с панчеттой, сыром пармезан и соусом на основе яичных желтков', 14.00, 12, 'Паста'),
('Утиная грудка', 'Утиная грудка в медово-апельсиновом глазури с картофельным пюре', 22.00, 25, 'Основные блюда');

INSERT INTO reservations (customer_name, customer_phone, customer_email, guests_count, reservation_date, status) VALUES
('Иван Иванов', '+79161234567', 'ivan@example.com', 4, NOW() + INTERVAL 1 DAY, 'confirmed'),
('Мария Петрова', '+79167654321', 'maria@example.com', 2, NOW() + INTERVAL 2 DAY, 'pending');