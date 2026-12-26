<?php
error_reporting(E_ALL);
define('IN_CRONLITE', true);
define('SYSTEM_ROOT', dirname(__FILE__).'/'); //定义核心页面变量
define('ROOT', dirname(SYSTEM_ROOT).'/'); //定义全局变量
define('TEMPLATE_ROOT',ROOT.'/template/'); //定义模板页面全局
define('SYS_KEY', 'KEY');
define('TIMESTAMP',time());
define('ZR_VERSION', 'V3.3');
define('UPDATE_TIME', '2022/10/29');
define('CACHE_FILE', 0);

date_default_timezone_set("PRC");
$date = date("Y-m-d H:i:s");

include SYSTEM_ROOT."sysmsg.php";
if (substr(PHP_VERSION,0,3) > '7.4') {
    dieT("<h3>PHP版本大于7.2，当前PHP版本(".phpversion().")</h3>",1,'',true);
} else if (substr(PHP_VERSION,0,3) < '5.6') {
    dieT("<h3>PHP版本小于5.6，当前PHP版本(".phpversion().")</h3>",1,'',true);
}

session_start();
$domain = $_SERVER['HTTP_HOST']; //输出 qq.com
$zr_protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ?"https://": "http://";
$httpdomain = $zr_protocol . $_SERVER['HTTP_HOST']; //输出 https://baidu.com

$scriptpath=str_replace('\\','/',$_SERVER['SCRIPT_NAME']);
$sitepath = substr($scriptpath, 0, strrpos($scriptpath, '/'));
$siteurl = ($_SERVER['SERVER_PORT'] == '443' ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].$sitepath.'/';
require ROOT . 'config.php';
if (!defined("SQLITE") && (!$dbconfig["user"] || !$dbconfig["dbname"]))authmsg('<h1>您还未配置数据库链接文件（即未安装）</h1>',1,'../install',true);

include(SYSTEM_ROOT."db.class.php");
$DB = new DB($dbconfig['host'], $dbconfig['user'], $dbconfig['pwd'], $dbconfig['dbname'], $dbconfig['port']);
if ($DB->query('select * from mudao_config where 1')==false)authmsg('<h1>您虽然配置了数据库链接文件，但数据库里无核心表，请重新安装！</h1>',1,'../install',true);

include(SYSTEM_ROOT."cache.class.php");
$CACHE = new CACHE();
$conf = $CACHE->pre_fetch();//获取系统配置

$site_list=$conf['site_list'];
$tui_list=$conf['tui_list'];
$kuai_list=$conf['kuai_list'];
$view=$conf['view']; //刷新一次更新浏览
if ($conf['target']==1) { //新窗口打开
    $target='target="_blank"';
} else {
    $target='';
}
$type=$conf['ranking'];
$Sql_fangshi=$conf['Sql_fangshi'];
$post_list=$conf['post_list'];
$post_type=$conf['post_ranking'];

include SYSTEM_ROOT."function.php"; //函数文件
include SYSTEM_ROOT."Muban/template.class.php"; //前台模板控制框架
include SYSTEM_ROOT."member.php"; //管理员/用户登录tooke生成
define('MuBanUrl','../template/'.$conf['template'].'/'); //模板全局

$Log_clientip=real_ip(); //获取当前IP地址
$Log_city = "中国大陆";
$ZR_time = date("Y-m-d H:i:s"); //全局时间
$ZR_uid = isset($userrow['uid']) ? $userrow['uid'] : ''; //全局用户UID

//检测网址是否可访问（返回 200 或 false）
function checkCode($url) {
    if(substr($url,0,7)!="http://" && substr($url,0,8)!="https://"){
        $url = "http://".$url;
    }
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $contents = curl_exec($ch);
    curl_close($ch);
    if($contents === false){
        return false;
    }else{
        return 200;
    }
}

//检测(common.lock)文件
if (!file_exists(ROOT . "install/common.lock") && file_exists(ROOT . "install/index.php")) {
    echo'
    <link rel="stylesheet" href="/assets/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="/assets/module/admin.css?v=318"/>';
    authmsg("
	<h2>系统检测到无 common.lock 文件</h2><ul><li><font size=\"4\">如果您尚未安装本程序，请<a href=\"../install/index.php\">前往安装</a></font></li><li><font size=\"4\">如果您已经安装本程序，请手动放置一个空的 common.lock 文件到 install文件夹下，<b>为了您站点安全，在您完成它之前我们不会工作。</b></font></li></ul><br/><h4>为什么必须建立 common.lock 文件？</h4>它是在线安装程序的保护文件，如果检测不到它，就会认为站点还没安装，此时任何人都可以安装/重装你的网站。<br/><br/>",1,'../install',true);
}