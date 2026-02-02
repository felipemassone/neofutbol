
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="inicio">
                <img src="img/logomb.png" alt="MB Equipamiento" class="logo-img" width="50" height="50" style="height: 50px; width: auto;">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item">
        <a class="nav-link <?php echo ($pagina == 'inicio') ? 'active' : ''; ?>" href="inicio">Inicio</a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link <?php echo ($pagina == 'nosotros') ? 'active' : ''; ?>" href="nosotros">Nosotros</a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link <?php echo ($pagina == 'servicios') ? 'active' : ''; ?>" href="servicios">Servicios</a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link <?php echo ($pagina == 'contacto') ? 'active' : ''; ?>" href="contacto">Contacto</a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link btn-destacado <?php echo ($pagina == 'portfolio') ? 'active' : ''; ?>" href="portfolio">Portfolio</a>
    </li>
</ul>
            </div>
        </div>
    </nav>