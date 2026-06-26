<?php

function hasPermission($permission)
{
    global $conn;

    if(!isset($_SESSION['user_id']))
    {
        return false;
    }

    // Admin gets everything
    if(
        isset($_SESSION['role_name']) &&
        $_SESSION['role_name'] === 'Admin'
    )
    {
        return true;
    }

    $user_id = $_SESSION['user_id'];

    $sql = "
    SELECT p.permission_key

    FROM users u

    INNER JOIN role_permissions rp
        ON u.role_id = rp.role_id

    INNER JOIN permissions p
        ON rp.permission_id = p.id

    WHERE u.id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    while($row = $result->fetch_assoc())
    {
        if($row['permission_key'] === $permission)
        {
            return true;
        }
    }

    return false;
}