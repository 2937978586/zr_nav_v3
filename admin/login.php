<?php
include("../common/common.php");
if($islogin==1){
    sysmsg("您已登陆，请勿访问本页面！",2,'./',true);
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <title><?php echo $conf['name']?> - 登录中心</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport"content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="../assets/libs/layui/css/layui.css" media="all">
    <link rel="stylesheet" href="../assets/layuiadmin/admin.css" media="all">
    <link rel="stylesheet" href="../assets/layuiadmin/login.css" media="all">
</head>
<style type="text/css">
    #LAY-user-login {
        width: 100%;
        height: 100%;
        background-size: 300%;
        animation: bganimation 30s infinite;
        font-family: '@font-face';
    }
    @font-face {
        font-family: 'Nunito';
        font-style: normal;
        font-weight: 400;
        src: local('Nunito Regular'), local('Nunito-Regular'), url(/assets/fonts/XRXV3I6Li01BKofIOuaBTMnFcQIG.woff2) format('woff2');
        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB;
    }

    .FontColor {
        background-image: -webkit-linear-gradient(125deg, #29b9ff, #ff5b40);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        font-size: 2em;
        height: 3em;
        line-height: 3em;
        color: #745dff;
    }
    .LoginIcon {color: coral;cursor: pointer;}
    .LgoinBtn {background: #76e633;}
    .LgoinBtnDe {background: #CCCCCC;}
    .visitor {width: 2em;height: 2em;margin: 0em auto;box-shadow: 3px 3px 8px 0px #ccc;border-radius: 30rem;cursor: pointer;margin-top: 0em;}
</style>
<body>
<style>
    @media screen and (max-width: 788px) {
        .nbi {
            width: 94% !important;
            margin-top: -3.5em;
        }
    }
</style>
</head>
<body layadmin-themealias="dark-blue" style="margin-top: 1em;">
<div class="layadmin-user-login layadmin-user-display-show" id="LAY-user-login" style="display: none;width: 100%;height: auto;background-image: url('https://bing.img.run/uhd.php');-webkit-background-size: cover;-o-background-size: cover;">
    <div class="layadmin-user-login-main nbi" style="background-color: white;border-radius: 0.3em;opacity: 0.9;">
        <a href="/" class="layui-icon layui-icon-left" style="position: absolute;margin: 0.6em;background-image: -webkit-linear-gradient(125deg, #29b9ff, #ff5b40);-webkit-background-clip: text;-webkit-text-fill-color: transparent;"></a>
        <div class="layadmin-user-login-box layadmin-user-login-header">
            <h2 class="FontColor"><?php echo $conf['title'];?></h2>
            <p><img src="//q4.qlogo.cn/headimg_dl?dst_uin=<?php echo $conf['kfqq'];?>&spec=640" width="18" height="18"/><?php echo $conf['name'];?></p>
        </div>
        <div class="layadmin-user-login-box layadmin-user-login-body layui-form">
            <div class="layui-form-item">
                <label class="layadmin-user-login-icon layui-icon layui-icon-username"></label>
                <input type="text" id="user" name="user" placeholder="用户名" class="layui-input">
            </div>
            <div class="layui-form-item">
                <label class="layadmin-user-login-icon layui-icon layui-icon-password"></label>
                <input type="password" id="pass" name="pass" placeholder="密码" class="layui-input">
            </div>
            <div class="layui-form-item">
                <div class="layui-row">
                    <div class="layui-col-xs7">
                        <label class="layadmin-user-login-icon layui-icon layui-icon-vercode"></label>
                        <input type="text" name="zr2" id="zr2"placeholder="图片验证码" class="layui-input">
                    </div>
                    <div class="layui-col-xs5">
                        <div style="margin-left: 10px;">
                            <img id="codeimg" src="./code.php?r=<?php echo TIMESTAMP;?>" height="38" onclick="this.src='./code.php?r='+Math.random();" title="点击更换验证码" class="layadmin-user-login-codeimg">
                        </div>
                    </div>
                </div>
            </div>
            <div class="layui-form-item" style="margin-bottom: 20px;">
                <input type="checkbox" name="remember" lay-skin="primary" checked="checked" title="记住密码">
                <a onclick="saoma()" href="#" class="layadmin-user-jump-change layadmin-link" style="margin-top: 7px;">扫码登陆</a>
            </div>
            <button class="layui-btn layui-btn-fluid layui-anim layui-anim-upbit" lay-submit lay-filter="noticeBtn" style="background-color: #ff7235">登 入</button>
            <div class="layui-trans layui-form-item layadmin-user-login-other"><label>快捷登录</label>
                <a href="/"><i class="layui-icon layui-icon-login-qq LoginIcon"></i></a>
            </div>
        </div>
    </div>
    <div class="layui-trans layadmin-user-login-footer" style="color: white;">
        <p>© 2025 <a href="#" target="_blank" style="color: white;"><?php echo $conf['sitename'];?></a></p>
    </div>
</div>
<script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
<script type="text/javascript" src="../assets/js/common.js?v=318"></script>
<script type="text/javascript" src="../assets/js/qrlogin.js"></script>
<script type="text/javascript">
    layui.use(['form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        $('#qrcode').click(function () {
            $("#adminlogin").hide(500);
            $("#saoma").show(500);
        });
        $('#fanhui').click(function () {
            $("#adminlogin").show(500);
            $("#saoma").hide(500);
        });
        form.on('submit(noticeBtn)', function (data) {
            var user = $("input[name='user']").val();
            var pass = $("input[name='pass']").val();
            var zr2 = $("input[name='zr2']").val();
            admin.btnLoading('[lay-filter="noticeBtn"]','');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type: "POST",
                url: "ajax.php?act=login",
                data : {user:user,pass:pass,zr2:zr2},
                dataType: "json",
                success: function(data) {
                    layer.close(ii);
                    admin.btnLoading('[lay-filter="noticeBtn"]', false);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                        setTimeout(function(){
                            window.location.href = './';
                        },1000);
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('代码错误！', {animateInside: true, icon: 2});
                    return false;
                }
            });
            return false;
        });
    });
</script>
</body>
</html>