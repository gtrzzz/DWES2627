<?php
/* cargo aquí también datos.php porque $textos está definido ahí, si no, la cabecera por sí sola no lo conoce
y da "Undefined variable $textos" (en el visual también salía marcado). Con require_once no se carga dos veces
aunque la página (catalogo, carrito, admin) ya lo haya incluido antes.
 uso __DIR__ para que la ruta sea siempre desde la carpeta includes, se incluya desde donde se incluya
*/
require_once __DIR__ . '/datos.php';

// TODO (UT4): Leer cookies 'idioma' (por defecto 'es'), 'tema' (por defecto 'claro') y 'visitas'

$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';
$visitas = (int) ($_COOKIE['visitas'] ?? 1); //pongo por defecto 1 para que no de error (aunque se entiende que si no hay cookie, es la primera visita y debería ser 0)

// las cookies las puede cambiar el usuario desde el navegador, así que solo acepto los valores válidos
if (!in_array($idioma, ['es', 'en'], true)) {
    $idioma = 'es';
}
if (!in_array($tema, ['claro', 'oscuro'], true)) {
    $tema = 'claro';
}

$t = $textos[$idioma];
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?php echo $tema; ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> | 
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo $_SESSION['usuario']['nombre'] ?? 'Invitado'; ?></strong></span>
        <span class="badge"><?php echo $_SESSION['usuario']['rol'] ?? ''; ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <!-- TODO (UT4): Enlaces o botones para cambiar cookie de idioma (es/en), tema (claro/oscuro) y resetear cookies -->

        <!-- creo botones para cambiar idioma, tema y resetear cookies, antes estaba solo con enlaces pero lo pongo más visual -->
        
        <button type="button"><a href="catalogo.php?lang=es">ES</a></button>
        <button type="button"><a href="catalogo.php?lang=en">EN</a></button>
        <button type="button"><a href="catalogo.php?tema=claro">☀️</a></button>
        <button type="button"><a href="catalogo.php?tema=oscuro">🌙</a></button>
        <button type="button"><a href="catalogo.php?reset_cookies=1">Reiniciar Cookies</a></button>
        <a href="catalogo.php"><?php echo $t['catalogo']; ?></a>
        <a href="carrito.php"><?php echo $t['carrito']; ?> (<?php echo isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0; ?>)</a>
        
        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
            <a href="admin.php"><?php echo $t['admin']; ?></a>
        <?php endif; ?>
        
        <a href="logout.php" class="btn-danger"><?php echo $t['salir']; ?></a>
    </nav>
</header>