<?php

class Titulo
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "
            SELECT t.*,
                   p.nombre_pub
            FROM titulos t
            LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
            ORDER BY t.titulo
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $sql = "
            SELECT *
            FROM titulos
            WHERE id_titulo = :id
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "
            INSERT INTO titulos
            (
                id_titulo,
                titulo,
                tipo,
                id_pub,
                precio,
                avance,
                total_ventas,
                notas,
                fecha_pub,
                contrato
            )
            VALUES
            (
                :id_titulo,
                :titulo,
                :tipo,
                :id_pub,
                :precio,
                :avance,
                :total_ventas,
                :notas,
                :fecha_pub,
                :contrato
            )
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data);
    }

    public function update($data)
    {
        $sql = "
            UPDATE titulos SET

            titulo = :titulo,
            tipo = :tipo,
            id_pub = :id_pub,
            precio = :precio,
            avance = :avance,
            total_ventas = :total_ventas,
            notas = :notas,
            fecha_pub = :fecha_pub,
            contrato = :contrato

            WHERE id_titulo = :id_titulo
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "
            DELETE FROM titulos
            WHERE id_titulo = :id
        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}