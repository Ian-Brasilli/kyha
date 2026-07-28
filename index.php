<?php
// ========================================
// CONFIGURAR ZONA HORARIA ARGENTINA
// ========================================
date_default_timezone_set('America/Argentina/Buenos_Aires');

// ========================================
// CONEXIÓN A LA BASE DE DATOS - HOSTINGER
// ========================================
$host = 'localhost';
$dbname = 'u657644549_kya';
$username = 'u657644549_rael';
$password = 'Haruna20.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}


// Procesar envío de comentario
$mensaje_comentario = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_comentario'])) {
    $comentario = trim($_POST['comentario']);
    $calificacion = intval($_POST['calificacion']);
    
    if (strlen($comentario) >= 3 && $calificacion >= 1 && $calificacion <= 5) {
        try {
            $stmt = $pdo->prepare("INSERT INTO comentarios (comentario, calificacion, fecha_creacion) VALUES (:comentario, :calificacion, NOW())");
            $stmt->execute([
                ':comentario' => $comentario,
                ':calificacion' => $calificacion
            ]);
            $mensaje_comentario = "¡Gracias por tu comentario!";
            $tipo_mensaje = 'exito';
        } catch(PDOException $e) {
            $mensaje_comentario = "Error al guardar el comentario: " . $e->getMessage();
            $tipo_mensaje = 'error';
        }
    } else {
        $mensaje_comentario = "Por favor, completa todos los campos correctamente";
        $tipo_mensaje = 'error';
    }
}

// Obtener comentarios
$stmt = $pdo->query("SELECT comentario, calificacion, fecha_creacion FROM comentarios ORDER BY fecha_creacion DESC LIMIT 10");
$comentarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Imágenes
$imagenes = ['hamaca1.jpg','hamaca2.jpg','hamaca3.jpg','hamaca4.jpg','hamaca5.jpg','hamaca6.jpg','hamaca7.jpg','hamaca8.jpg','hamaca9.jpg','hamaca10.jpg'];
$total_imagenes = count($imagenes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyha Apapacha - Hamacas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <link rel="icon" type="image/icon" href="images/favicon.ico">
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
            <div>
                <h1>Kyha Apapacha</h1>
                <p>Hamacas de Calidad</p>
            </div>
        </div>
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <nav>
            <ul id="nav-menu">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#video">Nosotros</a></li>
                <li><a href="#productos">Fotos</a></li>
                <li><a href="#testimonios">Comentarios</a></li>
                <li><a href="#calificar">Calificar</a></li>
                <li><a href="#contacto">Contacto</a></li>
            </ul>
        </nav>
    </div>
</header>

<section id="inicio" class="hero">
    <div class="container">
        <div class="hero-content">
            <h2>Descubre el Arte de Descansar</h2>
            <p>Hamacas artesanales hechas para disfrutar y descansar.<br>Calidad, confort y estilo para tu hogar y tu viaje.</p>
            <a href="#video" class="btn-principal">Ver Presentación</a>
        </div>
    </div>
</section>

<section id="video" class="video-section">
    <div class="container">
        <h2>Conoce Nuestras Hamacas</h2>
        <p class="subtitulo">Descubre la calidad de descanso que ofrece Kyha Apapacha</p>
        <div class="video-container-grande">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/y5EaM1I6k1Q" title="Kyha Apapacha" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<section id="productos" class="productos">
    <div class="container">
        <h2>Nuestras Hamacas</h2>
        <p class="subtitulo">Múltiples colores para tu estilo</p>
        <div class="galeria-container">
            <div class="galeria-principal">
                <img id="imagen-principal" src="images/<?php echo $imagenes[0]; ?>" alt="Hamaca">
                <div class="galeria-controles">
                    <button id="btn-anterior"><i class="fas fa-chevron-left"></i> Anterior</button>
                    <span id="indicador">1 / <?php echo $total_imagenes; ?></span>
                    <button id="btn-siguiente">Siguiente <i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="miniaturas" id="miniaturas">
                <?php foreach($imagenes as $indice => $imagen): ?>
                    <img src="images/<?php echo $imagen; ?>" alt="Hamaca <?php echo $indice+1; ?>" data-indice="<?php echo $indice; ?>" class="miniatura <?php echo $indice==0?'activa':''; ?>">
                <?php endforeach; ?>
            </div>
        </div>
        <div class="producto-info">
            <h3>Hamacas Premium</h3>
            <div class="caracteristicas">
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>Tejido 100% algodón</span></div>
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>Capacidad: 180 kg</span></div>
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>Medidas: aprox 2,95 x 1,15 mts.</span></div>
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>Hechas artesanalmente</span></div>
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>No destiñen con el uso</span></div>
                <div class="caracteristica"><i class="fas fa-check-circle"></i><span>Interior y exterior</span></div>
            </div>
            <div class="precio"><span class="precio-antiguo">$220.000</span><span class="precio-actual">$170.000</span></div>
            <a href="https://wa.me/5491173620314?text=Hola%20Kyha%20Apapacha!%20Estoy%20pensando%20comprar%20una%20de%20las%20hamacas%20que%20vi%20en%20su%20p%C3%A1gina.%20Me%20gustar%C3%ADa%20saber%20m%C3%A1s%20sobre%20colores%20y%20disponibilidad." class="btn-comprar" target="_blank"><i class="fab fa-whatsapp"></i> Comprar por WhatsApp</a>
        </div>
    </div>
</section>

<section id="testimonios" class="testimonios">
    <div class="container">
        <h2>Lo que dicen nuestros clientes</h2>
        <div class="comentarios-grid">
            <?php if(count($comentarios)>0): foreach($comentarios as $c): ?>
                <div class="comentario-card">
                    <div class="estrellas"><?php for($i=1;$i<=5;$i++): ?><?php if($i<=$c['calificacion']): ?><i class="fas fa-star" style="color:#f5c842;"></i><?php else: ?><i class="far fa-star" style="color:#ccc;"></i><?php endif; ?><?php endfor; ?></div>
                    <p>"<?php echo htmlspecialchars($c['comentario']); ?>"</p>
                    <small><?php echo date('d/m/Y',strtotime($c['fecha_creacion'])); ?></small>
                </div>
            <?php endforeach; else: ?>
                <p class="sin-comentarios">No hay comentarios disponibles aún. ¡Sé el primero en calificar!</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="calificar" class="calificar">
    <div class="container">
        <h2>¡Deja tu calificación!</h2>
        <p class="subtitulo">Tu opinión nos ayuda a mejorar</p>
        <?php if($mensaje_comentario): ?>
            <div class="mensaje-flotante <?php echo $tipo_mensaje; ?>"><i class="fas <?php echo $tipo_mensaje=='exito'?'fa-check-circle':'fa-exclamation-circle'; ?>"></i><?php echo $mensaje_comentario; ?></div>
        <?php endif; ?>
        <form method="POST" class="form-calificar">
            <div class="form-group">
                <label>Calificación</label>
                <div class="calificacion-estrellas">
                    <h5>5 - 1</h5>
                    <input type="radio" name="calificacion" id="star5" value="5" checked><label for="star5"><i class="fas fa-star" style="color:#f5c842;"></i></label>
                    <input type="radio" name="calificacion" id="star4" value="4"><label for="star4"><i class="fas fa-star" style="color:#f5c842;"></i></label>
                    <input type="radio" name="calificacion" id="star3" value="3"><label for="star3"><i class="fas fa-star" style="color:#f5c842;"></i></label>
                    <input type="radio" name="calificacion" id="star2" value="2"><label for="star2"><i class="fas fa-star" style="color:#f5c842;"></i></label>
                    <input type="radio" name="calificacion" id="star1" value="1"><label for="star1"><i class="fas fa-star" style="color:#f5c842;"></i></label>
                </div>
            </div>
            <div class="form-group">
                <label for="comentario">Comentario</label>
                <textarea name="comentario" id="comentario" rows="4" placeholder="Escribe tu experiencia con Kyha Apapacha..." required minlength="3" maxlength="180"></textarea>
                <span class="contador-caracteres">0 / 180</span>
            </div>
            <button type="submit" name="enviar_comentario" class="btn-enviar"><i class="fas fa-paper-plane"></i> Enviar Comentario</button>
        </form>
    </div>
</section>

<section id="contacto" class="contacto">
    <div class="container">
        <h2>Contacto</h2>
        <p>¡Contáctanos y lleva tu hamaca a casa!</p>
        <div class="contacto-grid">
            <div class="contacto-item"><i class="fab fa-whatsapp"></i><a href="https://wa.me/5491173620314?text=Hola%20Kyha%20Apapacha!%20Estoy%20pensando%20comprar%20una%20de%20las%20hamacas%20que%20vi%20en%20su%20p%C3%A1gina.%20Me%20gustar%C3%ADa%20saber%20m%C3%A1s%20sobre%20colores%20y%20disponibilidad." target="_blank">+5491173620314</a></div>
            <div class="contacto-item"><i class="fab fa-instagram"></i><a href="https://www.instagram.com/kyha_apapacha/" target="_blank">@kyhaapapacha</a></div>
            <div class="contacto-item"><i class="fas fa-envelope"></i><a href="mailto:kyha.apapacha@gmail.com">kyha.apapacha@gmail.com</a></div>
            <div class="contacto-item"><i class="fas fa-phone"></i><a href="tel:+5491173620314">+5491173620314</a></div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>&copy; 2026 Kyha Apapacha - Hamacas. Todos los derechos reservados.</p>
        <div class="footer-social">
            <a href="https://wa.me/5491173620314?text=Hola%20Kyha%20Apapacha!%20Estoy%20pensando%20comprar%20una%20de%20las%20hamacas%20que%20vi%20en%20su%20p%C3%A1gina.%20Me%20gustar%C3%ADa%20saber%20m%C3%A1s%20sobre%20colores%20y%20disponibilidad." target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://www.instagram.com/kyha_apapacha/" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="mailto:kyha.apapacha@gmail.com"><i class="fas fa-envelope"></i></a>
        </div>
    </div>
</footer>

<script>
// ============================================================
// MENÚ MÓVIL - SOLO SE EJECUTA EN DISPOSITIVOS MÓVILES
// ============================================================
(function() {
    // Verificar si es móvil (ancho de pantalla <= 480px)
    if (window.innerWidth > 480) {
        return; // Salir, no ejecutar en escritorio
    }
    
    var toggle = document.getElementById('menuToggle');
    var menu = document.getElementById('nav-menu');
    var menuAbierto = false;
    
    // Función para mostrar/ocultar el menú
    function toggleMenu() {
        if (menuAbierto) {
            menu.style.display = 'none';
            menuAbierto = false;
        } else {
            menu.style.display = 'flex';
            menuAbierto = true;
        }
    }
    
    // Función para cerrar el menú
    function cerrarMenu() {
        menu.style.display = 'none';
        menuAbierto = false;
    }
    
    // Al hacer clic en el botón
    toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleMenu();
    });
    
    // Al hacer clic en cualquier enlace del menú
    var enlaces = menu.querySelectorAll('a');
    for (var i = 0; i < enlaces.length; i++) {
        enlaces[i].addEventListener('click', function() {
            cerrarMenu();
        });
    }
    
    // Al hacer clic fuera del menú
    document.addEventListener('click', function(e) {
        if (e.target !== toggle && !menu.contains(e.target)) {
            cerrarMenu();
        }
    });
    
    // FORZAR CIERRE AL CARGAR LA PÁGINA (solo en móvil)
    menu.style.display = 'none';
    menuAbierto = false;
})();

// Scroll suave
document.querySelectorAll('a[href^="#"]').forEach(function(a) {
    a.addEventListener('click', function(e) {
        e.preventDefault();
        var d = document.querySelector(this.getAttribute('href'));
        if (d) {
            d.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Galería
var imagenes = <?php echo json_encode($imagenes); ?>;
var total = imagenes.length,
    actual = 0;
var img = document.getElementById('imagen-principal'),
    ind = document.getElementById('indicador'),
    mins = document.querySelectorAll('.miniatura');

function actualizar() {
    img.src = 'images/' + imagenes[actual];
    ind.textContent = (actual + 1) + ' / ' + total;
    mins.forEach(function(m, i) {
        m.classList.toggle('activa', i === actual);
    });
}

document.getElementById('btn-anterior').onclick = function() {
    actual--;
    if (actual < 0) actual = total - 1;
    actualizar();
};

document.getElementById('btn-siguiente').onclick = function() {
    actual++;
    if (actual >= total) actual = 0;
    actualizar();
};

mins.forEach(function(m) {
    m.onclick = function() {
        actual = parseInt(this.dataset.indice);
        actualizar();
    };
});

// Auto-slide
var intervalo = setInterval(function() {
    actual++;
    if (actual >= total) actual = 0;
    actualizar();
}, 5000);

document.querySelector('.galeria-principal').onmouseenter = function() {
    clearInterval(intervalo);
};
document.querySelector('.galeria-principal').onmouseleave = function() {
    intervalo = setInterval(function() {
        actual++;
        if (actual >= total) actual = 0;
        actualizar();
    }, 5000);
};

// Contador de caracteres
var ta = document.getElementById('comentario'),
    con = document.querySelector('.contador-caracteres');
if (ta && con) {
    ta.oninput = function() {
        var l = this.value.length;
        con.textContent = l + ' / 180';
        if (l > 180) {
            this.value = this.value.substring(0, 180);
            con.textContent = '180 / 180';
        }
    };
}

// Estrellas
var estrellas = document.querySelectorAll('.calificacion-estrellas label');
estrellas.forEach(function(l) {
    l.onmouseenter = function() {
        var v = this.previousElementSibling.value;
        estrellas.forEach(function(el) {
            var r = el.previousElementSibling;
            el.querySelector('i').style.color = parseInt(r.value) <= parseInt(v) ? '#f5c842' : '#ddd';
        });
    };
    l.onmouseleave = function() {
        var sel = document.querySelector('.calificacion-estrellas input:checked');
        if (sel) {
            var v = parseInt(sel.value);
            estrellas.forEach(function(el) {
                var r = el.previousElementSibling;
                el.querySelector('i').style.color = parseInt(r.value) <= v ? '#f5c842' : '#ddd';
            });
        } else {
            estrellas.forEach(function(el) {
                el.querySelector('i').style.color = '#ddd';
            });
        }
    };
});
</script>
</body>
</html>