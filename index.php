
<?php
include('hms/include/config.php');
if(isset($_POST['submit']))
{
$name=$_POST['fullname'];
$email=$_POST['emailid'];
$mobileno=$_POST['mobileno'];
$dscrption=$_POST['description'];
$query=mysqli_query($con,"insert into tblcontactus(fullname,email,contactno,message) value('$name','$email','$mobileno','$dscrption')");
echo "<script>alert('Your information succesfully submitted');</script>";
echo "<script>window.location.href ='index.php'</script>";

} ?>
<!doctype html>
<html lang="ar" dir="rtl">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- العنوان -->
<title>تأمين أسنان مصر</title>

<!-- Favicon لجميع المقاسات -->
<link rel="icon" type="image/png"  href="assets/images/favicon.ico">
<link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="96x96" href="assets/images/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="192x192" href="assets/images/web-app-manifest-192x192.png">
<link rel="icon" type="image/png" sizes="512x512" href="assets/images/web-app-manifest-512x512.png">
<link rel="manifest" href="assets/images/site.webmanifest">
<link rel="mask-icon" href="assets/images/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#da532c">
<meta name="theme-color" content="#ffffff">

<!-- ميتا SEO -->
<meta name="description" content="تأمين أسنان مصر - نوفر خدمات طب الأسنان المتكاملة لعملاء التأمين الصحي: حجز مواعيد، تجميل الأسنان، زراعة الأسنان، تقويم الأسنان، وتبييض الأسنان بأحدث التقنيات.">
<meta name="keywords" content="تأمين أسنان مصر, حجز تأمين أسنان, عيادة أسنان بالتأمين, زراعة الأسنان بالتأمين, تقويم الأسنان بالتأمين, تبييض الأسنان بالتأمين, طبيب أسنان تأمين صحي">
<meta name="author" content="تأمين أسنان مصر">
<!-- صفحة فيسبوك تأمين أسنان مصر -->

<meta property="fb:page_id" content="AsnanmisrClinicas">
<link rel="publisher" href="https://www.facebook.com/AsnanmisrClinicas/">
<link rel="stylesheet" href="assets/css/index.css">
  <!-- خط كايرو -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 RTL CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

  <!-- Font Awesome آخر إصدار -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- ملف التنسيقات الأساسي -->
  <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



  
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<header>
    
  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <!-- اللوجو / الاسم -->
      <a class="navbar-brand fw-bold fs-3 d-flex align-items-center" href="#">
        <span class="text-gradient">🦷 اسنان مصر</span>
      </a>

      <!-- زر الموبايل -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="قائمة التنقل">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- اللينكات -->
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-3 gap-2">
          <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">الخدمات</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">عن التامين</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact_us">تواصل معنا</a></li>
        </ul>
        <!-- زر الحجز -->
        <div class="d-flex">
          <a class="btn btn-gradient me-2" href="hms/user-login.php">احجز موعد</a>
        </div>
      </div>
    </div>
  </nav>
</header>
<!-- ==================== Hero Section ==================== -->
<section id="hero" class="hero-section d-flex align-items-center" style="min-height:100vh;">
  <div class="container text-center">
    <h1 class="fw-bold display-4 text-gradient mb-3">ابتسامتك تبدأ هنا</h1>
    <p class="lead mb-4 text-light">أفضل رعاية متكاملة لصحة فمك وأسنانك مع <strong>تأمين أسنان مصر</strong></p>
    
    <div class="mb-4">
      <a  href="hms/user-login.php"  class="btn btn-gradient me-2">احجز موعدك الآن</a>
      <a  href="hms/user-login.php"  class="btn btn-outline-light">سجل دخولك</a>
    </div>

    <!-- Features -->
    <div class="d-flex justify-content-center gap-4 mt-4 flex-wrap">
      <div class="feature-item text-center">
        <div class="fs-2">👨‍⚕️</div>
        <p class="mb-0 text-light">أطباء مؤهلين</p>
      </div>
      <div class="feature-item text-center">
        <div class="fs-2">⏱️</div>
        <p class="mb-0 text-light">حجز سريع</p>
      </div>
      <div class="feature-item text-center">
        <div class="fs-2">💳</div>
        <p class="mb-0 text-light">تغطية تأمين كاملة</p>
      </div>
    </div>
  </div>
</section>

<!-- ==================== CSS ==================== -->
<style>
.hero-section {
  background: linear-gradient(135deg, #0f172a, #1e3a8a, #0ea5e9);
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 100px 20px;
}

.text-gradient {
  background: linear-gradient(90deg, #06b6d4, #3b82f6, #9333ea);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.btn-gradient {
  background: linear-gradient(135deg, #06b6d4, #3b82f6);
  color: white;
  border: none;
  padding: 12px 30px;
  font-weight: bold;
  border-radius: 8px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.btn-gradient:hover {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

.btn-outline-light {
  border: 2px solid white;
  color: white;
  padding: 12px 30px;
  border-radius: 8px;
  font-weight: bold;
  transition: transform 0.3s, background 0.3s;
}

.btn-outline-light:hover {
  background: rgba(255,255,255,0.1);
  transform: scale(1.05);
}

.feature-item p {
  font-weight: bold;
}
</style>

 


<!-- How It Works Section -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<section class="how-it-works py-5">
  <div class="container text-center">
    <h2 class="text-gradient fw-bold mb-5">
      حجز موعدك أصبح أسهل من أي وقت
    </h2>

    <div class="row g-4">

    <div class="col-md-4" data-aos="fade-up">
  <div class="card card-modern p-4 shadow-sm rounded">
    <div class="icon mb-3 fs-1"><i class="bi bi-person-fill"></i></div>
    <h5 class="fw-bold mb-2">سجل دخولك</h5>
    <p>أنشئ حساب جديد أو سجل دخولك بسرعة وسهولة.</p>
  </div>
</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
  <div class="card card-modern p-4 shadow-sm rounded">
    <div class="icon mb-3 fs-1"><i class="bi bi-house-fill"></i></div>
    <h5 class="fw-bold mb-2">تصفح الأطباء</h5>
    <p>اعرف الأطباء المتاحين واختر الطبيب المناسب لك.</p>
  </div>
</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
  <div class="card card-modern p-4 shadow-sm rounded">
    <div class="icon mb-3 fs-1"><i class="bi bi-activity"></i></div>
    <h5 class="fw-bold mb-2">احجز موعدك</h5>
    <p>احجز موعدك بسهولة حسب مواعيد الطبيب وشركة التأمين.</p>
  </div>
</div>


    </div>

  </div>
        <div class="mt-5"></div>

</section>


<!-- ==================== Logins ==================== -->
<section class="logins-section py-5">
  <div class="container text-center">

    <h2 class="text-gradient fw-bold mb-5">سجل دخولك الآن</h2>

    <div class="row justify-content-center g-4">

      <div class="col-md-3" data-aos="fade-up">
        <a href="hms/user-login.php" class="card-login card-modern p-4 shadow-sm rounded d-block">
          <div class="icon mb-3 fs-1"><i class="bi bi-person-check-fill"></i></div>
          <h5>دخول المريض</h5>
        </a>
      </div>

      <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
        <a href="hms/doctor" class="card-login card-modern p-4 shadow-sm rounded d-block">
          <div class="icon mb-3 fs-1"><i class="bi bi-person-badge-fill"></i></div>
          <h5>دخول الطبيب</h5>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ==================== CSS ==================== -->
<style>
/* نص متدرج */
.text-gradient {
  background: linear-gradient(90deg, #06b6d4, #3b82f6, #9333ea);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* الكارد الحديث */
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

/* أيقونات الكارد */
.card-modern .icon {
  color: #0ea5e9;
}

/* كروت تسجيل الدخول */
.card-login {
  background: linear-gradient(135deg, #1e3a8a, #0ea5e9);
  color: white;
  text-decoration: none;
  transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}

.card-login:hover {
  transform: scale(1.05);
  box-shadow: 0 15px 35px rgba(0,0,0,0.4);
  background: linear-gradient(135deg, #06b6d4, #3b82f6);
}

.card-login .icon {
  color: #fff;
}

/* Responsive */
@media (max-width: 767px) {
  .card-login, .card-modern {
    margin: 0 auto;
  }
}
</style>

<!-- Animate on Scroll Script -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>




<!-- ==================== Services Section ==================== -->
<section id="services" class="py-5" style="background: linear-gradient(135deg, #0f172a, #1e3a8a); color:white;">
  <div class="container">
    
    <!-- Section Title -->
    <div class="text-center mb-5">
      <h2 class="fw-bold display-5 text-gradient">خدماتنا في تأمين أسنان مصر</h2>
      <p>نوفر لك أفضل رعاية متكاملة لصحة فمك وأسنانك من خلال التأمين الصحي</p>
    </div>

    <!-- Services Grid -->
    <div class="row g-4">
      
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">🦷</div>
          <h5 class="fw-bold mb-2">علاج الأسنان العام</h5>
          <p>فحوصات دورية وعلاجات أساسية للحفاظ على صحة الفم والأسنان لعملاء <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">😁</div>
          <h5 class="fw-bold mb-2">تقويم الأسنان</h5>
          <p>ابتسامة مثالية مع حلول حديثة لتقويم الأسنان الثابت والمتحرك من خبراء <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">🪥</div>
          <h5 class="fw-bold mb-2">تنظيف الأسنان</h5>
          <p>إزالة الجير والتصبغات للحصول على ابتسامة أكثر إشراقًا وصحة مع عيادات <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">🔬</div>
          <h5 class="fw-bold mb-2">أشعة وتشخيص</h5>
          <p>تقنيات تصوير متطورة للتشخيص الدقيق ووضع خطط علاج فعالة في مراكز <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">💉</div>
          <h5 class="fw-bold mb-2">جراحة الفم</h5>
          <p>عمليات خلع وزراعة الأسنان باستخدام أحدث الأجهزة الطبية مع جراحي <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="service-card card-modern text-center p-4 shadow-sm rounded">
          <div class="icon-box mx-auto mb-3 fs-1">✨</div>
          <h5 class="fw-bold mb-2">تجميل الأسنان</h5>
          <p>ابتسامة هوليوود، عدسات الأسنان وتبييض احترافي لابتسامة مثالية مع عيادات <strong>تأمين أسنان مصر</strong>.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ==================== CSS for Service Cards ==================== -->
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

@media (max-width: 767px) {
  .card-modern {
    margin: 0 auto;
  }
}
</style>



<!-- GSAP Animations -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    gsap.from(".text-center h2", {
      y: -50, opacity: 0, duration: 1, ease: "power3.out"
    });
    gsap.from(".text-center p", {
      y: -20, opacity: 0, duration: 1, delay: 0.3, ease: "power2.out"
    });
    gsap.from(".service-card", {
      opacity: 0, y: 50, duration: 0.8, stagger: 0.2, ease: "power3.out"
    });
    gsap.from(".icon-box", {
      scale: 0, rotate: 180, duration: 0.8, stagger: 0.2, ease: "back.out(1.7)"
    });
  });
</script>

    
  
    
   
<section class="insurance-section py-5">

  
  <div class="container mt-36">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-gradient display-5">شركات التأمين المتعاقدة معنا</h2>
      <p class="text-light fs-5">نتعاون مع أقوى شركات التأمين الصحي لتوفير أفضل خدمات الأسنان لعملائنا</p>
    </div>

    <!-- شريط اللوجوهات -->
    <div class="logos-marquee">
      <div class="logos-track">
        <div class="logo-card"><img src="./assets/images/companies/axa-health-1.svg" alt="AXA"></div>
        <div class="logo-card"><img src="./assets/images/companies/allianz.jpg" alt="Allianz"></div>
        <div class="logo-card"><img src="./assets/images/companies/MetLife.png" alt="MetLife"></div>
        <div class="logo-card"><img src="./assets/images/companies/medright.png" alt="medright"></div>
        <div class="logo-card"><img src="./assets/images/companies/mednet.webp" alt="MedNet"></div>
        <div class="logo-card"><img src="./assets/images/companies/care_plus.jpeg" alt="Car plus"></div>
        <div class="logo-card"><img src="./assets/images/companies/care-egypt-AR-02-1200x581.png" alt="Care Egypt"></div>
        <div class="logo-card"><img src="./assets/images/companies/dooctorum.jpeg" alt="doctorum"></div>
        <div class="logo-card"><img src="./assets/images/companies/elhilla.png" alt="elhilaa"></div>
        <div class="logo-card"><img src="./assets/images/companies/mdesure.jpeg" alt="medsure"></div>
        <div class="logo-card"><img src="./assets/images/companies/nextcare.png" alt=""></div>
        <div class="logo-card"><img src="./assets/images/companies/Physio.jpg" alt=""></div>
        <div class="logo-card"><img src="./assets/images/companies/smartcare.webp" alt=""></div>
        <div class="logo-card"><img src="./assets/images/companies/wadi-el-neel-logo.png" alt=""></div>
        <div class="logo-card"><img src="./assets/images/companies/watania-final-id-09-scaled.webp" alt=""></div>
        
        
        
        
        <div class="logo-card"><img src="https:/" alt="NextCare"></div>
  
  </div>
</section>

<style>
.insurance-section {
  background: linear-gradient(135deg, #0f172a, #1e3a8a, #0ea5e9);
  color: white;
  border-radius: 30px;
  box-shadow: 0 20px 50px rgba(0,0,0,0.3);
  margin: 120px  0;
}

.text-gradient {
  background: linear-gradient(90deg, #06b6d4, #3b82f6, #9333ea);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.logos-marquee {
  overflow-x: auto; /* يسمح بالسحب أفقياً */
  overflow-y: hidden; /* يمنع السحب عمودياً */
  cursor: grab; /* شكل اليد عند السحب */
  
}
/* للشريط الأفقي في المتصفح */
.logos-marquee::-webkit-scrollbar {
  height: 6px; /* تصغير ارتفاع الشريط */
}

.logos-marquee::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1); /* خلفية خفيفة */
  border-radius: 10px;
}

.logos-marquee::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3); /* الشريط نفسه شفاف */
  border-radius: 10px;
}

/* للحفاظ على السحب سلس */
.logos-marquee {
  scrollbar-width: thin; /* للمتصفحات الأخرى مثل Firefox */
  scrollbar-color: rgba(255,255,255,0.3) rgba(255,255,255,0.1);
}


.logos-marquee:active {
  cursor: grabbing; /* شكل اليد أثناء السحب */
}

.logos-track {
  display: flex;
  gap: 50px;
  width: max-content;
  /* شيلنا أي حركة تلقائية */
}

.logo-card {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 20px 30px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.logo-card:hover {
  transform: scale(1.1) rotate(-2deg);
  box-shadow: 0 15px 35px rgba(0,0,0,0.4);
}

.logo-card img {
  height: 60px;
  object-fit: contain;
  filter: grayscale(70%) brightness(0.9);
  transition: filter 0.3s ease;
}

.logo-card:hover img {
  filter: grayscale(0%) brightness(1.1);
}

@keyframes scroll {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}
/* الكروت الحديثة */
.card-modern {
  background: linear-gradient(135deg, #0f172a, #1e3a8a);
  color: white;
  transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
  cursor: pointer;
  padding-bottom: 40px;
}

/* تأثير hover للكروت */
.card-modern:hover {
  transform: scale(1.02);
  box-shadow: 0 15px 35px rgba(0,0,0,0.4);
  background: linear-gradient(135deg, #1e3a8a, #0ea5e9);
}

/* النص المتدرج */
.text-gradient {
  background: linear-gradient(90deg, #06b6d4, #3b82f6, #9333ea);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* أزرار متدرجة */
.btn-gradient {
  background: linear-gradient(135deg, #06b6d4, #3b82f6);
  color: white;
  border: none;
  transition: transform 0.3s, box-shadow 0.3s;
}

.btn-gradient:hover {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}


</style>

        
    
    
     <!--  ************************* Contact Us Starts Here ************************** -->
    
 <section id="contact_us" class="contact-us-single py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <form method="post" class="card-modern p-4 shadow-sm rounded">
          <h2 class="mb-4 text-center text-gradient">نموذج التواصل</h2>

          <div class="mb-3 row align-items-center">
            <label class="col-sm-3 col-form-label">الاسم الكامل:</label>
            <div class="col-sm-9">
              <input type="text" name="fullname" class="form-control" placeholder="أدخل اسمك الكامل" required>
            </div>
          </div>

          <div class="mb-3 row align-items-center">
            <label class="col-sm-3 col-form-label">البريد الإلكتروني:</label>
            <div class="col-sm-9">
              <input type="email" name="emailid" class="form-control" placeholder="أدخل بريدك الإلكتروني" required>
            </div>
          </div>

          <div class="mb-3 row align-items-center">
            <label class="col-sm-3 col-form-label">رقم الهاتف:</label>
            <div class="col-sm-9">
              <input type="text" name="mobileno" class="form-control" placeholder="أدخل رقم هاتفك" required>
            </div>
          </div>

          <div class="mb-3 row align-items-start">
            <label class="col-sm-3 col-form-label">رسالتك:</label>
            <div class="col-sm-9">
              <textarea name="description" rows="5" class="form-control" placeholder="أدخل رسالتك" required></textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-9 offset-sm-3">
              <button type="submit" name="submit" class="btn btn-gradient w-100">إرسال الرسالة</button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</section>

    <a href="tel:+201022558536" class="call-now d-flex align-items-center justify-content-center">
    <i class="bi bi-telephone-fill"></i>
</a>
    
 <!-- Footer -->
<!-- Footer -->
<footer class="insurance-section pt-5 pb-5" id="footer">
  <div class="container">

    <!-- عنوان الفوتر -->
    <div class="text-center mb-5">
      <h2 class="text-gradient fw-bold">تأمين أسنان مصر</h2>
      <p>أفضل خدمات التأمين الصحي للأسنان بالتعاون مع أكبر شركات التأمين في مصر</p>
    </div>

 

    <!-- التواصل -->
    <div class="text-center mb-3">
      <h5 class="fw-bold">📞 للتواصل أو الاستفسار</h5>
      <p>📱 فون أو واتساب: <a href="tel:+201000664895" class="text-white">+20 100 066 4895</a></p>
      <p>نحن دائمًا هنا للإجابة على استفساراتكم وحجز مواعيدكم في أفضل عيادات التأمين الصحي للأسنان.</p>
    </div>

    <hr style="border-color: rgba(255,255,255,0.3);">

    <div class="text-center">
      <p class="mb-0">&copy; 2025 تأمين أسنان مصر - جميع الحقوق محفوظة</p>
    </div>

  </div>
</footer>

<!-- WhatsApp Fixed Button -->
<a href="https://api.whatsapp.com/send?phone=201000664895&text=%D9%85%D8%B1%D8%AD%D8%A8%D8%A7%2C%20%D9%87%D9%84%20%D9%8A%D9%85%D9%83%D9%86%D9%86%D9%8A%20%D9%85%D8%B9%D8%B1%D9%81%D8%A9%20%D8%A7%D9%84%D9%85%D8%B2%D9%8A%D8%AF%20%D8%B9%D9%86%20%D8%A7%D9%84%D8%AA%D8%A3%D9%85%D9%8A%D9%86%20%D9%85%D9%86%20%D9%85%D9%88%D9%82%D8%B9%20%D8%AA%D8%A3%D9%85%D9%8A%D9%86%20%D8%A3%D8%B3%D9%86%D8%A7%D9%86%20%D9%85%D8%B5%D8%B1%3F" 
   target="_blank" class="whatsapp-float">
    <i class="bi bi-whatsapp"></i>
</a>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  var swiper = new Swiper(".mySwiper", {
    effect: "coverflow",
    grabCursor: true,
    centeredSlides: true,
    slidesPerView: "auto", // هيظبط حجم السلايد تلقائي
    loop: false, // لغينا التكرار
    coverflowEffect: {
      rotate: 30,
      stretch: 0,
      depth: 150,
      modifier: 1.2,
      slideShadows: true,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
</script>




<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/plugins/scroll-nav/js/jquery.easing.min.js"></script>
<script src="assets/plugins/scroll-nav/js/scrolling-nav.js"></script>
<script src="assets/plugins/scroll-fixed/jquery-scrolltofixed-min.js"></script>

<script src="assets/js/script.js"></script>

    </body>


</html>