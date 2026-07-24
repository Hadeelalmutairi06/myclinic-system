<?php
require_once __DIR__ . '/config/config.php';

if (Auth::check()) {
    redirect(APP_URL . '/pages/dashboard.php');
} else {
    redirect(APP_URL . '/login.php');
}
