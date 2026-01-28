<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
$page_title = 'Employee Details | SPS - BMS';
$current_tab = 'hr';
include $root_path . 'includes/header.php';
include $root_path . 'includes/db_connection.php';
include $root_path . 'includes/helper-functions.php';
?>

<?php
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
    echo '<span>' . htmlspecialchars($_SESSION['success']) . '</span>';
    echo ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    unset($_SESSION['success']);
}
?>

<div class="d-flex justify-content-between">
    <h3><i class="bi bi-bar-chart-steps"></i> Employee Detail</h3>
    <a href="<?= $app_path ?>modules/employ-management/index.php">
        <button type="button" class="btn btn-light bg-gradient waves-effect waves-light me-5">Back</button>
    </a>
</div>

<main class="row mt-2 ms-2 ">
    <!-- left div -->
    <div class="col-4">
        <div class="w-75">
            <form action="employee-form.php" method="POST" class="mb-5" enctype="multipart/form-data">
                <h5 class="mb-3">Employee:</h5>
                <div class="mb-2">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>
                <label for="type">Type</label>
                <select class="form-select mb-2" id="type" name="type">
                    <option selected>Select</option>
                    <option>Employee</option>
                    <option>Contractor</option>
                    <option>Service Provider</option>
                </select>
                <label for="work-status">Work Status</label>
                <select class="form-select mb-2" id="work-status" name="work-status">
                    <option selected>Select</option>
                    <option>Full Time</option>
                    <option>Part Time</option>
                    <option>As needed</option>
                </select>

                <div>
                    <label for="email" class="form-label">Email</label>
                    <div class="form-icon mb-2">
                        <input type="email" class="form-control form-control-icon" id="email"
                            placeholder="example@gmail.com" name="email">
                        <i class="ri-mail-unread-line"></i>
                    </div>
                </div>
                <div>
                    <label for="personal-email" class="form-label">Personal Email</label>
                    <div class="form-icon mb-2">
                        <input type="email" class="form-control form-control-icon" id="personal-email"
                            placeholder="example@gmail.com" name="personal-email">
                        <i class="ri-mail-unread-line"></i>
                    </div>
                </div>
                <label for="gender">Gender</label>
                <select class="form-select mb-2" id="gender" name="gender">
                    <option selected>Male</option>
                    <option value="0">Male</option>
                    <option value="1">Female</option>
                </select>
                <div class="mb-2">
                    <label for="date-of-birth" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="date-of-birth" name="date-of-birth">
                </div>
                <div class="mb-2">
                    <label for="residential-address" class="form-label">Residential Address</label>
                    <textarea class="form-control" id="residential-address" rows="2" name="residential-address">
                    </textarea>
                </div>
                <label for="job-title">Job Title</label>
                <select class="form-select mb-2" id="job-title" name="job-title">
                    <option selected>Select Job Title</option>
                    <option value="1">Frontend Developer</option>
                    <option value="2">Backend Developer</option>
                    <option value="3">Intern</option>
                </select>
                <label for="level">Level</label>
                <select class="form-select mb-2" id="level" name="level">
                    <option selected>Select Level</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <div class="mb-2">
                    <label for="business-area" class="form-label">Business Area</label>
                    <input type="text" class="form-control" id="business-area" name="business-area">
                </div>
                <div class="mb-2">
                    <label for="linkedin-url" class="form-label">LinkedIn Url</label>
                    <input type="text" class="form-control" placeholder="https://example.com" id="linkedin-url"
                        name="linkedin-url">
                </div>
                <div class="mb-2">
                    <label for="mobile-no" class="form-label">Mobile No</label>
                    <input type="tel" class="form-control" id="mobile-no" name="mobile-no">
                </div>
                <div class="mb-2">
                    <label for="emergency-no" class="form-label">Emergency No</label>
                    <input type="tel" class="form-control" id="emergency-no" name="emergency-no">
                </div>
                <div class="mb-2">
                    <label for="home-no" class="form-label">Home No</label>
                    <input type="tel" class="form-control" id="home-no" name="home-no">
                </div>
                <label for="location">Location</label>
                <select class="form-select mb-2" id="location" name="location">
                    <option selected>Select Location</option>
                    <option>PK</option>
                    <option>US</option>
                </select>
                <label for="office-location">Office Location</label>
                <select class="form-select mb-2" id="office-location" name="office-location">
                    <option selected>Select Office Location</option>
                    <option>PK</option>
                    <option>US</option>
                </select>

                <?php
                $sql = "SELECT department_id, department_name FROM tbl_department";
                $departments = fetch_query($link, $sql);
                ?>
                <label for="department">Department</label>
                <select class="form-select mb-2" id="emp-det-department" name="emp-det-department">
                    <option selected>Select Department</option>
                    <?php foreach ($departments as $row): ?>
                        <option value="<?= $row['department_id']; ?>">
                            <?= htmlspecialchars($row['department_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="group">Group</label>
                <select class="form-select mb-2" id="emp-det-group" name="emp-det-group">
                    <option selected>Select Group</option>
                </select>
                <label for="practice">Practice</label>
                <select class="form-select mb-2" id="emp-det-practice" name="emp-det-practice">
                    <option selected>Select Practice</option>
                </select>
                <div class="mb-2">
                    <label for="total-employment" class="form-label">Total Employment</label>
                    <input type="text" class="form-control" id="total-employment" name="total-employment">
                </div>
                <label for="hire-source">Hire Source</label>
                <select class="form-select mb-2" id="hire-source" name="hire-source">
                    <option selected>Select Hire Source</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <?php
                if (isset($_SESSION['picture_error'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                    echo '<span>' . htmlspecialchars($_SESSION['picture_error']) . '</span>';
                    echo ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
                    unset($_SESSION['picture_error']);
                }
                ?>
                <div class="mb-2">
                    <label for="employee-picture" class="form-label">Employee Picture</label>
                    <input class="form-control" type="file" id="employee-picture" name="employee-picture">
                </div>
                <label for="company">Company</label>
                <select class="form-select mb-2" id="company" name="company">
                    <option selected>Select Company</option>
                    <option>SPS</option>
                    <option>Evoionos Technologies</option>
                </select>
                <label for="education-level">Education Level</label>
                <select class="form-select mb-2" id="education-level" name="education-level">
                    <option selected>Select Education Level</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <label for="Field-of-studies">Field of Studies</label>
                <select class="form-select mb-2" id="Field-of-studies" name="Field-of-studies">
                    <option selected>Select Field of Studies</option>
                    <option value="1">One</option>
                    <option value="2">Two</option>
                    <option value="3">Three</option>
                </select>
                <h5 class="mb-3 mt-5">Guardian/Parent Information:</h5>
                <div class="mb-2">
                    <label for="cnic" class="form-label">Employee CNIC</label>
                    <input type="text" class="form-control" placeholder="61101-6707701-1" id="cnic" name="cnic">
                </div>
                <div class="mb-2">
                    <label for="parent-name" class="form-label">Parent / Guardian Name</label>
                    <input type="text" class="form-control" id="parent-name" name="parent-name">
                </div>
                <div class="mb-2">
                    <label for="parent-contact" class="form-label">Parent / Guardian Contact</label>
                    <input type="text" class="form-control" id="parent-contact" name="parent-contact">
                </div>
                <div class="mb-2">
                    <label for="parent-address" class="form-label">Parent / Guardian Address</label>
                    <input type="text" class="form-control" id="parent-address" name="parent-address">
                </div>
                <h5 class="mb-3 mt-5">Employee Education:</h5>
                <div class="mb-2">
                    <label for="university" class="form-label">University</label>
                    <input type="text" class="form-control" id="university" name="university">
                </div>
                <div class="mb-2">
                    <label for="field-of-study" class="form-label">Field of Study</label>
                    <input type="text" class="form-control" id="field-of-study" name="field-of-study">
                </div>
                <div class="mb-2">
                    <label for="passing-year" class="form-label">Passing Year</label>
                    <input type="text" class="form-control" id="passing-year" name="passing-year">
                </div>
                <div class="mb-2">
                    <label for="course" class="form-label">Course</label>
                    <input type="text" class="form-control" id="course" name="course">
                </div>
                <div class="mb-2">
                    <label for="gpa" class="form-label">Grade / GPA</label>
                    <input type="text" class="form-control" id="gpa" name="gpa">
                </div>
                <h5 class="mb-3 mt-5">Supervisor:</h5>
                <label for="supervisor-name">Name</label>
                <select class="form-select mb-2" id="supervisor-name" name="supervisor-name">
                    <option selected>Select Supervisor</option>
                    <option>Sofia Naz</option>
                    <option>Hash Malik</option>
                    <option>Adnan Rasheed</option>
                </select>
                <label for="supervisor-email">Email</label>

                <?php
                if (isset($_SESSION['resume_error'])) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                    echo '<span>' . htmlspecialchars($_SESSION['resume_error']) . '</span>';
                    echo ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
                    unset($_SESSION['resume_error']);
                }
                ?>
                <div class="mb-2">
                    <label for="resume" class="form-label">Upload Resume</label>
                    <input class="form-control" type="file" id="resume" name="resume">
                </div>
                <div class="form-check form-check-right mb-2">
                    <input class="form-check-input" type="checkbox" name="sps-corporate" id="sps-corporate" value="1">
                    <label class="form-check-label" for="sps-corporate">
                        Sps Corporate
                    </label>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
        <h5 class="mb-3">Learning and Development:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Sr</th>
                        <th scope="col">Course Name</th>
                        <th scope="col">Training Taken</th>
                        <th scope="col">Test Taken</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Implement new UX</td>
                        <td><span class="badge badge-soft-success">Yes</span></td>
                        <td><span class="badge badge-soft-success">Yes</span></td>
                        <td>
                            <div class="dropdown">
                                <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="ri-more-2-fill"></i>
                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="#">View</a></li>
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between">
            <h5 class="mb-3">Attachments:</h5>
            <a href="#" data-bs-toggle="modal" data-bs-target="#attachments">Add New</a>
            <div class="modal fade" id="attachments" tabindex="-1" aria-labelledby="attachments" aria-modal="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="attachments">Manage Documents</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="employee-documents.php" method="POST" enctype="multipart/form-data">
                                <div class="w-75">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control mb-2" id="title" name="title">

                                    <label for="title" class="form-label">Upload The Document</label>
                                    <input class="form-control" id="document" type="file" name="document">
                                </div>
                                <div class="hstack gap-2 justify-content-end mt-5">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        if (isset($_SESSION['attach_error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo '<span>' . htmlspecialchars($_SESSION['attach_error']) . '</span>';
            echo ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            unset($_SESSION['attach_error']);
        }
        ?>
        <div class="overflow-auto table-height">
            <?php
            $sql2 = "SELECT doc_title, doc_attachment FROM timelive_emp_docs";
            $docs = fetch_query($link, $sql2);
            ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Sr</th>
                        <th scope="col">title</th>
                        <th scope="col">File Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sr = 0;
                    foreach ($docs as $row):
                        $sr++;
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($sr) ?></th>
                            <td><?= htmlspecialchars($row['doc_title']) ?></td>
                            <td><?= htmlspecialchars(basename($row['doc_attachment'])) ?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a class="dropdown-item" href="#">View</a></li>
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-5">
            <h5 class="mb-3">Communication Skills:</h5>
            <a href="#" data-bs-toggle="modal" data-bs-target="#communication-skills">Add New</a>
            <div class="modal fade" id="communication-skills" tabindex="-1" aria-labelledby="communication-skills"
                aria-modal="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="communication-skills">Add Communication Skills</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="employee-communication-skills.php" method="POST">
                                <div class="w-75">
                                    <label for="writing">Writing:</label>
                                    <select class="form-select mb-2" id="writing" name="writing">
                                        <option selected>Select Writing</option>
                                        <option>Technical Documentation</option>
                                        <option>Report Writing</option>
                                        <option>Business Correspondence</option>
                                        <option>Creative Writing</option>
                                        <option>Copywriting</option>
                                    </select>

                                    <label for="listening">Listening:</label>
                                    <select class="form-select mb-2" id="listening" name="listening">
                                        <option selected>Select Listening</option>
                                        <option>Active Listening</option>
                                        <option>Empathetic Listening</option>
                                        <option>Analytical Listening</option>
                                        <option>Constructive Feedback</option>

                                    </select>

                                    <label for="speaking">Speaking:</label>
                                    <select class="form-select mb-2" id="speaking" name="speaking">
                                        <option selected>Select Speaking</option>
                                        <option>Public Speaking</option>
                                        <option>Presentation Skills</option>
                                        <option>Negotiation</option>
                                        <option>Client Communication</option>
                                        <option>Team Collaboration</option>
                                    </select>

                                    <label for="comments" class="form-label">Comments</label>
                                    <textarea class="form-control" id="comments" rows="2" name="comments">
                                    </textarea>
                                </div>
                                <div class="hstack gap-2 justify-content-end mt-5">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-auto table-height">
            <?php
            $sql = "SELECT 
timelive_emp_communication_skills.*,
timelive_emp.emp_name
FROM timelive_emp_communication_skills 
JOIN timelive_emp  ON timelive_emp_communication_skills.emp_id = timelive_emp.emp_id
";
            $skills = fetch_query($link, $sql);
            ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Sr</th>
                        <th scope="col">Added By</th>
                        <th scope="col">Speaking</th>
                        <th scope="col">Writing</th>
                        <th scope="col">Listening</th>
                        <th scope="col">Date</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sr = 0;
                    foreach ($skills as $row):
                        $sr++;
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($sr) ?></th>
                            <td><?= htmlspecialchars($row['emp_name']) ?></td>
                            <td><?= htmlspecialchars($row['count_Speaking']) ?></td>
                            <td><?= htmlspecialchars($row['count_writing']) ?></td>
                            <td><?= htmlspecialchars($row['count_listening']) ?></td>
                            <td><?= htmlspecialchars($row['added_on']) ?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a class="dropdown-item" href="#">View</a></li>
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- right div -->
    <div class="col-8">
        <div class="d-flex">
            <h5>Employment History:</h5>
            <h4 class="ms-2">
                <a href="#" data-bs-toggle="modal" data-bs-target="#employment-history">
                    <i class="bx bx-plus-medical"></i>
                </a>
            </h4>
            <div class="modal fade" id="employment-history" tabindex="-1" aria-labelledby="employment-history"
                aria-modal="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="employment-history">Employment History</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="employment-history.php" method="POST">
                                <div class="row ">
                                    <!-- left div -->
                                    <div class="col-6">
                                        <?php
                                        $sql = "SELECT department_id, department_name FROM tbl_department";
                                        $departments = fetch_query($link, $sql);
                                        ?>
                                        <label for="employment_history_department">Department:</label>
                                        <select class="form-select mb-2" id="employment_history_department"
                                            name="employment_history_department">
                                            <option selected>Select Department</option>
                                            <?php foreach ($departments as $row): ?>
                                                <option value="<?= $row['department_id']; ?>">
                                                    <?= htmlspecialchars($row['department_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <label for="employment_history_practice">Practice:</label>
                                        <select class="form-select mb-2" id="employment_history_practice"
                                            name="employment_history_practice">
                                            <option selected>Select Practice</option>

                                        </select>

                                        <label for="job-title">Job Title:</label>
                                        <select class="form-select mb-2" id="job-title" name="job-title">
                                            <option selected>Select Job Title</option>
                                            <option>Software Developer Lead</option>
                                            <option>General Manager</option>
                                            <option>Vice President</option>
                                            <option>Director of Operations</option>
                                        </select>

                                        <label for="corporate-role">Corporate Role:</label>
                                        <select class="form-select mb-2" id="corporate-role" name="corporate-role">
                                            <option selected>Select Corporate Role</option>
                                            <option>Team Leader</option>
                                            <option>Team manager</option>
                                            <option>Developer</option>
                                            <option>Tester</option>
                                        </select>
                                    </div>
                                    <!-- right div -->
                                    <div class="col-6">
                                        <label for="employment_history_group">Group:</label>
                                        <select class="form-select mb-2" id="employment_history_group"
                                            name="employment_history_group">
                                            <option selected>Select Group</option>
                                        </select>

                                        <label for="role">Role:</label>
                                        <select class="form-select mb-2" id="role" name="role">
                                            <option selected>Select Role</option>
                                            <option>Frontend Developer</option>
                                            <option>backend Developer</option>
                                            <option>Full Stack Developer</option>
                                            <option>Manger</option>
                                        </select>

                                        <label for="function-level">Function Level:</label>
                                        <select class="form-select mb-2" id="function-level" name="function-level">
                                            <option selected>Select Level</option>
                                            <option>Lead</option>
                                            <option>Senior</option>
                                            <option>Junior</option>
                                        </select>

                                        <label for="hire-date" class="form-label">Hire Date</label>
                                        <input type="date" class="form-control" id="hire-date" name="hire-date">
                                    </div>
                                    <div class="hstack gap-2 justify-content-end mt-5">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-light"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="overflow-auto table-height">
            <?php
            $sql = "SELECT * FROM employment_history";
            $employment_history = fetch_query($link, $sql);
            ?>
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr</th>
                        <th scope="col">Start Date</th>
                        <th scope="col">End Date</th>
                        <th scope="col">Job title</th>
                        <th scope="col">Corp.Role</th>
                        <th scope="col">Dept.Role</th>
                        <th scope="col">Func.Role</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Attach</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sr = 0;
                    foreach ($employment_history as $row):
                        $sr++;
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($sr) ?></th>
                            <td><?= htmlspecialchars($row['hire_date']) ?></td>
                            <td><?= htmlspecialchars($row['termination_date']) ?></td>
                            <td><?= htmlspecialchars($row['job_title']) ?></td>
                            <td><?= htmlspecialchars($row['corporate_role']) ?></td>
                            <td><?= htmlspecialchars($row['role_id']) ?></td>
                            <td><?= htmlspecialchars($row['functional_role']) ?></td>
                            <td>1 year</td>
                            <td>
                                <div>
                                    <input class="form-control form-control-sm" id="employment-history_attachment"
                                        type="file" name="employment-history_attachment">
                                </div>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a class="dropdown-item" href="#">View</a></li>
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">Current Job Title: <span>No Job Title Found</span></h5>

        <div class="d-flex">
            <h5>Roles:</h5>
            <h4 class="ms-2">
                <a href="#" data-bs-toggle="modal" data-bs-target="#roles">
                    <i class="bx bx-plus-medical"></i>
                </a>
            </h4>
            <div class="modal fade" id="roles" tabindex="-1" aria-labelledby="roles" aria-modal="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="roles">Add New Role</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="roles.php" method="POST">
                                <div class="row ">
                                    <!-- left div -->
                                    <div class="col-6">
                                        <?php
                                        $sql = "SELECT department_id, department_name FROM tbl_department";
                                        $departments = fetch_query($link, $sql);
                                        ?>
                                        <label for="role-department">Department:</label>
                                        <select class="form-select mb-2" id="role-department" name="role-department">
                                            <option selected>Select Department</option>
                                            <?php foreach ($departments as $row): ?>
                                                <option value="<?= $row['department_id']; ?>">
                                                    <?= htmlspecialchars($row['department_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <label for="role-practice">Practice:</label>
                                        <select class="form-select mb-2" id="role-practice" name="role-practice">
                                            <option selected>Select Practice</option>
                                        </select>

                                        <label for="level">Level:</label>
                                        <select class="form-select mb-2" id="level" name="level">
                                            <option selected>Select Level</option>
                                            <option>Lead</option>
                                            <option>Senior</option>
                                            <option>Junior</option>
                                        </select>
                                    </div>
                                    <!-- right div -->
                                    <div class="col-6">
                                        <label for="role-group">Group:</label>
                                        <select class="form-select mb-2" id="role-group" name="role-group">
                                            <option selected>Select Group</option>
                                        </select>

                                        <label for="role">Role:</label>
                                        <select class="form-select mb-2" id="role" name="role">
                                            <option selected>Select Role</option>
                                            <option>Software Developer</option>
                                            <option>Manager</option>
                                            <option>Intern</option>
                                        </select>
                                    </div>
                                    <div class="hstack gap-2 justify-content-end mt-5">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-light"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $sql = "SELECT 
tbl_emp_roles.emp_role_name,
tbl_emp_roles_level.level_name,
tbl_department.department_name
FROM tbl_emp_roles
INNER JOIN tbl_emp_roles_level ON tbl_emp_roles.emp_role_id = tbl_emp_roles_level.role_id
LEFT JOIN tbl_department ON tbl_emp_roles.department_id = tbl_department.department_id
";
        $roles = fetch_query($link, $sql);
        ?>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr</th>
                        <th scope="col">Corporate Role</th>
                        <th scope="col">Department Role</th>
                        <th scope="col">Level</th>
                        <th scope="col"></th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sr = 0;
                    foreach ($roles as $row):
                        $sr++;
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($sr) ?></th>
                            <td><?= htmlspecialchars($row['emp_role_name']) ?></td>
                            <td><?= htmlspecialchars($row['department_name']) ?></td>
                            <td><?= htmlspecialchars($row['level_name']) ?></td>
                            <td></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                        <li><a class="dropdown-item" href="#">View</a></li>
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">Department Attributes:</h5>
        <div class="d-flex">
            <h5>Customers:</h5>
            <h4 class="ms-2">
                <a href="#" data-bs-toggle="modal" data-bs-target="#customers">
                    <i class="bx bx-plus-medical"></i>
                </a>
            </h4>
            <div class="modal fade" id="customers" tabindex="-1" aria-labelledby="customers" aria-modal="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="customers">Customers</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="#" method="POST">
                                <div class="w-75">
                                    <label for="customers" class="form-label">Select Customer:</label>
                                    <input type="text" class="form-control" id="customers" name="customers">
                                </div>

                                <div class="hstack gap-2 justify-content-end mt-5">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Al-Arabia Suger Mill Limited(AASMIL)</td>
                        <td>
                            <div class="dropdown">
                                <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="ri-more-2-fill"></i>
                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="#">View</a></li>
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex">
            <h5>Projects:</h5>
            <h4 class="ms-2"><a href=""><i class="bx bx-plus-medical"></i></a></h4>
        </div>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row"></th>
                        <td></td>
                        <td>
                            <div class="dropdown">
                                <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="ri-more-2-fill"></i>
                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="#">View</a></li>
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex">
            <h5>Products:</h5>
            <h4 class="ms-2"><a href=""><i class="bx bx-plus-medical"></i></a></h4>
        </div>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row"></th>
                        <td></td>
                        <td>
                            <div class="dropdown">
                                <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="ri-more-2-fill"></i>
                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <li><a class="dropdown-item" href="#">View</a></li>
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">Comp Framework:</h5>
        <div class="d-flex justify-content-between">
            <h5>KPIs:</h5>
            <div class="btn-group">
                <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">2025-Q2</button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <a class="dropdown-item" href="#">Something else here</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Separated link</a>
                </div>
            </div>
        </div>

        <h5 class="mt-5">Personal Leadership:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Leadership Incentives</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">plan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row"></th>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">Corporate Leadership:</h5>
        <h5 class="mt-3">Vendors:</h5>
        <div class="overflow-auto table-height">
            <?php
            $sql = "SELECT vnd_id,vnd_name FROM timelive_emp_certs_vendors ORDER BY vnd_id ASC";
            $vendors = fetch_query($link, $sql);
            ?>
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Vendor Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">plan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($vendors as $row):
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($row['vnd_id']) ?></th>
                            <td><?= htmlspecialchars($row['vnd_name']) ?></td>
                            <td></td>
                            <td>
                                <select class="form-select mb-3" aria-label="Default select example">
                                    <option selected>Select</option>
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="mt-3">Products:</h5>
        <div class="overflow-auto table-height">
            <?php
            $sql = "SELECT 
product_management.vnd_id,
product_management.vnd_group_id,
product_management.prod_name,
product_management.group_id,
product_management.practice_id,
timelive_emp_certs_vendors.vnd_id,
timelive_emp_certs_vendors.vnd_name,
tbl_department.department_name,
emp_groups.group_name,
emp_practice.practice_name
FROM product_management
INNER JOIN timelive_emp_certs_vendors ON timelive_emp_certs_vendors.vnd_id = product_management.vnd_id
LEFT JOIN tbl_department ON product_management.vnd_group_id = tbl_department.department_id
LEFT JOIN emp_groups ON product_management.group_id = emp_groups.group_id
LEFT JOIN emp_practice ON product_management.practice_id = emp_practice.practice_id
";
            $products = fetch_query($link, $sql)
                ?>
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Department</th>
                        <th scope="col">Group</th>
                        <th scope="col">Practice</th>
                        <th scope="col">Vendor</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sr = 0;
                    foreach ($products as $row):
                        $sr++;
                        ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($sr) ?></th>
                            <td><?= htmlspecialchars($row['department_name']) ?></td>
                            <td><?= htmlspecialchars($row['group_name']) ?></td>
                            <td><?= htmlspecialchars($row['practice_name']) ?></td>
                            <td><?= htmlspecialchars($row['vnd_name']) ?></td>
                            <td><?= htmlspecialchars($row['prod_name']) ?></td>
                            <td></td>
                            <td>
                                <select class="form-select mb-3" aria-label="Default select example">
                                    <option selected>Select</option>
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h5 class="mt-3">Services:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Department</th>
                        <th scope="col">Group</th>
                        <th scope="col">Practice</th>
                        <th scope="col">Vendor</th>
                        <th scope="col">Service Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Technical</td>
                        <td>AI</td>
                        <td>Automation</td>
                        <td></td>
                        <td>Turbonomic</td>
                        <td></td>
                        <td>
                            <select class="form-select mb-3" aria-label="Default select example">
                                <option selected>Select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="mt-3">Practices:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Department</th>
                        <th scope="col">Group</th>
                        <th scope="col">Practice</th>
                        <th scope="col">Vendor</th>
                        <th scope="col">Service Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Technical</td>
                        <td>AI</td>
                        <td>Automation</td>
                        <td></td>
                        <td>Turbonomic</td>
                        <td></td>
                        <td>
                            <select class="form-select mb-3" aria-label="Default select example">
                                <option selected>Select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="mt-3">Customers:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Albert Einstein Health System</td>
                        <td></td>
                        <td>
                            <select class="form-select mb-3" aria-label="Default select example">
                                <option selected>Select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h5 class="mt-3">Partners:</h5>
        <div class="overflow-auto table-height">
            <table class="table table-bordered table-responsive table-hover">
                <thead>
                    <tr>
                        <th scope="col">Sr No.</th>
                        <th scope="col">Partner Name</th>
                        <th scope="col">Practice Multiplier</th>
                        <th scope="col">% Multiplier</th>
                        <th scope="col">KPI Target</th>
                        <th scope="col">KPI Actual</th>
                        <th scope="col">Bonus Target</th>
                        <th scope="col">Bonus Actual</th>
                        <th scope="col">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">1</th>
                        <td>Albert Einstein Health System</td>
                        <td></td>
                        <td>
                            <select class="form-select mb-3" aria-label="Default select example">
                                <option selected>Select</option>
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="d-flex justify-content-between mt-5">
    <h5 class="mb-3">Employee Certifications:</h5>
    <a href="#" data-bs-toggle="modal" data-bs-target="#employee-certification">Add Certification</a>
    <div class="modal fade" id="employee-certification" tabindex="-1" aria-labelledby="employee-certification"
        aria-modal="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employee-certification">Add New Certificate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="employee-certification.php" method="POST">
                        <div class="row">
                            <!-- left div -->
                            <div class="col-6">
                                <?php
                                $sql = "SELECT vnd_id, vnd_name FROM timelive_emp_certs_vendors ORDER BY vnd_id ASC";
                                $vendors = fetch_query($link, $sql);
                                ?>
                                <label for="vendor">Vendor:</label>
                                <select class="form-select mb-2" id="vendor" name="vendor">
                                    <option selected>Select Vendor</option>
                                    <?php foreach ($vendors as $row): ?>
                                        <option value="<?= $row['vnd_id']; ?>">
                                            <?= htmlspecialchars($row['vnd_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="cert-group">Group:</label>
                                <select class="form-select mb-2" id="cert-group" name="cert-group">
                                    <option selected>Select Group</option>
                                </select>


                                <div class="mb-2">
                                    <label for="cert-title" class="form-label">Cert Title:</label>
                                    <input type="text" class="form-control" id="cert-title" name="cert-title">
                                </div>

                                <div class="mb-2">
                                    <label for="cert-url" class="form-label">Cert Url:</label>
                                    <input type="url" class="form-control" placeholder="https://example.com"
                                        id="cert-url" name="cert-url">
                                </div>

                                <div class="mb-2">
                                    <label for="completed-on" class="form-label">Completed On:</label>
                                    <input type="date" class="form-control" id="completed-on" name="completed-on">
                                </div>

                            </div>
                            <!-- right div -->
                            <div class="col-6">
                                <?php
                                $sql = "SELECT department_id, department_name FROM tbl_department";
                                $departments = fetch_query($link, $sql);
                                ?>
                                <label for="cert-department">Department:</label>
                                <select class="form-select mb-2" id="cert-department" name="cert-department">
                                    <option selected>Select Department</option>
                                    <?php foreach ($departments as $row): ?>
                                        <option value="<?= $row['department_id']; ?>">
                                            <?= htmlspecialchars($row['department_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="cert-practice">Practice:</label>
                                <select class="form-select mb-2" id="cert-practice" name="cert-practice">
                                    <option selected>Select Practice</option>
                                </select>

                                <?php
                                $sql = "SELECT pm_id, prod_name FROM product_management";
                                $product = fetch_query($link, $sql);
                                ?>
                                <label for="product">Product:</label>
                                <select class="form-select mb-2" id="product" name="product">
                                    <option selected>Select Product</option>
                                    <?php foreach ($product as $row): ?>
                                        <option value="<?= $row['pm_id']; ?>">
                                            <?= htmlspecialchars($row['prod_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <div class="mb-2">
                                    <label for="cert-code" class="form-label">Cert Code:</label>
                                    <input type="text" class="form-control" id="cert-code" name="cert-code">
                                </div>

                                <label for="cert-type">Cert Type:</label>
                                <select class="form-select mb-2" id="cert-type" name="cert-type">
                                    <option selected>Select Type</option>
                                    <option>IBM Certificate</option>
                                    <option>HPI SD Certificate</option>
                                    <option>Cisco Certificate</option>
                                </select>
                            </div>
                        </div>
                        <div class="hstack gap-2 justify-content-end mt-5">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="overflow-auto table-height">
    <?php
    $sql = "SELECT 
    timelive_emp_certs.*,
product_management.prod_name,
timelive_emp_certs_vendors.vnd_name,
emp_groups.group_name,
emp_practice.practice_name
FROM timelive_emp_certs
INNER JOIN timelive_emp_certs_vendors ON timelive_emp_certs_vendors.vnd_id = timelive_emp_certs.vnd_id
LEFT JOIN emp_groups ON  timelive_emp_certs.ddl_group_id = emp_groups.group_id
LEFT JOIN emp_practice ON  timelive_emp_certs.ddl_practice_id = emp_practice.practice_id
LEFT JOIN product_management ON timelive_emp_certs_vendors.vnd_id = product_management.pm_id
";
    $certs = fetch_query($link, $sql)
        ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Sr</th>
                <th scope="col">Vendor</th>
                <th scope="col">Group</th>
                <th scope="col">Practice</th>
                <th scope="col">Product</th>
                <th scope="col">Title</th>
                <th scope="col">Code</th>
                <th scope="col">URL</th>
                <th scope="col">Type</th>
                <th scope="col">Completed On</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sr = 0;
            foreach ($certs as $row):
                $sr++;
                ?>
                <tr>
                    <th scope="row"><?= htmlspecialchars($sr) ?></th>
                    <td><?= htmlspecialchars($row['vnd_name']) ?></td>
                    <td><?= htmlspecialchars($row['group_name']) ?></td>
                    <td><?= htmlspecialchars($row['practice_name']) ?></td>
                    <td><?= htmlspecialchars($row['prod_name']) ?></td>
                    <td><?= htmlspecialchars($row['cert_title']) ?></td>
                    <td><?= htmlspecialchars($row['cert_code']) ?></td>
                    <td><?= htmlspecialchars($row['cert_url']) ?></td>
                    <td><?= htmlspecialchars($row['cert_type']) ?></td>
                    <td><?= htmlspecialchars($row['completed_on']) ?></td>
                    <td>
                        <div class="dropdown">
                            <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </a>

                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#">View</a></li>
                                <li><a class="dropdown-item" href="#">Edit</a></li>
                                <li><a class="dropdown-item" href="#">Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between mt-5">
    <h5 class="mb-3">Employee Badges:</h5>
    <a href="#" data-bs-toggle="modal" data-bs-target="#employee-badges">Add Bagde</a>
    <div class="modal fade" id="employee-badges" tabindex="-1" aria-labelledby="employee-badges" aria-modal="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employee-badges">Add New Badge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="employee-badges.php" method="POST">
                        <div class="row">
                            <!-- left div -->
                            <div class="col-6">
                                <?php
                                $sql = "SELECT vnd_id, vnd_name FROM timelive_emp_certs_vendors ORDER BY vnd_id ASC";
                                $vendors = fetch_query($link, $sql);
                                ?>
                                <label for="vendor">Vendor:</label>
                                <select class="form-select mb-2" id="vendor" name="vendor">
                                    <option selected>Select Vendor</option>
                                    <?php foreach ($vendors as $row): ?>
                                        <option value="<?= $row['vnd_id']; ?>">
                                            <?= htmlspecialchars($row['vnd_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="badge-group">Group:</label>
                                <select class="form-select mb-2" id="badge-group" name="badge-group">
                                    <option selected>Select Group</option>
                                </select>

                                <?php
                                $sql = "SELECT pm_id, prod_name FROM product_management";
                                $product = fetch_query($link, $sql);
                                ?>
                                <label for="product">Product:</label>
                                <select class="form-select mb-2" id="product" name="product">
                                    <option selected>Select Product</option>
                                    <?php foreach ($product as $row): ?>
                                        <option value="<?= $row['pm_id']; ?>">
                                            <?= htmlspecialchars($row['prod_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <div class="mb-2">
                                    <label for="badge-title" class="form-label">Badge Title:</label>
                                    <input type="text" class="form-control" id="badge-title" name="badge-title">
                                </div>

                            </div>
                            <!-- right div -->
                            <div class="col-6">
                                <?php
                                $sql = "SELECT department_id, department_name FROM tbl_department";
                                $departments = fetch_query($link, $sql);
                                ?>
                                <label for="badge-department">Department:</label>
                                <select class="form-select mb-2" id="badge-department" name="badge-department">
                                    <option selected>Select Department</option>
                                    <?php foreach ($departments as $row): ?>
                                        <option value="<?= $row['department_id']; ?>">
                                            <?= htmlspecialchars($row['department_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <label for="badge-practice">Practice:</label>
                                <select class="form-select mb-2" id="badge-practice" name="badge-practice">
                                    <option selected>Select Practice</option>
                                </select>

                                <div class="mb-2">
                                    <label for="badge-url" class="form-label">Badge Url:</label>
                                    <input type="url" class="form-control" placeholder="https://example.com"
                                        id="badge-url" name="badge-url">
                                </div>

                                <div class="mb-2">
                                    <label for="completed-on" class="form-label">Completed On:</label>
                                    <input type="date" class="form-control" id="completed-on" name="completed-on">
                                </div>
                            </div>
                        </div>
                        <div class="hstack gap-2 justify-content-end mt-5">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="overflow-auto table-height">
    <?php
    $sql = "SELECT 
    timelive_emp_badges.*,
product_management.prod_name,
timelive_emp_certs_vendors.vnd_name,
emp_groups.group_name,
emp_practice.practice_name
FROM timelive_emp_badges
INNER JOIN timelive_emp_certs_vendors ON timelive_emp_certs_vendors.vnd_id = timelive_emp_badges.vnd_id
LEFT JOIN emp_groups ON  timelive_emp_badges.ddl_group_id = emp_groups.group_id
LEFT JOIN emp_practice ON  timelive_emp_badges.ddl_practice_id = emp_practice.practice_id
LEFT JOIN product_management ON timelive_emp_certs_vendors.vnd_id = product_management.pm_id
";
    $badges = fetch_query($link, $sql)
        ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Sr</th>
                <th scope="col">Vendor</th>
                <th scope="col">Group</th>
                <th scope="col">Practice</th>
                <th scope="col">Product</th>
                <th scope="col">Title</th>
                <th scope="col">Completed On</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sr = 0;
            foreach ($badges as $row):
                $sr++;
                ?>
                <tr>
                    <th scope="row"><?= htmlspecialchars($sr) ?></th>
                    <td><?= htmlspecialchars($row['vnd_name']) ?></td>
                    <td><?= htmlspecialchars($row['group_name']) ?></td>
                    <td><?= htmlspecialchars($row['practice_name']) ?></td>
                    <td><?= htmlspecialchars($row['prod_name']) ?></td>
                    <td><?= htmlspecialchars($row['badge_title']) ?></td>
                    <td><?= htmlspecialchars($row['completed_on']) ?></td>
                    <td>
                        <div class="dropdown">
                            <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </a>

                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li><a class="dropdown-item" href="#">View</a></li>
                                <li><a class="dropdown-item" href="#">Edit</a></li>
                                <li><a class="dropdown-item" href="#">Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?php
include $root_path . 'includes/footer.php';
?>