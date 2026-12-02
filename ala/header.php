<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['email']); 
$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page_name, $current_page) {
    return $page_name === $current_page ? 'text-[#d4af37] font-bold' : 'text-gray-300 hover:text-[#d4af37]';
}
?>

<link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<header class="fixed top-0 left-0 right-0 w-full z-[100] bg-black/80 backdrop-blur-md border-b border-[#d4af37]/20">
    <div class="container mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
        
        <div class="flex items-center gap-4">
            <a href="index.php" class="text-xl sm:text-2xl font-bold tracking-[0.2em] text-[#d4af37] font-['Aref_Ruqaa'] hover:opacity-80 transition-all">
                FATNA PERFUMES
            </a>
        </div>

        <nav class="hidden lg:flex items-center space-x-8 space-x-reverse text-[15px] uppercase tracking-wide">
            <a href="index.php" class="<?php echo isActive('index.php', $current_page); ?> transition duration-300">الرئيسية</a>
            
            <?php if (!$isLoggedIn): ?>
                <a href="aboutus.php" class="<?php echo isActive('aboutus.php', $current_page); ?> transition duration-300">من نحن</a>
                <a href="contact.php" class="<?php echo isActive('contact.php', $current_page); ?> transition duration-300">اتصل بنا</a>
            <?php else: ?>
                <a href="cart.php" class="<?php echo isActive('cart.php', $current_page); ?> transition duration-300 flex items-center gap-2">
                    <i class="fa-solid fa-cart-shopping"></i> السلة
                </a>
                <a href="orderhistory.php" class="<?php echo isActive('orderhistory.php', $current_page); ?> transition duration-300">طلباتي</a>
            <?php endif; ?>
        </nav>

        <div class="flex items-center gap-2 sm:gap-4">
            <div class="hidden sm:flex items-center gap-3">
                <?php if (!$isLoggedIn): ?>
                    <a href="login.php" class="text-gray-300 hover:text-[#d4af37] text-sm transition">دخول</a>
                    <a href="signup.php" class="bg-[#d4af37] text-black px-4 py-2 text-xs font-bold uppercase tracking-tighter hover:bg-yellow-500 transition-all">
                        إنشاء حساب
                    </a>
                <?php else: ?>
                    <a href="logout_script.php" class="text-red-500 border border-red-500/30 px-3 py-1.5 text-xs hover:bg-red-500/10 transition">
                        خروج
                    </a>
                <?php endif; ?>
            </div>

            <button id="mobile-menu-btn" class="lg:hidden text-[#d4af37] p-1 focus:outline-none">
                <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-overlay" class="fixed inset-0 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 z-[-1]"></div>
    
    <div id="mobile-menu" class="fixed top-0 right-0 h-screen w-[280px] bg-black border-l border-[#d4af37]/20 transform translate-x-full transition-transform duration-300 ease-in-out z-[101] flex flex-col p-8 lg:hidden">
        <button id="close-menu" class="self-end text-[#d4af37] mb-8">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>

        <nav class="flex flex-col space-y-6 text-right">
            <a href="index.php" class="text-lg <?php echo isActive('index.php', $current_page); ?>">الرئيسية</a>
            
            <?php if (!$isLoggedIn): ?>
                <a href="aboutus.php" class="text-lg <?php echo isActive('aboutus.php', $current_page); ?>">من نحن</a>
                <a href="contact.php" class="text-lg <?php echo isActive('contact.php', $current_page); ?>">اتصل بنا</a>
                <div class="pt-6 mt-6 border-t border-gray-800 flex flex-col gap-4">
                    <a href="login.php" class="text-center py-3 border border-[#d4af37] text-[#d4af37]">تسجيل الدخول</a>
                    <a href="signup.php" class="text-center py-3 bg-[#d4af37] text-black font-bold">إنشاء حساب</a>
                </div>
            <?php else: ?>
                <a href="cart.php" class="text-lg <?php echo isActive('cart.php', $current_page); ?>">السلة</a>
                <a href="orderhistory.php" class="text-lg <?php echo isActive('orderhistory.php', $current_page); ?>">طلباتي</a>
                <a href="settings.php" class="text-lg <?php echo isActive('settings.php', $current_page); ?>">الإعدادات</a>
                <a href="logout_script.php" class="mt-10 text-red-500 font-bold border-t border-gray-800 pt-6">
                    <i class="fa-solid fa-right-from-bracket ml-2"></i> تسجيل الخروج
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<script>
    const btn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('close-menu');
    const menu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('mobile-overlay');

    function toggleMenu() {
        menu.classList.toggle('translate-x-full');
        overlay.classList.toggle('opacity-0');
        overlay.classList.toggle('pointer-events-none');
        document.body.classList.toggle('overflow-hidden'); // منع السكرول عند فتح المنيو
    }

    btn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
</script>

<style>
    /* إضافة لمسة فنية لخلفية الهيدر */
    header {
        background-image: radial-gradient(circle at 50% -20%, #1a1505 0%, transparent 80%);
    }
</style>