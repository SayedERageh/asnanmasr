<footer>
    <div class="footer-inner" style="text-align:center; padding:10px ; height:50px;">
        <!-- النص مع تأثير النيون -->
        <div class="pull-left" style="width:100%; text-align:center; line-height:25px;">
            <span class="neon-text" style="font-family:'Cairo', sans-serif; font-weight:700; font-size:14px;">
                تم تطوير البرنامج بواسطة المهندس سيد راجح
            </span>
            <a href="https://wa.me/201202982739" target="_blank" class="whatsapp-bounce" style="display:inline-block; margin-left:10px;">
                <i class="fa fa-whatsapp" style="font-size:18px;"></i>
            </a>
        </div>

        <!-- زر العودة للأعلى -->
        <div class="pull-right">
            <span class="go-top"><i class="ti-angle-up"></i></span>
        </div>
    </div>
</footer>

<style>
/* تأثير النيون للنص */
.neon-text {
    background: linear-gradient(90deg, #00f, #0ff, #00f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 3px #00f, 0 0 6px #0ff;
    animation: neon-glow 2s ease-in-out infinite alternate;
}

@keyframes neon-glow {
    0% { text-shadow: 0 0 3px #00f, 0 0 6px #0ff; }
    100% { text-shadow: 0 0 8px #00f, 0 0 12px #0ff; }
}

/* حركة الواتس */
.whatsapp-bounce i {
    color:#00ff00;
    animation: bounce 1.2s infinite;
    display: inline-block;
    vertical-align: middle;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-5px); }
    60% { transform: translateY(-3px); }
}
</style>
