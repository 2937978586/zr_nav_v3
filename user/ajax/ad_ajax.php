<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
switch($act){
//广告table表单
case 'AdList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==1) {
    $sql = " user like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_ad WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==2) {
    $sql = " title like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_ad WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==3) {
    $sql = " url like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_ad WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    if (!$type) {
    $sql = 1;
    $row = $DB->query("select * from zrdao_ad WHERE user = '".$userrow['user']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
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
    $count=$DB->count("SELECT count(*) from zrdao_ad WHERE user = '".$userrow['user']."'");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//获取广告信息
case 'getadhtml':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $type = intval($_POST['id']);
    if (!$type) {
    exit('{"code":-1,"msg":"请选择广告类型！"}');
    }
    if ($type==1) { //文字广告
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['text_moon'].'</b>元<p>
    永久价格：<b>'.$conf['text_permanent'].'</b>元
    </blockquote>
                <div class="layui-form-item">
                    <label class="layui-form-label">广告标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入广告的标题" class="layui-input" />
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="请输入广告跳转的链接" class="layui-input" />
                    </div>
                </div>
    ';
    } else if ($type==2) {
    $data.='                <div class="layui-form-item">
                    <label class="layui-form-label">广告标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入广告的标题" class="layui-input" />
                    </div>
                </div>

                    
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="请输入广告跳转的链接" class="layui-input" />
                    </div>
                </div>
                
           <div class="layui-form-item">
                <label class="layui-form-label">封面地址</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="填写图片URL，没有请留空" style="padding-right: 80px;">    
                <a href="javascript:fileView()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:fileSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告位置</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="weizhi" lay-filter="weizhi">
                    <option value="">请选择广告位置</option>
                    <option value="1">网站首页</option>
                    <option value="2">申请收录</option>
                    <option value="3">搜索结果</option>
                    <option value="4">站点详细</option>
                    <option value="5">站点分类</option>
                    <option value="6">文章详细</option>
                    <option value="7">文章分类</option>
                    </select>
                    </div>
                    </div>
                    <div id="weizhi"></div>
    ';
    }
    $result = array(
    'code' => 0,
    'msg' => '获取成功！',
    'data' => $data
    );
exit(json_encode($result));
break;
//获取位置广告价格
case 'getweizhihtml':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $type = intval($_POST['id']);
    if (!$type) {
    exit('{"code":-1,"msg":"请选择广告位置！"}');
    }
    if ($type==1) { //首页
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_home_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_home_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==2) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_apply_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_apply_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==3) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_such_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_such_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==4) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_site_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_site_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==5) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_sites_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_sites_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==6) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_post_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_post_permanent'].'</b>元
    </blockquote>
    ';
    } else if ($type==7) {
    $data.='
    <blockquote class="layui-elem-quote-zr-info">
    月费价格：<b>'.$conf['ad_img_posts_moon'].'</b>元<p>
    永久价格：<b>'.$conf['ad_img_posts_permanent'].'</b>元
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
//购买广告
case 'add':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $title=daddslashes($_POST['title']);
    $leixing=daddslashes($_POST['leixing']);
    $url=daddslashes($_POST['url']);
    $img=daddslashes($_POST['img']);
    $weizhi=daddslashes($_POST['weizhi']);
    $timetype=daddslashes($_POST['timetype']);
    $quantity=daddslashes($_POST['quantity']);
    $type=daddslashes($_POST['type']);
    $preg = "/^\d*$/";
    $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
    $rows = $DB->get_row("select * from zrdao_ad where title='" . $title . "' limit 1");
    if (!$title) {
        exit('{"code":-1,"msg":"广告标题不能为空！"}');
    } else if ($rows) {
       exit('{"code":-1,"msg":"该广告标题已存在！"}');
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
    }
    if ($timetype==1) {
    $time=date("Y-m-d H:i:s",strtotime(" +".$quantity." month"));
    $log_time='续费'.$quantity.'个月份';
    } else if ($timetype==2) {
    $time='0000-00-00 00:00:00';
    $log_time='永久广告';
    }
    if ($leixing==1) { //文字广告
    $log_type='文字广告';
    if ($timetype==1) {
    $rmb=$quantity*$conf['text_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['text_permanent'];
    }
    } else if ($leixing==2) { //图片广告
    $log_type='图片广告';
    if ($weizhi==1) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_home_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_home_permanent'];
    }
    } else if ($weizhi==2) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_apply_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_apply_permanent'];
    }
    } else if ($weizhi==3) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_such_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_such_permanent'];
    }
    } else if ($weizhi==4) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_site_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_site_permanent'];
    }
    } else if ($weizhi==5) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_sites_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_sites_permanent'];
    }
    } else if ($weizhi==6) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_post_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_post_permanent'];
    }
    } else if ($weizhi==7) {
    if ($timetype==1) {
    $rmb=$quantity*$conf['ad_img_posts_moon'];
    } else if ($timetype==2) {
    $rmb=$conf['ad_img_posts_permanent'];
    }
    }
    }
    if ($userrow['rmb'] < $rmb) {
    exit('{"code":-1,"msg":"余额不足以购买此广告位！<br>还差 <b>'.($rmb - $userrow['rmb']).'</b> 元！"}');
    }
    if ($conf['ad_check']==1 && $conf['ad_check_user']==1) { //广告审核 并且开启了用户审核
    $check = $DB->get_row("select * from zrdao_check_ad where title='" . $title . "' limit 1");
    if ($check) {
       exit('{"code":-1,"msg":"此广告正在审核中！"}');
    }
    $sql = "insert into zrdao_check_ad (title,url,img,leixing,weizhi,type,view,user,editime,timetype,time)  values('$title','$url','$img','$leixing','$weizhi','1','0','".$userrow['user']."','$time','$timetype','$ZR_time')";
    if ($DB->query($sql)) {
       $mail_name=$conf['mail_recv'];
   	   $sub = $conf['name'].' - 待审广告';
       $text = '标题：'.$title.'，地址：'.$url.'，操作时间：'.$ZR_time.'IP地址：'.$Log_clientip.'';//发送的信息
       $msg = youfas($sub,$text);
       send_mail($mail_name,$sub,$msg);
       $DB->query("update `zrdao_user` set `rmb` = '" . ($userrow['rmb']-$rmb) . "' where uid = '" . $userrow['uid'] . "' ");
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','购买广告','广告类型:".$log_type."|广告标题:".$title."|广告到期:".$log_time."|等待管理员审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"请等待管理员审核广告！"}');
    } else {
       exit('{"code":-1,"msg":"添加广告失败！' . $DB->error().'"}');
    }
    } else { //无审核或者没开启用户审核
    $sql = "insert into zrdao_ad (title,url,img,leixing,weizhi,type,view,user,editime,timetype,time)  values('$title','$url','$img','$leixing','$weizhi','1','0','".$userrow['user']."','$time','$timetype','$ZR_time')";
    if ($DB->query($sql)) {
       $DB->query("update `zrdao_user` set `rmb` = '" . ($userrow['rmb']-$rmb) . "' where uid = '" . $userrow['uid'] . "' ");
       $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','购买广告','广告类型:".$log_type."|广告标题:".$title."|广告到期:".$log_time."','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
       exit('{"code":0,"msg":"添加广告成功！"}');
    } else {
       exit('{"code":-1,"msg":"添加广告失败！' . $DB->error().'"}');
    }
    }
break;
//单条删除广告
case 'del':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_ad WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该广告记录不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_ad WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','删除广告','广告ID:".$id."已删除','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//改广告状态
case 'type':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_ad set type='$type' where id='{$id}'");
    if ($type==1) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变广告','ID".$id."已显示','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"广告ID'.$id.'已显示！"}');
    } else {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变广告','ID".$id."已隐藏','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"广告ID'.$id.'已隐藏！"}');
    }
break;
//广告图片上传
case 'ad_img':
        if(!$islogin2)exit('{"code":-1,"msg":"未登录！"}');
        if(daddslashes($_POST['do'])=='upload') {
            $imgurl=ad_img($_FILES['file']['tmp_name']);
            if($imgurl==-2) {
                $result=array("code"=>-1,"msg"=>"上传失败，请确保有本地写入权限！");
            } elseif($imgurl==-1) {
                $result=array("code"=>-1,"msg"=>"上传失败，请稍后重新上传！");
            } else {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','上传广告图','图片：".$_FILES['file']['tmp_name'].".png','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
                $result=array("code"=>0,"url"=>$imgurl);
            }
            exit(json_encode($result));
        }
        $result=array("code"=>-1,"msg"=>"NULL");
        exit(json_encode($result));
break;
default:
    exit('{"code":-4,"msg":"common：No~Act"}');
break;
}