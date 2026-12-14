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
// CLASE DERIVADA: Estudiante
// ==========================================
class Estudiante extends Persona {
    private $matricula;
    private $carrera;
    private $promedio;

    // Constructor de Estudiante (usa parent::__construct para los datos de Persona)
    public function __construct($nombre, $apellido, $dni, $fechaNac, $genero, $nacionalidad, $emision, $validez, $numSoporte, $matricula, $carrera, $promedio) {
        parent::__construct($nombre, $apellido, $dni, $fechaNac, $genero, $nacionalidad, $emision, $validez, $numSoporte);
        $this->setMatricula($matricula);
        $this->setCarrera($carrera);
        $this->setPromedio($promedio);
    }

    // Destructor de Estudiante
    public function __destruct() {
        echo "Estudiante destruido: {$this->getNombre()} ({$this->matricula})<br>";
        // Nota: El destructor de la clase padre (Persona) se ejecuta automáticamente al finalizar.
    }

    // Getters propios de Estudiante
    public function getMatricula() { return $this->matricula; }
    public function getCarrera() { return $this->carrera; }
    public function getPromedio() { return $this->promedio; }

    // Setters propios de Estudiante con validaciones básicas
    public function setMatricula($matricula) {
        if (!empty($matricula)) {
            $this->matricula = $matricula;
        } else {
            throw new Exception("La matrícula no puede estar vacía");
        }
    }

    public function setCarrera($carrera) {
        if (strlen($carrera) >= 3) {
            $this->carrera = $carrera;
        } else {
            throw new Exception("La carrera debe tener al menos 3 caracteres");
        }
    }

    public function setPromedio($promedio) {
        if ($promedio >= 0 && $promedio <= 10) {
            $this->promedio = $promedio;
        } else {
            throw new Exception("El promedio debe estar entre 0 y 10");
        }
    }

    // Método para mostrar todos los datos del estudiante
    public function mostrarDatosEstudiante() {
        echo "<h3>Datos del Estudiante:</h3>";
        echo "Nombre: " . $this->getNombre() . " " . $this->getApellido() . "<br>";
        echo "DNI: " . $this->getDni() . "<br>";
        echo "Fecha de Nacimiento: " . $this->getFechaNac() . "<br>";
        echo "Género: " . $this->getGenero() . "<br>";
        echo "Nacionalidad: " . $this->getNacionalidad() . "<br>";
        echo "Matrícula: " . $this->matricula . "<br>";
        echo "Carrera: " . $this->carrera . "<br>";
        echo "Promedio: " . $this->promedio . "<br><hr>";
    }
}

// ==========================================
// PRUEBA CON UN OBJETO
// ==========================================
try {
    // Creación del objeto Estudiante con sus respectivos parámetros heredados y propios
    $estudiante1 = new Estudiante(
        "Carlos",
        "Martínez",
        "87654321X",
        "2001-11-15",
        "Hombre",
        "Española",
        "2023-05-10",
        "2033-05-10",
        "ZZZ987654",
        "MAT-2026-001",
        "Ingeniería Informática",
        9.1
    );

    // Mostrar los datos usando el método creado
    $estudiante1->mostrarDatosEstudiante();

    // Probando un Setter heredado y uno propio
    $estudiante1->setNombre("Carlos Alberto");
    $estudiante1->setPromedio(9.5);

    echo "<b>Después de actualizar el nombre y el promedio:</b><br>";
    echo "Nuevo Nombre: " . $estudiante1->getNombre() . "<br>";
    echo "Nuevo Promedio: " . $estudiante1->getPromedio() . "<br><hr>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}
?>