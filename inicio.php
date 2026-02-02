<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
    <?php 
        if($pagina == 'inicio') {
            echo "MB Equipamiento";
        } else {
            echo ucfirst($pagina) . " - MB Equipamiento"; 
        }
    ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <link href="style.css?v=3" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/logomb.png">
</head>
<body class="d-flex flex-column min-vh-100">

<?php 
  $pagina = 'inicio';
  include 'menu.php'; 
?>

    <header id="inicio" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" style="height: 85vh; min-height: 500px; background: #333 url('img/slide1.jpg') center/cover no-repeat;">
                <div class="carousel-overlay" style="background: rgba(0,0,0,0.5); position: absolute; top:0; left:0; width:100%; height:100%; display: flex; align-items: center; justify-content: center;">
                    <div class="container text-white text-center">
                        <h1 class="display-3 fw-bold">PRODUCCI&Oacute;N INTEGRAL</h1>
                        <p class="lead mb-4">Llevamos tu evento al siguiente nivel con equipamiento de &uacute;ltima generaci&oacute;n.</p>
                        <a href="contacto" class="btn btn-primary btn-lg rounded-pill px-5">Pedir Presupuesto</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="img/nosotros.jpg" class="img-fluid rounded shadow" alt="Equipo MB" onerror="this.src='https://via.placeholder.com/600x400?text=Sobre+Nosotros'">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h6 class="text-primary fw-bold text-uppercase ls-2">MB Equipamiento</h6>
                    <h2 class="fw-bold mb-4">Expertos en Eventos</h2>
                    <p class="text-muted mb-4">
                        Con m&aacute;s de 20 a&ntilde;os de trayectoria en Mendiolaza y C&oacute;rdoba, 
                        nos especializamos en brindar soluciones t&eacute;cnicas y est&eacute;ticas para 
                        todo tipo de celebraciones.
                    </p>
                    <a href="nosotros" class="btn btn-outline-dark rounded-pill px-4">Conocer m&aacute;s sobre nosotros</a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light py-5 flex-grow-1">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Nuestras Soluciones</h2>
                <p class="text-muted">Equipamiento de alta gama para tu evento</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <img src="img/evento.jpg" class="card-img-top" alt="Eventos" onerror="this.src='https://via.placeholder.com/400x300?text=Eventos'">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title fw-bold">Eventos Corporativos</h4>
                            <p class="card-text text-muted small">Log&iacute;stica integral para congresos y ferias.</p>
                            <a href="servicios" class="text-primary fw-bold small text-decoration-none">Ver m&aacute;s &rarr;</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <img src="img/mobiliario.jpg" class="card-img-top" alt="Mobiliario" onerror="this.src='https://via.placeholder.com/400x300?text=Mobiliario'">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title fw-bold">Mobiliario & Livings</h4>
                            <p class="card-text text-muted small">Ambientaciones modernas y confortables.</p>
                            <a href="servicios" class="text-primary fw-bold small text-decoration-none">Ver m&aacute;s &rarr;</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <img src="img/tecnologia.jpg" class="card-img-top" alt="Tecnolog&iacute;a" onerror="this.src='https://via.placeholder.com/400x300?text=Tecnologia'">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title fw-bold">Tecnolog&iacute;a</h4>
                            <p class="card-text text-muted small">Sonido, iluminaci&oacute;n y pantallas LED.</p>
                            <a href="servicios" class="text-primary fw-bold small text-decoration-none">Ver m&aacute;s &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="spotify-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                
                <h3 class="fw-bold text-white mb-2">
                    <i class="bi bi-spotify text-success me-2"></i> MB VIBES
                </h3>
                <p class="text-white-50 mb-4">La música que suena en nuestros equipos. Dale play a la previa.</p>

                <div class="spotify-wrapper">
                    <iframe data-testid="embed-iframe" style="border-radius:12px" src="https://open.spotify.com/embed/playlist/10AsFJt4etBSQIHYcBcznl?utm_source=generator" width="100%" height="352" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
                </div>

            </div>
        </div>
    </div>
</section>
    
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>