<?php
include("MuBanSet/ZR_Fun.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0,minimum-scale=1,maximum-scale=1,user-scalable=no">
  <title><?php echo $title; ?></title>
  <meta name="keywords" content="<?php echo $keywords; ?>">
  <meta name="description" content="<?php echo $description; ?>">
  <link rel="shortcut icon" type="images/x-icon" href="../common/ico/favicon.png"/>
  <link rel="stylesheet" type="text/css" href="../assets/css/font-awesome-4.7.0/css/font-awesome.css"/>
  <link rel="stylesheet" type="text/css" href="<?php echo MuBanUrl; ?>css/ozui.min.css">
  <link rel="stylesheet" type="text/css" href="<?php echo MuBanUrl; ?>css/style.css">
  <link rel="stylesheet" href="../assets/libs/layui/css/layui.css"/>
  <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
  <script src="//lib.baomitu.com/jquery/1.12.4/jquery.min.js"></script>
  <script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
  <script type="text/javascript" src="../assets/js/common.js?v=318"></script>    
</head>
<body>
<header class="header fixed">
  <div class="container">
    <div class="nav-bar">
      <span></span>
    </div>
    <a class="logo" href="http://<?php echo $domain;?>/">
    <img src="<?php echo $conf['logo_img'];?>" alt="<?php echo $conf['title'];?> - logo">
    </a>
    <ul class="nav">
    <?php Nav();?>
    </ul>
  </div>
</header>
<?php
include("sousuo.php");
?>