<?php
/** Service - CRUD for the services table. */
class Service
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM services';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY name';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO services (name, duration_minutes, price, description, status)
             VALUES (:name, :duration, :price, :description, :status)'
        );
        $stmt->execute([
            'name'        => $d['name'],
            'duration'    => $d['duration_minutes'],
            'price'       => $d['price'],
            'description' => $d['description'] ?: null,
            'status'      => $d['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE services SET name = :name, duration_minutes = :duration, price = :price,
             description = :description, status = :status WHERE id = :id'
        );
        return $stmt->execute([
            'name'        => $d['name'],
            'duration'    => $d['duration_minutes'],
            'price'       => $d['price'],
            'description' => $d['description'] ?: null,
            'status'      => $d['status'] ?? 'active',
            'id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function inUse(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments WHERE service_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
