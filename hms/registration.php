<?php
include_once('include/config.php'); // الاتصال بقاعدة البيانات

header('Content-Type: text/html; charset=utf-8');

if(isset($_POST['submit'])) {
    $fname       = $_POST['full_name'];
    $address     = $_POST['address'];
    $number_card = $_POST['number_card'] ?? "";
    $gender      = $_POST['gender'];
    $phone       = $_POST['phone'];
    $company_id  = intval($_POST['company_id']);
    $password    = md5($_POST['password']);

    // مكان تخزين الصور
    $uploadDir = "profile_uploads/";
    if(!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // رفع الصورة الشخصية
    $profilePictureName = null;
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $newName = uniqid("profile_").".".$ext;
        $uploadPath = $uploadDir.$newName;

        if(move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
            $profilePictureName = $uploadDir.$newName;
        }
    }

    // رفع صورة الكارنيه
    $cardPictureName = null;
    if(isset($_FILES['card_picture']) && $_FILES['card_picture']['error'] == 0) {
        $ext = pathinfo($_FILES['card_picture']['name'], PATHINFO_EXTENSION);
        $newName = uniqid("card_").".".$ext;
        $uploadPath = $uploadDir.$newName;

        if(move_uploaded_file($_FILES['card_picture']['tmp_name'], $uploadPath)) {
            $cardPictureName = $uploadDir.$newName;
        }
    }

    // إدخال البيانات في قاعدة البيانات
    $query = mysqli_query($con, "
        INSERT INTO users(fullname, address, number_card, gender, phone, company_id, password, profile_picture, card_picture) 
        VALUES('$fname','$address','$number_card','$gender','$phone','$company_id','$password','$profilePictureName','$cardPictureName')
    ");

    if($query){
        $message = "<div class='alert alert-success animate__animated animate__fadeIn'>تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.</div>";
    } else {
        $message = "<div class='alert alert-danger animate__animated animate__fadeIn'>حدث خطأ أثناء التسجيل. حاول مرة أخرى.</div>";
    }
}

// تحقق رقم الهاتف عبر AJAX
if(isset($_POST['check_phone']) && $_POST['check_phone'] == true){
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $query = mysqli_query($con, "SELECT id FROM users WHERE phone='$phone'");
    if(mysqli_num_rows($query) > 0){
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }
    exit; // مهم جدا لإنهاء الاستجابة هنا فقط
}

// جلب كل الشركات
$company_id = mysqli_query($con, "SELECT id, name FROM companies ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تسجيل مستخدم جديد</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<!-- animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<style>
body {
    font-family: 'Cairo', sans-serif;
    background: linear-gradient(to right, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    background-color: #ffffff;
    width: 100%;
    max-width: 500px;
    position: relative;
}

.card h4 {
    font-weight: 700;
    color: #333;
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
}

.form-control:focus {
    box-shadow: none;
    border-color: #764ba2;
}

.btn-primary {
    background: #764ba2;
    border: none;
    font-weight: 600;
}

.btn-primary:hover {
    background: #667eea;
}

.eye-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #764ba2;
}

.gender-icon {
    font-size: 22px;
    margin-right: 8px;
}

#insurance_name_div {
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="card animate__animated animate__fadeInDown">
    <h4>تسجيل مستخدم جديد</h4>

    <?php if(isset($message)) echo $message; ?>

    <form method="post" id="registerForm"   enctype="multipart/form-data">
        <div class="mb-3">
            <input type="text" name="full_name" class="form-control" placeholder="الاسم الكامل" required>
        </div>  
        
        <!-- Profile picture and name section -->

        
    <div class="mb-3">
        <label for="">اضف صورتك الشخصيه</label>
        <input type="file" name="profile_picture" accept="image/*" class="form-control">
    </div>
        
      <!-- Card picture and name section -->

<div class="mb-3">
    <label for="card_picture" class="form-label">صورة الكارنيه</label>
    <input type="file" name="card_picture" id="card_picture" class="form-control" accept="image/*">
</div>
            <!-- اختيار الخدمة -->
            <div class="form-group mb-3">
                <label>شركات التامين</label>
                <select name="company_id" class="form-control" required>
                    <option value="">-- اختر شركتك --</option>
                    <?php while($srv = mysqli_fetch_assoc($company_id)) { ?>
                        <option value="<?= $srv['id'] ?>">
                            <?= htmlspecialchars($srv['name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
            <input type="text" name="number_card" class="form-control" placeholder="أدخل رقم  الايدي الخاص بالشركه " required>
        </div>

        <div class="mb-3">
            <input type="text" name="address" class="form-control" placeholder="ادخل عنوانـــك" required>
        </div>
        
        <div class="mb-3">
            <label>الجنس:</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="male" required>
                <label class="form-check-label"><i class="fas fa-mars gender-icon"></i>ذكر</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="female" required>
                <label class="form-check-label"><i class="fas fa-venus gender-icon"></i>أنثى</label>
            </div>
        </div>
  <div class="mb-3 position-relative">
    <label for="phone" class="form-label">رقم الهاتف</label>
    <input type="text" name="phone" id="phone" class="form-control" 
           placeholder="ابدأ بـ 01 و11 رقم كامل" 
           required maxlength="11" 
           pattern="01\d{9}" 
           title="يجب أن يبدأ الرقم بـ 01 ويكون 11 رقم كامل">
    <div id="phone-error" class="text-danger mt-1" style="display:none;"></div>
</div>

      
        <div class="mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="كلمة المرور" required>
            <i class="far fa-eye eye-icon" id="togglePassword"></i>
        </div>
        <div class="mb-3 position-relative">
            <input type="password" name="password_again" id="password_again" class="form-control" placeholder="تأكيد كلمة المرور" required>
            <i class="far fa-eye eye-icon" id="togglePasswordAgain"></i>
        </div>

        <button type="submit" name="submit" class="btn btn-primary w-100">تسجيل</button>
        <p class="mt-3 text-center">
            لديك حساب؟ <a href="user-login.php">تسجيل دخول</a>
        </p>
    </form>
</div>

<script>
// إظهار / إخفاء كلمة المرور
$("#togglePassword").click(function(){
    var input = $("#password");
    var type = input.attr("type") === "password" ? "text" : "password";
    input.attr("type", type);
    $(this).toggleClass("fa-eye fa-eye-slash");
});

$("#togglePasswordAgain").click(function(){
    var input = $("#password_again");
    var type = input.attr("type") === "password" ? "text" : "password";
    input.attr("type", type);
    $(this).toggleClass("fa-eye fa-eye-slash");
});
$(document).ready(function(){

    // التحقق من الرقم من قاعدة البيانات مباشرة
   $("#phone").on('blur', function(){
    var phone = $(this).val();
    if(phone.length == 11){
        $.ajax({
            url: 'registration.php',
            method: 'POST',
            data: {check_phone: true, phone: phone},
            dataType: 'json',
            success: function(resp){
                $("#phone-error").remove(); // تعديل هنا ليطابق HTML
                if(resp.exists){
                    var msg = $('<div id="phone-error" class="alert alert-danger animate__animated animate__fadeIn mb-3" role="alert">هذا الرقم مسجل بالفعل</div>');
                    $("#phone").after(msg);
                    setTimeout(function(){ msg.addClass('animate__fadeOut'); setTimeout(function(){ msg.remove(); }, 800); }, 4000);
                }
            }
        });
    }
});

    // إظهار حقل اسم الشركة عند اختيار نعم
    $("#insurance").change(function(){
        if($(this).val() === "نعم"){
            $("#insurance_name_div").slideDown();
        } else {
            $("#insurance_name_div").slideUp();
        }
    });

    // التحقق من تطابق كلمة المرور قبل الإرسال
    $("#registerForm").submit(function(e){
        var pw1 = $("#password").val();
        var pw2 = $("#password_again").val();

        $("#password-message").remove();

        if(pw1 !== pw2){
            var msg = $('<div id="password-message" class="alert alert-danger animate__animated animate__fadeIn mb-3" role="alert">كلمة المرور وتأكيدها غير متطابقين</div>');
            $("#registerForm").prepend(msg);
            e.preventDefault();
            setTimeout(function(){ msg.addClass('animate__fadeOut'); setTimeout(function(){ msg.remove(); }, 800); }, 4000);
        }
    });

});


</script>

</body>
</html>
