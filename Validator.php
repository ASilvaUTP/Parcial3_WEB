<?php
class Validator {
    // Limpiar y sanitizar datos
    public static function sanitize($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    // Validar email
    public static function validateEmail($email) {
        $email = self::sanitize($email);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    // Validar número (edad)
    public static function validateNumber($number, $min = 1, $max = 150) {
        return is_numeric($number) && $number >= $min && $number <= $max;
    }

    // Validar texto (nombre, apellido)
    public static function validateText($text, $minLength = 2, $maxLength = 100) {
        $text = self::sanitize($text);
        $length = mb_strlen($text);
        return $length >= $minLength && $length <= $maxLength && preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $text);
    }

    // Formatear nombre propio (primera letra mayúscula)
    public static function formatName($name) {
        $name = self::sanitize($name);
        return mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
    }

    // Validar celular (formato básico internacional)
    public static function validatePhone($phone) {
        $phone = self::sanitize($phone);
        return preg_match('/^[\+]?[0-9\s\-\(\)]{10,20}$/', $phone);
    }

    // Validar que no esté vacío
    public static function notEmpty($data) {
        if (is_array($data)) {
            return !empty($data);
        }
        return !empty(trim($data));
    }

    // Validar fecha
    public static function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    // Validar que sea una fecha válida y dentro de rangos
    public static function validateDateRange($date, $maxDaysPast = 365, $allowFuture = false) {
        if (!self::validateDate($date)) {
            return false;
        }

        $fecha = new DateTime($date);
        $hoy = new DateTime();
        $fechaLimite = (new DateTime())->modify("-$maxDaysPast days");

        if (!$allowFuture && $fecha > $hoy) {
            return false;
        }

        if ($fecha < $fechaLimite) {
            return false;
        }

        return true;
    }
}
?>