<?php
require_once __DIR__ . '/../config/config.php';
Auth::requireLogin();

$year = (int) ($_GET['year'] ?? date('Y'));
$month = (int) ($_GET['month'] ?? date('n'));
if ($month < 1) { $month = 12; $year--; }
if ($month > 12) { $month = 1; $year++; }

$apptModel = new Appointment();
$monthAppointments = $apptModel->forMonth($year, $month);

$byDay = [];
foreach ($monthAppointments as $a) {
    $day = (int) date('j', strtotime($a['appointment_date']));
    $byDay[$day][] = $a;
}

$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = (int) date('t', $firstDayOfMonth);
$startWeekday = (int) date('w', $firstDayOfMonth); // 0 = Sunday
$monthLabel = date('F Y', $firstDayOfMonth);
$today = date('Y-m-d');

$prevMonth = $month - 1; $prevYear = $year;
$nextMonth = $month + 1; $nextYear = $year;

$pageTitle = 'Calendar';
$activeMenu = 'calendar';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <h1 class="h4 font-display mb-0">Calendar</h1>
  <div class="d-flex align-items-center gap-2">
    <a href="?year=<?= $prevYear ?>&month=<?= $prevMonth ?>" class="icon-btn"><i class="fa-solid fa-chevron-left"></i></a>
    <div class="fw-semibold font-display" style="min-width:160px;text-align:center;"><?= e($monthLabel) ?></div>
    <a href="?year=<?= $nextYear ?>&month=<?= $nextMonth ?>" class="icon-btn"><i class="fa-solid fa-chevron-right"></i></a>
    <a href="?year=<?= date('Y') ?>&month=<?= date('n') ?>" class="btn btn-outline-secondary btn-sm">Today</a>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="row row-cols-7 g-2 mb-2 text-center small fw-semibold text-muted">
      <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d): ?>
        <div class="col"><?= $d ?></div>
      <?php endforeach; ?>
    </div>
    <div class="row row-cols-7 g-2">
      <?php for ($i = 0; $i < $startWeekday; $i++): ?>
        <div class="col"><div class="calendar-cell" style="visibility:hidden;"></div></div>
      <?php endfor; ?>
      <?php for ($day = 1; $day <= $daysInMonth; $day++):
        $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $isToday = $dateStr === $today;
      ?>
        <div class="col">
          <div class="calendar-cell <?= $isToday ? 'today' : '' ?>">
            <div class="cal-date"><?= $day ?></div>
            <?php if (!empty($byDay[$day])): ?>
              <?php foreach (array_slice($byDay[$day], 0, 3) as $ev): ?>
                <a href="<?= e(APP_URL) ?>/pages/appointments/view.php?id=<?= (int) $ev['id'] ?>" class="cal-event d-block text-decoration-none">
                  <?= e(format_time($ev['appointment_time'], 'h:i A')) ?> · <?= e($ev['customer_name']) ?>
                </a>
              <?php endforeach; ?>
              <?php if (count($byDay[$day]) > 3): ?>
                <div class="small text-muted mt-1">+<?= count($byDay[$day]) - 3 ?> more</div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
