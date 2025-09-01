<?php
// CARGA DEL CONTROLADOR
require_once __DIR__ . "/app/controllers/ViajeController.php";
// → Importa la clase ViajeController desde su ubicación
// → __DIR__ asegura la ruta absoluta independiente del directorio actual

// VERIFICACIÓN DE SOLICITUD API (CONSULTA JSON)
if (isset($_GET['action']) && $_GET['action'] === "consultar") {
    
    // CONFIGURACIÓN DE RESPUESTA JSON
    header('Content-Type: application/json; charset=utf-8');

    // CAPTURA DE PARÁMETROS GET
    $ciudad = $_GET['ciudad'] ?? '';
    // → Obtiene el parámetro 'ciudad' o cadena vacía si no existe
    $presupuesto = $_GET['presupuesto'] ?? '0';
    // → Obtiene el parámetro 'presupuesto' o '0' si no existe

    // EJECUCIÓN DEL CONTROLADOR
    $controller = new ViajeController();
    // → Crea una instancia del controlador de viajes
    
    echo json_encode($controller->obtenerDatos($ciudad, $presupuesto), JSON_UNESCAPED_UNICODE);
    // → Convierte el resultado a JSON preservando caracteres Unicode (ñ, acentos, etc.)
    // → Envía la respuesta JSON al cliente
    
    exit;
    // → Termina la ejecución del script
}

// CARGA DE LA VISTA PRINCIPAL (HTML)
require_once __DIR__ . "/app/views/index.php";
