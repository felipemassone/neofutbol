<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - MB Equipamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css"> 
    
    <link rel="icon" type="image/png" href="img/logomb.png">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php 
    $pagina = 'contacto';
    include 'menu.php'; 
    ?>

    <header class="page-header bg-light py-5 mt-5">
        <div class="container text-center py-4">
            <h1 class="fw-bold display-5">Contanos tu Proyecto</h1>
            <p class="text-muted lead">Estamos listos para asesorarte</p>
        </div>
    </header>

    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-5">
                
                <div class="col-lg-5">
                    <div class="pe-lg-4">
                        <h2 class="fw-bold mb-4">Hablemos</h2>
                        <p class="text-muted mb-5">
                            ¿Ya pensaste cuál va a ser tu próximo evento? No dudes en escribirnos. 
                            Podés mandarnos tu mensaje vía mail, whatsapp o completando el formulario.
                        </p>

                        <div class="d-flex mb-4 align-items-center">
                            <a href="https://www.google.com/maps?q=Av.+San+Martín+8593,+Río+Ceballos,+Córdoba" target="_blank" class="flex-shrink-0 text-decoration-none">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary contact-btn btn-maps">
                                    <i class="bi bi-geo-alt-fill fs-4"></i>
                                </div>
                            </a>
                            <div class="ms-3">
                                <h5 class="fw-bold mb-1">Visitanos</h5>
                                <a href="https://www.google.com/maps?q=Av.+San+Martín+8593,+Río+Ceballos,+Córdoba" target="_blank" class="text-decoration-none text-muted mb-0 hover-link">
                                    Av. San Martín 8593 esq. Colombia<br>Río Ceballos, Córdoba
                                </a>
                            </div>
                        </div>

                        <div class="d-flex mb-4 align-items-center">
                            <a href="mailto:info@mbequipamiento.com.ar" class="flex-shrink-0 text-decoration-none">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary contact-btn btn-mail">
                                    <i class="bi bi-envelope-fill fs-4"></i>
                                </div>
                            </a>
                            <div class="ms-3">
                                <h5 class="fw-bold mb-1">Escribinos</h5>
                                <a href="mailto:info@mbequipamiento.com.ar" class="text-decoration-none text-muted mb-0 hover-link">
                                    info@mbequipamiento.com.ar
                                </a>
                            </div>
                        </div>

                        <div class="d-flex mb-4 align-items-center">
                            <a href="https://wa.me/5493518521530" target="_blank" class="flex-shrink-0 text-decoration-none">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary contact-btn btn-whatsapp">
                                    <i class="bi bi-whatsapp fs-4"></i>
                                </div>
                            </a>
                            <div class="ms-3">
                                <h5 class="fw-bold mb-1">Llamanos / WhatsApp</h5>
                                <a href="https://wa.me/5493518521530" target="_blank" class="text-decoration-none text-muted mb-0 fw-bold hover-link">
                                    +54 9 351 852-1530
                                </a>
                                <p class="text-muted mb-0 small">+54 3543-454314 (Fijo)</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <h6 class="fw-bold text-uppercase ls-2 text-muted mb-3 small">Seguinos</h6>
                            <div class="d-flex gap-3">
                                <a href="https://www.instagram.com/mbequipamiento/" target="_blank" class="btn btn-outline-dark rounded-circle btn-icon"><i class="bi bi-instagram"></i></a>
                                <a href="https://www.facebook.com/mbequipamientocba/" target="_blank" class="btn btn-outline-dark rounded-circle btn-icon"><i class="bi bi-facebook"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="bg-light p-4 p-md-5 rounded-4 shadow-sm h-100 border border-light">
                        <h3 class="fw-bold mb-4">Envianos un mensaje</h3>
                        
                        <form action="enviar.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Tu Nombre" required>
                                        <label for="nombre">Nombre</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Tu Apellido" required>
                                        <label for="apellido">Apellido</label>
                                    </div>
                                </div>
                        
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Teléfono">
                                        <label for="telefono">Teléfono</label>
                                    </div>
                                </div>
                        
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="asunto" name="asunto">
                                            <option value="Consulta General">Consulta General</option>
                                            <option value="Solicitar Presupuesto">Solicitar Presupuesto</option>
                                            <option value="Eventos Corporativos">Eventos Corporativos</option>
                                            <option value="Alquiler de Mobiliario">Alquiler de Mobiliario</option>
                                        </select>
                                        <label for="asunto">Motivo de contacto</label>
                                    </div>
                                </div>
                        
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" placeholder="Dejanos tu mensaje aquí" id="mensaje" name="mensaje" style="height: 150px" required></textarea>
                                        <label for="mensaje">Mensaje</label>
                                    </div>
                                </div>
                        
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100 fw-bold py-3 shadow-sm">
                                        Enviar Consulta <i class="bi bi-send-fill ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="bg-light">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3408.828695846755!2d-64.321689!3d-31.157835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94329a1b1b1b1b1b%3A0x1b1b1b1b1b1b1b1b!2sAv.+San+Mart%C3%ADn+8593%2C+R%C3%ADo+Ceballos%2C+C%C3%B3rdoba!5e0!3m2!1ses!2sar!4v1625123456789!5m2!1ses!2sar" 
        width="100%" height="450" style="border:0; filter: grayscale(100%);" allowfullscreen="" loading="lazy"></iframe>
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