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
<th class="text-center">الصورة</th>
<th class="text-center">اسم المريض</th>
<th class="text-center">التلفون المحمول</th>
<th class="text-center">النوع</th>
<th class="text-center">الإجراءات</th>
</tr>
</thead>
<tbody>
<?php
$sql=mysqli_query($con,"SELECT * FROM tblpatient");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>
<tr>
<td class="center"><?php echo $cnt;?>.</td>

<td class="text-center">
    <?php 
    // لو في صورة في قاعدة البيانات استخدمها، لو لا استخدم الصورة الافتراضية لشخص حقيقي
    $img = !empty($row['profile_picture']) 
           ? $row['profile_picture'] 
           : "https://upload.wikimedia.org/wikipedia/commons/8/89/Portrait_Placeholder.png"; // صورة شخص حقيقي
    ?>
    <img src="<?php echo $img; ?>" alt="صورة المريض" style="width:60px;height:60px;object-fit:cover;border-radius:50%;border:2px solid #ddd;">
</td>


<td class="text-center"><?php echo $row['PatientName'];?></td>
<td class="text-center"><?php echo $row['PatientContno'];?></td>
<td class="text-center"><?php echo $row['PatientGender'];?></td>

<td class="text-center">
    <a href="view-patient.php?viewid=<?php echo $row['ID']; ?>" class="btn btn-info btn-xs">
        <i class="fa fa-eye"></i> عرض
    </a>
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
