<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } 
if (isset($_POST['submit'])) {
    $year  = mysqli_real_escape_string($con, trim($_POST['year']));

    mysqli_query($con, "INSERT INTO price_lists (year) VALUES ('$year')");
    header("Location: price_lists.php");
    exit;
}

if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    mysqli_query($con, "DELETE FROM price_lists WHERE id=$id");
    header("Location: price_lists.php");
    exit;
}

$result = mysqli_query($con, "SELECT * FROM price_lists ORDER BY id DESC");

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
    <div class="panel-heading">إضافة سنة جديدة</div>
    <div class="panel-body">
        <form method="post">
            <div class="form-group">
                <label>السنة</label>
                <input type="text" name="year" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">إضافة</button>
        </form>
    </div>
</div>

<div class="panel panel-white">
    <div class="panel-heading">قائمة السنوات</div>
    <div class="panel-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>السنة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['year']) ?></td>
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


            <?php include('include/footer.php'); ?>
            <?php include('include/setting.php'); ?>
            <?php include('links.php'); ?>
        </div>
    </div>
    </body>
    </html>
<?php
?>
