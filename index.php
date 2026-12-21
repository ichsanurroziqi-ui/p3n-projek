<?php
require_once __DIR__ . '/app/bootstrap.php';

if (Auth::check()) {
    redirect('dashboard.php');
}

redirect('login.php');
