<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//采集规则table表单
case 'RuleList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " url like '%" . $content . "%' or title like '%" . $content . "%' or content like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " url like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " content like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_collect_rule WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    $quantity=$DB->count("SELECT count(*) from zrdao_collect_task WHERE RuleId like '%" . $rows['id']. "%' ");
    $rows['task']=$quantity.' 个';
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_collect_rule WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加规则
case 'add_rule':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);
    $title=daddslashes($_POST['title']);
    $content=daddslashes($_POST['content']);    
    $type=daddslashes($_POST['type']);
    if (!$name) {
        exit('{"code":-1,"msg":"名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!$title) {
        exit('{"code":-1,"msg":"标题正则不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"内容正则不能为空！"}');
    }
    $rows = $DB->get_row("select * from zrdao_collect_rule where name='" . $name . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该名称已存在！"}');
    }
    $sql = "insert into zrdao_collect_rule (name,url,title,content,type,time)  values('$name','$url','$title','$content','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加采集规则','名称".$name."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"添加规则成功！"}');
     } else {
        exit('{"code":-1,"msg":"添加规则失败！' . $DB->error().'"}');
     }
break;
//单条删除采集规则
case 'rule_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_collect_rule WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该采集规则记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_collect_rule WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除采集规则','ID".$id."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");                
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改变采集规则
case 'rule_type':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_collect_rule set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//修改采集规则
case 'rule_edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);    
    $name=daddslashes($_POST['name']);
    $url=daddslashes($_POST['url']);
    $title=daddslashes($_POST['title']);
    $content=daddslashes($_POST['content']);    
    $type=daddslashes($_POST['type']);
    if (!$name) {
        exit('{"code":-1,"msg":"名称不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"链接不能为空！"}');
    } else if (!$title) {
        exit('{"code":-1,"msg":"标题正则不能为空！"}');
    } else if (!$content) {
        exit('{"code":-1,"msg":"内容正则不能为空！"}');  
    }
    $sql="update `zrdao_collect_rule` set `name` ='{$name}',`url` ='{$url}',`title` ='{$title}',`content` ='{$content}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){	
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//采集任务table表单
case 'TaskList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " url like '%" . $content . "%' or RuleId like '%" . $content . "%' or TaskType like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " url like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " RuleId like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " TaskType like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_collect_task WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已采集|未采集" checked/>';
    $rows['Act']='
    <a class="layui-btn layui-btn-xs layui-btn-normal" onclick="addtask('.$rows['id'].')"><i class="layui-icon layui-icon-edit"></i>编辑内容</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('.$rows['id'].')" lay-filter="del'.$rows['id'].'"><i class="layui-icon">&#xe640;</i>删除</a>
    ';
    } else if ($rows['type']==0) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已采集|未采集"/>';
    $rows['Act']='
    <a class="layui-btn layui-btn-xs layui-btn-normal" onclick="addtask('.$rows['id'].')"><i class="layui-icon layui-icon-release"></i>立即采集</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('.$rows['id'].')" lay-filter="del'.$rows['id'].'"><i class="layui-icon">&#xe640;</i>删除</a>
    ';
    } else {
    $rows['type']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">采集异常</span>';
    $rows['Act']='
    <a class="layui-btn layui-btn-xs layui-btn-warm" onclick="addtask('.$rows['id'].')"><i class="layui-icon layui-icon-refresh"></i>重新采集</a>
    <a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('.$rows['id'].')" lay-filter="del'.$rows['id'].'"><i class="layui-icon">&#xe640;</i>删除</a>
    ';
    }
    if ($rows['TaskType']==1) {
    $rows['TaskType']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">仅站点</span>';
    } else if ($rows['TaskType']==2) {
    $rows['TaskType']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">仅文章</span>';
    } else if ($rows['TaskType']==3) {
    $rows['TaskType']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">全采集</span>';
    }
    $zr1 = $DB->get_row("select * from zrdao_sort_post where id='" . $rows['PostSortId'] . "' limit 1");
    $rows['PostSortId']=$zr1['sortname'];
    $zr2 = $DB->get_row("select * from zrdao_sort_site where id='" . $rows['SiteSortId'] . "' limit 1");
    $rows['SiteSortId']=$zr2['sortname'];
    $zr3 = $DB->get_row("select * from zrdao_collect_rule where id='" . $rows['RuleId'] . "' limit 1");
    $rows['RuleId']=$zr3['name'];
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_collect_task WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//生成任务
case 'sctask':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $url = cjRule($_POST['cjUrl'],$_POST['oneNum']);
    $num = $_POST['twoNum']-$_POST['oneNum'];
    $succNum = 0;
    $cjUrl=daddslashes($_POST['cjUrl']);
    $oneNum=daddslashes($_POST['oneNum']);
    $twoNum=daddslashes($_POST['twoNum']);
    if (!$cjUrl) {
        exit('{"code":-1,"msg":"采集地址链接不能为空！"}');
    } else if (!$oneNum) {
        exit('{"code":-1,"msg":"开始数值不能为空！"}');
    } else if (!$twoNum) {
        exit('{"code":-1,"msg":"结束数值不能为空！"}');
    }
    for($i=0;$i<=$num;$i++){
$newUrl[] .= cjRule($_POST['cjUrl'],$_POST['oneNum']++).'
';
      $succNum++;
    }
    echo json_encode(array('code'=>0,'msg'=>'成功生成'.$succNum.'条链接','count'=>$succNum,'scUrl'=>$newUrl));
break;
//添加任务
case 'addtask':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $cid=intval($_GET['cid']);
    $scUrl=daddslashes($_POST['scUrl']);
    $RuleId=daddslashes($_POST['RuleId']);
    $TaskType=daddslashes($_POST['TaskType']);
    $PostSortId=daddslashes($_POST['PostSortId']);
    $SiteSortId=daddslashes($_POST['SiteSortId']);
    if (!$scUrl) {
        exit('{"code":-1,"msg":"请生成至少一条的URL！"}');
    }
    if (!$PostSortId) {
        exit('{"code":-1,"msg":"请先创建文章分类！"}');
    } else if (!$SiteSortId) {
        exit('{"code":-1,"msg":"请先创建站点分类！"}');
    }
    $scUrlArr = explode("\n",trim($_POST['scUrl']));
    $numSucc = '';
    if ($RuleId) { //如果有写入规则
    foreach($scUrlArr as $k=>$v){
    $DB->query("insert into `zrdao_collect_task` (`url`,`RuleId`,`PostSortId`,`SiteSortId`,`TaskType`,`type`,`time`) values ('".$v."','".$RuleId."','".$PostSortId."','".$SiteSortId."','".$TaskType."','0','".$ZR_time."')");
    $numSucc++;
    $content='{"code":0,"msg":"生成成功，成功添加'.$numSucc.'个任务"}';
    }
    } else {
    foreach($scUrlArr as $k=>$v){
    $DB->query("insert into `zrdao_collect_task` (`url`,`RuleId`,`PostSortId`,`SiteSortId`,`TaskType`,`type`,`time`) values ('".$v."','".$cid."','".$PostSortId."','".$SiteSortId."','".$TaskType."','0','".$ZR_time."')");
    $numSucc++;
    $content='{"code":0,"msg":"生成成功，成功添加'.$numSucc.'个任务"}';
    }
    }
    exit($content);
break;
//改变采集任务
case 'task_type':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_collect_task set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//单条删除采集
case 'task_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_collect_task WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该采集任务记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_collect_task WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除采集任务','ID".$id."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");                
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//一键跑路
case 'Pao':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $paolu=$DB->count("SELECT count(*) from zrdao_collect_task WHERE 1");
    if (!$paolu) {
    exit('{"code":-1,"msg":"采集任务数据为空！"}');
    }
   $DB->query("DELETE FROM zrdao_collect_task WHERE 1");
    exit('{"code":0,"msg":"跑路成功！"}');
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}