<?php
// Verificar que el formulario se envió mediante POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Recibir y limpiar los datos (ya no recibimos 'codigo')
    $dni      = trim($_POST['dni'] ?? '');
    $nombre   = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $edad     = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT);

    // 2. Validar que los campos obligatorios estén llenos
    if (empty($dni) || empty($nombre) || empty($apellido) || $edad === false || $edad < 0) {
        die("Error: Por favor completa todos los campos correctamente.");
    }

    // 3. Configuración de conexión a MySQL
    $host = "localhost";
    $db   = "CRUD";
    $user = "root";
    $pass = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 4. Insertar omitiendo 'codigo' para que MySQL lo autoincremente
        $sql = "INSERT INTO Personas (dni, nombre, apellido, edad) 
                VALUES (:dni, :nombre, :apellido, :edad)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':dni'      => $dni,
            ':nombre'   => $nombre,
            ':apellido' => $apellido,
            ':edad'     => $edad
        ]);

        // Obtener el código autoincremental que MySQL acaba de asignar
        $codigoGenerado = $pdo->lastInsertId();

        // 5. Confirmación al usuario
        echo "<h2>¡Registro guardado exitosamente!</h2>";
        echo "<p>Se le asignó el código automático: <strong>" . $codigoGenerado . "</strong></p>";
        echo "<a href='index.html'>Registrar otra persona</a>";

    } catch (PDOException $e) {
        die("Error al guardar en la base de datos: " . $e->getMessage());
    }

} else {
    header("Location: index.html");
    exit();
}
?>