<?php
include 'config.php';

$nombre = $_POST['nombre'];
$sku = $_POST['sku'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$categoria = $_POST['categoria'];

$stmt = $conn->prepare("INSERT INTO productos (nombre, sku, precio, stock, categoria) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssdss", $nombre, $sku, $precio, $stock, $categoria);

if ($stmt->execute()) {
  header("Location: index.php");
} else {
  echo "Error: SKU duplicado";
}
