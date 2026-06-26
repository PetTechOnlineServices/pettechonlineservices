<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
!hasPermission('users.view')
)
{
die('Access Denied');
}

$sql = "
SELECT
users.*,
roles.role_name
FROM users
LEFT JOIN roles
ON users.role_id = roles.id
ORDER BY users.id DESC
";

$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users Management | PETTECH ONLINE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
/* Main Content Area */

.main-content{
    margin-left:260px;
    padding:25px;
    min-height:100vh;
    background:#f4f7fc;
}

/* Page Header */

.page-header{
    background:#fff;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.page-header h2{
    margin:0;
    font-size:28px;
    font-weight:700;
}

/* Card */

.custom-card{
    background:#fff;
    border:none;
    border-radius:15px;
    box-shadow:0 2px 15px rgba(0,0,0,.08);
    overflow:hidden;
}

/* Card Header */

.custom-card .card-header{
    background:#0d6efd;
    color:#fff;
    padding:18px 20px;
    border:none;
}

.custom-card .card-header h4{
    margin:0;
}

/* Search Box */

.search-box{
    max-width:350px;
}

/* Table */

.table{
    margin-bottom:0;
}

.table thead{
    background:#0d6efd;
    color:#fff;
}

.table thead th{
    border:none;
    padding:15px;
    font-weight:600;
}

.table tbody td{
    padding:15px;
    vertical-align:middle;
}

.table tbody tr{
    transition:.2s;
}

.table tbody tr:hover{
    background:#f8f9fa;
}

/* Status */

.badge-active{
    background:#198754;
    color:#fff;
}

.badge-inactive{
    background:#dc3545;
    color:#fff;
}

/* Action Buttons */

.btn-action{
    margin-right:5px;
    border-radius:8px;
}

/* Mobile */

@media(max-width:991px){

    .main-content{
        margin-left:0;
        padding:15px;
    }

}
</style>
</head>
<body>
<?php include '../admin_sidebar.php'; ?>
<div class="main-content">

    <div class="page-header d-flex justify-content-between align-items-center">

        <h2>
            <i class="fas fa-users"></i>
            Users Management
        </h2>

        <a href="create.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i>
            Add User
        </a>

    </div>

    <div class="custom-card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4>
                Registered Users
            </h4>

            <input
                type="text"
                id="searchInput"
                class="form-control search-box"
                placeholder="Search users...">

        </div>

        <?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success alert-dismissible fade show">

    <?= $_SESSION['success']; ?>

    <button
    type="button"
    class="btn-close"
    data-bs-dismiss="alert"></button>

</div>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>


<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-danger alert-dismissible fade show">

    <?= $_SESSION['error']; ?>

    <button
    type="button"
    class="btn-close"
    data-bs-dismiss="alert"></button>

</div>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

        <div class="table-responsive">

            <table class="table table-hover align-middle" id="usersTable">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="220">Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php while($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            #<?= $row['id']; ?>
                        </td>

                        <td>
                            <?= $row['first_name'].' '.$row['last_name']; ?>
                        </td>

                        <td>
                            <?= $row['username']; ?>
                        </td>

                        <td>
                            <?= $row['email']; ?>
                        </td>

                        <td>
                            <?= $row['role_name']; ?>
                        </td>

                        <td>
                            <?php if($row['status'] == 'Inactive'): ?>
                                <a
                                href="activate.php?id=<?= $row['id']; ?>"
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Activate this user?');">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            <?php if($row['status']=='Active'): ?>
                                <span class="badge bg-success">
                                    Active
                                </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                <?php endif; ?>
                        </td>
                    </td>

                        <td>

                            <a href="view.php?id=<?= $row['id']; ?>"
                               class="btn btn-info btn-sm btn-action">

                               <i class="fas fa-eye"></i>

                            </a>

                            <a href="edit.php?id=<?= $row['id']; ?>"
                               class="btn btn-warning btn-sm btn-action">

                               <i class="fas fa-edit"></i>

                            </a>
                            <a
                            href="delete.php?id=<?= $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm(
                            'Are you sure you want to delete this user?'
                            );">
                            <i class="fas fa-trash"></i>
                        </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>
document
.getElementById("searchInput")
.addEventListener("keyup", function(){

    let value =
    this.value.toLowerCase();

    let rows =
    document.querySelectorAll(
    "#usersTable tbody tr"
    );

    rows.forEach(row => {

        row.style.display =
        row.innerText
        .toLowerCase()
        .includes(value)

        ? ""

        : "none";

    });

});
</script>
</body>
</html>