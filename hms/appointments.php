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
  <title>اسنان مصر - الحجوزات</title>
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
      transform: scale(1.03);
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      background: linear-gradient(135deg, #1e3a8a, #0ea5e9);
    }
  </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<!-- 🔹 الهيدر -->

<!-- navbar -->

<?php include('navbar.php')?>



<!-- 📅 الحجوزات -->
<main class="container mx-auto p-6">
  <h2 class="text-3xl font-bold text-gradient mb-6 flex items-center gap-2"><i class="fas fa-calendar-alt"></i> الحجوزات الخاصة بك</h2>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php
      $sql = "SELECT a.id, a.appointmentDate, a.appointmentTime, a.status, d.doctorName, d.specilization
              FROM appointment a
              JOIN doctors d ON a.doctorId = d.id
              WHERE a.userId = '$userId' ORDER BY a.postingDate DESC";
      $result = mysqli_query($con, $sql);

      if($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
          // تحديد لون الحالة
          $statusClass = "bg-yellow-400 text-black";
          $statusText = $row['status'];
          if($row['status'] == 'مؤكد') $statusClass = "bg-green-500 text-white";
          if($row['status'] == 'ملغي') $statusClass = "bg-red-500 text-white";

          echo "<div class='card-modern rounded-2xl p-5 shadow-lg'>
                  <div class='flex justify-between items-center mb-4'>
                    <h3 class='text-xl font-bold'>{$row['doctorName']}</h3>
                    <span class='px-3 py-1 rounded text-sm $statusClass'>{$statusText}</span>
                  </div>
                  <p class='text-gray-200 mb-2'><i class='fas fa-stethoscope text-blue-400'></i> {$row['specilization']}</p>
                  <p class='text-gray-300 mb-1'><i class='far fa-calendar text-green-400'></i> {$row['appointmentDate']}</p>
                  <p class='text-gray-300'><i class='far fa-clock text-yellow-400'></i> {$row['appointmentTime']}</p>
                </div>";
        }
      } else {
        echo "<div class='col-span-full text-center p-10 card-modern rounded-2xl'>
                <i class='fas fa-calendar-times text-5xl text-red-400 mb-4'></i>
                <p class='text-lg'>لا توجد حجوزات حالياً.</p>
              </div>";
      }
    ?>
  </div>
</main>

</body>
</html>