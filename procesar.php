<?php
require_once 'FormProcessor.php';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $formProcessor = new FormProcessor();
        $result = $formProcessor->processForm($_POST);
        
        if ($result['success']) {
            // Redirigir a éxito
            header("Location: formulario.php?success=1");
            exit();
        } else {
            // Redirigir con errores - mantener los datos del formulario
            session_start();
            $_SESSION['form_errors'] = $result['errors'];
            $_SESSION['form_data'] = $_POST;
            header("Location: formulario.php?error=1");
            exit();
        }
    } catch (Exception $e) {
        session_start();
        $_SESSION['form_errors'] = ['database' => 'Error del sistema: ' . $e->getMessage()];
        $_SESSION['form_data'] = $_POST;
        header("Location: formulario.php?error=1");
        exit();
    }
} else {
    // Si alguien intenta acceder directamente, redirigir al formulario
    header("Location: formulario.php");
    exit();
}
?>