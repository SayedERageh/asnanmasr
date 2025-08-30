<?php
session_start();
include("include/config.php");

$result = mysqli_query($con, "SELECT * FROM doctor_requests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة طلبات الأطباء</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {font-family: 'Cairo', sans-serif;background: #f8f9fa;}
.table thead {background:#5b86e5; color:#fff;}
.table tbody tr:hover {background:#f1f1f1;}
.badge {font-size: 14px; padding: 6px 10px;}
</style>
</head>
<body class="p-4">

<div class="container">
    <h3 class="mb-4 text-center">📋 إدارة طلبات انضمام الأطباء</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>الاسم</th>
                    <th>الإيميل</th>
                    <th>الهاتف</th>
                    <th>التخصص</th>
                    <th>عنوان العيادة</th>
                    <th>سنوات الخبرة</th>
                    <th>إثبات الدفع</th>
                    <th>الحالة</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['specialization']) ?></td>
                            <td><?= htmlspecialchars($row['clinic_address']) ?></td>
                            <td><?= htmlspecialchars($row['experience_years']) ?></td>
                            <td class="text-center">
                                <?php if($row['payment_proof']){ ?>
                                    <a href="../doctor/uploads/payments/<?= $row['payment_proof'] ?>" target="_blank" class="btn btn-sm btn-primary">عرض</a>
                                <?php } else { echo "—"; } ?>
                            </td>
                            <td class="text-center">
                                <?php if($row['status']=="مقبول"){ ?>
                                    <span class="badge bg-success">مقبول</span>
                                <?php } elseif($row['status']=="مرفوض"){ ?>
                                    <span class="badge bg-danger">مرفوض</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <a href="update-doctor-status.php?id=<?= $row['id'] ?>&status=مقبول" class="btn btn-success btn-sm">قبول</a>
                                <a href="update-doctor-status.php?id=<?= $row['id'] ?>&status=مرفوض" class="btn btn-danger btn-sm">رفض</a>
                            </td>
                        </tr>
                <?php } } else { ?>
                    <tr><td colspan="10" class="text-center">لا توجد طلبات حالياً</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
