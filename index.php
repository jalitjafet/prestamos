<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control de Préstamos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center text-primary mb-4">
        Sistema de Control de Préstamos de Material Tecnológico
    </h1>

    <!-- Formulario -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            Registrar Préstamo
        </div>

        <div class="card-body">

            <form action="guardar.php" method="POST">

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre del Solicitante</label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Matrícula</label>

                        <input
                            type="text"
                            name="matricula"
                            class="form-control"
                            required>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">Equipo Prestado</label>

                        <input
                            type="text"
                            name="equipo"
                            class="form-control"
                            placeholder="Ej. Dell Latitude 5420"
                            required>
                    </div>

                    <div class="col-md-6">

                        <label class="form-label">Categoría</label>

                        <select
                            name="categoria"
                            class="form-select">

                            <option>Laptop</option>
                            <option>Tablet</option>
                            <option>Proyector</option>
                            <option>Cable HDMI</option>
                            <option>Adaptador</option>
                            <option>Mouse</option>
                            <option>Teclado</option>

                        </select>

                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">Fecha de Préstamo</label>

                        <input
                            type="date"
                            name="fecha_prestamo"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fecha de Devolución</label>

                        <input
                            type="date"
                            name="fecha_devolucion"
                            class="form-control">
                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">Observaciones</label>

                    <textarea
                        name="observaciones"
                        rows="3"
                        class="form-control"></textarea>

                </div>

                <button class="btn btn-success">
                    Registrar Préstamo
                </button>

            </form>

        </div>
    </div>

    <!-- Búsqueda -->

    <div class="card shadow mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="input-group">

                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Buscar por nombre o matrícula"
                        value="<?php echo $_GET['buscar'] ?? ''; ?>">

                    <button class="btn btn-primary">
                        Buscar
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Mostrar Todos
                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- Tabla -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Lista de Préstamos
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Matrícula</th>
                        <th>Equipo</th>
                        <th>Categoría</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Devolución</th>
                        <th>Observaciones</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php

                    $buscar = $_GET['buscar'] ?? '';

                    $sql = "SELECT * FROM prestamos
                            WHERE nombre_solicitante LIKE '%$buscar%'
                            OR matricula LIKE '%$buscar%'
                            ORDER BY id DESC";

                    $resultado = mysqli_query($conexion, $sql);

                    while($fila = mysqli_fetch_assoc($resultado))
                    {
                    ?>

                    <tr>

                        <td><?php echo $fila['id']; ?></td>

                        <td><?php echo $fila['nombre_solicitante']; ?></td>

                        <td><?php echo $fila['matricula']; ?></td>

                        <td><?php echo $fila['equipo_prestado']; ?></td>

                        <td><?php echo $fila['categoria']; ?></td>

                        <td><?php echo $fila['fecha_prestamo']; ?></td>

                        <td><?php echo $fila['fecha_devolucion']; ?></td>

                        <td>
                            <?php echo $fila['observaciones']; ?>
                        </td>

                        <td>

                            <?php
                            if($fila['estado'] == 'Devuelto'){
                                echo '<span class="badge bg-success">Devuelto</span>';
                            }
                            elseif($fila['estado'] == 'Retrasado'){
                                echo '<span class="badge bg-danger">Retrasado</span>';
                            }
                            else{
                                echo '<span class="badge bg-warning text-dark">Prestado</span>';
                            }
                            ?>

                        </td>

                        <td>

                            <a
                                href="editar.php?id=<?php echo $fila['id']; ?>"
                                class="btn btn-warning btn-sm">
                                Editar
                            </a>

                        </td>

                    </tr>

                    <?php
                    }
                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>