<?php
$mensaje = "";
$conn = mysqli_connect("localhost", "root", "LGsusprim3.", "formulariophp");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST["submit"])) {
    $nombre = $_POST["nombre"];
    $tel = $_POST["telefono"];
    $correo = $_POST["correo"];
    $fecha_reservacion = $_POST["fecha_reservacion"];
    $hora_reservacion = $_POST["hora_reservacion"];
    $area_local = $_POST["area_local"];
    $tipo_evento = $_POST["tipo_evento"];
    $cantidad_personas = $_POST["cantidad_personas"];
    $sucursal = $_POST["sucursal"]; 

    if (!empty($nombre) && !empty($tipo_evento) && !empty($tel) && !empty($correo) && !empty($fecha_reservacion) && !empty($area_local) && !empty($cantidad_personas) && !empty($hora_reservacion) && !empty($sucursal)) {
        $query = "INSERT INTO tb_form (nombre, telefono, correo, fecha_reservacion, hora_reservacion, area_local, tipo_evento, cantidad_personas, sucursal) 
                  VALUES ('$nombre', '$tel', '$correo', '$fecha_reservacion', '$hora_reservacion', '$area_local', '$tipo_evento', '$cantidad_personas', '$sucursal')";

        if (mysqli_query($conn, $query)) {
            $mensaje = "Reservación hecha correctamente.";
        } else {
            $mensaje = "Error al insertar los datos: " . mysqli_error($conn);
        }
    } else {
        $mensaje = "Por favor, completa todos los campos.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario con PHP</title>
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-5">
        <a href="index2.html">Regresar al inicio</a>
        <h1 class="titulo">Reservación</h1>

        <!-- Formulario de reservación -->
        <form action="" method="post" id="formularioReservacion" onsubmit="return confirmarEnvio()">

            <!-- Área local -->
            <div class="form-outline mb-3">
                <label class="form-label" for="sucursal">Sucursal</label>
                <select class="form-select" id="sucursal" name="sucursal" required>
                    <option value="" selected disabled>Selecciona una sucursal</option>
                    <option value="Azcapotzalco">Sucursal Azcapotzalco</option>
                    <option value="Cuitláhuac">Sucursal Cuitláhuac</option>
                </select>
            </div>
            <!-- nombre -->
            <div class="form-outline mb-3">
                <label class="form-label text" for="form1Example1">Nombre</label>
                <input type="text" id="form1Example1" class="form-control " name="nombre" required />
            </div>
            <!-- Teléfono -->
            <div class="form-outline mb-3">
                <label class="form-label" for="telefonoInput">Teléfono</label>
                <input type="number" id="telefonoInput" class="form-control" name="telefono" required min="1" />
            </div>
            <!-- Cantidad de personas -->
            <div class="form-outline mb-3">
                <label class="form-label" for="personasInput">Cantidad de personas</label>
                <input type="number" id="personasInput" class="form-control" name="cantidad_personas" required min="1"
                    max="30" />
            </div>
            <!-- Correo -->
            <div class="form-outline mb-3">
                <label class="form-label" for="correoInput">Correo electrónico</label>
                <input type="email" id="correoInput" class="form-control" name="correo" required />
            </div>
            <!-- Fecha de reservación -->
            <div class="form-outline mb-3">
                <label class="form-label" for="fechaReservacion">Fecha de reservación</label>
                <input type="date" id="fechaReservacion" class="form-control" name="fecha_reservacion" required
                    min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+7 days')); ?>" />
            </div>
            <!-- Hora de reservación -->
            <div class="form-outline mb-3">
                <label class="form-label" for="horaReservacion">Hora de reservación</label>
                <input type="time" id="horaReservacion" class="form-control" name="hora_reservacion" required
                    min="15:00" max="19:00" />
            </div>
            <!-- Área local -->
            <div class="form-outline mb-3">
                <label class="form-label" for="areaLocal">Área local</label>
                <select class="form-select" id="areaLocal" name="area_local" required>
                    <option value="" selected disabled>Selecciona un área</option>
                    <option value="salon">Salón</option>
                    <option value="area_comun">Área Común</option>
                    <option value="terraza">Terraza</option>
                </select>
            </div>
            <!-- Tipo de evento -->
            <div class="form-outline mb-3">
                <label class="form-label" for="tipoevento">Tipo de evento</label>
                <select class="form-select" id="tipoevento" name="tipo_evento" required>
                    <option value="" selected disabled>Selecciona tipo de evento</option>
                    <option value="cumple">Cumpleaños</option>
                    <option value="especial">Especial</option>
                    <option value="normal">Normal</option>
                </select>
            </div>

            <!-- Botón enviar -->
            <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block" name="submit">Enviar</button>

        </form>

        <!-- Mensaje de confirmación de envío -->
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-info mt-3">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

    </div>



    <script>
        // Función para confirmar el envío del formulario
        function confirmarEnvio() {
            return confirm('¿Estás seguro de que deseas enviar este formulario?');
        }

        // Bloquear los lunes
        document.getElementById('fechaReservacion').addEventListener('input', function () {
            const inputFecha = new Date(this.value);
            const diaSemana = inputFecha.getUTCDay();

            if (diaSemana === 1) {
                alert("Los lunes no están disponibles para reservación. Selecciona otro día.");
                this.value = ''; // Limpiar si es lunes
            }
        });

        // Restricción de la hora entre 15:00 y 19:00
        document.getElementById('horaReservacion').addEventListener('input', function () {
            const horaSeleccionada = this.value;
            const hora = parseInt(horaSeleccionada.split(':')[0], 10);

            if (hora < 15 || hora >= 19) {
                alert("La hora de reservación debe estar entre las 3 PM (15:00) y las 7 PM (19:00).");
                this.value = ''; // Limpiar el campo si la hora está fuera del rango
            }
        });
    </script>

    <!-- jQuery y Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>