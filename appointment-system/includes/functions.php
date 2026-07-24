<?php
/**
 * Common helper functions.
 */

/** Escape output to prevent XSS. Use for ALL dynamic data printed into HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Trim + strip tags for basic input sanitization (defense in depth; still use prepared statements). */
function clean(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/** Flash message helpers (stored in session, shown once). */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

/** Fetch a setting value from the settings table (cached per request). */
function get_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $stmt = Database::getConnection()->query('SELECT setting_key, setting_value FROM settings');
        foreach ($stmt->fetchAll() as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

function format_date(string $date, string $format = 'M d, Y'): string
{
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '';
}

function format_time(string $time, string $format = 'h:i A'): string
{
    $ts = strtotime($time);
    return $ts ? date($format, $ts) : '';
}

function format_money(float $amount): string
{
    return get_setting('currency_symbol', '$') . number_format($amount, 2);
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'Pending'   => 'badge-pending',
        'Confirmed' => 'badge-confirmed',
        'Completed' => 'badge-completed',
        'Cancelled' => 'badge-cancelled',
        default     => 'badge-secondary',
    };
}

/** Basic pagination helper. Returns [offset, limit, page]. */
function paginate(int $totalRows, int $perPage = 10): array
{
    $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    return [$offset, $perPage, $page, $totalPages];
}

function log_activity(?int $userId, string $action): void
{
    try {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO activity_log (user_id, action) VALUES (:uid, :action)'
        );
        $stmt->execute(['uid' => $userId, 'action' => $action]);
    } catch (Throwable $e) {
        // Silently fail logging - never break the app because of the audit trail.
    }
}
