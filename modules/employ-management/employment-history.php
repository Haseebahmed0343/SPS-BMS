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

    $data = [
        'emp_id' => $_SESSION['new_employee_id'],
        'department_id' => $_POST['employment_history_department'],
        'group_id' => $_POST['employment_history_group'],
        'practice_id' => $_POST['employment_history_practice'],
        'role_id' => $_POST['role'],
        'job_title' => $_POST['job-title'],
        'functional_role' => $_POST['function-level'],
        'corporate_role' => $_POST['corporate-role'],
        'hire_date' => $_POST['hire-date'],
    ];
    $result = insert_query($link, 'employment_history', $data);
    if (!$result) {
        $_SESSION['Error'] = "An Error Occured While Submitting.";
        header("Location: employee-details.php");
        exit;
    } else {
        $_SESSION['success'] = "Employment History Submitted Successfully.";
        header("Location: employee-details.php");
    }
}
?>