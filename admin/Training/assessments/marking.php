<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$assessment_id=(int)$_GET['id'];

/* Assessment */

$assessment=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT
a.*,
c.course_name

FROM assessments a

LEFT JOIN courses c
ON c.id=a.course_id

WHERE a.id='$assessment_id'
"));

if(!$assessment){
    die("Assessment not found.");
}

/* Save Marks */

if(isset($_POST['save'])){

    foreach($_POST['marks'] as $trainee_id=>$mark){

        $trainee_id=(int)$trainee_id;

        $mark=(float)$mark;

        $remarks=mysqli_real_escape_string(
            $conn,
            $_POST['remarks'][$trainee_id]
        );

        $exists=mysqli_query($conn,"
        SELECT id
        FROM assessment_results
        WHERE assessment_id='$assessment_id'
        AND trainee_id='$trainee_id'
        ");

        if(mysqli_num_rows($exists)>0){

            mysqli_query($conn,"
            UPDATE assessment_results

            SET

            marks_obtained='$mark',

            remarks='$remarks'

            WHERE

            assessment_id='$assessment_id'

            AND trainee_id='$trainee_id'
            ");

        }else{

            mysqli_query($conn,"
            INSERT INTO assessment_results(

            assessment_id,
            trainee_id,
            marks_obtained,
            remarks

            )

            VALUES(

            '$assessment_id',
            '$trainee_id',
            '$mark',
            '$remarks'

            )
            ");

        }

    }

    $_SESSION['success']="Marks saved successfully.";

    header("Location:view.php?id=".$assessment_id);
    exit;

}

/* Load Trainees */

$trainees=mysqli_query($conn,"
SELECT

t.id,
t.trainee_no,
t.full_name,

r.marks_obtained,
r.remarks

FROM enrollments e

LEFT JOIN trainees t
ON t.id=e.trainee_id

LEFT JOIN assessment_results r

ON r.trainee_id=t.id

AND r.assessment_id='$assessment_id'

WHERE e.course_id='".$assessment['course_id']."'

ORDER BY t.full_name
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Assessment Marking</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{

background:#f4f6f9;
font-family:Segoe UI;

}

.container{

max-width:1300px;
margin:auto;

}

.card{

background:white;
padding:25px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);

}

table{

width:100%;
border-collapse:collapse;

}

th{

background:#f8f9fa;
padding:12px;

}

td{

padding:12px;
border-bottom:1px solid #eee;

}

input{

width:100%;
padding:8px;
border:1px solid #ddd;
border-radius:6px;

}

button{

padding:12px 20px;
background:#198754;
color:white;
border:none;
border-radius:8px;
cursor:pointer;

}

.info{

background:#e7f1ff;
padding:20px;
border-radius:10px;
margin-bottom:20px;

}

</style>

</head>

<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="container">

<h2>

<i class="fas fa-marker"></i>

Assessment Marking

</h2>

<div class="info">

<strong>Assessment:</strong>

<?= htmlspecialchars($assessment['title']) ?>

<br><br>

<strong>Course:</strong>

<?= htmlspecialchars($assessment['course_name']) ?>

<br><br>

<strong>Total Marks:</strong>

<?= $assessment['total_marks'] ?>

</div>

<div class="card">

<form method="POST">

<table>

<tr>

<th>#</th>

<th>Trainee No</th>

<th>Name</th>

<th>Marks</th>

<th>Remarks</th>

</tr>

<?php

$n=1;

while($row=mysqli_fetch_assoc($trainees)):

?>

<tr>

<td><?= $n++ ?></td>

<td><?= htmlspecialchars($row['trainee_no']) ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td>

<input

type="number"

step="0.01"

max="<?= $assessment['total_marks'] ?>"

min="0"

name="marks[<?= $row['id'] ?>]"

value="<?= $row['marks_obtained'] ?>"

>

</td>

<td>

<input

type="text"

name="remarks[<?= $row['id'] ?>]"

value="<?= htmlspecialchars($row['remarks'] ?? '') ?>"

>

</td>

</tr>

<?php endwhile; ?>

</table>

<br>

<button type="submit" name="save">

<i class="fas fa-save"></i>

Save Marks

</button>

<a href="view.php?id=<?= $assessment_id ?>"
style="margin-left:15px;">

Back

</a>

</form>

</div>

</div>

</body>

</html>