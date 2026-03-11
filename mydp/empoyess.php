<?php
// Налаштування підключення
$host = "127.0.0.1";
$user = "root";
$pass = "";
$port = 3307;
$dbname = "company_db";

$conn = new mysqli($host, $user, $pass, $dbname, $port);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

echo "<h1>Список співробітників фірми (Варіант 6)</h1>";

// Отримуємо всіх співробітників
$sql = "SELECT id, last_name FROM employees";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<ul>";
    while($row = $result->fetch_assoc()) {
        // Передаємо ID через GET-параметр emp_id
        echo "<li>";
        echo "<a href='orders.php?emp_id=" . $row["id"] . "'>";
        echo "Співробітник: <b>" . htmlspecialchars($row["last_name"]) . "</b>";
        echo "</a>";
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Співробітників не знайдено. Додайте їх у таблицю 'employees' через phpMyAdmin.</p>";
}

$conn->close();
?>