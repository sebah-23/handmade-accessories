<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully <br>";

$sql = "CREATE DATABASE IF NOT EXISTS zemunis_db";
$conn->query($sql);


$conn->select_db("zemunis_db");

$table = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";
$conn->query($table)
$createTable = "CREATE TABLE IF NOT EXISTS orders (

    id INT AUTO_INCREMENT PRIMARY KEY,

    product_name VARCHAR(100),

    price VARCHAR(50),

    fullname VARCHAR(100),

    phone VARCHAR(30),

    address TEXT,

    location VARCHAR(50),

    delivery_fee VARCHAR(50),

    total_price VARCHAR(50),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)";

$conn->query($createTable);

$products= "CREATE TABLE IF NOT EXISTS products(

    id INT AUTO_INCREMENT PRIMARY KEY,

    product_name VARCHAR(100),

    product_price VARCHAR(50),

    product_image VARCHAR(255),

    category VARCHAR(50),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)";
$conn->query($products);
$contact = "CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($contact);
$conn->close();
?>
