<?php
require_once __DIR__ . '/config/config.php';

if (Auth::check()) {
    log_activity(Auth::id(), 'Logged out');
}
Auth::logout();
redirect(APP_URL . '/login.php');
