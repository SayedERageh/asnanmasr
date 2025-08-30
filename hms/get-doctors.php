<?php
include('include/config.php');

if(!empty($_POST["city_id"])) {
    $city_id = intval($_POST['city_id']);
    $sql  = mysqli_query($con,"SELECT * FROM doctors WHERE city_id='$city_id'");

    if(mysqli_num_rows($sql) > 0){
        // بداية الـ grid container
        echo '<style>
    .doctors-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        padding: 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .doctor-card {
        background: rgba(31, 41, 55, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.1);
        text-align: right;
    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.3);
        background: rgba(31, 41, 55, 0.95);
    }

    .doctor-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        justify-content: flex-end;
    }

    .doctor-img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #3b82f6;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .doctor-name {
        margin-right: 15px;
    }

    .doctor-name h3 {
        margin: 0;
        color: #f9fafb;
        font-size: 20px;
        font-weight: 700;
    }

    .rating {
        margin-top: 5px;
    }

    .doctor-info {
        background: rgba(55, 65, 81, 0.6);
        padding: 18px;
        border-radius: 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f3f4f6;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .info-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .info-item span:first-child {
        font-weight: 600;
        color: #e5e7eb;
    }

    .info-item span:last-child {
        color: #3b82f6;
        font-weight: 500;
    }

    .doctor-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .btn-call, .btn-whatsapp {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .btn-whatsapp {
        background: rgba(37, 211, 102, 0.15);
        color: #22c55e;
        border: 1px solid rgba(37, 211, 102, 0.2);
    }

    .btn-call:hover, .btn-whatsapp:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 1200px) {
        .doctors-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .doctors-grid {
            grid-template-columns: 1fr;
        }
    }
</style>';

        echo '<div class="doctors-grid">';
        
        while($row = mysqli_fetch_assoc($sql)) {
            $img = !empty($row['doctorImage']) 
                    ? './admin/appointment_files/'.$row['doctorImage'] 
                    : './admin/appointment_files/doctor.png';

            $rating = rand(3,5); 
            $stars = '';
            for($i=1;$i<=5;$i++){
                $stars .= $i <= $rating 
                          ? '<span style="color: #FFD700; font-size: 18px;">★</span>'
                          : '<span style="color: #DDD; font-size: 18px;">★</span>';
            }

            echo '<div class="doctor-card">';
            echo '  <div class="doctor-header">';
            echo '    <img src="'.$img.'" class="doctor-img">';
            echo '    <div class="doctor-name">';
            echo '      <h3>'.$row['doctorName'].'</h3>';
            echo '      <div class="rating">'.$stars.'</div>';
            echo '    </div>';
            echo '  </div>';
            
            echo '  <div class="doctor-info">';
            echo '    <div class="info-item">';
            echo '      <span>الهاتف:</span>';
            echo '      <span>'.$row['contactno'].'</span>';
            echo '    </div>';
            echo '    <div class="info-item">';
            echo '      <span>العنوان:</span>';
            echo '      <span>'.$row['address'].'</span>';
            echo '    </div>';
            echo '    <div class="info-item">';
            echo '      <span>رسوم الكشف:</span>';
            echo '      <span>'.$row['docFees'].' ج.م</span>';
            echo '    </div>';
            echo '  </div>';
            
            echo '  <div class="doctor-actions">';
            echo '    <button onclick="window.location.href=\'tel:'.$row['contactno'].'\'" class="btn-call">';
            echo '      <i class="fas fa-phone"></i>';
            echo '      اتصل';
            echo '    </button>';
            echo '    <button onclick="window.open(\'https://wa.me/'.$row['contactno'].'\', \'_blank\')" class="btn-whatsapp">';
            echo '      <i class="fab fa-whatsapp"></i>';
            echo '      واتساب';
            echo '    </button>';
            echo '  </div>';
            echo '</div>';
        }
        
        echo '</div>';
    } else {
        echo '<p style="text-align: center; padding: 30px; background: rgba(255, 255, 255, 0.7); border-radius: 12px; color: #718096; font-size: 18px; margin: 20px; backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5);">❌ لا يوجد دكاترة في هذه المدينة حالياً</p>';
    }
}
?>
