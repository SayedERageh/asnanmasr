<?php
include_once('include/config.php');
header('Content-Type: application/json');

if(isset($_POST['full_name'], $_POST['address'], $_POST['city'], $_POST['gender'], $_POST['phone'], $_POST['insurance'], $_POST['password'])){
    $fname = $_POST['full_name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $insurance = $_POST['insurance'];
    $password = md5($_POST['password']);

    $query = mysqli_query($con, "INSERT INTO users(fullName,address,city,gender,phone,insurance,password) VALUES('$fname','$address','$city','$gender','$phone','$insurance','$password')");

    if($query){
        echo json_encode(['status'=>'success','message'=>'تم تسجيل البيانات']);
    } else {
        echo json_encode(['status'=>'error','message'=>'حدث خطأ أثناء التسجيل']);
    }
} else {
    echo json_encode(['status'=>'error','message'=>'جميع الحقول مطلوبة']);
}
