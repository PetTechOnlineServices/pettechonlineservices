<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/permissions.php';

?>
<!-- SIDEBAR -->
<style>

:root{
--primary:#0d6efd;
--dark:#111827;
--light:#f5f7fb;
--success:#198754;
--warning:#ffc107;
--danger:#dc3545;
}

body{
background:var(--light);
font-family:'Segoe UI',sans-serif;
}

.sidebar{
position:fixed;
left:0;
top:0;
width:260px;
height:100vh;
background:var(--dark);
overflow-y:auto;
z-index:1000;
}

.logo{
padding:20px;
color:white;
font-size:24px;
font-weight:bold;
text-align:center;
border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a{
display:block;
padding:15px 20px;
color:#d1d5db;
text-decoration:none;
transition:.3s;
}

.sidebar a:hover{
background:#1f2937;
color:white;
padding-left:30px;
}

.sidebar a i{
width:25px;
}

.main{
margin-left:260px;
padding:20px;
}

.topbar{
background:white;
padding:15px 25px;
border-radius:12px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
margin-bottom:20px;
}

.card-box{
border:none;
border-radius:15px;
color:white;
padding:20px;
}

.bg1{
background:linear-gradient(45deg,#0d6efd,#4f8cff);
}

.bg2{
background:linear-gradient(45deg,#198754,#37c27c);
}

.bg3{
background:linear-gradient(45deg,#ffc107,#ffda6a);
color:black;
}

.bg4{
background:linear-gradient(45deg,#dc3545,#ff6b81);
}

.stat-icon{
font-size:40px;
opacity:.3;
float:right;
}

.table-card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
}

.quick-btn{
height:120px;
border:none;
border-radius:15px;
transition:.3s;
}

.quick-btn:hover{
transform:translateY(-5px);
}
#trainingMenu a{
    font-size:14px;
    border-left:20px solid #0d6efd;
    color:red;
}

#trainingMenu a:hover{
    background:#374151;
}

@media(max-width:991px){

.sidebar{
left:-260px;
}

.sidebar.active{
left:0;
}

.main{
margin-left:0;
}

}

</style>
<div class="sidebar" id="sidebar">

    <div class="logo">
        PETTECH ONLINE
    </div>

    <a href="<?= BASE_URL ?>admin/dashboard.php">
        <i class="fas fa-home"></i>
        Dashboard
    </a>

    <?php if(hasPermission('users.view') || hasPermission('users.manage')): ?>
    <a href="<?= BASE_URL ?>admin/users/index.php">
        <i class="fas fa-users"></i>
        Users
    </a>
    <?php endif; ?>

    <?php if(hasPermission('products.view') || hasPermission('products.manage')): ?>
    <a href="<?= BASE_URL ?>admin/products/index.php">
        <i class="fas fa-box"></i>
        Products
    </a>
    <?php endif; ?>

    <?php if(hasPermission('categories.view') || hasPermission('categories.manage')): ?>
   <a href="<?= BASE_URL ?>admin/products/categories/index.php">
    <i class="fas fa-tags"></i>
    Categories
</a>
    <?php endif; ?>

     <?php if(hasPermission('brands.view') || hasPermission('brands.manage')): ?>
   <a href="<?= BASE_URL ?>admin/products/brands/index.php">
    <i class="fas fa-tags"></i>
    Brands
</a>
    <?php endif; ?>

    <?php if(hasPermission('services.view') || hasPermission('services.manage')): ?>
    <a href="<?= BASE_URL ?>admin/services/index.php">
        <i class="fas fa-tools"></i>
        Services
    </a>
    <?php endif; ?>

      <?php if(hasPermission('services.view') || hasPermission('services.manage')): ?>
    <a href="<?= BASE_URL ?>admin/service_requests/index.php">
        <i class="fas fa-tools"></i>
        Service_requests
    </a>
    <?php endif; ?>

    <?php if(hasPermission('orders.view') || hasPermission('orders.manage')): ?>
    <a href="<?= BASE_URL ?>admin/orders/index.php">
        <i class="fas fa-shopping-cart"></i>
        Orders
    </a>
    <?php endif; ?>

    <?php if(hasPermission('invoices.view') || hasPermission('invoices.manage')): ?>
    <a href="<?= BASE_URL ?>admin/invoices/index.php">
        <i class="fas fa-file-invoice"></i>
        Invoices
    </a>
    <?php endif; ?>

   <?php if(hasPermission('training.view') || hasPermission('training.manage')): ?>

<a href="javascript:void(0)" onclick="toggleTrainingMenu()">
    <i class="fas fa-graduation-cap"></i>
    Training
    <i class="fas fa-chevron-down float-end"></i>
</a>

<div id="trainingMenu" style="display:none; background:#1f2937;">

    <a href="<?= BASE_URL ?>admin/training/dashboard.php" style="padding-left:40px;">
        <i class="fas fa-tachometer-alt"></i>
        Dashboard
    </a>

    <a href="<?= BASE_URL ?>admin/training/courses/index.php" style="padding-left:40px;">
        <i class="fas fa-book"></i>
        Courses
    </a>

    <a href="<?= BASE_URL ?>admin/training/trainers/index.php" style="padding-left:40px;">
        <i class="fas fa-chalkboard-teacher"></i>
        Trainers
    </a>

    <a href="<?= BASE_URL ?>admin/training/trainees/index.php" style="padding-left:40px;">
        <i class="fas fa-user-graduate"></i>
        Trainees
    </a>

    <a href="<?= BASE_URL ?>admin/training/enrollments/index.php" style="padding-left:40px;">
        <i class="fas fa-user-plus"></i>
        Enrollments
    </a>

    <a href="<?= BASE_URL ?>admin/training/schedules/index.php" style="padding-left:40px;">
        <i class="fas fa-calendar-alt"></i>
        Schedules
    </a>

    <a href="<?= BASE_URL ?>admin/training/attendance/index.php" style="padding-left:40px;">
        <i class="fas fa-clipboard-check"></i>
        Attendance
    </a>

    <a href="<?= BASE_URL ?>admin/training/assessments/index.php" style="padding-left:40px;">
        <i class="fas fa-file-alt"></i>
        Assessments
    </a>

    <a href="<?= BASE_URL ?>admin/training/results/index.php" style="padding-left:40px;">
        <i class="fas fa-chart-line"></i>
        Results
    </a>

    <a href="<?= BASE_URL ?>admin/training/certificates/index.php" style="padding-left:40px;">
        <i class="fas fa-certificate"></i>
        Certificates
    </a>

    <a href="<?= BASE_URL ?>admin/training/materials/index.php" style="padding-left:40px;">
        <i class="fas fa-folder-open"></i>
        Learning Materials
    </a>

</div>

<?php endif; ?>

    <?php if(hasPermission('reports.view') || hasPermission('reports.manage')): ?>
    <a href="<?= BASE_URL ?>admin/reports/sales.php">
        <i class="fas fa-chart-line"></i>
        Reports
    </a>
    <?php endif; ?>

    <?php if(hasPermission('settings.view') || hasPermission('settings.manage')): ?>
    <a href="<?= BASE_URL ?>admin/settings/profile.php">
        <i class="fas fa-cogs"></i>
        Settings
    </a>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>auth/logout.php">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </a>

</div>
<script>
function toggleTrainingMenu() {
    let menu = document.getElementById('trainingMenu');

    if (menu.style.display === 'none' || menu.style.display === '') {
        menu.style.display = 'block';
    } else {
        menu.style.display = 'none';
    }
}
</script>