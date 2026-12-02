<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // فتح القائمة
        $("#sidebarToggle").on('click', function(e) {
            e.preventDefault();
            $("#wrapper").addClass("toggled");
        });

        // إغلاق القائمة عند الضغط على زر X أو على الطبقة المظلمة
        $("#closeSidebar, #sidebar-overlay").on('click', function() {
            $("#wrapper").removeClass("toggled");
        });
    });
</script>