 <footer class="bg-[#030303] border-t border-yellow-900/30 pt-20 pb-10">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-right mb-16">
            <div>
                <h4 class="text-white text-2xl font-['Aref_Ruqaa'] mb-6">فطمة للعطور</h4>
                <p class="text-gray-500 leading-relaxed">نختار لكم بعناية أجود أنواع العود والبخور من مصادرها الأصلية لنضمن لكم تجربة فريدة.</p>
            </div>
            <div>
                <h4 class="text-white text-xl mb-6">روابط سريعة</h4>
                <ul class="text-gray-500 space-y-4">
                    <li><a href="#" class="hover:text-[#d4af37] transition">سياسة الاستبدال</a></li>
                    <li><a href="#" class="hover:text-[#d4af37] transition">الشحن والتوصيل</a></li>
                    <li><a href="#" class="hover:text-[#d4af37] transition">الأسئلة الشائعة</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-xl mb-6">تواصل معنا</h4>
                <div class="flex flex-col space-y-4 text-gray-500">
                    <p>📍 الجزائر، ورقلة</p>
                    <p>📞 054751002</p>
                    <div class="flex justify-center md:justify-start gap-4 mt-2">
                        <a href="#" class="text-[#d4af37] text-xl"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-[#d4af37] text-xl"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-yellow-900/10 pt-8 text-center text-gray-600 text-sm">
            <p>&copy; 2024 فطمة للبخور والعطور. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        
        // التحقق من وجود كلمة success في رابط الصفحة الحالية
        if (urlParams.get('login') === 'success') {
            Swal.fire({
                title: 'مرحباً بك!',
                text: 'تم تسجيل دخولك بنجاح إلى حسابك في فطمة للبخور',
                icon: 'success',
                confirmButtonText: 'اكتشف منتجاتنا',
                confirmButtonColor: '#d4af37', // لون ذهبي
                background: '#0a0a0a', // خلفية داكنة تناسب تصميمك
                color: '#d4af37', // نص ذهبي
                allowOutsideClick: false,
                backdrop: `rgba(0,0,0,0.8)`, // تعتيم الخلفية
                customClass: {
                    popup: 'gold-border-swal'
                }
            }).then(() => {
                // تنظيف الرابط بعد إغلاق النافذة
                const newUrl = window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            });
        }
    });
</script>

<style>
    /* تنسيق إضافي لجعل النافذة متناسقة مع تصميمك الفخم ومتجاوبة */
    .gold-border-swal {
        border: 2px solid #d4af37 !important;
        font-family: 'Amiri', serif !important;
        border-radius: 15px !important;
    }
    
    /* تصغير حجم الخط على الهواتف */
    @media (max-width: 640px) {
        .swal2-title { font-size: 1.2rem !important; }
        .swal2-html-container { font-size: 0.9rem !important; }
    }
</style>