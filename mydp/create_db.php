<?php
$host = "127.0.0.1"; 
$user = "root";      
$pass = "";          
$port = 3307;        

$conn = new mysqli($host, $user, $pass, "", $port);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS company_db";

if ($conn->query($sql) === TRUE) {
    echo "<h1>Успіх!</h1>";
    echo "<p>Базу даних <b>company_db</b> успішно створено або вона вже існує.</p>";
} else {
    echo "Помилка при створенні бази: " . $conn->error;
}

$conn->close();
?>