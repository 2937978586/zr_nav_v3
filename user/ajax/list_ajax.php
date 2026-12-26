<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
switch($act){
//运行日志table表单
case 'LogList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type==1) {
    $sql = " uid like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_log WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==2) {
    $sql = " ip like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_log WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==3) {
    $sql = " city like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_log WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    } else if ($type==4) {
    $sql = " data like '%" . $content . "%'";
    $row = $DB->query("select * from zrdao_log WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    if (!$type) {
    $sql = 1;
    $row = $DB->query("select * from zrdao_log WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    }
    foreach ($row as $rows) {
    if ($rows['uid']==0) {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">管理员</span>';
    } else if ($rows['uid']==1) {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">游客</span>';
    } else {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">UID'.$rows['uid'].'</span>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_log WHERE uid = '".$userrow['uid']."'");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//单条删除运行日志
case 'LogDel':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=intval($_GET['id']);
    $row=$DB->get_row("SELECT * FROM zrdao_log WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该运行日志不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_log WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//运行日志一键跑路
case 'LogPao':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $paolu=$DB->count("SELECT count(*) from zrdao_log WHERE 1");
    if (!$paolu) {
    exit('{"code":-1,"msg":"运行日志数据为空！"}');
    }
   $DB->query("DELETE FROM zrdao_log WHERE uid = '".$userrow['uid']."'");
    exit('{"code":0,"msg":"跑路成功！"}');
break;
//支付订单table表格
case 'PayList':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $page=isset($_GET["page"])?$_GET["page"]:1;
    $limit=isset($_GET["limit"])?$_GET["limit"]:10;
    $type=daddslashes($_GET['type']);
    $content=daddslashes($_GET['content']);
    if ($type=='0') {
    $sql = " uid like '%" . $content . "%' or name like '%" . $content . "%' or ip like '%" . $content . "%' or money like '%" . $content . "%' or trade_no like '%" . $content . "%'";
    } else if ($type==1) {
    $sql = " uid like '%" . $content . "%'";
    } else if ($type==2) {
    $sql = " name like '%" . $content . "%'";
    } else if ($type==3) {
    $sql = " ip like '%" . $content . "%'";
    } else if ($type==4) {
    $sql = " money like '%" . $content . "%'";
    } else if ($type==5) {
    $sql = " trade_no like '%" . $content . "%'";
    } else if (!$type or !$content) {
    $sql = 1;
    }
    $row = $DB->query("select * from zrdao_pay WHERE uid = '".$userrow['uid']."' and {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
    foreach ($row as $rows) {
    $rows['money']=$rows['money'].' 元';
    if ($rows['uid']==0) {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">站长</span>';
    } else if ($rows['uid']==1) {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">游客</span>';
    } else {
    $rows['user']='<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">UID'.$rows['uid'].'</span>';
    }
    if ($rows['type'] == 'qqpay') {
    $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">QQ</span>';                        
    } else if ($rows['type'] == 'wxpay') {
    $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">微信</span>';                        
    } else if ($rows['type'] == 'alipay') {
    $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">支付宝</span>';                                                
    } else if ($rows['type'] == NULL) {//未选择
    $rows['type'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-red">未选择</span>';                                                
    }
    if ($rows['status'] == 1) { //已支付 checked
    $rows['status'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已支付|未支付" checked/>';
    } else if ($rows['status'] == 0) { //未支付
    $rows['status'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="已支付|未支付"/>';
    }
    $datas[] = $rows;
    }
    $count=$DB->count("SELECT count(*) from zrdao_pay WHERE uid = '".$userrow['uid']."' ");
    $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
    echo json_encode($json);
break;
//单条删除支付订单
case 'PayDel':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $id=intval($_GET['id']);
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $row=$DB->get_row("SELECT * FROM zrdao_pay WHERE id='{$id}' limit 1");
    if (!$row) {
        exit('{"code":-1,"msg":"该支付订单不存在！"}');
    } else {
        $sql="DELETE FROM zrdao_pay WHERE id='$id' limit 1"; //注意变量sid
        if ($DB->query($sql)) {
        $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','删除支付订单','订单ID".$id."已删除','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
            exit('{"code":0,"msg":"删除成功！"}');
        } else {
            exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
        }
    }
break;
//支付订单一键跑路
case 'PayPao':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
        exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $paolu=$DB->count("SELECT count(*) from zrdao_pay WHERE 1");
    if (!$paolu) {
    exit('{"code":-1,"msg":"支付订单数据为空！"}');
    }
   $DB->query("DELETE FROM zrdao_pay WHERE uid = '".$userrow['uid']."'");
   $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','订单跑路','此用户支付订单已跑路','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"跑路成功！"}');
break;
//改变支付订单状态
case 'pay_type':
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    if ($userrow['power'] == 0) {
    exit('{"code":-1,"msg":"权限过低，拒绝操作！"}');    
    }
    $id=daddslashes(intval($_GET['id']));
    $type=daddslashes(intval($_GET['type']));
    $DB->query("update zrdao_pay set type='$type' where id='{$id}'");
    if ($type==1) {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变支付订单','ID".$id."已支付','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"订单ID'.$id.'已支付！"}');
    } else {
    $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('".$userrow['uid']."','改变支付订单','ID".$id."已未支付','".$Log_clientip."','".$Log_city."','".$ZR_time."')");		                    
    exit('{"code":0,"msg":"订单ID'.$id.'已未支付！"}');
    }
break;
default:
    exit('{"code":-4,"msg":"common：No~act！"}');
break;
}