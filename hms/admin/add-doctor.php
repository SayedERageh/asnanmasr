<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
    header('location:logout.php');
} else {

if(isset($_POST['submit'])) {	
    $docspecialization = $_POST['Doctorspecialization'];
    $docname = $_POST['docname'];
    $docaddress = $_POST['clinicaddress'];
    $docfees = $_POST['docfees'];
    $doccontactno = $_POST['doccontact'];
    $docemail = $_POST['docemail'];
    $password = md5($_POST['npass']);

// معالجة رفع الصورة
if(isset($_FILES['doctorimage']) && $_FILES['doctorimage']['error'] == 0) {
    $imageName = time().'_'.$_FILES['doctorimage']['name'];
    $target = "appointment_files/".$imageName; // حفظ الصورة في المجلد الجديد
    move_uploaded_file($_FILES['doctorimage']['tmp_name'], $target);
} else {
    $imageName = ""; // إذا لم يتم رفع صورة
}


    $sql = mysqli_query($con,"INSERT INTO doctors(specilization, doctorName, address, docFees, contactno, docEmail, password, doctorImage) 
        VALUES('$docspecialization','$docname','$docaddress','$docfees','$doccontactno','$docemail','$password','$imageName')");

    if($sql) {
        echo "<script>alert('تم إضافة بيانات الطبيب بنجاح');</script>";
        echo "<script>window.location.href ='manage-doctors.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | إضافة طبيب</title>


    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body ,h2,h1{ font-family: 'Cairo', sans-serif !important; }
        .panel-white { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .StepTitle { font-size: 20px; font-weight: 600; margin: 15px 0; }
        .fa-stack-2x { color: #007bff; }
        .links a { text-decoration: none; color: #555; font-weight: 500; }
        .links a:hover { color: #007bff; }
        .breadcrumb { background: transparent; }
    </style>

    <script type="text/javascript">
    function valid() {
        if(document.adddoc.npass.value != document.adddoc.cfpass.value) {
            alert("كلمة المرور وتأكيد كلمة المرور غير متطابقين!");
            document.adddoc.cfpass.focus();
            return false;
        }
        return true;
    }
    </script>

    <script>
    function checkemailAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data:'emailid='+$("#docemail").val(),
            type: "POST",
            success:function(data){
                $("#email-availability-status").html(data);
                $("#loaderIcon").hide();
            },
            error:function (){}
        });
    }
    </script>
</head>
<body>
<div id="app">		
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
<div class="main-content">
<div class="wrap-content container" id="container">
<section id="page-title">
<div class="row">
<div class="col-sm-8">
<h1 class="mainTitle">إضافة طبيب</h1>
</div>
<ol class="breadcrumb">
<li><span>المدير</span></li>
<li class="active"><span>إضافة طبيب</span></li>
</ol>
</div>
</section>

<div class="container-fluid container-fullw bg-white">
<div class="row">
<div class="col-md-12">
<div class="row margin-top-30">
<div class="col-lg-8 col-md-12">
<div class="panel panel-white">
<div class="panel-heading">
<h5 class="panel-title">بيانات الطبيب</h5>
</div>
<div class="panel-body">
<form role="form" name="adddoc" method="post" enctype="multipart/form-data" onSubmit="return valid();">

<div class="form-group">
<label>اختر المحافظة</label>
<select name="Doctorspecialization" class="form-control" required>
<option value="">اختر المحافظة</option>
<?php 
$ret=mysqli_query($con,"SELECT * FROM doctorspecilization");
while($row=mysqli_fetch_array($ret)) {
?>
<option value="<?php echo htmlentities($row['specilization']);?>">
<?php echo htmlentities($row['specilization']);?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>اسم الطبيب</label>
<input type="text" name="docname" class="form-control" placeholder="أدخل اسم الطبيب" required>
</div>

<div class="form-group">
<label>عنوان العيادة</label>
<textarea name="clinicaddress" class="form-control" placeholder="أدخل عنوان العيادة" required></textarea>
</div>

<div class="form-group">
<label> رصيد الدكتور</label>
<input type="text" name="docfees" class="form-control" placeholder="أدخل رصيد الدكتور" required>
</div>

<div class="form-group">
<label>رقم الهاتف</label>
<input type="text" name="doccontact" class="form-control" placeholder="أدخل رقم الهاتف" required>
</div>

<div class="form-group">
<label>البريد الإلكتروني</label>
<input type="email" id="docemail" name="docemail" class="form-control" placeholder="أدخل البريد الإلكتروني" required onBlur="checkemailAvailability()">
<span id="email-availability-status"></span>
</div>


<div class="form-group" style="position:relative;">
    <label>كلمة المرور</label>
    <input type="password" id="npass" class="form-control" placeholder="كلمة المرور">
    <span id="toggleNpass" style="position:absolute; right:10px; top:35px; cursor:pointer;">👁️</span>

    <div id="strength-bar" style="height:8px; background:#ddd; margin-top:5px; border-radius:4px;">
        <div id="strength-fill" style="height:100%; width:0%; background:red; border-radius:4px;"></div>
    </div>
    <small id="strength-text" style="font-weight:bold;"></small>
</div>

<div class="form-group" style="position:relative;">
    <label>تأكيد كلمة المرور</label>
    <input type="password" id="cfpass" class="form-control" placeholder="تأكيد كلمة المرور">
    <span id="toggleCfpass" style="position:absolute; right:10px; top:35px; cursor:pointer;">👁️</span>
    <span id="match-message" style="display:block; font-weight:bold; margin-top:5px;"></span>
</div>



<div class="form-group">
<label>صورة الطبيب</label>
<input type="file" name="doctorimage" class="form-control" accept="image/*" required>
</div>

<button type="submit" name="submit" id="submit" class="btn btn-primary">
حفظ البيانات
</button>

</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<?php include('include/footer.php');?>
<?php include('include/setting.php');?>

</div>
<?php include('links.php'); ?>
<script>
const npass = document.getElementById('npass');
const cfpass = document.getElementById('cfpass');
const strengthFill = document.getElementById('strength-fill');
const strengthText = document.getElementById('strength-text');
const matchMessage = document.getElementById('match-message');
const toggleNpass = document.getElementById('toggleNpass');
const toggleCfpass = document.getElementById('toggleCfpass');

// وظيفة إظهار/إخفاء كلمة المرور
toggleNpass.addEventListener('click', () => {
    npass.type = npass.type === 'password' ? 'text' : 'password';
});
toggleCfpass.addEventListener('click', () => {
    cfpass.type = cfpass.type === 'password' ? 'text' : 'password';
});

// تحقق قوة كلمة المرور
npass.addEventListener('input', function() {
    const result = zxcvbn(npass.value);
    const score = result.score;
    const colors = ['red','orange','yellow','lightgreen','green'];
    const texts = ['ضعيفة','متوسطة','جيدة','قوية','قوية جداً'];

    strengthFill.style.width = (score+1)*20 + '%';
    strengthFill.style.backgroundColor = colors[score];
    strengthText.textContent = "القوة: " + texts[score];

    checkMatch();
});

// تحقق التطابق مع التأكيد
cfpass.addEventListener('input', checkMatch);
npass.addEventListener('input', checkMatch);

function checkMatch() {
    if(cfpass.value === "") {
        matchMessage.textContent = "";
        return;
    }

    if(npass.value === cfpass.value) {
        matchMessage.textContent = "✅ كلمة المرور متطابقة";
        matchMessage.style.color = "green";
    } else {
        matchMessage.textContent = "❌ كلمة المرور غير متطابقة";
        matchMessage.style.color = "red";
    }
}
</script>


<!-- تحميل مكتبة zxcvbn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/4.4.2/zxcvbn.js"></script>

</body>
</html>
<?php } ?>
