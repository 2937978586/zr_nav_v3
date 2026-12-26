<?php

include("../common/common.php");
$zr1=$DB->count("SELECT count(*) from zrdao_check_site WHERE 1"); //站点
$zr2=$DB->count("SELECT count(*) from zrdao_check_post WHERE 1"); //文章
$zr3=$DB->count("SELECT count(*) from zrdao_check_link WHERE 1"); //友链
$zr4=$DB->count("SELECT count(*) from zrdao_check_ad WHERE 1"); //广告
if($islogin==1){
}else sysmsg("您还未登录，请先登录",1,'./login.php',true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="/assets/images/favicon.ico" rel="icon">
    <title><?=$conf['name']?> - 后台管理</title>
    <link rel="stylesheet" href="/assets/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="/assets/module/admin.css?v=318"/>
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="page-no-scroll">

<div class="layui-layout layui-layout-admin">
    <!-- 头部 -->
    <div class="layui-header">
        <div class="layui-logo">
            <img src="../assets/img/zr.png"/>
            <cite>孜然导航系统</cite>
        </div>
            <ul class="layui-nav layui-layout-left">
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="flexible" title="侧边伸缩"><i class="layui-icon layui-icon-shrink-right"></i></a>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="refresh" title="刷新"><i class="layui-icon layui-icon-refresh-3"></i></a>
            </li>
        </ul>
        <ul class="layui-nav layui-layout-right">
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="message" title="消息">
                    <i class="layui-icon layui-icon-notice"></i>
                    <!--小红点<span class="layui-badge-dot"></span>-->
                </a>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="note" title="便签"><i class="layui-icon layui-icon-note"></i></a>
            </li>
            <li class="layui-nav-item layui-hide-xs" lay-unselect>
                <a ew-event="fullScreen" title="全屏"><i class="layui-icon layui-icon-screen-full"></i></a>
            </li>
            <li class="layui-nav-item layui-hide-xs" lay-unselect>
                <a ew-event="lockScreen" title="锁屏"><i class="layui-icon layui-icon-password"></i></a>
            </li>


            <li class="layui-nav-item" lay-unselect>
                <a>
                    <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=<?php echo $conf['kfqq']; ?>&spec=100" class="layui-nav-img">
                    <cite>管理员</cite>
                </a>
                <dl class="layui-nav-child">
                    <dd lay-unselect class="dropdown-item notify-item">
                    <a ew-href="zrdao_grzx.php">个人中心</a>
                    </dd>
                    <dd lay-unselect>
                    <a ew-href="set_zrdao.php?id=pwd">修改密码</a>
                    </dd>
                    <hr>
                    <dd lay-unselect>
                    <a id="login_out">退出登录</a>                    
                    </dd>
                </dl>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="theme" title="主题"><i class="layui-icon layui-icon-more-vertical"></i></a>
            </li>

        </ul>
    </div>

    <!-- 侧边栏 -->
    <div class="layui-side">
        <div class="layui-side-scroll">
            <ul class="layui-nav layui-nav-tree arrow2" lay-filter="admin-side-nav" lay-shrink="_all">
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-home"></i>&emsp;<cite>控制面板</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="view.php">后台首页</a></dd>
                        <dd><a lay-href="/">前台页面</a></dd>
                        <dd><a lay-href="chat.php">在线聊天</a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-list"></i>&emsp;<cite>数据管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="list.php?id=pay">支付订单</a></dd>
                        <dd><a lay-href="list.php?id=code">发信记录</a></dd>  
                        <dd><a lay-href="list.php?id=log">运行日志</a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-user"></i>&emsp;<cite>用户管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="user_list.php?id=set">用户配置</a></dd>                                        
                        <dd><a lay-href="user_list.php">用户列表</a></dd>                    
                        <dd><a lay-href="user_list.php?id=add">添加用户</a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-auz"></i>&emsp;<cite>站点管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd>
                        <a>站点分类</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="site_list.php?id=sort">分类列表</a></dd>
                        <dd><a lay-href="site_list.php?id=addsort">添加分类</a></dd>
                        </dl>
                        </dd> 
                        <dd>
                        <a>站点相关</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="site_list.php">站点列表</a></dd>
                        <dd><a lay-href="site_list.php?id=add_site">添加站点</a></dd>
                        </dl>
                        </dd>
                        <dd><a lay-href="site_list.php?id=apply">待审站点&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $zr1; ?></span></a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon layui-icon-component"></i>&emsp;<cite>文章管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd>
                        <a>文章分类</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="post_list.php?id=sort">分类列表</a></dd>
                        <dd><a lay-href="post_list.php?id=add_sort">添加分类</a></dd>                        
                        </dl>                        
                        </dd>
                        <dd>                        
                        <a>文章相关</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="post_list.php">文章列表</a></dd>
                        <dd><a lay-href="post_list.php?id=add">发布文章</a></dd>
                        </dl>                        
                        </dd>
                        <dd><a lay-href="post_list.php?id=apply">待审文章&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $zr2; ?></span></a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-app"></i>&emsp;<cite>采集管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd>
                        <a>采集规则</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="collect_list.php">规则列表</a></dd>                    
                        <dd><a lay-href="collect_list.php?id=add_rule">添加规则</a></dd>
                        </dl>                        
                        </dd>
                        <dd>
                        <a>采集任务</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="collect_list.php?id=task">任务列表</a></dd>                    
                        <dd><a lay-href="collect_list.php?id=add_task">添加任务</a></dd>
                        </dl>                        
                        </dd>
                        <dd><a lay-href="collect_list.php?id=jk">采集监控</a></dd>
                    </dl>
                </li>

                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-template"></i>&emsp;<cite>拓展管理</cite></a>
                    <dl class="layui-nav-child"> 
                        <dd>
                        <a>友链配置</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="link_list.php">友链列表</a></dd>                    
                        <dd><a lay-href="link_list.php?id=add">添加友链</a></dd>
                        <dd><a lay-href="link_list.php?id=apply">待审友链&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $zr3; ?></span></a></dd>                        
                        </dl>                        
                        </dd>
                        <dd>
                        <a>广告配置</a>
                        <dl class="layui-nav-child">
                        <dd>
                        <a>广告相关</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="ad_list.php">广告列表</a></dd>
                        <dd><a lay-href="ad_list.php?id=add">添加广告</a></dd>
                        </dl>                        
                        </dd>
                        <dd><a lay-href="ad_list.php?id=set">广告配置</a></dd>
                        <?php
                        if ($conf['ad_check']==1) {
                        ?>
                        <dd><a lay-href="ad_list.php?id=apply">待审广告&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $zr4; ?></span></a></dd>
                        <?php
                        }
                        ?>
                        </dl>                        
                        </dd>
                        <dd>
                        <a>名单配置</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="md_list.php">名单列表</a></dd>                    
                        <dd><a lay-href="md_list.php?id=add">添加名单</a></dd>
                        </dl>                        
                        </dd>
                        <dd><a lay-href="set_zrdao.php?id=kelong">站点克隆</a></dd>
                    </dl>
                </li>
                
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-set"></i>&emsp;<cite>系统管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd>
                        <a>模板配置</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="set_zrdao.php?id=template">前台模板</a></dd>
                        <dd><a lay-href="set_zrdao.php?id=set_template">模板配置</a></dd>
                        </dl>                        
                        </dd>
                        <dd>
                        <a>系统导航</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="nav_list.php">导航列表</a></dd>                    
                        <dd><a lay-href="nav_list.php?id=add">添加导航</a></dd>
                        </dl>                        
                        </dd>
                        <dd><a lay-href="set_zrdao.php?id=config">网站配置</a></dd>
                        <dd><a lay-href="set_zrdao.php?id=email">邮箱发信</a></dd>
                        <dd><a lay-href="set_zrdao.php?id=pay">支付接口</a></dd>
                        <dd>
                    </dl>
                </li>
                                                                
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-unlink"></i>&emsp;<cite>服务管理</cite></a>
                    <dl class="layui-nav-child">                    
                   <dd><a lay-href="ZrWeb.php?id=shop">模板商店</a></dd>
                   <dd><a lay-href="ZrWeb.php?id=tuiguang">推广词汇</a></dd>
                   <dd><a lay-href="ZrWeb.php?id=wjt">静态规则</a></dd>
                   <dd><a lay-href="ZrWeb.php?id=update">版本检测</a></dd>
                   <dd><a lay-href="ZrWeb.php?id=zr">开发团队</a></dd>
                </li>
            </ul>
        </div>
    </div>

    <!-- 主体部分 -->
    <div class="layui-body"></div>
    <!-- 底部 -->
    <div class="layui-footer">
        Copyright © <?=date("Y")?> <a ew-href="" target="_blank"><?php echo $conf['name'];?></a> All Rights Reserved.
        <span class="pull-right"> <?php echo ZR_VERSION;?></span>
    </div>
</div>

<!-- 加载动画 -->
<div class="page-loading">
        <div class="signal-loader">
            <span></span><span></span><span></span><span></span>
        </div>
    </div>
 <style>
  body .demo-class .layui-layer-btn .layui-layer-btn1{background:#FFC125;color:#fff;}
  body .demo-class .layui-layer-btn .layui-layer-btn2{background:#218868;color:#fff;}
  body .demo-class .layui-layer-btn .layui-layer-btn3{background:#FF4500;color:#fff;}
  body .demo-class .layui-layer-btn .layui-layer-btn4{background:#00EEEE;color:#fff;}

  body .demo-class .layui-layer-btn .layui-layer-btn6{background:#393D49;color:#fff;}
 
  </style>
<!-- js部分 -->
<script src="//lib.baomitu.com/jquery/1.12.4/jquery.min.js"></script>
<script type="text/javascript" src="/assets/libs/layui/layui.js"></script>
<script type="text/javascript" src="/assets/js/common.js?v=318"></script>
<script>
layui.use(['index', 'form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
    var index = layui.index;
    var form = layui.form;
    var $ = layui.jquery;
    var tagsInput = layui.tagsInput;
    var admin = layui.admin;
    var notice = layui.notice;
$('#login_out').click(function () {
        var confirmobj = parent.layui.admin.confirm('你确实要注销本次登录？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type: "GET",
                url: "ajax.php?act=login&logout",
                dataType: "json",
                success: function(data) {
                    layer.close(ii);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                        setTimeout(function(){
                            window.location.href = 'login.php';
                        },1000);
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('代码错误，', {animateInside: true, icon: 2});
                    return false;
                }
            });
        }, function(){
            parent.layer.close(confirmobj);
        });
    });
    });
</script> 
<script>
    layui.use(['index'], function () {
        var $ = layui.jquery;
        var index = layui.index;

        // 默认加载主页
        index.loadHome({
            menuPath: 'view.php',
            menuName: '<i class="layui-icon layui-icon-home"></i>'
        });

    });
</script>
</body>
</html>