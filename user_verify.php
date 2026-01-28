<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include './includes/db_connection.php';
    if (!$link) {
        error_log("Database connection failed: " . mysqli_connect_error());
        $_SESSION['login_error'] = "A server error occurred. Please try again later.";
        header("Location: index.php");
        exit;
    }
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both username and password.";
        header("Location: index.php");
        exit;
    }

    $sql1 = "SELECT user_id, user_name, user_password, emp_id, role_id, status FROM ums_users WHERE user_name = '$username'";

    $result = mysqli_query($link, $sql1);
    if (!$result) {
        error_log("Login query error: " . mysqli_error($link));
        $_SESSION['login_error'] = "An unexpected error occurred. Please try again.";
        header("Location: index.php");
        exit;
    }

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['user_password']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['role_id'] = $row['role_id'];

            $sql2 = "SELECT emp_id, emp_name FROM timelive_emp WHERE emp_id = {$_SESSION['emp_id']}";
            $result2 = mysqli_query($link, $sql2);
            if (mysqli_num_rows($result2) === 1) {
                $row2 = mysqli_fetch_assoc($result2);
                $_SESSION['emp_name'] = $row2['emp_name'];
            }
            $sql3 = "SELECT role_id, role_name FROM ums_roles WHERE role_id = {$_SESSION['role_id']}";

            $result3 = mysqli_query($link, $sql3);
            if (mysqli_num_rows($result3) === 1) {
                $row3 = mysqli_fetch_assoc($result3);
                $_SESSION['role_name'] = $row3['role_name'];
            }

            $sql4 = "SELECT emp_picture FROM timelive_emp_detail WHERE emp_id = {$_SESSION['emp_id']}";

            $result4 = mysqli_query($link, $sql4);
            if (mysqli_num_rows($result4) === 1) {
                $row4 = mysqli_fetch_assoc($result4);
                $_SESSION['emp_picture'] = $row4['emp_picture'];
            }

            header("Location: modules/index.php");
            exit;
        } else {
            $_SESSION['login_error'] = "Incorrect username or password.";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['login_error'] = "Incorrect username or password.";
        header("Location: index.php");

    }

    mysqli_close($link);
}
?>


