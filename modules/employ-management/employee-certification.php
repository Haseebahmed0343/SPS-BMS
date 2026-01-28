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
        'vnd_id' => $_POST['vendor'],
        'department_id' => $_POST['cert-department'],
        'ddl_group_id' => $_POST['cert-group'],
        'ddl_practice_id' => $_POST['cert-practice'],
        'cert_title' => $_POST['cert-title'],
        'ddl_product_id' => $_POST['product'],
        'cert_url' => $_POST['cert-url'],
        'cert_code' => $_POST['cert-code'],
        'completed_on' => $_POST['completed-on'],
        'cert_type' => $_POST['cert-type']
    ];
    $result = insert_query($link, 'timelive_emp_certs', $data);
    if (!$result) {
        $_SESSION['Error'] = "An Error Occured While Submitting.";
        header("Location: employee-details.php");
        exit;
    } else {
        $_SESSION['success'] = "Employee Certification Added Successfully.";
        header("Location: employee-details.php");
    }
}
?>