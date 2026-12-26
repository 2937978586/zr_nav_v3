<?php
include("../common/common.php"); //引入核心文件
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//消息通知
    case 'msg':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        if ($conf['check_msg']==1) {
            $code=1;
            $site=$DB->count("SELECT count(*) from mudao_check_site WHERE type=1");
            $post=$DB->count("SELECT count(*) from mudao_check_post WHERE type=1");
            $link=$DB->count("SELECT count(*) from mudao_check_link WHERE type=1");
            $ad=$DB->count("SELECT count(*) from mudao_check_ad");
        } else {
            $code=0;
        }
        exit('{"code":"'.$code.'","site":"' . $site . '","post":"' . $post . '","link":"' . $link . '","ad":"' . $ad . '"}');
        break;
//站点table表单
    case 'SiteList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $row = $DB->query("select * from mudao_site WHERE type=1 order by view desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            $rows['view']=$rows['view'].' 次';
            $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from mudao_site WHERE type=1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//文章table表单
    case 'PostList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $row = $DB->query("select * from mudao_post WHERE type=1 order by view desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            $rows['view']=$rows['view'].' 次';
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from mudao_post WHERE type=1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//广告table表单
    case 'AdList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $row = $DB->query("select * from mudao_ad WHERE type=1 order by view desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            $rows['view']=$rows['view'].' 次';
            if ($rows['leixing'] == 1) {
                $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">文字广告</span>';
            } else if ($rows['leixing'] == 2) {
                $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">图片广告</span>';
            }
            $rows['url']='<a ew-href="../common/Muban/Tz/Ad.php?url='.$rows['url'].'&aid='.$rows['id'].'">'.$rows['url'].'</a>';
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from mudao_ad WHERE type=1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//用户table表单
    case 'UserList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $row = $DB->query("select * from mudao_user WHERE type=1 order by rmb desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            if (!$rows['LogTime']) {
                $rows['LogTime']='0000-00-00 00:00';
            } else {
                $rows['LogTime']=$rows['LogTime'];
            }
            if ($rows['power']==0) {
                $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-gray">普通用户</span>';
            } else if ($rows['power']==1) {
                $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">至尊会员</span>';
            } else if ($rows['power']==2) {
                $rows['power']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">平台管理</span>';
            }
            $rows['rmb']=$rows['rmb'].' 元';
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from mudao_user WHERE type=1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//收益table表单
    case 'PayList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $row = $DB->query("select * from mudao_pay WHERE status=1 order by money desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            $rows['money']=$rows['money'].' 元';
            if ($rows['uid']==0) {
                $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">管理员</span>';
            } else if ($rows['uid']==1) {
                $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">游客</span>';
            } else {
                $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">UID'.$rows['uid'].'</span>';
            }
            if ($rows['type'] == 'qqpay') {
                $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">QQ</span>';
            } else if ($rows['type'] == 'wxpay') {
                $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">微信</span>';
            } else if ($rows['type'] == 'alipay') {
                $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">支付宝</span>';
            } else if ($rows['type'] == NULL) {//未选择
                $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">未选择</span>';
            }
            if ($rows['status'] == 1) { //已支付 checked
                $rows['status'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已支付|未支付" checked/>';
            } else if ($rows['status'] == 0) { //未支付
                $rows['status'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已支付|未支付"/>';
            }
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from mudao_pay WHERE status=1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//系统配置图片
    case 'SetImg':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $Img=$_FILES['file']['tmp_name'];
        if(daddslashes($_POST['type'])=='LoogImg') {
            $ImgUrl='/assets/images/logo.png';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传Logo图片','图片名称:".$Img.".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='BannerImg') {
            $ImgUrl='/assets/images/banner.png';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传Banner图片','图片名称:".$Img.".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='WeixinImg') {
            $ImgUrl='/assets/images/weixin.png';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传WeiXin图片','图片名称:".$Img.".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='SiteImg') {
            $ImgUrl='/assets/images/site_ing.gif';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传site_ing图片','图片名称:".$Img.".gif','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='PostImg') {
            $ImgUrl='/assets/images/post_png.png';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传PostPng图片','图片名称:".$Img.".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='Post_ingImg') {
            $ImgUrl='/assets/images/site_ing.gif';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传PostIng图片','图片名称:".$Img.".gif','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        } else if (daddslashes($_POST['type'])=='Ico_ingImg') {
            $ImgUrl='/common/ico/favicon.png';
            if(copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','上传Ico图片','图片名称:".$Img.".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$ImgUrl);
            } else if (!copy(daddslashes($Img), ROOT.$ImgUrl)) {
                $result=array("code"=>-1,"url"=>'上传失败，请确保有本地写入权限！');
            } else {
                $result=array("code"=>-1,"url"=>'上传失败，请稍后重新上传！');
            }
        }
        exit(json_encode($result));
        break;
//编辑器图片上传
    case 'zr_img':
        if(!$islogin)exit('{"code":-1,"msg":"未登录"}');
        $filename = md5_file(daddslashes($_FILES['file']['tmp_name'])).'.png'; //加密文件
        $fileurl = '/assets/ZRpost_img/'.$filename;
        if (copy(daddslashes($_FILES['file']['tmp_name']), ROOT.$fileurl)) { //上传成功
            $DB->query("insert into `zrauth_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','文章图片上传','文章图片上传[".$filename."]','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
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
//登录与退出
    case 'login':
        if(isset($_POST['user']) && isset($_POST['pass'])){
            $verifycode = 0;//验证码开关
            $user=daddslashes($_POST['user']);
            $pass=daddslashes($_POST['pass']);
            $zr2=daddslashes($_POST['zr2']); //图形验证码
            if (!$user) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','登录后台','账号为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":-1,"msg":"账号不能为空！"}');
            } else if (!$pass) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','登录后台','密码为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":-1,"msg":"密码不能为空！"}');
            } else if (!$zr2) { //图形
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','登录后台','图形验证码为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":-1,"msg":"图形验证码不能为空！"}');
            } else if ($verifycode==1 && (!$zr2 || strtolower($zr2) != $_SESSION['vc_admin_code'])) {
                unset($_SESSION['vc_admin_code']);
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','登录后台','图形验证码错误','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":-1,"msg":"图形验证码不正确！"}');
            }
            if($user===$conf['admin_user'] && $pass===$conf['admin_pwd']) {
                unset($_SESSION['vc_code']);
                $session=md5($user.$pass);
                $token=authcode("{$user}\t{$session}", 'ENCODE', SYS_KEY);
                setcookie("admin_token", $token, time() + 604800, ";\r\n");
//                $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']);
//                $sub = '【管理员后台登录】| '.$conf['name'];
//                $text = '您的管理员后台在孜然导航系统被登录了，请确认是否为本人操作，操作时间：'.$ZR_time.'IP地址：'.$Log_clientip.'';//发送的信息
//                $msg = youfas($sub,$text);
//                send_mail($mail_name,$sub,$msg);
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','登录后台','登录成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"尊敬的'.$conf['admin_user'].',登录成功!"}');
            }else{
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','登录后台','账号密码不正确','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":-1,"msg":"用户名或密码不正确!"}');
            }
        }elseif(isset($_GET['logout'])){
            setcookie("admin_token", "", time() - 604800, ";\r\n");
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员注销登录','注销成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"您已成功注销本次登陆！"}');
        }elseif($islogin==1){
            exit('{"code":0,"msg":"您已登录!"}');
        }
        break;
//保存配置信息
    case 'set':
        if(!$islogin)exit('{"code":-1,"msg":"未登录"}');
        foreach($_POST as $k=>$v){
            saveSetting($k, $v);
        }
        $ad=$CACHE->clear();
        if($ad)exit('{"code":0,"msg":"succ"}');
        else exit('{"code":-1,"msg":"修改设置失败['.$DB->error().']"}');
        break;
//易支付验证
    case 'yzf':
        if(!$islogin)exit('{"code":-1,"msg":"未登录"}');
        $alipay_api=$_POST['alipay_api'];
        $qqpay_api=$_POST['qqpay_api'];
        $wxpay_api=$_POST['wxpay_api'];
        $epay_url=$_POST['epay_url'];
        foreach($_POST as $k=>$v){
            saveSetting($k, $v);
        }
        $ad=$CACHE->clear();
        if($ad)exit('{"code":0,"msg":"保存成功！"}');
        else exit('{"code":-1,"msg":"修改设置失败['.$DB->error().']"}');
        break;
//修改密码
    case 'account':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $user=$_POST['user'];
        $oldpwd=$_POST['oldpwd'];
        $newpwd=$_POST['newpwd'];
        $newpwd2=$_POST['newpwd2'];
        if (!$user){ //如果管理员账号为空
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','用户名为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"用户名不能为空！"}');
        } else if (!$oldpwd) { //如果旧密码为空
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','旧密码为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"旧密码不能为空！"}');
        } else if ($oldpwd!=$conf['admin_pwd']) { //如果旧密码不等于当前密码
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','旧密码错误','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"旧密码错误！"}');
        } else if (!$newpwd) { //如果新密码为空
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','新密码为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"新密码为空！"}');
        } else if (strlen($newpwd)<6) { //如果密码小于6
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','密码小于6','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"密码不能小于6！"}');
        } else if ($newpwd==$oldpwd) { //如果新密码等于旧密码，毕竟有人就是这么贱
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','新旧密码一致','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"禁止新旧密码一致！"}');
        } else if (!$newpwd2) { //如果重输为空
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','重输为空','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"重输密码不能为空！"}');
        } else if ($newpwd2!=$newpwd) { //如果重输密码不等于新密码
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','管理员修改密码','两次输入的密码不一致','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"两次输入的密码不一致！"}');
        }
        if (saveSetting('admin_user',$user) and saveSetting('admin_pwd',$newpwd)) {
            $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']);
            $sub = $conf['name'].' - 管理员密码修改';
            $text = '后台登录地址：'.dirname(__FILE__).'<br/>用户名：'.$conf["admin_user"].'<br/>密码：'.$conf["admin_pwd"].'<br/>来自：孜然导航系统'.ZR_VERSION;
            $msg = youfas($sub,$text);
            send_mail($mail_name,$sub,$msg);
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改管理员密码','用户名:".$user."|密码:".$newpwd."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"修改成功，请重新登录！"}');
        } else {
            exit('{"code":-1,"msg":"修改失败['.$DB->error().']"}');
        }
        break;
//邮箱测试发布
    case 'mailtest':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']);
        $sub = '邮件发送测试。';
        if (!empty($mail_name)) {
            $text = '这是一封测试邮件！<br/><br/>来自：孜然导航系统'.ZR_VERSION;
            $msg = youfas($sub,$text);
            $result=send_mail($mail_name,$sub,$msg);
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','邮箱测试发信','发送成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"邮件发送成功！"}');
        } else {
            $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','邮箱测试发布','未配置邮箱','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":-1,"msg":"您还未设置邮箱！"}');
        }
        break;
//克隆
    case 'kelong':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $leixing = $_POST['leixing']; //site站点，post文章
        $fangshi = $_POST['fangshi']; //1删除，0保留
        $url = $_POST['url']; //被克隆地址 /
        $key = $_POST['key']; //克隆秘钥 ziran
        if ($url==$_SERVER['HTTP_HOST']) {
            exit('{"code":-1,"msg":"不能克隆自己的网站！"}');
        } else if (!$url) {
            exit('{"code":-1,"msg":"克隆地址不能为空！"}');
        } else if (file_get_contents($url) == false) {
            exit('{"code":-1,"msg":"克隆地址无法访问！"}');
        } else if (!$key) {
            exit('{"code":-1,"msg":"克隆秘钥不能为空！"}');
        }
        if($url and $key){
            $url=''.$url.'/common/ajax.php?act=clone&key='.$key.'&leixing='.$leixing;
            $urls=curl_get($url);
            $data=json_decode($urls,true);
            if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",$url)) {
                exit('{"code":-1,"msg":"http(s)://协议不能为空！"}');
            }
            if (!$data) {
                exit('{"code":-1,"msg":"克隆失败：可能有防火墙或非孜然系统！"}');
            } else if($data['code']=='-1'){
                exit('{"code":-1,"msg":"克隆密钥错误！"}');
            }
            $one=0;
            $tow=0;
            if ($leixing=='site') { //站点
                $LogFangShi='站点克隆';
                if ($fangshi==1) { //清空数据
                    $LogFangShi='清空数据';
                    $DB->query('TRUNCATE TABLE `mudao_site`');
                    $DB->query('TRUNCATE TABLE `mudao_sort_site`');
                } else {
                    $LogFangShi='保留数据';
                }
                foreach($data['sort'] as $k=>$v) {
                    $DB->query("insert into `mudao_sort_site` (`id`,`sid`,`sortname`,`keywords`,`description`,`icon`,`type`,`time`) values ('".$v['id']."','".$v['sid']."','".$v['sortname']."','".$v['keywords']."','".$v['description']."','".$v['icon']."','".$v['type']."','".$v['time']."')");
                    $ones=$one++;
                }
                foreach($data['data'] as $k=>$v) {
                    $DB->query("insert into `mudao_site` (`id`,`title`,`keywords`,`description`,`qq`,`sortid`,`url`,`user`,`time`,`view`,`moon`,`day`,`date`,`datem`,`love`,`kuai`,`tui`,`type`,`shou`,`KuaiEdiTime`,`KuaiTimeType`,`TuiEdiTime`,`TuiTimeType`) values ('".$v['id']."','".$v['title']."','".$v['keywords']."','".$v['description']."','".$v['qq']."','".$v['sortid']."','".$v['url']."','管理员','".$v['time']."','".$v['view']."','".$v['moon']."','".$v['day']."','".$v['date']."','".$v['datem']."','".$v['love']."','".$v['kuai']."','".$v['tui']."','".$v['type']."','".$v['shou']."','".$v['KuaiEdiTim']."','".$v['KuaiTimeType']."','".$v['TuiEdiTim']."','".$v['TuiTimeType']."')");
                    $tows=$tow++;
                }
            } else if ($leixing=='post') { //文章
                $LogFangShi='文章克隆';
                if ($fangshi==1) { //清空数据
                    $LogFangShi='清空数据';
                    $DB->query('TRUNCATE TABLE `mudao_post`');
                    $DB->query('TRUNCATE TABLE `mudao_sort_post`');
                } else {
                    $LogFangShi='保留数据';
                }
                foreach($data['sort'] as $k=>$v) {
                    $DB->query("insert into `mudao_sort_post` (`id`,`sid`,`sortname`,`keywords`,`description`,`icon`,`type`,`time`) values ('".$v['id']."','".$v['sid']."','".$v['sortname']."','".$v['keywords']."','".$v['description']."','".$v['icon']."','".$v['type']."','".$v['time']."')");
                    $ones=$one++;
                }
                foreach($data['data'] as $k=>$v) {
                    $DB->query("insert into `mudao_post` (`id`,`user`,`title`,`keywords`,`description`,`content`,`sortid`,`view`,`love`,`tui`,`img`,`type`,`time`) values ('".$v['id']."','管理员','".$v['title']."','".$v['keywords']."','".$v['description']."','".$v['content']."','".$v['sortid']."','".$v['view']."','".$v['love']."','".$v['tui']."','".$v['img']."','".$v['type']."','".$v['time']."')");
                    $tows=$tow++;
                }
            }
        }
        $quantity=$ones+$tows;
        $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','站点克隆','克隆类型:".$LogLeixing."|克隆方式:".$LogFangShi."|克隆地址:".$url."|克隆数量:".$quantity."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
        exit('{"code":0,"msg":"克隆完毕，成功执行 '.$quantity.' 个数据！"}');
        break;
//采集封面上传
    case 'collect_post_img':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        if(daddslashes($_POST['do'])=='upload') {
            $imgurl=collect_post_img($_FILES['file']['tmp_name']);
            if($imgurl==-2) {
                $result=array("code"=>-1,"msg"=>"上传失败，请确保有本地写入权限！");
            } elseif($imgurl==-1) {
                $result=array("code"=>-1,"msg"=>"上传失败，请稍后重新上传！");
            } else {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','采集封面图片上传','图片地址:".$imgurl."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                $result=array("code"=>0,"url"=>$imgurl);
            }
            exit(json_encode($result));
        }
        $result=array("code"=>-1,"msg"=>"NULL");
        exit(json_encode($result));
        break;
//在线更新
    case 'update':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $query = curl_get('/common/api/zr_check.php?url='.$domain.'&authcode='.authcode.'&ZRid=1');
        $code = date("YmdHis").mt_rand(123456,654321);
        if ($query = json_decode($query, true)) {
            if ($query["code"] == 0) {
                $result=array("code"=>0,"msg"=>"正版授权","update_log"=>"".$query["update_log"]."","download"=>"".$query["download"]."","codes"=>"".$code."","time"=>"".$ZR_time."");
            }else{
                $result=array("code"=>-1,"msg"=>"".$query['msg']."");
            }
        }
        exit(json_encode($result));
        break;
    default:
        exit('{"code":-4,"msg":"common：No~Act！"}');
        break;
}
?>