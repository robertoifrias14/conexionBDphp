<?php

declare(strict_types=1);

class Titulo
{
    private PDO $db;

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
        $idTitulo = trim($datos['id_titulo'] ?? '');
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? '');
        $idPub = trim($datos['id_pub'] ?? '');
        $precioRaw = trim((string) ($datos['precio'] ?? ''));
        $precio = $precioRaw === '' ? null : (float) $precioRaw;
        $notas = trim($datos['notas'] ?? '');
        $fechaPub = trim($datos['fecha_pub'] ?? '');
        $contrato = trim($datos['contrato'] ?? '1');

        if ($idTitulo === '' || $titulo === '' || $idPub === '') {
            throw new InvalidArgumentException('El ID, el título y la editorial son obligatorios.');
        }
        if ($precio !== null && $precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        if ($fechaPub === '') {
            $fechaPub = date('Y-m-d H:i:s');
        } elseif (strlen($fechaPub) === 10) {
            $fechaPub .= ' 00:00:00';
        } else {
            $fechaPub = str_replace('T', ' ', $fechaPub);
            if (strlen($fechaPub) === 16) {
                $fechaPub .= ':00';
            }
        }

        $sql = 'INSERT INTO titulos (
                    id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                ) VALUES (
                    :id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato
                )';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo' => $idTitulo,
            ':titulo' => $titulo,
            ':tipo' => $tipo,
            ':id_pub' => $idPub,
            ':precio' => $precio,
            ':avance' => isset($datos['avance']) && $datos['avance'] !== '' ? (float) $datos['avance'] : 0,
            ':total_ventas' => isset($datos['total_ventas']) && $datos['total_ventas'] !== '' ? (int) $datos['total_ventas'] : 0,
            ':notas' => $notas,
            ':fecha_pub' => $fechaPub,
            ':contrato' => $contrato !== '' ? $contrato : '1',
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? '');
        $idPub = trim($datos['id_pub'] ?? '');
        $precioRaw = trim((string) ($datos['precio'] ?? ''));
        $precio = $precioRaw === '' ? null : (float) $precioRaw;
        $notas = trim($datos['notas'] ?? '');
        $contrato = trim($datos['contrato'] ?? '1');

        if (trim($id) === '' || $titulo === '' || $idPub === '') {
            throw new InvalidArgumentException('El título y la editorial son obligatorios.');
        }
        if ($precio !== null && $precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        $sql = 'UPDATE titulos
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    notas = :notas,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => $titulo,
            ':tipo' => $tipo,
            ':id_pub' => $idPub,
            ':precio' => $precio,
            ':notas' => $notas,
            ':contrato' => $contrato !== '' ? $contrato : '1',
            ':id_titulo' => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        return $stmt->execute([':id' => $id]);
    }
}