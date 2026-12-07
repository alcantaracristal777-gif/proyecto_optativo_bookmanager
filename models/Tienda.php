<?php

class Tienda
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM tiendas";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM tiendas
                WHERE id_tienda = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":id",$id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO tiendas
                (
                    id_tienda,
                    nombre_tienda,
                    direcc_tienda,
                    ciudad,
                    estado,
                    pais,
                    cod_postal,
                    terminos
                )
                VALUES
                (
                    :id_tienda,
                    :nombre_tienda,
                    :direcc_tienda,
                    :ciudad,
                    :estado,
                    :pais,
                    :cod_postal,
                    :terminos
                )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data);
    }

    public function update($data)
{
    $sql = "UPDATE tiendas SET
            nombre_tienda = :nombre_tienda,
            direcc_tienda = :direcc_tienda,
            ciudad = :ciudad,
            estado = :estado,
            pais = :pais,
            cod_postal = :cod_postal,
            terminos = :terminos
            WHERE id_tienda = :id_tienda";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute($data);
}

    public function delete($id)
    {
        $sql = "DELETE FROM tiendas
                WHERE id_tienda = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}