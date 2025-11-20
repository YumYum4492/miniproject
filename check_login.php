<?php
// check_login.php
session_start();
require_once 'connect.php';
mysqli_set_charset($con, 'utf8mb4');

// กันเข้าตรง
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.php'); exit;
}

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH'])==='xmlhttprequest');

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
  $msg='กรุณากรอก Username และ Password';
  if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
  echo "<script>alert('$msg');history.back();</script>"; exit;
}

$sql  = "SELECT `Cus_ID`,`Username`,`Password`,`FullName`,`role`
         FROM `customers` WHERE `Username`=? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$ok = false; 
$row = mysqli_fetch_assoc($res);

if ($row && password_verify($password, $row['Password'])) {
    $ok = true;
}

if ($ok) {
  $_SESSION['user_id']  = $row['Cus_ID'];
  $_SESSION['username'] = $row['Username'];
  $_SESSION['fullname'] = $row['FullName'];
  $_SESSION['role']     = $row['role'];

  if($isAjax){
    echo json_encode(['success'=>true,'username'=>$row['Username'],'fullname'=>$row['FullName'],'role'=>$row['role']]);
    exit;
  }
  header('Location: profile.php'); exit;
}

$msg='username หรือ password ไม่ถูกต้อง';
if($isAjax){ echo json_encode(['success'=>false,'message'=>$msg]); exit; }
echo "<script>alert('$msg');history.back();</script>"; exit;
