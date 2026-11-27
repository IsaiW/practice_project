document.addEventListener('DOMContentLoaded',function () {

    if('scrollRestoration' in history){
        history.scrollRestoration = 'manual';
    }

    window.scrollTo(0,0);

    const botonMenuLateral = document.getElementById('botonMenuLateral');
    const botonCerrarMenu = document.getElementById('botonCerrarMenu');
    const menuLateral = document.getElementById('menuLateral');
    const fondoMenu = document.getElementById('fondoMenu');
    const menuPrincipal = document.getElementById('menuPrincipal');
    const botonSubmenuClick = document.getElementById('botonSubmenuClick');
    const submenuClick = document.getElementById('submenuClick');

    if(!botonMenuLateral || !botonCerrarMenu || !menuLateral || !fondoMenu || !menuPrincipal || !botonSubmenuClick || !submenuClick){
        return
    }

    function cerrarSubmenuClick(){
        submenuClick.classList.remove('submenu--abierto');

        botonSubmenuClick.setAttribute('aria-expanded', 'false');

    }

    function cerrarMenuLateral(){
        menuLateral.classList.remove('menu-lateral--abierto');

        fondoMenu.classList.remove('fondo-menu--visible');
        botonMenuLateral.setAttribute('aria-expanded', 'false');

        menuLateral.setAttribute('aria-hidden', 'true');

        cerrarSubmenuClick();
    }

    function abrirMenuLateral(){
        menuLateral.classList.add('menu-lateral--abierto');

        fondoMenu.classList.add('fondo-menu--visible');

        botonMenuLateral.setAttribute('aria-expanded', 'true');

        menuLateral.setAttribute('aria-hidden', 'false');

        botonCerrarMenu.focus();
    }

    botonMenuLateral.addEventListener('click', function() {
        const estaAbierto = menuLateral.classList.contains("menu-lateral--abierto");

        if(estaAbierto){
            cerrarMenuLateral();
        } else {
            abrirMenuLateral();
        }
    })

    botonCerrarMenu.addEventListener('click', function(){
        cerrarMenuLateral();
        botonMenuLateral.focus();
    })

    fondoMenu.addEventListener('click', cerrarMenuLateral);

    botonSubmenuClick.addEventListener('click', function(){
        const abierto = submenuClick.classList.toggle('submenu--abierto');

        botonSubmenuClick.setAttribute('aria-expanded', String(abierto))
    })
})
