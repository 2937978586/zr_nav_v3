<?php

include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//发送消息
case "chat":
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    if(isset($_POST['con'])) {
        $con=addslashes($_POST['con']);
        if (!$con) {
        exit('{"code":-1,"msg":"内容不能为空！"}');
        }
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','站长发言','内容:".$con."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");	
        $DB->query("INSERT INTO `zrdao_chat`(`uid`, `user`, `qq`, `content`, `time`) VALUES ('0','".$conf['name']."','".$conf['kfqq']."','".$con."','".$ZR_time."')");
        exit('{"code":0,"msg":"发送成功！"}');
    }
break;
//获取消息
case "get_chat":
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $i=0;
    $rs=$DB->query("SELECT * FROM zrdao_chat WHERE 1 order by id asc");
    while($res = $DB->fetch($rs)) {
        $row = $DB->get_row("SELECT * FROM zrdao_user WHERE uid='{$res['uid']}' limit 1");
        if($res['uid'] != '0') {
            $tx = "<span class='htitle'>Lv".Lv($res['uid'])." 用户</span>";
        } else {
            $tx = "<span class='htitle owner'>Lv".Lv($res['uid'])." 站长</span>";
        }
        $chattime[]=$res['time'];
        if(strtotime($res['time'])-strtotime($chattime[$i-1]) > 100) {
            $data.= '<div class="tips">
        <span>'.$res['time'].'</span>
    </div>';
        }
        $i++;
        if($res['uid']==0) {
            $data.= '
 <div style="padding:5px" class="cright cmsg">
        <a onclick="see_admin"><img class="headIcon radius" ondragstart="return false;"  oncontextmenu="return false;"  src="https://q4.qlogo.cn/g?b=qq&nk='.$res["qq"].'&s=140" /></a>
        <span class="name">'.$tx.$res["user"].'</span>
        <span class="content">'.ubb_parse($res['content']).'</span>
    </div>
';
        } else {
            $data.= '
 <div style="padding:5px" class="cleft cmsg">
        <a onclick="see_user('.$res['uid'].')"><img class="headIcon radius" ondragstart="return false;"  oncontextmenu="return false;"  src="https://q4.qlogo.cn/g?b=qq&nk='.$res["qq"].'&s=140" /></a>
        <span class="name">'.$tx.$res["user"].'</span>
        <span class="content">'.ubb_parse($res['content']).'</span>
    </div>
';
        }
    }
    $result=array("code"=>0,"msg"=>"succ","data"=>$data);
    exit(json_encode($result));
break;
//查看用户权限
case 'see_user':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $uid=intval($_GET['uid']);
    $row=$DB->get_row("select * from zrdao_user where uid='".$uid."' limit 1");
    if(!$row)exit('{"code":-1,"msg":"当前用户不存在！"}');
    $qq=$row['qq'];
    $user=$row['user'];
    $rs=$DB->query("SELECT * FROM zrdao_user WHERE type=1 order by id asc");
    $data = '<style>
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
            padding-left: 0px;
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
.zr-avatar {
            display: inline-block;
            text-align: center;
            background: #ccc;
            color: #fff;
            white-space: nowrap;
            position: relative;
            overflow: hidden;
            vertical-align: middle;
            width: 32px;
            height: 32px;
            line-height: 32px;
            border-radius: 50%;
        }
.zr-avatar.zr-avatar-icon {
    font-size: 18px;
}
.zr-avatar-small {
    width: 24px;
    height: 24px;
    line-height: 24px;
    border-radius: 50%;
}
.zr-avatar-small.ivu-avatar-icon {
    font-size: 14px;
}
.console-app-group {
            padding: 16px;
            border-radius: 4px;
            text-align: left;
            background-color: #fff;
            cursor: pointer;
            display: block;
}
.console-app-group .console-app-icon {
            width: 32px;
            height: 32px;
            line-height: 32px;
            margin-bottom: 6px;
            display: inline-block;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            font-size: 32px;
            color: #69c0ff;
}
.console-app-group:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, .08);
}
.ZRyy{
  box-shadow: 0 0 20px rgba(0, 0, 0, .20);
}
.ZRbg{
  box-shadow: 0 0 20px rgba(0, 0, 0, .20);
  background-image: url(\'/assets/zr/htmlimg/auth-bj.png\');
  background-repeat: no-repeat;
}
</style><div class="layui-fluid">
  <div class="layui-col-sm12 layui-col-md12">
    <div class="layui-row layui-col-space15">
        <!-- 左 -->
        <div class="layui-col-sm12 layui-col-md3">
            <div class="layui-card ZRbg">
                <div class="layui-card-body" style="padding: 25px;">
                    <div class="text-center layui-text">
                        <div class="user-info-head" id="userInfoHead">
                            <img src="//q4.qlogo.cn/headimg_dl?dst_uin='.$qq.'&spec=100" alt=""/>
                        </div>
                    </div>
                    <div class="layui-text" style="padding-top: 30px;font-size: 16px;">
                        <div class="user-info-list-item">
                            <span class="zr-avatar zr-avatar-icon zr-avatar-small" style="color: rgb(64, 169, 255); background-color: rgb(230, 247, 255);">
<i class="layui-icon layui-icon-username"></i></span>
                            &emsp;<b>'.$user.'</b>
                        </div>
                        <div class="user-info-list-item">
                            <p><span class="zr-avatar zr-avatar-icon zr-avatar-small" style="color: #fff; background-color: #fff">
<img src="../assets/zr/htmlimg/qq.png" width="100%"></span>&emsp;<b>'.$qq.'</b></p>
                        </div>
                        <div class="user-info-list-item">
                            <p><span class="zr-avatar zr-avatar-icon zr-avatar-small" style="color: #fff; background-color: #fff">
<img src="/assets/img/moneypay.png" width="18px" /></span>&emsp;<b>'.$row['rmb'].'</b> 元</p>
                        </div>
                        <div class="user-info-list-item">
                        <div class="user-info-list-item">
                        <p><span class="zr-avatar zr-avatar-icon zr-avatar-small" style="color: rgb(235, 47, 150); background-color: rgb(255, 240, 246);">
<i class="layui-icon layui-icon-flag"></i></span>&emsp;<b>'.get_ip_city($row['ip']).'</b></p>
                        </div>
                        <div class="user-info-list-item">
                        <p><span class="zr-avatar zr-avatar-icon zr-avatar-small" style="color: rgb(146, 84, 222); background-color: rgb(249, 240, 255);">
<i class="layui-icon layui-icon-time"></i></span>&emsp;<b>'.$row['RegTime'].'</b></p>
                        </div>
                    </div>
            </div>
        </div>
        </div>
        </div>
        </div>
';
$result=array("code"=>0,"msg"=>"succ","data"=>$data,"user"=>$user);
exit(json_encode($result));
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}