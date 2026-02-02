<?php $pagina = '404'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - MB Equipamiento</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include 'menu.php'; ?>

    <section class="container text-center my-auto py-5">
        <h1 class="display-1 fw-bold text-primary">404</h1>
        <h2 class="mb-3">😕 Ups, página no encontrada</h2>
        <p class="lead mb-4">Parece que lo que buscás no existe, se borró o escribiste mal la dirección.</p>
        <a href="inicio" class="btn btn-primary btn-lg px-4">Volver al Inicio</a>
    </section>

    <div class="mt-auto">
        <?php include 'footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>