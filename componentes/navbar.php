<?php $nombreUsuario = $_SESSION['nombre'] ?? 'Usuario'; ?>
<header class="encabezado-principal">
    <nav class="navbar" aria-label="Navegacion principal">
        <button id="botonMenuLateral" class="boton-menu" type="button" aria-label="Abrir menu lateral" aria-expanded="false" aria-controls="menuLateral">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <a class="marca" href="#" aria-label="Ir al inicio">
            <span class="logotipo-navbar">E</span>
            <span class="texto-marca">
                <strong>ERP Escolar</strong>
                <small>Panel administrativo</small>
            </span>
        </a>

        <div class="usuario-navbar">
            <span class="avatar-usuario" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($nombreUsuario, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
            <span class="datos-usuario">
                <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong>
                <small>Administrador</small>
            </span>
        </div>
    </nav>
</header>

<div id="fondoMenu" class="fondo-menu"></div>

<aside id="menuLateral" class="menu-lateral" aria-label="Menu Lateral" aria-hidden="true">
    <div class="cabecera-menu-lateral">
        <div>
            <span class="etiqueta-menu">Navegacion</span>
            <strong>Menu principal</strong>
        </div>
        <button id="botonCerrarMenu" class="boton-cerrar" type="button" aria-label="Cerrar menu lateral">&times;</button>
    </div>

    <ul id="menuPrincipal" class="menu-principal">
        <li>
            <a class="enlace-activo" href="#" aria-current="page">
                <span class="icono-menu" aria-hidden="true"></span>
                <span>Inicio</span>
            </a>
        </li>

        <li class="item-desplegable">
            <button id="botonSubmenuClick" class="opcion-menu" type="button" aria-expanded="false" aria-controls="submenuClick">
                <span class="texto-opcion">
                    <span class="icono-menu" aria-hidden="true"></span>
                    <span>Empleados</span>
                </span>
                <span class="flecha-submenu" aria-hidden="true">></span>
            </button>

            <ul id="submenuClick" class="submenu">
                <li><a href="#">Lista de empleados</a></li>
                <li><a href="#">Registrar empleados</a></li>
                <li><a href="#">Puestos</a></li>
            </ul>
        </li>

        <li class="item-desplegable item-desplegable--hover">
            <button class="opcion-menu" type="button">
                <span class="texto-opcion">
                    <span class="icono-menu" aria-hidden="true"></span>
                    <span>Reportes</span>
                </span>
                <span class="flecha-submenu" aria-hidden="true">></span>
            </button>

            <ul class="submenu">
                <li><a href="#">Ventas del dia</a></li>
                <li><a href="#">Ventas por periodo</a></li>
                <li><a href="#">Grafica opcional</a></li>
            </ul>
        </li>

        <li>
            <a href="#">
                <span class="icono-menu" aria-hidden="true"></span>
                <span>Ayuda</span>
            </a>
        </li>
    </ul>

    <div class="pie-menu-lateral">
        <div class="estado-sistema">
            <span class="indicador-sistema"></span>
            <span>Sistema disponible</span>
        </div>
        <button id="botonCerrarSesion" class="boton-salir boton-salir--menu" type="button">
            <span>Cerrar Sesion</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </div>
</aside>
