<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mini CRUD MVC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>bootstrap.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">MiniCRUD</a>
            <div></div>
        </div>
    </nav>
    <div class="container ">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            Añadir Usuario
        </button>

        <h2>Lista de Usuarios</h2>
        <table class="table table-hover mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Paterno</th>
                    <th>Materno</th>
                    <th>CI</th>
                    <th>QR</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
        foreach ($usuarios as $u) {
          echo "<tr>
                        <td>{$u['idUsuario']}</td>
                        <td>{$u['nombre']}</td>
                        <td>{$u['a_paterno']}</td>
                        <td>{$u['a_materno']}</td>
                        <td>{$u['ci']}</td>
                        
                        <td><center>
                           <button type='button' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#qrModal{$u['idUsuario']}'>
                                Ver QR
                            </button>
                            <a href='index.php?controller=qr&action=descargarQR&id={$u['idUsuario']}' class='btn btn-success btn-sm'>
                                Descargar
                            </a></center>
                        </td>

                        
                        <td><center>
                            <a href='index.php?action=editar&id={$u['idUsuario']}' class='btn btn-warning btn-sm'>Editar</a>
                            <a href='index.php?action=eliminar&id={$u['idUsuario']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Eliminar usuario?\")'>Eliminar</a>
                        </center></td>
                    </tr>
                    ";
        }
        ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Añadir Usuario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="index.php?action=crear">
                        <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Paterno</label>
                            <input type="text" name="paterno" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Materno</label>
                            <input type="text" name="materno" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>CI</label>
                            <input type="number" name="ci" class="form-control" required>
                        </div>
                        <button class="btn btn-primary">Guardar</button>
                        <a href="index.php" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'Views/qr/qrView.php'; ?>

    <script src="<?= BASE_URL ?>bootstrap.min.js" crossorigin="anonymous"></script>
</body>

</html>