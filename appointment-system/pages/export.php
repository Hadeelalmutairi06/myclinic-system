<?php
/**
 * Export appointments as CSV, Excel (.xls via HTML table), or a
 * print-ready PDF view (uses the browser's print-to-PDF).
 *
 * For a "real" binary PDF without any browser step, install a library
 * such as mPDF or TCPDF via Composer and swap the `pdf` branch below -
 * see README.md > "Upgrading PDF export" for a drop-in example.
 */
require_once __DIR__ . '/../config/config.php';
Auth::requireLogin();

$type = $_GET['type'] ?? 'csv';

$filters = [
    'search'     => clean($_GET['search'] ?? ''),
    'status'     => clean($_GET['status'] ?? ''),
    'date'       => clean($_GET['date'] ?? ''),
    'date_range' => clean($_GET['range'] ?? ''),
];
if (!empty($_GET['date_from']) && !empty($_GET['date_to'])) {
    // used by the reports page date-range export links
}

$apptModel = new Appointment();
$rows = $apptModel->list($filters);

$columns = ['ID', 'Customer', 'Phone', 'Email', 'Service', 'Staff', 'Date', 'Time', 'Status', 'Notes'];

$mapRow = fn($a) => [
    $a['id'], $a['customer_name'], $a['phone'], $a['email'],
    $a['service_name'], $a['staff_name'],
    format_date($a['appointment_date']), format_time($a['appointment_time']),
    $a['status'], $a['notes'],
];

if ($type === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="appointments_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, $columns);
    foreach ($rows as $a) {
        fputcsv($out, $mapRow($a));
    }
    fclose($out);
    exit;
}

if ($type === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="appointments_' . date('Ymd_His') . '.xls"');
    echo "\xEF\xBB\xBF"; // UTF-8 BOM so Excel reads accents correctly
    echo '<table border="1"><tr>';
    foreach ($columns as $c) echo '<th>' . e($c) . '</th>';
    echo '</tr>';
    foreach ($rows as $a) {
        echo '<tr>';
        foreach ($mapRow($a) as $v) echo '<td>' . e((string) $v) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;
}

if ($type === 'pdf') {
    // Print-ready view; the browser's "Save as PDF" print destination produces the PDF.
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Appointments Report</title>
    <style>
      body { font-family: Arial, sans-serif; padding: 30px; color: #10172A; }
      h1 { font-size: 20px; margin-bottom: 4px; }
      p.meta { color: #5B6478; font-size: 12px; margin-top: 0; }
      table { width: 100%; border-collapse: collapse; margin-top: 16px; }
      th, td { border: 1px solid #E3E7F1; padding: 6px 8px; font-size: 12px; text-align: left; }
      th { background: #F4F6FB; }
      .print-btn { margin-bottom: 16px; }
      @media print { .print-btn { display: none; } }
    </style>
    </head>
    <body onload="window.print()">
      <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
      <h1><?= e(get_setting('clinic_name', APP_NAME)) ?> — Appointments Report</h1>
      <p class="meta">Generated <?= e(date('M d, Y h:i A')) ?> · <?= count($rows) ?> record(s)</p>
      <table>
        <thead><tr><?php foreach ($columns as $c) echo '<th>' . e($c) . '</th>'; ?></tr></thead>
        <tbody>
          <?php foreach ($rows as $a): ?>
            <tr><?php foreach ($mapRow($a) as $v) echo '<td>' . e((string) $v) . '</td>'; ?></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </body>
    </html>
    <?php
    exit;
}

redirect(APP_URL . '/pages/appointments/index.php');
