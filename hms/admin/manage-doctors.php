<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{


if(isset($_GET['del']))
		  {
		  	$docid=$_GET['id'];
		          mysqli_query($con,"delete from doctors where id ='$docid'");
                  $_SESSION['msg']="data deleted !!";
		  }
?>
<!DOCTYPE html>
<html lang="en">
	<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | الإدارة</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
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
					
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Admin | Manage Doctors</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Admin</span>
									</li>
									<li class="active">
										<span>Manage Doctors</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
						<div class="container-fluid container-fullw bg-white">
						

									<div class="row">
								<div class="col-md-12">
									<h5 class="over-title margin-bottom-15">Manage <span class="text-bold">Doctors</span></h5>
									<p style="color:red;"><?php echo htmlentities($_SESSION['msg']);?>
								<?php echo htmlentities($_SESSION['msg']="");?></p>	
									<div class="container mt-5">
    <h2 class="text-primary mb-4">إدارة الأطباء</h2>

    <!-- جدول الأطباء -->
    <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered text-center align-middle">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>صورة الطبيب</th>
                    <th>المحافظات</th>
                    <th>الاسم</th>
                    <th>رقم الهاتف</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($con,"SELECT * FROM doctors");
                $cnt = 1;
                while($row = mysqli_fetch_array($sql)) { ?>
                    <tr>
                        <td><?php echo $cnt; ?>.</td>
                        <td>
                            <img src="./appointment_files/<?php echo $row['doctorImage'];?>" 
                                 alt="صورة الطبيب" 
                                 class="rounded-circle" 
                                 style="width:60px; height:60px; object-fit:cover;">
                        </td>
                        <td><?php echo $row['specilization']; ?></td>
                        <td><?php echo $row['doctorName']; ?></td>
                        <td><?php echo $row['contactno']; ?></td>
                        <td>
                            <a href="edit-doctor.php?id=<?php echo $row['id'];?>" 
                               class="btn btn-sm btn-primary mb-1">
                                <i class="fa fa-pencil"></i> تعديل
                            </a>
                           <a href="#doctorModal<?php echo $row['id'];?>" 
   class="btn btn-sm btn-info mb-1" 
   data-toggle="modal">
   <i class="fa fa-eye"></i> عرض
</a>
<div class="modal fade" id="doctorModal<?php echo $row['id'];?>" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#5bc0de; color:white;">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="doctorModalLabel<?php echo $row['id']; ?>">تفاصيل الدكتور <?php echo $row['doctorName']; ?></h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4 text-center">
            <img src="appointment_files/<?php echo $row['doctorImage']; ?>" alt="<?php echo $row['doctorName']; ?>" class="img-responsive img-rounded" style="margin:0 auto; max-height:200px;">
          </div>
          <div class="col-md-8">
            <table class="table table-bordered table-striped">
              <tbody>
                <tr><th>التخصص:</th><td><?php echo $row['specilization']; ?></td></tr>
                <tr><th>الاسم:</th><td><?php echo $row['doctorName']; ?></td></tr>
                <tr><th>العنوان:</th><td><?php echo $row['address']; ?></td></tr>
                <tr><th>الرسوم:</th><td><?php echo $row['docFees']; ?> ج.م</td></tr>
                <tr><th>رقم الهاتف:</th><td><?php echo $row['contactno']; ?></td></tr>
                <tr><th>البريد الإلكتروني:</th><td><?php echo $row['docEmail']; ?></td></tr>
                <tr><th>تاريخ الإضافة:</th><td><?php echo $row['creationDate']; ?></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" onclick="printDoctor(<?php echo $row['id']; ?>)"><i class="fa fa-print"></i> طباعة</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
      </div>
    </div>
  </div>
</div>
<script>
function printDoctor(id){
    var content = document.querySelector('#doctorModal'+id+' .modal-body').innerHTML;
    var w = window.open('', '', 'width=900,height=700');
    w.document.write('<html><head><title>تفاصيل الدكتور</title>');
    w.document.write('<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css" rel="stylesheet">');
    w.document.write('<style>');
    w.document.write('body{font-family:Arial,sans-serif;background:#f4f4f4;padding:20px;}');
    w.document.write('h3{text-align:center;color:#333;margin-bottom:20px;}');
    w.document.write('.doctor-info{background:#fff;padding:20px;border-radius:8px;box-shadow:0 0 15px rgba(0,0,0,0.1);margin-bottom:20px;display:flex;align-items:center;}');
    w.document.write('.doctor-info img{max-width:120px;border-radius:50%;margin-right:20px;}');
    w.document.write('.doctor-info h4{color:#007bff;margin-bottom:8px;}');
    w.document.write('.doctor-info p{color:#555;margin:2px 0;}');
    w.document.write('.doctor-info table{width:100%;margin-top:15px;border-collapse:collapse;}');
    w.document.write('.doctor-info table th,.doctor-info table td{padding:6px;text-align:left;border-bottom:1px solid #ddd;}');
    w.document.write('@media print{.btn{display:none;}}');
    w.document.write('</style></head><body>');
    w.document.write('<h3>تفاصيل الدكتور</h3>');
    w.document.write('<div class="doctor-info">'+content+'</div>');
    w.document.write('</body></html>');
    w.document.close(); w.focus(); w.print();
}
</script>


                            <a href="manage-doctors.php?id=<?php echo $row['id']?>&del=delete" 
                               onclick="return confirm('هل أنت متأكد من الحذف؟')" 
                               class="btn btn-sm btn-danger mb-1">
                                <i class="fa fa-times"></i> حذف
                            </a>
                        </td>
                    </tr>
                <?php $cnt++; } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- CSS إضافي لجعل الجدول جذاب -->
<style>
    .table-hover tbody tr:hover {
        background-color: #f0f8ff;
        transition: 0.3s;
    }
    .btn-sm {
        font-weight: bold;
        transition: transform 0.2s;
    }
    .btn-sm:hover {
        transform: scale(1.1);
    }
    .thead-dark th {
        text-align: center;
    }
</style>

								</div>
							</div>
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
<?php } ?>