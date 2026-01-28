<!-- employ-management page -->
<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
$page_title = 'Employee Management | SPS - BMS';
$current_tab = 'hr';
$current_page = 'employee-management';
include $root_path . 'includes/header.php';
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
<h3><i class="bi bi-bar-chart-steps"></i> Human Resource Managment</h3>

<div class="d-flex gap-1">
  <!-- dependent_dropdowns start -->
  <div class="">
    <?php
    include $root_path . 'includes/dependent_dropdowns.php';
    ?>
  </div>
  <!-- dependent_dropdowns end -->
  <div>
    <select class="form-select mb-2" id="gender" name="gender">
      <option selected>Select Gender</option>
      <option value="0">Male</option>
      <option value="1">Female</option>
    </select>
  </div>
  <div>
    <select class="form-select mb-2" id="location" name="location">
      <option selected>Select Location</option>
      <option>PK</option>
      <option>US</option>
    </select>
  </div>
  <div>
    <select class="form-select mb-2" id="type-of-hr" name="type-of-hr">
      <option selected>Select Type of HR</option>
      <option>Employee</option>
      <option>Contractor</option>
      <option>Service Provider</option>
    </select>
  </div>
  <div>
    <select class="form-select mb-2" id="work-status" name="work-status">
      <option selected>Select Work Status</option>
      <option>Full Time</option>
      <option>Part Time</option>
      <option>As needed</option>
    </select>
  </div>
  <!-- butttons start -->
  <div class="d-flex gap-3">
    <div>
      <button type="button" class="btn btn-secondary bg-gradient waves-effect waves-light"
        onclick="filterTable()">Show</button>
    </div>
    <div>
      <a href="<?= $app_path ?>modules/employ-management/employee-details.php">
        <button type="button" class="btn btn-secondary bg-gradient waves-effect waves-light">
          Add New
        </button>
      </a>
    </div>
  </div>
  <!-- butttons end -->
</div>

<?php
$department_id = $_GET['department'] ?? '';
$group_id = $_GET['group'] ?? '';
$practice_id = $_GET['practice'] ?? '';
$gender = $_GET['gender'] ?? '';
$location = $_GET['location'] ?? '';
$typeOfHr = $_GET['typeOfHr'] ?? '';
$workStatus = $_GET['workStatus'] ?? '';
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
WHERE 1=1
";

if ($department_id && $department_id !== 'Select Department') {
  $sql .= " AND timelive_emp_detail.dept_id = '$department_id'";
}

if ($group_id && $group_id !== 'Select Group') {
  $sql .= " AND timelive_emp_detail.group_id = '$group_id'";
}

if ($practice_id && $practice_id !== 'Select Practice') {
  $sql .= " AND timelive_emp_detail.ddl_practice = '$practice_id'";
}

if ($gender !== '' && $gender !== 'Select Gender') {
  $sql .= " AND timelive_emp.emp_gender = '$gender'";
}

if ($location && $location !== 'Select Location') {
  $sql .= " AND timelive_emp_detail.office_location = '$location'";
}

if ($typeOfHr && $typeOfHr !== 'Select Type of HR') {
  $sql .= " AND timelive_emp_detail.type_of_hr = '$typeOfHr'";
}

if ($workStatus && $workStatus !== 'Select Work Status') {
  $sql .= " AND timelive_emp_detail.emp_status = '$workStatus'";
}

$details = fetch_query($link, $sql);
?>

<!-- table start -->
<div class="table-responsive table-card m-3">
  <table class="table table-nowrap mb-0">
    <thead class="table-light">
      <tr>
        <th scope="col">Name</th>
        <th scope="col">Type</th>
        <th scope="col">Job status</th>
        <th scope="col">manager</th>
        <th scope="col">Company</th>
        <th scope="col">Team</th>
        <th scope="col">Group</th>
        <th scope="col">Practice</th>
        <th scope="col">Location</th>
        <th scope="col">Mobile No</th>
        <th scope="col">Email</th>
        <th scope="col">BMS Access</th>
        <th scope="col">Staff</th>
        <th scope="col">Status</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($details as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['emp_name']) ?></td>
          <td><?= htmlspecialchars($row['type_of_hr']) ?></td>
          <td>
            <?php
            if ($row['emp_status'] == 'Full Time') {
              echo ' <span class="badge bg-success">' . htmlspecialchars($row['emp_status']) . '</span>';
            } elseif ($row['emp_status'] == 'Part Time') {
              echo '<span class="badge bg-warning">' . htmlspecialchars($row['emp_status']) . '</span>';
            } elseif ($row['emp_status'] == 'As needed') {
              echo '<span class="badge bg-secondary">' . htmlspecialchars($row['emp_status']) . '</span>';
            }
            ?>
          </td>
          <td><?= htmlspecialchars($row['supervisor']) ?></td>
          <td><?= htmlspecialchars($row['company']) ?></td>
          <td><?= htmlspecialchars($row['department_name']) ?></td>
          <td><?= htmlspecialchars($row['group_name']) ?></td>
          <td><?= htmlspecialchars($row['practice_name']) ?></td>
          <td>
            <?php
            if ($row['office_location'] == 'PK') {
              echo '<span class="badge bg-success">PK</span>';
            } elseif ($row['office_location'] == 'US') {
              echo '<span class="badge bg-secondary">US</span>';
            }
            ?>

          </td>
          <td><?= htmlspecialchars($row['emp_mobile']) ?></td>
          <td><?= htmlspecialchars($row['emp_email']) ?></td>
          <td><span class="badge bg-success">YES</span></td>
          <td>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" id="staffCheck<?= $row['emp_id'] ?>"
                <?= $row['staff'] ? 'checked' : '' ?>>
              <label class="form-check-label" for="staffCheck<?= $row['emp_id'] ?>"></label>
            </div>
          </td>
          <td>
            <?php if ($row['curr_status'] == 1) {
              echo ' <span class="badge bg-success">Active</span>';
            } else {
              echo '<span class="badge bg-warning">Not Active</span>';
            }
            ?>
          </td>
          <td>
            <div class="dropdown">
              <a href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ri-more-2-fill"></i>
              </a>

              <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                <li><a class="dropdown-item" href="edit-employee.php?emp_id=<?= $row['emp_id'] ?>">Edit</a></li>
                <li><a class="dropdown-item" href="#">Delete</a></li>
              </ul>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<!-- table end -->

<?php
include $root_path . 'includes/footer.php';
?>