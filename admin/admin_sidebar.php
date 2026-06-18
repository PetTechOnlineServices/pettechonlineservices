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
<?php require_once __DIR__ . '/../includes/config.php'; ?>

<div class="sidebar" id="sidebar">

<div class="logo">
PETTECH ONLINE
</div>

<a href="<?= BASE_URL ?>admin/dashboard.php">
    <i class="fas fa-home"></i>
    Dashboard
</a>

<a href="<?= BASE_URL ?>admin/users/index.php">
    <i class="fas fa-users"></i>
    Users
</a>

<a href="<?= BASE_URL ?>admin/products/index.php">
    <i class="fas fa-box"></i>
    Products
</a>

<a href="<?= BASE_URL ?>admin/services/index.php">
    <i class="fas fa-tools"></i>
    Services
</a>

<a href="<?= BASE_URL ?>admin/orders/index.php">
    <i class="fas fa-shopping-cart"></i>
    Orders
</a>

<a href="<?= BASE_URL ?>admin/invoices/index.php">
    <i class="fas fa-file-invoice"></i>
    Invoices
</a>

<a href="<?= BASE_URL ?>admin/training/index.php">
    <i class="fas fa-graduation-cap"></i>
    Training
</a>

<a href="<?= BASE_URL ?>admin/reports/sales.php">
    <i class="fas fa-chart-line"></i>
    Reports
</a>

<a href="<?= BASE_URL ?>admin/settings/profile.php">
    <i class="fas fa-cogs"></i>
    Settings
</a>

<a href="<?= BASE_URL ?>auth/logout.php">
    <i class="fas fa-sign-out-alt"></i>
    Logout
</a>

</div>