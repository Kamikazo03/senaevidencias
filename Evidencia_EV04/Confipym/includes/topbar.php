<?php

/** @var array $menu */
/** @var string $paginaActual */
/** @var string $nombreUsuario */
/** @var string $rolUsuario */

?>

<header class="topbar">
    <div class="topbar-left">
        <h1><?= $menu[$paginaActual]['titulo']; ?></h1>
        <p class="subtitle">
            <?= $menu[$paginaActual]['descripcion']; ?>
        </p>
    </div>
    <div class="topbar-right">
        <button class="notification-btn" title="Notificaciones">
            <i class="fa-regular fa-bell"></i>
        </button>
        <div class="user-card">
            <div class="user-avatar">
                <?=
                    strtoupper(
                        substr($nombreUsuario,0,1).
                        substr(strstr($nombreUsuario," "),1,1)
                    );
                ?>
            </div>
            <div class="user-info">
                <span class="user-name">
                    <?= $nombreUsuario ?? "Usuario"; ?>
                </span>
                <span class="user-role">
                    <?= $rolUsuario ?? ""; ?>
                </span>
            </div>
        </div>
    </div>
</header>