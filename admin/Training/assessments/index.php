<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

$search = trim($_GET['search'] ?? '');

$where = "";

if($search != ""){

    $search = mysqli_real_escape_string($conn,$search);

    $where = " WHERE
        a.title LIKE '%$search%'
        OR
        c.course_name LIKE '%$search%'
        OR
        a.assessment_type LIKE '%$search%'
    ";
}

/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
*/

$totalAssessments = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessments
"))['total'] ?? 0;

$activeAssessments = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessments
WHERE status='Active'
"))['total'] ?? 0;

$closedAssessments = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessments
WHERE status='Closed'
"))['total'] ?? 0;

$totalResults = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessment_results
"))['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| MAIN QUERY
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn,"
SELECT
a.*,
c.course_name,
c.course_code

FROM assessments a

LEFT JOIN courses c
ON c.id=a.course_id

$where

ORDER BY a.assessment_date DESC,a.id DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Assessments</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
box-sizing:border-box;
}

body{

margin:0;
padding:20px;

font-family:'Segoe UI',sans-serif;

background:#f4f6f9;

}

.container{

max-width:1500px;
margin:auto;

}

.page-title{

display:flex;
justify-content:space-between;
align-items:center;

margin-bottom:25px;

}

.page-title h2{

margin:0;
font-size:28px;

color:#333;

}

.cards{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(240px,1fr));

gap:20px;

margin-bottom:25px;

}

.card{

padding:25px;

border-radius:18px;

color:white;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

.card h2{

margin:0;

font-size:38px;

}

.card p{

margin-top:10px;

font-size:15px;

}

.blue{

background:
linear-gradient(135deg,#0d6efd,#5ea0ff);

}

.green{

background:
linear-gradient(135deg,#198754,#53d18d);

}

.red{

background:
linear-gradient(135deg,#dc3545,#ff7587);

}

.orange{

background:
linear-gradient(135deg,#fd7e14,#ffb463);

}

.white-card{

background:white;

padding:20px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

.header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

}

.header h3{

margin:0;

}

.btn{

padding:10px 18px;

border:none;

border-radius:8px;

text-decoration:none;

display:inline-block;

cursor:pointer;

font-size:14px;

}

.btn-primary{

background:#0d6efd;
color:white;

}

.btn-success{

background:#198754;
color:white;

}

.btn-warning{

background:#ffc107;
color:#222;

}

.btn-danger{

background:#dc3545;
color:white;

}

.btn-info{

background:#0dcaf0;
color:white;

}

.search{

margin-bottom:20px;

}

.search input{

width:100%;

padding:12px;

border:1px solid #ddd;

border-radius:10px;

font-size:15px;

}

.alert{

padding:15px;

border-radius:10px;

margin-bottom:20px;

}

.success{

background:#d1e7dd;

color:#0f5132;

}

.error{

background:#f8d7da;

color:#842029;

}

table{

width:100%;

border-collapse:collapse;

}

table th{

background:#f8f9fa;

padding:14px;

text-align:left;

font-size:14px;

}

table td{

padding:14px;

border-bottom:1px solid #eee;

}

.badge{

padding:6px 12px;

border-radius:20px;

font-size:12px;

font-weight:bold;

}

.active{

background:#d1e7dd;
color:#0f5132;

}

.closed{

background:#f8d7da;
color:#842029;

}

.draft{

background:#fff3cd;
color:#664d03;

}

.action-buttons{

display:flex;
gap:5px;
flex-wrap:wrap;

}

@media(max-width:768px){

.cards{

grid-template-columns:1fr;

}

.header{

flex-direction:column;

align-items:flex-start;

gap:10px;

}

table{

display:block;

overflow-x:auto;

}

}

</style>

</head>

<body>
    <?php include '../../../admin/admin_sidebar.php'; ?>
    <div class="main">
<div class="container">

<div class="page-title">

<h2>

<i class="fas fa-file-signature"></i>

Assessment Management

</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

New Assessment

</a>

</div>

<div class="cards">

<div class="card blue">

<h2><?= $totalAssessments ?></h2>

<p>Total Assessments</p>

</div>

<div class="card green">

<h2><?= $activeAssessments ?></h2>

<p>Active Assessments</p>

</div>

<div class="card red">

<h2><?= $closedAssessments ?></h2>

<p>Closed Assessments</p>

</div>

<div class="card orange">

<h2><?= $totalResults ?></h2>

<p>Results Recorded</p>

</div>

</div>

<?php if(isset($_SESSION['success'])): ?>

<div class="alert success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert error">

<?= $_SESSION['error']; ?>

</div>

<?php unset($_SESSION['error']); endif; ?>

<div class="white-card">

<div class="header">

<h3>

Assessment List

</h3>

</div>

<form method="GET" class="search">

<input

type="text"

name="search"

placeholder="Search assessment title, course or type..."

value="<?= htmlspecialchars($search) ?>">

</form>

<table>

<tr>

<th>#</th>

<th>Assessment</th>

<th>Course</th>

<th>Type</th>

<th>Total Marks</th>

<th>Date</th>

<th>Status</th>

<th>Actions</th>

</tr>
<?php
$no = 1;

if(mysqli_num_rows($query) > 0):

while($row = mysqli_fetch_assoc($query)):
?>

<tr>

    <td><?= $no++ ?></td>

    <td>
        <strong><?= htmlspecialchars($row['title'] ?? '') ?></strong>
    </td>

    <td>
        <?= htmlspecialchars($row['course_name'] ?? '') ?>

        <?php if(!empty($row['course_code'])): ?>
            <br>
            <small style="color:#777;">
                <?= htmlspecialchars($row['course_code']) ?>
            </small>
        <?php endif; ?>
    </td>

    <td>

        <?php

        switch($row['assessment_type']){

            case 'Quiz':
                echo '<span class="badge active">Quiz</span>';
            break;

            case 'Assignment':
                echo '<span class="badge draft">Assignment</span>';
            break;

            case 'CAT':
                echo '<span class="badge active">CAT</span>';
            break;

            case 'Exam':
                echo '<span class="badge closed">Exam</span>';
            break;

            case 'Practical':
                echo '<span class="badge" style="background:#cff4fc;color:#055160;">Practical</span>';
            break;

            default:
                echo htmlspecialchars($row['assessment_type']);
        }

        ?>

    </td>

    <td>

        <?= number_format($row['total_marks'],0) ?>

    </td>

    <td>

        <?php

        if(!empty($row['assessment_date'])){

            echo date("d M Y",strtotime($row['assessment_date']));

        }else{

            echo "-";

        }

        ?>

    </td>

    <td>

        <?php

        if($row['status']=="Active"){

            echo '<span class="badge active">Active</span>';

        }elseif($row['status']=="Closed"){

            echo '<span class="badge closed">Closed</span>';

        }else{

            echo '<span class="badge draft">Draft</span>';

        }

        ?>

    </td>

    <td>

        <div class="action-buttons">

            <a href="view.php?id=<?= $row['id'] ?>"
               class="btn btn-info"
               title="View">

               <i class="fas fa-eye"></i>

            </a>

            <a href="edit.php?id=<?= $row['id'] ?>"
               class="btn btn-warning"
               title="Edit">

               <i class="fas fa-edit"></i>

            </a>

            <a href="marking.php?id=<?= $row['id'] ?>"
               class="btn btn-success"
               title="Enter Marks">

               <i class="fas fa-marker"></i>

            </a>

            <a href="delete.php?id=<?= $row['id'] ?>"
               class="btn btn-danger"
               onclick="return confirm('Delete this assessment?');"
               title="Delete">

               <i class="fas fa-trash"></i>

            </a>

        </div>

    </td>

</tr>

<?php
endwhile;

else:
?>

<tr>

<td colspan="8" style="text-align:center;padding:40px;">

<i class="fas fa-folder-open"
style="font-size:50px;color:#bbb;"></i>

<br><br>

No assessment records found.

<br><br>

<a href="create.php" class="btn btn-primary">

<i class="fas fa-plus"></i>

Create First Assessment

</a>

</td>

</tr>

<?php endif; ?>

</table>

</div>

</div>

</body>

</html>