<?php
session_start();
error_reporting(0);
include('include/config.php');

if(strlen($_SESSION['id']==0)) {
    header('location:logout.php');
} else {

$did=intval($_GET['id']); // get doctor id

if(isset($_POST['submit'])) {
    $docspecialization=$_POST['Doctorspecialization'];
    $docname=$_POST['docname'];
    $docaddress=$_POST['clinicaddress'];
    $docfees=$_POST['docfees'];
    $doccontactno=$_POST['doccontact'];
    $docemail=$_POST['docemail'];

    // معالجة رفع الصورة
    $imgFile = $_FILES['doctorImage']['name'];
    if($imgFile) {
        $targetDir = "appointment_files/";
        $fileExt = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION));
        $validExt = ['jpg','jpeg','png','webp','gif'];

        if(in_array($fileExt, $validExt)) {
            $newImageName = time().'_'.rand(1000,9999).'.'.$fileExt;
            $targetFilePath = $targetDir.$newImageName;

            if(move_uploaded_file($_FILES['doctorImage']['tmp_name'], $targetFilePath)) {
                $imgSql = ", doctorImage='$newImageName'";
            } else {
                $_SESSION['msg']="حدث خطأ أثناء رفع الصورة!";
            }
        } else {
            $_SESSION['msg']="امتداد الصورة غير مدعوم! استخدم jpg, png, webp أو gif.";
        }
    }

    $sql=mysqli_query($con,"UPDATE doctors SET 
        specilization='$docspecialization', 
        doctorName='$docname', 
        address='$docaddress', 
        docFees='$docfees', 
        contactno='$doccontactno', 
        docEmail='$docemail'
        ".($imgSql ?? "")."
        WHERE id='$did'");

    if($sql) {
        $_SESSION['msg']="تم تحديث بيانات الطبيب بنجاح!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات الطبيب | الإدارة</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif !important; }
        .panel-white { background: #fff; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .StepTitle { font-size: 22px; font-weight: 600; margin: 15px 0; color: #007bff; }
        .msg { color: green; font-weight: bold; margin-bottom: 15px; }
        table { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { text-align: center; vertical-align: middle; }
        th { background-color: #007bff; color: #fff; }
        a { text-decoration: none; }
        .btn-sm { margin: 0 2px; }
        .doctor-img { max-width: 120px; border-radius: 8px; margin-bottom: 10px; }
        @media(max-width:768px){ 
            .panel-body form { flex-direction: column; }
            .panel-body form .form-group { margin-bottom: 10px; width: 100%; }
        }
    </style>
</head>
<body>
<div id="app">
    <?php include('include/sidebar.php'); ?>
    <div class="app-content">
        <?php include('include/header.php'); ?>
        <div class="main-content">
            <div class="wrap-content container" id="container">

                <section id="page-title" class="mb-4">
                    <div class="row">
                        <div class="col-sm-8">
                            <h1 class="mainTitle">تعديل بيانات الطبيب</h1>
                        </div>
                        <ol class="breadcrumb">
                            <li><span>الإدارة</span></li>
                            <li class="active"><span>تعديل بيانات الطبيب</span></li>
                        </ol>
                    </div>
                </section>

                <div class="container-fluid container-fullw">
                    <div class="row">
                        <div class="col-lg-8 col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h5 class="panel-title">بيانات الطبيب</h5>
                                </div>
                                <div class="panel-body">
                                    <?php if(isset($_SESSION['msg'])) { ?>
                                        <p class="msg"><?php echo htmlentities($_SESSION['msg']); $_SESSION['msg']=""; ?></p>
                                    <?php } ?>

                                    <?php 
                                    $sql=mysqli_query($con,"SELECT * FROM doctors WHERE id='$did'");
                                    $data=mysqli_fetch_array($sql);
                                    ?>

                                    <h4><?php echo htmlentities($data['doctorName']); ?>'s Profile</h4>
                                    <?php if($data['doctorImage']) { ?>
                                        <img src="appointment_files/<?php echo $data['doctorImage']; ?>" class="doctor-img" alt="صورة الدكتور">
                                    <?php } ?>
                                    <p><b>تاريخ التسجيل: </b><?php echo htmlentities($data['creationDate']); ?></p>
                                    <?php if($data['updationDate']) { ?>
                                        <p><b>آخر تحديث: </b><?php echo htmlentities($data['updationDate']); ?></p>
                                    <?php } ?>
                                    <hr />

                                    <form method="post" enctype="multipart/form-data" class="d-flex flex-column">
                                        <div class="form-group">
                                            <label>تخصص الطبيب</label>
                                            <select name="Doctorspecialization" class="form-control" required>
                                                <option value="<?php echo htmlentities($data['specilization']); ?>">
                                                    <?php echo htmlentities($data['specilization']); ?>
                                                </option>
                                                <?php 
                                                $ret=mysqli_query($con,"SELECT * FROM doctorSpecilization");
                                                while($row=mysqli_fetch_array($ret)) { ?>
                                                    <option value="<?php echo htmlentities($row['specilization']); ?>">
                                                        <?php echo htmlentities($row['specilization']); ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>اسم الطبيب</label>
                                            <input type="text" name="docname" class="form-control" value="<?php echo htmlentities($data['doctorName']); ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>عنوان العيادة</label>
                                            <textarea name="clinicaddress" class="form-control"><?php echo htmlentities($data['address']); ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label> رصيد الدكتور</label>
                                            <input type="text" name="docfees" class="form-control" required value="<?php echo htmlentities($data['docFees']); ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>رقم الهاتف</label>
                                            <input type="text" name="doccontact" class="form-control" required value="<?php echo htmlentities($data['contactno']); ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>البريد الإلكتروني</label>
                                            <input type="email" name="docemail" class="form-control" readonly value="<?php echo htmlentities($data['docEmail']); ?>">
                                        </div>

                                        <div class="form-group">
                                            <label>تحديث صورة الطبيب</label>
                                            <input type="file" name="doctorImage" class="form-control" accept="image/*">
                                        </div>

                                        <button type="submit" name="submit" class="btn btn-primary mt-3">تحديث</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <?php include('include/footer.php'); ?>
        <?php include('include/setting.php'); ?>
    </div>
    <?php include('links.php'); ?>
</div>
</body>
</html>
<?php } ?>
