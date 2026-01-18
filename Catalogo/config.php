<?php
$conn = new mysqli("localhost", "root", "", "catalogo");

if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);
}
?>
