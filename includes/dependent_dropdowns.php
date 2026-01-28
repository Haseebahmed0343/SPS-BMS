<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
include $root_path . 'includes/db_connection.php';
include $root_path . 'includes/helper-functions.php';

$sql = "SELECT department_id, department_name FROM tbl_department";
$departments = fetch_query($link, $sql);
?>
<div class="d-flex gap-1">
  <div>
    <select class="form-select mb-2" id="department" name="department">
      <option selected>Select Department</option>
      <?php foreach ($departments as $row): ?>
        <option value="<?= $row['department_id']; ?>">
          <?= htmlspecialchars($row['department_name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div>
    <select class="form-select mb-2" id="group" name="group">
      <option selected>Select Group</option>
    </select>
  </div>
  <div>
    <select class="form-select mb-2" id="practice" name="practice">
      <option selected>Select Practice</option>
    </select>
  </div>
</div>
