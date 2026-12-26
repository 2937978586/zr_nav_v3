<?php
//MySQL、MySQLi、SQLite 三合一数据库操作类
if(!defined('IN_CRONLITE'))exit();

$nomysqli=false;

if(defined('SQLITE')==true){
    class DB {
        var $link = null;

        function __construct($db_file){
            global $siteurl;
            $this->link = new PDO('sqlite:'.ROOT.'includes/sqlite/'.$db_file.'.db');
            if (!$this->link) die('Connection Sqlite failed.\n');
            return true;
        }

        function fetch($q){
            return $q->fetch();
        }
        function get_row($q){
            $sth = $this->link->query($q);
            return $sth->fetch();
        }
        function count($q){
            $sth = $this->link->query($q);
            return $sth->fetchColumn();
        }
        function query($q){
            return $this->result=$this->link->query($q);
        }
        function affected(){
            return $this->result->rowCount();
        }
        function error(){
            $error = $this->link->errorInfo();
            return '['.$error[1].'] '.$error[2];
        }
    }
}
elseif(extension_loaded('mysqli') && $nomysqli==false) {
    class DB {
        var $link = null;
        var $linkid;
        var $sqlid;
        var $record;
        function __construct($db_host,$db_user,$db_pass,$db_name,$db_port){

            $this->link = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

            if (!$this->link){
                if(mysqli_connect_errno()==2002){
                    exit('<!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>温馨提示</title><link href="../assets/images/favicon.ico" rel="icon">
        <style type="text/css">
html{background:#eee}body{background:#fff;color:#333;font-family:"微软雅黑","Microsoft YaHei",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px "微软雅黑","Microsoft YaHei",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}
        </style>
    </head>
    <body id="error-page">
        <h3>温馨提示</h3>
        连接数据库失败，数据库地址填写错误！
    </body>
    </html>');
                }elseif(mysqli_connect_errno()==1045){
                    exit('<!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>温馨提示</title><link href="../assets/images/favicon.ico" rel="icon">
        <style type="text/css">
html{background:#eee}body{background:#fff;color:#333;font-family:"微软雅黑","Microsoft YaHei",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px "微软雅黑","Microsoft YaHei",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}
        </style>
    </head>
    <body id="error-page">
        <h3>温馨提示</h3>
        连接数据库失败，数据库用户名或密码填写错误！
    </body>
    </html>');
                }elseif(mysqli_connect_errno()==1049){
                    exit('<!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>温馨提示</title><link href="../assets/images/favicon.ico" rel="icon">
        <style type="text/css">
html{background:#eee}body{background:#fff;color:#333;font-family:"微软雅黑","Microsoft YaHei",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px "微软雅黑","Microsoft YaHei",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}
        </style>
    </head>
    <body id="error-page">
        <h3>温馨提示</h3>
        连接数据库失败，数据库名不存在！
    </body>
    </html>');
                }else{
                    exit('<!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>温馨提示</title><link href="../assets/images/favicon.ico" rel="icon">
        <style type="text/css">
html{background:#eee}body{background:#fff;color:#333;font-family:"微软雅黑","Microsoft YaHei",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px "微软雅黑","Microsoft YaHei",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}
        </style>
    </head>
    <body id="error-page">
        <h3>温馨提示</h3>
        连接数据库失败，['.DB::connect_errno().']'.DB::connect_error().'
    </body>
    </html>');
                }

            }

            //mysqli_select_db($this->link, $db_name) or die(mysqli_error($this->link));


            mysqli_query($this->link,"set sql_mode = ''");
            //字符转换，读库
            mysqli_query($this->link,"set character set 'utf8'");
//写库
            mysqli_query($this->link,"set names 'utf8'");

            return true;
        }

        function f($name)
        {
            if($this->record[$name]) return $this->record[$name];
            else return false;
        }
        function fetch($q){
            return mysqli_fetch_assoc($q);
        }
        function get_row($q){
            $result = mysqli_query($this->link,$q);
            return mysqli_fetch_assoc($result);
        }
        function count($q){
            $result = mysqli_query($this->link,$q);
            $count = mysqli_fetch_array($result);
            return $count[0];
        }
        function query($q){
            return mysqli_query($this->link,$q);
        }
        function escape($str){
            return mysqli_real_escape_string($this->link,$str);
        }
        function insert($q){
            if(mysqli_query($this->link,$q))
                return mysqli_insert_id($this->link);
            return false;
        }
        function affected(){
            return mysqli_affected_rows($this->link);
        }
        function insert_array($table,$array){
            $q = "INSERT INTO `$table`";
            $q .=" (`".implode("`,`",array_keys($array))."`) ";
            $q .=" VALUES ('".implode("','",array_values($array))."') ";

            if(mysqli_query($this->link,$q))
                return mysqli_insert_id($this->link);
            return false;
        }
        function error(){
            $error = mysqli_error($this->link);
            $errno = mysqli_errno($this->link);
            return '['.$errno.'] '.$error;
        }
        function close(){
            $q = mysqli_close($this->link);
            return $q;
        }
        function nr($sql_id="")
        {if(!$sql_id) $sql_id=$this->sqlid;
            return mysql_num_rows($sql_id);}

        function nf($sql_id="")
        {if(!$sql_id) $sql_id=$this->sqlid;
            return mysql_num_fields($sql_id);}

        function nextrecord($sql_id="")
        {if(!$sql_id) $sql_id=$this->sqlid;
            if($this->record=mysql_fetch_array($sql_id))    return $this->record;
            else return false;
        }



        function lock($tblname,$op="WRITE")
        {if(mysql_query("lock tables ".$tblname." ".$op)) return true; else return false;}

        function unlock()
        {if(mysql_query("unlock tables")) return true; else return false;}

        function ar() {
            return @mysql_affected_rows($this->linkid);
        }

        function i_id() {
            return mysql_insert_id();
        }

        function err_report($sql,$err)
        {
            echo "Mysql查询错误<br>";
            echo "查询语句：".$sql."<br>";
            echo "错误信息：".$err;
        }

    }
} else { // we use the old mysql
    class DB {
        var $link = null;

        function __construct($db_host,$db_user,$db_pass,$db_name,$db_port){

            $this->link = @mysql_connect($db_host.':'.$db_port, $db_user, $db_pass);

            if (!$this->link){
                if(mysqli_connect_errno()==2002)
                    $result=array("code"=>-1,"msg"=>"连接数据库失败，数据库地址填写错误！");
                elseif(mysqli_connect_errno()==1045)
                    exit('<!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" lang="zh-CN">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>温馨提示</title><link href="../assets/images/favicon.ico" rel="icon">
        <style type="text/css">
html{background:#eee}body{background:#fff;color:#333;font-family:"微软雅黑","Microsoft YaHei",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px "微软雅黑","Microsoft YaHei",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}
        </style>
    </head>
    <body id="error-page">
        <h3>温馨提示</h3>
        当前PHP版本('.phpversion().'),请切换到5.6及以上方可使用!
    </body>
    </html>');
                elseif(mysqli_connect_errno()==1049)
                    $result=array("code"=>-1,"msg"=>"连接数据库失败，数据库名不存在！");
                else
                    $result=array("code"=>-1,"msg"=>"连接数据库失败，[".DB::connect_errno()."]".DB::connect_error());
            }

            mysql_select_db($db_name, $this->link) or die(mysql_error($this->link));

            mysql_query("set sql_mode = ''");
//字符转换，读库
            mysql_query("set character set 'utf8'");
//写库
            mysql_query("set names 'utf8'");


            return true;
        }
        function fetch($q){
            return mysql_fetch_assoc($q);
        }
        function get_row($q){
            $result = mysql_query($q, $this->link);
            return mysql_fetch_assoc($result);
        }
        function count($q){
            $result = mysql_query($q, $this->link);
            $count = mysql_fetch_array($result);
            return $count[0];
        }
        function query($q){
            return mysql_query($q, $this->link);
        }
        function escape($str){
            return mysql_real_escape_string($str, $this->link);
        }
        function affected(){
            return mysql_affected_rows($this->link);
        }
        function insert($q){
            if(mysql_query($q, $this->link))
                return mysql_insert_id($this->link);
            return false;
        }
        function insert_array($table,$array){
            $q = "INSERT INTO `$table`";
            $q .=" (`".implode("`,`",array_keys($array))."`) ";
            $q .=" VALUES ('".implode("','",array_values($array))."') ";

            if(mysql_query($q, $this->link))
                return mysql_insert_id($this->link);
            return false;
        }
        function error(){
            $error = mysql_error($this->link);
            $errno = mysql_errno($this->link);
            return '['.$errno.'] '.$error;
        }
        function close(){
            $q = mysql_close($this->link);
            return $q;
        }

    }

}
?>