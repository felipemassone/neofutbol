<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - MB Equipamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="img/logomb.png">
</head>
<body class="d-flex flex-column min-vh-100">

<?php 
  $pagina = 'portfolio';
  include 'menu.php'; 
?>

    <header class="page-header bg-light py-5 mt-5">
        <div class="container text-center py-4">
            <h1 class="fw-bold display-5">Nuestro Trabajo</h1>
            <p class="text-muted lead">Momentos que hicimos realidad</p>
        </div>
    </header>

    <section class="py-5 bg-white flex-grow-1">
        <div class="container py-4">
            
            <ul class="nav nav-pills justify-content-center mb-5" id="pills-tab" role="tablist">
                <li class="nav-item mx-2" role="presentation">
                    <button class="nav-link rounded-pill px-4 active fw-bold" id="pills-todos-tab" data-bs-toggle="pill" data-bs-target="#pills-todos" type="button">Todos</button>
                </li>
                <li class="nav-item mx-2" role="presentation">
                    <button class="nav-link rounded-pill px-4 fw-bold" id="pills-corp-tab" data-bs-toggle="pill" data-bs-target="#pills-corp" type="button">Corporativos</button>
                </li>
                <li class="nav-item mx-2" role="presentation">
                    <button class="nav-link rounded-pill px-4 fw-bold" id="pills-social-tab" data-bs-toggle="pill" data-bs-target="#pills-social" type="button">Sociales</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                
                <div class="tab-pane fade show active" id="pills-todos">
                    <div class="masonry-grid">
                        
                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=600&h=800&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Congreso Tech</h5>
                                    <p class="small">Iluminación & Pantallas</p>
                                </div>
                            </div>
                        </div>

                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1561489396-888724a1543d?w=800&h=600&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Lounge VIP</h5>
                                    <p class="small">Mobiliario Exclusivo</p>
                                </div>
                            </div>
                        </div>

                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1501386761106-e84b720f376d?w=600&h=900&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Festival Music</h5>
                                    <p class="small">Sonido Line Array</p>
                                </div>
                            </div>
                        </div>

                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1516280440614-6697288d5d38?w=600&h=600&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Fiesta Privada</h5>
                                    <p class="small">Pista LED</p>
                                </div>
                            </div>
                        </div>

                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?w=600&h=850&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Show en Vivo</h5>
                                    <p class="small">Técnica Completa</p>
                                </div>
                            </div>
                        </div>

                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=800&h=500&fit=crop" alt="Evento" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Casamiento F&M</h5>
                                    <p class="small">Ambientación</p>
                                </div>
                            </div>
                        </div>

                    </div> </div>

                <div class="tab-pane fade" id="pills-corp">
                    <div class="masonry-grid">
                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1505373877841-8d43f7d63f73?w=600&h=800&fit=crop" alt="Corp" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Expo Rural</h5>
                                    <p class="small">Estructuras</p>
                                </div>
                            </div>
                        </div>
                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&h=600&fit=crop" alt="Corp" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Lanzamiento de Marca</h5>
                                    <p class="small">Producción Integral</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-social">
                    <div class="masonry-grid">
                        <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1519225421980-715cb0202128?w=600&h=800&fit=crop" alt="Social" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Casamiento al Aire Libre</h5>
                                    <p class="small">Iluminación Decorativa</p>
                                </div>
                            </div>
                        </div>
                         <div class="masonry-item">
                            <div class="portfolio-card">
                                <img src="https://images.unsplash.com/photo-1464349153912-6a20595886bf?w=600&h=600&fit=crop" alt="Social" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <h5>Cumpleaños de 15</h5>
                                    <p class="small">DJ & Sonido</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="banner-wix text-center text-white">
        <div class="container">
            <h2 class="mb-0">Transformando eventos en experiencias inolvidables</h2>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>