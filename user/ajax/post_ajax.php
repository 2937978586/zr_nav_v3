<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//文章table表单
case 'PostList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_post WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_post WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==3) {
    $sql = " sortid like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_post WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    if (!$type) {
    $sql = 1;
    $row = $DB->query("select * from zrdao_post WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    foreach ($row as $rows) {
    $rows['view']=$rows['view'].' 次';
    $rows['love']=$rows['love'].' 个';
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
    $sortid = $DB->get_row("select * from zrdao_sort_post where id='" . $rows['sortid'] . "' limit 1");
    $rows['sortid']=$sortid['sortname'];
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_post WHERE user = '".$userrow['user']."'");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//发布文章
case 'add':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $title=daddslashes($_POST['title']);
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);
    $content=daddslashes($_POST['content']);
    $sortid=daddslashes($_POST['sortid']);
    $view=daddslashes($_POST['view']);
    $love=daddslashes($_POST['love']);
    $img=daddslashes($_POST['img']);      
    $tui=daddslashes($_POST['tui']);  
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if ($conf['post_open']==0) {
        exit('{"code":-1,"msg":"站长未开启文章投稿功能！"}');
    }
    if (!$title) {
        exit('{"code":-1,"msg":"文章标题不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"描述不能为空！"}'); 
    } else if (!$content) {
        exit('{"code":-1,"msg":"文章内容禁止为空！"}');  
    } else if (!$sortid) {
        exit('{"code":-1,"msg":"请先创建一个文章分类！"}');
    } else if (!preg_match($preg, $view)) {
        exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
    } else if (!preg_match($preg, $love)) {
        exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
    }
    $rows = $DB->get_row("select * from zrdao_post where title='" . $title . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该标题已存在！"}');
    }
    if ($userrow['power']==0 or $userrow['power']==1) {
       $sql = "insert into zrdao_check_post (user,title,keywords,description,content,sortid,view,love,tui,img,type,time) values('".$userrow['user']."','$title','$keywords','$description','$content','$sortid','$view','$love','$tui','$img','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']); //管理员信息
       $sub = '【'.$title.'】等待审核｜'.$conf['name']; //邮箱标题
       $text = '文章【'.$title.'】- '.$url.'等待管理员审核！';
       $msg = youfas($sub,$text);
       $result=send_mail($mail_name,$sub,$msg);
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','发布文章','标题:".$title."|等待审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"申请成功，请等待审核！"}');
    } else {
       exit('{"code":-1,"msg":"发布文章失败！' . $DB->error().'"}');
    }
    }
    if ($userrow['power']==2) {
       $sql = "insert into zrdao_post (user,title,keywords,description,content,sortid,view,love,tui,img,type,time) values('".$userrow['user']."','$title','$keywords','$description','$content','$sortid','$view','$love','$tui','$img','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','发布文章','标题:".$titel."|权限平台管理已自动审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"发布文章成功！"}');
     } else {
       exit('{"code":-1,"msg":"发布文章失败！' . $DB->error().'"}');
     }
     }
break;
//删除文章
case 'del':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_post WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该文章记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_post WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','删除文章','文章ID:".$id."已删除','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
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
    $DB->query("update zrdao_post set type='$type' where id='{$id}'");
    if ($type==1) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变文章','ID".$id."已显示','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"文章ID'.$id.'已显示！"}');
    } else {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变文章','ID".$id."已隐藏','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"文章ID'.$id.'已隐藏！"}');
    }
break;
//修改文章
case 'edi':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0 || $userrow['power'] == 1) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }    
    $id=intval($_GET['id']);    
    $title=daddslashes($_POST['title']);
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);
    $sortid=daddslashes($_POST['sortid']);
    $content=daddslashes($_POST['content']);
    $view=daddslashes($_POST['view']);
    $love=daddslashes($_POST['love']);    
    $tui=daddslashes($_POST['tui']);  
    $img=daddslashes($_POST['img']);      
    if (!$title) {
        exit('{"code":-1,"msg":"文章标题不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"描述不能为空！"}'); 
    } else if (!$content) {
        exit('{"code":-1,"msg":"内容为空？你准备吃屎吗？"}');  
    } else if (!$sortid) {
        exit('{"code":-1,"msg":"请先创建一个文章分类！"}');
    }
    $sql="update `zrdao_post` set `title` ='{$title}',`keywords` ='{$keywords}',`description` ='{$description}',`sortid` ='{$sortid}',`user` ='{$user}',`tui` ='{$tui}',`img` ='{$img}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','修改文章','文章ID:".$id."已编辑','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
default:
    exit('{"code":-4,"msg":"common：No~Act"}');
break;
}