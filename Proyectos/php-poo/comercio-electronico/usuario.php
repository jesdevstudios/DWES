<?php
class Usuario {
    public int $id;
    public string $nombre;
    public string $email;
    public string $direccion;

    public function __construct(int $id, string $nombre, string $email, string $direccion) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->direccion = $direccion;
    }
}