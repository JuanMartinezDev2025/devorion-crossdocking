// Guarda y restaura el menú lateral abierto (grupo y submenú) usando localStorage
$(document).ready(function() {
    // Restaurar menú abierto al cargar
    var openMenuId = localStorage.getItem('menu_lateral_open');
    var openGroupId = localStorage.getItem('menu_lateral_group');
    if (openGroupId) {
        var $group = $('#' + openGroupId);
        $group.addClass('show');
        $group.prev('a.collapsed').attr('aria-expanded', 'true').removeClass('collapsed');
    }
    if (openMenuId) {
        var $menu = $('#' + openMenuId);
        $menu.addClass('show');
        $menu.prev('a.collapsed').attr('aria-expanded', 'true').removeClass('collapsed');
    }

    // Guardar menú abierto al hacer click
    $('a.collapsed[data-toggle="collapse"]').on('click', function(e) {
        var target = $(this).attr('href');
        if (target && target.startsWith('#')) {
            // Si es grupo principal, guarda solo el grupo
            var $ul = $(target);
            if ($ul.hasClass('iq-submenu') && $ul.parent().parent().hasClass('iq-menu')) {
                localStorage.setItem('menu_lateral_group', target.substring(1));
                localStorage.removeItem('menu_lateral_open');
            } else {
                // Si es submenú, guarda grupo y submenú
                localStorage.setItem('menu_lateral_open', target.substring(1));
                var $parentGroup = $(this).closest('ul.iq-submenu.collapse');
                if ($parentGroup.length) {
                    localStorage.setItem('menu_lateral_group', $parentGroup.attr('id'));
                }
            }
        }
    });

 // Limpiar localStorage al cerrar sesión (enlace a index.php)
    $('a[href$="index.php"]').on('click', function(e) {
        localStorage.removeItem('menu_lateral_open');
        localStorage.removeItem('menu_lateral_group');
        // Espera un momento antes de redirigir
        // Si el enlace no tiene target="_blank"
        if (!$(this).attr('target')) {
            e.preventDefault();
            var href = $(this).attr('href');
            setTimeout(function() {
                window.location.href = href;
            }, 50);
        }
    });
});