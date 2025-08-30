<?php
include('include/config.php');
session_start();

if(!isset($_SESSION['id'])) {
    header("Location: logout.php"); 
    exit;
}

$userId = $_SESSION['id'];
$checkUser = mysqli_query($con, "SELECT id, fullname, profile_picture FROM users WHERE id='$userId' LIMIT 1");
if(!$checkUser || mysqli_num_rows($checkUser) == 0) {
    header("Location: logout.php");
    exit;
}

$userData = mysqli_fetch_assoc($checkUser);
$profilePic = !empty($userData['profile_picture']) ? 'profile_uploads/'.$userData['profile_picture'] : 'assets/images/default-avatar.png';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>اسنان مصر - الرئيسية</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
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
      transform: scale(1.03);
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      background: linear-gradient(135deg, #1e3a8a, #0ea5e9);
    }
  </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">



<!-- navbar -->

<?php include('navbar.php')?>


<!-- 🌟 رسالة ترحيبية -->
<section class="text-center py-16 bg-gradient-to-r from-blue-900 via-indigo-800 to-purple-900 shadow-lg animate__animated animate__fadeInDown">
  <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-gradient">
    مرحباً <?php echo $userData['fullname']; ?> 👋
  </h1>
  <p class="text-lg md:text-xl text-gray-200">احجز حسب الطريقة الأنسب لك بسهولة واحترافية ✨</p>
</section>

<!-- 🏠 صفحة الداشبورد -->
<main class="container mx-auto p-6 animate__animated animate__fadeInUp">
  <h2 class="text-2xl font-bold text-gradient mb-8 flex items-center gap-2 justify-center">
    <i class="fas fa-tachometer-alt"></i> اختر طريقة الحجز
  </h2>

  <!-- المربعات -->
  <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2">
    
    <!-- احجز عن طريق الدكاترة -->
    <a href="doctors.php" class="card-modern rounded-2xl p-8 flex flex-col items-center justify-center text-center animate__animated animate__zoomIn animate__delay-1s">
      <i class="fas fa-user-md text-5xl text-blue-300 mb-4"></i>
      <h3 class="text-2xl font-bold mb-2">احجز عن طريق الدكاترة</h3>
      <p class="text-gray-200">اختار دكتورك المفضل واحجز ميعاد بسهولة.</p>
    </a>

    <!-- احجز عن طريق موقعك -->
    <a href="add.php" class="card-modern rounded-2xl p-8 flex flex-col items-center justify-center text-center animate__animated animate__zoomIn animate__delay-2s">
      <i class="fas fa-map-marker-alt text-5xl text-red-300 mb-4"></i>
      <h3 class="text-2xl font-bold mb-2">احجز عن طريق موقعك</h3>
      <p class="text-gray-200">استخدم موقعك الجغرافي لاختيار أقرب عيادة.</p>
    </a>

  </div>
</main>

</body>
</html>
