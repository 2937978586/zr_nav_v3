<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//广告table表单
case 'AdList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "%' or title like '%" . $content . "%' or url like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " url like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_ad WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $rows['view']=$rows['view'].' 次';
    $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
    if ($rows['editime']<$ZR_time) {
    if ($rows['editime']=='0000-00-00 00:00:00') {
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else if ($rows['type']==0) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    } else {
    $rows['type']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">已到期</span>';
    }
    } else if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else if ($rows['type']==0) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
	if ($rows['leixing'] == 1) {
	$rows['weizhi'] = '暂无';
    $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">文字广告</span>';
    } else if ($rows['leixing'] == 2) {
    $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">图片广告</span>';
    }
	if ($rows['weizhi'] == 1) {
	$rows['weizhi'] = '网站首页';
    } else if ($rows['weizhi'] == 2) {
	$rows['weizhi'] = '申请收录';
    } else if ($rows['weizhi'] == 3) {
	$rows['weizhi'] = '搜索结果';
    } else if ($rows['weizhi'] == 4) {
	$rows['weizhi'] = '站点详细';
    } else if ($rows['weizhi'] == 5) {
	$rows['weizhi'] = '站点分类';
    } else if ($rows['weizhi'] == 6) {
	$rows['weizhi'] = '文章详细';
    } else if ($rows['weizhi'] == 7) {
	$rows['weizhi'] = '文章分类';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_ad WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//添加广告
case 'add':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $title=daddslashes($_POST['title']);
    $leixing=daddslashes($_POST['leixing']);
    $url=daddslashes($_POST['url']);
    $img=daddslashes($_POST['img']);
    $weizhi=daddslashes($_POST['weizhi']);
    $timetype=daddslashes($_POST['timetype']);
    $quantity=daddslashes($_POST['quantity']);
    $zdy=daddslashes($_POST['zdy']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    if (!$title) {
        exit('{"code":-1,"msg":"广告标题不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"广告链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if ($leixing==2) {
    if (!$img) {
        exit('{"code":-1,"msg":"广告图片不能为空！"}');
    }
    } else if ($timetype==1) {
    if (!$quantity) {
        exit('{"code":-1,"msg":"月份续费次数不能为空！"}');
    } else if (!preg_match($preg, $quantity)) {
        exit('{"code":-1,"msg":"月份续费次数只能为数字且是正数！"}');
    }
    } else if ($timetype==3) {
    if (!$zdy) {
        exit('{"code":-1,"msg":"自定义时间不能为空！"}');
    }
    }
    if ($timetype==1) {
    $time=date("Y-m-d H:i:s",strtotime(" +".$quantity." month"));
    } else if ($timetype==2) {
    $time='0000-00-00 00:00:00';
    } else if ($timetype==3) {
    $time=$zdy;
    }
    $rows = $DB->get_row("select * from zrdao_ad where title='" . $title . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该广告标题已存在！"}');
    }
    $sql = "insert into zrdao_ad (title,url,img,leixing,weizhi,type,view,user,editime,timetype,time)  values('$title','$url','$img','$leixing','$weizhi','$type','0','管理员','$time','$timetype','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加广告','广告标题|".$title."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"添加广告成功！"}');
    } else {
       exit('{"code":-1,"msg":"添加广告失败！' . $DB->error().'"}');
    }
break;
//单条删除广告
case 'del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_ad WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该广告记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_ad WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除广告','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改广告状态
case 'type': 
    if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_ad set type='$type' where id='{$id}'");
    exit('{"code":0,"msg":"succ"}');
break;
//修改广告
case 'edi':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);    
    $title=daddslashes($_POST['title']);
    $leixing=daddslashes($_POST['leixing']);
    $url=daddslashes($_POST['url']);
    $img=daddslashes($_POST['img']);
    $weizhi=daddslashes($_POST['weizhi']);
    $timetype=daddslashes($_POST['timetype']);
    $zdy=daddslashes($_POST['zdy']);
    $type=daddslashes($_POST['type']);
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    if (!$title) {
        exit('{"code":-1,"msg":"广告标题不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"广告链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if ($leixing==2) {
    if (!$img) {
        exit('{"code":-1,"msg":"广告图片不能为空！"}');
    }
    } else if ($timetype==3) {
    if (!$zdy) {
        exit('{"code":-1,"msg":"自定义时间不能为空！"}');
    }
    }
    if ($timetype==1) {
    $time=date("Y-m-d H:i:s",strtotime(" +1 month"));
    } else if ($timetype==2) {
    $time='0000-00-00 00:00:00';
    } else if ($timetype==3) {
    $time=$zdy;
    }
    $sql="update `zrdao_ad` set `title` ='{$title}',`url` ='{$url}',`img` ='{$img}',`leixing` ='{$leixing}',`weizhi` ='{$weizhi}',`type` ='{$type}',`editime` ='{$time}',`timetype` ='{$timetype}',`time` ='{$ZR_time}' where `id`='{$id}'";    
	if($DB->query($sql)){
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改广告','修改成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		            	
		exit('{"code":0,"msg":"修改成功"}');
	}else{
		exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
	}
break;
//广告图片上传
case 'ad_img':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        if(daddslashes($_POST['do'])=='upload') {
            $imgurl=ad_img($_FILES['file']['tmp_name']);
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
//待审广告table表单
case 'ApplyList':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==0) {
    $sql = " user like '%" . $content . "%' or title like '%" . $content . "%' or url like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " url like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_check_ad WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $rows['view']=$rows['view'].' 次';
    $rows['url']='<a ew-href="../goto.php?url='.$rows['url'].'">'.$rows['url'].'</a>';
    if ($rows['editime']<$ZR_time) {
    if ($rows['editime']=='0000-00-00 00:00:00') {
    if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else if ($rows['type']==0) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
    } else {
    $rows['type']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">已到期</span>';
    }
    } else if ($rows['type']==1) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
    } else if ($rows['type']==0) {
    $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
    }
	if ($rows['leixing'] == 1) {
	$rows['weizhi'] = '暂无';
    $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">文字广告</span>';
    } else if ($rows['leixing'] == 2) {
    $rows['leixing'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">图片广告</span>';
    }
	if ($rows['weizhi'] == 1) {
	$rows['weizhi'] = '网站首页';
    } else if ($rows['weizhi'] == 2) {
	$rows['weizhi'] = '申请收录';
    } else if ($rows['weizhi'] == 3) {
	$rows['weizhi'] = '搜索结果';
    } else if ($rows['weizhi'] == 4) {
	$rows['weizhi'] = '站点详细';
    } else if ($rows['weizhi'] == 5) {
	$rows['weizhi'] = '站点分类';
    } else if ($rows['weizhi'] == 6) {
	$rows['weizhi'] = '文章详细';
    } else if ($rows['weizhi'] == 7) {
	$rows['weizhi'] = '文章分类';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_check_ad WHERE 1");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//单条删除待审广告
case 'apply_del':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_check_ad WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该广告记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_check_ad WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除待审广告','广告ID".$id."删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//过审广告
case 'ok':
    if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);        
    $title=daddslashes($_POST['title']);
    $leixing=daddslashes($_POST['leixing']);
    $url=daddslashes($_POST['url']);
    $img=daddslashes($_POST['img']);
    $weizhi=daddslashes($_POST['weizhi']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    if (!$title) {
        exit('{"code":-1,"msg":"广告标题不能为空！"}');
    } else if (!$url) {
        exit('{"code":-1,"msg":"广告链接不能为空！"}');
    } else if (!preg_match($preg2, $url)) {
        exit('{"code":-1,"msg":"链接格式错误！"}');
    } else if ($leixing==2) {
    if (!$img) {
        exit('{"code":-1,"msg":"广告图片不能为空！"}');
    }
    }
    $rows = $DB->get_row("select * from zrdao_ad where title='" . $title . "' limit 1");
    if ($rows) {
       exit('{"code":-1,"msg":"该广告标题已存在！"}');
    }
    $row = $DB->get_row("select * from zrdao_check_ad where id='" . $id . "' limit 1");
    $sql = "insert into zrdao_ad (title,url,img,leixing,weizhi,type,view,user,editime,timetype,time)  values('$title','$url','$img','$leixing','$weizhi','$type','0','".$row['user']."','".$row['editime']."','".$row['timetype']."','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("DELETE FROM zrdao_check_ad WHERE id='$id' limit 1");
       exit('{"code":0,"msg":"审核成功！"}');
    } else {
      exit('{"code":-1,"msg":"审核失败！' . $DB->error().'"}');
    }
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}