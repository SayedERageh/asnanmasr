<?php
if(isset($_POST['submit'])) {	
    $docspecialization = $_POST['Doctorspecialization'];
    $docname           = $_POST['docname'];
    $docaddress        = $_POST['clinicaddress'];
    $docfees           = $_POST['docfees'];
    $doccontactno      = $_POST['doccontact'];
    $docemail          = $_POST['docemail'];
    $password          = md5($_POST['npass']);

    $sql = mysqli_query($con,"INSERT INTO doctors(
        specilization,doctorName,address,docFees,contactno,docEmail,password
    ) VALUES(
        '$docspecialization','$docname','$docaddress','$docfees','$doccontactno','$docemail','$password'
    )");

    if($sql) {
        echo "<script>alert('تم إضافة بيانات الطبيب بنجاح');</script>";
        echo "<script>window.location.href ='index.php?page=manage-doctors'</script>";
    }
}
?>

<section id="page-title" class="mb-4">
    <div class="row">
        <div class="col-sm-8">
            <h1 class="mainTitle">إضافة طبيب</h1>
        </div>
        <ol class="breadcrumb">
            <li><span>المدير</span></li>
            <li class="active"><span>إضافة طبيب</span></li>
        </ol>
    </div>
</section>

<div class="bg-white p-4 rounded shadow-sm">
    <form role="form" name="adddoc" method="post" onSubmit="return valid();">
        <div class="mb-3">
            <label class="form-label">اختر المحافظة</label>
            <select name="Doctorspecialization" class="form-control" required>
                <option value="">اختر المحافظة</option>
                <?php 
                $ret=mysqli_query($con,"SELECT * FROM doctorspecilization");
                while($row=mysqli_fetch_array($ret)) {
                    echo "<option value='".htmlentities($row['specilization'])."'>".htmlentities($row['specilization'])."</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">اسم الطبيب</label>
            <input type="text" name="docname" class="form-control" placeholder="أدخل اسم الطبيب" required>
        </div>

        <div class="mb-3">
            <label class="form-label">عنوان العيادة</label>
            <textarea name="clinicaddress" class="form-control" placeholder="أدخل عنوان العيادة" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">رسوم الاستشارة</label>
            <input type="text" name="docfees" class="form-control" placeholder="أدخل رسوم الاستشارة" required>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="doccontact" class="form-control" placeholder="أدخل رقم الهاتف" required>
        </div>

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" id="docemail" name="docemail" class="form-control" placeholder="أدخل البريد الإلكتروني" required onBlur="checkemailAvailability()">
            <span id="email-availability-status"></span>
        </div>

        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="npass" class="form-control" placeholder="كلمة المرور" required>
        </div>

        <div class="mb-3">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="cfpass" class="form-control" placeholder="تأكيد كلمة المرور" required>
        </div>

        <button type="submit" name="submit" id="submit" class="btn btn-primary">
            حفظ البيانات
        </button>
    </form>
</div>

<script>
function valid() {
    if(document.adddoc.npass.value != document.adddoc.cfpass.value) {
        alert("كلمة المرور وتأكيد كلمة المرور غير متطابقين!");
        document.adddoc.cfpass.focus();
        return false;
    }
    return true;
}

function checkemailAvailability() {
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "check_availability.php",
        data: 'emailid=' + $("#docemail").val(),
        type: "POST",
        success:function(data){
            $("#email-availability-status").html(data);
            $("#loaderIcon").hide();
        }
    });
}
</script>
