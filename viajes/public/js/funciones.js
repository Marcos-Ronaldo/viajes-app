$(function(){
    
    // INICIALIZACIÓN CUANDO EL DOCUMENTO ESTÁ LISTO
    
    $("#consultar").on("click", function(){
        // EVENT LISTENER PARA CLICK EN BOTÓN "CONSULTAR"
        
        //  CAPTURA DE VALORES DEL FORMULARIO
        const ciudad = $("#ciudad").val();
        // → Obtiene la ciudad seleccionada del dropdown
        const presupuesto = $("#presupuesto").val();
        // → Obtiene el valor del presupuesto ingresado

        //  VALIDACIÓN DE PRESUPUESTO
        if (!presupuesto || Number(presupuesto) < 0) {
            $("#resultado").html("<p class='error'>Ingresa un presupuesto válido en COP.</p>");
            // → Muestra mensaje de error con clase CSS 'error'
            return;
            // → Detiene la ejecución si la validación falla
        }

        //  FEEDBACK DE CARGA
        $("#resultado").html("<p>Consultando...</p>");
        // → Informa al usuario que la consulta está en proceso

        //  PETICIÓN AJAX AL SERVIDOR
        $.ajax({
            url: "index.php",           // → Mismo archivo que sirve el HTML
            method: "GET",              // → Método HTTP GET
            dataType: "json",           // → Espera respuesta JSON del servidor
            data: {                     // → Parámetros enviados al servidor
                action: "consultar",    // → Acción a ejecutar en el backend
                ciudad: ciudad,         // → Ciudad seleccionada
                presupuesto: presupuesto // → Presupuesto ingresado
            }
        })
        .done(function(resp){
            //  MANEJO DE RESPUESTA EXITOSA
            if (resp.error) {
                //  SERVIDOR REPORTÓ ERROR
                $("#resultado").html("<p class='error'>" + (resp.mensaje || "Ocurrió un error") + "</p>");
                // → Muestra mensaje de error del servidor o genérico
                return;
            }
            
            //  MOSTRAR RESULTADOS EXITOSOS
            $("#resultado").html(`
                <p><strong>Ciudad:</strong> ${resp.ciudad}</p>
                <p><strong>Clima:</strong> ${resp.clima} °C</p>
                <p><strong>Moneda:</strong> ${resp.moneda} (${resp.simbolo})</p>
                <p><strong>Tasa de cambio:</strong> ${resp.tasa_cambio}</p>
                <p><strong>Presupuesto convertido:</strong> ${resp.simbolo} ${Number(resp.presupuesto_convertido).toLocaleString()}</p>
            `);
            // → Formatea el presupuesto con separadores de miles
        })
        .fail(function(xhr, status, err){
            //  MANEJO DE ERRORES DE CONEXIÓN
            console.error(err);
            // → Registra error en consola para debugging
            $("#resultado").html("<p class='error'>No se pudo conectar con el servidor.</p>");
            // → Mensaje de error amigable para el usuario
        });
    });
});