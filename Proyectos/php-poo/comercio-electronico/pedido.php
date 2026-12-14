<?php
class Carrito {
    // Estructura: [id_producto => ['producto' => Producto, 'cantidad' => int]]
    private array $items = [];

    public function agregar(Producto $producto, int $cantidad = 1): bool {
        if (!$producto->hayStock($cantidad)) {
            return false; // No hay suficiente inventario
        }

        if (isset($this->items[$producto->id])) {
            $nuevaCantidad = $this->items[$producto->id]['cantidad'] + $cantidad;
            if (!$producto->hayStock($nuevaCantidad)) {
                return false;
            }
            $this->items[$producto->id]['cantidad'] = $nuevaCantidad;
        } else {
            $this->items[$producto->id] = [
                'producto' => $producto,
                'cantidad' => $cantidad
            ];
        }
        return true;
    }

    public function eliminar(int $productoId): void {
        unset($this->items[$productoId]);
    }

    public function calcularTotal(): float {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item['producto']->precio * $item['cantidad'];
        }
        return $total;
    }

    public function obtenerItems(): array {
        return $this->items;
    }

    public function vaciar(): void {
        $this->items = [];
    }
}