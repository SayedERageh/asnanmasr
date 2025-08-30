<?php error_reporting(0); ?>
<header class="navbar navbar-default navbar-static-top" style="background:#007bff; box-shadow:0 3px 10px rgba(0,0,0,0.1); font-family: 'Cairo', sans-serif;">
    <!-- start: NAVBAR HEADER -->
    <div class="navbar-header">
        <a href="#" class="sidebar-mobile-toggler pull-left hidden-md hidden-lg btn btn-navbar sidebar-toggle" 
           data-toggle-class="app-slide-off" data-toggle-target="#app" data-toggle-click-outside="#sidebar">
            <i class="ti-align-justify" style="color:#fff;"></i>
        </a>
        <a class="navbar-brand" href="#">
            <h2 style="padding-top:10px; color:#fff; font-weight:700; text-shadow: 0 0 10px #fff, 0 0 20px #fff;">
                أسنان مصر
            </h2>
        </a>
        <a href="#" class="sidebar-toggler pull-right visible-md visible-lg" data-toggle-class="app-sidebar-closed" data-toggle-target="#app">
            <i class="ti-align-justify" style="color:#fff;"></i>
        </a>
        <a class="pull-right menu-toggler visible-xs-block" id="menu-toggler" data-toggle="collapse" href=".navbar-collapse">
            <span class="sr-only">تبديل القائمة</span>
            <i class="ti-view-grid" style="color:#fff;"></i>
        </a>
    </div>
    <!-- end: NAVBAR HEADER -->

    <!-- start: NAVBAR COLLAPSE -->
    <div class="navbar-collapse collapse">
        <ul class="nav navbar-right">
            <li style="padding-top:15px; font-weight:600; color:#fff;">
                النظام الصحي لإدارة العيادات
            </li>

            <li class="dropdown current-user">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff;">
                    <img src="assets/images/images.jpg" alt="صورة المستخدم" style="border-radius:50%; width:35px; height:35px; margin-left:5px;"> 
                    <span class="username">
                        المدير
                        <i class="ti-angle-down"></i>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-dark">
                    <li>
                        <a href="change-password.php">
                            تغيير كلمة المرور
                        </a>
                    </li>
                    <li>
                        <a href="logout.php">
                            تسجيل الخروج
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <!-- start: MENU TOGGLER FOR MOBILE DEVICES -->
        <div class="close-handle visible-xs-block menu-toggler" data-toggle="collapse" href=".navbar-collapse">
            <div class="arrow-left"></div>
            <div class="arrow-right"></div>
        </div>
        <!-- end: MENU TOGGLER FOR MOBILE DEVICES -->
    </div>
    <!-- end: NAVBAR COLLAPSE -->
</header>

<!-- إضافة CSS لتأثير الإضاءة على العنوان -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
<style>
@keyframes neon {
    0%, 100% { text-shadow: 0 0 5px #00c8ffff, 0 0 10px #00d0ffff, 0 0 20px #0084ffff; }
    50% { text-shadow: 0 0 15px #00f, 0 0 25px #00f, 0 0 35px #00f; }
}
.navbar-brand h2 {
    animation: neon 1.5s infinite alternate;
    font-family: 'Cairo', sans-serif;
}
.navbar, .navbar .nav > li > a {
    font-family: 'Cairo', sans-serif;
}
</style>
