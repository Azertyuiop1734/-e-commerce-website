<?php
// fetch_admin_products.php
require("common.php");

// تفعيل الجلسة إذا لم تكن مفعلة (مهم للتحقق من الأدمن)
if(!isset($_SESSION)) { session_start(); }

$search = $_POST['search'] ?? '';
$page = isset($_POST['page']) ? (int)$_POST['page'] : 0;
$limit = 20;
$offset = $page * $limit;

// بناء استعلام البحث
$searchQuery = "";
if (!empty($search)) {
    $search = mysqli_real_escape_string($con, $search);
    $searchQuery = "WHERE Nom_Produit LIKE '%$search%'";
}

$query = "SELECT * FROM produit $searchQuery ORDER BY id_produit DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($con, $query);
$num_rows = mysqli_num_rows($result);

if ($num_rows == 0) {
    echo "EMPTY";
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $stock = $row['Quantite_Stock'];
    // تحديد لون المخزون
    $badge = ($stock < 5) ? 'bg-danger' : (($stock < 15) ? 'bg-warning text-dark' : 'bg-success');
    ?>
    <tr class="row-count-check" data-count="<?php echo $num_rows; ?>">
        <td class="text-muted">#<?php echo $row['id_produit']; ?></td>
        <td>
            <img src="<?php echo htmlspecialchars($row['Image_Path']); ?>" class="product-thumb shadow-sm" onerror="this.src='default-product.jpg'">
        </td>
        <td class="text-start fw-bold"><?php echo htmlspecialchars($row['Nom_Produit']); ?></td>
        <td class="text-success fw-bold"><?php echo number_format($row['Prix'], 2); ?> د.ج</td>
        <td>
            <span class="badge <?php echo $badge; ?> px-3 rounded-pill"><?php echo $stock; ?></span>
        </td>
        <td>
            <div class="btn-group shadow-sm rounded">
                <a href="product_details.php?id=<?php echo $row['id_produit']; ?>" class="btn btn-light btn-sm text-primary" title="تعديل">
                    <i class="fas fa-edit"></i>
                </a>
                <button onclick="confirmDelete(<?php echo $row['id_produit']; ?>)" class="btn btn-light btn-sm text-danger" title="حذف">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    </tr>
    <?php
}
?>