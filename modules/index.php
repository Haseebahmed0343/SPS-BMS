<!-- home page -->

<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;

$page_title = 'Home | SPS - BMS';
$current_tab = 'home';
include $root_path. 'includes/header.php';
?>

<h1>Home</h1>



<?php
include $root_path. 'includes/footer.php';
?>