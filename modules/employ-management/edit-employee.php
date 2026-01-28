<!-- edit employee -->
<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
$page_title = 'Edit Employee | SPS - BMS';
$current_tab = 'hr';
$current_page = 'edit-employee';
include $root_path . 'includes/header.php';
include $root_path . 'includes/db_connection.php';
include $root_path . 'includes/helper-functions.php';
?>

<h3><i class="ri-edit-line"></i> Edit Employee</h3>

<?php
$emp_id = $_GET['emp_id'];
$sql = "SELECT 
timelive_emp.*,
timelive_emp_detail.*,
tbl_department.department_name,
emp_groups.group_name,
emp_practice.practice_name
FROM timelive_emp 
INNER JOIN timelive_emp_detail ON timelive_emp.emp_id = timelive_emp_detail.emp_id
LEFT JOIN tbl_department ON timelive_emp_detail.dept_id = tbl_department.department_id
LEFT JOIN emp_groups ON timelive_emp_detail.group_id = emp_groups.group_id
LEFT JOIN emp_practice ON timelive_emp_detail.ddl_practice = emp_practice.practice_id
WHERE timelive_emp.emp_id = $emp_id";

$details = fetch_query($link, $sql);
$row = $details[0];
?>
<form action="update-employee.php" method="POST">
    <div class="row">
        <!-- left div  -->
        <div class="col-4">
            <div class="mb-2">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    value="<?= htmlspecialchars($row['emp_name']) ?>">
            </div>
            <label for="supervisor-name">Manager</label>
            <select class="form-select mb-2" id="supervisor-name" name="supervisor-name">
                <option selected><?= $row['supervisor'] ?></option>
                <option>Sofia Naz</option>
                <option>Hash Malik</option>
                <option>Adnan Rasheed</option>
            </select>
            <label for="group">Group</label>
            <select class="form-select mb-2" id="update-group" name="update-group">
                <option value="<?= $row['group_id'] ?>" selected><?= $row['group_name'] ?></option>
            </select>
            <div class="mb-2">
                <label for="mobile-no" class="form-label">Mobile No</label>
                <input type="tel" class="form-control" id="mobile-no" name="mobile-no"
                    value="<?= htmlspecialchars($row['emp_mobile']) ?>">
            </div>
        </div>
        <!-- middle div  -->
        <div class="col-4">
            <label for="type">Type</label>
            <select class="form-select mb-2" id="type" name="type">
                <option selected><?= $row['type_of_hr'] ?></option>
                <option>Employee</option>
                <option>Contractor</option>
                <option>Service Provider</option>
            </select>
            <label for="company">Company</label>
            <select class="form-select mb-2" id="company" name="company">
                <option selected><?= $row['company'] ?></option>
                <option>SPS</option>
                <option>Evoionos Technologies</option>
            </select>
            <label for="practice">Practice</label>
            <select class="form-select mb-2" id="update-practice" name="update-practice">
                <option value="<?= $row['ddl_practice'] ?>" selected><?= $row['practice_name'] ?></option>
            </select>
            <label for="email" class="form-label">Email</label>
            <div class="form-icon mb-2">
                <input type="email" class="form-control form-control-icon" id="email" name="email"
                    value="<?= htmlspecialchars($row['emp_email']) ?>">
                <i class="ri-mail-unread-line"></i>
            </div>
        </div>
        <!-- right div  -->
        <div class="col-4">
            <label for="work-status">Job Status</label>
            <select class="form-select mb-2" id="work-status" name="work-status">
                <option selected><?= $row['emp_status'] ?></option>
                <option>Full Time</option>
                <option>Part Time</option>
                <option>As needed</option>
            </select>
            <?php
            $sql = "SELECT department_id, department_name FROM tbl_department";
            $departments = fetch_query($link, $sql);
            ?>
            <label for="department">Team</label>
            <select class="form-select mb-2" id="update-department" name="update-department">
                <option value="<?= $row['dept_id'] ?>" selected><?= $row['department_name'] ?></option>
                <?php foreach ($departments as $rows): ?>
                    <option value="<?= $rows['department_id']; ?>">
                        <?= htmlspecialchars($rows['department_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="office-location">Office Location</label>
            <select class="form-select mb-2" id="office-location" name="office-location">
                <option selected><?= $row['office_location'] ?></option>
                <option>PK</option>
                <option>US</option>
            </select>
        </div>
    </div>
    <div class="mt-3">
        <input type="hidden" name="emp_id" value="<?= $row['emp_id'] ?>">
        <button class="btn btn-primary" type="submit">Update</button>
    </div>
</form>
<?php
include $root_path . 'includes/footer.php';
?>