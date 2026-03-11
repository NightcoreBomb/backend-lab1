<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$port = 3307;
$dbname = "company_db";

$conn = new mysqli($host, $user, $pass, $dbname, $port);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Помилка: " . $conn->connect_error);
}

echo "<h2>Наповнення бази даних...</h2>";

// 1. Очищення таблиць перед наповненням (опціонально, щоб не дублювати при кожному запуску)
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE orders");
$conn->query("TRUNCATE TABLE employees");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// 2. Додаємо співробітників (Пункт 3 твого завдання - додавання користувачів/персоналу)
$employees = ["Іваненко", "Петренко", "Сидоренко"];
$emp_ids = [];

foreach ($employees as $name) {
    $sql = "INSERT INTO employees (last_name) VALUES ('$name')";
    if ($conn->query($sql) === TRUE) {
        $emp_ids[] = $conn->insert_id; // зберігаємо ID для зв'язку
        echo "Співробітник $name доданий.<br>";
    }
}

// 3. Додаємо замовлення (Варіант 6)
// Для кожного співробітника створимо по 1-2 замовлення
$orders = [
    [$emp_ids[0], 15500.50, 'Ноутбук Dell', 'ТОВ "Вектор"', 'Коваленко'],
    [$emp_ids[0], 2300.00, 'Мишка Logitech', 'ПП "Матриця"', 'Бондар'],
    [$emp_ids[1], 45000.00, 'Сервер HP', 'Банк "Глобус"', 'Мельник'],
    [$emp_ids[2], 1200.00, 'Клавіатура', 'ТОВ "Спектр"', 'Шевченко']
];

foreach ($orders as $order) {
    $sql = "INSERT INTO orders (employee_id, order_amount, product_name, client_company, customer_surname) 
            VALUES ('$order[0]', '$order[1]', '$order[2]', '$order[3]', '$order[4]')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Замовлення на '$order[2]' додано успішно.<br>";
    } else {
        echo "Помилка замовлення: " . $conn->error . "<br>";
    }
}

echo "<br><b style='color:green'>Базу успішно наповнено тестовими даними!</b>";
echo "<br><a href='index.php'>Перейти до перегляду (index.php)</a>";

$conn->close();
?>