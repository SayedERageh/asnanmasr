<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{
if(isset($_POST['submit']))
  {
    
    $vid=$_GET['viewid'];
    $bp=$_POST['bp'];
    $bs=$_POST['bs'];
    $weight=$_POST['weight'];
    $temp=$_POST['temp'];
   $pres=$_POST['pres'];
   
 
      $query.=mysqli_query($con, "insert   tblmedicalhistory(PatientID,BloodPressure,BloodSugar,Weight,Temperature,MedicalPres)value('$vid','$bp','$bs','$weight','$temp','$pres')");
    if ($query) {
    echo '<script>alert("Medicle history has been added.")</script>';
    echo "<script>window.location.href ='manage-patient.php'</script>";
  }
  else
    {
      echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }

  
}

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor | Manage Patients</title>
		
	
	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
<div class="main-content" >
<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
<section id="page-title" style="margin-bottom: 30px;">
  <div class="row">
    <div class="col-sm-8">
      <h1 class="mainTitle" style="font-size:28px; font-weight:bold; color:#007bff;">طبيب | إدارة المرضى</h1>
    </div>
    <div class="col-sm-4 text-right">
      <ol class="breadcrumb" style="background:none; margin-bottom:0; padding:0; font-size:14px;">
        <li><a href="dashboard.php" style="color:#555;">الصفحة الرئيسية</a></li>
        <li class="active" style="color:#007bff;">إدارة المرضى</li>
      </ol>
    </div>
  </div>
</section>

<div class="container-fluid container-fullw bg-white">
<div class="row">
<div class="col-md-12">
<h5 class="over-title margin-bottom-15">Manage <span class="text-bold">Patients</span></h5>
<?php
                               $vid=$_GET['viewid'];
                               $ret=mysqli_query($con,"select * from tblpatient where ID='$vid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
                               ?>
<div class="container" dir="rtl" style="font-family:Tahoma, Arial, sans-serif;">

    <!-- الصورة في الأعلى -->
    <div class="row text-center" style="margin-bottom: 30px;">
        <?php if(!empty($row['profile_picture'])) { ?>
            <img src="uploads/<?php echo $row['profile_picture']; ?>" class="img-circle img-thumbnail" style="width:150px;height:150px;">
        <?php } else { ?>
            <img src="uploads/default.png" class="img-circle img-thumbnail" style="width:150px;height:150px;">
        <?php } ?>
    </div>

    <!-- البيانات -->
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <table class="table table-bordered table-striped" style="text-align:right;">
                <thead>
                    <tr class="info text-center">
                        <th colspan="2" style="font-size:22px;">بيانات المريض</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>اسم المريض</th>
                        <td><?php echo $row['PatientName']; ?></td>
                    </tr>
                    <tr>
                        <th>البريد الإلكتروني</th>
                        <td><?php echo $row['PatientEmail']; ?></td>
                    </tr>
                    <tr>
                        <th>رقم الهاتف</th>
                        <td><?php echo $row['PatientContno']; ?></td>
                    </tr>
                    <tr>
                        <th>العنوان</th>
                        <td><?php echo $row['PatientAdd']; ?></td>
                    </tr>
                    <tr>
                        <th>النوع</th>
                        <td><?php echo $row['PatientGender']; ?></td>
                    </tr>
                    <tr>
                        <th>العمر</th>
                        <td><?php echo $row['PatientAge']; ?></td>
                    </tr>
                    <tr>
                        <th>التاريخ المرضي</th>
                        <td><?php echo $row['PatientMedhis']; ?></td>
                    </tr>
                    <tr>
                        <th>الحساسية</th>
                        <td><?php echo $row['Allergies']; ?></td>
                    </tr>
                    <tr>
                        <th>مخطط الأسنان</th>
                        <td><?php echo $row['ToothChart']; ?></td>
                    </tr>
                    <tr>
                        <th>خطة العلاج</th>
                        <td><?php echo $row['TreatmentPlan']; ?></td>
                    </tr>
                    <tr>
                        <th>آخر زيارة</th>
                        <td><?php echo $row['LastVisitDate']; ?></td>
                    </tr>
                    <tr>
                        <th>الموعد القادم</th>
                        <td><?php echo $row['NextAppointment']; ?></td>
                    </tr>
                    <tr>
                        <th>أشعة الأسنان</th>
                        <td><?php echo $row['XrayImages']; ?></td>
                    </tr>
                    <tr>
                        <th>ملاحظات</th>
                        <td><?php echo $row['Notes']; ?></td>
                    </tr>
                    <tr>
                        <th>تاريخ التسجيل</th>
                        <td><?php echo $row['CreationDate']; ?></td>
                    </tr>
                    <tr>
                        <th>تاريخ التحديث</th>
                        <td><?php echo $row['UpdationDate']; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
	<?php }?>

</div>

<?php  

$ret=mysqli_query($con,"select * from tblmedicalhistory  where PatientID='$vid'");



 ?>
<table id="datatable" class="table table-bordered table-striped text-center" style="width:100%;" dir="rtl">
  <thead>
    <tr class="info">
      <th colspan="8" style="font-size:22px; text-align:center;">التاريخ الطبي للأسنان</th>
    </tr>
    <tr>
      <th style="text-align:center;">#</th>
      <th style="text-align:center;">رقم السن</th>
      <th style="text-align:center;">التشخيص</th>
      <th style="text-align:center;">العلاج المنجز</th>
      <th style="text-align:center;">الأدوية</th>
      <th style="text-align:center;">ملاحظات</th>
      <th style="text-align:center;">الموعد القادم</th>
      <th style="text-align:center;">تاريخ الزيارة</th>
    </tr>
  </thead>
  <tbody>
    <?php  
    $cnt = 1;
    while ($row = mysqli_fetch_array($ret)) { 
    ?>
    <tr>
      <td style="text-align:center; vertical-align:middle;"><?php echo $cnt; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['ToothNumber']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['Diagnosis']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['TreatmentDone']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['Medications']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['Notes']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['NextAppointment']; ?></td>
      <td style="text-align:center; vertical-align:middle;"><?php echo $row['CreationDate']; ?></td>
    </tr>
    <?php $cnt++; } ?>
  </tbody>
</table>

                          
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
<?php include('links.php');?>
	
</html>
<?php } ?>
