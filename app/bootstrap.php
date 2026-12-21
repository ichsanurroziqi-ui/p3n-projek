<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Csrf.php';
require_once __DIR__ . '/core/BaseModel.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/models/Petugas.php';
require_once __DIR__ . '/models/Pernikahan.php';
require_once __DIR__ . '/requests/PernikahanRequest.php';

Session::start();
