<?php
// register_save.php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH'])==='xmlhttprequest');

$username = trim($_POST['username'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$fullname = trim($_POST['full-name'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm  = trim($_POST['confirm_password'] ?? '');

if ($username===''||$phone===''||$fullname===''||$password===''||$confirm==='') {
  $msg='กรุณากรอกข้อมูลให้ครบ';
  if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
  echo "<script>alert('$msg');history.back();</script>"; exit;
}
if ($password !== $confirm) {
  $msg='รหัสผ่านไม่ตรงกัน';
  if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
  echo "<script>alert('$msg');history.back();</script>"; exit;
}
if (strlen($password) < 6) {
  $msg='รหัสผ่านควรมีอย่างน้อย 6 ตัวอักษร';
  if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
  echo "<script>alert('$msg');history.back();</script>"; exit;
}

$chk = mysqli_prepare($con, "SELECT 1 FROM `customers` WHERE `Username`=? LIMIT 1");
mysqli_stmt_bind_param($chk, "s", $username);
mysqli_stmt_execute($chk);
mysqli_stmt_store_result($chk);
if (mysqli_stmt_num_rows($chk) > 0) {
  mysqli_stmt_close($chk);
  $msg='มีชื่อผู้ใช้นี้แล้ว';
  if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
  echo "<script>alert('$msg');history.back();</script>"; exit;
}
mysqli_stmt_close($chk);

$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO `customers` (`Username`,`Phone`,`FullName`,`Password`,`role`) VALUES (?,?,?,?, 'user')";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $username, $phone, $fullname, $hash);

if (mysqli_stmt_execute($stmt)) {
  if($isAjax){ echo json_encode(['success'=>true]); exit; }
  echo "<script>alert('สมัครสมาชิกสำเร็จ');location='login.php';</script>";
} else {
  if($isAjax){ echo json_encode(['success'=>false,'message'=>'บันทึกไม่สำเร็จ']); exit; }
  echo "<script>alert('บันทึกไม่สำเร็จ');history.back();</script>";
}
