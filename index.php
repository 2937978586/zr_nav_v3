<?php
// 引入核心文件
include("./common/common.php");

// 加载前端
$mod = isset($_GET['mod'])?$_GET['mod']:'index';
$loadfile = Template::load($mod);
include $loadfile;