<?php
error_reporting(0);
@header('Content-Type: application/json; charset=UTF-8');

function daddslashes($string, $force = 0, $strip = FALSE) {
	!defined('MAGIC_QUOTES_GPC') && define('MAGIC_QUOTES_GPC', PHP_VERSION_ID < 70400 ? get_magic_quotes_gpc() : false);
	if(!MAGIC_QUOTES_GPC || $force) {
		if(is_array($string)) {
			foreach($string as $key => $val) {
				$string[$key] = daddslashes($val, $force, $strip);
			}
		} else {
			$string = addslashes($strip ? stripslashes($string) : $string);
		}
	}
	return $string;
}

$ZR=isset($_GET['common'])?daddslashes($_GET['common']):NULL;

switch($ZR){
case 'config': 
    if(file_exists('common.lock')){
    $result=array("code"=>-1,"msg"=>"您已经安装过，如需重新安装请删除<font color=red> install/common.lock </font>文件后再安装！");
	exit(json_encode($result));     
    }else{
    require './db.class.php';
    require '../config.php';
    if(!empty($dbconfig['user']) && !empty($dbconfig['pwd']) && !empty($dbconfig['dbname']) && $con=DB::connect($dbconfig['host'],$dbconfig['user'],$dbconfig['pwd'],$dbconfig['dbname'],$dbconfig['port'])) {
	    $db_host=$dbconfig['host'];
	    $db_port=$dbconfig['port'];
	    $db_user=$dbconfig['user'];
	    $db_pwd=$dbconfig['pwd'];
	    $db_name=$dbconfig['dbname']; 
    }else{
        $db_host=isset($_POST['host'])?daddslashes($_POST['host']):NULL;
	    $db_port=isset($_POST['port'])?daddslashes($_POST['port']):NULL;
	    $db_user=isset($_POST['user'])?daddslashes($_POST['user']):NULL;
	    $db_pwd=isset($_POST['pwd'])?daddslashes($_POST['pwd']):NULL;
	    $db_name=isset($_POST['name'])?daddslashes($_POST['name']):NULL;  
    }
    if($db_host==null || $db_port==null || $db_user==null || $db_name==null){
	$result=array("code"=>-1,"msg"=>"保存失败,请确保每项都不为空！");
	exit(json_encode($result));    
	}
		$config="<?php
\$dbconfig=array(
	'host' => '{$db_host}', //数据库服务器
	'port' => {$db_port}, //数据库端口
	'user' => '{$db_user}', //数据库用户名
	'pwd' => '{$db_pwd}', //数据库密码
	'dbname' => '{$db_name}', //数据库名
);
?>";
if(!$con=DB::connect($db_host,$db_user,$db_pwd,$db_name,$db_port)){
			if(DB::connect_errno()==2002)
			$result=array("code"=>-1,"msg"=>"连接数据库失败，数据库地址填写错误！");
			elseif(DB::connect_errno()==1045)
			$result=array("code"=>-1,"msg"=>"连接数据库失败，数据库用户名或密码填写错误！");
			elseif(DB::connect_errno()==1049)
			$result=array("code"=>-1,"msg"=>"连接数据库失败，数据库名不存在！");
			else
			$result=array("code"=>-1,"msg"=>"连接数据库失败，[".DB::connect_errno()."]".DB::connect_error());
						
		}elseif(file_put_contents('../config.php',$config)){
			if(DB::query("SELECT * FROM mudao_config")==FALSE)
			    $result=array("code"=>0,"msg"=>"数据库配置文件保存成功！","data"=>"<button class=\"layui-btn layui-btn-fluid layui-btn-radius\" lay-filter=\"mysql_install\" lay-submit>创建数据表
                        </button><br><br>");
			else
			$result=array("code"=>0,"msg"=>"数据库配置文件保存成功！","data"=>"
			<blockquote class=\"layui-elem-quote-zr-info\">系统检测到你已安装过木木导航系统</blockquote>
			 
                        <button class=\"layui-btn layui-btn-green layui-btn-fluid layui-btn-radius\" lay-filter=\"jump_install\" lay-submit>跳过安装
                        </button><br><br>
                        <button class=\"layui-btn layui-btn-fluid layui-btn-warm layui-btn-radius\" lay-filter=\"must_install\" lay-submit>强制重装
                        </button><br><br>
                    ");
			
		}else{
	   	   $result=array("code"=>-1,"msg"=>"保存失败，请确保网站根目录有写入权限");
		}
	
	exit(json_encode($result));
}
break;
case 'mysql': 
if(file_exists('common.lock')){
    $result=array("code"=>-1,"msg"=>"您已经安装过，如需重新安装请删除<font color=red> install/common.lock </font>文件后再安装！");
	exit(json_encode($result));     
}else{
include_once '../config.php';
if(!$dbconfig['user']||!$dbconfig['dbname']) {
	$result=array("code"=>-1,"msg"=>"请先填写好数据库并保存后再安装！");
	exit(json_encode($result));
}else{
    require './db.class.php';
	$sql=file_get_contents("sql.sql");
	$sql=explode(';',$sql);
	$cn = DB::connect($dbconfig['host'],$dbconfig['user'],$dbconfig['pwd'],$dbconfig['dbname'],$dbconfig['port']);
	if (!$cn) die('err:'.DB::connect_error());
	DB::query("set sql_mode = ''");
	DB::query("set names utf8");
	$t=0; $e=0; $error='';
	for($i=0;$i<count($sql);$i++) {
		if ($sql[$i]=='')continue;
		if(DB::query($sql[$i])) {
			++$t;
		}else{
			++$e;
			$error.=DB::error().'<br/>';
		}
	} 
}
if($e==0){
    unlink('./admin_set.lock');
    $result=array("code"=>0,"msg"=>"安装成功！SQL导入成功".$t."句/失败".$e."句","data"=>"
    	<form class=\"layui-form layui-form-pane\" id=\"formBasForm\" lay-filter=\"formBasForm\">
    	<div class=\"layui-tab layui-tab-brief\">
  <ul class=\"layui-tab-title\">
    <li class=\"layui-this\">站长信息</li>
  </ul>
  <div class=\"layui-tab-content\">
    <div class=\"layui-tab-item layui-show\">
    <div class=\"layui-form-item\">    
            <label class=\"layui-form-label\">管理员账号</label>
            <div class=\"layui-input-block\">
            <input type=\"text\" name=\"user\" value=\"admin\" class=\"layui-input\"  placeholder=\"登录后台的账号\" autocomplete=\"off\"disabled/>
            </div>
            </div>
            <div class=\"layui-form-item\">
            <label class=\"layui-form-label\">管理员密码</label>
            <div class=\"layui-input-block\">
            <input type=\"text\" name=\"pwd\" value=\"123456\" class=\"layui-input\" placeholder=\"登录后台的密码\" autocomplete=\"off\"disabled/>
            </div>
            </div>
            <div class=\"layui-form-item\">
            <label class=\"layui-form-label\">管理员QQ</label>
            <div class=\"layui-input-block\">
            <input type=\"text\" name=\"qq\" class=\"layui-input\" placeholder=\"管理员的QQ号\" autocomplete=\"off\"/>
            </div>
            </div>
            <hr/><i class=\"layui-icon layui-icon-tips\"></i>后台地址：域名/admin<br />修改密码，请在程序后台修改！
           </div>
           </div>
  </div>
</div>
    
            
            <button class=\"layui-btn layui-btn-fluid layui-btn-radius\" lay-filter=\"admin_info\" lay-submit>保存信息
                        </button>
                        </form><br>
    ");
	
}else{
    $result=array("code"=>-1,"msg"=>"安装失败！SQL导入成功".$t."句/失败".$e."句,错误信息：".$error."","data"=>"<blockquote class=\"layui-elem-quote-zr-danger\">安装失败！SQL导入成功".$t."句/失败".$e."句,错误信息：".$error."</blockquote>
		<button class=\"layui-btn layui-btn-danger layui-btn-fluid layui-btn-radius\" lay-filter=\"mysql_install\" lay-submit>点击重试
        </button><br><br>");
}
exit(json_encode($result));
}
break;
case 'admin': 
    if(file_exists('common.lock')){
    $result=array("code"=>-1,"msg"=>"您已经安装过，如需重新安装请删除<font color=red> install/common.lock </font>文件后再安装！");
	exit(json_encode($result));     
    }else{
    if(file_exists('./admin_set.lock')){
    $result=array("code"=>-1,"msg"=>"保存失败，请先删除install目录下的ZR.lock！");
    exit(json_encode($result));
    }
	$qq=isset($_POST['qq'])?daddslashes($_POST['qq']):NULL;
	if(!$qq){
	$result=array("code"=>-1,"msg"=>"QQ号不能为空！");
	exit(json_encode($result));
	} else if (strlen($qq) > 11 || strlen($qq) < 5 || !preg_match('/^[0-9]+$/',$qq)) {
	$result=array("code"=>-1,"msg"=>"QQ格式错误！");
	exit(json_encode($result));
	}
    require 'db.class.php';
	include_once '../config.php';
	$cn = DB::connect($dbconfig['host'],$dbconfig['user'],$dbconfig['pwd'],$dbconfig['dbname'],$dbconfig['port']);
    $sql[]="update mudao_config set v='".$qq."' where k='kfqq' limit 1";
    $sql[]="update mudao_config set v='".$qq."@qq.com' where k='email' limit 1";
    $sql[]="update mudao_config set v='".$qq."@qq.com' where k='mail_recv' limit 1";
	if (!$cn) die('err:'.DB::connect_error());
	DB::query("set sql_mode = ''");
	DB::query("set names utf8");
	$t=0; $e=0; $error='';
	for($i=0;$i<count($sql);$i++) {
		if ($sql[$i]=='')continue;
		if(DB::query($sql[$i])) {
			++$t;
		}else{
			++$e;
			$error.=DB::error().'<br/>';
		}
	}
if($e==0){
    file_put_contents('./admin_set.lock','木木管理员信息锁');

    $result=array("code"=>0,"msg"=>"保存成功！");
}else{
    $result=array("code"=>-1,"msg"=>"保存失败！SQL更新成功".$t."句/失败".$e."句<br/>错误信息：".$error."");
}
exit(json_encode($result));
}
break;
case 'put_install_lock':
if(file_exists('common.lock')){
    $result=array("code"=>-1,"msg"=>"您已经安装过，如需重新安装请删除<font color=red> install/common.lock </font>文件后再安装！");
	exit(json_encode($result));     
}else{
    file_put_contents('./common.lock','木木导航系统，');
    $result=array("code"=>0,"msg"=>"创建木木安装锁成功！");
    exit(json_encode($result));  
}
break;  
default:
	exit('{"code":-4,"msg":"AJAX文件正常！"}');
break;
}