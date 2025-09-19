<?php

require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Categories.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Instantiate classes to access methods
$db = new Database();
$userObj = new User();
$pdo = $db->getPDO();

// Instantiate Database and get PDO
$databaseObj = new Database();
$pdo = $databaseObj->getPDO();

$categoryObj = new Categories();