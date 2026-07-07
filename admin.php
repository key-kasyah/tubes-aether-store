<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
require_admin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $image_url = '';
        
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $target_dir = __DIR__ . '/assets/images/';
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($tmp_name, $target_file)) {
                $image_url = 'assets/images/' . $file_name;
            } else {
                $error = "Failed to upload image.";
            }
        }

        if (empty($name) || empty($price)) {
            $error = "Name and price are required.";
        } elseif (empty($image_url)) {
            $error = "Image is required.";
        } else {
            $stmt = $db->prepare("INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $description, $price, $image_url])) {
                $success = "Product added successfully.";
            } else {
                $error = "Failed to add product.";
            }
        }
    } elseif (isset($_POST['delete_product'])) {
        $id = intval($_POST['product_id']);
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = "Product deleted.";
        } else {
            $error = "Failed to delete product.";
        }
    }
}

$products = $db->query("SELECT * FROM products")->fetchAll();
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<div style="margin-bottom: var(--space-section);">
    <h1 style="border-bottom: 1px solid var(--border); padding-bottom: var(--space-gap); margin-bottom: var(--space-gap);">Admin Dashboard</h1>

    <?php if ($success): ?>
        <script>
            alert(<?= json_encode($success) ?>);
        </script>
    <?php endif; ?>
    <?php if ($error): ?>
        <script>
            alert(<?= json_encode($error) ?>);
        </script>
    <?php endif; ?>

    <div style="display: flex; gap: var(--space-card); flex-wrap: wrap;">
        
        <!-- Add Product Form -->
        <div class="card" style="flex: 1; min-width: 300px;">
            <div class="card-body">
                <h3>Add New Product</h3>
                <form method="POST" action="admin.php" enctype="multipart/form-data" style="margin-top: var(--space-gap);">
                    <input type="hidden" name="add_product" value="1">
                    <div class="form-group">
                        <label class="form-label">NAME</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">DESCRIPTION</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">PRICE ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">PRODUCT IMAGE</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn">Add Product</button>
                </form>
            </div>
        </div>

        <!-- Product List -->
        <div class="card" style="flex: 2; min-width: 400px; padding: var(--space-card);">
            <h3>Manage Products</h3>
            <table class="admin-table" style="margin-top: var(--space-gap);">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <?php if ($p['image_url']): ?>
                                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="img">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td>$<?= number_format($p['price'], 2) ?></td>
                            <td>
                                <form method="POST" action="admin.php" style="display:inline;">
                                    <input type="hidden" name="delete_product" value="1">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-secondary" style="padding: 4px 12px; font-size: 12px;" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
