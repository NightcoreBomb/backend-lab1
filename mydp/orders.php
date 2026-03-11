<?php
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

// Перевіряємо, чи передано ID співробітника в URL
if (isset($_GET['emp_id'])) {
    $emp_id = intval($_GET['emp_id']);

    // Спершу дізнаємось прізвище співробітника для заголовка
    $emp_res = $conn->query("SELECT last_name FROM employees WHERE id = $emp_id");
    $emp_data = $emp_res->fetch_assoc();
    $name = $emp_data ? $emp_data['last_name'] : "Невідомий";

    echo "<h2>Замовлення, які отримав: " . htmlspecialchars($name) . "</h2>";

    // Запит до таблиці замовлень (таблиця, яку ти створив у phpMyAdmin)
    $sql = "SELECT order_amount, product_name, client_company, customer_surname 
            FROM orders 
            WHERE employee_id = $emp_id";
    
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #eee;'>
                <th>Сума замовлення</th>
                <th>Товар</th>
                <th>Фірма-клієнт</th>
                <th>Прізвище замовника</th>
              </tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["order_amount"] . "</td>";
            echo "<td>" . htmlspecialchars($row["product_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["client_company"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["customer_surname"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>У цього співробітника ще немає зареєстрованих замовлень.</p>";
    }
} else {
    echo "<p>Помилка: Співробітника не обрано.</p>";
}

echo "<br><a href='empoyess.php'>⬅ Повернутися до списку</a>";

$conn->close();
?>