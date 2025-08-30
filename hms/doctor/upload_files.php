<?php
include('include/config.php');

if(isset($_POST['appointment_id']) && isset($_FILES['files'])){
    $appointmentId = intval($_POST['appointment_id']);
    
    $totalFiles = count($_FILES['files']['name']);
    
    for($i=0; $i<$totalFiles; $i++){
        $fileName = $_FILES['files']['name'][$i];
        $fileTmp  = $_FILES['files']['tmp_name'][$i];
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
        
        $targetDir = "uploads/appointments/";
        if(!is_dir($targetDir)){
            mkdir($targetDir, 0777, true);
        }
        $filePath = $targetDir . time() . '_' . $fileName;
        
        if(move_uploaded_file($fileTmp, $filePath)){
            $insert = mysqli_query($con, "INSERT INTO appointment_files (appointmentId, fileName, filePath, fileType) 
                                          VALUES ('$appointmentId', '$fileName', '$filePath', '$fileType')");
        }
    }
    
    echo "<script>alert('تم رفع الملفات بنجاح'); window.history.back();</script>";
}
?>
