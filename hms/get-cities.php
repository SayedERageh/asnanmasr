<?php
include('include/config.php');

// ✅ جلب المدن حسب المحافظة
if(!empty($_POST["governorate_id"])) {
    $govId = intval($_POST['governorate_id']);
    $query = mysqli_query($con,"SELECT id, name FROM cities WHERE governorate_id='$govId' ORDER BY name ASC");

    if(mysqli_num_rows($query) > 0){
        echo '<option value="">اختر المدينة</option>';
        while($row = mysqli_fetch_assoc($query)){
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    } else {
        echo '<option value="">❌ لا توجد مدن لهذه المحافظة</option>';
    }
}

// ✅ جلب الدكاترة حسب المدينة
if(!empty($_POST["city_id"])) {
    $city_id = intval($_POST['city_id']);
    $sql  = mysqli_query($con,"SELECT id, fullname FROM doctors WHERE city_id = '$city_id'");

    if(mysqli_num_rows($sql) > 0){
        echo '<option value="">اختر الدكتور</option>';
        while($row = mysqli_fetch_array($sql)) {
            echo '<option value="'.$row['id'].'">'.$row['fullname'].'</option>';
        }
    } else {
        echo '<option value="">❌ لا يوجد دكاترة حالياً في هذه المدينة</option>';
    }
}

// ✅ جلب عنوان الدكتور
if(!empty($_POST["doctor"])) {
    $docid = intval($_POST["doctor"]);
    $sql   = mysqli_query($con,"SELECT address FROM doctors WHERE id=$docid");

    if(mysqli_num_rows($sql) > 0){
        $row = mysqli_fetch_array($sql);
        echo $row['address'];
    } else {
        echo "❌ لم يتم العثور على عنوان لهذا الدكتور";
    }
}
?>
