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
        echo "Persona destruida: {$this->nombre} {$this->apellido}<br>";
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
} 

// ==========================================
// CLASE DERIVADA: Docente
// ==========================================
class Docente extends Persona {
    private $codigoDocente;
    private $especialidad;
    private $salario;

    // Constructor de Docente (usa parent::__construct para los datos heredados de Persona)
    public function __construct($nombre, $apellido, $dni, $fechaNac, $genero, $nacionalidad, $emision, $validez, $numSoporte, $codigoDocente, $especialidad, $salario) {
        parent::__construct($nombre, $apellido, $dni, $fechaNac, $genero, $nacionalidad, $emision, $validez, $numSoporte);
        $this->setCodigoDocente($codigoDocente);
        $this->setEspecialidad($especialidad);
        $this->setSalario($salario);
    }

    // Destructor de Docente
    public function __destruct() {
        echo "Docente destruido: {$this->getNombre()} ({$this->codigoDocente})<br>";
    }

    // Getters propios de Docente
    public function getCodigoDocente() { return $this->codigoDocente; }
    public function getEspecialidad() { return $this->especialidad; }
    public function getSalario() { return $this->salario; }

    // Setters propios de Docente con validaciones
    public function setCodigoDocente($codigoDocente) {
        if (!empty($codigoDocente)) {
            $this->codigoDocente = $codigoDocente;
        } else {
            throw new Exception("El código de docente no puede estar vacío");
        }
    }

    public function setEspecialidad($especialidad) {
        if (strlen($especialidad) >= 3) {
            $this->especialidad = $especialidad;
        } else {
            throw new Exception("La especialidad debe tener al menos 3 caracteres");
        }
    }

    public function setSalario($salario) {
        if ($salario > 0) {
            $this->salario = $salario;
        } else {
            throw new Exception("El salario debe ser mayor que 0");
        }
    }

    // Método para mostrar todos los datos del docente
    public function mostrarDatosDocente() {
        echo "<h3>Datos del Docente:</h3>";
        echo "Nombre: " . $this->getNombre() . " " . $this->getApellido() . "<br>";
        echo "DNI: " . $this->getDni() . "<br>";
        echo "Fecha de Nacimiento: " . $this->getFechaNac() . "<br>";
        echo "Género: " . $this->getGenero() . "<br>";
        echo "Nacionalidad: " . $this->getNacionalidad() . "<br>";
        echo "Código Docente: " . $this->codigoDocente . "<br>";
        echo "Especialidad: " . $this->especialidad . "<br>";
        echo "Salario: $" . number_format($this->salario, 2) . "<br><hr>";
    }
}

// ==========================================
// PRUEBA CON UN OBJETO
// ==========================================
try {
    // Creación del objeto Docente pasándole los 9 parámetros de Persona + los 3 propios
    $docente1 = new Docente(
        "Ana",
        "Rodríguez",
        "87654321Z",
        "1980-08-12",
        "Mujer",
        "Española",
        "2020-03-15",
        "2030-03-15",
        "DOC123456",
        "PROF-9988",
        "Matemáticas",
        2500.50
    );

    // Mostrar los datos usando el método creado
    $docente1->mostrarDatosDocente();

    // Probando un setter heredado y uno propio
    $docente1->setEspecialidad("Física y Matemáticas");
    $docente1->setSalario(2700.00);

    echo "<b>Después de actualizar la especialidad y el salario:</b><br>";
    echo "Nueva Especialidad: " . $docente1->getEspecialidad() . "<br>";
    echo "Nuevo Salario: $" . number_format($docente1->getSalario(), 2) . "<br><hr>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}
?>