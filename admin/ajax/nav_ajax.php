<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//系统table表单
case 'NavList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " name like '%" . $content . "' or icon like '%" . $content . "%' or url like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " name like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " icon like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " url like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_nav WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_nav WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加导航
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $nid=daddslashes($_POST['nid']);
    $icon=daddslashes($_POST['icon']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    if (!$nid) {
        exit('{"code":-1,"msg":"序号不能为空！"}');
    } else if (!preg_match($preg, $nid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if (!$icon) {
        exit('{"code":-1,"msg":"FA图标不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"跳转链接不能为空！"}');
    }
    $rows = $DB->get_row("select * from zrdao_nav where name='" . $name . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该导航名称已存在！"}');
    }
    $sql = "insert into `zrdao_nav` (`nid`,`name`,`url`,`icon`,`type`,`time`) values ('" . $nid . "','" . $name . "','" . $url . "','" . $icon . "','" . $type . "','" . $ZR_time . "')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加导航系统','名称".$name."|链接".$url."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
       exit('{"code":0,"msg":"添加导航系统成功！"}');
    } else {
       exit('{"code":-1,"msg":"添加导航系统失败！' . $DB->error().'"}');
    }
break;
//修改导航
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);    
    $nid=daddslashes($_POST['nid']);
    $icon=daddslashes($_POST['icon']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if (!$nid) {
        exit('{"code":-1,"msg":"序号不能为空！"}');
    } else if (!preg_match($preg, $nid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!$icon) {
        exit('{"code":-1,"msg":"FA图标不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"跳转链接不能为空！"}');
    }
    $sql="update `zrdao_nav` set `nid` ='{$nid}',`name` ='{$name}',`url` ='{$url}',`icon` ='{$icon}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改导航系统','ID".$id."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//单条删除导航
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_nav WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该导航记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_nav WHERE id='$id' limit 1";
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除导航系统','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改变导航状态
case 'type':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_nav set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}