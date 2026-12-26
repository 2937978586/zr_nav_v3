<?php
include "../../common/common.php";
$act=isset($_GET['act'])?daddslashes($_GET['act']):null;
@header('Content-Type: application/json; charset=UTF-8');
switch($act){
//站点table表单
    case 'SiteList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $type=daddslashes($_GET['type']);
        $content=daddslashes($_GET['content']);
        if ($type==0) {
            $sql = " user like '%" . $content . "%' or url like '%" . $content . "%' or title like '%" . $content . "%' or sortid like '%" . $content . "%'";
        } else if ($type==1) {
            $sql = " user like '%" . $content . "%'";
        } else if ($type==2) {
            $sql = " url like '%" . $content . "%'";
        } else if ($type==3) {
            $sql = " title like '%" . $content . "%'";
        } else if ($type==4) {
            $sql = " sortid like '%" . $content . "%'";
        } else if (!$type or !$content) {
            $sql = 1;
        }
        $row = $DB->query("select * from zrdao_site WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
            if ($rows['shou']==1) {
                $rows['shou']='<input type="checkbox" title="已推送" checked/>';
            } else if ($rows['shou']==0) {
                $rows['shou']='<input type="checkbox" title="未推送"/>';
            } else {
                $rows['shou']='<input type="checkbox" title="异常推送"/>';
            }
            $sortid = $DB->get_row("select * from zrdao_sort_site where id='" . $rows['sortid'] . "' limit 1");
            $rows['sortid']=$sortid['sortname'];
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//添加站点
    case 'add':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $url=daddslashes($_POST['url']);
        $title=daddslashes($_POST['title']);
        $keywords=daddslashes($_POST['keywords']);
        $description=daddslashes($_POST['description']);
        $icp=daddslashes($_POST['icp']);
        $qq=daddslashes($_POST['qq']);
        $sortid=daddslashes($_POST['sortid']);
        $kuai=daddslashes($_POST['kuai']);
        $tui=daddslashes($_POST['tui']);
        $day=daddslashes($_POST['day']);
        $moon=daddslashes($_POST['moon']);
        $view=daddslashes($_POST['view']);
        $love=daddslashes($_POST['love']);
        $type=daddslashes($_POST['type']);
        $KuaiTimeType=daddslashes($_POST['KuaiTimeType']);
        $kuai_quantity=daddslashes($_POST['kuai_quantity']);
        $kuai_zdy=daddslashes($_POST['kuai_zdy']);
        $TuiTimeType=daddslashes($_POST['TuiTimeType']);
        $tui_quantity=daddslashes($_POST['tui_quantity']);
        $tui_zdy=daddslashes($_POST['tui_zdy']);
        $preg = "/^\d*$/";
        $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
        $rows = $DB->get_row("select * from zrdao_site where url='" . $url . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该链接已存在！"}');
        }
        if (!$sortid) {
            exit('{"code":-1,"msg":"请先创建一个站点分类"}');
        } else if (!$title) {
            exit('{"code":-1,"msg":"站点标题不能为空！"}');
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"站点关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"站点描述不能为空！"}');
        } else if (!$url) {
            exit('{"code":-1,"msg":"链接不能为空！"}');
        } else if (!preg_match($preg2, $url)) {
            exit('{"code":-1,"msg":"链接格式错误！"}');
        } else if (!preg_match($preg, $day)) {
            exit('{"code":-1,"msg":"日浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $moon)) {
            exit('{"code":-1,"msg":"月浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $view)) {
            exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $love)) {
            exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
        } else if ($qq) { //如果填写了QQ号
            if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
                exit('{"code":-1,"msg":"QQ格式错误！"}');
            }
        }
        if ($kuai==1) { //快审
            if ($KuaiTimeType==1) { //月
                $kuai_time=date("Y-m-d H:i:s",strtotime(" +".$kuai_quantity." month"));
                if (!$kuai_quantity) {
                    exit('{"code":-1,"msg":"快审站点续费月数不能为空！"}');
                } else if (!preg_match($preg, $kuai_quantity)) {
                    exit('{"code":-1,"msg":"快审站点续费次数只能为数字且是正数！"}');
                }
            } else if($KuaiTimeType==2) { //永久
                $kuai_time='0000-00-00 00:00:00';
            } else if($KuaiTimeType==3) { //自定义
                $kuai_time=$kuai_zdy;
                if (!$kuai_zdy) {
                    exit('{"code":-1,"msg":"快审站点自定义时间不能为空！"}');
                }
            }
        }
        if ($tui==1) { //置顶
            if ($TuiTimeType==1) { //月
                $tui_time=date("Y-m-d H:i:s",strtotime(" +".$tui_quantity." month"));
                if (!$tui_quantity) {
                    exit('{"code":-1,"msg":"置顶站点续费月数不能为空！"}');
                } else if (!preg_match($preg, $tui_quantity)) {
                    exit('{"code":-1,"msg":"置顶站点续费次数只能为数字且是正数！"}');
                }
            } else if($TuiTimeType==2) { //永久
                $tui_time='0000-00-00 00:00:00';
            } else if($TuiTimeType==3) { //自定义
                $tui_time=$tui_zdy;
                if (!$tui_zdy) {
                    exit('{"code":-1,"msg":"置顶站点自定义时间不能为空！"}');
                }
            }
        }
        $sql = "insert into zrdao_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type,KuaiEdiTime,KuaiTimeType,TuiEdiTime,TuiTimeType)  values('$title','$keywords','$description','$qq','$sortid','$url','管理员','$ZR_time','$view','$moon','$day','$love','$icp','$kuai','$tui','$type','$kuai_time','$KuaiTimeType','$tui_time','$TuiTimeType')";
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加站点','站点添加成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"添加站点成功！"}');
        } else {
            exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
        }
        break;
//单条删除站点
    case 'del':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id=intval($_GET['id']);
        $row=$DB->get_row("SELECT * FROM zrdao_site WHERE id='{$id}' limit 1");
        if (!$row) {
            exit('{"code":-1,"msg":"该站点记录不存在！"}');
        } else {
            $sql="DELETE FROM zrdao_site WHERE id='$id' limit 1"; //注意变量sid
            if ($DB->query($sql)) {
                $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除站点','删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"删除成功！"}');
            } else {
                exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
            }
        }
        break;
//批量删除站点
    case 'SiteCheckDel':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id = daddslashes(intval($_POST['id']));
        $chk_value = daddslashes($_POST['data']);
        if (!empty($chk_value) && empty($id)) {
            $error = 0;
            $success = 0;
            $i = 0;
            foreach ($chk_value as $res) {
                $res = array_shift($res);
                $row = $DB->get_row("SELECT * FROM zrdao_site WHERE id='$res' limit 1");
                $i++;
                if (!$row) {
                    $error++;
                } else {
                    if ($DB->query("DELETE FROM zrdao_site WHERE id='$res'")) {
                        $success++;
                    } else {
                        $error++;
                    }
                }
            }
            exit('{"code":0,"msg":"总共删除' . $i . '条 成功：' . $success . '条 失败：' . $error . '条"}');
        }
        break;
//改变站点状态
    case 'type':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $id=daddslashes(intval($_GET['id']));
        $type=daddslashes(intval($_GET['type']));
        $DB->query("update zrdao_site set type='$type' where id='{$id}'");
        exit('{"code":0,"msg":"succ"}');
        break;
//修改站点
    case 'edi':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id=intval($_GET['id']);
        $url=daddslashes($_POST['url']);
        $title=daddslashes($_POST['title']);
        $keywords=daddslashes($_POST['keywords']);
        $description=daddslashes($_POST['description']);
        $icp=daddslashes($_POST['icp']);
        $qq=daddslashes($_POST['qq']);
        $sortid=daddslashes($_POST['sortid']);
        $kuai=daddslashes($_POST['kuai']);
        $tui=daddslashes($_POST['tui']);
        $day=daddslashes($_POST['day']);
        $moon=daddslashes($_POST['moon']);
        $view=daddslashes($_POST['view']);
        $love=daddslashes($_POST['love']);
        $type=daddslashes($_POST['type']);
        $KuaiTimeType=daddslashes($_POST['KuaiTimeType']);
        $kuai_quantity=daddslashes($_POST['kuai_quantity']);
        $kuai_zdy=daddslashes($_POST['kuai_zdy']);
        $TuiTimeType=daddslashes($_POST['TuiTimeType']);
        $tui_quantity=daddslashes($_POST['tui_quantity']);
        $tui_zdy=daddslashes($_POST['tui_zdy']);
        $preg = "/^\d*$/";
        $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
        if (!$sortid) {
            exit('{"code":-1,"msg":"请先创建一个站点分类"}');
        } else if (!$title) {
            exit('{"code":-1,"msg":"站点标题不能为空！"}');
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"站点关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"站点描述不能为空！"}');
        } else if (!$url) {
            exit('{"code":-1,"msg":"链接不能为空！"}');
        } else if (!preg_match($preg2, $url)) {
            exit('{"code":-1,"msg":"链接格式错误！"}');
        } else if (!preg_match($preg, $day)) {
            exit('{"code":-1,"msg":"日浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $moon)) {
            exit('{"code":-1,"msg":"月浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $view)) {
            exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $love)) {
            exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
        } else if ($qq) { //如果填写了QQ号
            if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
                exit('{"code":-1,"msg":"QQ格式错误！"}');
            }
        }
        if ($kuai==1) { //快审
            if ($KuaiTimeType==1) { //月
                $kuai_time=date("Y-m-d H:i:s",strtotime(" +".$kuai_quantity." month"));
                if (!$kuai_quantity) {
                    exit('{"code":-1,"msg":"快审站点续费月数不能为空！"}');
                } else if (!preg_match($preg, $kuai_quantity)) {
                    exit('{"code":-1,"msg":"快审站点续费次数只能为数字且是正数！"}');
                }
            } else if($KuaiTimeType==2) { //永久
                $kuai_time='0000-00-00 00:00:00';
            } else if($KuaiTimeType==3) { //自定义
                $kuai_time=$kuai_zdy;
                if (!$kuai_zdy) {
                    exit('{"code":-1,"msg":"快审站点自定义时间不能为空！"}');
                }
            }
        }
        if ($tui==1) { //置顶
            if ($TuiTimeType==1) { //月
                $tui_time=date("Y-m-d H:i:s",strtotime(" +".$tui_quantity." month"));
                if (!$tui_quantity) {
                    exit('{"code":-1,"msg":"置顶站点续费月数不能为空！"}');
                } else if (!preg_match($preg, $tui_quantity)) {
                    exit('{"code":-1,"msg":"置顶站点续费次数只能为数字且是正数！"}');
                }
            } else if($TuiTimeType==2) { //永久
                $tui_time='0000-00-00 00:00:00';
            } else if($TuiTimeType==3) { //自定义
                $tui_time=$tui_zdy;
                if (!$tui_zdy) {
                    exit('{"code":-1,"msg":"置顶站点自定义时间不能为空！"}');
                }
            }
        }
        $sql="update `zrdao_site` set `title` ='{$title}',`keywords` ='{$keywords}',`description` ='{$description}',`qq` ='{$qq}',`sortid` ='{$sortid}',`url` ='{$url}',`time` ='{$ZR_time}',`view` ='{$view}',`moon` ='{$moon}',`day` ='{$day}',`love` ='{$love}',`icp` ='{$icp}',`kuai` ='{$kuai}',`tui` ='{$tui}',`type` ='{$type}',`KuaiEdiTime` ='{$kuai_time}',`KuaiTimeType` ='{$KuaiTimeType}',`TuiEdiTime` ='{$tui_time}',`TuiTimeType` ='{$TuiTimeType}' where `id`='{$id}'";
        if($DB->query($sql)){
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','编辑站点','站点修改成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"修改成功"}');
        }else{
            exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
        }
        break;
//站点分类table表单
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
        $row = $DB->query("select * from zrdao_sort_site WHERE {$sql} order by sid desc limit ".($page-1)*$limit.",".$limit);
        foreach ($row as $rows) {
            $quantity=$DB->count("SELECT count(*) from zrdao_site WHERE sortid like '%".$rows['id']."%' ");
            $rows['site']=$quantity.' 个';
            if ($rows['type']==1) {
                $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
            } else {
                $rows['type']='<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
            }
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from zrdao_sort_site WHERE 1");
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
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"描述不能为空！"}');
        } else if (!$icon) {
            exit('{"code":-1,"msg":"FA图标不能为空！"}');
        }
        $rows = $DB->get_row("select * from zrdao_sort_site where sortname='" . $sortname . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该分类名已存在！"}');
        }
        $sql = "insert into zrdao_sort_site (sid,sortname,keywords,description,icon,type,time) values('$sid','$sortname','$keywords','$description','$icon','$type','$ZR_time')";
        if ($DB->query($sql)) {
            $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','添加站点分类','站点分类【".$sortname."】添加成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
            exit('{"code":0,"msg":"添加站点分类成功！"}');
        } else {
            exit('{"code":-1,"msg":"添加站点分类失败！' . $DB->error().'"}');
        }
        break;
//删除站点分类
    case 'sort_del':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id=intval($_GET['id']);
        $row=$DB->get_row("SELECT * FROM zrdao_sort_site WHERE id='{$id}' limit 1");
        if (!$row) {
            exit('{"code":-1,"msg":"该分类记录不存在！"}');
        } else {
            $sql="DELETE FROM zrdao_sort_site WHERE id='$id' limit 1"; //注意变量sid
            if ($DB->query($sql)) {
                $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除站点分类','站点分类删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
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
        $DB->query("update zrdao_sort_site set type='$type' where id='{$id}'");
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
        } else if (!preg_match($preg, $sid)) {
            exit('{"code":-1,"msg":"序号只能为数字且是正数！"}');
        } else if (!$sortname) {
            exit('{"code":-1,"msg":"名称不能为空！"}');
        } else if (!$sortname) {
            exit('{"code":-1,"msg":"名称不能为空！"}');
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"描述不能为空！"}');
        } else if (!$icon) {
            exit('{"code":-1,"msg":"图标不能为空！"}');
        } else {
            $sql="update `zrdao_sort_site` set `sid` ='{$sid}',`sortname` ='{$sortname}',`keywords` ='{$keywords}',`description` ='{$description}',`icon` ='{$icon}',`type` ='{$type}',`time` ='{$ZR_time}' where `id`='{$id}'";
            if($DB->query($sql)){
                $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','修改站点分类','修改站点分类成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"修改成功"}');
            }else{
                exit('{"code":-1,"msg":"修改失败！'.$DB->error().'"}');
            }
        }
        break;
//待审站点table表单
    case 'ApplyList':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $page=isset($_GET["page"])?$_GET["page"]:1;
        $limit=isset($_GET["limit"])?$_GET["limit"]:10;
        $type=daddslashes($_GET['type']);
        $content=daddslashes($_GET['content']);
        if ($type==0) {
            $sql = " user like '%" . $content . "%' or url like '%" . $content . "%' or title like '%" . $content . "%' or sortid like '%" . $content . "%'";
        } else if ($type==1) {
            $sql = " user like '%" . $content . "%'";
        } else if ($type==2) {
            $sql = " url like '%" . $content . "%'";
        } else if ($type==3) {
            $sql = " title like '%" . $content . "%'";
        } else if ($type==4) {
            $sql = " sortid like '%" . $content . "%'";
        } else if (!$type or !$content) {
            $sql = 1;
        }
        $row = $DB->query("select * from zrdao_check_site WHERE {$sql} order by id desc limit ".($page-1)*$limit.",".$limit);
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
            $sortid = $DB->get_row("select * from zrdao_sort_site where id='" . $rows['sortid'] . "' limit 1");
            $rows['sortid']=$sortid['sortname'];
            $datas[] = $rows;
        }
        $count=$DB->count("SELECT count(*) from zrdao_check_site WHERE 1");
        $json = array('code'=>0, 'msg'=>'', 'count'=>$count, 'data'=>$datas);
        echo json_encode($json);
        break;
//删除待审站点
    case 'apply_del':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id=intval($_GET['id']);
        $row=$DB->get_row("SELECT * FROM zrdao_check_site WHERE id='{$id}' limit 1");
        if (!$row) {
            exit('{"code":-1,"msg":"该待审站点记录不存在！"}');
        } else {
            $sql="DELETE FROM zrdao_check_site WHERE id='$id' limit 1"; //注意变量id
            if ($DB->query($sql)) {
                $DB->query("insert into `zrdao_log` (`uid`,`type`,`data`,`ip`,`city`,`time`) values ('0','删除待审站点','ID".$id."|待审站点删除成功','".$Log_clientip."','".$Log_city."','".$ZR_time."')");
                exit('{"code":0,"msg":"删除成功！"}');
            } else {
                exit('{"code":-1,"msg":"删除失败！' . $DB->error().'"}');
            }
        }
        break;
//改变待审站点状态
    case 'apply_type':
        if(!$islogin)exit('{"code":-1,"msg":"未登录！"}');
        $id=daddslashes(intval($_GET['id']));
        $type=daddslashes(intval($_GET['type']));
        $DB->query("update zrdao_check_site set type='$type' where id='{$id}'");
        exit('{"code":0,"msg":"succ"}');
        break;
//过审站点
    case 'ok':
        if($islogin!=1)exit('{"code":-1,"msg":"未登录！"}');
        $id=intval($_GET['id']);
        $url=daddslashes($_POST['url']);
        $title=daddslashes($_POST['title']);
        $keywords=daddslashes($_POST['keywords']);
        $description=daddslashes($_POST['description']);
        $icp=daddslashes($_POST['icp']);
        $qq=daddslashes($_POST['qq']);
        $sortid=daddslashes($_POST['sortid']);
        $kuai=daddslashes($_POST['kuai']);
        $tui=daddslashes($_POST['tui']);
        $day=daddslashes($_POST['day']);
        $moon=daddslashes($_POST['moon']);
        $view=daddslashes($_POST['view']);
        $love=daddslashes($_POST['love']);
        $type=daddslashes($_POST['type']);
        $user=daddslashes($_POST['user']);
        $preg = "/^\d*$/";
        $preg2 = "/http[s]?:\/\/[\w.]+[\w\/]*[\w.]*\??[\w=&\+\%]*/is";
        $rows = $DB->get_row("select * from zrdao_site where url='" . $url . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该链接已存在！"}');
        }
        if (!$sortid) {
            exit('{"code":-1,"msg":"请先创建一个站点分类"}');
        } else if (!$title) {
            exit('{"code":-1,"msg":"站点标题不能为空！"}');
        } else if (!$keywords) {
            exit('{"code":-1,"msg":"站点关键词不能为空！"}');
        } else if (!$description) {
            exit('{"code":-1,"msg":"站点描述不能为空！"}');
        } else if (!$url) {
            exit('{"code":-1,"msg":"链接不能为空！"}');
        } else if ($qq) { //如果填写了QQ号
            if (strlen($qq) < 5 || strlen($qq) > 10 || !is_numeric($qq)) {
                exit('{"code":-1,"msg":"QQ格式错误！"}');
            }
        } else if (!preg_match($preg2, $url)) {
            exit('{"code":-1,"msg":"链接格式错误！"}');
        } else if (!preg_match($preg, $day)) {
            exit('{"code":-1,"msg":"日浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $moon)) {
            exit('{"code":-1,"msg":"月浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $view)) {
            exit('{"code":-1,"msg":"总浏览只能为数字且是正数！"}');
        } else if (!preg_match($preg, $love)) {
            exit('{"code":-1,"msg":"总点赞只能为数字且是正数！"}');
        }
        $rows = $DB->get_row("select * from zrdao_site where url='" . $url . "' limit 1");
        if ($rows) {
            exit('{"code":-1,"msg":"该链接已存在！"}');
        }
        $site = $DB->get_row("select * from zrdao_site where name='" . $name . "' limit 1");
        if ($site) {
            exit('{"code":-1,"msg":"该站点已存在！"}');
        }
        $sql = "insert into zrdao_site (title,keywords,description,qq,sortid,url,user,time,view,moon,day,love,icp,kuai,tui,type)  values('$title','$keywords','$description','$qq','$sortid','$url','$user','$ZR_time','$view','$moon','$day','$love','$icp','$kuai','$tui','$type')";
        if ($DB->query($sql)) {
            $mail_name=$qq."@qq.com";
            $sub = '【'.$title.'】已通过审核｜'.$conf['name']; //邮箱标题
            $text = '【'.$title.'】- '.$url.' 已管理员审核！';
            $msg = youfas($sub,$text);
            $result=send_mail($mail_name,$sub,$msg);
            $DB->query("DELETE FROM zrdao_check_site WHERE id='$id' limit 1");//删除这条待审站点（url）
            exit('{"code":0,"msg":"添加站点成功！"}');
        } else {
            exit('{"code":-1,"msg":"添加站点失败！' . $DB->error().'"}');
        }
        break;
    default:
        exit('{"code":-4,"msg":"common：No~Act"}');
        break;
}