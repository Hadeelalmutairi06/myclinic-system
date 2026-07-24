<?php
/** Staff - CRUD for the staff table. */
class Staff
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(bool $activeOnly = false): array
    {
        $sql = 'SELECT * FROM staff';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY full_name';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM staff WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO staff (full_name, phone, email, position, working_hours, status)
             VALUES (:full_name, :phone, :email, :position, :working_hours, :status)'
        );
        $stmt->execute([
            'full_name'      => $d['full_name'],
            'phone'          => $d['phone'] ?: null,
            'email'          => $d['email'] ?: null,
            'position'       => $d['position'] ?: null,
            'working_hours'  => $d['working_hours'] ?: null,
            'status'         => $d['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE staff SET full_name = :full_name, phone = :phone, email = :email,
             position = :position, working_hours = :working_hours, status = :status WHERE id = :id'
        );
        return $stmt->execute([
            'full_name'      => $d['full_name'],
            'phone'          => $d['phone'] ?: null,
            'email'          => $d['email'] ?: null,
            'position'       => $d['position'] ?: null,
            'working_hours'  => $d['working_hours'] ?: null,
            'status'         => $d['status'] ?? 'active',
            'id'             => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM staff WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function inUse(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments WHERE staff_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
