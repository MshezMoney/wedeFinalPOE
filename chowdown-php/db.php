<?php
session_start();
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'chowdown';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

function hashPassword($password) {
    return hash('sha256', $password);
}

function isLoggedIn() {
    return !empty($_SESSION['user']);
}

function isAdmin() {
    return !empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: staff-login.php');
        exit;
    }
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function searchInventory($mysqli, $query) {
    $sql = 'SELECT * FROM inventory';
    if ($query) {
        $search = '%' . $mysqli->real_escape_string($query) . '%';
        $sql .= " WHERE item_code LIKE ? OR name LIKE ? OR category LIKE ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sss', $search, $search, $search);
        $stmt->execute();
        return $stmt->get_result();
    }
    return $mysqli->query($sql);
}
