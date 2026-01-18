<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Catálogo de Productos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

  <!-- TÍTULO -->
  <div class="text-center mb-4">
    <h1 class="fw-bold">📦 Catálogo de Productos</h1>
    <p class="text-muted">Gestión de productos (CRUD)</p>
  </div>

  <!-- FORMULARIO -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">➕ Agregar producto</h5>
    </div>

    <div class="card-body">
      <form action="guardar.php" method="POST">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">SKU</label>
            <input type="text" class="form-control" name="sku" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" class="form-control" name="precio" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" min="0" class="form-control" name="stock" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Categoría</label>
            <input type="text" class="form-control" name="categoria" required>
          </div>

        </div>

        <div class="mt-4 text-end">
          <button class="btn btn-success px-4">
            <!-- icono guardar -->
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
              <path d="M8.5 1.5A1.5 1.5 0 0 1 10 3v1H6V3a1.5 1.5 0 0 1 1.5-1.5z"/>
              <path d="M1 4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V4z"/>
            </svg>
            Guardar producto
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- LISTADO -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <h5 class="mb-0">📋 Listado de productos</h5>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-secondary">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>SKU</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoría</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>

        <tbody>
        <?php
        $res = $conn->query("SELECT * FROM productos ORDER BY id DESC");

        while ($row = $res->fetch_assoc()) {
          echo "
          <tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['sku']}</td>
            <td>$ {$row['precio']}</td>
            <td>{$row['stock']}</td>
            <td>{$row['categoria']}</td>
            <td class='text-center'>

              <!-- EDITAR -->
              <a href='editar.php?id={$row['id']}' class='btn btn-warning btn-sm me-1'>
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='me-1' viewBox='0 0 16 16'>
                  <path d='M15.502 1.94a.5.5 0 0 1 0 .706l-1.793 1.793-2.647-2.647 1.793-1.793a.5.5 0 0 1 .707 0l1.94 1.94z'/>
                  <path d='M13.5 3.207L6 10.707V13h2.293l7.5-7.5-2.293-2.293z'/>
                  <path fill-rule='evenodd' d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 0-1 0v11z'/>
                </svg>
                Editar
              </a>

              <!-- BORRAR -->
              <a href='borrar.php?id={$row['id']}'
                 class='btn btn-danger btn-sm'
                 onclick=\"return confirm('¿Seguro que deseas eliminar este producto?')\">
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='me-1' viewBox='0 0 16 16'>
                  <path d='M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5z'/>
                  <path d='M8 5.5A.5.5 0 0 1 8.5 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5z'/>
                  <path d='M10.5 5.5A.5.5 0 0 1 11 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5z'/>
                  <path fill-rule='evenodd' d='M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1 0-2H5.5l1-1h3l1 1H14a1 1 0 0 1 1 1z'/>
                </svg>
                Borrar
              </a>

            </td>
          </tr>";
        }
        ?>
        </tbody>

      </table>
    </div>
  </div>

</div>

</body>
</html>
