<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa Y comprobar que $_SESSION['usuario']['rol'] === 'admin'.
// Si es 'cliente', redirigir a catalogo.php

//si no hay sesión es que no ha hecho login, lo mando al index como en el resto de páginas
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit();
}

//si el rol del usuario no es admin (es cliente) redirige al catálogo y termina el script
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit();
}

$mensaje = '';
$error = '';

// TODO (UT3/UT4): Procesar formulario POST para actualizar el stock de un producto en $_SESSION['catalogo']
// Validar con filter_input y lanzar/capturar excepción si el stock es negativo.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // cambio FILTER_SANITIZE_STRING por FILTER_SANITIZE_SPECIAL_CHARS porque el primero está obsoleto desde PHP 8.1 y saca un aviso (en el visual me salía tachado y con un mensaje de obsoleto)
    $idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_SANITIZE_SPECIAL_CHARS);
    $nuevoStock = filter_input(INPUT_POST, 'nuevoStock', FILTER_VALIDATE_INT);

    try {
        // compruebo que el producto existe para no crear uno nuevo vacío en el catálogo
        if (!$idProducto || !isset($_SESSION['catalogo'][$idProducto])) {
            throw new Exception("El producto no existe.");
        }
        if ($nuevoStock === false || $nuevoStock === null || $nuevoStock < 0) {
            throw new Exception("El stock debe ser un número entero no negativo.");
        }

        // Actualizar el stock en $_SESSION['catalogo']
        $_SESSION['catalogo'][$idProducto]['stock'] = $nuevoStock;
        $mensaje = "Stock actualizado correctamente.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <!-- muestro el mensaje de ok o el error de la excepción -->
    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alerta alerta-error"><?php echo $error; ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Actualizar Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['catalogo'] y mostrar formulario por fila para modificar el stock
            foreach ($_SESSION['catalogo'] as $id => $producto) {
                echo "<tr>";
                echo "<td>{$id}</td>";
                echo "<td>{$producto['nombre']}</td>";
                echo "<td>{$producto['categoria']}</td>";
                echo "<td>{$producto['stock']}</td>";
                echo "<td>";
                echo "<form method='post' style='display:inline;'>";
                echo "<input type='hidden' name='idProducto' value='{$id}'>";
                echo "<input type='number' name='nuevoStock' value='{$producto['stock']}' min='0' required>";
                echo "<button type='submit'>Actualizar</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>