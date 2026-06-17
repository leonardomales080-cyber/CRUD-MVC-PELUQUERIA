<?php
class Producto {
    private $conn;
    public $id, $nombre, $precio, $fecha_adquisicion, $estado, $foto;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        return $this->conn->query("SELECT * FROM productos ORDER BY id DESC");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $sql = "INSERT INTO productos (nombre, precio, fecha_adquisicion, estado, foto) VALUES (?, ?, ?, ?, ?)";
        return $this->conn->prepare($sql)->execute([$this->nombre, $this->precio, $this->fecha_adquisicion, $this->estado, $this->foto]);
    }

    public function update() {
        $sql = "UPDATE productos SET nombre=?, precio=?, fecha_adquisicion=?, estado=?, foto=? WHERE id=?";
        return $this->conn->prepare($sql)->execute([$this->nombre, $this->precio, $this->fecha_adquisicion, $this->estado, $this->foto, $this->id]);
    }

    public function delete($id) {
        return $this->conn->prepare("DELETE FROM productos WHERE id = ?")->execute([$id]);
    }
}