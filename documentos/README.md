# Documentación Técnica - Viajes App

## 1. Descripción del Proyecto
La aplicación permite al usuario seleccionar una ciudad, ingresar un presupuesto en COP y obtener:
- Clima actual en °C
- Conversión del presupuesto a la moneda local de la ciudad
- Tasa de cambio usada en la conversión

---

## 2. Arquitectura y Flujo
1. **Usuario** selecciona ciudad y presupuesto.
2. **Frontend (JS)** envía datos al servidor vía AJAX.
3. **Controlador (PHP)**:
   - Consulta la base de datos para obtener moneda y código de la ciudad.
   - Llama a API de Clima → OpenWeatherMap.
   - Llama a API de Moneda → ExchangeRate.
   - Devuelve datos en formato JSON.
4. **Frontend (JS)** recibe datos y los muestra en pantalla.

---

## 3. Estructura 

---
viajes-app/
│
├── viajes/                     # Código del proyecto
│   ├── app/
│   │   ├── controllers/
│   │   │   └── ViajeController.php
│   │   ├── views/
│   │   │   └── index.php
│   │   ├── config/
│   │   │   └── db.php
│   │
│   ├── public/
│   │   ├── css/
│   │   │   └── estilos.css
│   │   ├── js/
│   │   │   └── funciones.js
│   │   └── index.php
│
├── documentos/                  # Documentación y recursos
    ├── DB_Diagram.png            # Diagrama Workbench
    ├── DB_Script.sql             # Script con datos iniciales
    ├── Postman_Collection.json   # Colección Postman
    ├── README.md                 # Documentación técnica


                 

## 4. APIs Utilizadas
- **Clima:** [OpenWeatherMap](https://openweathermap.org/api)
  - Ejemplo:  
    ```
    https://api.openweathermap.org/data/2.5/weather?q=Madrid&appid=TU_API_KEY&units=metric
    ```
- **Moneda:** [ExchangeRate](https://exchangerate.host/#/)
  - Ejemplo:  
    ```
    https://api.exchangerate.host/convert?from=COP&to=USD&amount=1
    ```

---

## 5. Base de Datos
- Archivo: `docs/DB_Script.sql`
- Tabla principal: **ciudades**
  - nombre  
  - codigo_api_clima  
  - moneda  
  - simbolo  

El diagrama está en `docs/DB_Diagram.png`.

---

## 6. Postman
Colección disponible en `docs/Postman_Collection.json` para probar:
- Clima
- Conversión de monedas

---

## 7. Requisitos del Sistema
- PHP 8+
- MySQL 5.7+
- Servidor local (XAMPP/WAMP)

---

## 8. Ejecución
1. Importar base de datos.
2. Configurar `db.php`.
3. Abrir `index.php` en servidor local.
4. Probar APIs con Postman si es necesario en este caso.


