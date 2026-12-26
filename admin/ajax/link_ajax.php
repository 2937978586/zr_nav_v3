<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//友链table表单
case 'LinkList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "%' or url like '%" . $content . "%' or name like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " url like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " name like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_link WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
    $count=$DB->count("SELECT count(*) from zrdao_link WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加友链
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $lid=daddslashes($_POST['lid']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);    
    $content=daddslashes($_POST['content']);    
    $day=daddslashes($_POST['day']);    
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if (!$lid) {
        exit('{"code":-1,"msg":"序号ID不能为空！"}');
    } else if (!preg_match($preg, $lid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$name) {
        exit('{"code":-1,"msg":"友链名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"友链地址不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"申请原因不能为空！"}');
    }
    $link = $DB->get_row("select * from zrdao_link where url='" . $url . "' limit 1");
    if ($link) {
       exit('{"code":-1,"msg":"该友链已存在！"}');
    }
    $sql = "insert into zrdao_link (user,lid,name,url,content,day,type,time)  values('管理员','$lid','$name','$url','$content','$day','$type','$ZR_time')";
    if ($DB->query($sql)) {
        exit('{"code":0,"msg":"添加友链成功！"}');
    } else {
        exit('{"code":-1,"msg":"添加友链失败！' . $DB->error().'"}');
    }
break;
//改变状态
case 'type':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_link set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//单条删除友链
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_link WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该友链记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_link WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除友情链接','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                            
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//修改友链
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);    
    $lid=daddslashes($_POST['lid']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);    
    $content=daddslashes($_POST['content']);    
    $day=daddslashes($_POST['day']);    
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if (!$lid) {
        exit('{"code":-1,"msg":"序号ID不能为空！"}');
    } else if (!preg_match($preg, $lid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$name) {
        exit('{"code":-1,"msg":"友链名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"友链地址不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"申请原因不能为空！"}');
    }
    $sql="update `zrdao_link` set `lid` ='{$lid}',`name` ='{$name}',`url` ='{$url}',`content` ='{$content}',`day` ='{$day}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改友情链接','ID".$id."修改成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                            
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//待审友链table表单
case 'ApplyList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "%' or url like '%" . $content . "%' or name like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " url like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " name like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_check_link WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
    $count=$DB->count("SELECT count(*) from zrdao_check_link WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//过审友链
case 'ok':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);        
    $lid=daddslashes($_POST['lid']);
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);    
    $content=daddslashes($_POST['content']);    
    $day=daddslashes($_POST['day']);    
    $type=daddslashes($_POST['type']);
    $user=daddslashes($_POST['user']);
    $preg = "/^\d*$/";
    if (!$lid) {
        exit('{"code":-1,"msg":"序号ID不能为空！"}');
    } else if (!preg_match($preg, $lid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$name) {
        exit('{"code":-1,"msg":"友链名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"友链地址不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"申请原因不能为空！"}');
    }
    $link = $DB->get_row("select * from zrdao_link where url='" . $url . "' limit 1");
    if ($link) {
       exit('{"code":-1,"msg":"该友链已存在！"}');
    }
    $sql = "insert into zrdao_link (user,lid,name,url,content,day,type,time)  values('$user','$lid','$name','$url','$content','$day','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("DELETE FROM zrdao_check_link WHERE id='$id' limit 1");
       exit('{"code":0,"msg":"审核成功！"}');
    } else {
      exit('{"code":-1,"msg":"审核失败！' . $DB->error().'"}');
    }
break;
//删除待审友链
case 'apply_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_check_link WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该待审友链记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_check_link WHERE id='$id' limit 1"; //注意变量id
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除待审友链','ID".$id."|待审友链删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");                
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改变待审友链状态
case 'apply_type': 
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_check_link set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}