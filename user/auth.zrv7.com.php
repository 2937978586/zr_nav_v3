<?php
/*
 * @Author : 孜然
 * @Url : zrv7.com
 * @Date : 2021-10-20 19:27
 * @Project : 孜然导航系统
 * @Qq : 2937978586
 */
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='grzx'){
require_once 'head.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>个人中心</title>
    <link rel="stylesheet" href="../assets/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        /* 用户信息 */
        .user-info-head {
            width: 110px;
            height: 110px;
            line-height: 110px;
            position: relative;
            display: inline-block;
            border: 2px solid #eee;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            margin: 0 auto;
        }

        .user-info-head:hover:after {
            content: '\e681';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            color: #fff;
            background-color: rgba(0, 0, 0, 0.3);
            font-size: 28px;
            padding-top: 2px;
            font-style: normal;
            font-family: layui-icon;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .user-info-head img {
            width: 110px;
            height: 110px;
        }

        .user-info-list-item {
            position: relative;
            padding-bottom: 8px;
        }

        .user-info-list-item > .layui-icon {
            position: absolute;
        }

        .user-info-list-item > p {
            padding-left: 30px;
        }

        .layui-line-dash {
            border-bottom: 1px dashed #ccc;
            margin: 15px 0;
        }

        /* 基本信息 */
        #userInfoForm .layui-form-item {
            margin-bottom: 25px;
        }

        /* 账号绑定 */
        .user-bd-list-item {
            padding: 14px 60px 14px 10px;
            border-bottom: 1px solid #e8e8e8;
            position: relative;
        }

        .user-bd-list-item .user-bd-list-lable {
            color: #333;
            margin-bottom: 4px;
        }

        .user-bd-list-item .user-bd-list-oper {
            position: absolute;
            top: 50%;
            right: 10px;
            margin-top: -8px;
            cursor: pointer;
        }

        .user-bd-list-item .user-bd-list-img {
            width: 48px;
            height: 48px;
            line-height: 48px;
            position: absolute;
            top: 50%;
            left: 10px;
            margin-top: -24px;
        }

        .user-bd-list-item .user-bd-list-img + .user-bd-list-content {
            margin-left: 68px;
        }
    </style>
</head>
<body>
<!-- 正文开始 -->
<div class="layui-fluid">
    <div class="layui-row layui-col-space15">
        <!-- 左 -->
        <div class="layui-col-sm12 layui-col-md3">
            <div class="layui-card">
                <div class="layui-card-body" style="padding: 25px;">
                    <div class="text-center layui-text">
                        <div class="user-info-head" id="userInfoHead">
                        <img src="//q4.qlogo.cn/headimg_dl?dst_uin=<?php echo $userrow['qq'];?>&spec=100" alt=""/>
                        </div>
                        <h2 style="padding-top: 20px;"><?php echo $userrow['user'];?></h2>
                        <p style="padding-top: 8px;">你好我叫，<?php echo $userrow['user'];?></p>
                    </div>
                    <div class="layui-text" style="padding-top: 30px;">
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-username"></i>
                            <p><?php echo $conf['admin_user'];?></p>
                        </div>
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-release"></i>
                            <p>
                            <?php 
//站点等级
if($userrow['power']==0){
$ZR="普通用户";
}else if ($userrow['power']==1) {
$ZR="至尊会员";
}else if ($userrow['power']==2) {
$ZR="平台管理";
}
echo $ZR;
?>                            
                            </p>
                        </div>
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-location"></i>
                            <p><?php echo $Log_city?></p>
                        </div>
                    </div>
                    <div class="layui-line-dash"></div>
                    <h3>标签</h3>
                    <div class="layui-badge-list" style="padding-top: 6px;">
                        <span class="layui-badge layui-bg-gray">孜然导航系统</span>
                        <span class="layui-badge layui-bg-gray">孜然授权系统</span>
                        <span class="layui-badge layui-bg-gray">孜然防红系统</span>
                        <span class="layui-badge layui-bg-gray">孜然免挂码支付</span>
                        <span class="layui-badge layui-bg-gray">PHP</span>
                        <span class="layui-badge layui-bg-gray">QQ2937978586</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- 右 -->
        <div class="layui-col-sm12 layui-col-md9">
            <div class="layui-card">
        <div class="layui-col-sm12 layui-col-md9">
            <div class="layui-card">
                <!-- 选项卡开始 -->
                <div class="layui-tab layui-tab-brief" lay-filter="userInfoTab">
                    <ul class="layui-tab-title">
                        <li class="layui-this">基本信息</li>
                        <li>账号绑定</li>
                    </ul>
                    <div class="layui-tab-content">
                        <!-- tab1 -->
                        <div class="layui-tab-item layui-show">
                            <form class="layui-form" id="userInfoForm" lay-filter="userInfoForm"
                                  style="max-width: 400px;padding: 25px 10px 0 0;">
                                <div class="layui-form-item">
                                <label class="layui-form-label layui-form-required">UID:</label>
                                    <div class="layui-input-block">
                                        
                                            <input value="<?php echo $userrow['uid']; ?>" class="layui-input" disabled/>
                                        
                                    </div>
                                </div>
                                <div class="layui-form-item">
                                    <label class="layui-form-label layui-form-required">用户名:</label>
                                    <div class="layui-input-block">
                                        
                                            <input value="<?php echo $userrow['user']; ?>" class="layui-input" disabled/>
                                        
                                    </div>
                                </div>
                                 <div class="layui-form-item">
                                    <label class="layui-form-label layui-form-required">ＱＱ:</label>
                                    <div class="layui-input-block">
                                        <input value="<?php echo $userrow['qq'];?>" class="layui-input" disabled/>
                                    </div>
                                </div>
                                <div class="layui-form-item">
                                <label class="layui-form-label layui-form-required">邮箱:</label>
                                    <div class="layui-input-block">
                                        <input value="<?php echo $userrow['email'];?>" class="layui-input" disabled/>
                                    </div>
                                </div>
                                
                                <div class="layui-form-item">
                                <label class="layui-form-label">余额:</label>
                                    <div class="layui-input-block">
                                        
                                            <input value="<?php echo $userrow['rmb']; ?>" class="layui-input" disabled/>
                                        
                                    </div>
                                </div>
                                <div class="layui-form-item">
                                <label class="layui-form-label layui-form-required">常用IP:</label>
                                    <div class="layui-input-block">
                                        
                                            <input value="<?php echo $Log_clientip?>" class="layui-input" disabled/>
                                        
                                    </div>
                                </div>
                                
                            </form>
                        </div>
                        <!-- tab1 -->
                        <div class="layui-tab-item" style="padding-bottom: 20px;">
                            <div class="user-bd-list layui-text">
                                
                                <div class="user-bd-list-item">
                                    <div class="user-bd-list-lable">密保邮箱</div>
                                    <div class="user-bd-list-text">已绑定邮箱：<?php echo $userrow['email'];?></div>
                                </div>
                                <div class="user-bd-list-item">
                                    <div class="user-bd-list-img">
                                        <i class="layui-icon layui-icon-login-qq"
                                           style="color: #3492ED;font-size: 48px;"></i>
                                    </div>
                                    <div class="user-bd-list-content">
                                        <div class="user-bd-list-lable">绑定QQ</div>
                                        <div class="user-bd-list-text"><?php echo $userrow['qq'];?> </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <!-- //选项卡结束 -->
            </div>
        </div>
    </div>
</div>

<!-- js部分 -->
<script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
<script type="text/javascript" src="../assets/js/common.js?v=318"></script>
<script>
    layui.use(['layer', 'form', 'element', 'admin'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var form = layui.form;
        var element = layui.element;
        var admin = layui.admin;

        /* 选择头像 */
        $('#userInfoHead').click(function () {
            admin.cropImg({
                imgSrc: $('#userInfoHead>img').attr('src'),
                onCrop: function (res) {
                    $('#userInfoHead>img').attr('src', res);
                    parent.layui.jquery('.layui-layout-admin>.layui-header .layui-nav img.layui-nav-img').attr('src', res);
                }
            });
        });
    });
</script>
</body>
</html>
<?php
} else if ($id=='pwd') {
$title='修改密码';
require_once 'head.php';
?>
<div class="layui-fluid">
<div class="layui-card" id="loading">
<div class="layui-card-header">用户账号密码配置</div>
<div class="layui-card-body">
<form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
<div class="layui-form-item">
<label class="layui-form-label">用户名</label>
<div class="layui-input-block">
<input type="text" name="user" value="<?php echo $userrow['user']; ?>" class="layui-input" />
</div>
</div>

<div class="layui-form-item">
<label class="layui-form-label">旧密码</i></label>
<div class="layui-input-block">
<input type="text" name="oldpwd" class="layui-input" placeholder="旧密码" lay-required/>
</div>
<br/>


<div class="layui-form-item">
<label class="layui-form-label">
<i class="layui-icon layui-icon-password"></i>
</label>
<div class="layui-input-block">
<input type="text" name="newpwd" class="layui-input" placeholder="新密码，最少六位" id="newpwd" onfocus=" passwordClear()" onblur="pwdComplex(),passwordValidate()" onkeyup="pwdComplex()" lay-required/>
</div>
<br/>

<div class="layui-form-item">
<label class="layui-form-label">重输密码</label>
<div class="layui-input-block">
<input type="text" name="newpwd2" class="layui-input" placeholder="请重新输入新密码"/>
</div>
</div>

<div class="layui-progress layui-progress-big" lay-filter="demo" lay-showPercent="true">
<span class="cinnerprogress" id="innerprogress" lay-percent="0%">
</span>
</div>
<br>

<div class="layui-form-item layui-row layui-col-space10 ">
<div class="layui-col-md2">
<button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="account">&emsp;提交&emsp;</button></div>
<div class="layui-col-md2">
<button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置&emsp;</button></div>
</div>
</form>
</div>
</div>
</div>
</div>
<script type="text/javascript">
layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var laydate = layui.laydate;
    var admin = layui.admin;
    var notice = layui.notice;
    laydate.render({
        elem: '#updatetime'
    });
    form.on('submit(account)', function (data) {
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        admin.btnLoading('[lay-filter="account"]',' 修改中');
        $.post('ajax.php?act=account', data.field, function (data) {
            layer.close(ii);
            admin.btnLoading('[lay-filter="account"]', false);
            if(data.code == 0){
                notice.msg(data.msg, {animateInside: true, icon: 1});
                top.location.replace(location.href = './login.php');
            } else {
                notice.msg(data.msg, {animateInside: true, icon: 2});
            }
        });
        return false;
    });
});
</script>
<script>
layui.use(['form', 'element','jquery', 'admin', 'notice'], function () {
var form = layui.form;
var $ = layui.jquery;
var admin = layui.admin;
var notice = layui.notice;
var element = layui.element;
 $('#formreset').click(function () {
document.getElementById("formBasForm").reset();
notice.msg('重置表单成功！', {icon: 1});
});
 
 window.pwdComplex = function() //用于判断密码强度的
{
var pwdobj=document.getElementById("newpwd"); //获取密码输入框对象
var pwdprogress=document.getElementById("innerprogress"); //获取span标签对象
var regxs = new Array();//定义一个数组用于存放不同的正则表达式
regxs[0]=/[^a-zA-Z0-9_]/g;
regxs[1]=/[a-z]/g;
regxs[2]=/[0-9]/g;
regxs[3]=/[A-Z]/g;
var val = pwdobj.value;//获取用户输入的密码
var len = val.length;//获取用户输入的密码长度
var sec = 0; //定义一个变量用于存放密码强度
if (len >= 6) //用于判断用户输入的密码强度
{ // 至少六个字符
for (var i = 0; i < regxs.length; i++) //遍历所有正则表达式，检测用户输入的密码符合哪些正则表达式，如果符合则强度+1
{
if (val.match(regxs[i]))
{
sec++;
}
}
}
if(sec==0) //通过不同的密码强度调用不同的样式
{

//setAttribute("class", "className")中class是指改变class这个属性，所以要带引号，className是span标签的类名，也是对应的样式名
pwdprogress.setAttribute("class","layui-progress-bar");
element.progress('demo', '0%');
}
else if(sec==1)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-red");
element.progress('demo', '10%');
}
else if(sec==2)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-orange");
element.progress('demo', '40%');
}
else if(sec==3)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-blue");
element.progress('demo', '70%');
}
else if(sec==4)
{

pwdprogress.setAttribute("class","layui-progress-bar");
element.progress('demo', '100%');
}
}

});
</script>
<?php } ?>