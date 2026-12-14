<?php
// 1. Crear catálogo de productos
$teclado = new Producto(1, "Teclado Mecánico", 85.50, 10);
$raton   = new Producto(2, "Ratón Inalámbrico", 35.00, 5);

// 2. Registrar o cargar un cliente
$cliente = new Usuario(101, "Ana García", "ana@ejemplo.com", "Calle Mayor 12, Oviedo");

// 3. El cliente añade productos al carrito
$carrito = new Carrito();
$carrito->agregar($teclado, 1);
$carrito->agregar($raton, 2);

echo "Total del carrito: " . $carrito->calcularTotal() . " €\n"; // 155.5 €

// 4. Finalizar compra y generar pedido
$pedido = new Pedido(5001, $cliente, $carrito);

if ($pedido->procesarCompra($carrito)) {
    echo "Pedido #{$pedido->id} confirmado. Estado: {$pedido->estado}.\n";
    echo "Stock restante de ratones: {$raton->stock}\n"; // Quedan 3
}