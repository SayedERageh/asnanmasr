<?php


session_start();
error_reporting(0);
include('include/config.php');

if(strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
}

if(isset($_POST['submit'])) {    
    $docid = $_SESSION['id'];
    $PatientName = $_POST['PatientName'];
    $PatientContno = $_POST['PatientContno'];
    $PatientEmail = $_POST['PatientEmail'];
    $PatientGender = $_POST['PatientGender'];
    $PatientAdd = $_POST['PatientAdd'];
    $PatientAge = $_POST['PatientAge'];
    $PatientMedhis = $_POST['PatientMedhis'];
    $Allergies = $_POST['Allergies'];
    $TreatmentPlan = $_POST['TreatmentPlan'];
    $LastVisitDate = $_POST['LastVisitDate'];
    $NextAppointment = $_POST['NextAppointment'];
    $Notes = $_POST['Notes'];

    // رفع الصورة الشخصية
    $profile_picture = '';
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $profile_picture = 'uploads/'.time().'_profile.'.$ext;
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture);
    }

    // رفع صور الأشعة
    $XrayImages = [];
    if(isset($_FILES['XrayImages'])) {
        foreach($_FILES['XrayImages']['tmp_name'] as $key => $tmp_name) {
            if($_FILES['XrayImages']['error'][$key] == 0) {
                $ext = pathinfo($_FILES['XrayImages']['name'][$key], PATHINFO_EXTENSION);
                $file_path = 'uploads/'.time().'_xray_'.$key.'.'.$ext;
                move_uploaded_file($tmp_name, $file_path);
                $XrayImages[] = $file_path;
            }
        }
    }
    $XrayImagesJson = json_encode($XrayImages);

    // استخدام prepared statement للـ SQL
    $stmt = $con->prepare("INSERT INTO tblpatient 
        (Docid, PatientName, PatientContno, PatientEmail, PatientGender, PatientAdd, PatientAge, PatientMedhis, Allergies, TreatmentPlan, LastVisitDate, NextAppointment, XrayImages, Notes, profile_picture) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("issssssssssssss", 
        $docid, $PatientName, $PatientContno, $PatientEmail, $PatientGender, $PatientAdd, $PatientAge, $PatientMedhis, $Allergies, $TreatmentPlan, $LastVisitDate, $NextAppointment, $XrayImagesJson, $Notes, $profile_picture);

    if($stmt->execute()) {
        echo "<script>alert('تم إضافة بيانات المريض بنجاح');</script>";
        echo "<script>window.location.href ='manage-patient.php'</script>";
    } else {
        echo "<script>alert('حدث خطأ. حاول مرة أخرى');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor | Add Patient</title>
		
      <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

   	<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
<style>
        body ,h2,h1{ font-family: 'Cairo', sans-serif !important; }
        .panel-white { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .StepTitle { font-size: 20px; font-weight: 600; margin: 15px 0; }
        .fa-stack-2x { color: #007bff; }
        .links a { text-decoration: none; color: #555; font-weight: 500; }
        .links a:hover { color: #007bff; }
        .breadcrumb { background: transparent; }
    </style>	
	<script>
function userAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'email='+$("#patemail").val(),
type: "POST",
success:function(data){
$("#user-availability-status1").html(data);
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
						
<div class="main-content" >
<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
<section id="page-title">
<div class="row">
<div class="col-sm-8">
<h1 class="mainTitle">Patient | Add Patient</h1>
</div>
<ol class="breadcrumb">
<li>
<span>Patient</span>
</li>
<li class="active">
<span>Add Patient</span>
</li>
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
<h5 class="panel-title">Add Patient</h5>
</div>
<div class="panel-body">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
body {
  background: #f5f6fa;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  margin-bottom: 30px;
  transition: 0.3s;
  padding: 20px;
}
.card:hover {
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.card h3 {
  border-bottom: 2px solid #337ab7;
  padding-bottom: 10px;
  margin-bottom: 20px;
  color: #337ab7;
}
.input-group-addon {
  background: #337ab7;
  color: #fff;
  border: none;
  width: 45px;
  text-align: center;
}
.form-control:focus {
  border-color: #337ab7;
  box-shadow: 0 0 5px rgba(51,122,183,0.5);
}
.btn-primary {
  background: #337ab7;
  border: none;
  border-radius: 6px;
  transition: 0.3s;
}
.btn-primary:hover {
  background: #286090;
}
</style>

<div class="container" style="margin-top:40px; max-width:900px;">
  <form method="post" enctype="multipart/form-data">

    <!-- Basic Info -->
    <div class="card">
      <h3><i class="fa fa-user"></i> بيانات المريض الأساسية</h3>
      <div class="form-group">
        <label>اسم المريض</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-user"></i></span>
          <input type="text" name="PatientName" class="form-control" placeholder="ادخل اسم المريض" required>
        </div>
      </div>

      <div class="form-group">
        <label>رقم الهاتف</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-phone"></i></span>
          <input type="text" name="PatientContno" class="form-control" placeholder="ادخل رقم الهاتف" required maxlength="10" pattern="[0-9]+">
        </div>
      </div>

      <div class="form-group">
        <label>البريد الإلكتروني</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
          <input type="email" name="PatientEmail" class="form-control" placeholder="ادخل البريد الإلكتروني" required>
        </div>
      </div>

      <div class="form-group">
        <label>الجنس</label>
        <div class="radio">
          <label><input type="radio" name="PatientGender" value="ذكر" required> <i class="fa fa-male"></i> ذكر</label>
          <label style="margin-left:20px;"><input type="radio" name="PatientGender" value="أنثى" required> <i class="fa fa-female"></i> أنثى</label>
        </div>
      </div>

      <div class="form-group">
        <label>العنوان</label>
        <textarea name="PatientAdd" class="form-control" placeholder="ادخل عنوان المريض" required></textarea>
      </div>

      <div class="form-group">
        <label>العمر</label>
        <input type="number" name="PatientAge" class="form-control" placeholder="ادخل عمر المريض" required>
      </div>

      <div class="form-group">
        <label>الصورة الشخصية</label>
        <input type="file" name="profile_picture" class="form-control">
      </div>
    </div>

    <!-- Medical Info -->
    <div class="card">
      <h3><i class="fa fa-stethoscope"></i> التاريخ الطبي والحساسية</h3>
      <div class="form-group">
        <label>التاريخ الطبي</label>
        <textarea name="PatientMedhis" class="form-control" placeholder="ادخل التاريخ الطبي إذا وجد"></textarea>
      </div>
      <div class="form-group">
        <label>الحساسية</label>
        <textarea name="Allergies" class="form-control" placeholder="ادخل أي حساسية"></textarea>
      </div>
      <div class="form-group">
        <label>خطة العلاج</label>
        <textarea name="TreatmentPlan" class="form-control" placeholder="ادخل خطة العلاج"></textarea>
      </div>
    </div>

    <!-- Appointments -->
    <div class="card">
      <h3><i class="fa fa-calendar"></i> المواعيد والزيارات</h3>
      <div class="form-group">
        <label>تاريخ آخر زيارة</label>
        <input type="date" name="LastVisitDate" class="form-control">
      </div>
      <div class="form-group">
        <label>الموعد القادم</label>
        <input type="date" name="NextAppointment" class="form-control">
      </div>
      <div class="form-group">
        <label>صور الأشعة</label>
        <input type="file" name="XrayImages[]" class="form-control" multiple>
      </div>
      <div class="form-group">
        <label>ملاحظات</label>
        <textarea name="Notes" class="form-control" placeholder="ادخل أي ملاحظات"></textarea>
      </div>
    </div>

    <button type="submit" name="submit" class="btn btn-primary btn-block btn-lg"><i class="fa fa-plus-circle"></i> إضافة المريض</button>
  </form>
</div>




</div>
</div>
</div>
</div>
</div>
<div class="col-lg-12 col-md-12">
<div class="panel panel-white">
</div>
</div>
</div>
</div>
</div>
</div>				
</div>
</div>
</div>
			<!-- start: FOOTER -->
<?php include('include/footer.php');?>
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
<?php include('include/setting.php');?>
			
			<!-- end: SETTINGS -->
		</div>
		<!-- start: MAIN JAVASCRIPTS -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>
