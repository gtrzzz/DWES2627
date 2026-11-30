<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa
// antes tenía login.php pero ese fichero no existe, el login está en index.php
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit();
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

// TODO (UT3/UT4): Procesar acciones POST:
// 1. Vaciar carrito o eliminar línea
// 2. Confirmar pedido:
//    - Validar token CSRF recibido por POST frente a $_SESSION['token'].
//    - Si no existe o no coincide, mostrar error de seguridad ("Token CSRF inválido o ausente").
//    - Si coincide, descontar el stock en $_SESSION['catalogo'], vaciar $_SESSION['carrito'] y confirmar pedido.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_SPECIAL_CHARS);

    // 1) vaciar el carrito entero
    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = "Carrito vaciado.";
    }

    // 1) eliminar solo una línea (un producto)
    if ($accion === 'eliminar') {
        $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
        unset($_SESSION['carrito'][$id_producto]);
        $alerta = "Producto eliminado del carrito.";
    }

    // 2) confirmar el pedido, aquí es donde compruebo el token CSRF
    if ($accion === 'confirmar') {
        $token = filter_input(INPUT_POST, 'token');

        try {
            // si no llega el token o no es igual al de la sesión, paro todo
            // uso hash_equals en vez de === porque compara en tiempo constante (más seguro para tokens)
            if (!$token || !hash_equals($_SESSION['token'], $token)) {
                throw new Exception("Token CSRF inválido o ausente. Pedido bloqueado por seguridad.");
            }
            if (empty($_SESSION['carrito'])) {
                throw new Exception("El carrito está vacío.");
            }

            // vuelvo a comprobar el stock, porque el admin lo ha podido cambiar después de añadir al carrito
            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                if ($cantidad > $_SESSION['catalogo'][$id]['stock']) {
                    throw new Exception("No hay stock suficiente de {$_SESSION['catalogo'][$id]['nombre']}.");
                }
            }

            // si todo está bien, descuento el stock del catálogo de la sesión
            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                $_SESSION['catalogo'][$id]['stock'] -= $cantidad;
            }

            $_SESSION['carrito'] = [];
            $alerta = "Pedido confirmado. ¡Gracias por tu compra!";
        } catch (Exception $e) {
            $alerta = $e->getMessage();
            $tipo_alerta = 'alerta-error';
        }
    }
}

// callback que le paso a procesarTotalCarrito(): a cada subtotal le aplico el IVA con mi otra función
$aplicarIVA = function ($subtotal) {
    return calcularPrecioConIVA($subtotal);
};
$total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], $aplicarIVA);

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Resumen del Carrito</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo $alerta; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio Unit. (IVA)</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['carrito'] y mostrar las filas de productos.
            // Si está vacío, mostrar una fila indicando que no hay productos.
            if (empty($_SESSION['carrito'])) {
                echo "<tr><td colspan='5'>No hay productos en el carrito.</td></tr>";
            }

            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                $producto = $_SESSION['catalogo'][$id];
                $precio_iva = calcularPrecioConIVA($producto['precio']);
                $subtotal = $precio_iva * $cantidad;

                echo "<tr>";
                echo "<td>{$producto['nombre']}</td>";
                echo "<td>" . number_format($precio_iva, 2, ',', '.') . " €</td>";
                echo "<td>{$cantidad}</td>";
                echo "<td>" . number_format($subtotal, 2, ',', '.') . " €</td>";
                echo "<td>";
                // un formulario por línea para poder eliminar ese producto
                echo "<form method='POST' action='carrito.php' style='margin:0;'>";
                echo "<input type='hidden' name='accion' value='eliminar'>";
                echo "<input type='hidden' name='id_producto' value='{$id}'>";
                echo "<button type='submit' class='btn btn-danger'>Eliminar</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- TODO (UT3): Mostrar el total calculado usando procesarTotalCarrito() -->
    <h3>Total Pedido: <?php echo number_format($total, 2, ',', '.'); ?> €</h3>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <!-- TODO (UT4): Inyectar aquí el campo hidden 'token' con el valor de $_SESSION['token'] -->
        <!-- el token va oculto, si alguien lo borra o lo cambia desde el inspector el pedido se bloquea -->
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>

    <!-- botón aparte para vaciar el carrito entero -->
    <form method="POST" action="carrito.php" style="margin-top: 0.5rem;">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
    </form>
</div>
</body>
</html>
