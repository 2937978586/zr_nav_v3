<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function webServer(){
    if (!isset($_SERVER['SERVER_SOFTWARE'])) {
        return '未检测到服务器类型';
    }
    $webServer = strtolower($_SERVER['SERVER_SOFTWARE']);
    if (strpos($webServer, 'apache') !== false) {
        return 'apache';
    } elseif (strpos($webServer, 'nginx') !== false) {
        return 'nginx';
    }else{
        return '未检测到服务器类型';
    }
}
function get_curl($url,$post=0,$referer=0,$cookie=0,$header=0,$ua=0,$nobaody=0){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,$url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $httpheader[] = "Accept: */*";
    $httpheader[] = "Accept-Encoding: gzip,deflate,sdch";
    $httpheader[] = "Accept-Language: zh-CN,zh;q=0.8";
    $httpheader[] = "Connection: close";
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    if($post){
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);
    if($header){
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
    }
    if($cookie){
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    if($referer){
        if($referer==1){
            curl_setopt($ch, CURLOPT_REFERER, 'http://m.qzone.com/infocenter?g_f=');
        }else{
            curl_setopt($ch, CURLOPT_REFERER, $referer);
        }
    }
    if($ua){
        curl_setopt($ch, CURLOPT_USERAGENT,$ua);
    }else{
        curl_setopt($ch, CURLOPT_USERAGENT,'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 Safari/537.36');
    }
    if($nobaody){
        curl_setopt($ch, CURLOPT_NOBODY,1);
    }
    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
    $ret = curl_exec($ch);
    curl_close($ch);
    return $ret;
}
function curl_get($url)
{
    $ch=curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; U; Android 4.4.1; zh-cn; R815T Build/JOP40D) AppleWebKit/533.1 (KHTML, like Gecko)Version/4.0 MQQBrowser/4.5 Mobile Safari/533.1');
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $content=curl_exec($ch);
    curl_close($ch);
    return($content);
}
/**
 * 传入数组进行HTTP POST请求
 */
function curl_post($url, $post_data = array(), $header = 'array("Content-Type:multipart/x-www-form-urlencoded", "token:test", "client:h5")', $data_type = 'json' , $timeout = 5) {
    $header = empty($header) ? '' : $header;
    //支持json数据数据提交
    if($data_type == 'json'){
        $post_string = json_encode($post_data);
    }elseif($data_type == 'array') {
        $post_string = $post_data;
    }elseif(is_array($post_data)){
        $post_string = http_build_query($post_data, '', '&');
    }

    $ch = curl_init();    // 启动一个CURL会话
    curl_setopt($ch, CURLOPT_URL, $url);     // 要访问的地址
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);  // 对认证证书来源的检查   // https请求 不验证证书和hosts
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);  // 从证书中检查SSL加密算法是否存在
    curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']); // 模拟用户使用的浏览器
    //curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); // 使用自动跳转
    //curl_setopt($curl, CURLOPT_AUTOREFERER, 1); // 自动设置Referer
    curl_setopt($ch, CURLOPT_POST, true); // 发送一个常规的Post请求
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);     // Post提交的数据包
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);     // 设置超时限制防止死循环
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    //curl_setopt($curl, CURLOPT_HEADER, 0); // 显示返回的Header区域内容
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);     // 获取的信息以文件流的形式返回
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header); //模拟的header头
    $result = curl_exec($ch);

    // 打印请求的header信息
    //$a = curl_getinfo($ch);
    //var_dump($a);

    curl_close($ch);
    return $result;
}
function checkIfActive($string) {
    $array=explode(',',$string);
    $php_self=substr($_SERVER['REQUEST_URI'],strrpos($_SERVER['REQUEST_URI'],'/')+1,strrpos($_SERVER['REQUEST_URI'],'.')-strrpos($_SERVER['REQUEST_URI'],'/')-1);
    if (in_array($php_self,$array)){
        return 'active';
    }else
        return null;
}
function dstrpos($string, $arr) {
    if(empty($string)) return false;
    foreach((array)$arr as $v) {
        if(strpos($string, $v) !== false) {
            return true;
        }
    }
    return false;
}
function get_server_ip() {
    if(isset($_SERVER)) {
        if($_SERVER['SERVER_ADDR'])
            $get_ip = $_SERVER['SERVER_ADDR'];
        else
            $get_ip = $_SERVER['LOCAL_ADDR'];
    }else{
        $get_ip = getenv('SERVER_ADDR');
    }
    return $get_ip;
}
function checkmobile() {
    $useragent = strtolower($_SERVER['HTTP_USER_AGENT']);
    $ualist = array('android', 'midp', 'nokia', 'mobile', 'iphone', 'ipod', 'blackberry', 'windows phone');
    if((dstrpos($useragent, $ualist) || strexists($_SERVER['HTTP_ACCEPT'], "VND.WAP") || strexists($_SERVER['HTTP_VIA'],"wap"))){
        return true;
    }else{
        return false;
    }
}
function getSubstr($str, $leftStr, $rightStr)
{
    $left = strpos($str, $leftStr);
    //echo '左边:'.$left;
    $right = strpos($str, $rightStr,$left);
    //echo '<br>右边:'.$right;
    if($left < 0 or $right < $left) return '';
    return substr($str, $left + strlen($leftStr), $right-$left-strlen($leftStr));
}

function isValidDomain($domain)
{
    //判断是否包含 .
    if(strpos($domain, '.') === false) {
        return false;//未包含“.”
    }

    //以 . 分割
    $explode = explode(".", $domain);
    $strlenAll = 0;

    foreach ($explode as $k=>$v) {
        if(empty($v)){
            return false;
            break;
        }
        //判断是否包含了除 a-z或A-Z或0-9或- 以外的字符
        $rule = '/^(?!-)+[a-zA-Z0-9-\*]*$/';
        $match = preg_match($rule, $v);
        if($match === (int) 0){
            return false;//包含了除 a-z或A-Z或0-9或- 以外的字符
            break;
        }

        $strlen = strlen($v);
        if($k > (int) 0){
            $strlenAll = $strlen+$strlenAll;
        }

        //判断每段域名长度是否大于 1位 和 小于 63位
        if($strlen < (int) 1 || $strlen > (int) 63){
            return false;//域名长度格式不规范
            break;
        }

        //判断域名总长度是否超过 255位
        if($strlenAll > (int) 255){
            return false;//域名总长度超过了 255（不包含连接符“.”）
            break;
        }
    }

    return true;
}
function saveSetting($k, $v){
    global $DB;
    $v = daddslashes($v);
    return $DB->query("REPLACE INTO mudao_config SET v='$v',k='$k'");
}

function getIp() {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])) { $list = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);$ip = $list[0]; }
    if (!ip2long($ip)) {
        $ip = '';
    }
    return $ip;
}
function real_ip(){
    $ip = $_SERVER['REMOTE_ADDR'];
    if(isset($_SERVER['HTTP_X_FORWARDED_FOR']) && preg_match_all('#\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}#s', $_SERVER['HTTP_X_FORWARDED_FOR'], $matches)) {
        foreach ($matches[0] AS $xip) {
            if (!preg_match('#^(10|172\.16|192\.168)\.#', $xip)) {
                $ip = $xip;
                break;
            }
        }
    } elseif (isset($_SERVER['HTTP_CLIENT_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_CF_CONNECTING_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (isset($_SERVER['HTTP_X_REAL_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_X_REAL_IP'])) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    return $ip;
}
function get_ip_city($ip)
{
    if($ip != '127.0.0.1'){
        $url = 'http://whois.pconline.com.cn/ipJson.jsp?json=true&ip=';
        $city = get_curl($url . $ip);
        $city = mb_convert_encoding($city, "UTF-8", "GB2312");
        $city = json_decode($city, true);
        if ($city['city']) {
            $location = $city['pro'].$city['city'];
        } else {
            $location = $city['pro'];
        }
        if($location){
            return $location;
        }else{
            return false;
        }
    }else{
        return '127.0.0.1';
    }
}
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
function strexists($string, $find) {
    return !(strpos($string, $find) === FALSE);
}

function authcode($string, $operation = 'DECODE', $key = '', $expiry = 0) {
    $ckey_length = 4;
    $key = md5($key ? $key : ENCRYPT_KEY);
    $keya = md5(substr($key, 0, 16));
    $keyb = md5(substr($key, 16, 16));
    $keyc = $ckey_length ? ($operation == 'DECODE' ? substr($string, 0, $ckey_length): substr(md5(microtime()), -$ckey_length)) : '';
    $cryptkey = $keya.md5($keya.$keyc);
    $key_length = strlen($cryptkey);
    $string = $operation == 'DECODE' ? base64_decode(substr($string, $ckey_length)) : sprintf('%010d', $expiry ? $expiry + time() : 0).substr(md5($string.$keyb), 0, 16).$string;
    $string_length = strlen($string);
    $result = '';
    $box = range(0, 255);
    $rndkey = array();
    for($i = 0; $i <= 255; $i++) {
        $rndkey[$i] = ord($cryptkey[$i % $key_length]);
    }
    for($j = $i = 0; $i < 256; $i++) {
        $j = ($j + $box[$i] + $rndkey[$i]) % 256;
        $tmp = $box[$i];
        $box[$i] = $box[$j];
        $box[$j] = $tmp;
    }
    for($a = $j = $i = 0; $i < $string_length; $i++) {
        $a = ($a + 1) % 256;
        $j = ($j + $box[$a]) % 256;
        $tmp = $box[$a];
        $box[$a] = $box[$j];
        $box[$j] = $tmp;
        $result .= chr(ord($string[$i]) ^ ($box[($box[$a] + $box[$j]) % 256]));
    }
    if($operation == 'DECODE') {
        if((substr($result, 0, 10) == 0 || substr($result, 0, 10) - time() > 0) && substr($result, 10, 16) == substr(md5(substr($result, 26).$keyb), 0, 16)) {
            return substr($result, 26);
        } else {
            return '';
        }
    } else {
        return $keyc.str_replace('=', '', base64_encode($result));
    }
}
//发送邮件
function send_mail($to, $sub, $msg) {
    global $conf;
    require_once SYSTEM_ROOT . 'PHPMailer/Exception.php';
    require_once SYSTEM_ROOT . 'PHPMailer/PHPMailer.php';
    require_once SYSTEM_ROOT . 'PHPMailer/SMTP.php';
    $mailer = new PHPMailer(true);                                            // Passing `true` enables exceptions
    try {
        //服务器配置
        $mailer->CharSet = 'UTF-8';                                                   //设定邮件编码
        $mailer->SMTPDebug = 0;                                                       // 调试模式输出
        $mailer->isSMTP();                                                            // 使用SMTP
        $mailer->Host = $conf['mail_smtp'];                                              // SMTP服务器
        $mailer->SMTPAuth = true;                                                     // 允许 SMTP 认证
        $mailer->Username = $conf['mail_name'];                                      // SMTP 用户名  即邮箱的用户名
        $mailer->Password = $conf['mail_pwd'];                                      // SMTP 密码  部分邮箱是授权码(例如163邮箱)
        $mailer->SMTPSecure = $mailer::ENCRYPTION_SMTPS;                              // 允许 TLS 或者ssl协议
        $mailer->Port = $conf['mail_port'];                                              // 服务器端口 25 或者465 具体要看邮箱服务器支持
        $mailer->setFrom($conf['mail_name'], $conf['name']);                          //发件人
        $mailer->addAddress($to, $to);                                                // 收件人
        $mailer->addReplyTo($conf['mail_name'], $conf['name']);                       //回复的时候回复给哪个邮箱 建议和发件人一致
        //邮件内容
        $mailer->isHTML(true);                                                  // 是否以HTML文档格式发送  发送后客户端可直接显示对应HTML内容
        $mailer->Subject = $sub;
        $mailer->Body = $msg;
        $mailer->AltBody = daddslashes($msg);
        $mailer->send();
        return true;
    } catch(Exception $e) {
        return $mailer->ErrorInfo;
    }
}
//发信模板
function youfas($title,$msg)
{
    global $DB, $conf;
    include_once SYSTEM_ROOT . "PHPMailer/Email_Temp.php";
    $name = "email".$conf['email_temp'];
    $text = $name($title,$msg,$conf,$date);
    return $text;
}
function cjRule($str,$num=false){
    $param = [
        'common' => $num,
    ];
    return parseParam($str,$param);
}
function parseParam($content,$param){
    $ret = [];
    $leftDelimiter = '{';
    $rightDelimiter = '}';
    foreach ($param as $k => $v) {
        $ret[$leftDelimiter . $k . $rightDelimiter] = $v;
    }
    $content = strtr($content, $ret);
    return $content;
}
function ZR_Upload_Img($uploadimg){
    $filename = md5_file(daddslashes($uploadimg)).'.png';
    $fileurl = '/assets/ZRcx_img/'.$filename;
    if(copy(daddslashes($uploadimg), ROOT.$fileurl)){
        return $fileurl;
    }else{
        return -1;
    }
}
function qqname($qq){
    $urlPre ='http://r.qzone.qq.com/fcg-bin/cgi_get_portrait.fcg?g_tk=1518561325&uins=';
    $data = file_get_contents($urlPre . $qq);
    $data = iconv("GB2312", "UTF-8", $data);
    $pattern = '/portraitCallBack\\((.*)\\)/is';
    preg_match($pattern, $data, $result);
    $result = $result[1];
    $result = json_decode($result, true);
    $qqname=$result["$qq"][6];
    if(!$qqname){
        $name=$userrow['uid'];
    }else{
        $name=$qqname;
    }
    return $name;
}
//检测是否外链到本站
function checkExternalLink($url) {
    $text = httpGet($url);
    return stripos($text, $_SERVER['HTTP_HOST']);
}
//httpGet
function httpGet($url) {
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 500);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    $result = curl_exec($curl);
    curl_close($curl);
    return $result;
}
function zzRule($str){
    $res = addcslashes($str,'"/');
    return $res;
}
//采集图片
function collect_post_img($uploadimg){
    $filename = md5_file(daddslashes($uploadimg)).'.png';
    $fileurl = '/assets/ZRcx_img/'.$filename;
    if(copy(daddslashes($uploadimg), ROOT.$fileurl)){
        return $fileurl;
    }else{
        return -1;
    }
}
//获取文章内容第一张图片
function getpic($text){
    global $conf;
    $temp=mt_rand(6,13);
    preg_match_all("#<img.*\>#isU",$text,$ereg);//先通过正则匹配出来所有的
    $img=$ereg[0][0];//这里返回匹配到的数组
    if(!$img){//如果无图片随机显示
        $img_path=$conf['post_png'];
    }else{
        preg_match_all ("#src=('|\")(.*)('|\")#isU", $img, $img1); //使用正则获取所有图片地址
        $img_path =$img1[2][0];//获取第一张图片路径
    }
    return $img_path;
}
//广告上传
function ad_img($uploadimg){
    $filename = md5_file(daddslashes($uploadimg)).'.png';
    $fileurl = '/assets/ZRad_img/'.$filename;
    if(copy(daddslashes($uploadimg), ROOT.$fileurl)){
        return $fileurl;
    }else{
        return -1;
    }
}
//安全中心
function sec_check()
{
    global $conf;
    global $dbconfig;
    $_var_2 = array("readme.txt.zip", "mini.php.zip", "index.php.zip", "cron.php.zip", "config.php.zip", "api.php.zip", "ajax.php.zip", "archive.zip", "wwwroot.zip", "www.zip", "web.zip", "bf.zip", "beifen.zip", "backup.zip", "yuanma.zip", "1.zip", "2.zip", "daiauthguao.zip", "ds.zip", "htdocs.zip", "wz.zip", "1.zip", "2.zip", "123.zip");
    foreach ($_var_2 as $_var_3) {
        if (file_exists(ROOT . $_var_3)) {
            unlink(ROOT . $_var_3);
        }
    }
    $_var_4 = glob(ROOT . "zr_release_*");
    foreach ($_var_4 as $_var_5) {
        unlink($_var_5);
    }
    $_var_4 = glob(ROOT . "zr_update_*");
    foreach ($_var_4 as $_var_5) {
        unlink($_var_5);
    }
    $ZR = array();
    $_var_4 = glob(ROOT . "assets/img/*.php");
    foreach ($_var_4 as $_var_5) {
        unlink($_var_5);
    }

    if (strpos($_SERVER["SERVER_SOFTWARE"], "kangle") !== false && function_exists("pcntl_exec")) {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">高危</span>&nbsp;当前主机为kangle且开启了php的pcntl组件，会被黑客入侵，请联系主机商修复或更换主机</a>";
    }
    if (strpos($_SERVER["SERVER_SOFTWARE"], "kangle") !== false && count(glob("/vhs/kangle/etc/*")) > 1) {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">高危</span>&nbsp;当前主机为kangle且未设置open_basedir防跨站，会被黑客入侵，请联系主机商修复或更换主机</a>";
    }

    if ($conf["admin_pwd"] === "123456") {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">重要</span>&nbsp;请及时修改默认管理员密码 <a ew-href=\"set_zrdao.php?id=pwd\">点此修改密码</a>";
    } else {
        if (strlen($conf["admin_pwd"]) < 6 || is_numeric($conf["admin_pwd"]) && strlen($conf["admin_pwd"]) <= 10 || $conf["admin_pwd"] === $conf["kfqq"]) {
            $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">重要</span>&nbsp;网站管理员密码过于简单，请不要使用较短的纯数字或自己的QQ号当做密码";
        } else {
            if ($conf["admin_user"] === $conf["admin_pwd"]) {
                $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">重要</span>&nbsp;网站管理员用户名与密码相同，极易被黑客破解，请及时修改密码";
            }
        }
    }

    if ($conf["cronkey"] === 'ziran') {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">危险</span>&nbsp;请及时修改默认监控秘钥 <a ew-href=\"set_zrdao.php?id=config\">点此修改秘钥</a>";
    }

    if (strlen($dbconfig["pwd"]) < 5 || is_numeric($dbconfig["pwd"]) && strlen($dbconfig["pwd"]) <= 10 || $dbconfig["pwd"] === $conf["kfqq"]) {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">重要</span>&nbsp;当前主机的数据库密码过于简单，请不要使用较短的纯数字或自己的QQ号当做数据库密码";
    } else {
        if ($dbconfig["pwd"] === $dbconfig["user"]) {
            $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-danger\">重要</span>&nbsp;当前主机的数据库用户名与密码相同，极易被黑客破解，请及时修改数据库密码";
        }
    }
    $_var_7 = glob(ROOT . "*.zip");
    $_var_8 = glob(ROOT . "*.7z");
    $_var_9 = glob(ROOT . "*.rar");
    if ($_var_7 && count($_var_7) > 0 || $_var_8 && count($_var_8) > 0 || $_var_9 && count($_var_9) > 0) {
        $ZR[] = "<span class=\"layui-btn layui-btn-sm layui-btn-warm\">提示</span>&nbsp;网站根目录存在压缩包文件，可能会被人恶意获取并泄露数据库密码，请及时删除</a>";
    }
    return $ZR;
}
//聊天室等级
function Lv($uid){
    global $DB;
    $r = $DB->count("select count(*) from `zrauth_chat` where uid='$uid'");
    $Lv = ceil($r / 15);
    return $Lv;
}
function ubb_parse($content) {
    $n = htmlspecialchars($content, ENT_QUOTES);
    if(strpos($n,'[img]')!==false) {
        $n = preg_replace('/\[img\](.+?)\[\/img\]/is','<img src="\\1" width="100%" style="border-radius: 5px;max-width: 150px;" onclick="add_face(\'\\1\');">',$n);
    }
    if(strpos($n,'[br]')!==false) {
        $n = str_replace("[br]","<br/>",$n);
    }
    if(strpos($n,'[color')!==false) {
        $n = preg_replace("/\[color=(.+?)\](.+?)\[\/color\]/is","<font color=\"\\1\">\\2</font>",$n);
    }
    if(strpos($n,'[url]')!==false) {
        $n=preg_replace("/\[url=(http:\/\/.+?)\](.+?)\[\/url\]/is","<u><a href='\\1' target='_blank'>\\2</a></u>",$n);
        $n=preg_replace("/\[url\](http:\/\/.+?)\[\/url\]/is","<u><a href='\\1' target='_blank'>\\1</a></u>",$n);
    }
    if(strpos($n,'[move]')!==false) {
        $n=preg_replace("/\[move\](.+?)\[\/move\]/is","<marquee width=\"98%\" scrollamount=\"3\">\\1</marquee>",$n);
    }
    if(strpos($n,'[em_')!==false) {
        $n=preg_replace("/\[em_([0-9]*)\]/is","<img src=\"../chat/arclist/\\1.gif\" border=\"0\"/>",$n);
    }
    if(strpos($n,'[u]')!==false) {
        $n=preg_replace("/\[u\](.+?)\[\/u\]/is","<u>\\1</u>",$n);
    }
    return $n;
}
