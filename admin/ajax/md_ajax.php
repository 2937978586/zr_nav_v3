<?php

include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//名单table表单
case 'MdList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " ip like '%" . $content . "' or content like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " ip like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " content like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_mingdan WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="黑名单|白名单" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="黑名单|白名单"/>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_mingdan WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加名单
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $type=daddslashes($_POST['type']);
    $ip=daddslashes($_POST['ip']);
    $content=daddslashes($_POST['content']);
    if (!$ip) {
        exit('{"code":-1,"msg":"IP地址不能为空！"}');
        } else if (!$content) {
        exit('{"code":-1,"msg":"内容不能为空！"}');
        } else {
        $rows = $DB->get_row("select * from zrdao_mingdan where ip='" . $ip . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该IP已存在！"}');
        }
        $sql = "insert into `zrdao_mingdan` (`ip`,`content`,`type`,`time`) values ('" . $ip . "','" . $content . "','" . $type . "','" . $ZR_time . "')";
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加名单','添加成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
            exit('{"code":0,"msg":"添加IP'.$ip.'成功！"}');
        } else {
            exit('{"code":-1,"msg":"添加IP'.$ip.'失败！' . $DB->error().'"}');
        }
    }
break;
//单条删除名单
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_mingdan WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该名单记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_mingdan WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除名单','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//修改名单
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);    
    $type=daddslashes($_POST['type']);
    $ip=daddslashes($_POST['ip']);
    $content=daddslashes($_POST['content']);
    if (!$ip) {
       exit('{"code":-1,"msg":"IP地址不能为空！"}');
    } else if (!$content) {
       exit('{"code":-1,"msg":"内容不能为空！"}');
    }
    $sql="update `zrdao_mingdan` set `ip` ='{$ip}',`content` ='{$content}',`type` ='{$type}' where `id`='{$id}'";    
	if($DB->query($sql)){
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改名单','修改名单ID".$id."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
	   exit('{"code":0,"msg":"修改成功"}');
	} else {
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//改变名单状态
case 'type': 
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_mingdan set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}