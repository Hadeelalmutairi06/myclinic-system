<?php
/**
 * Appointment - model/data-access class for the appointments table.
 */
class Appointment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Base SELECT with joined names, used by list/search/filter. */
    private function baseSelect(): string
    {
        return "SELECT a.*, s.name AS service_name, s.price AS service_price,
                        st.full_name AS staff_name
                 FROM appointments a
                 JOIN services s ON s.id = a.service_id
                 JOIN staff st ON st.id = a.staff_id";
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare($this->baseSelect() . ' WHERE a.id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * List appointments with optional search / filter / pagination.
     * $filters keys: search, status, date_range (today|week|month), offset, limit
     */
    public function list(array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(a.customer_name LIKE :search OR a.phone LIKE :search OR a.email LIKE :search OR s.name LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $where[] = 'a.status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['date'])) {
            $where[] = 'a.appointment_date = :date';
            $params['date'] = $filters['date'];
        }

        if (!empty($filters['date_range'])) {
            switch ($filters['date_range']) {
                case 'today':
                    $where[] = 'a.appointment_date = CURDATE()';
                    break;
                case 'week':
                    $where[] = 'YEARWEEK(a.appointment_date, 1) = YEARWEEK(CURDATE(), 1)';
                    break;
                case 'month':
                    $where[] = 'YEAR(a.appointment_date) = YEAR(CURDATE()) AND MONTH(a.appointment_date) = MONTH(CURDATE())';
                    break;
            }
        }

        $sql = $this->baseSelect();
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sortable = ['appointment_date', 'customer_name', 'status', 'created_at'];
        $sort = in_array($filters['sort'] ?? '', $sortable, true) ? $filters['sort'] : 'appointment_date';
        $dir = (($filters['dir'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
        $sql .= " ORDER BY a.$sort $dir, a.appointment_time $dir";

        if (isset($filters['limit'])) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        if (isset($filters['limit'])) {
            $stmt->bindValue('limit', (int) $filters['limit'], PDO::PARAM_INT);
            $stmt->bindValue('offset', (int) ($filters['offset'] ?? 0), PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $where = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(a.customer_name LIKE :search OR a.phone LIKE :search OR a.email LIKE :search OR s.name LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'a.status = :status';
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['date'])) {
            $where[] = 'a.appointment_date = :date';
            $params['date'] = $filters['date'];
        }
        if (!empty($filters['date_range'])) {
            switch ($filters['date_range']) {
                case 'today':
                    $where[] = 'a.appointment_date = CURDATE()';
                    break;
                case 'week':
                    $where[] = 'YEARWEEK(a.appointment_date, 1) = YEARWEEK(CURDATE(), 1)';
                    break;
                case 'month':
                    $where[] = 'YEAR(a.appointment_date) = YEAR(CURDATE()) AND MONTH(a.appointment_date) = MONTH(CURDATE())';
                    break;
            }
        }

        $sql = 'SELECT COUNT(*) FROM appointments a JOIN services s ON s.id = a.service_id';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO appointments
             (customer_id, customer_name, phone, email, service_id, staff_id, appointment_date, appointment_time, status, notes, created_by)
             VALUES (:customer_id, :customer_name, :phone, :email, :service_id, :staff_id, :appointment_date, :appointment_time, :status, :notes, :created_by)'
        );
        $stmt->execute([
            'customer_id'       => $data['customer_id'] ?? null,
            'customer_name'     => $data['customer_name'],
            'phone'             => $data['phone'],
            'email'             => $data['email'] ?: null,
            'service_id'        => $data['service_id'],
            'staff_id'          => $data['staff_id'],
            'appointment_date'  => $data['appointment_date'],
            'appointment_time'  => $data['appointment_time'],
            'status'            => $data['status'] ?? 'Pending',
            'notes'             => $data['notes'] ?: null,
            'created_by'        => $data['created_by'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE appointments SET
                customer_name = :customer_name,
                phone = :phone,
                email = :email,
                service_id = :service_id,
                staff_id = :staff_id,
                appointment_date = :appointment_date,
                appointment_time = :appointment_time,
                status = :status,
                notes = :notes
             WHERE id = :id'
        );
        return $stmt->execute([
            'customer_name'    => $data['customer_name'],
            'phone'            => $data['phone'],
            'email'            => $data['email'] ?: null,
            'service_id'       => $data['service_id'],
            'staff_id'         => $data['staff_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status'           => $data['status'],
            'notes'            => $data['notes'] ?: null,
            'id'               => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM appointments WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /** Dashboard statistics summary. */
    public function stats(): array
    {
        $q = function (string $sql) {
            return (int) $this->db->query($sql)->fetchColumn();
        };
        return [
            'total'     => $q('SELECT COUNT(*) FROM appointments'),
            'today'     => $q("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()"),
            'upcoming'  => $q("SELECT COUNT(*) FROM appointments WHERE appointment_date > CURDATE() AND status IN ('Pending','Confirmed')"),
            'completed' => $q("SELECT COUNT(*) FROM appointments WHERE status = 'Completed'"),
            'cancelled' => $q("SELECT COUNT(*) FROM appointments WHERE status = 'Cancelled'"),
        ];
    }

    /** Appointment counts for the last N days (for charts). */
    public function dailyCounts(int $days = 7): array
    {
        $stmt = $this->db->prepare(
            "SELECT appointment_date AS d, COUNT(*) AS c
             FROM appointments
             WHERE appointment_date BETWEEN DATE_SUB(CURDATE(), INTERVAL :days DAY) AND CURDATE()
             GROUP BY appointment_date ORDER BY appointment_date"
        );
        $stmt->bindValue('days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function statusBreakdown(): array
    {
        $stmt = $this->db->query("SELECT status, COUNT(*) AS c FROM appointments GROUP BY status");
        return $stmt->fetchAll();
    }

    /** Appointments for a given month, keyed by date - for the calendar view. */
    public function forMonth(int $year, int $month): array
    {
        $stmt = $this->db->prepare(
            $this->baseSelect() . ' WHERE YEAR(a.appointment_date) = :y AND MONTH(a.appointment_date) = :m ORDER BY a.appointment_time'
        );
        $stmt->execute(['y' => $year, 'm' => $month]);
        return $stmt->fetchAll();
    }

    public function between(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            $this->baseSelect() . ' WHERE a.appointment_date BETWEEN :s AND :e ORDER BY a.appointment_date, a.appointment_time'
        );
        $stmt->execute(['s' => $start, 'e' => $end]);
        return $stmt->fetchAll();
    }
}
