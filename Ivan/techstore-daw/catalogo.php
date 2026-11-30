<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa; si no existe, redirigir a index.php?redirigido=true

// si no hay usuario en la sesión es que no ha hecho login, lo mando al index antes de pintar nada de html
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit();
}

// TODO (UT4): Gestionar parámetros GET para cambiar cookies ('lang', 'tema', 'reset_cookies')
// y actualizar el contador de visitas mediante setcookie()

$siete_dias = time() + 60 * 60 * 24 * 7; // las preferencias duran 7 días, lo guardo en una variable para no repetirlo

$lang = filter_input(INPUT_GET, 'lang');
$tema = filter_input(INPUT_GET, 'tema');
$reset = filter_input(INPUT_GET, 'reset_cookies');

// 1) cambio de idioma, solo si es uno de los que tengo en $textos
if ($lang && in_array($lang, ['es', 'en'], true)) {
    setcookie('idioma', $lang, $siete_dias, '/');
    header('Location: catalogo.php'); // recargo para que la cookie ya esté disponible y la url quede limpia
    exit();
}

// 2) cambio de tema (claro / oscuro), es la clase que se le pone al body
if ($tema && in_array($tema, ['claro', 'oscuro'], true)) {
    setcookie('tema', $tema, $siete_dias, '/');
    header('Location: catalogo.php');
    exit();
}

// 3) resetear las cookies: las caduco poniendo una fecha pasada (mismo path '/')
if ($reset) {
    setcookie('idioma', '', time() - 3600, '/');
    setcookie('tema', '', time() - 3600, '/');
    setcookie('visitas', '', time() - 3600, '/');
    header('Location: catalogo.php');
    exit();
}

// 4) contador de visitas: si existe la cookie le sumo 1 (con casting a int porque las cookies son texto), si no empiezo en 1
$visitas = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] + 1 : 1;
setcookie('visitas', (string) $visitas, $siete_dias, '/');
$_COOKIE['visitas'] = $visitas; // lo actualizo también aquí para que la cabecera muestre ya el número nuevo

$mensaje = '';
$error_msg = '';

// TODO (UT3/UT4): Si llega petición POST para añadir al carrito:
// Filtrar 'id_producto' y 'cantidad' con filter_input().
// Usar bloque try / catch / finally llamando a actualizarCarrito() y capturando Exception en $error_msg.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT); // si no es un número entero devuelve false

    try {
        // compruebo que el producto existe, por si alguien cambia el id del input hidden
        if (!$id_producto || !isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception("El producto no existe.");
        }
        if ($cantidad === false || $cantidad === null) {
            throw new Exception("La cantidad no es válida.");
        }

        // el stock lo cojo de la sesión porque es donde el admin lo modifica
        $stock = $_SESSION['catalogo'][$id_producto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $id_producto, $cantidad, $stock);

        $mensaje = "Añadido al carrito: {$cantidad} x {$_SESSION['catalogo'][$id_producto]['nombre']}";
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // el finally se ejecuta siempre, haya error o no, lo uso para guardar la hora del último intento
        $_SESSION['ultima_operacion'] = date('H:i:s');
    }
}

// TODO (UT3): Filtrar parámetro GET 'categoria' para filtrar los productos mostrados
$categoria_filtro = filter_input(INPUT_GET, 'categoria') ?? 'Todas';

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Catálogo de Productos</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

    <form method="GET" action="catalogo.php" style="max-width: 300px;">
        <label>Filtrar por categoría:</label>
        <select name="categoria" onchange="this.form.submit()">
            <option value="Todas">Todas</option>
            <option value="Procesadores" <?php if($categoria_filtro=='Procesadores') echo 'selected'; ?>>Procesadores</option>
            <option value="Graficas" <?php if($categoria_filtro=='Graficas') echo 'selected'; ?>>Gráficas</option>
            <option value="Perifericos" <?php if($categoria_filtro=='Perifericos') echo 'selected'; ?>>Periféricos</option>
        </select>
    </form>

    <div class="grid">
        <?php
        // TODO (UT3): Recorrer $_SESSION['catalogo'] con foreach ($id => $prod)
        // Aplicar filtro de categoría y pintar cada tarjeta HTML como el siguiente ejemplo:

        // recorro el catálogo de la sesión (no el base) para que se vean los cambios de stock del admin
        foreach ($_SESSION['catalogo'] as $id => $prod) {

            // si hay una categoría elegida y no es la del producto, me lo salto
            if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro) {
                continue;
            }

            // precio con IVA con 2 decimales usando mi función
            $precio_iva = number_format(calcularPrecioConIVA($prod['precio']), 2, ',', '.');

            echo "<div class='card'>";
            echo "<div>";
            echo "<span class='badge'>{$prod['categoria']}</span>";
            echo "<h3>{$prod['nombre']}</h3>";
            echo "<p>Precio (IVA incl.): <strong>{$precio_iva} €</strong></p>";
            echo "<p>Stock disponible: <strong>{$prod['stock']}</strong> uds.</p>";
            echo "</div>";
            echo "<form method='POST' action='catalogo.php'>";
            echo "<input type='hidden' name='id_producto' value='{$id}'>";
            echo "<input type='number' name='cantidad' value='1' min='1'>";
            echo "<button type='submit' class='btn btn-primary' style='width:100%'>Añadir al carrito</button>";
            echo "</form>";
            echo "</div>";
        }
        ?>
    </div>
</div>
</body>
</html>
