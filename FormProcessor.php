<?php
require_once 'Database.php';
require_once 'Validator.php';

class FormProcessor {
    private $db;
    private $errors = [];

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Procesar el formulario completo
    public function processForm($formData) {
        // Limpiar todos los datos primero
        $cleanData = $this->cleanFormData($formData);

        // Validar campos requeridos
        $this->validateRequiredFields($cleanData);

        // Si hay errores, retornarlos
        if (!empty($this->errors)) {
            return ['success' => false, 'errors' => $this->errors];
        }

        // Guardar en la base de datos
        try {
            $inscripcionId = $this->saveToDatabase($cleanData);
            return ['success' => true, 'id' => $inscripcionId, 'data' => $cleanData];
        } catch (Exception $e) {
            $this->errors['database'] = "Error al guardar los datos: " . $e->getMessage();
            return ['success' => false, 'errors' => $this->errors];
        }
    }

    private function cleanFormData($data) {
        $clean = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $clean[$key] = array_map([Validator::class, 'sanitize'], $value);
            } else {
                $clean[$key] = Validator::sanitize($value);
            }
        }
        return $clean;
    }

    private function validateRequiredFields($data) {
        // Validar fecha de inscripción
        if (!Validator::notEmpty($data['fecha_inscripcion'])) {
            $this->errors['fecha_inscripcion'] = "La fecha de inscripción es requerida";
        } elseif (!Validator::validateDateRange($data['fecha_inscripcion'], 365, false)) {
            $this->errors['fecha_inscripcion'] = "La fecha debe ser válida, no puede ser futura ni mayor a 1 año atrás";
        }

        // Validar nombre
        if (!Validator::notEmpty($data['nombre']) || !Validator::validateText($data['nombre'])) {
            $this->errors['nombre'] = "Nombre inválido (solo letras y espacios, 2-100 caracteres)";
        }

        // Validar apellido
        if (!Validator::notEmpty($data['apellido']) || !Validator::validateText($data['apellido'])) {
            $this->errors['apellido'] = "Apellido inválido (solo letras y espacios, 2-100 caracteres)";
        }

        // Validar edad
        if (!Validator::notEmpty($data['edad']) || !Validator::validateNumber($data['edad'], 1, 150)) {
            $this->errors['edad'] = "Edad inválida (debe ser entre 1 y 150 años)";
        }

        // Validar sexo
        $sexosPermitidos = ['M', 'F', 'Otro'];
        if (!Validator::notEmpty($data['sexo']) || !in_array($data['sexo'], $sexosPermitidos)) {
            $this->errors['sexo'] = "Seleccione un sexo válido";
        }

        // Validar email
        if (!Validator::notEmpty($data['email']) || !Validator::validateEmail($data['email'])) {
            $this->errors['email'] = "Email inválido";
        }

        // Validar celular (opcional pero si está presente debe ser válido)
        if (Validator::notEmpty($data['celular']) && !Validator::validatePhone($data['celular'])) {
            $this->errors['celular'] = "Formato de celular inválido";
        }

        // Validar países
        if (!Validator::notEmpty($data['pais_residencia']) || !is_numeric($data['pais_residencia'])) {
            $this->errors['pais_residencia'] = "Seleccione un país de residencia válido";
        }

        if (!Validator::notEmpty($data['nacionalidad']) || !is_numeric($data['nacionalidad'])) {
            $this->errors['nacionalidad'] = "Seleccione una nacionalidad válida";
        }

        // Validar áreas de interés (al menos una)
        if (!Validator::notEmpty($data['areas_interes']) || !is_array($data['areas_interes'])) {
            $this->errors['areas_interes'] = "Seleccione al menos un área de interés";
        } else {
            // Validar que los IDs de áreas sean numéricos
            foreach ($data['areas_interes'] as $areaId) {
                if (!is_numeric($areaId)) {
                    $this->errors['areas_interes'] = "Áreas de interés inválidas";
                    break;
                }
            }
        }
    }

    private function saveToDatabase($data) {
        // Formatear nombres con primera letra mayúscula
        $nombre = Validator::formatName($data['nombre']);
        $apellido = Validator::formatName($data['apellido']);

        // Usar la fecha del formulario
        $fecha_formulario = $data['fecha_inscripcion'];

        // Insertar en la tabla principal (inscripciones)
        $sql = "INSERT INTO inscripciones 
                (nombre, apellido, edad, sexo, pais_residencia_id, nacionalidad_id, email, celular, observaciones, fecha_formulario) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $nombre,
            $apellido,
            $data['edad'],
            $data['sexo'],
            $data['pais_residencia'],
            $data['nacionalidad'],
            $data['email'],
            $data['celular'] ?? null,
            $data['observaciones'] ?? null,
            $fecha_formulario
        ];

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $inscripcionId = $this->db->lastInsertId();

        // Insertar áreas de interés seleccionadas en inscripcion_areas_interes
        $this->saveAreasInteres($inscripcionId, $data['areas_interes']);

        return $inscripcionId;
    }

    private function saveAreasInteres($inscripcionId, $areasInteres) {
        $sql = "INSERT INTO inscripcion_areas_interes (inscripcion_id, area_interes_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($areasInteres as $areaId) {
            if (is_numeric($areaId)) {
                $stmt->execute([$inscripcionId, $areaId]);
            }
        }
    }

    // Método para obtener países desde la tabla 'paises'
    public function getPaises() {
        $sql = "SELECT id, nombre FROM paises ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para obtener áreas de interés desde la tabla 'areas_interes'
    public function getAreasInteres() {
        $sql = "SELECT id, nombre FROM areas_interes ORDER BY nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para obtener errores
    public function getErrors() {
        return $this->errors;
    }
}
?>