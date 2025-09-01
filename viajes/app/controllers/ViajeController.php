<?php
// IMPORTACIÓN DE CONFIGURACIÓN DE BASE DE DATOS
require_once __DIR__ . "/../../config/db.php";

// DEFINICIÓN DE LA CLASE ViajeController
class ViajeController {

    // MÉTODO PRIVADO: OBTENER DATOS JSON DESDE API
    private function fetchJson(string $url): ?array {
        // INTENTO 1: USANDO CURL (más eficiente)
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,    // → Retorna resultado como string
                CURLOPT_TIMEOUT => 15,             // → Timeout de 15 segundos
                CURLOPT_FOLLOWLOCATION => true,    // → Sigue redirecciones
                CURLOPT_SSL_VERIFYPEER => true,    // → Verifica certificado SSL
            ]);
            $resp = curl_exec($ch);
            curl_close($ch);
            if ($resp !== false) {
                return json_decode($resp, true);   // → Decodifica JSON a array
            }
        }

        // INTENTO 2: USANDO file_get_contents (fallback)
        $context = stream_context_create([
            'http' => ['timeout' => 15]           // → Timeout de 15 segundos
        ]);
        $resp = @file_get_contents($url, false, $context); // → @ suprime errores
        return $resp !== false ? json_decode($resp, true) : null;
    }

    // MÉTODO PÚBLICO PRINCIPAL
    public function obtenerDatos($ciudad, $presupuesto) {
        global $conn;  // → Accede a la conexión de base de datos global

        // 1) BUSCAR CIUDAD EN BASE DE DATOS
        $stmt = $conn->prepare("SELECT * FROM ciudades WHERE nombre = :ciudad LIMIT 1");
        $stmt->execute(['ciudad' => $ciudad]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return ['error' => true, 'mensaje' => 'Ciudad no encontrada en la base de datos.'];
        }

        // 2) OBTENER DATOS DEL CLIMA
        $apiKey = "c015a26ba81927158bab417ed141f794";
        $climaUrl = "https://api.openweathermap.org/data/2.5/weather?q=" .
                    rawurlencode($data['codigo_api_clima']) .  // → Codifica caracteres especiales
                    "&appid={$apiKey}&units=metric";          // → Unidades métricas (°C)
        
        $clima = $this->fetchJson($climaUrl);

        if (!$clima || !isset($clima['main']['temp'])) {
            return ['error' => true, 'mensaje' => 'No se pudo obtener el clima.'];
        }

        // REDONDEAR TEMPERATURA (sin decimales)
        $clima['main']['temp'] = round($clima['main']['temp'], 0);

        // 3) LIMPIAR Y VALIDAR PRESUPUESTO
        $presupuesto = str_replace(',', '', trim($presupuesto));  // → Elimina comas y espacios
        $presupuesto = is_numeric($presupuesto) ? (float)$presupuesto : 0;

        // 4) OBTENER TIPO DE CAMBIO (API principal)
        $monedaUrl = "https://api.exchangerate.host/latest?base=COP&symbols={$data['moneda']}";
        $cambio = $this->fetchJson($monedaUrl);

        // FALLBACK: Si la API principal falla, intentar con una alternativa diferente
        if (!$cambio || !isset($cambio['rates'][$data['moneda']])) {
            $fallbackUrl = "https://open.er-api.com/v6/latest/COP";
            $fallback = $this->fetchJson($fallbackUrl);
            if ($fallback && isset($fallback['rates'][$data['moneda']])) {
                $cambio['rates'][$data['moneda']] = $fallback['rates'][$data['moneda']];
            } else {
                return ['error' => true, 'mensaje' => 'No se pudo obtener la conversión de moneda.'];
            }
        }

        // 5) CALCULAR PRESUPUESTO CONVERTIDO
        $tasaCambio = $cambio['rates'][$data['moneda']];
        $presupuestoConvertido = round($presupuesto * $tasaCambio, 4);  // → 4 decimales

        // 6) RESPUESTA FINAL
        return [
            'error' => false,
            'ciudad' => $ciudad,
            'clima' => $clima['main']['temp'],          // → Temperatura redondeada
            'moneda' => $data['moneda'],                // → Código de moneda (USD, EUR, etc.)
            'simbolo' => $data['simbolo'],              // → Símbolo monetario ($, €, etc.)
            'presupuesto_convertido' => $presupuestoConvertido,
            'tasa_cambio' => $tasaCambio
        ];
    }
}