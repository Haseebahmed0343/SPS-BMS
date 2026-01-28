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
        'count_writing' => $_POST['writing'],
        'count_listening' => $_POST['listening'],
        'count_Speaking' => $_POST['speaking'],
        'comments' => $_POST['comments'],
        'emp_id' => $_SESSION['user_id'],
        'ed_id' => $_SESSION['new_employee_id']
    ];
    $result = insert_query($link, 'timelive_emp_communication_skills', $data);
    if (!$result) {
        $_SESSION['Error'] = "An Error Occured While Submitting.";
        header("Location: employee-details.php");
        exit;
    } else {
        $_SESSION['success'] = "Communication Skills Added Successfully.";
        header("Location: employee-details.php");
    }
}
?>