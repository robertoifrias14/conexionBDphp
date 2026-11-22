<?php

declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private ?string $idTienda = null;
    private string $nombreTienda = '';
    private ?string $direccion = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $codigoPostal = null;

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
        $this->idTienda = trim($datos['id_tienda'] ?? '');
        $this->nombreTienda = trim($datos['nombre_tienda'] ?? '');
        $this->direccion = trim($datos['direccion'] ?? '') ?: null;
        $this->ciudad = trim($datos['ciudad'] ?? '') ?: null;
        $this->estado = trim($datos['estado'] ?? '') ?: null;
        $this->codigoPostal = trim($datos['codigo_postal'] ?? '') ?: null;

        if ($this->idTienda === '' || $this->nombreTienda === '') {
            throw new InvalidArgumentException('ID y nombre de tienda son obligatorios.');
        }

        $sql = 'INSERT INTO tiendas (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal)
                VALUES (:id_tienda, :nombre_tienda, :direccion, :ciudad, :estado, :codigo_postal)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda' => $this->idTienda,
            ':nombre_tienda' => $this->nombreTienda,
            ':direccion' => $this->direccion,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':codigo_postal' => $this->codigoPostal,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->nombreTienda = trim($datos['nombre_tienda'] ?? '');
        $this->direccion = trim($datos['direccion'] ?? '') ?: null;
        $this->ciudad = trim($datos['ciudad'] ?? '') ?: null;
        $this->estado = trim($datos['estado'] ?? '') ?: null;
        $this->codigoPostal = trim($datos['codigo_postal'] ?? '') ?: null;

        if (trim($id) === '' || $this->nombreTienda === '') {
            throw new InvalidArgumentException('El nombre de la tienda no puede estar vacío.');
        }

        $sql = 'UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direccion = :direccion,
                    ciudad = :ciudad,
                    estado = :estado,
                    codigo_postal = :codigo_postal
                WHERE id_tienda = :id_tienda';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $this->nombreTienda,
            ':direccion' => $this->direccion,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':codigo_postal' => $this->codigoPostal,
            ':id_tienda' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute([':id' => $id]);
    }
}