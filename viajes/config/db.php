<?php
// CONFIGURACIÓN DE ERRORES (Solo para desarrollo)
ini_set('display_errors', 1);          // → Muestra errores en pantalla
error_reporting(E_ALL);                // → Reporta TODOS los tipos de errores

//CONFIGURACIÓN DE LA BASE DE DATOS
$host = "localhost";                   // → Servidor de base de datos (local)
$dbname = "viajes_db";                 // → Nombre de la base de datos
$user = "root";                        // → Usuario de MySQL
$pass = "";                            // → Contraseña (vacía en desarrollo)

// BLOQUE DE CONEXIÓN CON MANEJO DE ERRORES
try {
    //ESTABLECER CONEXIÓN PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
   
    // CONFIGURAR MANEJO DE ERRORES DE PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // → Convierte errores de base de datos en excepciones catchables
    
} catch (PDOException $e) {
    // MANEJO DE ERRORES DE CONEXIÓN
    http_response_code(500);           // → Establece código HTTP 500 (Error interno)
    die("Error de conexión: " . $e->getMessage()); // → Termina script y muestra error
}