<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
include $root_path . 'includes/db_connection.php';
include $root_path . 'includes/helper-functions.php';
$deptId = $_GET['department_id'];

$sql = "SELECT group_id, group_name FROM emp_groups WHERE department_id = '$deptId'";
$groups = fetch_query($link, $sql);

echo json_encode($groups);
?>