<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/permissions.php';

?>

<style>

:root{
    --primary:#0d6efd;
    --dark:#111827;
    --dark2:#1f2937;
    --light:#f5f7fb;
    --success:#198754;
    --warning:#ffc107;
    --danger:#dc3545;
    --text:#d1d5db;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:var(--light);
    font-family:'Segoe UI',sans-serif;
}

/*=============================
    SIDEBAR
==============================*/

.sidebar{

    position:fixed;
    left:0;
    top:0;
    width:260px;
    height:100vh;
    background:var(--dark);
    overflow-y:auto;
    z-index:9999;
    transition:.3s;

}

.logo{

    padding:22px;
    text-align:center;
    color:#fff;
    font-size:23px;
    font-weight:bold;
    border-bottom:1px solid rgba(255,255,255,.08);

}

.sidebar a{

    display:block;
    color:var(--text);
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;

}

.sidebar a:hover{

    background:var(--dark2);
    color:white;
    padding-left:28px;

}

.sidebar a.active{

    background:var(--primary);
    color:white;

}

.sidebar i{

    width:25px;

}

/*=============================
    SUB MENU
==============================*/

.submenu{

    display:none;
    background:#1f2937;

}

.submenu a{

    padding:12px 20px 12px 48px;
    font-size:14px;
    color:#d1d5db;
    border-left:4px solid transparent;

}

.submenu a:hover{

    background:#374151;
    border-left:4px solid var(--primary);
    color:#fff;

}

.menu-toggle{

    cursor:pointer;

}

.rotate{

    transform:rotate(180deg);
    transition:.3s;

}

/*=============================
    MAIN
==============================*/

.main{

    margin-left:260px;
    padding:20px;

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
.sidebar::-webkit-scrollbar{
    width:6px;
}

.sidebar::-webkit-scrollbar-thumb{
    background:#374151;
    border-radius:10px;
}

.sidebar::-webkit-scrollbar-track{
    background:#111827;
}

.sidebar{
    scrollbar-width:thin;
    scrollbar-color:#374151 #111827;
}

</style>

<!-- ==========================
     SIDEBAR
=========================== -->

<div class="sidebar" id="sidebar">

<div class="logo">

PETTECH ONLINE

</div>

<!-- Dashboard -->

<a href="<?= BASE_URL ?>admin/dashboard.php">

<i class="fas fa-home"></i>

Dashboard

</a>

<!-- USERS -->

<?php if(hasPermission('users.view') || hasPermission('users.manage')): ?>

<a href="<?= BASE_URL ?>admin/users/index.php">

<i class="fas fa-users"></i>

Users

</a>

<?php endif; ?>

<!-- =============================
        PRODUCTS
============================== -->

<?php

if(

hasPermission('products.view') ||

hasPermission('products.manage') ||

hasPermission('categories.view') ||

hasPermission('categories.manage') ||

hasPermission('brands.view') ||

hasPermission('brands.manage')

):

?>

<a

href="javascript:void(0)"

class="menu-toggle"

onclick="toggleMenu('productsMenu',this)"

>

<i class="fas fa-box"></i>

Products

<i class="fas fa-chevron-down float-end"></i>

</a>

<div id="productsMenu" class="submenu">

<?php if(hasPermission('products.view') || hasPermission('products.manage')): ?>

<a href="<?= BASE_URL ?>admin/products/index.php">

<i class="fas fa-box-open"></i>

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

<i class="fas fa-copyright"></i>

Brands

</a>

<?php endif; ?>

<?php if(hasPermission('products.manage')): ?>

<a href="<?= BASE_URL ?>admin/products/stock_in.php">

<i class="fas fa-arrow-down"></i>

Stock In

</a>

<a href="<?= BASE_URL ?>admin/products/stock_out.php">

<i class="fas fa-arrow-up"></i>

Stock Out

</a>

<a href="<?= BASE_URL ?>admin/products/stock_movements.php">

<i class="fas fa-exchange-alt"></i>

Stock Movements

</a>

<?php endif; ?>

</div>

<?php endif; ?>

<!-- ====== PART 2 STARTS HERE ====== -->
 <!-- ==========================================
            SERVICES MENU
=========================================== -->

<?php

if(

hasPermission('services.view') ||

hasPermission('services.manage')

):

?>

<a

href="javascript:void(0)"

class="menu-toggle"

onclick="toggleMenu('servicesMenu',this)"

>

<i class="fas fa-tools"></i>

Services

<i class="fas fa-chevron-down float-end"></i>

</a>

<div id="servicesMenu" class="submenu">

<a href="<?= BASE_URL ?>admin/services/index.php">

<i class="fas fa-list"></i>

Services

</a>

<a href="<?= BASE_URL ?>admin/service_categories/index.php">

<i class="fas fa-layer-group"></i>

Service Categories

</a>

<a href="<?= BASE_URL ?>admin/service_requests/index.php">

<i class="fas fa-clipboard-list"></i>

Service Requests

</a>

<a href="<?= BASE_URL ?>admin/service_requests/assigned.php">

<i class="fas fa-user-check"></i>

Assigned Requests

</a>

<a href="<?= BASE_URL ?>admin/service_requests/completed.php">

<i class="fas fa-check-circle"></i>

Completed Services

</a>

</div>

<?php endif; ?>



<!-- ==========================================
                ORDERS
=========================================== -->

<?php if(hasPermission('orders.view') || hasPermission('orders.manage')): ?>

<a href="<?= BASE_URL ?>admin/orders/index.php">

<i class="fas fa-shopping-cart"></i>

Orders

</a>

<?php endif; ?>



<!-- ==========================================
                INVOICES
=========================================== -->

<?php if(hasPermission('invoices.view') || hasPermission('invoices.manage')): ?>

<a href="<?= BASE_URL ?>admin/invoices/index.php">

<i class="fas fa-file-invoice-dollar"></i>

Invoices

</a>

<?php endif; ?>



<!-- ==========================================
                TRAINING
=========================================== -->

<?php

if(

hasPermission('training.view') ||

hasPermission('training.manage')

):

?>

<a

href="javascript:void(0)"

class="menu-toggle"

onclick="toggleMenu('trainingMenu',this)"

>

<i class="fas fa-graduation-cap"></i>

Training

<i class="fas fa-chevron-down float-end"></i>

</a>

<div id="trainingMenu" class="submenu">

<a href="<?= BASE_URL ?>admin/training/dashboard.php">

<i class="fas fa-tachometer-alt"></i>

Dashboard

</a>

<a href="<?= BASE_URL ?>admin/training/courses/index.php">

<i class="fas fa-book"></i>

Courses

</a>

<a href="<?= BASE_URL ?>admin/training/trainers/index.php">

<i class="fas fa-chalkboard-teacher"></i>

Trainers

</a>

<a href="<?= BASE_URL ?>admin/training/trainees/index.php">

<i class="fas fa-user-graduate"></i>

Trainees

</a>

<a href="<?= BASE_URL ?>admin/training/enrollments/index.php">

<i class="fas fa-user-plus"></i>

Enrollments

</a>

<a href="<?= BASE_URL ?>admin/training/schedules/index.php">

<i class="fas fa-calendar-alt"></i>

Schedules

</a>

<a href="<?= BASE_URL ?>admin/training/attendance/index.php">

<i class="fas fa-clipboard-check"></i>

Attendance

</a>

<a href="<?= BASE_URL ?>admin/training/assessments/index.php">

<i class="fas fa-file-alt"></i>

Assessments

</a>

<a href="<?= BASE_URL ?>admin/training/results/index.php">

<i class="fas fa-chart-line"></i>

Results

</a>

<a href="<?= BASE_URL ?>admin/training/certificates/index.php">

<i class="fas fa-award"></i>

Certificates

</a>

<a href="<?= BASE_URL ?>admin/training/materials/index.php">

<i class="fas fa-folder-open"></i>

Learning Materials

</a>

</div>

<?php endif; ?>

<!-- ====== PART 3 STARTS HERE ====== -->
 <!-- ==========================================
                CUSTOMERS
=========================================== -->

<?php if(hasPermission('customers.view') || hasPermission('customers.manage')): ?>

<a href="<?= BASE_URL ?>admin/customers/index.php">

<i class="fas fa-user-friends"></i>

Customers

</a>

<?php endif; ?>


<!-- ==========================================
                PAYMENTS
=========================================== -->

<?php if(hasPermission('payments.view') || hasPermission('payments.manage')): ?>

<a href="<?= BASE_URL ?>admin/payments/index.php">

<i class="fas fa-money-bill-wave"></i>

Payments

</a>

<?php endif; ?>


<!-- ==========================================
                SUPPLIERS
=========================================== -->

<?php if(hasPermission('suppliers.view') || hasPermission('suppliers.manage')): ?>

<a href="<?= BASE_URL ?>admin/suppliers/index.php">

<i class="fas fa-truck"></i>

Suppliers

</a>

<?php endif; ?>


<!-- ==========================================
                REPORTS
=========================================== -->

<?php

if(

hasPermission('reports.view') ||

hasPermission('reports.manage')

):

?>

<a

href="javascript:void(0)"

class="menu-toggle"

onclick="toggleMenu('reportsMenu',this)"

>

<i class="fas fa-chart-line"></i>

Reports

<i class="fas fa-chevron-down float-end"></i>

</a>

<div id="reportsMenu" class="submenu">

<a href="<?= BASE_URL ?>admin/reports/dashboard.php">

<i class="fas fa-chart-pie"></i>

Dashboard

</a>

<a href="<?= BASE_URL ?>admin/reports/sales.php">

<i class="fas fa-dollar-sign"></i>

Sales Reports

</a>

<a href="<?= BASE_URL ?>admin/reports/products.php">

<i class="fas fa-box"></i>

Product Reports

</a>

<a href="<?= BASE_URL ?>admin/reports/services.php">

<i class="fas fa-tools"></i>

Service Reports

</a>

<a href="<?= BASE_URL ?>admin/reports/inventory.php">

<i class="fas fa-warehouse"></i>

Inventory Reports

</a>

<a href="<?= BASE_URL ?>admin/reports/training.php">

<i class="fas fa-graduation-cap"></i>

Training Reports

</a>

</div>

<?php endif; ?>


<!-- ==========================================
                SETTINGS
=========================================== -->

<?php

if(

hasPermission('settings.view') ||

hasPermission('settings.manage')

):

?>

<a

href="javascript:void(0)"

class="menu-toggle"

onclick="toggleMenu('settingsMenu',this)"

>

<i class="fas fa-cogs"></i>

Settings

<i class="fas fa-chevron-down float-end"></i>

</a>

<div id="settingsMenu" class="submenu">

<a href="<?= BASE_URL ?>admin/settings/profile.php">

<i class="fas fa-user-cog"></i>

Profile Settings

</a>

<a href="<?= BASE_URL ?>admin/settings/company.php">

<i class="fas fa-building"></i>

Company Settings

</a>

<a href="<?= BASE_URL ?>admin/settings/system.php">

<i class="fas fa-server"></i>

System Settings

</a>

<a href="<?= BASE_URL ?>admin/settings/roles.php">

<i class="fas fa-user-shield"></i>

Roles

</a>

<a href="<?= BASE_URL ?>admin/settings/permissions.php">

<i class="fas fa-key"></i>

Permissions

</a>

<a href="<?= BASE_URL ?>admin/settings/activity_logs.php">

<i class="fas fa-history"></i>

Activity Logs

</a>

</div>

<?php endif; ?>


<!-- ==========================================
                LOGOUT
=========================================== -->

<hr style="border-color:rgba(255,255,255,.1);">

<a href="<?= BASE_URL ?>auth/logout.php">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

<!-- ========= PART 4 STARTS HERE ========= -->
 <script>

/*=========================================
    TOGGLE SUB MENUS
=========================================*/

function toggleMenu(menuId, element){

    const menu = document.getElementById(menuId);

    const icon = element.querySelector(".fa-chevron-down");

    if(menu.style.display==="block"){

        menu.style.display="none";

        if(icon){
            icon.classList.remove("rotate");
        }

    }else{

        menu.style.display="block";

        if(icon){
            icon.classList.add("rotate");
        }

    }

}

/*=========================================
    ACTIVE PAGE
=========================================*/

document.addEventListener("DOMContentLoaded",function(){

    const currentPage = window.location.pathname;

    const links = document.querySelectorAll(".sidebar a");

    links.forEach(function(link){

        let href = link.getAttribute("href");

        if(!href) return;

        if(href==="javascript:void(0)") return;

        if(currentPage.endsWith(href.split("/").pop())){

            link.classList.add("active");

            let submenu = link.closest(".submenu");

            if(submenu){

                submenu.style.display="block";

                let toggle =
                submenu.previousElementSibling;

                if(toggle){

                    let icon =
                    toggle.querySelector(".fa-chevron-down");

                    if(icon){

                        icon.classList.add("rotate");

                    }

                }

            }

        }

    });

});

/*=========================================
    MOBILE SIDEBAR
=========================================*/

function toggleSidebar(){

    document
    .getElementById("sidebar")
    .classList.toggle("active");

}

/*=========================================
    CLOSE SIDEBAR WHEN CLICKING OUTSIDE
=========================================*/

document.addEventListener("click",function(e){

    const sidebar =
    document.getElementById("sidebar");

    if(window.innerWidth<=991){

        if(

        !sidebar.contains(e.target)

        &&

        !e.target.classList.contains("sidebar-toggle")

        ){

            sidebar.classList.remove("active");

        }

    }

});

/*=========================================
    ESC KEY CLOSES SIDEBAR
=========================================*/

document.addEventListener("keydown",function(e){

    if(e.key==="Escape"){

        document
        .getElementById("sidebar")
        .classList.remove("active");

    }

});

</script>