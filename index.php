<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Logística - Inicio</title>
    <link rel="stylesheet" href="estilos_index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <nav class="barra-navegacion">
        <a href="index.php" class="logotipo">🚀 Sercoinfal</a>
        <div class="enlaces-menu">
            <a href="index.php">Inicio</a>
            <a href="cronograma.php">Cronograma</a>
            <a href="formulario.php">Nueva Solicitud</a>
        </div>
    </nav>

    <main class="seccion-principal">
        <h1>Sistema de Control Logístico</h1>
        <p>Seleccione una operación para comenzar</p>

        <div class="rejilla-de-opciones">

            <a href="cronograma.php" class="tarjeta-opcion">
                <div class="icono-circular icono-cronograma">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Cronograma</h3>
                <p>Ver rutas en progreso, choferes y estados de entrega.</p>
            </a>

            <a href="formulario.php" class="tarjeta-opcion">
                <div class="icono-circular icono-nueva">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3>Nueva Solicitud</h3>
                <p>Registrar una nueva ruta: cliente, sede, carga y horarios.</p>
            </a>

            <a href="solicitudes.php" class="tarjeta-opcion">
                <div class="icono-circular icono-gestion">
                    <div><i class="fas fa-clipboard-list"></i></div>
                </div>
                <h3>Gestión de Solicitudes</h3>
                <p>Listado de solicitudes pendientes por aprobar o asignar.</p>
            </a>
            <a href="revision.php" class="tarjeta-opcion">
                <div class="icono-circular icono-revision">
                    🔍
                </div>
                <h2>revision</h2>
                <p>Revisión (Vehículo/Carga)</p>
            </a>
        </div>
    </main>

</body>

</html>