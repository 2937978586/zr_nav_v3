<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//文章table表单
case 'PostList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "' or title like '%" . $content . "%' or sortid like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " sortid like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_post WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
    $count=$DB->count("SELECT count(*) from zrdao_post WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//发布文章
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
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
    $sql = "insert into zrdao_post (user,title,keywords,description,content,sortid,view,love,tui,img,type,time) values('管理员','$title','$keywords','$description','$content','$sortid','$view','$love','$tui','$img','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','发布文章','文章发布成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
       exit('{"code":0,"msg":"文章发布成功！"}');
    } else {
       exit('{"code":-1,"msg":"文章发布失败！' . $DB->error().'"}');
     }
break;
//改变文章状态
case 'type': 
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_post set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//单条删除
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_post WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该文章记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_post WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除文章','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//修改文章
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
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
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改文章','文章修改成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
    $sql="update `zrdao_post` set `title` ='{$title}',`keywords` ='{$keywords}',`description` ='{$description}',`content` ='{$content}',`sortid` ='{$sortid}',`view` ='{$view}',`love` ='{$love}',`tui` ='{$tui}',`img` ='{$img}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//封面上传
case 'img':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        if(daddslashes($_POST['do'])=='upload') {
            $imgurl=ZR_Upload_Img($_FILES['file']['tmp_name']);
            if($imgurl==-2) {
                $result=array("code"=>-1,"msg"=>"上传失败，请确保有本地写入权限！");
            } elseif($imgurl==-1) {
                $result=array("code"=>-1,"msg"=>"上传失败，请稍后重新上传！");
            } else {
                $result=array("code"=>0,"url"=>$imgurl);
            }
            exit(json_encode($result));
        }
        $result=array("code"=>-1,"msg"=>"NULL");
        exit(json_encode($result));
break;
//文章分类table表单
case 'SortList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type=='0') {
    $sql = " sid like '%" . $content . "%' or sortname like '%" . $content . "%' or icon like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " sid like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " sortname like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " icon like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_sort_post WHERE {$sql} order by sid desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $quantity=$DB->count("SELECT count(*) from zrdao_post WHERE sortid like '%".$rows['id']."%' ");
    $rows['post']=$quantity.' 个';
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_sort_post WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加分类
case 'sort_add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $sid=daddslashes($_POST['sid']);
    $sortname=daddslashes($_POST['sortname']);    
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);    
    $icon=daddslashes($_POST['icon']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if (!$sid) {
        exit('{"code":-1,"msg":"序号不能为空！"}');
    } else if (!preg_match($preg, $sid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$sortname) {
        exit('{"code":-1,"msg":"标题不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"描述不能为空！"}');
    } else if (!$icon) {
        exit('{"code":-1,"msg":"FA图标不能为空！"}');
    }
    $rows = $DB->get_row("select * from zrdao_sort_post where sortname='" . $sortname . "' limit 1");
    if ($rows) {
        exit('{"code":-1,"msg":"该分类名已存在！"}');
    }
    $sql = "insert into zrdao_sort_post (sid,sortname,keywords,description,icon,type,time) values('$sid','$sortname','$keywords','$description','$icon','$type','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加文章分类','文章分类【".$sortname."】添加成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
       exit('{"code":0,"msg":"添加文章分类成功！"}');
    } else {
      exit('{"code":-1,"msg":"添加文章分类失败！' . $DB->error().'"}');
    }
break;
//删除文章分类
case 'sort_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_sort_post WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该分类记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_sort_post WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除文章分类','文章分类删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");                
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改变分类状态
case 'sort_type': 
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_sort_post set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//修改分类
case 'sort_edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $sid=daddslashes($_POST['sid']);
    $sortname=daddslashes($_POST['sortname']);    
    $keywords=daddslashes($_POST['keywords']);
    $description=daddslashes($_POST['description']);    
    $icon=daddslashes($_POST['icon']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    if (!$sid) {
        exit('{"code":-1,"msg":"序号不能为空！"}');
    } else if (!$sortname) {
        exit('{"code":-1,"msg":"名称不能为空！"}');
    } else if (!preg_match($preg, $sid)) {
        exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
    } else if (!$sortname) {
        exit('{"code":-1,"msg":"名称不能为空！"}');
    } else if (!$keywords) {
        exit('{"code":-1,"msg":"关键词不能为空！"}');
    } else if (!$description) {
        exit('{"code":-1,"msg":"描述不能为空！"}');
    } else if (!$icon) {
        exit('{"code":-1,"msg":"图标不能为空！"}');  
    } else {
    $sql="update `zrdao_sort_post` set `sid` ='{$sid}',`sortname` ='{$sortname}',`keywords` ='{$keywords}',`description` ='{$description}',`icon` ='{$icon}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改文章分类','修改文章分类成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");        
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
	}
break;
//待审文章table表单
case 'ApplyList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "%' or title like '%" . $content . "%' or sortid like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " sortid like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_check_post WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
    $sortid = $DB->get_row("select * from zrdao_sort_post where id='" . $rows['sortid'] . "' limit 1");
    $rows['sortid']=$sortid['sortname'];
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_check_post WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//改变待审文章状态
case 'apply_type':
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_check_post set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//删除待审文章
case 'apply_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_check_post WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该待审文章记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_check_post WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除待审文章','ID".$id."|删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");                
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//过审文章
case 'ok':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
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
    $user=daddslashes($_POST['user']);             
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
    $rows = $DB->get_row("select * from zrdao_post where title='" . $title . "' limit 1");
    if ($rows) {
        exit('{"code":-1,"msg":"该标题已存在！"}');
    }    
    $sql = "insert into zrdao_post (title,keywords,description,sortid,content,view,love,tui,img,user,time)  values('$title','$keywords','$description','$sortid','$content','$view','$love','$tui','$img','$user','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("DELETE FROM zrdao_check_post WHERE id='$id' limit 1");        
       exit('{"code":0,"msg":"文章发布成功！"}');
    } else {
       exit('{"code":-1,"msg":"文章发布失败！' . $DB->error().'"}');
    }
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}