<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Помилка: " . $conn->connect_error);
}

// Створення користувача 'manager' з паролем 'pass123' та надання йому прав на нашу БД
$sql = "CREATE USER IF NOT EXISTS 'manager'@'localhost' IDENTIFIED BY 'pass123';
        GRANT ALL PRIVILEGES ON company_db.* TO 'manager'@'localhost';
        FLUSH PRIVILEGES;";

if ($conn->multi_query($sql) === TRUE) {
    echo "Користувача MySQL 'manager' успішно створено та надано права!";
} else {
    echo "Помилка: " . $conn->error;
}
$conn->close();
?>