<?php
session_start();
if (!isset($_SESSION['ID'])) {
    header("Location: index.html?error=auth");
    exit();
}
$rol = strtolower($_SESSION['rol'] ?? '');
$esAdmin = ($rol === 'admin' || $rol === 'administrador') ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Propiedades - Sauce Inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        #formularioPropiedad { display: none; margin-top: 2rem; }
        .tabla-gestion img { width: 50px; height: 50px; object-fit: cover; cursor: pointer; }
        .radio-group { margin-bottom: 8px; }
        .radio-group label { margin-right: 15px; }
        .ubicacion-selects { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        @media(max-width:768px){ .ubicacion-selects { grid-template-columns: 1fr; } }
    </style>
    <script> const ES_ADMIN = <?php echo $esAdmin; ?>; </script>
</head>
<body class="bg-dashboard">
    <header class="header-principal">
        <h1>Sauce - Administración de Propiedades</h1>
        <a href="dashboard.php" class="btn-ver-mas">Volver al Panel</a>
    </header>

    <main class="dashboard-main">
        <section class="seccion-tabla">
            <div class="header-tabla">
                <h3>Listado de Propiedades</h3>
                <button class="btn-buscar" id="btnNuevaPropiedad" type="button">+ Nueva Propiedad</button>
            </div>
            <div style="overflow-x: auto;">
                <table class="tabla-gestion" id="tablaPropiedades">
                    <thead>
                        <tr>
                            <th>ID</th><th>Tipo</th><th>Descripción</th><th>Dorm.</th><th>Baños</th>
                            <th>Área Const.</th><th>Precio CLP</th><th>Ubicación</th><th>Portada</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyPropiedades">
                        <tr><td colspan="10">Cargando...</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card-form form-ancho" id="formularioPropiedad">
            <h3 id="formTitulo">Nueva Publicación de Inmueble</h3>
            <form class="grid-form" id="formPropiedad" enctype="multipart/form-data">
                <input type="hidden" id="propiedad_id" name="propiedad_id">
                
                <?php if ($esAdmin === 'true'): ?>
                <div class="grupo-input full-width">
                    <label style="color:#d90429; font-weight:bold;">Asignar a Propietario (Requerido por Admin):</label>
                    <select id="propietario_id" name="propietario_id" class="form-control" required>
                        <option value="">Cargando propietarios...</option>
                    </select>
                </div>
                <?php else: ?>
                    <input type="hidden" id="propietario_id" name="propietario_id" value="<?php echo $_SESSION['ID']; ?>">
                <?php endif; ?>

                <div class="grupo-input">
                    <label>Tipo de Propiedad:</label>
                    <select id="tipo_propiedad" name="tipo_propiedad" required>
                        <option value="">Seleccione...</option>
                        <option value="casa">Casa</option>
                        <option value="departamento">Departamento</option>
                        <option value="terreno">Terreno</option>
                    </select>
                </div>
                <div class="grupo-input">
                    <label>Precio $ CLP:</label>
                    <input type="number" id="precio_clp" name="precio_clp" required>
                </div>
                <div class="grupo-input">
                    <label>Precio UF:</label>
                    <input type="text" id="precio_uf" name="precio_uf" readonly>
                </div>
                <!-- CAMBIO: min="0" para permitir terrenos -->
                <div class="grupo-input">
                    <label>Dormitorios:</label>
                    <input type="number" id="dormitorios" name="dormitorios" required min="0">
                </div>
                <div class="grupo-input">
                    <label>Baños:</label>
                    <input type="number" id="banios" name="banios" required min="0">
                </div>
                <div class="grupo-input">
                    <label>Área Construida (m²):</label>
                    <input type="number" id="area_construida" name="area_construida" required min="0">
                </div>
                <div class="grupo-input">
                    <label>Área total terreno (m²):</label>
                    <input type="number" id="area_total" name="area_total" required min="1">
                </div>
                <div class="grupo-input">
                    <label>Fecha Publicación:</label>
                    <input type="date" id="fecha_publicacion" name="fecha_publicacion" required>
                </div>
                <div class="grupo-input">
                    <label>Solicitar Visita:</label>
                    <select id="solicitar_visita" name="solicitar_visita" required>
                        <option value="">Seleccione...</option>
                        <option value="si">Disponible</option>
                        <option value="no">No Disponible</option>
                    </select>
                </div>

                <div class="grupo-input full-width">
                    <label><strong>Ubicación de la propiedad:</strong></label>
                    <div class="ubicacion-selects">
                        <div>
                            <label style="font-size:.85rem; color:#555;">Provincia:</label>
                            <select id="provincia" name="provincia" required>
                                <option value="">Seleccione provincia...</option>
                                <option value="Elqui">Elqui</option>
                                <option value="Limarí">Limarí</option>
                                <option value="Choapa">Choapa</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:.85rem; color:#555;">Comuna:</label>
                            <select id="comuna" name="comuna" required>
                                <option value="">Seleccione comuna...</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:.85rem; color:#555;">Sector:</label>
                            <select id="sector" name="sector">
                                <option value="">Seleccione sector...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grupo-input full-width">
                    <label>Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="3" required></textarea>
                </div>

                <div class="opciones-check full-width">
                    <div style="margin-bottom: 10px;"><strong>Indique si la propiedad cuenta con (Sí/No):</strong></div>
                    <div class="radio-group"><label>Bodega:</label> <label><input type="radio" name="bodega" value="1" required> Sí</label> <label><input type="radio" name="bodega" value="0"> No</label></div>
                    <div class="radio-group"><label>Estacionamiento:</label> <label><input type="radio" name="estacionamiento" value="1" required> Sí</label> <label><input type="radio" name="estacionamiento" value="0"> No</label></div>
                    <div class="radio-group"><label>Piscina:</label> <label><input type="radio" name="piscina" value="1" required> Sí</label> <label><input type="radio" name="piscina" value="0"> No</label></div>
                    <div class="radio-group"><label>Cocina amoblada:</label> <label><input type="radio" name="cocina_amoblada" value="1" required> Sí</label> <label><input type="radio" name="cocina_amoblada" value="0"> No</label></div>
                    <div class="radio-group"><label>Antejardín:</label> <label><input type="radio" name="antejardin" value="1" required> Sí</label> <label><input type="radio" name="antejardin" value="0"> No</label></div>
                    <div class="radio-group"><label>Patio Trasero:</label> <label><input type="radio" name="patio_trasero" value="1" required> Sí</label> <label><input type="radio" name="patio_trasero" value="0"> No</label></div>
                    <div class="radio-group"><label>Logia:</label> <label><input type="radio" name="logia" value="1" required> Sí</label> <label><input type="radio" name="logia" value="0"> No</label></div>
                </div>

                <div class="grupo-input full-width">
                    <label>Fotografías (máx 10):</label>
                    <input type="file" id="fotografias" name="fotografias[]" multiple accept="image/*">
                    
                    <div id="caja_borrar_fotos" style="display:none; background:#ffe3e3; padding:10px; border-radius:5px; margin-top:10px; border:1px solid #ffb3b3;">
                        <label style="color:#d90429; font-weight:bold; cursor:pointer; margin:0;">
                            <input type="checkbox" id="borrar_fotos_viejas" name="borrar_fotos_viejas" value="1"> 
                            🗑️ Eliminar la galería anterior (Selecciona esto si vas a subir fotos nuevas)
                        </label>
                    </div>

                    <div class="galeria-preview" id="galeria-preview"></div>
                </div>

                <button type="submit" class="btn-primario">Guardar Propiedad</button>
                <button type="button" id="btnCancelar" class="btn-secundario">Cancelar</button>
            </form>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- RUTA CORREGIDA: Apunta al archivo suelto -->
    <script>
    const UBICACION_DATA = {
        "Elqui": { "La Serena": ["El Milagro","Puertas del Mar","Centro"], "Coquimbo": ["La Herradura","Tierras Blancas","Centro"], "Vicuña": ["Centro"], "Paihuano": ["Centro"], "Andacollo": ["Centro"], "La Higuera": ["Centro"] },
        "Limarí": { "Ovalle": ["Centro"], "Combarbalá": ["Centro"], "Monte Patria": ["Centro"], "Punitaqui": ["Centro"], "Río Hurtado": ["Centro"] },
        "Choapa": { "Illapel": ["Centro"], "Salamanca": ["Centro"], "Los Vilos": ["Centro"], "Canela": ["Centro"] }
    };
    document.getElementById('provincia').addEventListener('change', function() {
        const selCom = document.getElementById('comuna'); const selSec = document.getElementById('sector');
        selCom.innerHTML = '<option value="">Seleccione comuna...</option>'; selSec.innerHTML = '<option value="">Seleccione sector...</option>';
        if (!this.value || !UBICACION_DATA[this.value]) return;
        Object.keys(UBICACION_DATA[this.value]).forEach(com => selCom.appendChild(new Option(com, com)));
    });
    document.getElementById('comuna').addEventListener('change', function() {
        const prov = document.getElementById('provincia').value; const selSec = document.getElementById('sector');
        selSec.innerHTML = '<option value="">Seleccione sector...</option>';
        if (!prov || !this.value || !UBICACION_DATA[prov]?.[this.value]) return;
        UBICACION_DATA[prov][this.value].forEach(sec => selSec.appendChild(new Option(sec, sec)));
    });
    window.restaurarUbicacion = function(p, c, s) {
        const sP = document.getElementById('provincia'); const sC = document.getElementById('comuna'); const sS = document.getElementById('sector');
        sP.value = p; sP.dispatchEvent(new Event('change'));
        setTimeout(() => { sC.value = c; sC.dispatchEvent(new Event('change')); setTimeout(() => { sS.value = s; }, 50); }, 50);
    };
    </script>
    <script src="propiedades.js"></script>
</body>
</html>