<?php
include 'config.php';

if ($_POST) {
  $id = $_POST['id'];
  $nombre = $_POST['nombre'];
  $precio = $_POST['precio'];
  $stock = $_POST['stock'];
  $categoria = $_POST['categoria'];

  $conn->query("UPDATE productos SET 
    nombre='$nombre',
    precio='$precio',
    stock='$stock',
    categoria='$categoria'
    WHERE id=$id");

  header("Location: index.php");
  exit;
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM productos WHERE id=$id");
$p = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

  <!-- TÍTULO -->
  <div class="mb-4 text-center">
    <h2 class="fw-bold">✏️ Editar Producto</h2>
    <p class="text-muted">Actualiza la información del producto</p>
  </div>

  <!-- CARD -->
  <div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-body">

      <form method="POST">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" class="form-control" name="nombre" value="<?= $p['nombre'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">SKU</label>
          <input type="text" class="form-control" value="<?= $p['sku'] ?>" disabled>
          <div class="form-text">El SKU no se puede modificar</div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" class="form-control" name="precio" value="<?= $p['precio'] ?>" required>
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Stock</label>
            <input type="number" min="0" class="form-control" name="stock" value="<?= $p['stock'] ?>" required>
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Categoría</label>
            <input type="text" class="form-control" name="categoria" value="<?= $p['categoria'] ?>" required>
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
          <button class="btn btn-success px-4">Actualizar</button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>
