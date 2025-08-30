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
if(empty($userData['fullname'])) {
    header("Location: logout.php");
    exit;
}

$profilePic = !empty($userData['profile_picture']) ? 'profile_uploads/'.$userData['profile_picture'] : 'assets/images/default-avatar.png';
?>

<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>اسنان مصر - الدكاترة</title>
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
    .card-modern .icon-box {
      color: #0ea5e9;
    }
  </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<?php include('navbar.php')?>

<main class="container mx-auto p-6">
  <section id="doctors" class="mb-10">
    <h2 class="text-xl font-bold mb-6">👨‍⚕️ ابحث عن دكتور</h2>

    <!-- ✅ اختيار المحافظة -->
    <div class="mb-6">
      <label class="block mb-2">المحافظة:</label>
      <select id="governorateSelect" class="bg-gray-800 text-white px-4 py-2 rounded-md w-full">
        <option value="">اختر المحافظة</option>
        <?php
        $govs = mysqli_query($con,"SELECT * FROM governorates ORDER BY name ASC");
        while($row = mysqli_fetch_assoc($govs)){
          echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
        ?>
      </select>
    </div>

    <!-- ✅ اختيار المدينة -->
    <div class="mb-6">
      <label class="block mb-2">المدينة:</label>
      <select id="citySelect" class="bg-gray-800 text-white px-4 py-2 rounded-md w-full" disabled>
        <option value="">اختر المدينة</option>
      </select>
    </div>

    <!-- ✅ عرض الدكاترة -->
    <div id="doctorsContainer" class="flex flex-wrap justify-center gap-6 p-4 min-h-[300px] card-modern rounded-2xl">
      <div class="text-center w-full">
        <i class="fas fa-user-md text-5xl mb-3 animate-bounce"></i>
        <p>اختر محافظة ومدينة لعرض الدكاترة</p>
      </div>
    </div>
  </section>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function(){

  // ✅ تحميل المدن عند اختيار المحافظة
  $('#governorateSelect').on('change', function(){
    let govId = $(this).val();
    $('#citySelect').prop('disabled', true).html('<option value="">جارٍ التحميل...</option>');
    $('#doctorsContainer').html('');

    if(govId){
      $.post('get-cities.php', { governorate_id: govId }, function(data){
        $('#citySelect').html(data).prop('disabled', false);
      });
    } else {
      $('#citySelect').html('<option value="">اختر المدينة</option>').prop('disabled', true);
    }
  });

  // ✅ تحميل الدكاترة عند اختيار المدينة
  $('#citySelect').on('change', function(){
    let cityId = $(this).val();
    if(cityId){
      $('#doctorsContainer').html('<div class="text-center w-full"> \
        <i class="fas fa-spinner fa-spin text-4xl mb-4"></i> \
        <p>جارٍ التحميل...</p></div>');

      $.post('get-doctors.php', { city_id: cityId }, function(data){
        $('#doctorsContainer').html(data);
      }).fail(function(){
        $('#doctorsContainer').html('<p class="text-red-500 w-full text-center">❌ حدث خطأ في تحميل الدكاترة</p>');
      });
    }
  });

});
</script>

</body>
</html>
