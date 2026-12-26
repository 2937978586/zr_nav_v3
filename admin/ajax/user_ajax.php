<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
switch($act){
//用户table表单
case 'UserList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type=='0') {
    $sql = " uid like '%" . $content . "%' or user like '%" . $content . "%' or qq like '%" . $content . "%' or ip like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " uid like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " qq like '%" . $content . "%'";
    } else if ($type==4) {
    $sql = " ip like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_user WHERE {$sql} order by uid desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $rows['rmb']=$rows['rmb'].' 元';
    if ($rows['power']==0) {
    $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-gray">普通用户</span>';
    } else if ($rows['power']==1) {
    $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">至尊会员</span>';
    } else if ($rows['power']==2) {
    $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">平台管理</span>';
    }
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['uid'] . '" lay-filter="switchTest" lay-text="正常|封禁" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['uid'] . '" lay-filter="switchTest" lay-text="正常|封禁"/>';
    }
    if (!$rows['LogTime']) {
    $rows['LogTime']='0000-00-00 00:00';
    } else {
    $rows['LogTime']=$rows['LogTime'];
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_user WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加用户
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $user=daddslashes($_POST['user']);
    $pwd=daddslashes($_POST['pwd']);
    $rmb=daddslashes($_POST['rmb']);
    $qq=daddslashes($_POST['qq']);
    $email=daddslashes($_POST['email']);
    $power=daddslashes($_POST['power']);
    $type=daddslashes($_POST['type']);
    $rows = $DB->get_row("select * from zrdao_user where user='" . $user . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该用户名已存在！"}');
    }
    $emails = $DB->get_row("select * from zrdao_user where email='" . $email . "' limit 1");
    if ($emails) {
       exit('{"code":-1,"msg":"该邮箱已存在！"}');
    }
    if (!$user) {
        exit('{"code":-1,"msg":"用户名不能为空！"}');
    } else if (!$pwd) {
        exit('{"code":-1,"msg":"用户密码不能为空！"}');
    } else if (strlen($pwd)<6) {
        exit('{"code":-1,"msg":"用户密码不能小于6位数！"}');
	} else if (strlen($qq) > 11 || strlen($qq) < 5 || !preg_match('/^[0-9]+$/',$qq)) {
        exit('{"code":-1,"msg":"QQ格式错误！"}');
    } else if (!$email) {
        exit('{"code":-1,"msg":"邮箱不能为空！"}');
    } else if (!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/', $email)) {
        exit('{"code":-1,"msg":"邮箱填写格式错误！"}');
    } else if (!$rmb or $rmb<0) {
        exit('{"code":-1,"msg":"余额设置不规范！"}');
    }
    $sql = "insert into `zrdao_user` (`user`,`pwd`,`rmb`,`qq`,`email`,`power`,`type`,`ip`,`RegTime`) values ('" . $user . "','" . $pwd . "','" . $rmb . "','" . $qq . "','" . $email . "','" . $power . "','" . $type . "','" . $Log_clientip . "','" . $ZR_time . "')";
    if ($DB->query($sql)) {
       exit('{"code":0,"msg":"添加用户'.$user.'成功！"}');
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加用户','用户名|".$user."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
    $mail_name=$email;
    $sub = '【用户注册】| '.$conf['name'];
    $text = '用户名：'.$user.'<br />密码：'.$pwd.'';//发送的信息
    $msg = youfas($sub,$text);
    send_mail($mail_name,$sub,$msg);
    } else {
       exit('{"code":-1,"msg":"添加用户'.$user.'失败！' . $DB->error().'"}');
    }
break;
//单条删除用户
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $uid=intval($_GET['uid']);
    $row=$DB->get_row("SELECT * FROM zrdao_user WHERE uid='{$uid}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该用户记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_user WHERE uid='$uid' limit 1";
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除用户','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//修改用户
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $uid=intval($_GET['uid']);    
    $user=daddslashes($_POST['user']);
    $pwd=daddslashes($_POST['pwd']);
    $rmb=daddslashes($_POST['rmb']);
    $qq=daddslashes($_POST['qq']);
    $email=daddslashes($_POST['email']);
    $power=daddslashes($_POST['power']);
    $type=daddslashes($_POST['type']);
    if (!$user) {
        exit('{"code":-1,"msg":"用户名不能为空！"}');
    } else if (!$pwd) {
        exit('{"code":-1,"msg":"用户密码不能为空！"}');
    } else if (strlen($pwd)<6) {
        exit('{"code":-1,"msg":"用户密码不能小于6位数！"}');
	} else if (strlen($qq) > 11 || strlen($qq) < 5 || !preg_match('/^[0-9]+$/',$qq)) {
        exit('{"code":-1,"msg":"QQ格式错误！"}');
    } else if (!$email) {
        exit('{"code":-1,"msg":"邮箱不能为空！"}');
    } else if (!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/', $email)) {
        exit('{"code":-1,"msg":"邮箱填写格式错误！"}');
    } else if (!$rmb or $rmb<0) {
        exit('{"code":-1,"msg":"余额设置不规范！"}');
    }
    $sql="update `zrdao_user` set `user` ='{$user}',`pwd` ='{$pwd}',`rmb` ='{$rmb}',`qq` ='{$qq}',`email` ='{$email}',`power` ='{$power}',`type` ='{$type}' where `uid`='{$uid}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改用户','UID:".$uid."修改成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//重置密码
case 'Cz_Pwd':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $uid=intval($_GET['uid']);
    $row=$DB->get_row("SELECT * FROM zrdao_user WHERE uid='{$uid}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该用户记录不存在！"}');
    } else if ($row['pwd'] == 123456) {
        exit('{"code":-1,"msg":"该用户的密码已是初始密码！"}');
    } else {
        $sql="update `zrdao_user` set `pwd` ='123456' where `uid`='{$uid}'";
        if($DB->query($sql)){
            exit('{"code":0,"msg":"已将该用户的密码重置为123456[初始密码]"}');
        } else {
            exit('{"code":-1,"msg":"重置密码失败！' . $DB->error().'"}');
        }
    }
break;
//改变用户状态
case 'UserSetorder':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_user set type='$type' where uid='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//结束
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}