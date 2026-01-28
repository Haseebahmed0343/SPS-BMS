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

    $emp_total_employment = $_POST['total-employment'] ?? '';
    $emp_cnic = $_POST['cnic'] ?? '';
    $emp_parent_name = $_POST['parent-name'] ?? '';
    $emp_parent_contact = $_POST['parent-contact'] ?? '';
    $emp_parent_address = $_POST['parent-address'] ?? '';
    $emp_university = $_POST['university'] ?? '';
    $emp_field_of_study = $_POST['field-of-study'] ?? '';
    $emp_passing_year = $_POST['passing-year'] ?? '';
    $emp_course = $_POST['course'] ?? '';
    $emp_gpa = $_POST['gpa'] ?? '';
    $emp_supervisor_name = $_POST['supervisor-name'] ?? '';

    $targetDir = $root_path . "./assets/uploaded_files/employ-management/";
    $emp_picture = upload_file('employee-picture', $targetDir);
    $emp_resume = upload_file('resume', $targetDir);

    if ($emp_picture === false) {
        $_SESSION['picture_error'] = "Picture upload failed. Please make sure image (JPEG, PNG, WEBP) under 8MB.";
        header("Location: employee-details.php");
    } elseif ($emp_resume === false) {
        $_SESSION['resume_error'] = "File upload failed. Please make sure it's a PDF under 8MB.";
        header("Location: employee-details.php");
    } else {
        $data = [
            'emp_name' => $_POST['name'],
            'emp_email' => $_POST['email'],
            'emp_mobile' => $_POST['mobile-no'],
            'emp_gender' => $_POST['gender'],
            'company' => $_POST['company'],
            'sps_corporate' => $_POST['sps-corporate'],
            'personal_email' => $_POST['personal-email']
        ];
        $result1 = insert_query($link, 'timelive_emp', $data);

        $_SESSION['new_employee_id'] = mysqli_insert_id($link);

        $data2 = [
            'emp_id' => $_SESSION['new_employee_id'],
            'dept_id' => $_POST['emp-det-department'],
            'group_id' => $_POST['emp-det-group'],
            'ddl_practice' => $_POST['emp-det-practice'],
            'emp_address' => $_POST['residential-address'],
            'dob' => $_POST['date-of-birth'],
            'job_title' => $_POST['job-title'],
            'emp_status' => $_POST['work-status'],
            'level' => $_POST['level'],
            'business_area' => $_POST['business-area'],
            'linkedin_url' => $_POST['linkedin-url'],
            'mobile_no' => $_POST['mobile-no'],
            'home_no' => $_POST['home-no'],
            'emergency_no' => $_POST['emergency-no'],
            'emp_location' => $_POST['location'],
            'office_location' => $_POST['office-location'],
            'hire_source' => $_POST['hire-source'],
            'emp_picture' => $emp_picture,
            'edu_level' => $_POST['education-level'],
            'field_studies' => $_POST['Field-of-studies'],
            'type_of_hr' => $_POST['type'],
            'supervisor' => $_POST['supervisor-name'],
            'resume_file' => $emp_resume
        ];
        $result2 = insert_query($link, 'timelive_emp_detail', $data2);

        if (!$result1 || !$result2) {
            $_SESSION['Error'] = "An Error Occured While Submitting.";
            header("Location: employee-details.php");
            exit;
        } else {
            $_SESSION['success'] = "Form Submitted Successfully.";
            header("Location: employee-details.php");
        }

    }

}
?>