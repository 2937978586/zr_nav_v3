<?php
if(!defined('IN_CRONLITE'))exit();

$islogin = 0;
$islogin2 = 0;
if(isset($_COOKIE["admin_token"]))
{
	$token=authcode(daddslashes($_COOKIE['admin_token']), 'DECODE', SYS_KEY);
	list($user, $sid) = explode("\t", $token);
	$session=md5($conf['admin_user'].$conf['admin_pwd']);
	if($session===$sid) {
		$islogin=1;
	}
}

if(isset($_COOKIE["user_token"])) {
    $token=authcode(daddslashes($_COOKIE['user_token']), 'DECODE', SYS_KEY);
    list($user, $sid) = explode("\t", $token);
    if($userrow = $DB->get_row("select * from mudao_user where user='$user' limit 1")){
        $session=md5($userrow['user'].$userrow['pwd']);
        if($session===$sid) {
            $islogin2=1;
        }else{
            unset($_COOKIE['user_token']);
        }
    }
}

?>