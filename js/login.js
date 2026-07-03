document.addEventListener('DOMContentLoaded', function() {
    const formLogin = document.getElementById('formLogin');
    const inputUsuario = document.getElementById('usuario');
    const inputContrasena = document.getElementById('contrasena');

    // ── ALERTAS DE SEGURIDAD Y CIERRE DE SESIÓN ──
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error') === 'auth') {
        Swal.fire({
            icon: 'error',
            title: 'Acceso Restringido',
            text: 'Debes iniciar sesión para acceder al panel de administración.'
        });
        window.history.replaceState(null, null, window.location.pathname);
    } else if (urlParams.get('logout') === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Sesión Finalizada',
            text: 'Has cerrado sesión correctamente.',
            timer: 2000,
            showConfirmButton: false
        });
        window.history.replaceState(null, null, window.location.pathname);
    }

    // ── VALIDACIÓN Y ENVÍO DEL FORMULARIO ──
    formLogin.addEventListener('submit', async function(e) {
        e.preventDefault(); 

        const usuario = inputUsuario.value.trim();
        const contrasena = inputContrasena.value.trim();

        // 1. Validar campos en blanco
        if (usuario === '' || contrasena === '') {
            Swal.fire({ icon: 'warning', title: 'Campos vacíos', text: 'Ingresa tu usuario y contraseña.' });
            return;
        }

        // 2. Validar correo
        const arrobas = (usuario.match(/@/g) || []).length;
        if (arrobas !== 1 || usuario.split('@')[0].length < 3 || !usuario.split('@')[1].includes('.')) {
            Swal.fire({ icon: 'error', title: 'Correo inválido', text: 'El formato del correo es incorrecto.' });
            return;
        }

        // 3. Validar contraseña robusta
        if (contrasena.length < 8 || !/[A-Z]/.test(contrasena) || !/[a-z]/.test(contrasena) || !/[\!@#\$%\^&\*\(\)_\+\-\=\[\]\{\};':",\./<>\?\\\|`~]/.test(contrasena)) {
            Swal.fire({ icon: 'error', title: 'Contraseña inválida', text: 'Debe tener mín. 8 caracteres, mayúscula, minúscula y un carácter especial.' });
            return;
        }

        // 4. Consulta a la base de datos con AJAX (fetch)
        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ usuario, contrasena })
            });

            const result = await response.json();

            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Acceso autorizado',
                    text: 'Iniciando sesión...',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'dashboard.php'; // Redirigimos al archivo PHP protegido
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Acceso denegado', text: result.message });
            }
        } catch (error) {
            console.error("Error en petición fetch:", error);
            Swal.fire({ icon: 'error', title: 'Falla del servidor', text: 'No se pudo conectar con la base de datos.' });
        }
    });
});