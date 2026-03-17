<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualización Programada - SERCOIFAL</title>
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <header class="main-header">
        <div class="header-left">
            <button class="menu-toggle" id="menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <h1>SERCOIFAL</h1>
        </div>
        <div class="user-info">
            <span>Admin</span>
            <i class="fas fa-user-circle"></i>
        </div>
    </header>

    <div class="container">
        <nav class="sidebar" id="sidebar">
            <ul>
                <li><a href="#" onclick="showSection('view-materia-prima')"><i class="fas fa-truck-loading"></i>
                        Programar Materia Prima</a></li>
                <li><a href="#" onclick="showSection('view-servicio')"><i class="fas fa-concierge-bell"></i> Programar
                        Servicio</a></li>
                <li><a href="#" onclick="showSection('view-visualizar')"><i class="fas fa-calendar-alt"></i> Visualizar
                        Programado</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropdown-btn" onclick="toggleDropdown(this)">
                        <i class="fas fa-cogs"></i>
                        <span>Traslado</span>
                        <i class="fas fa-chevron-down arrow"></i>
                    </a>
                    <ul class="dropdown-container">
                        <li>
                            <a href="#" onclick="showSection('view-gestion-traslados')">
                                <i class="fas fa-clipboard-check"></i> Gestión de Traslados
                            </a>
                        </li>
                        <li>
                            <a href="#" onclick="showSection('view-gestion-choferes')">
                                <i class="fas fa-user-tie"></i> Gestión de Choferes
                            </a>
                        </li>
                        <li>
                            <a href="#" onclick="showSection('view-gestion-vehiculos')">
                                <i class="fas fa-bus"></i> Gestión de Vehículos
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="admin-only"><a href="#"><i class="fas fa-user-plus"></i> Agregar Usuarios</a></li>
                <li><a href="#" class="logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
            </ul>
        </nav>

        <main class="content">
            <section id="view-visualizar" class="content-section">
                <div class="content-header">
                    <h2>Servicios Programados</h2>
                    <div class="filters">
                        <input type="date" class="input-filter">
                        <button class="btn-refresh"><i class="fas fa-sync"></i> Actualizar</button>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha/Hora</th>
                                <th>Cliente / Departamento</th>
                                <th>Vehículo</th>
                                <th>Chofer</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#001</td>
                                <td>2026-03-20 <br><small>08:00 AM</small></td>
                                <td>Distribución Central</td>
                                <td>AB123CD</td>
                                <td>Juan Pérez</td>
                                <td><span class="status pendiente">Pendiente</span></td>
                                <td><button class="btn-edit"><i class="fas fa-eye"></i></button></td>
                            </tr>
                            <tr>
                                <td>#002</td>
                                <td>2026-03-20 <br><small>10:30 AM</small></td>
                                <td>Materia Prima - Planta A</td>
                                <td>XY987ZT</td>
                                <td>Carlos Ruiz</td>
                                <td><span class="status en-ruta">En Ruta</span></td>
                                <td><button class="btn-edit"><i class="fas fa-eye"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section id="view-materia-prima" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2><i class="fas fa-truck-loading"></i> Programar Materia Prima</h2>
                </div>

                <form class="main-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nro. de Semana</label>
                            <input type="number" name="nro_semanas" min="1" max="52" placeholder="Ej: 12">
                        </div>
                        <div class="form-group">
                            <label>Fecha Desde</label>
                            <input type="date" name="fecha_desde">
                        </div>
                        <div class="form-group">
                            <label>Fecha Hasta</label>
                            <input type="date" name="fecha_hasta">
                        </div>

                        <div class="form-group">
                            <label>Departamento</label>
                            <select name="id_departamento">
                                <option value="">Seleccione...</option>
                                <option value="1">Producción</option>
                                <option value="2">Almacén</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sucursal</label>
                            <select name="id_sucursal">
                                <option value="">Seleccione...</option>
                                <option value="1">Sede Central</option>
                                <option value="2">Planta Norte</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Estado de Programación</label>
                            <select name="estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="En Proceso">En Proceso</option>
                                <option value="Completado">Completado</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Unidad de Medida</label>
                            <select name="unidad_medida">
                                <option value="kg">Kilogramos (kg)</option>
                                <option value="ton">Toneladas (ton)</option>
                                <option value="unidades">Unidades</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Fecha de Creación</label>
                            <input type="datetime-local" name="created_at" value="2026-03-16T13:00">
                        </div>

                        <div class="form-group">
                            <label>Horario de Carga</label>
                            <input type="datetime-local" name="horario_carga">
                        </div>
                        <div class="form-group">
                            <label>Horario de Despacho</label>
                            <input type="datetime-local" name="horario_despacho">
                        </div>
                        <div class="form-group empty-space"></div>

                        <div class="form-group">
                            <label>Vehículo Asignado</label>
                            <select name="id_vehiculo">
                                <option value="">Seleccione Vehículo...</option>
                                <option value="1">Camión JAC - ABC123</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Chofer Asignado</label>
                            <select name="id_chofer">
                                <option value="">Seleccione Chofer...</option>
                                <option value="1">Juan Pérez</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn-secondary">Limpiar</button>
                        <button type="submit" class="btn-primary">Guardar Programación</button>
                    </div>
                </form>
            </section>
            <section id="view-servicio" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2><i class="fas fa-concierge-bell"></i> Programar Servicio de Distribución</h2>
                </div>

                <form class="main-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Fecha de Entrega</label>
                            <input type="date" name="fecha_entrega" required>
                        </div>
                        <div class="form-group">
                            <label>Tipo de Servicio</label>
                            <select name="id_tipo_servicio" required>
                                <option value="">Seleccione...</option>
                                <option value="1">Entrega Estándar</option>
                                <option value="2">Carga Crítica</option>
                                <option value="3">Especial</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Cliente</label>
                            <input type="text" name="cliente" placeholder="Nombre de la empresa o persona" required>
                        </div>

                        <div class="form-group">
                            <label>Frecuencia</label>
                            <select name="id_frecuencia">
                                <option value="1">Diario</option>
                                <option value="2">Fin de Semana</option>
                                <option value="3">Ocasional</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hora Programada</label>
                            <input type="time" name="hora_programada" required>
                        </div>
                        <div class="form-group">
                            <label>Hora Estimada de Entrega</label>
                            <input type="time" name="hora_entrega">
                        </div>

                        <div class="form-group" style="grid-column: span 2;">
                            <label>Ubicación / Dirección Completa</label>
                            <input type="text" name="direccion_completa" placeholder="Dirección exacta del destino"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Nro. de Personas en Traslado</label>
                            <input type="number" name="numero_personal" min="1" value="1">
                        </div>

                        <div class="form-group">
                            <label>Fecha de Creación del Pedido</label>
                            <input type="datetime-local" name="created_at" value="2026-03-16T13:30">
                        </div>
                        <div class="form-group">
                            <label>Chofer Asignado</label>
                            <select name="id_chofer" required>
                                <option value="">Seleccione Chofer...</option>
                                <option value="1">Juan Pérez</option>
                                <option value="2">Pedro Guillén</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Vehículo Asignado</label>
                            <select name="id_vehiculo" required>
                                <option value="">Seleccione Vehículo...</option>
                                <option value="1">Unidad 01 - ABC-123</option>
                            </select>
                        </div>

                        <div class="form-group" style="grid-column: span 3;">
                            <label>Observaciones del Servicio</label>
                            <textarea name="observacion" rows="3"
                                placeholder="Detalles adicionales, puntos de referencia, etc."></textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn-secondary">Limpiar Datos</button>
                        <button type="submit" class="btn-primary">Registrar Servicio</button>
                    </div>
                </form>
            </section>
            <section id="view-gestion-traslados" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2><i class="fas fa-tasks"></i> Solicitudes de Traslado Pendientes</h2>
                    <span class="badge-pending">1 Pendientes</span>
                </div>

                <div class="table-container">
                    <table class="main-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Origen / Destino</th>
                                <th>Fecha / Hora</th>
                                <th>Carga / Motivo</th>
                                <th>Asignar Vehículo</th>
                                <th>Asignar Chofer</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#TR-882</td>
                                <td>
                                    <div class="route-info">
                                        <span class="loc">Sede Central</span>
                                        <i class="fas fa-arrow-right"></i>
                                        <span class="loc">Planta Norte</span>
                                    </div>
                                </td>
                                <td>17/03/2026 <br> <small>09:00 AM</small></td>
                                <td>Repuestos mecánicos</td>
                                <td>
                                    <select class="select-assign" name="vehiculo_asignado">
                                        <option value="">Seleccione...</option>
                                        <option value="1">Camión 01 (ABC-123)</option>
                                        <option value="2">Pickup 05 (XYZ-789)</option>
                                    </select>
                                </td>
                                <td>
                                    <select class="select-assign" name="chofer_asignado">
                                        <option value="">Seleccione...</option>
                                        <option value="10">Carlos Ruiz</option>
                                        <option value="11">Marcos Peña</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="btn-approve" onclick="approveTransfer(882)">
                                        <i class="fas fa-check"></i> Aprobar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section id="view-gestion-choferes" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2><i class="fas fa-id-card-alt"></i> Control de Documentación de Choferes</h2>
                </div>

                <div class="form-container-box">
                    <h3 class="sub-title"><i class="fas fa-edit"></i> Datos y Vencimientos</h3>
                    <form class="main-form" id="form-chofer">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Cédula</label>
                                <input type="text" id="ch-cedula" placeholder="V-00.000.000">
                            </div>
                            <div class="form-group">
                                <label>Nombre del Chofer</label>
                                <input type="text" id="ch-nombre">
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-id-card"></i> Vencimiento Licencia</label>
                                <input type="date" id="ch-vence-licencia" class="date-input-control">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-file-medical"></i> Vencimiento Cert. Salud</label>
                                <input type="date" id="ch-vence-salud" class="date-input-control">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-file-invoice"></i> Vencimiento RIF / Otros</label>
                                <input type="date" id="ch-vence-rif" class="date-input-control">
                            </div>
                            <div class="form-group">
                                <label>Estatus General</label>
                                <select id="ch-status">
                                    <option value="Activo">Activo</option>
                                    <option value="Suspendido">Suspendido (Por Vencimiento)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="limpiarFormChofer()">Nuevo
                                Registro</button>
                            <button type="submit" class="btn-primary">Guardar Cambios</button>
                        </div>
                    </form>
                </div>

                <div class="list-container-box">
                    <h3 class="sub-title"><i class="fas fa-bell"></i> Monitor de Vencimientos</h3>
                    <div class="table-container">
                        <table class="main-table" id="tabla-choferes">
                            <thead>
                                <tr>
                                    <th>Chofer</th>
                                    <th>Licencia</th>
                                    <th>Cert. Salud</th>
                                    <th>RIF/Otros</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Juan Pérez</strong></td>
                                    <td>20/12/2026</td>
                                    <td>15/05/2026</td>
                                    <td>01/01/2027</td>
                                    <td><span class="badge-success">Vigente</span></td>
                                    <td><button class="btn-edit-table" onclick="cargarParaEditar(...)">Editar</button>
                                    </td>
                                </tr>
                                <tr class="row-expired">
                                    <td><strong>Carlos Ruiz</strong></td>
                                    <td><span class="text-expired"><i class="fas fa-exclamation-triangle"></i>
                                            10/01/2026</span></td>
                                    <td>15/08/2026</td>
                                    <td>30/11/2026</td>
                                    <td><span class="badge-danger">BLOQUEADO</span></td>
                                    <td><button class="btn-edit-table"
                                            onclick="cargarParaEditar(...)">Actualizar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="view-gestion-vehiculos" class="content-section" style="display: none;">
                <div class="content-header">
                    <h2><i class="fas fa-truck"></i> Control de Documentación de Vehículos</h2>
                </div>

                <div class="form-container-box">
                    <h3 class="sub-title"><i class="fas fa-edit"></i> Registro de Documentos del Vehículo</h3>
                    <form class="main-form" id="form-vehiculo">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Placa (Matrícula)</label>
                                <input type="text" id="vh-placa" placeholder="ABC-123" required>
                            </div>
                            <div class="form-group">
                                <label>Marca / Modelo / Año</label>
                                <input type="text" id="vh-modelo" placeholder="Ej: JAC Runner 2024">
                            </div>
                            <div class="form-group">
                                <label>Estado del Vehículo</label>
                                <select id="vh-estado">
                                    <option value="Apto">Apto para circular</option>
                                    <option value="No Apto">No Apto (Documentos vencidos)</option>
                                    <option value="Parado">Parado por falla</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-shield-alt"></i> Vencimiento Seguro (Póliza)</label>
                                <input type="date" id="vh-vence-seguro" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-file-contract"></i> Vencimiento Trimestres / Impuestos</label>
                                <input type="date" id="vh-vence-trimestre">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-id-badge"></i> Vencimiento Permiso de Carga</label>
                                <input type="date" id="vh-vence-carga">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="limpiarFormVehiculo()">Nuevo /
                                Limpiar</button>
                            <button type="submit" class="btn-primary">Guardar Documentación</button>
                        </div>
                    </form>
                </div>

                <div class="list-container-box">
                    <h3 class="sub-title"><i class="fas fa-clipboard-list"></i> Estado de Documentos por Unidad</h3>
                    <div class="table-container">
                        <table class="main-table">
                            <thead>
                                <tr>
                                    <th>Placa</th>
                                    <th>Modelo</th>
                                    <th>Seguro</th>
                                    <th>Permiso Carga</th>
                                    <th>Estado</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>ABC-123</strong></td>
                                    <td>JAC Runner</td>
                                    <td><span class="badge-success">15/12/2026</span></td>
                                    <td>20/10/2026</td>
                                    <td><span class="badge-success">VIGENTE</span></td>
                                    <td><button class="btn-edit-table"
                                            onclick="cargarVehiculo('ABC-123', 'JAC Runner', 'Apto', '2026-12-15', '2026-10-20')">Editar</button>
                                    </td>
                                </tr>
                                <tr class="row-expired">
                                    <td><strong>XYZ-789</strong></td>
                                    <td>Ford Tritón</td>
                                    <td><span class="text-expired">01/03/2026</span></td>
                                    <td>15/05/2026</td>
                                    <td><span class="badge-danger">VENCIDO</span></td>
                                    <td><button class="btn-edit-table"
                                            onclick="cargarVehiculo('XYZ-789', 'Ford Tritón', 'No Apto', '2026-03-01', '2026-05-15')">Actualizar</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>


    <footer class="main-footer">
        <p>&copy; 2026 SERCOIFAL - Gestión Logística</p>
    </footer>

    <script>
        // Lógica sencilla para abrir/cerrar menú en móviles
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    </script>
</body>

<script>
    function showSection(sectionId) {
        // 1. Esconder todas las secciones
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(section => {
            section.style.display = 'none';
        });

        // 2. Mostrar la sección que el usuario seleccionó
        const activeSection = document.getElementById(sectionId);
        if (activeSection) {
            activeSection.style.display = 'block';
        }

        // 3. (Opcional) Quitar la clase 'active' de todos los links y ponerla al actual
        const links = document.querySelectorAll('.sidebar ul li a');
        links.forEach(link => link.classList.remove('active'));

        // Buscamos el link que disparó la función para ponerlo azul
        event.currentTarget.classList.add('active');

        // 4. Si estamos en móvil, cerrar el menú automáticamente al hacer clic
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.remove('active');
        }
    }

    function toggleDropdown(element) {
        // Busca el elemento padre (el <li> con clase dropdown)
        const parent = element.parentElement;

        // Alterna la clase 'active' para mostrar/ocultar
        parent.classList.toggle('active');
    }
    function cargarParaEditar(cedula, nombre, tlf, lic, vence) {
        // Rellenamos los inputs del formulario con los datos de la tabla
        document.getElementById('ch-cedula').value = cedula;
        document.getElementById('ch-nombre').value = nombre;
        document.getElementById('ch-telefono').value = tlf;
        document.getElementById('ch-licencia').value = lic;
        document.getElementById('ch-vence-lic').value = vence;

        // Hacemos scroll hacia arriba suavemente para que el admin vea el formulario lleno
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Opcional: Cambiar el color del borde para indicar que estamos editando
        document.getElementById('form-chofer').style.border = "2px solid var(--secondary-color)";
    }

    function limpiarFormChofer() {
        document.getElementById('form-chofer').reset();
        document.getElementById('form-chofer').style.border = "none";
    }

    function verificarVencimientos() {
        const hoy = new Date();

        // Imagina que recorremos los datos de la tabla
        // Si la fecha del documento < hoy, cambiamos el estilo
        const fechaLicencia = new Date("2026-01-10"); // Ejemplo de la tabla

        if (fechaLicencia < hoy) {
            console.log("Alerta: Documento Vencido detectado.");
            // Aquí el código que pone la fila en rojo automáticamente
        }
    }

    // Ejecutar cada vez que se cargue la sección
    document.addEventListener("DOMContentLoaded", verificarVencimientos);

    // Función para habilitar/deshabilitar el campo de temperatura según la cava
    function toggleTemp() {
        const poseeCava = document.getElementById('vh-cava').value;
        const inputTemp = document.getElementById('vh-temp');

        if (poseeCava === "Si") {
            inputTemp.disabled = false;
            inputTemp.required = true;
        } else {
            inputTemp.disabled = true;
            inputTemp.value = "";
            inputTemp.required = false;
        }
    }

    function limpiarFormVehiculo() {
        document.getElementById('form-vehiculo').reset();
    }

    function cargarVehiculo(placa, modelo, estado, seguro, carga) {
        document.getElementById('vh-placa').value = placa;
        document.getElementById('vh-modelo').value = modelo;
        document.getElementById('vh-estado').value = estado;
        document.getElementById('vh-vence-seguro').value = seguro;
        document.getElementById('vh-vence-carga').value = carga;

        // Subir scroll para que el admin vea los datos cargados
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

</html>