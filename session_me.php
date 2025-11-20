<?php
// session_me.php
session_start();
header('Content-Type: application/json; charset=utf-8');

if(!empty($_SESSION['user_id'])){
  echo json_encode([
    'logged_in' => true,
    'user_id'   => (int)$_SESSION['user_id'],
    'username'  => $_SESSION['username'] ?? null,
    'fullname'  => $_SESSION['fullname'] ?? null,
    'role'      => $_SESSION['role'] ?? 'user'
  ]);
} else {
  echo json_encode(['logged_in'=>false]);
}
