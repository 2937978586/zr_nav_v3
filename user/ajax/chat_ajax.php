<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//发布工单
case "chat": //聊天室
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
	//黑名单API（防狗）
    $ip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
    if ($ip_row) {
    exit('{"code":-1,"msg":"'.$ip_row['content'].'"}');
    }
    if (isset($_POST['con'])) {
    $con = addslashes($_POST['con']);
    $uid = daddslashes($userrow["uid"]);
    $user = daddslashes($userrow["user"]);
    $qq = daddslashes($userrow["qq"]);
    $b = explode(",", $conf['blacklist']);
    if (!$con) {
    exit('{"code":-1,"msg":"内容不能为空！"}');
    }
    for ($a = 0; $a < count($b); $a++) {
    $c = substr_count($con, $b[$a]);
    if ($c > 0) {
    $info = $c;
    break;
    }
    }
    if ($info > 0) {
    } else {
    $DB->query("INSERT INTO `mudao_chat`(`uid`, `user`, `qq`, `content`, `time`) VALUES ('" . $uid . "','" . $user . "','" . $qq . "','" . $con . "','" . $ZR_time . "')");
    exit('{"code":0,"msg":"发送成功！"}');
    }
    }
break;
//获取聊天室
case "get_chat":
    if($islogin2!=1)exit('{"code":-1,"msg":"未登录！"}');
    $i = 0;
    $rs = $DB->query("SELECT * FROM mudao_chat WHERE 1 order by id asc");
    while ($res = $DB->fetch($rs)) {
    $row = $DB->get_row("SELECT * FROM mudao_user WHERE uid='{$res['uid']}' limit 1");
    if ($res['uid'] != '0') {
    $tx = "<span class='htitle'>Lv" . Lv($res['uid']) . " 用户</span>";
    } else {
    $tx = "<span class='htitle owner'>Lv" . Lv($res['uid']) . " 站长</span>";
    }
    $chattime[] = $res['time'];
    if (strtotime($res['time']) - strtotime($chattime[$i - 1]) > 100) {
    $data.= '<div class="tips">
        <span>' . $res['time'] . '</span>
    </div>';
            }
            $i++;
            if ($userrow['uid'] == $res['uid']) {
                $data.= '
 <div style="padding:5px" class="cright cmsg">
        <img class="headIcon radius" ondragstart="return false;"  oncontextmenu="return false;"  src="https://q4.qlogo.cn/g?b=qq&nk=' . $res["qq"] . '&s=140" />
        <span class="name">' . $tx . $res["user"] . '</span>
        <span class="content">' . ubb_parse($res['content']) . '</span>
    </div>
';
            } else {
                $data.= '
 <div style="padding:5px" class="cleft cmsg">
        <img class="headIcon radius" ondragstart="return false;"  oncontextmenu="return false;"  src="https://q4.qlogo.cn/g?b=qq&nk=' . $res["qq"] . '&s=140" />
        <span class="name">' . $tx . $res["user"] . '</span>
        <span class="content">' . ubb_parse($res['content']) . '</span>
    </div>
';
            }
        }
        $result = array(
            "code" => 0,
            "msg" => "succ",
            "data" => $data
        );
        exit(json_encode($result));
break;
default:
    exit('{"code":-4,"msg":"common：No~Act！"}');
break;
}