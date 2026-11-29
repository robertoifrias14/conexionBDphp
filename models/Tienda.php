<?php

declare(strict_types=1);

class Tienda
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM tiendas ORDER BY nombre_tienda ASC');
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $datos): bool
    {
        $idTienda = trim($datos['id_tienda'] ?? '');
        $nombreTienda = trim($datos['nombre_tienda'] ?? '');
        $direccTienda = trim($datos['direcc_tienda'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $pais = trim($datos['pais'] ?? 'USA');
        $codPostal = trim($datos['cod_postal'] ?? '');
        $terminos = trim($datos['terminos'] ?? 'Net 30');

        if ($idTienda === '' || $nombreTienda === '') {
            throw new InvalidArgumentException('El ID y el nombre de la tienda son obligatorios.');
        }

        $sql = 'INSERT INTO tiendas (
                    id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                ) VALUES (
                    :id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos
                )';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda' => $idTienda,
            ':nombre_tienda' => $nombreTienda,
            ':direcc_tienda' => $direccTienda,
            ':ciudad' => $ciudad,
            ':estado' => $estado,
            ':pais' => $pais,
            ':cod_postal' => $codPostal,
            ':terminos' => $terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $nombreTienda = trim($datos['nombre_tienda'] ?? '');
        $direccTienda = trim($datos['direcc_tienda'] ?? '');
        $ciudad = trim($datos['ciudad'] ?? '');
        $estado = trim($datos['estado'] ?? '');
        $pais = trim($datos['pais'] ?? 'USA');
        $codPostal = trim($datos['cod_postal'] ?? '');
        $terminos = trim($datos['terminos'] ?? 'Net 30');

        if (trim($id) === '' || $nombreTienda === '') {
            throw new InvalidArgumentException('El nombre de la tienda no puede estar vacío.');
        }

        $sql = 'UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $nombreTienda,
            ':direcc_tienda' => $direccTienda,
            ':ciudad' => $ciudad,
            ':estado' => $estado,
            ':pais' => $pais,
            ':cod_postal' => $codPostal,
            ':terminos' => $terminos,
            ':id_tienda' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }
}