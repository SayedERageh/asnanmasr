<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{

if(isset($_GET['cancel']))
		  {
mysqli_query($con,"update appointment set doctorStatus='0' where id ='".$_GET['id']."'");
                  $_SESSION['msg']="Appointment canceled !!";
		  }
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor | Appointment History</title>
		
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
		<link rel="stylesheet" href="assets/css/form.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
		
	</head>
	<body >
		<div id="app">		
<?php include('include/sidebar.php');?>
			<div class="app-content">
				

					<?php include('include/header.php');?>
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Doctor  | Appointment History</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Doctor </span>
									</li>
									<li class="active">
										<span>Appointment History</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
						<div class="container-fluid container-fullw bg-white">
						

									<div class="row">
								<div class="col-md-12">
									
									<p style="color:red;"><?php echo htmlentities($_SESSION['msg']);?>
								<?php echo htmlentities($_SESSION['msg']="");?></p>	
							<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<table class="table table-hover" id="sample-table-1">
    <thead>
       <tr>
    <th class="center">#</th>
    <th>اسم المريض</th>
    <th>حجز المرض يوم</th>
    <th>حجز الساعة</th>
    <th>نوع المرض</th>
    <th>الحالة</th>
    <th>إجراء</th>
    <th>عرض</th>
</tr>
</thead>
<tbody>
    <?php
    $sql = mysqli_query($con,"SELECT users.fullName as fname, appointment.*  
        FROM appointment 
        JOIN users ON users.id=appointment.userId 
        WHERE appointment.doctorId='".$_SESSION['id']."'");

    $cnt = 1;
    while($row = mysqli_fetch_array($sql)) {
    ?>
    <tr>
        <td class="center"><?php echo $cnt;?>.</td>
        <td><?php echo $row['fname'];?></td>
        <td><?php echo $row['appointmentDate'];?></td>
        <td><?php echo $row['appointmentTime'];?></td>
        <td><?php echo $row['Patient-condition'];?></td>
        <td>
                <?php 
                if($row['userStatus']==1 && $row['doctorStatus']==1) echo "<span class='label label-success'>نشط</span>";
                elseif($row['userStatus']==0 && $row['doctorStatus']==1) echo "<span class='label label-warning'>ألغاه المريض</span>";
                elseif($row['userStatus']==1 && $row['doctorStatus']==0) echo "<span class='label label-danger'>ألغيت الموعد</span>";
                ?>
            </td>
            <td>
                <?php if($row['userStatus']==1 && $row['doctorStatus']==1) { ?>
                    <a href="appointment-history.php?id=<?php echo $row['id']?>&cancel=update" 
                       onClick="return confirm('هل أنت متأكد من إلغاء هذا الموعد؟')" 
                       class="btn btn-danger btn-xs">إلغاء</a>
                <?php } else { echo "ملغي"; } ?>
            </td>
            <td>
                 <!-- زر العرض يفتح المودال الجديد -->
    <button class="btn btn-info btn-xs" 
            data-toggle="modal" 
            data-target="#appointmentModal<?php echo $row['id']; ?>">
            عرض
    </button>

            </td>
        </tr>

       <td>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

</style>

<div class="modal fade awesome-modal" id="appointmentModal<?php echo $row['id']; ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa-solid fa-calendar-check"></i> تفاصيل الموعد</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      
      <div class="modal-body text-center">
        
        <div class="booking-details">
          <h4><i class="fa-solid fa-user-md"></i> <?php echo $row['docname']; ?></h4>
          <p><i class="fa-solid fa-user"></i> المريض: <?php echo $row['fname']; ?></p>
          <p><i class="fa-solid fa-stethoscope"></i> مكان العايده: <?php echo $row['doctorSpecialization']; ?></p>
          <p><i class="fa-solid fa-calendar-day"></i> التاريخ: <?php echo $row['appointmentDate']; ?></p>
          <p><i class="fa-solid fa-clock"></i> الوقت: <?php echo $row['appointmentTime']; ?></p>
          <p><i class="fa-solid fa-notes-medical"></i> الحالة: <?php echo $row['Patient-condition']; ?></p>
        </div>

<form action="upload_files.php" method="post" enctype="multipart/form-data" class="upload-form">
    <input type="file" name="files[]" multiple required class="upload-input">
    <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
    <button type="submit" class="upload-btn"><i class="fa-solid fa-cloud-arrow-up"></i> رفع الملفات</button>
</form>
<h5 class="mt-4 upload-title">
    <i class="fa-solid fa-folder-open"></i> الملفات المرفوعة
</h5>
       <?php
$filesQuery = mysqli_query($con, "SELECT * FROM appointment_files WHERE appointmentId=".$row['id']);
if(mysqli_num_rows($filesQuery) > 0){
    echo "<ul class='files-list'>";
    while($file = mysqli_fetch_array($filesQuery)){
        $icon = "fa-file";
        $ext = pathinfo($file['fileName'], PATHINFO_EXTENSION);
        if(in_array(strtolower($ext), ['jpg','png','jpeg','gif'])) $icon = "fa-file-image";
        elseif(in_array(strtolower($ext), ['pdf'])) $icon = "fa-file-pdf";
        elseif(in_array(strtolower($ext), ['doc','docx'])) $icon = "fa-file-word";
        
        echo '<li>
                <i class="fa-solid '.$icon.'"></i>
                <a href="'.$file['filePath'].'" target="_blank">'.$file['fileName'].'</a>
                <a class="download-btn" href="'.$file['filePath'].'" download title="تحميل">
                    <i class="fa-solid fa-download"></i>
                </a>
              </li>';
    }
    echo "</ul>";
} else {
    echo "<p>لا توجد ملفات مرفوعة حتى الآن.</p>";
}
?>

      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa-solid fa-xmark"></i> إغلاق</button>
      </div>

    </div>
  </div>
</div>


        <?php 
        $cnt++;
        } 
        ?>
    </tbody>
</table>

								</div>
							</div>
								</div>
						
						<!-- end: BASIC EXAMPLE -->
						<!-- end: SELECT BOXES -->
						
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
			<?php include('include/links.php');?>

	</body>
</html>
<?php } ?>
