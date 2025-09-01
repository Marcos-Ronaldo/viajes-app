<!DOCTYPE html>
<html lang="es">

<head>
    <!-- → Codificación UTF-8 para caracteres especiales (ñ, acentos, etc.) -->
    <meta charset="utf-8">
    
    <title>Viajes</title>
    <!--  TÍTULO DE LA PESTAÑA DEL NAVEGADOR -->
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--  CONFIGURACIÓN RESPONSIVE -->
    
    <link rel="stylesheet" href="public/css/estilos.css">

</head>

<body>
    <!--  CONTENEDOR PRINCIPAL -->
    <div class="card">
        <!-- TÍTULO DE LA APLICACIÓN -->
        <h2>Consulta de Viaje</h2>

        <!--  SELECTOR DE CIUDAD -->
        <div class="row">
            <label for="ciudad">Ciudad:</label>
            <!-- → Etiqueta para el campo de selección -->
            
            <select id="ciudad">
                <!--  LISTA DESPLEGABLE DE CIUDADES -->
                <option value="Londres">Londres</option>
                <!-- → Valor enviado al servidor: "Londres" -->
                <option value="New York">New York</option>
                <option value="Paris">Paris</option>
                <option value="Tokyo">Tokyo</option>
                <option value="Madrid">Madrid</option>
            </select>
        </div>

        <!--  CAMPO DE PRESUPUESTO -->
        <div class="row">
            <label for="presupuesto">Presupuesto (COP):</label>
            <!-- → Especifica que es en pesos colombianos -->
            
            <input type="number" id="presupuesto" placeholder="Ej: 1500000" min="0">
            <!--  INPUT NUMÉRICO CON VALIDACIÓN -->
        </div>

        <!--  BOTÓN DE ACCIÓN -->
        <button id="consultar">Consultar</button>
        <!-- → Activará la consulta AJAX al servidor -->

        <!--  CONTENEDOR DE RESULTADOS -->
        <div id="resultado" class="result"></div>
        <!-- → Aquí se mostrarán los resultados de la consulta -->
    </div>

    <!-- IMPORTACIÓN DE LIBRERÍAS JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- → jQuery para simplificar AJAX y manipulación DOM -->
    
    <script src="public/js/funciones.js"></script>
    <!-- → Lógica JavaScript personalizada -->
</body>

</html>