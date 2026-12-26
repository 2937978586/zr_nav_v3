<?php
include("../common/common.php");
if($islogin2==1){
}else sysmsg("您还未登录，请先登录",1,'./login.php',true);
$zr1=$DB->count("SELECT count(*) from mudao_pay WHERE uid={$userrow['uid']} "); //支付
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="/assets/images/favicon.ico" rel="icon">
    <title><?php echo $conf['name']; ?> - 用户中心</title>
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
            <cite><?php echo $conf['name'];?></cite>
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
                    <span class="layui-badge-dot"></span><!--小红点-->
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
                    <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=<?php echo $userrow['qq']?$userrow['qq']:'10000';?>&spec=100" class="layui-nav-img">
                    <cite><?php echo qqname($userrow['qq'])?></cite>
                </a>
                <dl class="layui-nav-child">
                    <dd lay-unselect>
                    <a ew-href="auth.zrv7.com.php?id=grzx">个人信息</a>
                    </dd>
                    <dd lay-unselect>
                    <a ew-href="auth.zrv7.com.php?id=pwd">修改密码</a>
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
                    <a><i class="layui-icon layui-icon-rmb"></i>&emsp;<cite>资金管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="rmb.php?id=recharge">在线充值&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $userrow['rmb']; ?></span></a></dd>
                        <dd><a lay-href="rmb.php">充值记录&emsp;&emsp;<span class="layui-badge layui-bg-zr-cyan"><?php echo $zr1; ?></span></a></dd>
                        <dd><a lay-href="rmb.php?id=qiandao">每日签到</a></dd>
                        <dd><a lay-href="rmb.php?id=power">权限升级</a></dd>
                    </dl>
                </li>
                
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-auz"></i>&emsp;<cite>站点管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="site_list.php?id=add">提交站点</a></dd>
                        <dd><a lay-href="site_list.php?id=kuai">快审站点</a></dd>
                        <dd><a lay-href="site_list.php">我的站点</a></dd>
                    </dl>
                </li>

                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon layui-icon-component"></i>&emsp;<cite>文章管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="post_list.php?id=add">投稿文章</a></dd>
                        <dd><a lay-href="post_list.php">我的文章</a></dd>                            
                    </dl>
                </li>
                
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-senior"></i>&emsp;<cite>广告管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="ad_list.php?id=add">购买广告</a></dd>
                        <dd><a lay-href="ad_list.php">我的广告</a></dd>                                                              
                    </dl>
                </li>

                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-template"></i>&emsp;<cite>拓展管理</cite></a>
                    <dl class="layui-nav-child"> 
                        <dd>
                        <a>友情链接</a>
                        <dl class="layui-nav-child">
                        <dd><a lay-href="link_list.php?id=add">申请友链</a></dd>
                        <dd><a lay-href="link_list.php">我的友链</a></dd>                        
                        </dl>                        
                        </dd>                                                                                               
                    </dl>
                </li>
                
                <li class="layui-nav-item">
                    <a lay-href="log.php"><i class="layui-icon layui-icon-log"></i>&emsp;<cite>运行日志</cite></a>
                </li>
                
            </ul>
            

        </div>
    </div>

    <!-- 主体部分 -->
    <div class="layui-body"></div>
    <!-- 底部 -->
    <div class="layui-footer">
        Copyright © <?=date("Y")?> <a ew-href="http://zrv7.com" target="_blank"><?php echo $conf['name'];?></a> All Rights Reserved.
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
                url: "ajax.php?act=out",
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
                    notice.msg('代码错误', {animateInside: true, icon: 2});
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