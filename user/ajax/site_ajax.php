<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//站点table表单
case 'SiteList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_site WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==2) {
    $sql = " url like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_site WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==3) {
    $sql = " title like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_site WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==4) {
    $sql = " sortid like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_site WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    if (!$type) {
    $sql = 1;
    $row = $DB->query("select * from zrdao_site WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    foreach ($row as $rows) {
    $rows['icon']='<img src="'.$conf['api_ico'].$rows['url'].'" width="25px" height="25px">';
    $rows['view']=$rows['view'].' 次';
    $rows['love']=$rows['love'].' 个';
    $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
	if ($rows['tui'] == 1) {
    $rows['tui'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">是</span>';
    } else if ($rows['tui'] == 0) {
    $rows['tui'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">否</span>';
    } else {
    $rows['tui'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">异常</span>';
    }
	if ($rows['kuai'] == 1) {
    $rows['kuai'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">是</span>';
    } else if ($rows['kuai'] == 0) {
    $rows['kuai'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">否</span>';
    } else {
    $rows['kuai'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">异常</span>';
    }
    if ($rows['shou']==1) {
    $rows['shou']='<input type="checkbox" title="已推送" checked/>';
    } else if ($rows['shou']==0) {
    $rows['shou']='<input type="checkbox" title="未推送"/>';
    } else {
    $rows['shou']='<input type="checkbox" title="异常推送"/>';
    }
    $sortid = $DB->get_row("select * from zrdao_sort_site where id='" . $rows['sortid'] . "' limit 1");
    $rows['sortid']=$sortid['sortname'];
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_site WHERE user = '".$userrow['user']."' ");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//获取快审信息价格
case 'getkuaihtml':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $type = intval($_POST['id']);
    if (!$type) {
    exit('{"code":-1,"msg":"请选择快审类型！"}');
    }
    if ($type==1) { //快审
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['site_kuai_moon'].'</b>元<p>
    永久价格：<b>'.$conf['site_kuai_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==2) { //置顶
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['site_tui_moon'].'</b>元<p>
    永久价格：<b>'.$conf['site_tui_permanent'].'</b>元
    </blockquote>
    ';
    }
    $result = array(
    'code' => 0,
    'msg' => '获取成功！',
    'data' => $data
    );
exit(json_encode($result));
break;
//添加站点
case 'add':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $url=daddslashes($_POST['url']);
    $title=daddslashes($_POST['title']);
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);
    $icp=daddslashes($_POST['icp']);
    $qq=daddslashes($_POST['qq']);
    $code=daddslashes($_POST['code']);
    $sortid=daddslashes($_POST['sortid']);
    $day=daddslashes($_POST['day']);
    $moon=daddslashes($_POST['moon']);
    $view=daddslashes($_POST['view']);
    $love=daddslashes($_POST['love']);
    $type=daddslashes($_POST['type']);
    $verifycode = 1;
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    $rows = $DB->get_row("select * from zrdao_site where url='" . $url . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该链接已存在！"}');
    }
    $apply = $DB->get_row("select * from zrdao_check_site where url='" . $url . "' limit 1");
    if ($apply) {
       exit('{"code":-1,"msg":"该申请已存在！"}');
    }
    if (!$sortid) {
        exit('{"code":-1,"msg":"请先创建一个站点分类"}');
    } else if (!$title) {
        exit('{"code":-1,"msg":"站点标题不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"站点关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"站点描述不能为空！"}');  
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if (!preg_match($preg, $day)) {
        exit('{"code":-1,"msg":"日浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $moon)) {
        exit('{"code":-1,"msg":"月浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $view)) {
        exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $love)) {
        exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
    } else if (!$code) {
        exit('{"code":-1,"msg":"图形验证码不能为空！"}');
    } else if ($verifycode==1 && (!$code || strtolower($code) != $_SESSION['vc_admin_code'])) {
	    unset($_SESSION['vc_admin_code']);
        exit('{"code":-1,"msg":"图形验证码错误！"}');
    } else if ($qq) { //如果填写了QQ号
    if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
        exit('{"code":-1,"msg":"QQ格式错误！"}');
    }
    }
    if ($userrow['power']==0 or $userrow['power']==1) {
    if ($conf['check_url']==1 && checkExternalLink($url)) { //如果开启审核友链，并且有我的友链
    $sql = "insert into zrdao_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','".$userrow['user']."','$ZR_time','0','0','0','0','$icp','0','0','1')";
    if ($DB->query($sql)) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','添加站点','站点标题:".$title."|站点链接:".$url."|已做了本站友链','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
    exit('{"code":0,"msg":"添加站点成功！"}');
    } else {
    exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
    }
    } else {
    $sql = "insert into zrdao_check_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','".$userrow['user']."','$ZR_time','$view','$moon','$day','$love','$icp','0','0','$type')";
    if ($DB->query($sql)) {
    $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']); //管理员信息
    $sub = '【'.$title.'】等待审核｜'.$conf['name']; //邮箱标题
    $text = '站点【'.$title.'】- '.$url.' 等待管理员审核！';
    $msg = youfas($sub,$text);
    $result=send_mail($mail_name,$sub,$msg);
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','添加站点','站点标题:".$title."|站点链接:".$url."|等待管理员审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"申请成功，请等待审核！"}');
    } else {
    exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
    }
    }
    } //结束
    if ($userrow['power']==2) { //开始 平台管理
    $sql = "insert into zrdao_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','".$userrow['user']."','$ZR_time','$view','$moon','$day','$love','$icp','$kuai','$tui','$type')";
    if ($DB->query($sql)) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','添加站点','站点标题:".$title."|站点链接:".$url."|已平台管理权限已自动审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
    exit('{"code":0,"msg":"添加站点成功！"}');
    } else {
    exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
    }
    } //结束
break;
//删除站点
case 'del':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_site WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该站点记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_site WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','删除站点','站点ID".$id."已删除','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改变站点状态
case 'type':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_site set type='$type' where id='{$id}'");
    if ($type==1) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变站点','ID".$id."已显示','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"站点ID'.$id.'已显示！"}');
    } else {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变站点','ID".$id."已隐藏','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"站点ID'.$id.'已隐藏！"}');
    }
break;
//修改站点
case 'edi':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);    
    $url=daddslashes($_POST['url']);
    $title=daddslashes($_POST['title']);
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);
    $icp=daddslashes($_POST['icp']);
    $qq=daddslashes($_POST['qq']);
    $sortid=daddslashes($_POST['sortid']);
    $day=daddslashes($_POST['day']);
    $moon=daddslashes($_POST['moon']);
    $view=daddslashes($_POST['view']);
    $love=daddslashes($_POST['love']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    $preg2 = "/^http(s)?:\\/\\/.+/";
    if (!$sortid) {
        exit('{"code":-1,"msg":"请先创建一个站点分类"}');
    } else if (!$title) {
        exit('{"code":-1,"msg":"站点标题不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"站点关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"站点描述不能为空！"}');  
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if (!preg_match($preg, $day)) {
        exit('{"code":-1,"msg":"日浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $moon)) {
        exit('{"code":-1,"msg":"月浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $view)) {
        exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $love)) {
        exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
    } else if ($qq) {
    if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
        exit('{"code":-1,"msg":"QQ格式错误！"}');
    }
    }
    $sql="update `zrdao_site` set `title` ='{$title}',`keywords` ='{$keywords}',`description` ='{$description}',`qq` ='{$qq}',`sortid` ='{$sortid}',`url` ='{$url}',`time` ='{$ZR_time}',`view` ='{$view}',`moon` ='{$moon}',`day` ='{$day}',`love` ='{$love}',`icp` ='{$icp}',`type` ='{$type}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','编辑站点','站点ID".$id."已编辑','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//快审站点
case 'kuai':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $url=daddslashes($_POST['url']);
    $leixing=daddslashes($_POST['leixing']);
    $timetype=daddslashes($_POST['timetype']);
    $quantity=daddslashes($_POST['quantity']);
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    $urls = $DB->get_row("select * from zrdao_site where url='" . $url . "' limit 1");
    if (!$url) {
       exit('{"code":-1,"msg":"快审链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if (!$urls) {
       exit('{"code":-1,"msg":"系统不存在此链接信息！"}');
    } else if (!$leixing) {
       exit('{"code":-1,"msg":"快审类型不能为空！"}');
    } else if (!$timetype) {
       exit('{"code":-1,"msg":"到期时间不能为空！"}');
    } else if ($timetype==1 && !$quantity) {
       exit('{"code":-1,"msg":"月份续费次数不能为空！"}');
    } else if (!preg_match($preg, $quantity)) {
        exit('{"code":-1,"msg":"月份续费次数只能为数字且是正数！"}');
    }
    if ($leixing==1) { //快审
    if ($urls['kuai']==1 && $urls['KuaiEdiTime']=='0000-00-00 00:00:00') {
        exit('{"code":-1,"msg":"此链接已是快审站点！"}');
    } else if ($urls['kuai']==1 && $urls['KuaiEdiTime']>$ZR_time) {
        exit('{"code":-1,"msg":"此链接已是快审站点！"}');
    }
    if ($timetype==1) {
    $time=date("Y-m-d H:i:s",strtotime(" +".$quantity." month"));
    $rmb=$conf['site_kuai_moon']*$quantity;
    $KuaiTimeType='1';
    $TuiTimeType='1';
    } else if ($timetype==2) {
    $time='0000-00-00 00:00:00';
    $rmb=$conf['site_kuai_permanent'];
    $KuaiTimeType='2';
    $TuiTimeType='2';
    }
    $kuai=1;
    if ($urls['tui']==1) {
    if ($urls['TuiEdiTime']=='0000-00-00 00:00:00' or $urls['TuiEdiTime']>$ZR_time) {
    $tui=1;
    } else {
    $tui=0;
    }
    } else {
    $tui=0;
    }
    } else if ($leixing==2) { //置顶
    if ($urls['tui']==1 && $urls['TuiEdiTime']=='0000-00-00 00:00:00') {
        exit('{"code":-1,"msg":"此链接已是置顶站点！"}');
    } else if ($urls['tui']==1 && $urls['TuiEdiTime']>$ZR_time) {
        exit('{"code":-1,"msg":"此链接已是置顶站点！"}');
    }
    if ($timetype==1) {
    $time=date("Y-m-d H:i:s",strtotime(" +".$quantity." month"));
    $rmb=$conf['site_tui_moon']*$quantity;
    $KuaiTimeType='1';
    $TuiTimeType='1';
    } else if ($timetype==2) {
    $time='0000-00-00 00:00:00';
    $rmb=$conf['site_tui_permanent'];
    $KuaiTimeType='2';
    $TuiTimeType='2';
    }
    $tui=1;
    if ($urls['kuai']==1) {
    if ($urls['KuaiEdiTime']=='0000-00-00 00:00:00' or $urls['KuaiEdiTime']>$ZR_time) {
    $kuai=1;
    } else {
    $kuai=0;
    }
    } else {
    $kuai=0;
    }
    }
    if ($userrow['rmb'] < $rmb) {
    exit('{"code":-1,"msg":"余额不足以购买此快审/置顶！<br>还差 <b>'.($rmb - $userrow['rmb']).'</b> 元！"}');
    }
    $sql = "update `zrdao_site` set `kuai` = '" . $kuai . "',`tui` = '" . $tui . "',`time` = '" . $ZR_time . "',`KuaiEdiTime` = '" . $time . "',`KuaiTimeType` = '" . $KuaiTimeType . "',`TuiEdiTime` = '" . $time . "',`TuiTimeType` = '" . $TuiTimeType . "' where url = '" . $url . "' ";
    if ($DB->query($sql)) {
       $DB->query("update `zrdao_user` set `rmb` = '" . ($userrow['rmb']-$rmb) . "' where uid = '" . $userrow['uid'] . "' ");
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','快审站点','站点链接:".$url."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"购买成功，已扣除'.$rmb.'元！"}');  
    } else {
       $DB->query("update `zrdao_user` set `rmb` = '" . ($userrow['rmb']+$rmb) . "' where uid = '" . $userrow['uid'] . "' ");
       exit('{"code":-1,"msg":"购买失败，余额已返还！"}');  
    }
break;
default:
    exit('{"code":-4,"msg":"common：No~Act"}');
break;
}