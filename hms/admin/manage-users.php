<?php session_start();
error_reporting(0);
include('include/config.php');
if (strlen($_SESSION['id'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_GET['del'])) {
        $uid = $_GET['id'];
        mysqli_query($con, "delete from users where id ='$uid'");
        $_SESSION['msg'] = "data deleted !!";
    } ?>
    <?php
if (isset($_POST['update_user'])) {
    $id = $_POST['edit_id'];
    $fullName = $_POST['fullName'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['date_of_birth'];
    $status = $_POST['status'];

    // لو تم رفع صورة جديدة
    $profile_picture_path = "";
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "uploads/"; // مجلد حفظ الصور
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // ينشئ المجلد إذا مش موجود
        }
        $file_name = time() . "_" . basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture_path = $target_file;
            // تحديث الصورة في قاعدة البيانات
            $update_image_sql = "UPDATE users SET profile_picture='$profile_picture_path' WHERE id='$id'";
            mysqli_query($con, $update_image_sql);
        }
    }

    // تحديث باقي البيانات
    $sql_update = "UPDATE users SET 
        fullName='$fullName',
        address='$address',
        city='$city',
        gender='$gender',
        email='$email',
        phone='$phone',
        date_of_birth='$dob',
        status='$status'
        WHERE id='$id'";

    if (mysqli_query($con, $sql_update)) {
        echo "<script>alert('تم تحديث البيانات بنجاح'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('حدث خطأ أثناء التحديث');</script>";
    }
}
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>الادمن | ادارة المستخدمين</title> <?php include('links.php') ?>

    <body>
        <div id="app"> <?php include('include/sidebar.php'); ?> <div class="app-content"> <?php include('include/header.php'); ?> <!-- end: TOP NAVBAR -->
                <div class="main-content">
                    <div class="wrap-content container" id="container"> <!-- start: PAGE TITLE -->
                     <!-- مودال إضافة مستخدم جديد -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" style="width:650px;">
    <div class="modal-content">
      <div class="modal-header" style="background:#28a745;color:#fff;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">إضافة مستخدم جديد</h4>
      </div>
      <form method="post" enctype="multipart/form-data">
        <div class="modal-body">
            <div class="form-group">
                <label>صورة البروفايل</label>
                <input type="file" name="profile_picture" class="form-control">
            </div>
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="fullName" class="form-control" required>
            </div>
            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="address" class="form-control">
            </div>
            <div class="form-group">
                <label>المدينة</label>
                <input type="text" name="city" class="form-control">
            </div>
            <div class="form-group">
                <label>الجنس</label>
                <select name="gender" class="form-control">
                    <option value="ذكر">ذكر</option>
                    <option value="أنثى">أنثى</option>
                </select>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="form-group">
                <label>تاريخ الميلاد</label>
                <input type="date" name="date_of_birth" class="form-control">
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>الحالة</label>
                <select name="status" class="form-control">
                    <option value="نشط">نشط</option>
                    <option value="غير نشط">غير نشط</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="add_user" class="btn btn-success">
                <i class="fa fa-save"></i> حفظ
            </button>
            <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- end: PAGE TITLE --> <!-- start: BASIC EXAMPLE -->
                        <div class="container-fluid container-fullw bg-white">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="over-title margin-bottom-15">Manage <span class="text-bold">Users</span></h5>
                                    <p style="color:red;"><?php echo htmlentities($_SESSION['msg']); ?> <?php echo htmlentities($_SESSION['msg'] = ""); ?></p>
                                    <table class="table table-hover table-bordered text-center" style="background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 5px 15px rgba(0,0,0,0.05);">
    <thead style="background:#ff6b35;color:#fff;">
        <tr>
            <th>#</th>
            <th>الصـــورة</th>
            <th>المعلومات</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $sql = mysqli_query($con, "SELECT * FROM users");
        $cnt = 1;
        while ($row = mysqli_fetch_array($sql)) { 
        ?>
        <tr style="vertical-align: middle;">
            <td><span class="label" style="background:#ffd166;color:#333;padding:5px 10px;border-radius:8px;"><?php echo $cnt; ?></span></td>
            <td>
                <?php if(!empty($row['profile_picture'])) { ?>
                    <img src="<?php echo $row['profile_picture']; ?>" class="img-circle" width="60" height="60" style="object-fit:cover;border:3px solid #eee;">
                <?php } else { ?>
                    <img src="no-image.png" class="img-circle" width="60" height="60" style="object-fit:cover;border:3px solid #eee;">
                <?php } ?>
            </td>
            <td style="line-height:1.8;">
                <strong style="color:#333;"><?php echo $row['fullName']; ?></strong><br>
                <span style="color:#555;"><?php echo $row['phone']; ?></span><br>
                <span style="color:#777;"><?php echo $row['address']; ?></span>
            </td>
            <td>
                <div class="btn-group btn-group-sm" role="group">
                  <!-- زر عرض -->
<button type="button" 
        class="btn btn-success btn-xs" 
        data-toggle="modal" 
        data-target="#viewUser<?php echo $row['id']; ?>" 
        title="عرض">
    <i class="fa fa-eye"></i> عرض
</button>

<!-- مودال عرض البيانات -->
<div class="modal fade" id="viewUser<?php echo $row['id']; ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" style="width:650px;">
    <div class="modal-content">
      <div class="modal-header" style="background:#0d6efd;color:#fff;">
        <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">بيانات المستخدم</h4>
      </div>
      <div class="modal-body text-center">
        
        <!-- صورة البروفايل -->
        <?php if (!empty($row['profile_picture'])) { ?>
            <img src="<?php echo $row['profile_picture']; ?>" class="img-circle" width="120" height="120" style="object-fit:cover;border:3px solid #ddd;margin-bottom:15px;">
        <?php } else { ?>
            <img src="no-image.png" class="img-circle" width="120" height="120" style="object-fit:cover;border:3px solid #ddd;margin-bottom:15px;">
        <?php } ?>
        
        <!-- جدول البيانات -->
        <table class="table table-striped table-bordered text-center" style="margin-top:10px;">
            <tr><th style="width:40%;">الرقم التعريفي</th><td><?php echo $row['id']; ?></td></tr>
            <tr><th>الاسم الكامل</th><td><?php echo $row['fullName']; ?></td></tr>
            <tr><th>العنوان</th><td><?php echo $row['address']; ?></td></tr>
            <tr><th>المدينة</th><td><?php echo $row['city']; ?></td></tr>
            <tr><th>الجنس</th><td><?php echo $row['gender']; ?></td></tr>
            <tr><th>البريد الإلكتروني</th><td><?php echo $row['email']; ?></td></tr>
            <tr><th>رقم الهاتف</th><td><?php echo $row['phone']; ?></td></tr>
            <tr><th>تاريخ الميلاد</th><td><?php echo $row['date_of_birth']; ?></td></tr>
            <tr><th>الحالة</th><td><?php echo $row['status']; ?></td></tr>
            <tr><th>تاريخ التسجيل</th><td><?php echo $row['regDate']; ?></td></tr>
            <tr><th>آخر تحديث</th><td><?php echo $row['updationDate']; ?></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onclick="printUser<?php echo $row['id']; ?>()">
            <i class="fa fa-print"></i> طباعة / PDF
        </button>
        <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
      </div>
    </div>
  </div>
</div>

<!-- سكريبت الطباعة -->
<script>
function printUser<?php echo $row['id']; ?>(){
    var content = `
        <html>
        <head>
            <title>تقرير بيانات المستخدم</title>
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
            <style>
                body { font-family: Tahoma; direction: rtl; padding: 20px; }
                h2 { text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
                th { background: #f0f0f0; }
                .profile-pic { display:block; margin: 0 auto 20px; border-radius:50%; border:3px solid #ddd; }
            </style>
        </head>
        <body>
            <h2>تقرير بيانات المستخدم</h2>
            <?php if (!empty($row['profile_picture'])) { ?>
                <img src="<?php echo $row['profile_picture']; ?>" width="120" height="120" class="profile-pic">
            <?php } else { ?>
                <img src="no-image.png" width="120" height="120" class="profile-pic">
            <?php } ?>
            <table>
                <tr><th>الرقم التعريفي</th><td><?php echo $row['id']; ?></td></tr>
                <tr><th>الاسم الكامل</th><td><?php echo $row['fullName']; ?></td></tr>
                <tr><th>العنوان</th><td><?php echo $row['address']; ?></td></tr>
                <tr><th>المدينة</th><td><?php echo $row['city']; ?></td></tr>
                <tr><th>الجنس</th><td><?php echo $row['gender']; ?></td></tr>
                <tr><th>البريد الإلكتروني</th><td><?php echo $row['email']; ?></td></tr>
                <tr><th>رقم الهاتف</th><td><?php echo $row['phone']; ?></td></tr>
                <tr><th>تاريخ الميلاد</th><td><?php echo $row['date_of_birth']; ?></td></tr>
                <tr><th>الحالة</th><td><?php echo $row['status']; ?></td></tr>
                <tr><th>تاريخ التسجيل</th><td><?php echo $row['regDate']; ?></td></tr>
                <tr><th>آخر تحديث</th><td><?php echo $row['updationDate']; ?></td></tr>
            </table>
        </body>
        </html>
    `;
    var myWindow = window.open('', '', 'width=800,height=600');
    myWindow.document.write(content);
    myWindow.document.close();
    myWindow.print();
}
</script>

                 <!-- زر تعديل -->
<button type="button" 
        class="btn btn-warning btn-xs" 
        data-toggle="modal" 
        data-target="#editUser<?php echo $row['id']; ?>" 
        title="تعديل">
    <i class="fa fa-pencil"></i> تعديل
</button>

<!-- مودال تعديل البيانات -->
<div class="modal fade" id="editUser<?php echo $row['id']; ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" style="width:650px;">
    <div class="modal-content">
      <div class="modal-header" style="background:#ffd166;color:#333;">
        <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق">
            <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title">تعديل بيانات المستخدم</h4>
      </div>
      <!-- مهم: enctype لرفع الصور -->
      <form method="post" enctype="multipart/form-data">
        <div class="modal-body">

            <!-- صورة البروفايل -->
            <div class="form-group text-center">
                <?php if (!empty($row['profile_picture'])) { ?>
                    <img src="<?php echo $row['profile_picture']; ?>" class="img-circle" width="100" height="100" style="object-fit:cover;border:3px solid #ddd;margin-bottom:10px;">
                <?php } else { ?>
                    <img src="no-image.png" class="img-circle" width="100" height="100" style="object-fit:cover;border:3px solid #ddd;margin-bottom:10px;">
                <?php } ?>
            </div>

            <!-- رفع صورة جديدة -->
            <div class="form-group">
                <label>تغيير صورة البروفايل</label>
                <input type="file" name="profile_picture" class="form-control">
            </div>

            <!-- باقي الحقول -->
            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="fullName" class="form-control" value="<?php echo $row['fullName']; ?>" required>
            </div>
            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="address" class="form-control" value="<?php echo $row['address']; ?>">
            </div>
            <div class="form-group">
                <label>المدينة</label>
                <input type="text" name="city" class="form-control" value="<?php echo $row['city']; ?>">
            </div>
            <div class="form-group">
                <label>الجنس</label>
                <select name="gender" class="form-control">
                    <option value="ذكر" <?php if($row['gender']=="ذكر") echo "selected"; ?>>ذكر</option>
                    <option value="أنثى" <?php if($row['gender']=="أنثى") echo "selected"; ?>>أنثى</option>
                </select>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>">
            </div>
            <div class="form-group">
                <label>تاريخ الميلاد</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?php echo $row['date_of_birth']; ?>">
            </div>
            <div class="form-group">
                <label>الحالة</label>
                <select name="status" class="form-control">
                    <option value="نشط" <?php if($row['status']=="نشط") echo "selected"; ?>>نشط</option>
                    <option value="غير نشط" <?php if($row['status']=="غير نشط") echo "selected"; ?>>غير نشط</option>
                </select>
            </div>

        </div>
        <div class="modal-footer">
            <button type="submit" name="update_user" class="btn btn-success">
                <i class="fa fa-save"></i> حفظ التعديلات
            </button>
            <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
        </div>
      </form>
    </div>
  </div>
</div>


                   <!-- زر حذف -->
<button type="button" 
        class="btn btn-danger btn-xs" 
        data-toggle="modal" 
        data-target="#deleteUser<?php echo $row['id']; ?>" 
        title="مسح">
    <i class="fa fa-times"></i> مسح
</button>

<!-- مودال تأكيد الحذف -->
<div class="modal fade" id="deleteUser<?php echo $row['id']; ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header" style="background:#ef476f;color:#fff;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">تأكيد الحذف</h4>
      </div>
      <div class="modal-body text-center">
        <p>هل أنت متأكد أنك تريد حذف هذا المستخدم؟</p>
      </div>
      <div class="modal-footer">
        <a href="manage-users.php?id=<?php echo $row['id']; ?>&del=delete" 
           class="btn btn-danger">
            <i class="fa fa-trash"></i> نعم، حذف
        </a>
        <button type="button" class="btn btn-default" data-dismiss="modal">إلغاء</button>
      </div>
    </div>
  </div>
</div>

                </div>
            </td>
        </tr>
        <?php 
        $cnt++;
        } 
        ?>
    </tbody>
</table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end: BASIC EXAMPLE --> <!-- end: SELECT BOXES -->
            </div>
        </div>
        </div> <!-- start: FOOTER --> <?php include('include/footer.php'); ?> <!-- end: FOOTER --> <!-- start: SETTINGS --> <?php include('include/setting.php'); ?> <!-- end: SETTINGS --> </div>
    </body>

    </html> <?php } ?>