<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
} else {

    // إضافة خدمة
    if (isset($_POST['submit'])) {
        $name = mysqli_real_escape_string($con, trim($_POST['name']));
$description = mysqli_real_escape_string($con, trim($_POST['description']));

     

        mysqli_query($con, "INSERT INTO services (name, description) VALUES ('$name', '$description')");
        header("Location: services.php");
        exit;
    }

    // حذف خدمة
  if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    mysqli_query($con, "DELETE FROM services WHERE id=$id");
    header("Location: services.php");
    exit;
}


    // جلب الخدمات
    $result = mysqli_query($con, "SELECT * FROM services ORDER BY id DESC");
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>لوحة التحكم | الخدمات</title>
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
        <style>
            body, h2, h1 { font-family: 'Cairo', sans-serif !important; }
            .panel-white { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
            .StepTitle { font-size: 20px; font-weight: 600; margin: 15px 0; }
            .service-icon { width: 60px; height: 60px; object-fit: contain; }
        </style>
    </head>
    <body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>

            <div class="container">
                <h2 class="text-center">إدارة الخدمات</h2>

                <div class="panel panel-default">
                    <div class="panel-heading">إضافة خدمة جديدة</div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>اسم الخدمة</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="">وصف الخدمه</label>
                                <input type="text" name="description" class="form-control">
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary">إضافة</button>
                        </form>
                    </div>
                </div>

                <div class="panel panel-white">
                    <div class="panel-heading">قائمة الخدمات</div>
                    <div class="panel-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الوصف</th>
                                    <th>اسم الخدمة</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                                                       <td><?= htmlspecialchars($row['description']) ?></td>

                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td>
                                   
                                        <a href="?del=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                            <i class="fa fa-trash"></i> حذف
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php include('include/footer.php'); ?>
            <?php include('include/setting.php'); ?>
            <?php include('links.php'); ?>
        </div>
    </div>
    </body>
    </html>
<?php
} // نهاية الـ else للشيفرة في الأعلى
?>
