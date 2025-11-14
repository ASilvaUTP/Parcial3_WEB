<?php
require_once 'Database.php';
require_once 'FormProcessor.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Consulta para obtener todas las inscripciones
    $sql = "
        SELECT 
            i.*,
            pr.nombre as pais_residencia_nombre,
            pn.nombre as nacionalidad_nombre,
            GROUP_CONCAT(ai.nombre SEPARATOR ', ') as areas_interes_nombres
        FROM inscripciones i
        LEFT JOIN paises pr ON i.pais_residencia_id = pr.id
        LEFT JOIN paises pn ON i.nacionalidad_id = pn.id
        LEFT JOIN inscripcion_areas_interes iai ON i.id = iai.inscripcion_id
        LEFT JOIN areas_interes ai ON iai.area_interes_id = ai.id
        GROUP BY i.id
        ORDER BY i.created_at DESC
    ";
    
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $inscripciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $error = "Error al cargar los reportes: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Inscripciones - iTECH</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Reportes de Inscripciones</h1>
            <p>Lista completa de todas las inscripciones registradas</p>
        </header>

        <div class="formulario">
            <!-- Enlace para volver al formulario -->
            <div style="text-align: center; margin-bottom: 30px;">
                <a href="formulario.php" class="btn btn-primary" style="text-decoration: none; display: inline-block;">
                    ← Volver al Formulario de Inscripción
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Lista de inscripciones -->
            <!-- Reemplaza solo la sección de la tabla con esto: -->
<div class="table-container" style="width: 100%; overflow-x: auto; border: 1px solid #ddd;">
    <table class="data-table" style="min-width: 1200px; width: 100%;">
        <thead>
            <tr style="background: #2c3e50; color: white;">
                <th style="padding: 12px; border: 1px solid #34495e;">Nombre</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Email</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Edad</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Sexo</th>
                <th style="padding: 12px; border: 1px solid #34495e;">País Residencia</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Nacionalidad</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Celular</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Fecha</th>
                <th style="padding: 12px; border: 1px solid #34495e;">Intereses</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inscripciones as $insc): ?>
            <tr style="border-bottom: 1px solid #e9ecef;">
                <td style="padding: 12px; border: 1px solid #e9ecef;">
                    <strong><?php echo htmlspecialchars($insc['nombre'] . ' ' . $insc['apellido']); ?></strong>
                </td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['email']); ?></td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['edad']); ?> años</td>
                <td style="padding: 12px; border: 1px solid #e9ecef;">
                    <?php 
                    $sexoText = ['M' => 'Masculino', 'F' => 'Femenino', 'Otro' => 'Otro'];
                    echo $sexoText[$insc['sexo']];
                    ?>
                </td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['pais_residencia_nombre']); ?></td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['nacionalidad_nombre']); ?></td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['celular'] ?? 'No especificado'); ?></td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo date('d/m/Y', strtotime($insc['fecha_formulario'])); ?></td>
                <td style="padding: 12px; border: 1px solid #e9ecef;"><?php echo htmlspecialchars($insc['areas_interes_nombres'] ?? 'No especificado'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> iTECH. All rights reserved.</p>
            <p>Contacto: alejandro.silva@utp.ac.pa </p>
            <p>📍© Universidad Tecnológica de Panamá</p>
        </footer>
    </div>
</body>
</html>