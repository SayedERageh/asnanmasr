<?php
include('include/config.php');
session_start();

// لو مفيش id في السيشن
if(!isset($_SESSION['id'])) {
    header("Location: logout.php"); 
    exit;
}

$userId = $_SESSION['id'];

// جلب بيانات المستخدم
$query = mysqli_query($con, "SELECT id, fullname, profile_picture FROM users WHERE id='$userId' LIMIT 1");
$user = mysqli_fetch_assoc($query);

if(!$user){
    header("Location: logout.php");
    exit;
}

$profilePic = !empty($user['profile_picture']) 
  ? 'profile_uploads/'.$user['profile_picture'] 
  : 'assets/images/default-avatar.png';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>اسنان مصر - إضافة حجز</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<!-- ✅ Navbar -->
<?php include('navbar.php')?>


<!-- ✅ فورم الحجز -->
<div class="px-3 py-10 max-w-3xl mx-auto">
  <div class="bg-gradient-to-br from-slate-800 via-slate-900 to-indigo-900 rounded-2xl p-8 shadow-xl">
    
    <!-- العنوان -->
    <h2 class="text-2xl font-bold mb-8 text-gradient flex items-center gap-2">
      <i class="fas fa-calendar-plus"></i> إضافة حجز جديد
    </h2>

    <!-- رسائل التنبيه -->
    <div id="alertBox" class="hidden mb-6 p-3 rounded-md text-white"></div>

    <!-- الفورم -->
    <form id="appointmentForm" class="space-y-5">

      <!-- المنطقة -->
      <div>
        <label class="block text-sm mb-2">المناطق</label>
        <select id="specialization" name="Doctorspecialization" required 
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500">
          <option value="" disabled selected>اختر اقرب منطقة</option>
          <?php 
          $specs=mysqli_query($con,"SELECT * FROM doctorspecilization");
          while($row=mysqli_fetch_array($specs)){ ?>
            <option value="<?php echo $row['specilization'];?>"><?php echo $row['specilization'];?></option>
          <?php } ?>
        </select>
      </div>

      <!-- الدكتور -->
      <div>
        <label class="block text-sm mb-2">الدكتور</label>
        <select id="doctor" name="doctor" required 
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500">
          <option value="">اختر الدكتور</option>
        </select>
      </div>

      <!-- العنوان -->
      <div>
        <label class="block text-sm mb-2">عنوان الدكتور</label>
        <input id="docAddress" name="docAddress" readonly
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 text-gray-400"/>
      </div>

      <!-- التأمين -->
      <div>
        <label class="block text-sm mb-2">هل أنت تابع لشركة تأمين؟</label>
        <select id="hasInsurance" name="hasInsurance" required 
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500">
          <option value="">اختر</option>
          <option value="yes">نعم</option>
          <option value="no">لا</option>
        </select>
      </div>

      <!-- نوع الكشف -->
      <div>
        <label class="block text-sm mb-2">نوع الكشف</label>
        <input type="text" id="patientCondition" name="patient_condition"
          placeholder="مثال: خلع، حشو، كشف عام ..."
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500"/>
      </div>

      <!-- بيانات التأمين -->
      <div id="insuranceFields" class="hidden space-y-4">
        <div>
          <label class="block text-sm mb-2">رقم الموظف</label>
          <input type="text" id="idEmployee" name="id_employee" 
            class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500"/>
        </div>
        <div>
          <label class="block text-sm mb-2">اسم شركة التأمين</label>
          <input type="text" id="companyName" name="company_name" 
            class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500"/>
        </div>
      </div>

      <!-- التاريخ -->
      <div>
        <label class="block text-sm mb-2">تاريخ الحجز</label>
        <input type="date" id="appdate" name="appdate" required
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500"/>
      </div>

      <!-- الوقت -->
      <div>
        <label class="block text-sm mb-2">الوقت</label>
        <input type="time" id="apptime" name="apptime" required
          class="w-full rounded-lg bg-slate-800 border border-slate-600 p-3 focus:ring-2 focus:ring-indigo-500"/>
      </div>

      <!-- زرار الإرسال -->
      <button type="submit"
        class="w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:opacity-90 rounded-lg py-3 font-semibold text-white transition">
        <i class="fas fa-check-circle"></i> حجز الموعد
      </button>
    </form>
  </div>
</div>


<!-- ✅ سكربت -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function(){

  // تغيير المنطقة → عرض الدكاترة
  $('#specialization').on("change", function(){
    let spec = $(this).val();
    if(spec){
      $.post("get_doctor.php",{ specilizationid: spec })
        .done(function(data){
          $('#doctor').html(data);
        })
        .fail(function(){
          showAlert("❌ حصل خطأ في تحميل الدكاترة", "red");
        });
    }
  });

  // تغيير الدكتور → عرض العنوان
  $('#doctor').on("change", function(){
    let doctorId = $(this).val();
    if(doctorId){
      $.post("get_doctor.php",{ doctor: doctorId })
        .done(function(data){
          $('#docAddress').val(data);
        })
        .fail(function(){
          showAlert("❌ حصل خطأ في تحميل العنوان", "red");
        });
    }
  });

  // التأمين
  $('#hasInsurance').on("change", function(){
    if($(this).val() === "yes"){
      $('#insuranceFields').removeClass("hidden"); 
      $('#idEmployee, #companyName').prop("required", true);
    } else {
      $('#insuranceFields').addClass("hidden"); 
      $('#idEmployee, #companyName').prop("required", false).val("");
    }
  });

  // إرسال الفورم
  $('#appointmentForm').on("submit", function(e){
    e.preventDefault();
    $.post("save_appointment.php", $(this).serialize())
      .done(function(res){
        if(res.trim() === "success"){
          showAlert("✅ تم حجز الموعد بنجاح", "green");
          $('#appointmentForm')[0].reset();
          $('#insuranceFields').addClass("hidden");
        } else {
          showAlert("❌ فشل في الحجز", "red");
        }
      })
      .fail(function(){
        showAlert("❌ حصل خطأ غير متوقع", "red");
      });
  });

  // دالة عرض رسائل
  function showAlert(msg, color){
    let colors = {
      green: "bg-green-600",
      red: "bg-red-600",
      yellow: "bg-yellow-500"
    };
    $('#alertBox')
      .removeClass()
      .addClass("mb-4 p-3 rounded-md text-center text-white "+(colors[color]||"bg-gray-600"))
      .text(msg)
      .fadeIn().delay(2500).fadeOut();
  }
});
</script>

</body>
</html>
