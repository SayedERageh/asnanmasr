<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
} 

if (isset($_POST['submit'])) {
    $price_list_id = intval($_POST['price_list_id']);
    $service_id    = intval($_POST['service_id']);
    $price         = mysqli_real_escape_string($con, trim($_POST['price']));

    mysqli_query($con, "INSERT INTO price_list_items (price_list_id, service_id, price) 
                        VALUES ('$price_list_id', '$service_id', '$price')");
    header("Location: price_list_items.php");
    exit;
}

if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    mysqli_query($con, "DELETE FROM price_list_items WHERE id=$id");
    header("Location: price_list_items.php");
    exit;
}
// جلب كل القوائم
$lists = mysqli_query($con, "SELECT id, year FROM price_lists ORDER BY year DESC");

// جلب كل الخدمات
$services = mysqli_query($con, "SELECT id, name FROM services ORDER BY name ASC");

$result = mysqli_query($con, "
    SELECT i.id, i.price, 
           l.year AS list_year, 
           s.name AS service_name
    FROM price_list_items i
    JOIN price_lists l ON i.price_list_id = l.id
    JOIN services s ON i.service_id = s.id
    ORDER BY l.year DESC, s.name ASC
");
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
    <h2 class="text-center">إدارة عناصر الأسعار</h2>

   <div class="panel panel-default">
    <div class="panel-heading">إضافة عنصر جديد</div>
    <div class="panel-body">
        <form method="post">
            
            <!-- اختيار قائمة الأسعار -->
            <div class="form-group">
                <label>قائمة الأسعار</label>
                <select name="price_list_id" class="form-control" required>
                    <option value="">-- اختر القائمة --</option>
                    <?php while($list = mysqli_fetch_assoc($lists)) { ?>
                        <option value="<?= $list['id'] ?>">
                            <?= htmlspecialchars($list['year']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- اختيار الخدمة -->
            <div class="form-group">
                <label>الخدمة</label>
                <select name="service_id" class="form-control" required>
                    <option value="">-- اختر الخدمة --</option>
                    <?php while($srv = mysqli_fetch_assoc($services)) { ?>
                        <option value="<?= $srv['id'] ?>">
                            <?= htmlspecialchars($srv['name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- إدخال السعر -->
            <div class="form-group">
                <label>السعر</label>
                <input type="text" name="price" class="form-control" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">إضافة</button>
        </form>
    </div>
</div>
<div class="panel panel-white">
    <div class="panel-heading">قائمة الأسعار</div>
    <div class="panel-body">
        <?php 
        $currentYear = null;
        while ($row = mysqli_fetch_assoc($result)) {
            // لو السنة اتغيرت نعرض عنوان جديد
            if ($currentYear != $row['list_year']) {
                if ($currentYear !== null) {
                    echo "</tbody></table>"; // نقفل الجدول بتاع السنة اللي قبلها
                }

                // عنوان السنة
                echo "<h3 class='mt-4'>" . htmlspecialchars($row['list_year']) . "</h3>";
                echo "<table class='table table-bordered'>";
                echo "<thead>
                        <tr>
                            <th>#</th>
                            <th>الخدمة</th>
                            <th>السعر</th>
                            <th>إجراءات</th>
                        </tr>
                      </thead>
                      <tbody>";
                $currentYear = $row['list_year'];
            }
        ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['service_name']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?> جنيه</td>
                <td>
                    <a href="?del=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('هل أنت متأكد من الحذف؟')">
                        <i class="fa fa-trash"></i> حذف
                    </a>
                </td>
            </tr>
        <?php 
        } 
        if ($currentYear !== null) {
            echo "</tbody></table>"; // نقفل آخر جدول
        }
        ?>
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
?>
