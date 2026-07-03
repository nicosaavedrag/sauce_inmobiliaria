// ── FUNCIÓN 1: Valida que el campo no esté vacío ──────────────────
function campoObligatorio(input) {
    return (input.trim() === "") ? [false, "Campo es obligatorio"] : [true, ""];
}

// ── FUNCIÓN 3: Validación de RUT chileno con dígito verificador ──
function validarRut(rutCompleto) {
    var rut = rutCompleto.trim().toLowerCase().replace(/\./g, '');
    if (!/^[0-9]{7,8}-[0-9k]$/.test(rut)) {
        return [false, "Formato inválido. Ejemplo: 19599335-1 ó 19.599.335-1"];
    }
    var partes = rut.split('-');
    var cuerpo = partes[0], dvIngresado = partes[1];
    var suma = 0, multiplo = 2;
    for (var i = cuerpo.length - 1; i >= 0; i--) {
        suma += parseInt(cuerpo[i]) * multiplo;
        multiplo = multiplo < 7 ? multiplo + 1 : 2;
    }
    var dvCalculado = 11 - (suma % 11);
    var dvReal = (dvCalculado === 11) ? '0' : (dvCalculado === 10) ? 'k' : String(dvCalculado);
    
    if (dvIngresado !== dvReal) return [false, "El dígito verificador es incorrecto"];
    return [true, ""];
}

// ── FUNCIÓN 4: Valida estructura de email (CORREGIDA CON REGEX) ──
function validarEmail(email) {
    var regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!regex.test(email)) {
        return [false, "Ingresa un correo válido (ejemplo: nombre@correo.cl)"];
    }
    return [true, ""];
}

// ── FUNCIÓN 5: BLINDAJE DE NOMBRE SIN NÚMEROS ─────────────────────
function validarNombreCompleto(nombre) {
    if (/\d/.test(nombre)) {
        return [false, "El nombre no puede contener números"];
    }
    var normalizado = nombre.trim().replace(/\s+/g, " ");
    var palabras = normalizado.split(" ").filter(p => p.length > 0);
    if (palabras.length < 3) {
        return [false, "Ingresa al menos un nombre y tus dos apellidos"];
    }
    return [true, ""];
}

// ── FUNCIÓN NUEVA: VALIDAR MAYORÍA DE EDAD (CORREGIDA) ────────────
function validarFechaPasada(fecha) {
    if (!fecha) return [false, "La fecha es obligatoria"];
    
    var fechaNac = new Date(fecha);
    var hoy = new Date();
    
    var edad = hoy.getFullYear() - fechaNac.getFullYear();
    var m = hoy.getMonth() - fechaNac.getMonth();
    
    if (m < 0 || (m === 0 && hoy.getDate() < fechaNac.getDate())) {
        edad--;
    }
    
    if (edad < 18) {
        return [false, "Debes ser mayor de 18 años para registrarte"];
    }
    return [true, ""];
}

// ── FUNCIÓN 6: Validación de Contraseña Robusta ───────────────────
function validarPasswordRobusta(password) {
    if (password.length < 8) return [false, "Mínimo 8 caracteres."];
    if (!/[A-Z]/.test(password)) return [false, "Debe contener al menos una mayúscula."];
    if (!/[a-z]/.test(password)) return [false, "Debe contener al menos una minúscula."];
    if (!/[\!@#\$%\^&\*\(\)_\+\-\=\[\]\{\};':",\./<>\?\\\|`~]/.test(password)) {
        return [false, "Debe contener al menos un carácter especial."];
    }
    return [true, ""];
}

// ── FUNCIÓN 7: Valida teléfono (Formato Estricto Chileno) ─────────────
function validarTelefono(tel) {
    var esObligatorio = campoObligatorio(tel);
    if (!esObligatorio[0]) return esObligatorio;
    
    // Regex estricto: Obligatorio empezar con +569 y estar seguido de 8 dígitos exactos.
    var regex = /^\+569\d{8}$/;
    
    if (!regex.test(tel.trim())) {
        return [false, "Formato inválido. Debe incluir el prefijo, ej: +56962273407"];
    }
    
    return [true, ""];
}

// ── FUNCIÓN 8: Valida archivo PDF ─────────────────────────────────
function validarPDF(archivo) {
    if (!archivo) return [false, "Debe adjuntar el certificado"];
    if (archivo.size === 0) return [false, "El archivo está vacío"];
    var extension = archivo.name.split(".").pop().toLowerCase();
    if (extension !== "pdf") return [false, "Solo se aceptan archivos PDF"];
    return [true, ""];
}

function activarBoton() {
    var btn = document.getElementById("btnEnviar");
    if (btn) btn.disabled = false;
}

function mostrarResultado(inputId, validaId, resultado) {
    var input = document.getElementById(inputId);
    var divValidacion = document.getElementById(validaId);
    if (resultado[0]) {
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        if (divValidacion) divValidacion.innerHTML = "";
    } else {
        input.classList.remove("is-valid");
        input.classList.add("is-invalid");
        if (divValidacion) {
            divValidacion.innerHTML = resultado[1];
            divValidacion.style.color = "red";
        }
    }
    activarBoton();
}

// Vinculación de Eventos
var inputRut = document.getElementById("rut");
var inputNombre = document.getElementById("nombre");
var inputFecha = document.getElementById("fecha_nac");
var inputEmail = document.getElementById("email");
var inputPassword = document.getElementById("password");
var inputSexo = document.getElementById("sexo");
var inputTelefono = document.getElementById("telefono");
var inputCertificado = document.getElementById("certificado");
var btnEnviar = document.getElementById("btnEnviar");

if (btnEnviar) btnEnviar.removeAttribute("disabled");

if (inputRut) {
    inputRut.addEventListener("keydown", function (event) {
        var key = event.key.toLowerCase();
        var ctrl = ["backspace", "delete", "arrowleft", "arrowright", "tab", "home", "end"];
        if (ctrl.includes(key) || /[0-9k\-\.]/.test(key)) return;
        event.preventDefault();
    });
    inputRut.addEventListener("blur", function () {
        var resultado = campoObligatorio(this.value);
        if (resultado[0]) resultado = validarRut(this.value);
        mostrarResultado("rut", "validaRut", resultado);
    });
}
if (inputNombre) {
    inputNombre.addEventListener("blur", function () {
        var resultado = campoObligatorio(this.value);
        if (resultado[0]) resultado = validarNombreCompleto(this.value);
        mostrarResultado("nombre", "validaNombre", resultado);
    });
}
if (inputFecha) {
    var fechaMax = new Date();
    fechaMax.setFullYear(fechaMax.getFullYear() - 18);
    inputFecha.max = fechaMax.toISOString().split('T')[0];

    inputFecha.addEventListener("blur", function () {
        var resultado = campoObligatorio(this.value);
        if (resultado[0]) resultado = validarFechaPasada(this.value);
        mostrarResultado("fecha_nac", "validaFecha", resultado);
    });
}
if (inputEmail) {
    inputEmail.addEventListener("blur", function () {
        var resultado = campoObligatorio(this.value);
        if (resultado[0]) resultado = validarEmail(this.value);
        mostrarResultado("email", "validaEmail", resultado);
    });
}
if (inputPassword) {
    inputPassword.addEventListener("blur", function () {
        var resultado = campoObligatorio(this.value);
        if (resultado[0]) resultado = validarPasswordRobusta(this.value);
        mostrarResultado("password", "validaPassword", resultado);
    });
}
if (inputSexo) {
    inputSexo.addEventListener("change", function () {
        var resultado = campoObligatorio(this.value);
        mostrarResultado("sexo", "validaSexo", resultado);
    });
}
if (inputTelefono) {
    inputTelefono.addEventListener("blur", function () {
        var resultado = validarTelefono(this.value);
        mostrarResultado("telefono", "validaTelefono", resultado);
    });
}
if (inputCertificado) {
    inputCertificado.addEventListener("change", function () {
        var archivo = this.files[0];
        var resultado = validarPDF(archivo);
        var divValidacion = document.getElementById("validaCertificado");
        if (resultado[0]) {
            this.classList.add("is-valid"); this.classList.remove("is-invalid");
            if (divValidacion) divValidacion.innerHTML = "";
        } else {
            this.classList.remove("is-valid"); this.classList.add("is-invalid");
            if (divValidacion) { divValidacion.innerHTML = resultado[1]; divValidacion.style.color = "red"; }
            this.value = "";
        }
    });
}

// ── CONTROL DE ENVÍO CON ALERTAS ───────────
if (btnEnviar) {
    btnEnviar.addEventListener("click", function () {
        var rut = document.getElementById("rut").value;
        var nombre = document.getElementById("nombre").value;
        var fecha = document.getElementById("fecha_nac").value;
        var email = document.getElementById("email").value;
        var password = document.getElementById("password").value;
        var sexo = document.getElementById("sexo").value;
        var telefono = document.getElementById("telefono").value;
        var archivo = document.getElementById("certificado").files[0];

        if (!rut.trim() || !nombre.trim() || !fecha.trim() || !email.trim() || !password.trim() || !sexo.trim() || !telefono.trim() || !archivo) {
            Swal.fire({ icon: "warning", title: "Campos incompletos", text: "Completa todos los campos obligatorios." });
            return;
        }

        var okNombre = validarNombreCompleto(nombre)[0];
        var okRut = validarRut(rut)[0];
        var okFecha = validarFechaPasada(fecha)[0];
        var okEmail = validarEmail(email)[0];
        var okPass = validarPasswordRobusta(password)[0];
        var okTel = validarTelefono(telefono)[0];
        var okPdf = validarPDF(archivo)[0];

        if (!okNombre || !okRut || !okFecha || !okEmail || !okPass || !okTel || !okPdf) {
            Swal.fire({ icon: "error", title: "Datos erróneos", text: "Uno o más campos contienen errores." });
            return;
        }

        var formData = new FormData(document.getElementById("formGestor"));
        fetch("guardar_gestor.php", { method: "POST", body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: "success", title: "Enviado", text: data.message }).then(() => document.getElementById("formGestor").reset());
                } else {
                    Swal.fire({ icon: "error", title: "Error", text: data.message });
                }
            }).catch(() => Swal.fire({ icon: "error", title: "Error", text: "Sin conexión." }));
    });
}