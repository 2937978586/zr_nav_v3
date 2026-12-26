<?php

include("../common/common.php"); //引入核心文件
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
$city = get_ip_city($clientip);
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//消息通知
case 'msg':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($conf['qiandao_open']==1 && $conf['qiandao_msg']==1) {
    $day = date("Y-m-d");
    $lastday = date("Y-m-d",strtotime("-1 day"));
    if (!$row = $DB->get_row("SELECT * FROM mudao_qiandao WHERE uid='{$userrow['uid']}' and date='$day' order by id desc limit 1")) {
	$qiandao=-1;
    }
    }
	exit('{"qiandao":"'.$qiandao.'"}');
break;
//编辑器图片上传
case 'zr_img':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
	$filename = md5_file(daddslashes($_FILES['file']['tmp_name'])).'.png'; //加密文件
	$fileurl = '/assets/ZRpost_img/'.$filename;
    if (copy(daddslashes($_FILES['file']['tmp_name']), ROOT.$fileurl)) { //上传成功
    $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','文章图片上传','图片:".$fileurl."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    $imgurl=0;
    $fileurls=$fileurl;
    } else if (!copy(daddslashes($_FILES['file']['tmp_name']), ROOT.$fileurl)) {
    $imgurl=-1;//上传失败，请稍后重新上传！
    $fileurls='';
    } else {
    $imgurl=-2;//上传失败，请确保有本地写入权限！
    $fileurls='';
    }
    echo json_encode(array('location' => $fileurls));
break;
//登录检测
case 'login':
    if($islogin2==1)exit('{"code":-1,"msg":"你已登录！"}');
    $verifycode = 1;//验证码开关
	$user=daddslashes($_POST['user']);
	$pwd=daddslashes($_POST['pwd']);
    $email=daddslashes($_POST['email']);
    $zr1=daddslashes($_POST['zr1']);
    $zr2=daddslashes($_POST['zr2']);
    $verifycode=1;
    $coderow=$DB->get_row("select * from mudao_code where code='".$zr1."' and email='".$email."' order by id desc limit 1");
	//黑名单API（防狗）
    $ip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
    if ($ip_row) {
    exit('{"code":-1,"msg":"'.$ip_row['content'].'"}');
    }
	$row = $DB->get_row("SELECT * FROM mudao_user WHERE user='$user' limit 1");
    if (!$user) {
        exit('{"code":-1,"msg":"用户名不能为空"}');
    } else if (!$pwd) {
        exit('{"code":-1,"msg":"密码不能为空！"}');
    } else if ($conf['user_code']==2) {
    if (!$zr1) {
        exit('{"code":-1,"msg":"邮箱验证码不能为空！"}');
    } else if (!$coderow) {
       exit('{"code":-1,"msg":"验证码不存在或错误！"}');
	} else if ($coderow['editime']<TIMESTAMP-120) {
       exit('{"code":-1,"msg":"邮箱验证码已过期！"}');
    }
    } else if ($conf['user_code']==1) {
    if (!$zr2) {
        exit('{"code":-1,"msg":"图片验证码不能为空！"}');
    } else if ($verifycode==1 && (!$zr2 || strtolower($zr2) != $_SESSION['vc_admin_code'])) {
	    unset($_SESSION['vc_admin_code']);
        exit('{"code":-1,"msg":"图形验证码错误！"}');
    }
    }
	if($row['user']==$user && $row['pwd']==$pwd){
	if ($row['type']==0) {
    exit('{"code":1,"msg":"用户已被封禁！"}');	
	}
	$session=md5($user.$pwd.$password_hash);
	$token=authcode("{$user}\t{$session}", 'ENCODE', SYS_KEY);
	setcookie("user_token", $token, time() + 604800);
    $mail_name=$row['email'];
	$sub = $conf['name'].' - 登录提示';
    $text = '您的用户账号在孜然导航系统被登录了，请确认是否为本人操作，操作时间：'.$ZR_time.'IP地址：'.$Log_clientip.'';//发送的信息
    $msg = youfas($sub,$text);
    send_mail($mail_name,$sub,$msg);
    $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','用户登录','用户名:".$user."|成功登录','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
	$DB->query("update `mudao_user` set `ip` ='{$Log_clientip}',`LogTime` ='{$ZR_time}' where `user`='{$user}'");
	$DB->query("update `mudao_code` set `type` ='1',`time` ='{$ZR_time}' where `code`='{$zr1}'");
    exit('{"code":0,"msg":"尊敬的' . $user . ',欢迎回来！"}');
	}else{
    exit('{"code":1,"msg":"用户名或密码不正确！"}');
	}
break;
//注销登录
case 'out':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','用户注销登录','用户名:".$userrow['user']."|注销成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
	$session=md5($user.$pwd.$password_hash);
	$token=authcode("{$user}\t{$session}", 'ENCODE', SYS_KEY);
	setcookie("user_token", $token, time() - 604800);
    exit('{"code":0,"msg":"注销登录成功！"}');
break;
//注册用户
case 'reg':
    if($conf['reg_open']!=1)exit('{"code":-1,"msg":"站点未开启注册用户权限！"}');
    $user=daddslashes($_POST['user']);
    $pwd=daddslashes($_POST['pwd']);
    $qq=daddslashes($_POST['qq']);
    $email=daddslashes($_POST['email']);
    $zr1=daddslashes($_POST['zr1']);
    $zr2=daddslashes($_POST['zr2']);
    $verifycode=1;
    $rows = $DB->get_row("select * from mudao_user where user='" . $user . "' limit 1");
    $emails = $DB->get_row("select * from mudao_user where email='" . $email . "' limit 1");
    $qqs = $DB->get_row("select * from mudao_user where qq='" . $qq . "' limit 1");
    $coderow=$DB->get_row("select * from mudao_code where code='".$zr1."' and email='".$email."' order by id desc limit 1");
    $checkcip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
    if ($checkcip_row) {
       exit('{"code":-1,"msg":"'.$checkcip_row['content'].'"}');
    }
    if ($rows) {
       exit('{"code":-1,"msg":"该用户名已存在！"}');
    } else if ($emails) {
       exit('{"code":-1,"msg":"该邮箱已存在！"}');
    } else if ($qqs) {
       exit('{"code":-1,"msg":"该QQ已存在！"}');
    }
    if (!$user) {
        exit('{"code":-1,"msg":"用户名不能为空！"}');
    } else if (!$pwd) {
        exit('{"code":-1,"msg":"密码不能为空！"}');
	} else if (strlen($pwd)<6) { //如果密码小于6
        exit('{"code":-1,"msg":"密码不能小于6位数！"}');
    } else if (!$qq) {
        exit('{"code":-1,"msg":"QQ号不能为空！"}');
	} else if (strlen($qq) > 11 || strlen($qq) < 5 || !preg_match('/^[0-9]+$/',$qq)) {
        exit('{"code":-1,"msg":"QQ格式错误！"}');
    } else if (!$email) {
        exit('{"code":-1,"msg":"邮箱不能为空！"}');
    } else if (!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/', $email)) {
        exit('{"code":-1,"msg":"邮箱填写格式错误！"}');
    } else if ($conf['user_code']==2) {
    if (!$zr1) {
        exit('{"code":-1,"msg":"邮箱验证码不能为空！"}');
    } else if (!$coderow) {
       exit('{"code":-1,"msg":"验证码不存在或错误！"}');
	} else if ($coderow['editime']<TIMESTAMP-120) {
       exit('{"code":-1,"msg":"邮箱验证码已过期！"}');
    }
    } else if ($conf['user_code']==1) {
    if (!$zr2) {
        exit('{"code":-1,"msg":"图片验证码不能为空！"}');
    } else if ($verifycode==1 && (!$zr2 || strtolower($zr2) != $_SESSION['vc_admin_code'])) {
	    unset($_SESSION['vc_admin_code']);
        exit('{"code":-1,"msg":"图形验证码错误！"}');
    }
    }
    $sql = "insert into `mudao_user` (`user`,`pwd`,`rmb`,`qq`,`email`,`power`,`type`,`ip`,`RegTime`) values ('" . $user . "','" . $pwd . "','" . $conf['set_user_rmb'] . "','" . $qq . "','" . $email . "','" . $conf['power_open'] . "','1','" . $Log_clientip . "','" . $ZR_time . "')";
    if ($DB->query($sql)) {
       $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','注册用户','用户名|".$user."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
	   $DB->query("update `mudao_code` set `type` ='1',`time` ='{$ZR_time}' where `code`='{$zr1}'");
       $DB->query("update `mudao_user` set `LogTime` ='{$ZR_time}' where `user`='{$user}'");
       $mail_name=$email;
       $sub = '【用户注册】| '.$conf['name'];
       $text = '用户名：'.$user.'<br />密码：'.$pwd.'';//发送的信息
       $msg = youfas($sub,$text);
       send_mail($mail_name,$sub,$msg);
	   $session=md5($user.$pwd.$password_hash);
	   $token=authcode("{$user}\t{$session}", 'ENCODE', SYS_KEY);
	   setcookie("user_token", $token, time() + 604800);
       exit('{"code":0,"msg":"注册成功！"}');
    } else {
       exit('{"code":-1,"msg":"注册失败！' . $DB->error().'"}');
    }
break;
//注册发信
case 'sendcode':
	$email=daddslashes($_POST['email']);
    $type=daddslashes($_GET['type']);
	//黑名单API（防狗）
    $ip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
    if ($ip_row) {
    exit('{"code":-1,"msg":"'.$ip_row['content'].'"}');
    }
	if(isset($_SESSION['admin_login_mail']) && $_SESSION['admin_login_mail']>TIMESTAMP-60){
		exit('{"code":-1,"msg":"请1分钟后在发送验证码！"}');
	}
	if (!$email) {
		exit('{"code":-1,"msg":"邮箱不能为空！"}');
    } else if (!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/', $email)) {
        exit('{"code":-1,"msg":"邮箱填写格式错误！"}');
    }
	if ($type=='user') { //注册，不判断邮箱存在
    $row = $DB->get_row("SELECT * FROM mudao_user WHERE email='".$email."' limit 1");
    if(!$row){
        exit('{"code":-1,"msg":"邮箱不存在！"}');
    }
    } else if ($type=='pwd') {
    $row = $DB->get_row("SELECT * FROM mudao_user WHERE email='".$email."' limit 1");
    if(!$row){
        exit('{"code":-1,"msg":"邮箱不存在！"}');
    }
    }
    $mail_name=$email;
	$sub = $conf['name'].' - 验证码获取';
	$code = rand(1111111,9999999);//6位随机验证码
	$text = '您的验证码是：'.$code;//发送的信息
    $msg = youfas($sub,$text);
    $result = send_mail($mail_name,$sub,$msg);
    send_mail($mail_name,$sub,$msg);
    if ($type=='reg') {
	if ($result==1) {
	   $DB->query("insert into `mudao_code` (`email`,`code`,`leixing`,`ip`,`type`,`editime`,`time`) values ('".$email."','".$code."','".$ZR_uid."游客注册用户','".$Log_clientip."','0','".TIMESTAMP."','".$ZR_time."')");
	   $_SESSION['admin_login_mail']=TIMESTAMP;
       exit('{"code":0,"msg":"发送成功，请查收邮箱！"}');
	} else {
       exit('{"code":-1,"msg":"发送失败！"}');
	}
    } else if ($type=='user') {
	if ($result==1) {
	   $DB->query("insert into `mudao_code` (`email`,`code`,`leixing`,`ip`,`type`,`editime`,`time`) values ('".$email."','".$code."','".$ZR_uid."用户登录后台','".$Log_clientip."','0','".TIMESTAMP."','".$ZR_time."')");
	   $_SESSION['admin_login_mail']=TIMESTAMP;
       exit('{"code":0,"msg":"发送成功，请查收邮箱！"}');
	} else {
       exit('{"code":-1,"msg":"发送失败！"}');
	}
    } else if ($type=='pwd') {
	if ($result==1) {
	   $DB->query("insert into `mudao_code` (`email`,`code`,`leixing`,`ip`,`type`,`editime`,`time`) values ('".$email."','".$code."','".$ZR_uid."用户密码找回','".$Log_clientip."','0','".TIMESTAMP."','".$ZR_time."')");
	   $_SESSION['admin_login_mail']=TIMESTAMP;
       exit('{"code":0,"msg":"发送成功，请查收邮箱！"}');
	} else {
       exit('{"code":-1,"msg":"发送失败！"}');
	}
    }
break;
//找回密码
case 'zhaohui':
	//黑名单API（防狗）
    $ip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
    if ($ip_row) {
    exit('{"code":-1,"msg":"'.$ip_row['content'].'"}');
    }
	$email=daddslashes($_POST['email']);
	$zr1=daddslashes($_POST['zr1']);
    $code=$DB->get_row("select * from mudao_code where email='".$email."' and code='".$zr1."' order by id desc limit 1");
    $user=$DB->get_row("select * from mudao_user where email='".$email."' order by uid desc limit 1");
	if (!$email) {
    exit('{"code":-1,"msg":"邮箱不能为空！"}');
	} else if (!$user) {
    exit('{"code":-1,"msg":"不存在此邮箱！"}');
	} else if (!$zr1) {
    exit('{"code":-1,"msg":"邮箱验证码不能为空！"}');
	} else if (!$code) {
    exit('{"code":-1,"msg":"邮箱验证码不正确！"}');
	} else if ($code['editime']<TIMESTAMP-120) {
    exit('{"code":-1,"msg":"邮箱验证码已过期！"}');
    }
    $mail_name=$email;
	$sub = $conf['name'].' - 密码找回';
    $text = '用户名：'.$user['user'].'<br />密码：'.$user['pwd'].'<br />时间：'.$ZR_time.'<br />IP地址：'.$Log_clientip.'<br />登录地址：'.$httpdomain.'/user<br />';//发送的信息
    $msg = youfas($sub,$text);
    send_mail($mail_name,$sub,$msg);
    $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','密码找回','邮箱".$email."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
	$DB->query("update `mudao_code` set `type` ='1',`time` ='{$ZR_time}' where `code`='{$zr1}'");
    exit('{"code":0,"msg":"用户名：'.$user['user'].'<br />密码：'.$user['pwd'].'"}');
break;
//在线支付
case 'recharge':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $money=daddslashes($_POST['money']);
    if (!$money) {
        exit('{"code":-1,"msg":"请输入要充值的金额！"}');  
    } else if (!is_numeric($money) || $money < 0) {
        exit('{"code":-1,"msg":"输入金额异常！"}');
    } else if ($money<$conf['set_user_rmbs']) {
        exit('{"code":-1,"msg":"最低充值金额不能低于'.$conf['set_user_rmbs'].'元！"}');
    } else {
            $trade_no = date("YmdHis") . mt_rand(111, 999);
            $name = '余额充值 - ' . $money . '元';
            if ($DB->query("insert into `mudao_pay` (`trade_no`,`othertype`,`name`,`money`,`ip`,`uid`,`addtime`,`status`) values ('" . $trade_no . "','buyye', '" . $name . "', '" . $money . "', '" . $Log_clientip . "', '" . $userrow['uid'] . "', '" . $ZR_time . "', 0)")) {
                $result = array(
                    'status' => 1, //支付返回值是1
                    'message' => '订单提交成功',
                    'trade_no' => $trade_no,
                    'money' => $money
                );
            } else {
                $result = array(
                    'status' => 0,
                    'message' => '订单提交失败'
                );
            }
        echo json_encode($result); //返回值
    }
break;
//升级权限
case 'up_power':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id = daddslashes($_POST['id']);
    $power = daddslashes($_POST['power']);
    if ($power != '1' and $power != '2') exit('{"code":-1,"msg":"权限错误！"}');
    if ($userrow['power'] == '2') {
       exit('{"code":-1,"msg":"当前程序您已是最高权限，无法升级！"}');
    }
    if ($userrow['power'] >= $power) {
        exit('{"code":-1,"msg":"请选择高于当前程序权限的权限！"}');
    }
    if ($power == '1') { //至尊会员
       if ($userrow['rmb'] < $conf['set_user_power1']) {
        exit('{"code":-1,"msg":"您的余额不足，还差' . ($conf['set_user_power1'] - $userrow['rmb']) . '元，请充值！"}');
    }
    if ($DB->query("update `mudao_user` set `rmb` =rmb-'{$conf['set_user_power1']}' where `uid`='{$userrow['uid']}'")) {
       $DB->query("update `mudao_user` set `power` ='1' where `uid`='{$userrow['uid']}'");
       $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','自助升级权限','扣除人民币:".$conf['set_user_power1']."元|等级:至尊会员','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
       exit('{"code":0,"msg":"升级成功，本次扣除<b>' . $conf['set_user_power1'] . '</b>元"}');
    } else {
         exit('{"code":-1,"msg":"升级失败！' . $DB->error() . '"}');
    }
    } else if ($power == '2') { //平台管理
    if ($userrow['power'] == 1) {
       $uprmb = $conf['set_user_power2'] - $conf['set_user_power1'];
    } else {
       $uprmb = $conf['set_user_power2'];
    }
    if ($userrow['rmb'] < $uprmb) {
       exit('{"code":-1,"msg":"您的余额不足，还差' . ($uprmb - $userrow['rmb']) . '元，请充值！"}');
    }
    if ($DB->query("update `mudao_user` set `rmb`=rmb - '$uprmb' where `uid`='{$userrow['uid']}'")) {
       $DB->query("update `mudao_user` set `power` ='2' where `uid`='{$userrow['uid']}'");
       $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','自助升级权限','自助升级平台管理','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
       exit('{"code":0,"msg":"升级成功，本次扣除<b>' . $uprmb . '</b>元"}');
    } else {
        exit('{"code":-1,"msg":"升级失败！' . $DB->error() . '"}');
    }
    }
break;
//修改密码
case 'account':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $user=$_POST['user'];
    $oldpwd=$_POST['oldpwd'];
    $newpwd=$_POST['newpwd'];
    $newpwd2=$_POST['newpwd2'];
    $users=$DB->get_row("SELECT * FROM mudao_user WHERE user='{$user}' limit 1");
    $oldpwds=$DB->get_row("SELECT * FROM mudao_user WHERE pwd='{$oldpwd}' limit 1");
	if (!$user){ //如果管理员账号为空
        exit('{"code":-1,"msg":"用户名不能为空！"}');
    } else if (!$users) {
        exit('{"code":-1,"msg":"用户名不存在！"}');			
	} else if (!$oldpwd) { //如果旧密码为空
        exit('{"code":-1,"msg":"旧密码不能为空！"}');			
	} else if (!$oldpwds) { //如果旧密码不等于当前密码
        exit('{"code":-1,"msg":"旧密码错误！"}');			
	} else if (!$newpwd) { //如果新密码为空
        exit('{"code":-1,"msg":"新密码为空！"}');
	} else if (strlen($newpwd)<6) { //如果密码小于6
        exit('{"code":-1,"msg":"密码不能小于6位数！"}');
	} else if ($newpwd==$oldpwd) { //如果新密码等于旧密码，毕竟有人就是这么贱
        exit('{"code":-1,"msg":"禁止新旧密码一致！"}');
	} else if (!$newpwd2) { //如果重输为空
        exit('{"code":-1,"msg":"重输密码不能为空！"}');
	} else if ($newpwd2!=$newpwd) { //如果重输密码不等于新密码
        exit('{"code":-1,"msg":"两次输入的密码不一致！"}');
	}
    $zr="update `mudao_user` set `user` ='{$user}',`pwd` ='{$newpwd}' where `uid`='{$userrow['uid']}'";
	if ($DB->query($zr)) {
       $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','用户修改密码','用户名:".$user."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
    exit('{"code":0,"msg":"修改成功，请重新登录！"}');
    } else {
    exit('{"code":-1,"msg":"修改失败['.$DB->error().']"}');
    }
break;
//签到
case 'qiandao':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($conf['qiandao_open'] == 0) exit('{"code":-1,"msg":"当前站点未开启签到功能"}');
    $day = date("Y-m-d");
    $lastday = date("Y-m-d", strtotime("-1 day"));
    if ($DB->get_row("SELECT * FROM mudao_qiandao WHERE uid='{$userrow['uid']}' and date='$day' order by id desc limit 1")) {
    exit('{"code":-1,"msg":"今天已经签到过了, 明天在来吧！"}');
    }
    
    if ($row = $DB->get_row("SELECT * FROM mudao_qiandao WHERE uid='{$userrow['uid']}' and date='$lastday' order by id desc limit 1")) {
    $lxcontinue = $row['continue'] + 1;
    } else {
    $lxcontinue = 1;
    }
    if ($continue >= $conf['qiandao_day']) {
    $continue = $conf['qiandao_day'];
    $rmb_jl = rand($conf['qiandao_rmbmin'], $conf['qiandao_rmbmax']);
        } else {
            $rmb_jl = 0;
        }
        $rmb = ($conf['qiandao_rmb'] + $rmb_jl);
        if ($conf['qiandao_rmb'] == '') exit('{"code":-1,"msg":"未配置好签到奖励余额初始值"}');
        $sql = "insert into `mudao_qiandao` (`uid`,`qq`,`rmb`,`date`,`time`,`continue`) values ('" . $userrow['uid'] . "','" . $userrow['qq'] . "','" . $rmb . "','" . $day . "','" . $date . "','" . $lxcontinue . "')";
        if ($DB->query($sql)) {
            $DB->query("update mudao_user set rmb=rmb+{$rmb} where uid='{$userrow['uid']}'");
            $result = array(
                'code' => 0,
                'msg' => '签到成功，获得' . $rmb . '余额奖励！'
            );
        } else {
            $result = array(
                'code' => - 1,
                'msg' => '签到失败' . $DB->error()
            );
        }
        exit(json_encode($result));
break;
default:
    exit('{"code":-4,"msg":"common：No Act ！"}');
break;
}
?>