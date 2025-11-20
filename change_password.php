<?php
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

$user = "admin";  // username ที่ต้องการเปลี่ยน
$newPass = "123456";  // รหัสใหม่ที่ต้องการ

$hash = password_hash($newPass, PASSWORD_BCRYPT);

$sql = "UPDATE customers SET Password=? WHERE Username=? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ss", $hash, $user);
mysqli_stmt_execute($stmt);

echo "อัปเดตรหัสผ่านเรียบร้อย!";
