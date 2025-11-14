<?php
session_start();
// Incluir las clases necesarias
require_once 'Database.php';
require_once 'Validator.php';
require_once 'FormProcessor.php';

$errors = $_SESSION['form_errors'] ?? [];
$formData = $_SESSION['form_data'] ?? [];

// Limpiar sesiones después de usarlas
unset($_SESSION['form_errors']);
unset($_SESSION['form_data']);

// Obtener datos para los dropdowns
$formProcessor = new FormProcessor();
$paises = $formProcessor->getPaises();
$areasInteres = $formProcessor->getAreasInteres();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario iTECH - Inscripción</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Formulario de Inscripción iTECH</h1>
            <p>Complete sus datos para participar en nuestros eventos tecnológicos</p>
        </header>

        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <div class="alert alert-success">
                <strong>¡Éxito!</strong> Su inscripción ha sido registrada correctamente.
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> Por favor, corrija los errores marcados en el formulario.
            </div>
        <?php endif; ?>

        <form action="procesar.php" method="POST" class="formulario" novalidate>
            <!-- Sección Información Personal -->
            <fieldset>
                <legend>📝 Información Personal</legend>
                
                <div class="form-group <?php echo isset($errors['nombre']) ? 'error' : ''; ?>">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           value="<?php echo htmlspecialchars($formData['nombre'] ?? ''); ?>"
                           placeholder="Ingrese su nombre">
                    <?php if (isset($errors['nombre'])): ?>
                        <span class="error-message"><?php echo $errors['nombre']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['apellido']) ? 'error' : ''; ?>">
                    <label for="apellido">Apellido *</label>
                    <input type="text" id="apellido" name="apellido" required
                           value="<?php echo htmlspecialchars($formData['apellido'] ?? ''); ?>"
                           placeholder="Ingrese su apellido">
                    <?php if (isset($errors['apellido'])): ?>
                        <span class="error-message"><?php echo $errors['apellido']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['edad']) ? 'error' : ''; ?>">
                    <label for="edad">Edad *</label>
                    <input type="number" id="edad" name="edad" min="1" max="150" required
                           value="<?php echo htmlspecialchars($formData['edad'] ?? ''); ?>"
                           placeholder="Ingrese su edad">
                    <?php if (isset($errors['edad'])): ?>
                        <span class="error-message"><?php echo $errors['edad']; ?></span>
                    <?php endif; ?>
                </div>

                 <div class="form-group <?php echo isset($errors['fecha_inscripcion']) ? 'error' : ''; ?>">
                    <label for="fecha_inscripcion">Fecha de Inscripción *</label>
                    <input type="date" id="fecha_inscripcion" name="fecha_inscripcion" required
                        value="<?php echo htmlspecialchars($formData['fecha_inscripcion'] ?? date('Y-m-d')); ?>"
                        min="<?php echo date('Y-m-d', strtotime('-1 year')); ?>"
                         max="<?php echo date('Y-m-d'); ?>">
                    <?php if (isset($errors['fecha_inscripcion'])): ?>
                        <span class="error-message"><?php echo $errors['fecha_inscripcion']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['sexo']) ? 'error' : ''; ?>">
                    <label>Sexo *</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="sexo" value="M" required 
                                   <?php echo ($formData['sexo'] ?? '') == 'M' ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span>Masculino</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="sexo" value="F"
                                   <?php echo ($formData['sexo'] ?? '') == 'F' ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span>Femenino</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="sexo" value="Otro"
                                   <?php echo ($formData['sexo'] ?? '') == 'Otro' ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span>Otro</span>
                        </label>
                    </div>
                    <?php if (isset($errors['sexo'])): ?>
                        <span class="error-message"><?php echo $errors['sexo']; ?></span>
                    <?php endif; ?>
                </div>
            </fieldset>

            <!-- Sección Ubicación -->
            <fieldset>
                <legend>🌍 Información de Ubicación</legend>
                
                <div class="form-group <?php echo isset($errors['pais_residencia']) ? 'error' : ''; ?>">
                    <label for="pais_residencia">País de Residencia *</label>
                    <select id="pais_residencia" name="pais_residencia" required>
                        <option value="">Seleccione un país</option>
                        <?php foreach ($paises as $pais): ?>
                            <?php $selected = (isset($formData['pais_residencia']) && $formData['pais_residencia'] == $pais['id']) ? 'selected' : ''; ?>
                            <option value="<?php echo $pais['id']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($pais['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['pais_residencia'])): ?>
                        <span class="error-message"><?php echo $errors['pais_residencia']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['nacionalidad']) ? 'error' : ''; ?>">
                    <label for="nacionalidad">Nacionalidad *</label>
                    <select id="nacionalidad" name="nacionalidad" required>
                        <option value="">Seleccione su nacionalidad</option>
                        <?php foreach ($paises as $pais): ?>
                            <?php $selected = (isset($formData['nacionalidad']) && $formData['nacionalidad'] == $pais['id']) ? 'selected' : ''; ?>
                            <option value="<?php echo $pais['id']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($pais['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['nacionalidad'])): ?>
                        <span class="error-message"><?php echo $errors['nacionalidad']; ?></span>
                    <?php endif; ?>
                </div>
            </fieldset>

            <!-- Sección Contacto e Intereses -->
            <fieldset>
                <legend>📧 Contacto e Intereses Tecnológicos</legend>
                
                <div class="form-group <?php echo isset($errors['email']) ? 'error' : ''; ?>">
                    <label for="email">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                           placeholder="ejemplo@correo.com">
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-message"><?php echo $errors['email']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['celular']) ? 'error' : ''; ?>">
                    <label for="celular">Celular</label>
                    <input type="tel" id="celular" name="celular"
                           value="<?php echo htmlspecialchars($formData['celular'] ?? ''); ?>"
                           placeholder="+1 234 567 8900">
                    <?php if (isset($errors['celular'])): ?>
                        <span class="error-message"><?php echo $errors['celular']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?php echo isset($errors['areas_interes']) ? 'error' : ''; ?>">
                    <label>🚀 Temas Tecnológicos de Interés * (Seleccione al menos uno)</label>
                    <div class="checkbox-group">
                        <?php
                        $selectedAreas = $formData['areas_interes'] ?? [];
                        foreach ($areasInteres as $area):
                            $checked = in_array($area['id'], $selectedAreas) ? 'checked' : '';
                        ?>
                            <label class="checkbox-label">
                                <input type="checkbox" name="areas_interes[]" value="<?php echo $area['id']; ?>" <?php echo $checked; ?>>
                                <span class="checkbox-custom"></span>
                                <span><?php echo htmlspecialchars($area['nombre']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($errors['areas_interes'])): ?>
                        <span class="error-message"><?php echo $errors['areas_interes']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="observaciones">💬 Observaciones o Consulta sobre el evento</label>
                    <textarea id="observaciones" name="observaciones" rows="4" 
                              placeholder="Escriba aquí sus comentarios, preguntas o observaciones sobre el evento..."><?php 
                              echo htmlspecialchars($formData['observaciones'] ?? ''); 
                              ?></textarea>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">✅ Enviar Inscripción</button>
                <button type="reset" class="btn btn-secondary">🔄 Limpiar Formulario</button>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="reportes.php" style="color: #3498db; text-decoration: none; font-weight: 600;">
                📊 Ver todas las inscripciones registradas
                 </a>
            </div>
        </form>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> iTECH. All rights reserved.</p>
            <p>Contacto: alejandro.silva@utp.ac.pa </p>
            <p>📍© Universidad Tecnológica de Panamá</p>
        </footer>
    </div>
</body>
</html>