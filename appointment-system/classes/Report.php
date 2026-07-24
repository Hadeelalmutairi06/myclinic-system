<?php
/** Report - aggregate data for the reports page (daily/weekly/monthly). */
class Report
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function range(string $period): array
    {
        $today = date('Y-m-d');
        switch ($period) {
            case 'weekly':
                $start = date('Y-m-d', strtotime('monday this week'));
                $end   = date('Y-m-d', strtotime('sunday this week'));
                break;
            case 'monthly':
                $start = date('Y-m-01');
                $end   = date('Y-m-t');
                break;
            default: // daily
                $start = $today;
                $end   = $today;
        }
        return [$start, $end];
    }

    public function summary(string $period): array
    {
        [$start, $end] = $this->range($period);

        $stmt = $this->db->prepare(
            "SELECT a.*, s.name AS service_name, s.price AS service_price, st.full_name AS staff_name
             FROM appointments a
             JOIN services s ON s.id = a.service_id
             JOIN staff st ON st.id = a.staff_id
             WHERE a.appointment_date BETWEEN :s AND :e
             ORDER BY a.appointment_date, a.appointment_time"
        );
        $stmt->execute(['s' => $start, 'e' => $end]);
        $rows = $stmt->fetchAll();

        $totals = ['count' => count($rows), 'revenue' => 0, 'completed' => 0, 'cancelled' => 0, 'pending' => 0, 'confirmed' => 0];
        foreach ($rows as $r) {
            if ($r['status'] === 'Completed') {
                $totals['revenue'] += (float) $r['service_price'];
            }
            $totals[strtolower($r['status'])] = ($totals[strtolower($r['status'])] ?? 0) + 1;
        }

        return ['start' => $start, 'end' => $end, 'rows' => $rows, 'totals' => $totals];
    }

    /** Revenue and volume per service, within range - useful for reports charts. */
    public function byService(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT s.name, COUNT(*) AS total, SUM(CASE WHEN a.status='Completed' THEN s.price ELSE 0 END) AS revenue
             FROM appointments a JOIN services s ON s.id = a.service_id
             WHERE a.appointment_date BETWEEN :s AND :e
             GROUP BY s.id, s.name ORDER BY total DESC"
        );
        $stmt->execute(['s' => $start, 'e' => $end]);
        return $stmt->fetchAll();
    }
}
