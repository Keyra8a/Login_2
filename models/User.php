<?php

class User {

    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    public function create($nombre, $email, $password)
    {
        $sql = $this->db->prepare(
            "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)"
        );
        $sql->bind_param("sss", $nombre, $email, $password);
        return $sql->execute();
    }

    public function login($email)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM usuarios WHERE email = ? LIMIT 1"
        );
        $sql->bind_param("s", $email);
        $sql->execute();
        $result = $sql->get_result();
        return $result->fetch_assoc();
    }

    public function all()
    {
        $result = $this->db->query("SELECT * FROM usuarios");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($id)
    {
        $sql = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $sql->bind_param("i", $id);
        $sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function updateUser($id, $nombre, $email)
    {
        $sql = $this->db->prepare(
            "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?"
        );
        $sql->bind_param("ssi", $nombre, $email, $id);
        return $sql->execute();
    }
}
