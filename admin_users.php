<?php
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }
include 'db.php';
$users = mysqli_query($conn,"SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.user_id) as orders FROM users u ORDER BY u.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Users – Admin</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#FBF3E7;display:flex;}
.sidebar{width:210px;min-height:100vh;background:#4A2E1C;position:fixed;top:0;left:0;}
.sidebar .brand{background:#3B2415;padding:18px 16px;color:white;font-size:17px;font-weight:bold;}
.sidebar nav a{display:block;color:#E8D9C0;text-decoration:none;padding:13px 18px;font-size:14px;border-left:4px solid transparent;transition:.15s;}
.sidebar nav a:hover,.sidebar nav a.active{background:#6F4436;color:white;border-left-color:#C9A66B;}
.sidebar .logout{position:absolute;bottom:0;width:100%;}
.sidebar .logout a{display:block;background:#c0392b;color:white;text-align:center;padding:13px;text-decoration:none;font-size:14px;}
.main{margin-left:210px;padding:26px;flex:1;}
.page-title{font-size:21px;color:#4A2E1C;font-weight:bold;margin-bottom:18px;}
.card{background:white;border-radius:12px;padding:18px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
table{width:100%;border-collapse:collapse;}
th{background:#8B5E34;color:white;padding:10px 12px;text-align:left;font-size:13px;}
td{padding:10px 12px;border-bottom:1px solid #f0f0f0;font-size:13px;}
tr:hover{background:#F5F5F5;}
.obadge{display:inline-block;padding:2px 9px;background:#FBF3E7;color:#8B5E34;border-radius:10px;font-size:11px;font-weight:bold;}
</style>
</head>
<body>
<div class="sidebar">
    <div class="brand">⚙️ Admin Panel</div>
    <nav>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_orders.php?status=Pending">🔔 Pending Orders</a>
        <a href="admin_orders.php">📋 Manage Orders</a>
        <a href="admin_users.php" class="active">👥 View Users</a>
        <a href="admin_products.php">📦 Manage Products</a>
        <a href="admin_add_product.php">➕ Add Product</a>
    </nav>
    <div class="logout"><a href="admin_logout.php">🚪 Logout</a></div>
</div>
<div class="main">
    <div class="page-title">👥 View Users</div>
    <div class="card">
        <table>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Joined</th></tr>
            <?php while($u=mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $u['user_id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['phone']?:'—' ?></td>
                <td><span class="obadge"><?= $u['orders'] ?></span></td>
                <td><?= date('d M Y',strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
