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
    $emp_id = $_POST['emp_id'];
    $data1 = [
        'emp_name' => $_POST['name'],
        'company' => $_POST['company'],
        'emp_mobile' => $_POST['mobile-no'],
        'emp_email' => $_POST['email']
    ];
    $result1 = update_query($link, 'timelive_emp', $data1, "emp_id=$emp_id");
    $data2 = [
        'dept_id' => $_POST['update-department'],
        'supervisor' => $_POST['supervisor-name'],
        'emp_status' => $_POST['work-status'],
        'type_of_hr' => $_POST['type'],
        'group_id' => $_POST['update-group'],
        'ddl_practice' => $_POST['update-practice'],
        'office_location' => $_POST['office-location']
    ];
    $result2 = update_query($link, 'timelive_emp_detail', $data2, "emp_id=$emp_id");

    if (!$result1 || !$result2) {
        $_SESSION['Error'] = "An Error Occured While Updating.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['success'] = "Employee Updated Successfully.";
        header("Location: index.php");
    }
}
?>