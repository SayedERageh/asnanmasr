<?php
session_start();
error_reporting(0);
include('include/config.php');

if(strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
}

$eid = intval($_GET['editid']); // تأكد من الرقم

// جلب بيانات المريض
$ret = mysqli_query($con,"SELECT * FROM tblpatient WHERE ID='$eid'");
$row = mysqli_fetch_array($ret, MYSQLI_ASSOC);

if(isset($_POST['submit'])) {
    $docid = $_SESSION['id'];
    $PatientName = $_POST['PatientName'];
    $PatientContno = $_POST['PatientContno'];
    $PatientEmail = $_POST['PatientEmail']; // عادة لا يتم تغييره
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
    $profile_picture = $row['profile_picture'];
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error']==0){
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $profile_picture = 'uploads/'.time().'_profile.'.$ext;
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture);
    }

    // رفع صور الأشعة
    $XrayImages = json_decode($row['XrayImages'], true) ?? [];
    if(isset($_FILES['XrayImages'])){
        foreach($_FILES['XrayImages']['tmp_name'] as $key=>$tmp_name){
            if($_FILES['XrayImages']['error'][$key]==0){
                $ext = pathinfo($_FILES['XrayImages']['name'][$key], PATHINFO_EXTENSION);
                $file_path = 'uploads/'.time().'_xray_'.$key.'.'.$ext;
                move_uploaded_file($tmp_name, $file_path);
                $XrayImages[] = $file_path;
            }
        }
    }
    $XrayImagesJson = json_encode($XrayImages);

    // تحديث البيانات
    $stmt = $con->prepare("UPDATE tblpatient SET 
        PatientName=?, PatientContno=?, PatientGender=?, PatientAdd=?, PatientAge=?, PatientMedhis=?, 
        Allergies=?, TreatmentPlan=?, LastVisitDate=?, NextAppointment=?, Notes=?, profile_picture=?, XrayImages=?, UpdationDate=CURRENT_TIMESTAMP 
        WHERE ID=?");

    $stmt->bind_param("ssssisssssssi", 
        $PatientName, $PatientContno, $PatientGender, $PatientAdd, $PatientAge, $PatientMedhis,
        $Allergies, $TreatmentPlan, $LastVisitDate, $NextAppointment, $Notes, $profile_picture, $XrayImagesJson, $eid
    );

    if($stmt->execute()){
        echo "<script>alert('تم تحديث بيانات المريض بنجاح');</script>";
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
		<title>Doctor | Edit Patient</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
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


	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
						
<div class="main-content" >
<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
<div class="card">
<h3><i class="fa fa-user"></i> تعديل بيانات المريض</h3>
<form method="post" enctype="multipart/form-data">

<!-- Basic Info -->
<div class="form-group">
<label>اسم المريض</label>
<input type="text" name="PatientName" class="form-control" value="<?php echo $row['PatientName'];?>" required>
</div>

<div class="form-group">
<label>رقم الهاتف</label>
<input type="text" name="PatientContno" class="form-control" value="<?php echo $row['PatientContno'];?>" required maxlength="10" pattern="[0-9]+">
</div>

<div class="form-group">
<label>الجنس</label><br>
<label><input type="radio" name="PatientGender" value="ذكر" <?php if($row['PatientGender']=='ذكر') echo 'checked'; ?>> ذكر</label>
<label style="margin-left:20px;"><input type="radio" name="PatientGender" value="أنثى" <?php if($row['PatientGender']=='أنثى') echo 'checked'; ?>> أنثى</label>
</div>

<div class="form-group">
<label>العنوان</label>
<textarea name="PatientAdd" class="form-control" required><?php echo $row['PatientAdd'];?></textarea>
</div>

<div class="form-group">
<label>العمر</label>
<input type="number" name="PatientAge" class="form-control" value="<?php echo $row['PatientAge'];?>" required>
</div>

<div class="form-group">
<label>الصورة الشخصية</label><br>
<?php if($row['profile_picture']){ ?>
<img src="<?php echo $row['profile_picture'];?>" width="80" height="80"><br>
<?php } ?>
<input type="file" name="profile_picture" class="form-control">
</div>

<!-- Medical Info -->
<div class="form-group">
<label>التاريخ الطبي</label>
<textarea name="PatientMedhis" class="form-control"><?php echo $row['PatientMedhis'];?></textarea>
</div>

<div class="form-group">
<label>الحساسية</label>
<textarea name="Allergies" class="form-control"><?php echo $row['Allergies'];?></textarea>
</div>

<div class="form-group">
<label>خطة العلاج</label>
<textarea name="TreatmentPlan" class="form-control"><?php echo $row['TreatmentPlan'];?></textarea>
</div>

<div class="form-group">
<label>Tooth Chart (JSON)</label>
<textarea name="ToothChart" class="form-control"><?php echo $row['ToothChart'];?></textarea>
</div>

<!-- Appointments -->
<div class="form-group">
<label>تاريخ آخر زيارة</label>
<input type="date" name="LastVisitDate" class="form-control" value="<?php echo $row['LastVisitDate'];?>">
</div>

<div class="form-group">
<label>الموعد القادم</label>
<input type="date" name="NextAppointment" class="form-control" value="<?php echo $row['NextAppointment'];?>">
</div>

<div class="form-group">
<label>صور الأشعة</label><br>
<?php
$XrayImages = json_decode($row['XrayImages'], true);
if($XrayImages){
    foreach($XrayImages as $img){ echo "<img src='$img' width='80' height='80' style='margin-right:5px;'>"; }
}
?>
<input type="file" name="XrayImages[]" class="form-control" multiple>
</div>

<div class="form-group">
<label>ملاحظات</label>
<textarea name="Notes" class="form-control"><?php echo $row['Notes'];?></textarea>
</div>

<button type="submit" name="submit" class="btn btn-primary btn-block"><i class="fa fa-pencil-square-o"></i> تعديل</button>

</form>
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
