<?php
/** Customer - CRUD for the customers table. */
class Customer
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->db->prepare(
                'SELECT * FROM customers WHERE full_name LIKE :s OR phone LIKE :s OR email LIKE :s ORDER BY full_name'
            );
            $stmt->execute(['s' => "%$search%"]);
            return $stmt->fetchAll();
        }
        return $this->db->query('SELECT * FROM customers ORDER BY full_name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM customers WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function appointmentCount(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments WHERE customer_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO customers (full_name, phone, email, address, notes)
             VALUES (:full_name, :phone, :email, :address, :notes)'
        );
        $stmt->execute([
            'full_name' => $d['full_name'],
            'phone'     => $d['phone'],
            'email'     => $d['email'] ?: null,
            'address'   => $d['address'] ?: null,
            'notes'     => $d['notes'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE customers SET full_name = :full_name, phone = :phone, email = :email,
             address = :address, notes = :notes WHERE id = :id'
        );
        return $stmt->execute([
            'full_name' => $d['full_name'],
            'phone'     => $d['phone'],
            'email'     => $d['email'] ?: null,
            'address'   => $d['address'] ?: null,
            'notes'     => $d['notes'] ?: null,
            'id'        => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM customers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
