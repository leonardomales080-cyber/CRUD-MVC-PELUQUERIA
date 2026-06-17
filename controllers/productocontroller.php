<?php
require_once 'config/database.php';
require_once 'models/producto.php';

class ProductoController {
    private $db, $producto;
    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->producto = new Producto($this->db);
    }

    public function index() {
        $productos = $this->producto->readAll()->fetchAll(PDO::FETCH_ASSOC);
        require 'views/lista.php';
    }

    public function save() {
        $this->producto->nombre = $_POST['nombre'];
        $this->producto->precio = $_POST['precio'];
        $this->producto->fecha_adquisicion = $_POST['fecha_adquisicion'];
        $this->producto->estado = $_POST['estado'];

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $name = time() . "_" . $_FILES['foto']['name'];
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $name);
            $this->producto->foto = $name;
        } else {
            $this->producto->foto = $_POST['foto_actual'] ?? null;
        }

        if (!empty($_POST['id'])) {
            $this->producto->id = $_POST['id'];
            $this->producto->update();
        } else {
            $this->producto->create();
        }
        header("Location: index.php");
    }

    public function delete($id) {
        $this->producto->delete($id);
        header("Location: index.php");
    }
}