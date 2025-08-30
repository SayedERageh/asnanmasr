<?php error_reporting(0); ?>
<!-- استدعاء خط كايروا -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

<header class="navbar navbar-default navbar-static-top" style="background:#fff; box-shadow:0 3px 10px rgba(0,0,0,0.1); font-family: 'Cairo', sans-serif; direction: rtl;">
    <!-- start: NAVBAR HEADER -->
    <div class="navbar-header">
        <a href="#" class="sidebar-mobile-toggler pull-left hidden-md hidden-lg btn btn-navbar sidebar-toggle" 
           data-toggle-class="app-slide-off" data-toggle-target="#app" data-toggle-click-outside="#sidebar">
            <i class="ti-align-justify" style="color:#007bff;"></i>
        </a>
        <a class="navbar-brand" href="#">
            <h2 style="padding-top:10px; color:#007bff; font-weight:700;">
                أسنان مصر
            </h2>
        </a>
        <a href="#" class="sidebar-toggler pull-right visible-md visible-lg" data-toggle-class="app-sidebar-closed" data-toggle-target="#app">
            <i class="ti-align-justify" style="color:#007bff;"></i>
        </a>
        <a class="pull-right menu-toggler visible-xs-block" id="menu-toggler" data-toggle="collapse" href=".navbar-collapse">
            <span class="sr-only">تبديل القائمة</span>
            <i class="ti-view-grid" style="color:#007bff;"></i>
        </a>
    </div>
    <!-- end: NAVBAR HEADER -->

    <!-- start: NAVBAR COLLAPSE -->
    <div class="navbar-collapse collapse">
        <ul class="nav navbar-right">
            <li style="padding-top:15px; font-weight:600; color:#007bff;">
                النظام الصحي لإدارة العيادات
            </li>

            <li class="dropdown current-user">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#007bff;">
                    <img src="assets/images/images.jpg" alt="صورة المستخدم" style="border-radius:50%; width:35px; height:35px; margin-left:5px;"> 
                    <span class="username">
                        <?php 
                        $query=mysqli_query($con,"select doctorName from doctors where id='".$_SESSION['id']."'");
                        while($row=mysqli_fetch_array($query)){
                            echo $row['doctorName'];
                        }
                        ?>
                        <i class="ti-angle-down"></i>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-dark">
                    <li>
                        <a href="edit-profile.php">ملفي الشخصي</a>
                    </li>
                    <li>
                        <a href="change-password.php">تغيير كلمة المرور</a>
                    </li>
                    <li>
                        <a href="logout.php">تسجيل الخروج</a>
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

<style>
.navbar, .navbar .nav > li > a {
    font-family: 'Cairo', sans-serif;
}
.navbar-brand h2 {
    text-shadow: 0 0 3px rgba(0,123,255,0.3);
}
</style>
