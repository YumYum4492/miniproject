<?php
// upload_avatar.php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

// ต้องล็อกอินก่อน
if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$userId = (int)$_SESSION['user_id'];

// ถ้าไม่มีไฟล์อัปโหลด กลับไป
if (empty($_FILES['avatar']['name'])) {
  header('Location: profile.php');
  exit;
}

// ตรวจไฟล์
$file = $_FILES['avatar'];

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
if (!isset($allowed[$file['type']])) {
  echo "<script>alert('อนุญาตเฉพาะไฟล์ JPG, PNG, WEBP เท่านั้น'); window.location='profile.php';</script>";
  exit;
}

if ($file['error'] !== UPLOAD_ERR_OK) {
  echo "<script>alert('อัปโหลดไฟล์ไม่สำเร็จ'); window.location='profile.php';</script>";
  exit;
}

// ตั้งชื่อไฟล์
$ext = $allowed[$file['type']];
$targetDir  = 'uploads/avatars/';
if (!is_dir($targetDir)) {
  mkdir($targetDir, 0777, true);
}
$filename   = $userId . '_' . time() . '.' . $ext;
$targetPath = $targetDir . $filename;

// ย้ายไฟล์ไปเก็บ
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
  echo "<script>alert('ไม่สามารถบันทึกรูปได้'); window.location='profile.php';</script>";
  exit;
}

// อัปเดต DB
$sql  = "UPDATE customers SET avatar_path=? WHERE Cus_ID=? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "si", $targetPath, $userId);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo "<script>alert('เปลี่ยนรูปโปรไฟล์เรียบร้อยแล้ว'); window.location='profile.php';</script>";
exit;
