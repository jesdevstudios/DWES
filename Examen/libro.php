<?php
class Libro{
    public string $titulo;
    public string $autor;
    public int $isbn;


    public function __construct(string $titulo,string $autor, int $isbn) {
    $this->titulo = $titulo;
    $this->autor = $autor;
    $this->isbn = $isbn;
    }

    public function __destruct(){
    echo "Libro agotado: ($this->titulo = $titulo)<br>";
    echo "Libro agotado: ($this->autor = $autor)<br>";
    echo "Libro agotado: ($this->isbn = $isbn)<br>";
    }
}
?>