<?php
class Persona {
    private $nombre;
    private $apellido;
    private $dni;
    private $fechaNac;
    private $genero;
    private $nacionalidad;
    private $emision;
    private $validez;
    private $numSoporte;

    // Constructor
    public function __construct($nombre, $apellido, $dni, $fechaNac, $genero, $nacionalidad, $emision, $validez, $numSoporte) {
        $this->setNombre($nombre);
        $this->setApellido($apellido);
        $this->setDni($dni);
        $this->fechaNac = $fechaNac;
        $this->genero = $genero;
        $this->nacionalidad = $nacionalidad;
        $this->emision = $emision;
        $this->validez = $validez;
        $this->numSoporte = $numSoporte;
    }

    // Destructor
    public function __destruct() {
        echo "Persona cerrada: {$this->nombre}<br>";
        echo "Persona cerrada: {$this->apellido}<br>";
        echo "Persona cerrada: {$this->dni}<br>";
        echo "Persona cerrada: {$this->fechaNac}<br>";
        echo "Persona cerrada: {$this->genero}<br>";
        echo "Persona cerrada: {$this->nacionalidad}<br>";
        echo "Persona cerrada: {$this->emision}<br>";
        echo "Persona cerrada: {$this->validez}<br>";
        echo "Persona cerrada: {$this->numSoporte}<br>";
    }

    // Getters
    public function getNombre() { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
    public function getDni() { return $this->dni; }
    public function getFechaNac() { return $this->fechaNac; }
    public function getGenero() { return $this->genero; }
    public function getNacionalidad() { return $this->nacionalidad; }
    public function getEmision() { return $this->emision; }
    public function getValidez() { return $this->validez; }
    public function getNumSoporte() { return $this->numSoporte; }

    // Setters
    public function setNombre($nombre) {
        if (strlen($nombre) >= 3) {
            $this->nombre = $nombre;
        } else {
            throw new Exception("El nombre debe tener al menos 3 caracteres");
        }
    }

    public function setApellido($apellido) {
        if (strlen($apellido) >= 3) {
            $this->apellido = $apellido;
        } else {
            throw new Exception("El apellido debe tener al menos 3 caracteres");
        }
    }

    public function setDni($dni) {
        if (strlen($dni) == 9) {
            $this->dni = $dni;
        } else {
            throw new Exception("El DNI debe tener exactamente 9 caracteres");
        }
    }

    public function setFechaNac($fechaNac) { $this->fechaNac = $fechaNac; }
    public function setEmision($emision) { $this->emision = $emision; }
    public function setNumSoporte($numSoporte) { $this->numSoporte = $numSoporte; }
} // <-- Aquí se cierra la clase

// Objeto (fuera de la clase y con los 9 parámetros)
try {
    $persona1 = new Persona(
        "Carmen",
        "García",
        "12345678Z",
        "1995-05-20",
        "Mujer",
        "Española",
        "2022-01-10",
        "2032-01-10",
        "AAA123456"
    );
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
