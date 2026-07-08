<?php

require_once __DIR__ . '/../includes/config.php';

$userName = $_SESSION['full_name'] ?? 'Administrator';
$userRole = $_SESSION['role_name'] ?? 'Admin';

?>

<style>

.topbar{

margin-left:260px;

height:70px;

background:white;

display:flex;

justify-content:space-between;

align-items:center;

padding:0 25px;

box-shadow:0 2px 15px rgba(0,0,0,.08);

position:sticky;

top:0;

z-index:999;

}

.left-section{

display:flex;

align-items:center;

gap:15px;

}

.sidebar-toggle{

display:none;

}

.page-title{

font-size:24px;

font-weight:600;

color:#111827;

}

.search-box{

position:relative;

}

.search-box input{

width:320px;

padding:10px 40px;

border:none;

background:#f3f4f6;

border-radius:30px;

outline:none;

}

.search-box i{

position:absolute;

left:15px;

top:12px;

color:#6b7280;

}

.right-section{

display:flex;

align-items:center;

gap:20px;

}

.icon-box{

position:relative;

font-size:20px;

cursor:pointer;

color:#374151;

}

.badge-count{

position:absolute;

top:-5px;

right:-8px;

background:red;

color:white;

font-size:11px;

padding:2px 6px;

border-radius:50%;

}

.datetime{

font-size:14px;

font-weight:600;

color:#6b7280;

}

.user{

display:flex;

align-items:center;

gap:10px;

cursor:pointer;

position:relative;

}

.avatar{

width:45px;

height:45px;

border-radius:50%;

background:#0d6efd;

color:white;

display:flex;

justify-content:center;

align-items:center;

font-size:20px;

font-weight:bold;

}

.user-info{

line-height:18px;

}

.user-info h6{

margin:0;

}

.user-info small{

color:#6b7280;

}

.dropdown-menu-custom{

position:absolute;

right:0;

top:60px;

background:white;

width:220px;

border-radius:12px;

box-shadow:0 10px 25px rgba(0,0,0,.1);

display:none;

overflow:hidden;

}

.dropdown-menu-custom a{

display:block;

padding:12px 20px;

text-decoration:none;

color:#333;

transition:.3s;

}

.dropdown-menu-custom a:hover{

background:#f3f4f6;

padding-left:28px;

}

@media(max-width:991px){

.topbar{

margin-left:0;

padding:15px;

}

.sidebar-toggle{

display:block;

}

.search-box{

display:none;

}

.page-title{

font-size:20px;

}

.datetime{

display:none;

}

}

</style>

<div class="topbar">

<div class="left-section">

<button

class="btn btn-primary sidebar-toggle"

onclick="toggleSidebar()">

<i class="fas fa-bars"></i>

</button>

<div class="page-title">

<?= ucfirst(basename(dirname($_SERVER['PHP_SELF']))); ?>

</div>

</div>

<div class="search-box">

<input

type="text"

placeholder="Search anything...">

<i class="fas fa-search"></i>

</div>

<div class="right-section">

<div class="datetime" id="clock">

</div>

<div class="icon-box">

<i class="fas fa-bell"></i>

<span class="badge-count">3</span>

</div>

<div class="icon-box">

<i class="fas fa-envelope"></i>

<span class="badge-count">5</span>

</div>

<div

class="user"

onclick="toggleUserMenu()">

<div class="avatar">

<?= strtoupper(substr($userName,0,1)); ?>

</div>

<div class="user-info">

<h6><?= $userName ?></h6>

<small><?= $userRole ?></small>

</div>

<div class="dropdown-menu-custom"

id="userMenu">

<a href="<?= BASE_URL ?>admin/settings/profile.php">

<i class="fas fa-user"></i>

My Profile

</a>

<a href="<?= BASE_URL ?>admin/settings/profile.php">

<i class="fas fa-cog"></i>

Settings

</a>

<a href="<?= BASE_URL ?>auth/logout.php">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

</div>

</div>

</div>

<script>

function toggleUserMenu(){

let menu=document.getElementById("userMenu");

menu.style.display=

menu.style.display==="block"

?

"none"

:

"block";

}

window.onclick=function(e){

if(!e.target.closest(".user")){

let menu=document.getElementById("userMenu");

if(menu){

menu.style.display="none";

}

}

}

function updateClock(){

let now=new Date();

document.getElementById("clock").innerHTML=

now.toLocaleDateString()+" | "+now.toLocaleTimeString();

}

setInterval(updateClock,1000);

updateClock();

</script>