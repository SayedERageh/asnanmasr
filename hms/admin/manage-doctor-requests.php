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
		<title>Admin | View Patients</title>
		
	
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
<h1 class="mainTitle">Admin | View Patients</h1>
</div>
<ol class="breadcrumb">
<li>
<span>Admin</span>
</li>
<li class="active">
<span>View Patients</span>
</li>
</ol>
</div>
</section>
<div class="container-fluid container-fullw bg-white">
<div class="row">
<div class="col-md-12">
<h5 class="over-title margin-bottom-15">View <span class="text-bold">Patients</span></h5>
	
<table class="table table-hover table-bordered" id="sample-table-1">
<thead>
<tr>
<th class="center">#</th>
<th class="text-center">الاسم الكامل</th>
<th class="text-center">البريد الإلكتروني</th>
<th class="text-center">رقم الهاتف</th>
<th class="text-center">التخصص</th>
<th class="text-center">الخبرة (سنوات)</th>
<th class="text-center">الحالة</th>
<th class="text-center">الإجراءات</th>
</tr>
</thead>
<tbody>
<?php
$sql=mysqli_query($con,"SELECT * FROM doctor_requests");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>
<tr>
<td class="center"><?php echo $cnt;?>.</td>

<td class="text-center"><?php echo htmlentities($row['fullname']);?></td>
<td class="text-center"><?php echo htmlentities($row['email']);?></td>
<td class="text-center"><?php echo htmlentities($row['phone']);?></td>
<td class="text-center"><?php echo htmlentities($row['specialization']);?></td>
<td class="text-center"><?php echo htmlentities($row['experience_years']);?></td>

<td class="text-center">
    <?php 
      if($row['status']=='قيد المراجعة'){ echo "<span class='label label-warning'>".$row['status']."</span>"; }
      elseif($row['status']=='مقبول'){ echo "<span class='label label-success'>".$row['status']."</span>"; }
      else { echo "<span class='label label-danger'>".$row['status']."</span>"; }
    ?>
</td>

<td class="text-center">
<!-- زر عرض السيرة الذاتية -->
<a href="#" class="btn btn-info btn-xs" data-toggle="modal" data-target="#cvModal<?php echo $row['id']; ?>">
    <i class="fa fa-file-text"></i> السيرة الذاتية
</a>

<!-- المودال -->
<div class="modal fade" id="cvModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="cvLabel">
  <div class="modal-dialog" role="document" style="width: 80%; max-width: 900px;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="cvLabel">السيرة الذاتية</h4>
      </div>
      <div class="modal-body text-center">
    <?php 
      $file = $row['cv_file'];
      if(!empty($file) && file_exists("../doctor/uploads/cvs/".$file)) {
          $ext  = pathinfo($file, PATHINFO_EXTENSION);
          if(in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp'])) { 
    ?>
              <!-- عرض صورة -->
              <img src="../doctor/uploads/cvs/<?php echo $file; ?>" alt="السيرة الذاتية" class="img-responsive center-block" style="max-height:600px;">
    <?php 
          } else { 
    ?>
              <!-- عرض PDF أو ملفات أخرى -->
              <iframe src="../doctor/uploads/cvs/<?php echo $file; ?>" width="100%" height="600px" style="border:none;"></iframe>
    <?php 
          }
      } else {
          echo "<p>لا يوجد</p>";
      }
    ?>
</div>

    </div>
  </div>
</div>

<!-- زر عرض إثبات الدفع -->
<a href="#" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#paymentProofModal<?php echo $row['id']; ?>">
    <i class="fa fa-credit-card"></i> إثبات الدفع
</a>

<!-- المودال -->
<div class="modal fade" id="paymentProofModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document" style="max-width: 600px;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="myModalLabel">إثبات الدفع</h4>
      </div>
      <div class="modal-body text-center">
        <img src="../doctor/uploads/payments/<?php echo $row['payment_proof']; ?>" alt="إثبات الدفع" class="img-responsive center-block" style="max-height:500px;">
      </div>
    </div>
  </div>
</div>


  
</td>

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
	<?php include('links.php')?>
	</body>
</html>
<?php } ?>
