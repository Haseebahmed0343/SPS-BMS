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
    $targetDir = $root_path . "./assets/uploaded_files/employ-management/emp_documents/";
    $emp_doc = upload_file('document', $targetDir);

    if ($emp_doc === false) {
        $_SESSION['attach_error'] = "File upload failed. Please make sure it's a PDF or image (JPEG, PNG, WEBP) under 8MB.";
        header("Location: employee-details.php");
    } else {
        $data = [
            'doc_title' => $_POST['title'],
            'doc_attachment' => $emp_doc,
            'emp_id' => $_SESSION['new_employee_id']
        ];

        $result = insert_query($link, 'timelive_emp_docs', $data);

        if (!$result) {
            $_SESSION['Error'] = "An Error Occured While Submitting.";
            header("Location: employee-details.php");
            exit;
        } else {
            $_SESSION['success'] = "Document Submitted Successfully.";
            header("Location: employee-details.php");
        }
    }

}
?>