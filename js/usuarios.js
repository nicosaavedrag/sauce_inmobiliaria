document.addEventListener("DOMContentLoaded", () => {
    cargarUsuarios();

    // Que el botón "Nuevo" abra el registro público
    const btnNuevo = document.querySelector('.btn-buscar');
    if (btnNuevo) {
        btnNuevo.addEventListener('click', () => {
            window.location.href = 'registro-gestor.html';
        });
    }
});

async function cargarUsuarios() {
    const tbody = document.querySelector('tbody');
    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Cargando usuarios...</td></tr>';

    try {
        const res = await fetch('obtener_usuarios.php');
        const result = await res.json();

        if (!result.success) {
            tbody.innerHTML = `<tr><td colspan="5" style="color:red;text-align:center;">${result.message}</td></tr>`;
            return;
        }

        let html = '';
        result.data.forEach(u => {
            let badge = '';
            if (u.estado === 'activo') badge = '<span class="tag activa">Activo</span>';
            else if (u.estado === 'pendiente') badge = '<span class="tag pendiente" style="background:#fca311;color:black;">Pendiente</span>';
            else badge = `<span class="tag" style="background:#e63946;color:white;">${u.estado.toUpperCase()}</span>`;

            let botones = '';
            if (u.estado === 'pendiente' || u.estado === 'inactivo' || u.estado === 'rechazado') {
                botones += `<button class="btn-accion enable" onclick="accionUsuario(${u.id}, '${u.tabla}', 'activar')">Habilitar</button> `;
            } else {
                if (u.tipo !== 'admin') { // El admin no se puede banear a sí mismo
                    botones += `<button class="btn-accion baja" onclick="accionUsuario(${u.id}, '${u.tabla}', 'baja')">Dar de Baja</button> `;
                }
            }
            if (u.tipo !== 'admin') {
                botones += `<button class="btn-accion delete" onclick="accionUsuario(${u.id}, '${u.tabla}', 'eliminar')">Eliminar</button>`;
            }

            html += `<tr>
                <td>${u.rut || 'N/A'}</td>
                <td>${u.nombre} <br><small style="color:gray;">${u.email}</small></td>
                <td>${u.tipo.toUpperCase()}</td>
                <td>${badge}</td>
                <td>${botones}</td>
            </tr>`;
        });
        tbody.innerHTML = html;

    } catch (error) {
        tbody.innerHTML = '<tr><td colspan="5" style="color:red;text-align:center;">Error de conexión.</td></tr>';
    }
}

function accionUsuario(id, tabla, accion) {
    let titulo = ''; let texto = ''; let colorBtn = '#1b4332';
    if (accion === 'activar') { titulo = '¿Habilitar Usuario?'; texto = 'El usuario podrá iniciar sesión.'; }
    if (accion === 'baja') { titulo = '¿Dar de Baja?'; texto = 'El usuario perderá el acceso.'; colorBtn = '#e63946'; }
    if (accion === 'eliminar') { titulo = '¿Eliminar?'; texto = 'Borrarás este registro para siempre.'; colorBtn = '#d90429'; }

    Swal.fire({
        title: titulo, text: texto, icon: 'warning',
        showCancelButton: true, confirmButtonColor: colorBtn,
        cancelButtonText: 'Cancelar', confirmButtonText: 'Sí, aplicar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const res = await fetch('accion_usuario.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, tabla, accion })
            });
            const data = await res.json();
            if (data.success) {
                Swal.fire('¡Listo!', data.message, 'success');
                cargarUsuarios(); 
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }
    });
}