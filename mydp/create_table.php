<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "127.0.0.1";
$user = "root";
$pass = ""; // Якщо минулого разу спрацювало з порожнім - залишай так
$port = 3307;
$dbname = "company_db"; 

// 1. Створення з'єднання
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// 2. Перевірка з'єднання
if ($conn->connect_error) {
    die("<h1 style='color:red'>Помилка підключення:</h1> " . $conn->connect_error);
}

// 3. SQL-запит для створення таблиці співробітників (Варіант 6)
// Нам потрібне лише ID та Прізвище для цієї частини структури
$sql = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

// 4. Виконання запиту
if ($conn->query($sql) === TRUE) {
    echo "<h1 style='color:green'>Успіх!</h1>";
    echo "<p>Таблицю <b>employees</b> (Співробітники) успішно створено або вона вже існує.</p>";
    echo "<p><a href='index.php'>Перейти до перегляду даних</a></p>";
} else {
    echo "<h1 style='color:red'>Помилка при створенні таблиці:</h1> " . $conn->error;
}

$conn->close();
?>