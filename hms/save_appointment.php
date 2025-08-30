<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $specilization     = $_POST['Doctorspecialization'];
    $doctorid          = $_POST['doctor'];
    $userid            = $_SESSION['id'];
    $fees              = $_POST['fees'] ?? null;
    $appdate           = $_POST['appdate'];
    $time              = $_POST['apptime'];
    $userstatus        = 1;
    $docstatus         = 1;

    // الحقول الجديدة
    $id_employee       = $_POST['id_employee'] ?? null;
    $company_name      = $_POST['company_name'] ?? null;
    $patient_condition = $_POST['patient_condition'] ?? null;

    $query = mysqli_query($con, "INSERT INTO appointment
        (doctorSpecialization, doctorId, userId, consultancyFees, appointmentDate, appointmentTime, userStatus, doctorStatus, id_employee, company_name, patient_condition) 
        VALUES 
        ('$specilization','$doctorid','$userid','$fees','$appdate','$time','$userstatus','$docstatus','$id_employee','$company_name','$patient_condition')");

    if ($query) {
        echo "success";
    } else {
        http_response_code(500);
        echo "error";
    }
}
?>
