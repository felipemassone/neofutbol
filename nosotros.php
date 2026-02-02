<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - MB Equipamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="img/logomb.png">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php 
  $pagina = 'nosotros';
  include 'menu.php'; 
?>

    <header class="page-header bg-light py-5 mt-5">
        <div class="container text-center py-4">
            <h1 class="fw-bold display-5">Qui&eacute;nes Somos</h1>
            <p class="text-muted lead">Conoc&eacute; al equipo detr&aacute;s de cada evento</p>
        </div>
    </header>

    <section class="py-5 bg-white flex-grow-1">
        <div class="container py-4">
            <div class="row align-items-center gx-5 mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="position-relative">
                        <img src="img/nosotros.jpg" class="img-fluid rounded shadow-lg" alt="Equipo MB" onerror="this.src='https://via.placeholder.com/600x600?text=Foto+Equipo'">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-primary fw-bold text-uppercase ls-2 mb-2">Nuestra Historia</h6>
                    <h2 class="fw-bold mb-4">Pasi&oacute;n por los detalles</h2>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        MB Equipamiento naci&oacute; con la misi&oacute;n de transformar espacios comunes en experiencias extraordinarias. Desde nuestra base en <strong>Mendiolaza</strong>, brindamos soluciones log&iacute;sticas a todo <strong>C&oacute;rdoba</strong>.
                    </p>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Creemos que un evento exitoso se construye sobre dos pilares: <strong>equipamiento de calidad</strong> y <strong>puntualidad absoluta</strong>.
                    </p>
                </div>
            </div>

            <div class="row mt-5 pt-4">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="p-4 bg-light rounded h-100 border-start border-4 border-primary shadow-sm">
                        <h3 class="fw-bold mb-3"><i class="bi bi-bullseye text-primary me-2"></i> Nuestra Misi&oacute;n</h3>
                        <p class="text-muted mb-0">
                            Proveer soluciones integrales en equipamiento para eventos, garantizando calidad, tecnolog&iacute;a de vanguardia y un servicio log&iacute;stico eficiente.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 bg-light rounded h-100 border-start border-4 border-primary shadow-sm">
                        <h3 class="fw-bold mb-3"><i class="bi bi-eye text-primary me-2"></i> Nuestra Visi&oacute;n</h3>
                        <p class="text-muted mb-0">
                            Ser la empresa referente en producci&oacute;n t&eacute;cnica de eventos en la regi&oacute;n, reconocida por nuestra innovaci&oacute;n constante.
                        </p>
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