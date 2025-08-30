<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>سجل الطلبــــــات</title>
		
			<link rel="stylesheet" href="../doctor/assets/css/form.css">

	</head>
	<body>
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
									<h1 class="mainTitle">Patients  | Appointment History</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Patients </span>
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
									<table class="table table-hover table-bordered table-striped" dir="rtl">
    <thead>
        <tr class="info text-center">
            <th class="text-center">#</th>
            <th class="text-center">اسم الدكتور</th>
            <th class="text-center">اسم المريض</th>
            <th class="text-center">المكان</th>
            <th class="text-center">التكلفه بالجنيه</th>
            <th class="text-center">تاريخ الحجز</th>
            <th class="text-center">الحالة الحالية</th>
            <th class="text-center">الإجراءات</th>
        </tr>
    </thead>
    <tbody>
<?php
$sql = mysqli_query($con, "SELECT doctors.doctorName AS docname, users.fullName AS pname, appointment.*  
                           FROM appointment 
                           JOIN doctors ON doctors.id = appointment.doctorId 
                           JOIN users ON users.id = appointment.userId");
$cnt = 1;
while ($row = mysqli_fetch_array($sql)) {
    // تحديد الحالة
    if (($row['userStatus'] == 1) && ($row['doctorStatus'] == 1)) {
        $statusText = "نشط";
        $statusClass = "btn btn-success";
        $statusShadow = "2px 2px 5px #28a745";
    } elseif (($row['userStatus'] == 0) && ($row['doctorStatus'] == 1)) {
        $statusText = "ملغى بواسطة المريض";
        $statusClass = "btn btn-warning";
        $statusShadow = "2px 2px 5px #ffc107";
    } elseif (($row['userStatus'] == 1) && ($row['doctorStatus'] == 0)) {
        $statusText = "ملغى بواسطة الدكتور";
        $statusClass = "btn btn-danger";
        $statusShadow = "2px 2px 5px #dc3545";
    } else {
        $statusText = "غير معروف";
        $statusClass = "btn btn-secondary";
        $statusShadow = "2px 2px 5px #6c757d";
    }
?>
        <tr class="text-center">
            <td class="text-center"><?php echo $cnt; ?>.</td>
            <td class="text-center"><?php echo $row['docname']; ?></td>
            <td class="text-center"><?php echo $row['pname']; ?></td>
            <td class="text-center"><?php echo $row['doctorSpecialization']; ?></td>
            <td class="text-center"><?php echo $row['consultancyFees']; ?> جنيه</td>
            <td class="text-center"><?php echo $row['postingDate']; ?></td>
            <td class="text-center">
                <span class="<?php echo $statusClass; ?>" style="box-shadow: <?php echo $statusShadow; ?>;"><?php echo $statusText; ?></span>
            </td>
            <td>
         <!-- زر فتح المودال -->
<button type="button" class="btn btn-info" style="box-shadow: 2px 2px 5px #17a2b8;"
        data-toggle="modal" data-target="#appointmentModal<?php echo $row['id']; ?>">
    عرض التفاصيل
</button>
<!-- مودال تفاصيل الموعد -->
<div class="modal fade awesome-modal" id="appointmentModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel<?php echo $row['id']; ?>">تفاصيل الموعد</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <!-- بيانات الموعد -->
        <table class="table table-bordered">
          <tr>
            <th>اسم الدكتور</th>
            <td><?php echo $row['docname']; ?></td>
            <th>اسم المريض</th>
            <td><?php echo $row['pname']; ?></td>
          </tr>
          <tr>
            <th>تصنيف المكان</th>
            <td><?php echo $row['doctorSpecialization']; ?></td>
            <th>الرسوم</th>
            <td><?php echo $row['consultancyFees']; ?></td>
          </tr>
          <tr>
            <th>تاريخ الموعد</th>
            <td><?php echo $row['appointmentDate']; ?></td>
            <th>وقت الموعد</th>
            <td><?php echo $row['appointmentTime']; ?></td>
          </tr>
          <tr>
            <th>الحالة الحالية</th>
            <td colspan="3">
              <?php 
              if(($row['userStatus']==1) && ($row['doctorStatus']==1))  
                  echo "<span class='btn btn-success btn-sm'>نشط</span>";
              elseif(($row['userStatus']==0) && ($row['doctorStatus']==1))  
                  echo "<span class='btn btn-danger btn-sm'>تم الإلغاء من المريض</span>";
              elseif(($row['userStatus']==1) && ($row['doctorStatus']==0))  
                  echo "<span class='btn btn-danger btn-sm'>تم الإلغاء من الدكتور</span>";
              ?>
            </td>
          </tr>
        </table>
        
        <!-- رفع الملفات -->
        <h5>رفع الملفات</h5>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">إغلاق</button>
      </div>
      
    </div>
  </div>
</div>

            </td>
        </tr>
<?php 
$cnt++;
} ?>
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
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
	<?php include('include/setting.php');?>
			
			<!-- end: SETTINGS -->
		</div>
		<?php include('links.php')?>
        	<?php include('include/footer.php');?>

	</body>
</html>
<?php } ?>
