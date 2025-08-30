<?php
session_start();
error_reporting(0);
include("include/config.php");

$toastMsg = '';
$toastType = 'danger'; // نوع الرسالة: danger, success, warning, info

if(isset($_POST['submit'])) {
    $phone = $_POST['phone'];    
    $ppwd = md5($_POST['password']);

    $ret = mysqli_query($con,"SELECT * FROM users WHERE phone='$phone' AND password='$ppwd'");
    $num = mysqli_fetch_array($ret);

    if($num>0) {
        $_SESSION['login'] = $phone;
        $_SESSION['id'] = $num['id'];
        $pid = $num['id'];
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 1;

        mysqli_query($con,"INSERT INTO userlog(uid,username,userip,status) VALUES('$pid','$phone','$uip','$status')");
        header("location:dashboard.php");
        exit;
    } else {
        $_SESSION['login'] = $phone;    
        $uip = $_SERVER['REMOTE_ADDR'];
        $status = 0;
        mysqli_query($con,"INSERT INTO userlog(username,userip,status) VALUES('$phone','$uip','$status')");

        $toastMsg = "رقم الهاتف أو كلمة المرور غير صحيحة";
        $toastType = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل الدخول</title>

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
    background: linear-gradient(to right, #667eea, #764ba2);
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
    border-color: #764ba2;
}

.btn-primary {
    background: #764ba2;
    border: none;
}

.btn-primary:hover {
    background: #667eea;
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
    <h4>تسجيل الدخول</h4>

    <form id="loginForm" method="post">
        <div class="mb-3 position-relative">
            <input type="text" name="phone" id="phone" class="form-control" placeholder="رقم الهاتف" required pattern="\d{11}">
            <i class="fa fa-phone"></i>
        </div>
        <div class="mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="كلمة المرور" required>
            <i class="fa fa-lock"></i>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
        <p class="mt-3 text-center">
    ليس لديك حساب؟ <a href="registration.php">إنشاء حساب</a>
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
    // تحقق من طول الرقم قبل الإرسال
    $("#loginForm").submit(function(e){
        var phone = $("#phone").val();
        if(phone.length != 11){
            e.preventDefault();
            var toastEl = new bootstrap.Toast(document.getElementById('loginToast'));
            $("#loginToast .toast-body").text('الرقم يجب أن يكون 11 رقم');
            toastEl.show();
        }
    });

    // عرض Toast إذا فيه رسالة من السيرفر
    <?php if(!empty($toastMsg)): ?>
        var toastElServer = new bootstrap.Toast(document.getElementById('loginToast'));
        toastElServer.show();
    <?php endif; ?>
});
</script>

</body>
</html>
