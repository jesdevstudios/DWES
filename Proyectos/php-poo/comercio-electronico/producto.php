<?php
class Producto {
    public int $id;
    public string $nombre;
    public float $precio;
    public int $stock;

    public function __construct(int $id, string $nombre, float $precio, int $stock) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function hayStock(int $cantidad): bool {
        return $this->stock >= $cantidad;
    }

    public function reducirStock(int $cantidad): void {
        if ($this->hayStock($cantidad)) {
            $this->stock -= $cantidad;
        }
    }
}