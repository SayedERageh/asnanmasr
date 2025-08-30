<?php
include('include/config.php');
session_start();
$userId = $_SESSION['id'];

if(isset($_POST['field'], $_POST['value'])) {
    $field = $_POST['field'];
    $value = $_POST['value'];

    $allowed = ['fullName','phone','email','address','city','gender','date_of_birth','insurance','insurance_name','status'];
    if(in_array($field, $allowed)) {
        $value = mysqli_real_escape_string($con, $value);
        mysqli_query($con, "UPDATE users SET $field='$value' WHERE id='$userId'");
        echo "success";
    } else {
        echo "error";
    }
}
?>
