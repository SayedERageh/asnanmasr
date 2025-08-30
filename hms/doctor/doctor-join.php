<?php
session_start();
include("include/config.php");

$swal = ""; // هنخزن هنا كود SweetAlert JS

if(isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $clinic = $_POST['clinic_address'];
    $exp = $_POST['experience_years'];
    // رفع السيرة الذاتية
$cv_file = null;
if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $cv_file = uniqid("cv_").".".$ext;
    if(!is_dir("uploads/cvs")) { mkdir("uploads/cvs", 0777, true); }
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/cvs/".$cv_file);
}


    // رفع صورة الدفع (إجباري)
    $payment_proof = null;
    if(isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == 0){
        $ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
        $payment_proof = uniqid("pay_").".".$ext;
        if(!is_dir("uploads/payments")) { mkdir("uploads/payments", 0777, true); }
        move_uploaded_file($_FILES['payment_proof']['tmp_name'], "uploads/payments/".$payment_proof);
    } else {
        $swal = "Swal.fire({icon: 'error', title: '❌ فشل الإرسال', text: 'لازم ترفع صورة الدفع علشان الطلب يتبعت'});";
    }
if($payment_proof){
    $query = mysqli_query($con, "INSERT INTO doctor_requests(fullname,email,phone,specialization,clinic_address,experience_years,cv_file,payment_proof) 
    VALUES('$fullname','$email','$phone','$specialization','$clinic','$exp','$cv_file','$payment_proof')");

    if($query){
        $swal = "Swal.fire({icon: 'success', title: '✅ تم إرسال الطلب', text: 'سيتم التواصل معك خلال 24 ساعة'});";
    } else {
        $swal = "Swal.fire({icon: 'error', title: '❌ فشل العملية', text: 'حدث خطأ أثناء إرسال الطلب، حاول مرة أخرى'});";
    }
}

}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>طلب الانضمام كطبيب</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<style>
body {font-family: 'Cairo', sans-serif;background: linear-gradient(to right, #36d1dc, #5b86e5);min-height: 100vh;display: flex;justify-content: center;align-items: center;}
.card {border-radius: 15px;padding: 30px;box-shadow: 0 15px 40px rgba(0,0,0,0.25);background-color: #fff;width: 100%;max-width: 600px;}
.card h4 {font-weight: 700;color: #333;text-align: center;margin-bottom: 25px;}
.section-title {font-weight: 600;color: #5b86e5;margin-top: 20px;margin-bottom: 10px;}
.form-control:focus {box-shadow: none;border-color: #5b86e5;}
.btn-primary {background: #5b86e5;border: none;}
.btn-primary:hover {background: #36d1dc;}
.toast-container {position: fixed;top: 20px;right: 20px;z-index: 1060;}
.copy-btn {cursor: pointer;}
</style>
</head>
<body>

<div class="card">
    <h4>طلب الانضمام كطبيب</h4>


  

    <form method="post" enctype="multipart/form-data">
        <!-- بيانات شخصية -->
        <div class="section-title"><i class="fa fa-user"></i> البيانات الشخصية</div>
        <div class="mb-3"><input type="text" name="fullname" class="form-control" placeholder="الاسم بالكامل" required></div>
        <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="البريد الإلكتروني" required></div>
        <div class="mb-3"><input type="text" name="phone" class="form-control" placeholder="رقم الهاتف" required></div>
<div class="mb-3">
  <div class="input-group">
    <span class="input-group-text" style="background-color:#007bff; color:#fff; font-weight:600;">CV</span>
    <input type="file" name="file" class="form-control" required>
  </div>
</div>

        <!-- بيانات مهنية -->
        <div class="section-title"><i class="fa fa-briefcase"></i> البيانات المهنية</div>
        <div class="mb-3"><input type="text" name="specialization" class="form-control" placeholder="التخصص" required></div>
        <div class="mb-3"><input type="text" name="clinic_address" class="form-control" placeholder="عنوان العيادة (اختياري)"></div>
        <div class="mb-3"><input type="number" name="experience_years" class="form-control" placeholder="سنوات الخبرة"></div>
  <!-- خيارات الدفع -->
<div class="card p-3 mb-4 shadow-sm">
    <h5 class="text-center mb-3" style="font-weight:700; color:#d9534f;">
        📌 يوجد رسوم إضافة طلب 150 جنيه فقط
    </h5>

    <!-- الدفع المباشر -->
    <div class="text-center mb-4">
        <p style="font-weight:600; margin-bottom:10px;">الدفع المباشر عبر فودافون كاش</p>
        <a href="tel:*7*9*01044976388*150#">
            <img src="https://media.elamwal.com/img/21/01/28/16118009341498023.png" 
                 alt="Vodafone Cash" 
                 style="height:70px; border-radius:12px; cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
        </a>
    </div>

    <!-- الدفع من محفظة أخرى -->
    <div class="mb-4 text-center">
        <p style="font-weight:600; margin-bottom:10px;">الدفع من محفظة أخرى</p>
        <div class="input-group w-75 mx-auto">
            <input type="text" id="payNumber" class="form-control text-center" value="01044976388" readonly>
            <button class="btn btn-outline-danger" onclick="copyNumber()">نسخ الرقم</button>
        </div>
    </div>

    <!-- إثبات الدفع -->
    <div>
        <label class="fw-bold"><i class="fa fa-receipt"></i> إثبات الدفع</label>
        <input type="file" name="payment_proof" class="form-control mt-2" required>
        <small class="text-muted">قم برفع صورة إيصال الدفع هنا</small>
    </div>
</div>

        <button type="submit" name="submit" class="btn btn-primary w-100">تقديم الطلب</button>
    </form>
</div>

<!-- Toast -->
<div class="toast-container">
    <div class="toast align-items-center text-white bg-<?= $toastType ?> border-0" role="alert" aria-live="assertive" aria-atomic="true" id="joinToast">
        <div class="d-flex">
            <div class="toast-body"><?= $toastMsg ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    <?php if(!empty($toastMsg)): ?>
        var toastEl = new bootstrap.Toast(document.getElementById('joinToast'));
        toastEl.show();
    <?php endif; ?>
});

// نسخ الرقم
function copyNumber() {
    var copyText = document.getElementById("payNumber");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");

    // SweetAlert بديل للـ alert
    Swal.fire({
        icon: 'success',
        title: 'تم النسخ بنجاح',
        text: "الرقم: " + copyText.value,
        showConfirmButton: false,
        timer: 2000
    });
}

</script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if(!empty($swal)) echo $swal; ?>
</script>

</body>
</html>
