<?php
include "common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
$url=daddslashes($_GET['url']);
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//申请站点
    case 'apply':
        if($conf['apply']!=1)exit('{"code":-1,"msg":"站长未开启申请收录权限，请联系站长解决问题！"}');
        $verifycode=1;
        $url=daddslashes($_POST['url']);
        $qq=daddslashes($_POST['qq']);
        $title=daddslashes($_POST['title']);
        $keywords=daddslashes($_POST['keywords']);
        $description=daddslashes($_POST['description']);
        $icp=daddslashes($_POST['icp']);
        $sortid=daddslashes($_POST['sortid']);
        $code=daddslashes($_POST['code']);
        $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
        if (!$sortid) {
            exit('{"code":-1,"msg":"请管理员先去后台创建一个分类！"}');
        } else if (!$url) {
            exit('{"code":-1,"msg":"站点链接不能为空！"}');
        } else if (!preg_match($preg2, $url)) {
            exit('{"code":-1,"msg":"链接格式错误！"}');
        } else if (!$title) {
            exit('{"code":-1,"msg":"站点标题不能为空！"}');
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"站点关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"站点描述不能为空！"}');
        } else if (!$code) {
            exit('{"code":-1,"msg":"图形验证码不能为空！"}');
        } else if ($verifycode==1 && (!$code || strtolower($code) != $_SESSION['vc_admin_code'])) {
            unset($_SESSION['vc_admin_code']);
            exit('{"code":-1,"msg":"图形验证码错误！"}');
        } else if ($qq) { //如果填写了QQ号
            if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
                exit('{"code":-1,"msg":"QQ格式错误！"}');
            }
        }
        $rows = $DB->get_row("select * from mudao_check_site where url='" . $url . "' limit 1");
        $site = $DB->get_row("select * from mudao_site where url='" . $url . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该申请已存在！"}');
        } else if ($site) {
            exit('{"code":-1,"msg":"该站点已存在！"}');
        }
        $checkcip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
        if ($checkcip_row) {
            exit('{"code":-1,"msg":"'.$checkcip_row['content'].'"}');
        }
        if ($conf['check_url']==1 && checkExternalLink($url)) { //如果开启审核友链，并且有我的友链
            $sql = "insert into mudao_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','".$userrow['user']."','$ZR_time','0','0','0','0','$icp','0','0','1')";
            if ($DB->query($sql)) {
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','申请站点','站点标题:".$title."|站点链接:".$url."|已做了本站友链','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"添加站点成功！"}');
            } else {
                exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
            }
        } else {
            $sql = "insert into mudao_check_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','$Log_clientip','$ZR_time','0','0','0','0','$icp','0','0','1')";
            if ($DB->query($sql)) {
                $mail_name=($conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name']); //管理员信息
                $sub = '【'.$title.'】等待审核｜'.$conf['name']; //邮箱标题
                $text = '【'.$title.'】- '.$url.' 等待管理员审核！';
                $msg = youfas($sub,$text);
                $result=send_mail($mail_name,$sub,$msg);
                $DB->query("insert into `mudao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('1','申请站点','".$url."|等待审核','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"提交成功，请耐心等待审核！"}');
            } else {
                exit('{"code":-1,"msg":"提交失败！' . $DB->error().'"}');
            }
        }
        break;
//站点点赞
    case 'love':
        $checkcip_row = $DB->get_row("select * from mudao_mingdan where ip = '".$Log_clientip."' and type = 1");
        if ($checkcip_row) {
            exit('{"code":-1,"msg":"'.$checkcip_row['content'].'"}');
        }
        $id=intval($_GET['id']);
        $sites = $DB->get_row("select * from mudao_site where id='" . $id . "' limit 1");
        $love=$sites['love']+1;
        if (!$id) {
            exit('{"code":-1,"msg":"ID参数不能为空！"}');
        } else if (!$sites) {
            exit('{"code":-1,"msg":"ID参数不存在！"}');
        }
        if(isset($_SESSION['love_api '.$id]) && $_SESSION['love_api '.$id]>TIMESTAMP-86400){
            exit('{"code":-1,"msg":"您已点赞！"}');
        }
        $SQL="update `mudao_site` set `love` ='{$love}' where `id`='{$id}'";
        if ($DB->query($SQL)) {
            //推送百度（3.0版本）+开关
            $_SESSION['love_api '.$id]=TIMESTAMP;
            $result=array('code'=>0,'msg'=>'点赞成功！','love'=>''.$love.'');
        } else {
            $result=array('code'=>-1,'msg'=>'点赞失败！');
        }
        exit(json_encode($result));
        break;
//克隆
    case 'clone':
        $key=daddslashes($_GET['key']);
        $leixing=daddslashes($_GET['leixing']); //site站点，post文章
        if(!$key)
            exit('{"code":-1,"msg":"确保各项不能为空"}');
        if($key!=md5($conf['cronkey']))
            exit('{"code":-1,"msg":"克隆密钥错误"}');
        if ($leixing=='site') { //site站点
            $sorts=$DB->query("SELECT * FROM mudao_sort_site WHERE 1");
            foreach($sorts as $row ) {
                $sort[]=array('id'=>$row['id'],'sid'=>$row['sid'],'sortname'=>$row['sortname'],'sortid'=>$row['sortid'],'keywords'=>$row['keywords'],'description'=>$row['description'],'icon'=>$row['icon'],'type'=>$row['type'],'time'=>$row['time']);
            }
            $site=$DB->query("SELECT * FROM mudao_site WHERE 1");
            foreach($site as $res ) {
                $data[]=array('id'=>$res['id'],'title'=>$res['title'],'keywords'=>$res['keywords'],'description'=>$res['description'],'qq'=>$res['qq'],'sortid'=>$res['sortid'],'url'=>$res['url'],'time'=>$res['time'],'view'=>$res['view'],'moon'=>$res['moon'],'day'=>$res['day'],'date'=>$res['date'],'datem'=>$res['datem'],'love'=>$res['love'],'kuai'=>$res['kuai'],'tui'=>$res['tui'],'type'=>$res['type'],'shou'=>$res['shou'],'KuaiEdiTime'=>$res['KuaiEdiTime'],'KuaiTimeType'=>$res['KuaiTimeType'],'TuiEdiTime'=>$res['TuiEdiTime'],'TuiTimeType'=>$res['TuiTimeType']);
            }
        } else if ($leixing=='post') { //文章
            $sorts=$DB->query("SELECT * FROM mudao_sort_post WHERE 1");
            foreach($sorts as $row ) {
                $sort[]=array('id'=>$row['id'],'sid'=>$row['sid'],'sortname'=>$row['sortname'],'sortid'=>$row['sortid'],'keywords'=>$row['keywords'],'description'=>$row['description'],'icon'=>$row['icon'],'type'=>$row['type'],'time'=>$row['time']);
            }
            $post=$DB->query("SELECT * FROM mudao_post WHERE 1");
            foreach($post as $res ) {
                $data[]=array('id'=>$res['id'],'title'=>$res['title'],'keywords'=>$res['keywords'],'description'=>$res['description'],'content'=>$res['content'],'sortid'=>$res['sortid'],'view'=>$res['view'],'love'=>$res['love'],'tui'=>$res['tui'],'img'=>$res['img'],'type'=>$res['type'],'time'=>$res['time']);
            }
        }
        exit('{"code":0,"msg":"克隆已完成！","data":'.json_encode($data).',"sort":'.json_encode($sort).'}');
        break;
    default:
        exit('{"code":-4,"msg":"common：No~Act！"}');
        break;
}
?>