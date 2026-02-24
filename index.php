<?php
// Iniciamos la sesión para poder guardar mensajes entre recargas (flash messages)
session_start();

// Configuración básica: Archivo donde guardaremos los datos
$archivo_datos = 'data/ofertas.json';

// --- LÓGICA DE GUARDADO (POST) ---
$mensaje = '';
$tipo_mensaje = ''; // 'success' o 'error'

// Si hay mensajes guardados en la sesión (de una recarga anterior), los recuperamos
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    // Limpiamos los mensajes para que no salgan todo el rato
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}


// Si el usuario ha enviado el formulario...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CASO 1: ELIMINAR OFERTA
    if (isset($_POST['action']) && $_POST['action'] === 'eliminar') {
        $id_eliminar = $_POST['id'] ?? '';
        
        if (!empty($id_eliminar) && file_exists($archivo_datos)) {
            $ofertas = json_decode(file_get_contents($archivo_datos), true) ?? [];
            
            // Filtramos el array para quitar la oferta con ese ID
            $ofertas_filtradas = array_filter($ofertas, function($oferta) use ($id_eliminar) {
                return $oferta['id'] !== $id_eliminar;
            });
            
            // Reindexamos el array para evitar huecos en el JSON
            $ofertas_filtradas = array_values($ofertas_filtradas);

            if (file_put_contents($archivo_datos, json_encode($ofertas_filtradas, JSON_PRETTY_PRINT))) {
                $_SESSION['mensaje'] = 'Oferta eliminada correctamente.';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al guardar los cambios.';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }
        header("Location: index.php");
        exit;
    }

    // CASO 2: CREAR NUEVA OFERTA
    // 1. Recoger los datos que vienen del formulario
    $titulo = $_POST['titulo'] ?? '';
    // Un simple truco para verificar que no esté vacío lo importante
    if (!empty($titulo)) {
        
        $nueva_oferta = [
            'id' => uniqid(), // Genera un ID único
            'titulo' => $titulo,
            'descripcion' => $_POST['descripcion'] ?? '',
            'tipo' => $_POST['tipo'] ?? 'descuento',
            'codigo' => $_POST['codigo'] ?? '', // Solo si es cupón
            'cadena' => $_POST['cadena'] ?? '',
            'provincia' => $_POST['provincia'] ?? '',
            'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
            'fecha_fin' => $_POST['fecha_fin'] ?? '',
            'precio_original' => $_POST['precio_original'] ?? 0,
            'precio_descuento' => $_POST['precio_descuento'] ?? 0,
            'enlace' => $_POST['enlace'] ?? '#',
            'usuario' => $_POST['usuario'] ?? 'Anonimo',
            'fecha_creacion' => date('Y-m-d H:i:s')
        ];

        // 2. Leer las ofertas actuales del archivo JSON
        $ofertas = [];
        if (file_exists($archivo_datos)) {
            $contenido_json = file_get_contents($archivo_datos);
            $ofertas = json_decode($contenido_json, true) ?? [];
        }

        // 3. Añadir la nueva al principio de la lista
        array_unshift($ofertas, $nueva_oferta);

        // 4. Guardar todo de nuevo en el archivo
        if (file_put_contents($archivo_datos, json_encode($ofertas, JSON_PRETTY_PRINT))) {
            // ÉXITO: Guardamos mensaje en sesión y redirigimos para limpiar el formulario
            $_SESSION['mensaje'] = '¡Oferta guardada correctamente!';
            $_SESSION['tipo_mensaje'] = 'success';
            header("Location: index.php");
            exit;
        } else {
            $mensaje = 'Error al escribir en el archivo de datos.';
            $tipo_mensaje = 'error';
        }

    } else {
        $mensaje = 'Por favor, rellena al menos el título.';
        $tipo_mensaje = 'error';
    }
}

// --- LÓGICA DE LECTURA (PARA MOSTRAR) ---
$lista_ofertas = [];
if (file_exists($archivo_datos)) {
    $contenido_json = file_get_contents($archivo_datos);
    $lista_ofertas = json_decode($contenido_json, true) ?? [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Ofertas Simplificada</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap" rel="stylesheet">
    <style>
        /* Pequeños ajustes para que se vea bien sin JS */
        .mensaje { padding: 15px; margin-bottom: 20px; border: 2px solid #333; text-align: center; font-weight: bold; }
        .mensaje.success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .mensaje.error { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
        .oferta-card { border: 4px solid #000; padding: 20px; margin-bottom: 25px; background: #fff; position: relative; box-shadow: 4px 4px 0px #eee; }
        .precio-badge { font-size: 1.5em; color: #d9381e; display: block; margin-top: 10px; font-weight: bold; }
        .precio-old { text-decoration: line-through; color: #999; font-size: 0.7em; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border: 2px solid #000; font-family: inherit; margin-left: 10px; }
        
        /* Modal Styles */
        #modal-delete {
            display: none; /* Hidden by default */
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.8);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border: 4px solid #000;
            width: 300px;
            text-align: center;
            box-shadow: 10px 10px 0px rgba(255,255,255,0.2);
        }
        .modal-buttons {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .btn-modal-cancel {
            background: #6c757d;
            color: white;
            border: 2px solid #000;
            padding: 10px 20px;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-modal-confirm {
            background: #dc3545;
            color: white;
            border: 2px solid #000;
            padding: 10px 20px;
            cursor: pointer;
            font-family: inherit;
        }
    </style>
    <script>
        function abrirModal(id) {
            document.getElementById('id_borrar').value = id;
            document.getElementById('modal-delete').style.display = 'flex';
        }
        function cerrarModal() {
            document.getElementById('modal-delete').style.display = 'none';
        }
    </script>
</head>
<body>
    <div class="monitor-scanline"></div>

    <!-- MODAL DE BORRADO -->
    <div id="modal-delete">
        <div class="modal-content">
            <h3>⚠️ ATENCIÓN</h3>
            <p>¿Seguro que quieres borrar esta oferta?</p>
            <p style="font-size: 0.8em;">Esta acción no se puede deshacer.</p>
            
            <form action="" method="POST">
                <input type="hidden" name="action" value="eliminar">
                <input type="hidden" id="id_borrar" name="id" value="">
                
                <div class="modal-buttons">
                    <button type="button" class="btn-modal-cancel" onclick="cerrarModal()">CANCELAR</button>
                    <button type="submit" class="btn-modal-confirm">BORRAR</button>
                </div>
            </form>
        </div>
    </div>
    
    <header class="main-header">
        <h1>🍕 OFERTAS PIZZERIAS 🍕</h1>
        <p class="subtitle">TUS OFERTAS DE PIZZERIAS FAVORITAS</p>
    </header>

    <main class="container">

        <!-- 1. SECCIÓN DE MENSAJES -->
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <!-- 2. FORMULARIO DE NUEVA OFERTA -->
        <section class="panel retro-border">
            <h2>📝 NUEVA OFERTA</h2>
            <!-- El formulario se envía a sí mismo (action vacío) -->
            <form action="" method="POST">
                
                <div class="form-group">
                    <label>TÍTULO:</label>
                    <input type="text" name="titulo" required placeholder="Ej: 2x1 en Medianas">
                </div>

                <div class="form-group">
                    <label>DESCRIPCIÓN:</label>
                    <textarea name="descripcion" rows="3" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>TIPO:</label>
                        <select name="tipo">
                            <option value="descuento">DESCUENTO DIRECTO</option>
                            <option value="cupon">CÓDIGO / CUPÓN</option>
                        </select>
                    </div>
                     <div class="form-group">
                        <label>CÓDIGO (Opcional):</label>
                        <input type="text" name="codigo" placeholder="Ej: PIZZA20">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>PIZZERÍA:</label>
                        <select name="cadena">
                            <option value="dominos">DOMINO'S</option>
                            <option value="telepizza">TELEPIZZA</option>
                            <option value="papa_johns">PAPA JOHN'S</option>
                            <option value="local">LOCAL</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>PROVINCIA:</label>
                        <select name="provincia">
                            <option value="madrid">MADRID</option>
                            <option value="barcelona">BARCELONA</option>
                            <option value="valencia">VALENCIA</option>
                            <option value="sevilla">SEVILLA</option>
                            <option value="otra">OTRA</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>FECHA INICIO:</label>
                        <input type="date" name="fecha_inicio" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>FECHA FIN:</label>
                        <input type="date" name="fecha_fin" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>PRECIO ORIGINAL (€):</label>
                        <input type="number" name="precio_original" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>PRECIO FINAL (€):</label>
                        <input type="number" name="precio_descuento" step="0.01" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>ENLACE OFERTA:</label>
                    <input type="url" name="enlace" placeholder="https://..." required>
                </div>

                <div class="form-group">
                    <label>TU NOMBRE (USUARIO):</label>
                    <input type="text" name="usuario" required>
                </div>

                <button type="submit" class="btn-retro">💾 GUARDAR OFERTA</button>
            </form>
        </section>

        <!-- 3. LISTADO DE RESULTADOS -->
        <section class="panel retro-border">
            <h2>📜 OFERTAS DISPONIBLES (<?php echo count($lista_ofertas); ?>)</h2>
            
            <?php if (empty($lista_ofertas)): ?>
                <div style="text-align:center; padding: 20px;">
                    <p>NO HAY OFERTAS REGISTRADAS TODAVÍA.</p>
                </div>
            <?php else: ?>
                <!-- Bucle para mostrar cada oferta -->
                <?php foreach ($lista_ofertas as $oferta): ?>
                    <div class="oferta-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <h3><?php echo htmlspecialchars($oferta['titulo']); ?></h3>
                            
                            <!-- Botón de Eliminar (Abre Modal) -->
                            <button type="button" class="btn-delete" onclick="abrirModal('<?php echo htmlspecialchars($oferta['id']); ?>')">
                                🗑️ BORRAR
                            </button>
                        </div>
                        
                        <p>
                            <strong>Pizzería:</strong> <?php echo htmlspecialchars(ucfirst($oferta['cadena'])); ?> | 
                            <strong>Provincia:</strong> <?php echo htmlspecialchars(ucfirst($oferta['provincia'])); ?>
                        </p>

                        <p><?php echo nl2br(htmlspecialchars($oferta['descripcion'])); ?></p>
                        
                        <?php if (!empty($oferta['codigo'])): ?>
                            <p style="background: #f0f0f0; padding: 5px; display: inline-block; border: 1px dashed #333; color: #000;">
                                CÓDIGO: <strong><?php echo htmlspecialchars($oferta['codigo']); ?></strong>
                            </p>
                        <?php endif; ?>

                        <div class="precio-badge">
                            <?php echo htmlspecialchars($oferta['precio_descuento']); ?> €
                            <span class="precio-old"><?php echo htmlspecialchars($oferta['precio_original']); ?> €</span>
                        </div>

                        <div style="margin-top: 15px;">
                            <a href="<?php echo htmlspecialchars($oferta['enlace']); ?>" target="_blank" class="btn-retro" style="text-decoration: none; font-size: 0.8em;">IR A LA OFERTA</a>
                            <small style="float: right; margin-top: 5px;">Por: <?php echo htmlspecialchars($oferta['usuario']); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>

    </main>

    <footer class="main-footer">
        <p>© 2026 PLATAFORMA SIMPLE DE PIZZAS</p>
    </footer>
</body>
</html>
