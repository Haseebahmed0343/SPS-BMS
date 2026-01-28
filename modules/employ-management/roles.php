<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include $root_path . './includes/db_connection.php';
    include $root_path . './includes/helper-functions.php';

    if (!$link) {
        error_log("Database connection failed: " . mysqli_connect_error());
        header("Location: employee-details.php");
        exit;
    }


$data1 = [
    'emp_id' => $_SESSION['new_employee_id'],
    'department_id' => $_POST['role-department'],
    'group_id' => $_POST['role-group'],
    'practice_id' => $_POST['role-practice'],
    'emp_role_name' => $_POST['role']
];

$result1 = insert_query($link, 'tbl_emp_roles', $data1);

$emp_role_id = mysqli_insert_id($link);

$data2 = [
    'role_id' => $emp_role_id,
    'level_name' => $_POST['level']
];
$result2 = insert_query($link, 'tbl_emp_roles_level', $data2);

if (!$result1 || !$result2) {
        $_SESSION['Error'] = "An Error Occured While Submitting.";
        header("Location: employee-details.php");
        exit;
    } else {
        $_SESSION['success'] = "Role Added Successfully.";
        header("Location: employee-details.php");
    }

}
?>