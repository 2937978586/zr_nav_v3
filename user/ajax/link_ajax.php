<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//友链table表单
case 'LinkList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_link WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==2) {
    $sql = " url like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_link WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==3) {
    $sql = " name like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_link WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    if (!$type) {
    $sql = 1;
    $row = $DB->query("select * from zrdao_link WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    foreach ($row as $rows) {
    if ($rows['day']==1) {
    $rows['day'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">小于一年</span>';
    } else if ($rows['day']==2) {
    $rows['day'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">三年之内</span>';
    } else if ($rows['day']==3) {
    $rows['day'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">大于三年</span>';
    }
    $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_link WHERE user = '".$userrow['user']."'");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加友链
case 'add':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $lid=daddslashes($_POST['lid']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);    
    $content=daddslashes($_POST['content']);    
    $day=daddslashes($_POST['day']);    
    $type=daddslashes($_POST['type']);    
    if (!$name) {
        exit('{"code":-1,"msg":"友链名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"友链地址不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"申请原因不能为空！"}');
    }
    $rows = $DB->get_row("select * from zrdao_check_link where url='" . $url . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该友链已正在申请！"}');
    }
    $link = $DB->get_row("select * from zrdao_link where url='" . $url . "' limit 1");
    if ($link) {
       exit('{"code":-1,"msg":"该友链已存在！"}');
    }
    if ($userrow['power']==0 or $userrow['power']==0) {
    if ($conf['check_url']==1 && checkExternalLink($url)) { //如果开启审核友链，并且有我的友链
    $sql = "insert into zrdao_link (user,lid,name,url,content,day,type,time)  values('".$userrow['user']."','$lid','$name','$url','$content','$day','$type','$ZR_time')";
    if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','申请友链','名称:".$name."|地址:".$url."|有我站友链已自动审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
        exit('{"code":0,"msg":"检测到贵站有我站友链，已自动审核！"}');
    } else {
        exit('{"code":-1,"msg":"添加友链失败！' . $DB->error().'"}');
    }
    } else { //没开启或者没我的友链
    $sql = "insert into zrdao_check_link (user,lid,name,url,content,day,type,time)  values('".$userrow['user']."','$lid','$name','$url','$content','$day','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $mail_name=$conf['mail_recv'];
   	   $sub = $conf['name'].' - 待审友链';
       $text = '名称：'.$name.'，地址：'.$url.'，操作时间：'.$ZR_time.'IP地址：'.$Log_clientip.'';//发送的信息
       $msg = youfas($sub,$text);
       send_mail($mail_name,$sub,$msg);
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','申请友链','名称:".$name."|地址:".$url."|等待审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"申请成功，请等待审核！"}');
    } else {
       exit('{"code":-1,"msg":"添加友链失败！' . $DB->error().'"}');
    }
    }
    }
    if ($userrow['power']==2) { //开始 平台管理
        $sql = "insert into zrdao_link (user,lid,name,url,content,day,type,time)  values('".$userrow['user']."','$lid','$name','$url','$content','$day','$type','$ZR_time')";
    if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','申请友链','名称:".$name."|地址:".$url."|是平台管理权限已自动审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
        exit('{"code":0,"msg":"添加友链成功！"}');
    } else {
        exit('{"code":-1,"msg":"添加友链失败！' . $DB->error().'"}');
    }
    }
break;
//删除友链
case 'del':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_ WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该友链记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_link WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','删除友链','友链ID".$id."已删除','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//修改友链
case 'edi':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0 || $userrow['power'] == 1) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');
    }
    $id=intval($_GET['id']);    
    $lid=daddslashes($_POST['lid']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);    
    $content=daddslashes($_POST['content']);    
    $day=daddslashes($_POST['day']);    
    $type=daddslashes($_POST['type']);    
    if (!$name) {
        exit('{"code":-1,"msg":"友链名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"友链地址不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"申请原因不能为空！"}');
    }
    $sql="update `zrdao_link` set `lid` ='{$lid}',`name` ='{$name}',`url` ='{$url}',`content` ='{$content}',`day` ='{$day}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','编辑友链','友链ID".$id."已编辑成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//改变友链状态
case 'type':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_link set type='$type' where id='{$id}'");
    if ($type==1) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变友链','ID".$id."已显示','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"友链ID'.$id.'已显示！"}');
    } else {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变友链','ID".$id."已隐藏','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"友链ID'.$id.'已隐藏！"}');
    }
break;
default:
    exit('{"code":-4,"msg":"common：No~Act"}');
break;
}