<?php
include("../common/common.php");
if($islogin2==1){
}else sysmsg("您还未登录，请先登录",1,'./login.php',true);
//站点等级
if($userrow['power']==0){
$ZR="普通用户";
}else if ($userrow['power']==1) {
$ZR="至尊会员";
}else if ($userrow['power']==2) {
$ZR="平台管理";
}
//余额
$rmb=$userrow['rmb'];
//全站余额
$rmbs=$DB->count("SELECT sum(rmb) from mudao_user WHERE 1");
//已过审
$ZR1=$DB->count("SELECT count(*) from mudao_site WHERE 1");
$ZR2=$DB->count("SELECT count(*) from mudao_post WHERE 1");
$ZR3=$DB->count("SELECT count(*) from mudao_link WHERE 1");
$ZR4=$DB->count("SELECT count(*) from mudao_ad WHERE 1");
//我的
$zr1=$DB->count("SELECT count(*) from mudao_user WHERE 1");
$zr2=$DB->count("SELECT count(*) from mudao_site WHERE user = '".$userrow['user']."' ");
$zr3=$DB->count("SELECT count(*) from mudao_post WHERE user = '".$userrow['user']."' ");
$zr4=$DB->count("SELECT count(*) from mudao_link WHERE user = '".$userrow['user']."' ");
$zr5=$DB->count("SELECT count(*) from mudao_ad WHERE user = '".$userrow['user']."' ");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link href="../favicon.ico" rel="icon">
    <title><?php echo $conf['name']; ?> - 用户中心</title>
    <link rel="stylesheet" href="../assets/libs/layui/css/layui.css" media="all">
    <link rel="stylesheet" href="../assets/layuiadmin/admin.css" media="all">
    <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<div class="layui-fluid">
<div class="layui-row layui-col-space15">
<div class="layui-col-md12">
<div class="layui-card">
<div class="layui-carousel" id="test1">
<div carousel-item id="shouyedibu"></div>
</div>  
</div>
</div>
   	
 <div class="layui-row layui-col-space15 layui-anim layui-anim-upbit">
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                    用户信息 UID<?php echo $userrow['uid']?>
                    <span class="layuiadmin-badge layui-icon layui-icon-login-qq"></span>
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p class="layuiadmin-big-font"><?php echo $userrow['qq']?></p>
                    <p>
                     QQ头像
                     <span class="layuiadmin-span-color"><img src="http://q4.qlogo.cn/headimg_dl?dst_uin=<?php echo $userrow['qq']?>&amp;spec=100" width="25"></span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                最近登录
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p style="font-size: 34px; color: #666; line-height: 36px; padding: 5px 0 10px; overflow: hidden; text-overflow: ellipsis; word-break: break-all; white-space: nowrap;">
                    <?php 
                    if (!$userrow['LogTime']) {
                    $time='未知时间！';
                    } else {
                    $time=$userrow['LogTime'];
                    }
                    echo $time;
                    ?>
                    <p>
                     注册时间
                     <span class="layuiadmin-span-color"><?php echo $userrow['RegTime'];?></span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                我的等级
                </div>
                <div class="layui-card-body layuiadmin-card-list">                          
                    <p class="layuiadmin-big-font"><?php echo $ZR;?></p>
                    <p>
                     全站用户
                     <span class="layuiadmin-span-color"><?php echo $zr1?> 个<i class="layui-inline layui-icon layui-icon-username"></i></span>
                    </p>
                </div>
            </div>
        </div>  
         
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                余额详细
                </div>
                <div class="layui-card-body layuiadmin-card-list">                          
                    <p class="layuiadmin-big-font"><?php echo $rmb;?></p>
                    <p>
                     全站余额
                     <span class="layuiadmin-span-color"><?php echo $rmbs;?>元<i class="layui-inline layui-icon layui-icon-username"></i></span>
                    </p>
                </div>
            </div>
        </div>
           
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                    站点信息
                    <a class="layui-badge layui-bg-red layuiadmin-badge" lay-href="">我的站点</a>
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p class="layuiadmin-big-font"><?php echo $zr2?> 个</p>
                    <p>
                     已过审站点
                        <span class="layuiadmin-span-color"><?php echo $ZR1?> 个</span>
                    </p>
                </div>
            </div>
        </div>  
        
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                    文章信息
                    <a class="layui-badge layui-bg-red layuiadmin-badge" lay-href="">我的文章</a>
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p class="layuiadmin-big-font"><?php echo $zr3?> 篇</p>
                    <p>
                     已过审文章
                        <span class="layuiadmin-span-color"><?php echo $ZR2?> 篇</span>
                    </p>
                </div>
            </div>
        </div>  
        
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                    友链信息
                    <a class="layui-badge layui-bg-red layuiadmin-badge" lay-href="">我的友链</a>
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p class="layuiadmin-big-font"><?php echo $zr4?> 个</p>
                    <p>
                     已过审友链
                        <span class="layuiadmin-span-color"><?php echo $ZR3?> 个</span>
                    </p>
                </div>
            </div>
        </div>
          
        <div class="layui-col-sm6 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-header">
                    广告信息
                    <a class="layui-badge layui-bg-red layuiadmin-badge" lay-href="">我的广告</a>
                </div>
                <div class="layui-card-body layuiadmin-card-list">
                    <p class="layuiadmin-big-font"><?php echo $zr5?> 个</p>
                    <p>
                     已过审广告
                        <span class="layuiadmin-span-color"><?php echo $ZR4?> 个</span>
                    </p>
                </div>
            </div>
        </div>  
                 
               <div class="layui-col-xs12">
                <div class="layui-card" style="padding-bottom: 1em;">
                    <div class="layui-card-header">用户公告</div>
                    <div class="layui-card-body" style="overflow: hidden;overflow-y: auto;height: 30vh">
                  <?php echo $conf['set_user_view'];?>                    
                </div>
            </div>
        </div>
    </div>
<!-- js部分 -->
<script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
<script type="text/javascript" src="../assets/js/common.js?v=318"></script>
<script>
layui.use(['form', 'notice'], function () {
        var $ = layui.jquery;
        var form = layui.form;
        var notice = layui.notice;
        $.ajax({
		type : 'GET',
		url : 'ajax.php?act=msg',
		dataType : 'json',
		success : function(data) {
			if (data.qiandao==-1) {
                notice.info({
                title: '每日签到提醒！',
                message: '<a ew-href="rmb.php?id=qiandao" ew-title="每日签到">未签到，请及时签到！</b> 点击前往签到！</a>'
                ,audio:'2'
            });
			}
		},
	});
});
</script>
</body>
</html>