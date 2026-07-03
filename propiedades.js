const UF_VALUE = 35000;
let galeriaImagenes = [];
let galeriaIndiceActual = 0;

if (typeof ES_ADMIN !== 'undefined' && ES_ADMIN) cargarPropietarios();

async function cargarPropietarios() {
    const selectProp = document.getElementById('propietario_id');
    if (!selectProp) return;
    try {
        const res = await fetch('obtener_propietarios.php');
        const data = await res.json();
        if (data.success) {
            let options = '<option value="">Seleccione al propietario...</option>';
            data.data.forEach(p => options += `<option value="${p.id}">${p.nombre} (${p.email})</option>`);
            selectProp.innerHTML = options;
        }
    } catch(e) { console.error(e); }
}

const fechaPubInput = document.getElementById('fecha_publicacion');
if (fechaPubInput) fechaPubInput.max = new Date().toISOString().split('T')[0];

window.abrirGaleria = function(indice) {
    if (!galeriaImagenes.length) return;
    galeriaIndiceActual = indice; _renderCarrusel();
};

window.verImagenGrande = function(url) {
    const idx = galeriaImagenes.indexOf(url);
    abrirGaleria(idx >= 0 ? idx : 0);
};

function _renderCarrusel() {
    const total = galeriaImagenes.length;
    const url = galeriaImagenes[galeriaIndiceActual] || 'img/default.jpg';
    const htmlCarrusel = `
        <div id="swal-carrusel" style="position:relative;user-select:none;">
            <img id="swal-img-principal" src="${url}" style="width:100%;max-height:65vh;object-fit:contain;border-radius:6px;display:block;">
            <p style="text-align:center;margin-top:8px;">${galeriaIndiceActual + 1} / ${total}</p>
        </div>`;
    Swal.fire({ html: htmlCarrusel, showConfirmButton: true, confirmButtonText: 'Cerrar', width: '700px' });
}

const form = document.getElementById('formPropiedad');
const tablaBody = document.getElementById('tbodyPropiedades');
const btnNueva = document.getElementById('btnNuevaPropiedad');
const btnCancelar = document.getElementById('btnCancelar');
const formularioSection = document.getElementById('formularioPropiedad');
const formTitulo = document.getElementById('formTitulo');
const precioClpInput = document.getElementById('precio_clp');
const precioUfInput = document.getElementById('precio_uf');
const fotosInput = document.getElementById('fotografias');
const galeriaPreview = document.getElementById('galeria-preview');

// ── NUEVO: Control dinámico para Terrenos ──
const tipoPropiedadSelect = document.getElementById('tipo_propiedad');
const inputDorm = document.getElementById('dormitorios');
const inputBanios = document.getElementById('banios');
const inputAreaC = document.getElementById('area_construida');

if (tipoPropiedadSelect) {
    tipoPropiedadSelect.addEventListener('change', function() {
        if (this.value === 'terreno') {
            inputDorm.value = 0; inputDorm.min = 0; inputDorm.readOnly = true;
            inputBanios.value = 0; inputBanios.min = 0; inputBanios.readOnly = true;
            inputAreaC.value = 0; inputAreaC.min = 0; inputAreaC.readOnly = true;
        } else {
            inputDorm.readOnly = false; inputDorm.min = 1; if(inputDorm.value == 0) inputDorm.value = '';
            inputBanios.readOnly = false; inputBanios.min = 1; if(inputBanios.value == 0) inputBanios.value = '';
            inputAreaC.readOnly = false; inputAreaC.min = 1; if(inputAreaC.value == 0) inputAreaC.value = '';
        }
    });
}

if (precioClpInput) {
    precioClpInput.addEventListener('input', function() {
        const clp = parseFloat(this.value);
        precioUfInput.value = (!isNaN(clp) && clp > 0) ? (clp / UF_VALUE).toFixed(2) : '';
    });
}

if (fotosInput) {
    fotosInput.addEventListener('change', function() {
        galeriaPreview.innerHTML = ''; galeriaImagenes = [];
        const files = Array.from(this.files);
        if (files.length > 10) { Swal.fire('Error', 'Máximo 10 imágenes', 'error'); this.value = ''; return; }
        
        const permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        for(let f of files) {
            if(!permitidos.includes(f.type)) {
                Swal.fire('Formato Inválido', 'Solo JPG, JPEG, PNG o WEBP', 'error'); this.value = ''; return;
            }
        }

        let cargadas = 0; const urls = new Array(files.length);
        files.forEach((file, idx) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    urls[idx] = ev.target.result; cargadas++;
                    if (cargadas === files.length) {
                        galeriaImagenes = urls.filter(Boolean);
                        _construirMiniaturas(galeriaPreview, galeriaImagenes);
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

function _construirMiniaturas(contenedor, imagenes) {
    contenedor.innerHTML = '<div style="margin-top:10px; font-weight:bold; color:#2d6a4f; font-size:0.9rem;">⭐ Selecciona la Imagen Principal (Portada):</div>';
    const flex = document.createElement('div');
    flex.style.cssText = 'display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;';
    
    imagenes.forEach((src, i) => {
        const div = document.createElement('div');
        div.style.textAlign = 'center';
        
        const img = document.createElement('img');
        img.src = src; 
        img.style.cssText = 'cursor:pointer;width:80px;height:80px;object-fit:cover;border:2px solid #b7e4c7;border-radius:5px;';
        img.addEventListener('click', () => window.abrirGaleria(i));
        
        const radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'img_principal';
        radio.value = i;
        if (i === 0) radio.checked = true; 
        radio.style.cssText = 'display:block; margin: 5px auto; transform: scale(1.3); cursor:pointer;';
        
        div.appendChild(img); div.appendChild(radio); flex.appendChild(div);
    });
    contenedor.appendChild(flex);
}

async function cargarPropiedades() {
    try {
        const res = await fetch('obtener_propiedades.php');
        const props = await res.json();
        if (!Array.isArray(props) || props.length === 0) {
            tablaBody.innerHTML = '<tr><td colspan="10" style="text-align:center;">No hay propiedades registradas.</td></tr>'; return;
        }
        let html = '';
        props.forEach(p => {
            const imgSrc = (p.imagen && p.imagen !== '') ? p.imagen : 'img/default.jpg';
            html += `<tr>
                <td>${p.id}</td><td>${p.tipo}</td><td>${p.descripcion}</td><td>${p.dormitorios}</td><td>${p.banios}</td>
                <td>${p.area_construida} m²</td><td>$${p.precio_clp}</td><td style="font-size:.82rem;">${p.ubicacion || '—'}</td>
                <td><img src="${imgSrc}" width="50" height="50" style="object-fit:cover;cursor:pointer;border-radius:4px;" onclick="galeriaImagenes=['${imgSrc}'];window.abrirGaleria(0)"></td>
                <td><button class="btn-accion edit" data-id="${p.id}">Editar</button> <button class="accion baja" data-id="${p.id}">Eliminar</button></td>
            </tr>`;
        });
        tablaBody.innerHTML = html;
        document.querySelectorAll('.btn-accion.edit').forEach(btn => btn.addEventListener('click', () => editarPropiedad(btn.dataset.id)));
        document.querySelectorAll('.accion.baja').forEach(btn => btn.addEventListener('click', () => eliminarPropiedad(btn.dataset.id)));
    } catch (error) { tablaBody.innerHTML = '<tr><td colspan="10" style="color:red;text-align:center;">Error al cargar datos.</td></tr>'; }
}

async function eliminarPropiedad(id) {
    const confirm = await Swal.fire({ title: '¿Eliminar propiedad?', text: 'Esta acción no se puede deshacer.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#e63946', cancelButtonText: 'Cancelar' });
    if (!confirm.isConfirmed) return;
    const res = await fetch('eliminar_propiedad.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
    const data = await res.json();
    if (data.success) { Swal.fire('Eliminada', '', 'success'); cargarPropiedades(); } else { Swal.fire('Error', data.message, 'error'); }
}

async function editarPropiedad(id) {
    const res = await fetch(`obtener_propiedad_por_id.php?id=${id}`);
    const prop = await res.json();
    if (!prop.id) return;
    const setValorSeguro = (idDOM, valor) => { const elemento = document.getElementById(idDOM); if (elemento) elemento.value = valor; };
    
    // Primero seteamos el tipo y disparamos el cambio para bloquear/desbloquear los campos
    setValorSeguro('tipo_propiedad', prop.tipo_propiedad);
    const selTipo = document.getElementById('tipo_propiedad');
    if (selTipo) selTipo.dispatchEvent(new Event('change'));

    // Ahora inyectamos los datos reales
    setValorSeguro('propiedad_id', prop.id); 
    setValorSeguro('precio_clp', prop.precio_clp); setValorSeguro('precio_uf', prop.precio_uf);
    setValorSeguro('dormitorios', prop.dormitorios); setValorSeguro('banios', prop.banios);
    setValorSeguro('area_construida', prop.area_construida); setValorSeguro('area_total', prop.area_total);
    setValorSeguro('fecha_publicacion', prop.fecha_publicacion); setValorSeguro('solicitar_visita', prop.solicitar_visita);
    setValorSeguro('descripcion', prop.descripcion);
    if (typeof ES_ADMIN !== 'undefined' && ES_ADMIN) setValorSeguro('propietario_id', prop.propietario_id);

    if (typeof window.restaurarUbicacion === 'function') window.restaurarUbicacion(prop.provincia || '', prop.comuna || '', prop.sector || '');
    ['bodega','estacionamiento','piscina','cocina_amoblada','antejardin','patio_trasero','logia'].forEach(campo => { const radio = document.querySelector(`input[name="${campo}"][value="${prop[campo]}"]`); if (radio) radio.checked = true; });
    
    galeriaImagenes = (prop.imagenes && prop.imagenes.length) ? prop.imagenes : [];
    _construirMiniaturas(galeriaPreview, galeriaImagenes);
    
    const cajaBorrar = document.getElementById('caja_borrar_fotos');
    if (cajaBorrar) {
        if (galeriaImagenes.length > 0) { cajaBorrar.style.display = 'block'; document.getElementById('borrar_fotos_viejas').checked = false; }
        else { cajaBorrar.style.display = 'none'; }
    }

    formTitulo.innerText = 'Editar Propiedad'; formularioSection.style.display = 'block'; window.scrollTo({ top: 0, behavior: 'smooth' });
}

if (btnNueva) {
    btnNueva.addEventListener('click', () => {
        form.reset(); document.getElementById('propiedad_id').value = '';
        galeriaPreview.innerHTML = ''; galeriaImagenes = [];
        const cajaBorrar = document.getElementById('caja_borrar_fotos');
        if (cajaBorrar) cajaBorrar.style.display = 'none';
        formTitulo.innerText = 'Nueva Publicación de Inmueble'; formularioSection.style.display = 'block'; window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

if (btnCancelar) {
    btnCancelar.addEventListener('click', () => { formularioSection.style.display = 'none'; form.reset(); galeriaPreview.innerHTML = ''; });
}

if (form) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errores = []; const getVal = id => document.getElementById(id) ? document.getElementById(id).value : '';
        
        if (!getVal('tipo_propiedad')) errores.push('Tipo propiedad'); if (!getVal('precio_clp')) errores.push('Precio CLP');
        if (!getVal('descripcion').trim()) errores.push('Descripción');
        if (!getVal('fecha_publicacion')) errores.push('Fecha publicación');
        if (getVal('fecha_publicacion') > new Date().toISOString().split('T')[0]) errores.push('La fecha no puede estar en el futuro');
        
        if (typeof ES_ADMIN !== 'undefined' && ES_ADMIN) {
            if (!getVal('propietario_id')) errores.push('Debe asignar un propietario');
        }

        // Validación dinámica de Habitaciones
        const tipoP = getVal('tipo_propiedad');
        const dormP = getVal('dormitorios');
        const banP = getVal('banios');
        const areaCP = getVal('area_construida');

        if (tipoP === 'terreno') {
            if (dormP === '') errores.push('Dormitorios');
            if (banP === '') errores.push('Baños');
            if (areaCP === '') errores.push('Área construida');
        } else {
            if (!dormP || parseInt(dormP) <= 0) errores.push('Dormitorios (mínimo 1)');
            if (!banP || parseInt(banP) <= 0) errores.push('Baños (mínimo 1)');
            if (!areaCP || parseFloat(areaCP) <= 0) errores.push('Área construida (mínimo 1)');
        }

        if (errores.length) { Swal.fire('Faltan datos', errores.join(' | '), 'warning'); return; }

        const formData = new FormData(form);
        try {
            const res  = await fetch('guardar_propiedad.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                await Swal.fire('¡Guardado!', data.message, 'success');
                formularioSection.style.display = 'none'; form.reset(); galeriaPreview.innerHTML = '';
                cargarPropiedades();
            } else { Swal.fire('Error', data.message, 'error'); }
        } catch(err) { Swal.fire('Error', 'No se pudo conectar.', 'error'); }
    });
}
cargarPropiedades();
