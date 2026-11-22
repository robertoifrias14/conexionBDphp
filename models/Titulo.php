<?php

declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private ?string $idTitulo = null;
    private string $titulo = '';
    private ?string $tipo = null;
    private ?string $idPub = null;
    private float $precio = 0.0;
    private ?string $notas = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getPublicadores(): array
    {
        $stmt = $this->db->query('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC');
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        $sql = 'SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $datos): bool
    {
        $this->idTitulo = trim($datos['id_titulo'] ?? '');
        $this->titulo = trim($datos['titulo'] ?? '');
        $this->tipo = trim($datos['tipo'] ?? '') ?: null;
        $this->idPub = trim($datos['id_pub'] ?? '') ?: null;
        $this->precio = (float) ($datos['precio'] ?? 0);
        $this->notas = trim($datos['notas'] ?? '') ?: null;

        if ($this->idTitulo === '' || $this->titulo === '') {
            throw new InvalidArgumentException('El ID y el título del libro son obligatorios.');
        }
        if ($this->precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        $sql = 'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, notas)
                VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :notas)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo' => $this->idTitulo,
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->idPub,
            ':precio' => $this->precio,
            ':notas' => $this->notas,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->titulo = trim($datos['titulo'] ?? '');
        $this->tipo = trim($datos['tipo'] ?? '') ?: null;
        $this->idPub = trim($datos['id_pub'] ?? '') ?: null;
        $this->precio = (float) ($datos['precio'] ?? 0);
        $this->notas = trim($datos['notas'] ?? '') ?: null;

        if (trim($id) === '' || $this->titulo === '') {
            throw new InvalidArgumentException('El título del libro no puede estar vacío.');
        }
        if ($this->precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        $sql = 'UPDATE titulos
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    notas = :notas
                WHERE id_titulo = :id_titulo';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->idPub,
            ':precio' => $this->precio,
            ':notas' => $this->notas,
            ':id_titulo' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }
}