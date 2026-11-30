<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';

// si ya hay sesión iniciada no tiene sentido volver a mostrar el login, lo mando al catálogo
if (isset($_SESSION['usuario'])) {
    header('Location: catalogo.php');
    exit();
}

$error = false;
$usuario_previo = $_COOKIE['ultimo_usuario'] ?? '';

// TODO (UT3/UT4): Comprobar si $_SERVER['REQUEST_METHOD'] == 'POST'
// 1. Filtrar 'usuario' y 'clave' con filter_input(INPUT_POST, ...)
// 2. Validar contra $usuarios_base
// 3. Si es correcto: guardar usuario en $_SESSION['usuario'], inicializar $_SESSION['catalogo'] = $catalogo_base,
//    inicializar $_SESSION['carrito'] = [], generar $_SESSION['token'] = hash('sha256', ...),
//    guardar cookie 'ultimo_usuario' y redirigir con header('Location: catalogo.php')
// 4. Si falla: $error = true
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) filtro los datos del formulario, no leo $_POST directamente
    //    el usuario lo saneo para que no puedan meter html, la clave la dejo tal cual porque se compara y no se pinta
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $clave = filter_input(INPUT_POST, 'clave');

    // 2) compruebo que el usuario existe en el array y que la clave coincide
    if ($usuario && isset($usuarios_base[$usuario]) && $usuarios_base[$usuario]['clave'] === $clave) {

        // regenero el id de la sesión al hacer login para evitar que reutilicen una sesión anterior
        session_regenerate_id(true);

        // 3) guardo en la sesión lo que necesito en el resto de páginas
        //    (la cabecera usa ['nombre'] y ['rol'], por eso lo guardo así)
        $_SESSION['usuario'] = [
            'nombre' => $usuario,
            'rol' => $usuarios_base[$usuario]['rol']
        ];
        $_SESSION['catalogo'] = $catalogo_base; // copio el catálogo a la sesión para que el admin pueda cambiar el stock
        $_SESSION['carrito'] = [];
        $_SESSION['token'] = hash('sha256', random_bytes(32)); // token aleatorio para el formulario de compra (CSRF)

        // cookie con el último usuario para rellenar el campo la próxima vez (7 días)
        setcookie('ultimo_usuario', $usuario, time() + 60 * 60 * 24 * 7, '/');

        header('Location: catalogo.php');
        exit();
    }

    // 4) si llega aquí es que el usuario o la clave no son correctos
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="login-box">
    <h2>Acceso a TechStore DAW</h2>

    <?php if (filter_input(INPUT_GET, 'redirigido')): ?>
        <div class="alerta alerta-error">Haga login para continuar.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alerta alerta-error">Revise usuario y contraseña.</div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario_previo); ?>" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
    </form>
</div>
</body>
</html>
