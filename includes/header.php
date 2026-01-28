<?php
$web_dir = "my_sites/sps/bms/bms-beta/";
$app_path = "http://" . $_SERVER['HTTP_HOST'] . "/" . $web_dir;
$root_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $web_dir;
?>
<!doctype html>
<html lang="en" data-layout="horizontal" data-layout-style="detached" data-sidebar="light" data-topbar="dark"
    data-sidebar-size="lg" data-layout-mode="light" data-layout-width="fluid" data-layout-position="fixed">

<head>

    <meta charset="utf-8" />
    <title><?php echo $page_title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= $app_path ?>assets/images/favicon.ico">

    <!-- plugin css -->
    <link href="<?= $app_path ?>assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="<?= $app_path ?>assets/js/layout.js"></script>
    <!-- Bootstrap Css -->
    <link href="<?= $app_path ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= $app_path ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= $app_path ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?= $app_path ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.2/css/all.css">
    <style>
        .ms-8 {
            margin-left: 41rem;
        }

        .table-height {
            height: 17rem;
        }
    </style>

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php
        include $root_path . "includes/nav.php";
        ?>
        <div class="main-content">
            <div class="page-content">