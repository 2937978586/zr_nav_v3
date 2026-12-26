<?php
include("../common/common.php");
if($islogin==1){
}else sysmsg("您还未登录，请先登录",1,'./login.php',true);
$cntsort=$DB->count("SELECT count(*) from zrdao_sort_site WHERE 1");
$cntsite=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
$cntapply=$DB->count("SELECT count(*) from zrdao_apply WHERE 1");
$cntlink=$DB->count("SELECT count(*) from zrdao_link WHERE 1");
$cntuser=$DB->count("SELECT count(*) from zrdao_user WHERE 1");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="../favicon.ico" rel="icon">
    <title><?php echo $conf['name']?> - 后台管理</title>
    <link rel="stylesheet" href="../assets/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/font-awesome-4.7.0/css/font-awesome.css" />    
    <script src="//lib.baomitu.com/jquery/1.12.4/jquery.min.js"></script>
    <script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
    <script type="text/javascript" src="../assets/js/common.js?v=318"></script>    
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>