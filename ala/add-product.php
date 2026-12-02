<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج جديد | فطنة للعطور</title>
    
    <link href="bootstrap.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Aref+Ruqaa&display=swap" rel="stylesheet">

    <style>
        body { background-color: #0b0b0b; color: #d4af37; font-family: 'Amiri', serif; padding: 20px 0; }
        .panel { background: #151515; border: 1px solid #d4af37; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); overflow: hidden; }
        .panel-heading { background: #d4af37 !important; color: #000 !important; font-family: 'Aref Ruqaa', serif; font-weight: bold; padding: 20px; border: none; }
        .form-control { background: #222; border: 1px solid #444; color: #fff; border-radius: 10px; height: 45px; }
        .form-control:focus { border-color: #d4af37; box-shadow: 0 0 10px rgba(212, 175, 55, 0.2); background: #222; color: #fff; }
        textarea.form-control { height: auto; }
        .btn-gold { background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728); color: #000; font-weight: bold; border: none; border-radius: 30px; padding: 12px; transition: 0.3s; width: 100%; font-size: 18px; }
        .btn-gold:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3); }
        #imagePreview { width: 100%; max-width: 180px; display: none; margin-top: 15px; border-radius: 12px; border: 2px solid #d4af37; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        label { margin-bottom: 8px; font-size: 16px; }
        
        /* تصميم SweetAlert المخصص */
        .swal2-popup { background: #1a1a1a !important; border: 1px solid #d4af37 !important; color: #d4af37 !important; border-radius: 25px !important; }
        .swal2-title { color: #d4af37 !important; font-family: 'Aref Ruqaa', serif !important; }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3 col-md-8 col-md-offset-2 col-sm-12">
            <div class="panel panel-default">
                <div class="panel-heading text-center">
                    <h2 style="margin:0;">إضافة عطر أو بخور جديد</h2>
                </div>
                <div class="panel-body" style="padding: 30px;">
                    <form id="productForm">
                        <div class="form-group">
                            <label>اسم المنتج الفاخر</label>
                            <input type="text" name="nom_produit" class="form-control" placeholder="مثلاً: مسك فطنة الملكي" required>
                        </div>
                        
                        <div class="form-group">
                            <label>التصنيف</label>
                            <input type="text" name="type" class="form-control" placeholder="مثلاً: دهن عود / بخور" required>
                        </div>

                        <div class="form-group">
                            <label>وصف العطر</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="مكونات العطر ومميزاته..." required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label>السعر (د.ج)</label>
                                    <input type="number" step="0.01" name="prix" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <label>الكمية المتوفرة</label>
                                    <input type="number" name="quantite_stock" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>صورة المنتج</label>
                            <input type="file" name="product_image" id="imgInput" class="form-control" accept="image/*" required style="padding-top: 10px;">
                            <center><img id="imagePreview" src="#"></center>
                        </div>

                        <button type="submit" class="btn btn-gold">إضافة للمتجر الآن</button>
                        <a href="admin.php" class="btn btn-link btn-block" style="color: #888; margin-top: 10px;">العودة </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // معاينة الصورة
    $("#imgInput").change(function() {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).fadeIn();
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // إرسال AJAX
    $('#productForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: 'add-product_script.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                var res = response.trim();
                if (res === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'تمت الإضافة بنجاح!',
                        text: 'تم تحديث قائمة المنتجات الخاصة بك',
                        timer: 1000,
                        showConfirmButton: false,
                        position: 'center'
                    });
                    $('#productForm')[0].reset();
                    $('#imagePreview').hide();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'عذراً، حدث خطأ',
                        text: res
                    });
                }
            }
        });
    });
</script>
</body>
</html>