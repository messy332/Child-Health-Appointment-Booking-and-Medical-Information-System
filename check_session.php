<?php
session_start();

// Check which role is logged in
$logged_in = false;
$role = '';

if (isset($_SESSION['session_user'])) {
    $logged_in = true;
    $role = 'admin';
} elseif (isset($_SESSION['doctor_username'])) {
    $logged_in = true;
    $role = 'doctor';
} elseif (isset($_SESSION['username'])) {
    $logged_in = true;
    $role = 'patient';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'logged_in' => $logged_in,
    'role' => $role
]);
