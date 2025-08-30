<?php
include('include/config.php');
session_start();

if(!isset($_SESSION['id'])) {
    header("Location: logout.php"); 
    exit;
}

$userId = $_SESSION['id'];

// التحقق من وجود المستخدم
$checkUser = mysqli_query($con, "SELECT id, fullname FROM users WHERE id='$userId' LIMIT 1");
if(!$checkUser || mysqli_num_rows($checkUser) == 0) {
    header("Location: logout.php");
    exit;
}

$userData = mysqli_fetch_assoc($checkUser);

// إنشاء مجلد للصور لو مش موجود
$uploadDir = "profile_uploads/";
if(!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// رفع الصورة
if(isset($_POST['upload'])) {
    if(isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
        $newName = "user_".$userId.".".$ext;
        $uploadPath = $uploadDir.$newName;

        if(move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadPath)) {
            mysqli_query($con, "UPDATE users SET profile_picture='$newName' WHERE id='$userId'");
            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = "حدث خطأ أثناء رفع الصورة.";
        }
    } else {
        $error = "اختر صورة صالحة للرفع.";
    }
}

$query = mysqli_query($con, "SELECT * FROM users WHERE id='$userId'");
$user = mysqli_fetch_assoc($query);
// تحديد مسار الصورة
$profilePic = !empty($user['profile_picture']) 
    ? $uploadDir . $user['profile_picture'] 
    : 'default.png'; // صورة افتراضية لو مفيش

?>

<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>اسنان مصر - الملف الشخصي</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
    .text-gradient {
      background: linear-gradient(90deg, #06b6d4, #3b82f6, #9333ea);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .card-modern {
      background: linear-gradient(135deg, #0f172a, #1e3a8a);
      color: white;
      transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
      cursor: pointer;
    }
    .card-modern:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 35px rgba(0,0,0,0.4);
      background: linear-gradient(135deg, #1e3a8a, #0ea5e9);
    }
  </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<!-- 🔹 الهيدر -->

<!-- navbar -->

<?php include('navbar.php')?>


<!-- 🔹 الصفحة -->
<main class="container mx-auto p-6">
  <div class="bg-gray-800 rounded-md p-6 space-y-6 text-gray-300 shadow-lg">
    <h2 class="font-bold text-2xl text-white mb-4">الملف الشخصي</h2>

    <!-- الصورة الشخصية -->
    <div class="flex items-center gap-6">
        <div class="relative w-32 h-32 rounded-full border-4 border-gray-700 overflow-hidden shadow-lg">
            <img id="profileImg" src="<?php echo $profilePic; ?>" alt="Profile Picture" class="w-full h-full object-cover">
        </div>
        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-2">
            <input type="file" name="profile_picture" accept="image/*" class="text-sm text-gray-200">
            <button type="submit" name="upload" class="px-4 py-2 bg-blue-600 rounded hover:bg-blue-700 text-white font-medium">
                تحديث الصورة
            </button>
        </form>
    </div>

    <!-- ✅ الحقول القابلة للتعديل -->
    <?php
    function editableField($label, $value, $name) {
        echo '<div class="flex items-center justify-between bg-gray-700 hover:bg-gray-600 p-3 rounded transition">';
        echo "<div class='flex items-center gap-2 font-medium text-gray-200'>$label:</div>";
        echo "<div class='flex items-center gap-2'>
                <span class='field-text' id='text_$name'>$value</span>
                <input type='text' class='field-input hidden px-2 py-1 rounded bg-gray-600 text-white' id='input_$name' value='$value'>
                <button class='edit-btn text-yellow-400 hover:text-yellow-300' data-name='$name'>✏️</button>
                <button class='save-btn hidden text-green-400 hover:text-green-300' data-name='$name'>💾</button>
              </div>";
        echo '</div>';
    }

    editableField("الاسم الكامل", htmlspecialchars($user['fullname'] ?? ''), "fullname");
    editableField("الهاتف", htmlspecialchars($user['phone'] ?? ''), "phone");
    editableField("البريد الإلكتروني", htmlspecialchars($user['email'] ?? ''), "email");
    editableField("العنوان", htmlspecialchars($user['address'] ?? ''), "address");
    editableField("المدينة", htmlspecialchars($user['city'] ?? ''), "city");
    editableField("الجنس", htmlspecialchars($user['gender'] ?? ''), "gender");
    editableField("تاريخ الميلاد", htmlspecialchars($user['date_of_birth'] ?? ''), "date_of_birth");
    editableField("التأمين", htmlspecialchars($user['insurance'] ?? ''), "insurance");
    editableField("اسم التأمين", htmlspecialchars($user['insurance_name'] ?? ''), "insurance_name");
    editableField("الحالة", htmlspecialchars($user['status'] ?? ''), "status");
    ?>

    <!-- رسالة النجاح -->
    <div id="successMsg" class="hidden p-2 bg-green-600 text-white rounded text-center">تم التعديل بنجاح ✅</div>
  </div>
</main>

<script>
// عند الضغط على زر تعديل
const editBtns = document.querySelectorAll('.edit-btn');
const saveBtns = document.querySelectorAll('.save-btn');

editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const name = btn.dataset.name;
        document.getElementById('text_'+name).classList.add('hidden');
        document.getElementById('input_'+name).classList.remove('hidden');
        btn.classList.add('hidden');
        document.querySelector('.save-btn[data-name="'+name+'"]').classList.remove('hidden');
    });
});

saveBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const name = btn.dataset.name;
        const newValue = document.getElementById('input_'+name).value;

        fetch('update_user.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `field=${name}&value=${encodeURIComponent(newValue)}`
        }).then(res => res.text()).then(data => {
            if(data === "success") {
                document.getElementById('text_'+name).textContent = newValue;
                document.getElementById('text_'+name).classList.remove('hidden');
                document.getElementById('input_'+name).classList.add('hidden');
                btn.classList.add('hidden');
                document.querySelector('.edit-btn[data-name="'+name+'"]').classList.remove('hidden');

                const msg = document.getElementById('successMsg');
                msg.classList.remove('hidden');
                setTimeout(() => msg.classList.add('hidden'), 3000);
            } else {
                alert("حدث خطأ أثناء الحفظ");
            }
        });
    });
});
</script>

</body>
</html>
