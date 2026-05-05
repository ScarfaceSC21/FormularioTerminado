<html>

    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Formulario</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
 <!--       <script>
            document.addEventListener('contextmenu', event => event.preventDefault());

            document.onkeydown = function(e) 
            {
                if(e.keyCode == 123) 
                { // F12
                    return false;
                }
                if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) 
                { // Ctrl+Shift+I
                    return false;
                }
            }
        </script>-->
    
    </head>

    <body>

        <h1 style="text-align:center">Formulario de Solicitud</h1>

        <form class="container px-4 text-center" action="valida.php">
            <div class="row">

                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre">
                    <div id="nombre_feedback" class="invalid-feedback"></div>        
                </div>

                <div class="col-md-6">
                    <label for="apellido" class="form-label">Apellido:</label>
                    <input type="text" class="form-control" id="apellido">
                    <div id="apellido_feedback" class="invalid-feedback"></div>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Correo:</label>
                    <div class="input-group has-validation">
                        <input type="text" class="form-control" id="email" aria-describedby="inputGroupPrepend3 validationServerUsernameFeedback">
                        <div id="email_feedback" class="invalid-feedback"></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="telefono" class="form-label">Telefono:</label>
                    <input type="text" class="form-control" id="telefono" aria-describedby="validationServer03Feedback">
                    <div id="telefono_feedback" class="invalid-feedback"></div>
                </div>

                <div class="col-md-12">
                    <label for="asunto" class="form-label">Asunto:</label>
                    <input type="text" class="form-control" id="asunto" aria-describedby="validationServer03Feedback">
                    <div id="asunto_feedback" class="invalid-feedback"></div>
                </div>

                <div class="col-md-12">
                    <label for="descripcion" class="form-label">Descripcion:</label>
                    <textarea type="text" class="form-control" id="descripcion" aria-describedby="validationServer03Feedback"></textarea>
                    <div id="descripcion_feedback" class="invalid-feedback"></div>
                </div>
                
                <div class="col-12" style="margin:2rem;">
                    <button class="btn btn-primary btn-lg" type="button" id="btn_enviar">Enviar</button>
                </div>
                
                <p id="mensajeAlerta"></p>
                <p id="tiempo"></p>
                <p id="mensaje"></p>
            </div>     
        </form>

        <script>

            var contador = 0; 
            var btn = document.getElementById('btn_enviar');
            var mensajeAlerta = document.getElementById('mensajeAlerta');
            var timeDisplay = document.getElementById('tiempo');

            btn.onclick = function captuarDatos()
            {
                contador++;

                let campoNombre = document.getElementById('nombre');
                let campoApellido = document.getElementById('apellido');
                let campoEmail = document.getElementById('email');
                let campoTelefono = document.getElementById('telefono');
                let campoAsunto = document.getElementById('asunto');
                let campoDescripcion = document.getElementById('descripcion');

                let nombre = document.getElementById('nombre').value;
                let apellido = document.getElementById('apellido').value;
                let email = document.getElementById('email').value;
                let telefono = document.getElementById('telefono').value;
                let asunto = document.getElementById('asunto').value;
                let descripcion = document.getElementById('descripcion').value;    
                
                if (contador >= 3) 
                {
                    bloquearBoton(60, "No mames cabron, si no son enchiladas, espera 1 minuto.");
                    contador = 0; 
                } else 
                {
                    bloquearBoton(5, "Espera 5 segundos.");
                }

                EnviarDatos(nombre, apellido, email, telefono, asunto, descripcion, campoNombre, campoApellido, campoEmail, campoTelefono, campoAsunto, campoDescripcion);
                
            }

            function bloquearBoton(segundos, texto) 
            {
                btn.disabled = true;
                mensajeAlerta.innerHTML = texto;
                let tiempoRestante = segundos;

                timeDisplay.innerHTML = "Tiempo restante: " + tiempoRestante + " segundos";

                let cuentaRegresiva = setInterval(function() {
                    tiempoRestante--;
                    timeDisplay.innerHTML = "Tiempo restante: " + tiempoRestante + " segundos";

                    if (tiempoRestante <= 0) 
                    {
                        clearInterval(cuentaRegresiva);
                        btn.disabled = false;
                        mensajeAlerta.innerHTML = "";
                        timeDisplay.innerHTML = "";
                    }
                }, 1000);
            }
            
            /*function bloquearBoton(tiempo, texto) 
            {
                btn.disabled = true;
                mensajeAlerta.innerHTML = texto;

                // mensajeAlerta.className = "text-danger mt-2";

                setTimeout(function() 
                {
                    btn.disabled = false;
                    mensajeAlerta.innerHTML = "";
                }, tiempo);
            }*/

            function EnviarDatos(nombre, apellido, email, telefono, asunto, descripcion, campoNombre, campoApellido, campoEmail, campoTelefono, campoAsunto, campoDescripcion)
            {
                if (nombre.length < 3 || nombre.length > 25 )
                {
                    document.getElementById('nombre').classList.add("is-invalid");
                    document.getElementById('nombre_feedback').innerHTML = "Esta mal el nombre";
                    campoNombre.focus();
                    return;
                }
                else 
                {   
                    document.getElementById('nombre_feedback').innerHTML = "";
                    document.getElementById('nombre').classList.remove("is-invalid");
                    document.getElementById('nombre').classList.add("is-valid");
                    if (apellido.length < 4 || apellido.length > 40)
                    {
                        document.getElementById('apellido').classList.add("is-invalid");
                        document.getElementById('apellido_feedback').innerHTML = "Esta mal el apellido";
                        campoApellido.focus();
                        return;
                    }
                    else 
                    {
                        document.getElementById('apellido').classList.remove("is-invalid");
                        document.getElementById('apellido_feedback').innerHTML = "";
                        document.getElementById('apellido').classList.add("is-valid");
                        if (!(/^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i.test(email)))
                        {
                            document.getElementById('email').classList.add("is-invalid");
                            document.getElementById('email_feedback').innerHTML = "Esta mal el correo";
                            campoEmail.focus();
                            return;
                        } 
                        else 
                        {
                            document.getElementById('email').classList.remove("is-invalid");
                            document.getElementById('email_feedback').innerHTML = "";
                            document.getElementById('email').classList.add("is-valid");
                            if (telefono.length < 10 || telefono.length > 10)
                            {
                                document.getElementById('telefono').classList.add("is-invalid");
                                document.getElementById('telefono_feedback').innerHTML = "Esta mal el telefono";
                                campoTelefono.focus();
                                return;
                            }
                            else 
                            {
                                document.getElementById('telefono').classList.remove("is-invalid");
                                document.getElementById('telefono_feedback').innerHTML = "";
                                document.getElementById('telefono').classList.add("is-valid");
                                if (asunto.length < 5 || asunto.length > 30)
                                {
                                    document.getElementById('asunto').classList.add("is-invalid");
                                    document.getElementById('asunto_feedback').innerHTML = "Esta mal el asunto";
                                    campoAsunto.focus();
                                    return;
                                }
                                else
                                {
                                    document.getElementById('asunto').classList.remove("is-invalid");
                                    document.getElementById('asunto_feedback').innerHTML = "";
                                    document.getElementById('asunto').classList.add("is-valid");
                                    if (descripcion.length < 25)
                                    {
                                        document.getElementById('descripcion').classList.add("is-invalid");
                                        document.getElementById('descripcion_feedback').innerHTML = "Esta mal la descripcion";
                                        campoDescripcion.focus();
                                        return;
                                    }
                                    else
                                    {
                                        document.getElementById('descripcion').classList.remove("is-invalid");
                                        document.getElementById('descripcion_feedback').innerHTML = "";
                                        document.getElementById('descripcion').classList.add("is-valid");
                                    }
                                }
                            }
                        }
                    }
                }

                fetch('valida.php', 
                {
                    method: 'POST',
                    headers: 
                    {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams
                    (
                        {
                            nombre: nombre,
                            apellido: apellido,
                            email: email,
                            telefono: telefono,
                            asunto: asunto,
                            descripcion: descripcion
                        }
                    )
                })
                .then(response => response.json()) 
                .then(data => 
                {    
                    if (data.status === 'ok') 
                    {
                        console.log('Datos enviados correctamente');
                        mensaje.innerHTML = "";
                        // window.location.href = 'valida.php'; 
                    } 
                    else
                    {
                        //console.log('Error: ' + data.msg);
                        mensaje.innerHTML = data.msg;
                    }
                })
                .catch(error => console.error('Error:', error));
            }        
        </script>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>