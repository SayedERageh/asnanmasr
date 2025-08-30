<!-- 🔹 الهيدر -->
<header class="bg-gradient-to-r from-purple-700 via-indigo-600 to-blue-600 shadow-md sticky top-0 z-50">
  <div class="container mx-auto flex items-center justify-between px-4 py-3">
    <!-- Logo -->
    <a href="dashboard.php" class="text-2xl font-bold text-white flex items-center gap-2">
      <i class="fas fa-tooth text-yellow-300"></i> اسنان مصر
    </a>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex gap-8 text-white font-medium">
      <a href="add.php" class="hover:text-yellow-300 transition">إنشاء حجز</a>
      <a href="appointments.php" class="hover:text-yellow-300 transition">الحجوزات</a>
      <a href="doctors.php" class="hover:text-yellow-300 transition">الدكاترة</a>
      <a href="about.php" class="hover:text-yellow-300 transition">حسابي</a>
    </nav>

    <!-- Profile Dropdown -->
    <div class="relative">
      <button id="profileBtn" class="flex items-center gap-2 focus:outline-none">
        <img src="<?php echo $profilePic; ?>" 
             class="w-11 h-11 rounded-full border-2 border-yellow-400 shadow-lg object-cover cursor-pointer">
      </button>

      <!-- Dropdown -->
      <div id="profileMenu" 
           class="absolute left-0 mt-3 w-56 bg-gray-900 rounded-2xl shadow-2xl hidden z-50 border border-gray-700 overflow-hidden">
        <div class="px-4 py-4 bg-gradient-to-r from-indigo-700 to-purple-700">
          <p class="text-base font-semibold text-white">
            <?php echo $userData['fullname']; ?>
          </p>
        </div>
        <ul class="py-2">
          <li>
            <a href="about.php" 
               class="flex items-center gap-2 px-4 py-3 text-gray-200 hover:bg-gradient-to-r hover:from-purple-600 hover:to-blue-600 hover:text-white transition">
              <i class="fas fa-user text-yellow-300"></i> الملف الشخصي
            </a>
          </li>
          <li>
            <a href="logout.php" 
               class="flex items-center gap-2 px-4 py-3 text-red-400 hover:bg-red-600 hover:text-white transition">
              <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</header>

<!-- 🔹 Bottom Nav (Mobile Only) -->
<div class="fixed bottom-0 left-0 w-full bg-gray-900 shadow-lg md:hidden">
  <div class="flex justify-around items-center py-2 relative">
    <a href="dashboard.php" class="flex flex-col items-center text-gray-300 hover:text-yellow-300 transition">
      <i class="fas fa-home text-xl"></i>
      <span class="text-xs mt-1">الرئيسية</span>
    </a>
    <a href="doctors.php" class="flex flex-col items-center text-gray-300 hover:text-yellow-300 transition">
      <i class="fas fa-user-md text-xl"></i>
      <span class="text-xs mt-1">الدكاترة</span>
    </a>

    <!-- زر + عائم -->
    <a href="add.php" 
       class="absolute -top-6 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-purple-600 to-blue-600 text-white rounded-full p-5 shadow-2xl hover:scale-110 transition">
      <i class="fas fa-plus text-2xl"></i>
    </a>

    <a href="appointments.php" class="flex flex-col items-center text-gray-300 hover:text-yellow-300 transition">
      <i class="fas fa-calendar-check text-xl"></i>
      <span class="text-xs mt-1">الحجوزات</span>
    </a>
    <a href="about.php" class="flex flex-col items-center text-gray-300 hover:text-yellow-300 transition">
      <i class="fas fa-user-circle text-xl"></i>
      <span class="text-xs mt-1">حسابي</span>
    </a>
  </div>
</div>

<!-- JS: Dropdown Toggle -->
<script>
  const profileBtn = document.getElementById("profileBtn");
  const profileMenu = document.getElementById("profileMenu");

  profileBtn.addEventListener("click", () => {
    profileMenu.classList.toggle("hidden");
  });

  window.addEventListener("click", (e) => {
    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
      profileMenu.classList.add("hidden");
    }
  });
</script>
