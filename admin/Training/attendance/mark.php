<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$message = '';

/*
|--------------------------------------------------------------------------
| SAVE ATTENDANCE
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_attendance'])){

    $schedule_id = (int)$_POST['schedule_id'];
    $attendance_date = $_POST['attendance_date'];

    if(isset($_POST['status'])){

        foreach($_POST['status'] as $trainee_id => $status){

            $remarks = mysqli_real_escape_string(
                $conn,
                $_POST['remarks'][$trainee_id] ?? ''
            );

            $check = mysqli_query($conn,"
            SELECT id
            FROM attendance
            WHERE schedule_id='$schedule_id'
            AND trainee_id='$trainee_id'
            AND attendance_date='$attendance_date'
            ");

            if(mysqli_num_rows($check)==0){

                mysqli_query($conn,"
                INSERT INTO attendance(
                    schedule_id,
                    trainee_id,
                    attendance_date,
                    status,
                    remarks
                )
                VALUES(
                    '$schedule_id',
                    '$trainee_id',
                    '$attendance_date',
                    '$status',
                    '$remarks'
                )
                ");
            }
        }

        $_SESSION['success'] =
        "Attendance recorded successfully.";

        header("Location:index.php");
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LOAD SCHEDULES
|--------------------------------------------------------------------------
*/

$schedules = mysqli_query($conn,"
SELECT
s.id,
s.training_date,
c.course_name
FROM schedules s
LEFT JOIN courses c
ON c.id=s.course_id
ORDER BY s.training_date DESC
");

$selected_schedule = $_GET['schedule_id'] ?? '';

$trainees = null;

if($selected_schedule){

    $selected_schedule = (int)$selected_schedule;

    $trainees = mysqli_query($conn,"
    SELECT
    t.*
    FROM enrollments e

    LEFT JOIN trainees t
    ON t.id=e.trainee_id

    LEFT JOIN schedules s
    ON s.course_id=e.course_id

    WHERE s.id='$selected_schedule'

    ORDER BY t.full_name ASC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Mark Attendance</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:1400px;
margin:auto;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
margin-bottom:20px;
}

.page-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.form-group{
margin-bottom:20px;
}

label{
display:block;
margin-bottom:8px;
font-weight:600;
}

select,
input[type=date],
textarea{
width:100%;
padding:10px;
border:1px solid #ddd;
border-radius:8px;
box-sizing:border-box;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#f8f9fa;
padding:12px;
text-align:left;
}

table td{
padding:12px;
border-bottom:1px solid #eee;
}

.btn{
padding:10px 18px;
border:none;
border-radius:8px;
cursor:pointer;
text-decoration:none;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-success{
background:#198754;
color:white;
}

.btn-secondary{
background:#6c757d;
color:white;
}

.badge{
padding:5px 10px;
border-radius:20px;
font-size:12px;
}

@media(max-width:768px){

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

<div class="page-header">

<h2>
<i class="fas fa-check-circle"></i>
Mark Attendance
</h2>

<a href="index.php"
class="btn btn-secondary">
Back
</a>

</div>

<!-- SELECT SCHEDULE -->

<div class="card">

<form method="GET">

<div class="form-group">

<label>Select Training Schedule</label>

<select
name="schedule_id"
required
onchange="this.form.submit()">

<option value="">
Choose Schedule
</option>

<?php while($schedule=mysqli_fetch_assoc($schedules)): ?>

<option
value="<?= $schedule['id'] ?>"
<?= ($selected_schedule==$schedule['id'])?'selected':'' ?>>

<?= htmlspecialchars($schedule['course_name']) ?>
 -
<?= date(
'd M Y',
strtotime($schedule['training_date'])
) ?>

</option>

<?php endwhile; ?>

</select>

</div>

</form>

</div>

<?php if($trainees && mysqli_num_rows($trainees)>0): ?>

<div class="card">

<form method="POST">

<input
type="hidden"
name="schedule_id"
value="<?= $selected_schedule ?>">

<div class="form-group">

<label>Attendance Date</label>

<input
type="date"
name="attendance_date"
value="<?= date('Y-m-d') ?>"
required>

</div>

<table>

<tr>
<th>#</th>
<th>Trainee</th>
<th>Status</th>
<th>Remarks</th>
</tr>

<?php
$n=1;

while($row=mysqli_fetch_assoc($trainees)):
?>

<tr>

<td><?= $n++ ?></td>

<td>

<strong>
<?= htmlspecialchars($row['full_name']) ?>
</strong>

<br>

<?= htmlspecialchars($row['trainee_no']) ?>

</td>

<td>

<select
name="status[<?= $row['id'] ?>]">

<option value="Present">
Present
</option>

<option value="Absent">
Absent
</option>

<option value="Late">
Late
</option>

</select>

</td>

<td>

<textarea
name="remarks[<?= $row['id'] ?>]"
rows="2"></textarea>

</td>

</tr>

<?php endwhile; ?>

</table>

<br>

<button
type="submit"
name="save_attendance"
class="btn btn-success">

<i class="fas fa-save"></i>
Save Attendance

</button>

</form>

</div>

<?php elseif($selected_schedule): ?>

<div class="card">

<p>
No enrolled trainees found for this schedule.
</p>

</div>

<?php endif; ?>

</div>

</div>

</body>
</html>