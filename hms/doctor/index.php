<?php
session_start();
error_reporting(0);
include("include/config.php");

$toastMsg = '';
$toastType = 'danger'; // danger, success, warning, info

if(isset($_POST['submit'])) {
    $email = $_POST['username'];    
    $ppwd = md5($_POST['password']);

    $ret = mysqli_query($con,"SELECT * FROM doctors WHERE docEmail='$email' AND password='$ppwd'");
    $num = mysqli_fetch_array($ret);

    if($num>0) {
        $_SESSION['dlogin'] = $email;
        $_SESSION['id'] = $num['id'];
        $did = $num['id'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 1;

        mysqli_query($con,"INSERT INTO doctorslog(uid,username,userip,status) VALUES('$did','$email','$uip','$status')");
        header("location:dashboard.php");
        exit;
    } else {
        $_SESSION['dlogin'] = $email;    
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 0;
        mysqli_query($con,"INSERT INTO doctorslog(username,userip,status) VALUES('$email','$uip','$status')");

        $toastMsg = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
        $toastType = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل دخول الطبيب</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<style>
body {
    font-family: 'Cairo', sans-serif;
    background: linear-gradient(to right, #36d1dc, #5b86e5);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    background-color: #fff;
    width: 100%;
    max-width: 400px;
}

.card h4 {
    font-weight: 700;
    color: #333;
    text-align: center;
    margin-bottom: 25px;
}

.form-control:focus {
    box-shadow: none;
    border-color: #5b86e5;
}

.btn-primary {
    background: #5b86e5;
    border: none;
}

.btn-primary:hover {
    background: #36d1dc;
}

.position-relative i {
    top: 12px;
    right: 10px;
    position: absolute;
    color: #888;
}

.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1060;
}
</style>
</head>
<body>

<div class="card">
    <h4>تسجيل دخول الطبيب</h4>

    <form id="loginForm" method="post">
        <div class="mb-3 position-relative">
            <input type="email" name="username" id="username" class="form-control" placeholder="البريد الإلكتروني" required>
            <i class="fa fa-user"></i>
        </div>
        <div class="mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="كلمة المرور" required>
            <i class="fa fa-lock"></i>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
        <p class="mt-3 text-center">
            هل تريد ان ضمن اطباء اسنان مصر <a href="doctor-join.php">إعادة تعيين</a>
        </p>
    </form>
</div>

<!-- Toast container -->
<div class="toast-container">
    <div class="toast align-items-center text-white bg-<?= $toastType ?> border-0" role="alert" aria-live="assertive" aria-atomic="true" id="loginToast">
        <div class="d-flex">
            <div class="toast-body">
                <?= $toastMsg ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    // عرض Toast إذا فيه رسالة من السيرفر
    <?php if(!empty($toastMsg)): ?>
        var toastElServer = new bootstrap.Toast(document.getElementById('loginToast'));
        toastElServer.show();
    <?php endif; ?>
});
</script>

</body>
</html>
