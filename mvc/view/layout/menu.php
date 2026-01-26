<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo URLSITE; ?>">Inicio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- Clientes Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="clientesDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Clientes
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="clientesDropdown">
                        <li><a class="dropdown-item" href="<?php echo URLSITE . '?c=clientes'; ?>">Clientes</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?php echo URLSITE . '?c=facturas&m=index'; ?>">Facturas</a>
                        </li>
                    </ul>
                </li>

                <!-- Artículos independiente -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo URLSITE . '?c=articulos&m=index'; ?>">Artículos</a>
                </li>

            </ul>

            <span class="navbar-text">
                <a class="nav-link active" href="<?php echo URLSITE . '?c=ayuda'; ?>">Ayuda</a>
            </span>
        </div>
    </div>
</nav>