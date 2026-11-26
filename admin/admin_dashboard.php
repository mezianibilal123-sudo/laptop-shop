<?php

session_start();
require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../Admin/DashboardStats.php';
require_once __DIR__ . '/../admin/ProductStats.php';
require_once __DIR__ . '/../admin/deletefunctions.php';
require_once __DIR__ . '/../admin/categoriesStats.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
use learning\connection\database;
use App\Models\Admin\DashboardStats;    //DashboardStats.php
use App\Models\Admin\OrderRepository;   //DashboardStats.php
use App\Models\Admin\takenProducts;     // productStats.php
use App\Models\Admin\takeEditingPro;    // productStats.php
use Models\Admin\Delete\productDelete;  // deletefunctions
use App\Models\Admin\selection;         // categoriesStats.php

$dataBase = database::getInstance(); 
$pdo = $dataBase->getconnection();

// fell the enfo in dashboard section
$getInfo        = new DashboardStats($pdo);
$total_sales    = $getInfo->getTotalSales();
$total_products = $getInfo->getTotalProducts();
$total_orders   = $getInfo->getTotalOrders();

// fell the last 5 orders table in dashboard section
$orderRepo = new OrderRepository($pdo);
$recentOrders = $orderRepo->getRecentOrderDetails(5);

// the info in products section
$takenPro = new takenProducts($pdo);
$products = $takenPro->select();
$editing_id = null; 

    if (isset($_POST['update_product'])) {
        $apdation = new takeEditingPro(
            $_POST['id'], 
            $_POST['brand'], 
            $_POST['name'], 
            $_POST['price'],
            $_POST['stock']
        );
    $apdateID = $apdation->getId(); 
    $apdateBrand = $apdation->getBrand();
    $apdateName = $apdation->getName();
    $apdatePrice = $apdation->getPrice();
    $apdateQuantity = $apdation->getQuantity();
    $runApdate = $takenPro->update($apdateBrand, $apdateName, $apdatePrice, $apdateQuantity, $apdateID);

    if ($runApdate) {
        
        header("Location: admin_dashboard.php?success=updated");
        exit();
    }
    }

if (isset($_GET['edit'])) {
    $editing_id = $_GET['edit'];
}

//delete in products section
$deleteProduct = new productDelete($pdo);
if(isset($_GET['delete'])){
    $deleteId = $_GET['delete'];
    $runDelete = $deleteProduct->deletePro($deleteId);

    if($runDelete){
        header("Location: admin_dashboard.php?success=deleted");
        exit();
    }
}

//  info in categories sections 
$tabelInfo = new selection($pdo);

$categories = $tabelInfo->select();  // for printing the table

if(isset($_POST['deleteCat'])  && $_SERVER['REQUEST_METHOD'] === 'POST'){     //delete part in the category section table
    $catId = $_POST['deleteCat'] ;    // !!!!!!!!! +++====>> $category['id']
    $runDelete = $tabelInfo->delete($catId);
    if($runDelete){
        header("Location: admin_dashboard.php?success=deletedCat");
        exit();
    }else{
        header("Location: admin_dashboard.php?error=deletefailed");
        exit();
    }
}

if(isset($_POST['addCat'])){
    $catName = $_POST['category_name'];
    $run = $tabelInfo->categoryAdd($catName);
    if($run){
        header("Location: admin_dashboard.php?success=addnewcategory");
        exit();
    }
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/admin_dash.css">
</head>
<body>
<header class="sidebar-header">
    <div class="user-profile">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></h2>
        <a href="../auht/logout.php" class="logout-btn">Logout</a>
    </div>

    <nav class="menu">
        <ul>
            <li><a href="#dashboard">Dashboard</a></li>
            <li><a href="#product">Product</a></li>
            <li><a href="#categories">Categories</a></li>
            <li><a href="add_product.php">Add product</a></li>
        </ul>
    </nav>
</header>
<section id="dashboard">
    <!-- Stat Cards Section -->
    <div class="stat-cards">
        <div class="card">
            <h3>Total Sales</h3>
            <p class="stat-number"><span><?php echo $total_sales; ?></span> $</p> 
        </div>

        <div class="card">
            <h3>Total Products</h3>
            <p class="stat-number"><span><?php echo $total_products; ?></span></p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p class="stat-number"><span><?php echo $total_orders; ?></span></p>
        </div>
    </div>

    <!-- Orders Table Section -->
    <div class="orders-table-container">
        <h2>Recent Orders Table</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Kind</th>
                </tr>
            </thead>
            <tbody>
                 <?php if (!empty($recentOrders)): ?>
            <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['price']); ?> $</td>
                    <td><?php echo htmlspecialchars($order['category_name'] ?? 'Uncategorized'); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="3">No recent orders found.</td>
            </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<section id="product">
    <div class="container">
    <h2 class="mb-4">products list</h2>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Brand</th>
                <th>Name</th>
                <th>Price ($)</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <?php if ($editing_id == $product['id']): ?>
                    
                    <!-- ==================== وضع التعديل (Form Row) ==================== -->
                    <tr class="table-warning">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                            
                            <td><?= $product['id'] ?></td>
                            <td>
                                <input type="text" name="brand" class="form-control form-control-sm" value="<?= htmlspecialchars($product['brand']) ?>" required>
                            </td>
                            <td>
                                <input type="text" name="name" class="form-control form-control-sm" value="<?= htmlspecialchars($product['name']) ?>" required>
                            </td>  
                            <td>
                                <input type="number" name="price" class="form-control form-control-sm" value="<?= htmlspecialchars($product['price']) ?>" required>
                            </td>
                            <td>
                                <input type="number" name="stock" class="form-control form-control-sm" value="<?= $product['quantity'] ?>" required>
                            </td>
                            <td>
                                <button type="submit" name="update_product" class="btn btn-sm btn-success">Save</button>
                                <a href="admin_dashboard.php" class="btn btn-sm btn-secondary">Cancel</a>
                            </td>
                        </form>
                    </tr>

                <?php else: ?>

                    <!-- ==================== العرض العادي (Normal Row) ==================== -->
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['brand']) ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= $product['price'] ?></td>
                        <td><?= $product['quantity'] ?></td>
                        <td>
                            <a href="admin_dashboard.php?edit=<?= $product['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="admin_dashboard.php?delete=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('are you sure you want to delete this product?')">Delete</a>
                        </td>
                    </tr>

                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</section>

<section id="categories">
    <div class="categories-container">
        <!-- Add Category Form Card -->
        <div class="category-form-card">
            <h2>Add New Category</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="category_name">Category Name</label>
                    <input type="text" id="category_name" name="category_name" placeholder="e.g. Gaming Gear" required>
                </div>
                <button type="submit" name="addCat" class="add-cat-btn">Add Category</button>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="categories-table-card">
            <h2>Categories List</h2>
            <form action="" method="POST">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Products Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $category): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><span class="count-badge"><?= $category['total_stock'] ?></span></td>
                        <td class="actions">
                            <button type="submit" name="deleteCat" class="delete-btn" value="<?=$category['id']?>" onclick="return confirm('are you sure you want to delete this category with all the product in it?')">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                   
                </tbody>
            </table>
            </form>
        </div>
    </div>
</section>

<!--  ---------------- -->
<script>
    window.addEventListener("beforeunload", () => {
        sessionStorage.setItem("scrollPosition", window.scrollY);
    });

    window.addEventListener("load", () => {
        if (sessionStorage.getItem("scrollPosition")) {
            window.scrollTo(0, sessionStorage.getItem("scrollPosition"));
        }
    });
</script>

</body>
</html>