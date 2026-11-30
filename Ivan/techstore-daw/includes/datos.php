<?php
// TODO (UT3): Definir el array asociativo multidimensional $usuarios_base
// Debe contener: 'admin' (clave '1234', rol 'admin'), 'usuario' (clave '1234', rol 'cliente') y 'editor' (clave '1234', rol 'cliente')
$usuarios_base = [
    'admin' => ['clave' => '1234', 'rol' => 'admin'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente'],
    'editor' => ['clave' => '1234', 'rol' => 'cliente']
];

// TODO (UT3): Definir el array multidimensional $catalogo_base indexado por ID ('P01', 'P02', ...)
// Campos por producto: 'nombre', 'categoria' ('Procesadores', 'Graficas', 'Perifericos'), 'precio' (float), 'stock' (int)
$catalogo_base = [
    // ejemplos de productos, pide mínimo 6
    'P01' => ['nombre' => 'Procesador Intel i9', 'categoria' => 'Procesadores', 'precio' => 499.99, 'stock' => 10],
    'P02' => ['nombre' => 'Tarjeta Gráfica NVIDIA RTX 5080', 'categoria' => 'Graficas', 'precio' => 699.99, 'stock' => 5],
    'P03' => ['nombre' => 'Ratón Gaming Logitech G502', 'categoria' => 'Perifericos', 'precio' => 79.99, 'stock' => 20],
    'P04' => ['nombre' => 'Procesador AMD Ryzen 9', 'categoria' => 'Procesadores', 'precio' => 449.99, 'stock' => 8],
    'P05' => ['nombre' => 'Tarjeta Gráfica AMD Radeon RX 6800 XT', 'categoria' => 'Graficas', 'precio' => 649.99, 'stock' => 6],
    'P06' => ['nombre' => 'Teclado Mecánico Corsair K95 RGB', 'categoria' => 'Perifericos', 'precio' => 199.99, 'stock' => 15]
];

// TODO (UT3/UT4): Definir array asociativo $textos para soporte multi-idioma ('es' y 'en')
$textos = [

//array de arrays (español, inglés con las claves de cada uno en su respectivo idioma)
    'es' => [
        'bienvenida' => 'Bienvenido/a',
        'catalogo' => 'Catálogo',
        'carrito' => 'Carrito',
        'admin' => 'Panel Admin',
        'salir' => 'Cerrar sesión',
        'visitas' => 'Visitas a la tienda'
    ],
    'en' => [
        'bienvenida' => 'Welcome',
        'catalogo' => 'Catalog',
        'carrito' => 'Cart',
        'admin' => 'Admin Panel',
        'salir' => 'Logout',
        'visitas' => 'Store visits'
    ]
];