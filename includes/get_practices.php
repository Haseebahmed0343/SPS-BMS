<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
include $root_path . 'includes/db_connection.php';
include $root_path . 'includes/helper-functions.php';
$groupId = $_GET['group_id'];

$sql = "SELECT practice_id, practice_name FROM emp_practice WHERE group_id = '$groupId'";
$practices = fetch_query($link, $sql);

echo json_encode($practices);
?>