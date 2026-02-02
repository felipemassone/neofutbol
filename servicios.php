<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - MB Equipamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="img/logomb.png">
</head>
<body class="d-flex flex-column min-vh-100">

<?php 
  $pagina = 'servicios';
  include 'menu.php'; 
?>

    <section class="bg-servicios d-flex align-items-center position-relative pt-5 pb-5 flex-grow-1">
        
        <div class="overlay-servicios"></div>

        <div class="container position-relative z-index-1">
            
            <div class="text-center text-white mb-5 pt-4">
                <h1 class="fw-bold display-5">Servicios</h1>
                <p class="lead">Permitinos hacer de tu idea una realidad</p>
            </div>

            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-lg card-servicio">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="mb-3">
                                <i class="bi bi-shop-window text-primary display-4"></i>
                            </div>
                            <h3 class="card-title fw-bold text-uppercase mb-3">Eventos</h3>
                            <p class="card-text text-muted small mb-4">
                                Trabajamos y contamos con experiencia en diferentes tipos de eventos.
                            </p>
                            <ul class="list-unstyled text-start small text-muted mt-auto mx-auto w-100 ps-3 border-start border-3 border-primary">
                                <li class="mb-2">Ferias / Exposiciones / Congresos</li>
                                <li class="mb-2">Espect&aacute;culos</li>
                                <li class="mb-2">Streaming</li>
                                <li class="mb-2">Eventos Empresariales</li>
                                <li class="mb-2">Eventos Sociales</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-lg card-servicio">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="mb-3">
                                <i class="bi bi-truck text-primary display-4"></i>
                            </div>
                            <h3 class="card-title fw-bold text-uppercase mb-3">Producci&oacute;n</h3>
                            <p class="card-text text-muted small mb-4">
                                Contamos con la capacidad y el conocimiento para llevar adelante la organizaci&oacute;n y ejecuci&oacute;n integral.
                            </p>
                            <div class="row text-start small text-muted g-2">
                                <div class="col-6"><i class="bi bi-lightbulb me-1 text-primary"></i>Creatividad</div>
                                <div class="col-6"><i class="bi bi-wrench-adjustable me-1 text-primary"></i>T&eacute;cnica</div>
                                <div class="col-6"><i class="bi bi-pencil-square me-1 text-primary"></i>Dise&ntilde;o</div>
                                <div class="col-6"><i class="bi bi-palette me-1 text-primary"></i>Decoraci&oacute;n</div>
                                <div class="col-6"><i class="bi bi-people me-1 text-primary"></i>Staff</div>
                                <div class="col-6"><i class="bi bi-shield-check me-1 text-primary"></i>Seguridad</div>
                                <div class="col-6"><i class="bi bi-box-seam me-1 text-primary"></i>Log&iacute;stica</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-lg card-servicio">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <div class="mb-3">
                                <i class="bi bi-speaker text-primary display-4"></i>
                            </div>
                            <h3 class="card-title fw-bold text-uppercase mb-3">Equipamiento</h3>
                            <p class="card-text text-muted small mb-4">
                                Tenemos equipamiento propio de &uacute;ltima generaci&oacute;n para satisfacer cada desaf&iacute;o de manera &oacute;ptima.
                            </p>
                            <ul class="list-unstyled text-start small text-muted mt-auto mx-auto w-100 mb-4">
                                <li class="mb-3 d-flex">
                                    <i class="bi bi-building text-primary me-2 fs-5"></i>
                                    <span>Infraestructura (Carpas, Pisos)</span>
                                </li>
                                <li class="mb-3 d-flex">
                                    <i class="bi bi-soundwave text-primary me-2 fs-5"></i>
                                    <span>Audio, Video e Iluminaci&oacute;n</span>
                                </li>
                                <li class="mb-3 d-flex">
                                    <i class="bi bi-chair text-primary me-2 fs-5"></i>
                                    <span>Mobiliario y Ambientaci&oacute;n</span>
                                </li>
                            </ul>
                            <a href="contacto.html" class="btn btn-primary rounded-pill w-100 fw-bold">Ver Cat&aacute;logo</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="stats-section py-5 position-relative">
    <div class="container">
        <div class="row text-center">
            
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="stat-item">
                    <i class="bi bi-calendar-event text-primary fs-2 mb-3"></i>
                    <h2 class="counter fw-bold text-white display-4" data-target="350">0</h2>
                    <p class="text-white-50 text-uppercase ls-2 small">Eventos Realizados</p>
                </div>
            </div>

            <div class="col-md-4 mb-4 mb-md-0">
                <div class="stat-item">
                    <i class="bi bi-speaker text-primary fs-2 mb-3"></i>
                    <h2 class="counter fw-bold text-white display-4" data-target="120">0</h2>
                    <p class="text-white-50 text-uppercase ls-2 small">Equipos Disponibles</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-item">
                    <i class="bi bi-people text-primary fs-2 mb-3"></i>
                    <h2 class="counter fw-bold text-white display-4" data-target="98">0</h2>
                    <p class="text-white-50 text-uppercase ls-2 small">% Clientes Felices</p>
                </div>
            </div>

        </div>
    </div>
</section>

    <section class="banner-wix text-center text-white">
        <div class="container">
            <h2 class="mb-4">¿Ten&eacute;s un evento en mente?</h2>
            <p class="lead mb-4 text-white-50">Contanos tu idea y nosotros nos encargamos de hacerla realidad.</p>
            <a href="contacto" class="btn btn-light rounded-pill px-5 fw-bold text-dark">Solicitar Cotizaci&oacute;n</a>
        </div>
    </section>
    
    

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>