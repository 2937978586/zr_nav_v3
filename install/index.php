<?php
if(file_exists('common.lock')){
    include("../common/sysmsg.php");
    authmsg('<h3>您已经安装过，如需重新安装请删除<font color=red> install/common.lock </font>文件后再安装！</h3>',2,'./install',true);
}
function zr_text($msg = '未知的异常', $die = true) {
    echo "  \r\n    <!DOCTYPE html>\r\n    <html xmlns=\"http://www.w3.org/1999/xhtml\" lang=\"zh-CN\">\r\n    <head>\r\n        <meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />\r\n        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n        <title>站点提示信息</title>\r\n        <style type=\"text/css\">\r\nhtml{background:#eee}body{background:#fff;color:#333;font-family:\"微软雅黑\",\"Microsoft YaHei\",sans-serif;margin:2em auto;padding:1em 2em;max-width:700px;-webkit-box-shadow:10px 10px 10px rgba(0,0,0,.13);box-shadow:10px 10px 10px rgba(0,0,0,.13);opacity:.8}h1{border-bottom:1px solid #dadada;clear:both;color:#666;font:24px \"微软雅黑\",\"Microsoft YaHei\",,sans-serif;margin:30px 0 0 0;padding:0;padding-bottom:7px}#error-page{margin-top:50px}h3{text-align:center}#error-page p{font-size:9px;line-height:1.5;margin:25px 0 20px}#error-page code{font-family:Consolas,Monaco,monospace}ul li{margin-bottom:10px;font-size:9px}a{color:#21759B;text-decoration:none;margin-top:-10px}a:hover{color:#D54E21}.button{background:#f7f7f7;border:1px solid #ccc;color:#555;display:inline-block;text-decoration:none;font-size:9px;line-height:26px;height:28px;margin:0;padding:0 10px 1px;cursor:pointer;-webkit-border-radius:3px;-webkit-appearance:none;border-radius:3px;white-space:nowrap;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;-webkit-box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);box-shadow:inset 0 1px 0 #fff,0 1px 0 rgba(0,0,0,.08);vertical-align:top}.button.button-large{height:29px;line-height:28px;padding:0 12px}.button:focus,.button:hover{background:#fafafa;border-color:#999;color:#222}.button:focus{-webkit-box-shadow:1px 1px 1px rgba(0,0,0,.2);box-shadow:1px 1px 1px rgba(0,0,0,.2)}.button:active{background:#eee;border-color:#999;color:#333;-webkit-box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5);box-shadow:inset 0 2px 5px -3px rgba(0,0,0,.5)}table{table-layout:auto;border:1px solid #333;empty-cells:show;border-collapse:collapse}th{padding:4px;border:1px solid #333;overflow:hidden;color:#333;background:#eee}td{padding:4px;border:1px solid #333;overflow:hidden;color:#333}\r\n        </style>\r\n    </head>\r\n    <body id=\"error-page\">\r\n        ";
    echo "<h3>站点提示信息</h3>";
    echo $msg;
    echo "    </body>\r\n    </html>\r\n    ";
    if ($die == true) {
        exit(0);
    }
}   


if(phpversion() < 5.6){$phpver='background-color:#FFC9CD';}
@header('Content-Type: text/html; charset=UTF-8');
function checkfunc($f,$m = false) {
	if (function_exists($f)) {
		return '<input type="hidden" name="hq" value="1"/><img src="/assets/img/install-check.png" />';
	} else {
	    $hq='background-color:#FFC9CD';
		if ($m == false) {
			return '<input type="hidden" name="hq" value="0"/><img src="/assets/img/install-error.png" />';
		} else {
			return '<input type="hidden" name="hq" value="0"/><img src="/assets/img/install-error.png" />';
		}
	}
}
function checkfunc2($f,$m = false) {
	if (function_exists($f)) {
		return '<input type="hidden" name="file" value="1"/><img src="/assets/img/install-check.png" />';
	} else {
	    $file='background-color:#FFC9CD';
		if ($m == false) {
			return '<input type="hidden" name="file" value="0"/><img src="/assets/img/install-error.png" />';
		} else {
			return '<input type="hidden" name="file" value="0"/><img src="/assets/img/install-error.png" />';
		}
	}
}
function checkfunc3($f,$m = false) {
	if (function_exists($f)) {
		return '<input type="hidden" name="mkdir" value="1"/><img src="/assets/img/install-check.png" />';
	} else {
	    $mkdir='background-color:#FFC9CD';
		if ($m == false) {
			return '<input type="hidden" name="mkdir" value="0"/><img src="/assets/img/install-error.png" />';
		} else {
			return '<input type="hidden" name="mkdir" value="0"/><img src="/assets/img/install-error.png" />';
		}
	}
}
function checkfunc4($f,$m = false) {
	if (function_exists($f)) {
		return '<input type="hidden" name="put" value="1"/><img src="/assets/img/install-check.png" />';
	} else {
	    $put='background-color:#FFC9CD';
		if ($m == false) {
			return '<input type="hidden" name="put" value="0"/><img src="/assets/img/install-error.png" />';
		} else {
			return '<input type="hidden" name="put" value="0"/><img src="/assets/img/install-error.png" />';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>木木导航｜安装系统</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,height=device-height,initial-scale=1.0,minimum-scale=1,maximum-scale=1,user-scalable=no">
  <link href="//dhw.zrv7.com/favicon.ico" rel="icon">
  <link rel="stylesheet" href="../assets/libs/layui/css/layui.css"/>
  <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
  <script type="text/javascript" src="../assets/libs/layui/layui.js"></script>
  <script type="text/javascript" src="../assets/js/common.js?v=318"></script>
  <script type="text/javascript" src="indetall.js"></script>
      <style>
        [lay-filter="formStepsStep"] .layui-form-item {
            margin-bottom: 25px;
        }
         .images {
        background-color: #C9BDBB;
        filter: blur(0px);
        }
       
        /* 用户信息 */
        .user-info-head {
            width: 110px;
            height: 110px;
            line-height: 110px;
            position: relative;
            display: inline-block;
            border: 2px solid #eee;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            margin: 0 auto;
        }

        .user-info-head:hover:after {
            content: '\e681';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            color: #fff;
            background-color: rgba(0, 0, 0, 0.3);
            font-size: 28px;
            padding-top: 2px;
            font-style: normal;
            font-family: layui-icon;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .user-info-head img {
            width: 110px;
            height: 110px;
        }

        .user-info-list-item {
            position: relative;
            padding-bottom: 8px;
        }

        .user-info-list-item > .layui-icon {
            position: absolute;
        }

        .user-info-list-item > p {
            padding-left: 30px;
        }

        .layui-line-dash {
            border-bottom: 1px dashed #ccc;
            margin: 15px 0;
        }

        /* 基本信息 */
        #userInfoForm .layui-form-item {
            margin-bottom: 25px;
        }

        /* 账号绑定 */
        .user-bd-list-item {
            padding: 14px 60px 14px 10px;
            border-bottom: 1px solid #e8e8e8;
            position: relative;
        }

        .user-bd-list-item .user-bd-list-lable {
            color: #333;
            margin-bottom: 4px;
        }

        .user-bd-list-item .user-bd-list-oper {
            position: absolute;
            top: 50%;
            right: 10px;
            margin-top: -8px;
            cursor: pointer;
        }

        .user-bd-list-item .user-bd-list-img {
            width: 48px;
            height: 48px;
            line-height: 48px;
            position: absolute;
            top: 50%;
            left: 10px;
            margin-top: -24px;
        }

        .user-bd-list-item .user-bd-list-img + .user-bd-list-content {
            margin-left: 68px;
        }
        .image{margin:20px 0;padding:0;padding:10px 0;font-weight:400}
    </style>
    <script>
    layui.use(['index'], function () {
        var $ = layui.jquery;
        var index = layui.index;

        // 默认加载主页
        index.loadHome({
            menuPath: 'index.php',
            menuName: '<i class="layui-icon layui-icon-home"></i>'
        });

    });
</script>
</head>
<body>
    <body class="layui-layout-body">

 <div class=" page-loading">
   <div class="ball-loader">
        <span></span><span></span><span></span><span></span>
            </div>
    </div>
<div class="layui-fluid">
 <div class="layui-card">

        <div class="layui-card-body images" style="background-image: url('https://bing.ioliu.cn/v1/rand?h=100');">
            <img style="border-radius:50%;width:40px;height:40px;"  src="../assets/img/zr.png" alt="木木导航系统"/><b>
            <div id="ZR_title" class=" pull-right" style="color:white;font-size:20px">木木导航系统</div></b></div>
        <div class="layui-card-body layui-form">
            <div class="layui-tab layui-steps layui-steps-readonly" lay-filter="stepsDemoForget"
                 style="max-width: 1000px;">
                <ul class="layui-tab-title">
                    <li class="layui-this">
                        <i class="layui-icon layui-icon-ok">1</i>
                        <span class="layui-steps-title">第一步</span>
                        <span class="layui-steps-content">同意服务协议</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">2</i>
                        <span class="layui-steps-title">第二步</span>
                        <span class="layui-steps-content">检查安装环境</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">3</i>
                        <span class="layui-steps-title">第三步</span>
                       <span class="layui-steps-content">填写数据库信息</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">4</i>
                        <span class="layui-steps-title">第四步</span>
                        <span class="layui-steps-content">创建数据表</span>
                    </li>
                     <li>
                        <i class="layui-icon layui-icon-ok">5</i>
                        <span class="layui-steps-title">第五步</span>
                        <span class="layui-steps-content">填写站点信息</span>
                    </li>
                     <li>
                        <i class="layui-icon layui-icon-ok">6</i>
                        <span class="layui-steps-title">第六步</span>
                        <span class="layui-steps-content">完成安装</span>
                    </li>
                </ul>
                <div class="layui-tab-content">
                    <div class="layui-tab-item layui-show">
                        <div class="layui-tab layui-tab-brief">
  <ul class="layui-tab-title">
    <li class="layui-this">服务协议</li>
    <li>更新记录</li>
  </ul>
  <div class="layui-tab-content">
    <div class="layui-tab-item layui-show" id="divLoading">
    <iframe style="width:100%;height:400px;border: 1px  solid #fff ;" src="agreen.php"></iframe>
    </div>
    <div class="layui-tab-item"><iframe style="width:100%;height:400px;border: 1px  solid #fff ;" src="update.php"></iframe></div>
    <div class="layui-tab-item"><iframe style="width:100%;height:400px;border: 1px  solid #fff ;" src="//zrv7.com"></iframe></div>
    <div class="layui-tab-item">
        <div class="layui-col-sm12 layui-col-md12">
            <div class="layui-card">
                <div class="layui-card-body" style="padding: 25px;">
                    <div class="text-center layui-text">
                        <div class="user-info-head" id="userInfoHead">
                            <img src="//q4.qlogo.cn/headimg_dl?dst_uin=2937978586&amp;spec=100" alt="木木导航系统"/>
                        </div>
                        <h2 style="padding-top: 20px;">木木</h2>
                        <p style="padding-top: 8px;">一位不畏惧困难的青少年，舍得花时间打造每一处细节</p>
                    </div>
                    <div class="layui-text" style="padding-top: 30px;">
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-username"></i>
                            <p>QQ:2937978586</p>
                        </div>
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-app"></i>
                            <p>励志打造全网最强大最美观的导航系统</p>
                        </div>
                        <div class="user-info-list-item">
                            <i class="layui-icon layui-icon-location"></i>
                            <p>广西壮族自治区柳州市柳江区</p>
                        </div>
                    </div>
                    <div class="layui-line-dash"></div>
                    <h3>个性标签</h3>
                    <div class="layui-badge-list" style="padding-top: 6px;">
                        <span class="layui-badge layui-bg-blue">PHP开发</span>
                        <span class="layui-badge layui-bg-orange">木木系统</span>
                        <span class="layui-badge layui-bg-green">00后</span>
                        <span class="layui-badge layui-bg-brown">男生</span>
                        <span class="layui-badge layui-bg-cyan">热爱编程</span>
                        <span class="layui-badge layui-bg-gray">帅气且迷人</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
<div id="id" class="layui-form-item">
<input type="checkbox" name="agreen" id="agreen" value="agreen_ZR" lay-skin="primary"  title="我已同意服务协议"/></div>             
                        <button class="layui-btn layui-btn-fluid layui-btn-radius"
                                            lay-filter="stepDemoFormSubmit1" lay-submit>开始安装
                                    </button>
                    </div>
<div class="layui-tab-item" id="divLoading2">
<div style="overflow-x: scroll;overflow-y: hidden;">                    
<fieldset class="layui-elem-field">
  <legend>环境检测</legend>
  <div class="layui-field-box">
<table class="layui-table" lay-skin="nob"> 
	<thead>
		<tr>
			<th><b>参数</b></th>
			<th><b>值</b></th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>服务器软件</td>
			<td><?php echo $_SERVER['SERVER_SOFTWARE'] ?></td>
		</tr>
		<tr>
			<td>程序最大运行时间</td>
			<td><?php echo ini_get('max_execution_time') ?>s</td>
			
		</tr>
		<tr>
			<td>POST许可</td>
			<td><?php echo ini_get('post_max_size'); ?></td>
		</tr>
		<tr>
			<td>文件上传许可</td>
			<td><?php echo ini_get('upload_max_filesize'); ?></td>
			
		</tr>
	</tbody>
</table>
</div>
</fieldset></div>
<blockquote class="layui-elem-quote-zr-info">PHP版本要求必须≥5.6-7.2，mysql版本≥5.6以上，建议使用Liunx cent os 7.2 64位系统下使用。</blockquote>
<div style="overflow-x: scroll;overflow-y: hidden;">
<fieldset class="layui-elem-field">
  <legend>函数检测</legend>
  <div class="layui-field-box">

<table class="layui-table" lay-skin="nob">
 
	<thead>
		<tr>
			<th><b>函数检测</b></th>
			<th><b>当前</b></th>
		</tr>
	</thead>
	<tbody>
		<tr style="<?=$phpver?>">
			<td>PHP 5.6-7.2</td>
			<td>
			<?php
			if (substr(PHP_VERSION,0,3) > '7.2') {
			echo'<input type="hidden" name="phpver" value="0"/><img src="/assets/img/install-error.png" />';
			} else if (substr(PHP_VERSION,0,3) < '5.6') {
			echo'<input type="hidden" name="phpver" value="0"/><img src="/assets/img/install-error.png" />';
			} else {
			echo'<input type="hidden" name="phpver" value="1"/><img src="/assets/img/install-check.png" />';
			}
			?>
			</td>
		</tr>
		<tr style="<?=$hq?>">
			<td>curl_exec()</td>

			<td><?php echo checkfunc('curl_exec',true); ?></td>
		</tr>
		<tr style="<?=$file?>">
			<td>file_get_contents()</td>

			<td><?php echo checkfunc2('file_get_contents',true); ?></td>
	    </tr>	
		<tr style="<?=$mkdir?>">
			<td>mkdir()</td>

			<td><?php echo checkfunc3('file_put_contents',true); ?></td>
		
		</tr>
		<tr style="<?=$put?>">
			<td>file_put_contents()</td>

			<td><?php echo checkfunc4('file_put_contents',true); ?></td>
		
		</tr>
	</tbody>
</table>
</div></fieldset></div>
                        <center>
                        <button data-steps="prev" type="button" align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                        </button>
                        <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="stepDemoFormSubmit2" lay-submit>下一步
                        </button>
                        </center>
                    </div>
                    <div class="layui-tab-item layui-form-pane" id="divLoading3">
                    
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            <div class="layui-form-item">
            <label class="layui-form-label">数据库地址</label>
            <div class="layui-input-block">
            <input type="text" name="db_host" value="localhost" class="layui-input"  placeholder="请输入数据库地址" autocomplete="off" required/>
            </div>
            </div>
            
            <div class="layui-form-item">
            <label class="layui-form-label">数据库端口</label>
            <div class="layui-input-block">
              <input type="number" name="db_port" value="3306" class="layui-input" placeholder="请输入数据库端口" autocomplete="off" required/>
            </div>
            </div>
            
             <div class="layui-form-item">
            <label class="layui-form-label">数据库账号</label>
            <div class="layui-input-block">
              <input type="text" name="db_user" value="<?=$dbuser?>" class="layui-input" placeholder="请输入数据库用户名" autocomplete="off" required/>
            </div>
            </div>
            
             <div class="layui-form-item">
            <label class="layui-form-label">数据库密码</label>
            <div class="layui-input-block">
              <input type="text" name="db_pwd" value="<?=$dbpwd?>" class="layui-input" placeholder="请输入数据库密码" autocomplete="off" required/>
            </div>
            </div>
            
             <div class="layui-form-item">
            <label class="layui-form-label">数据库库名</label>
            <div class="layui-input-block">
              <input type="text" name="db_name" value="<?=$dbname?>" class="layui-input" placeholder="请输入数据库名" autocomplete="off" required/>
            </div>
            </div>
                                                            
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
                        <center>
                        <button data-steps="prev" type="button" align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                        </button>
                        <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="stepDemoFormSubmit3" lay-submit>下一步
                        </button>
                        </center>
                        </form>
                    </div>
                    <div class="layui-tab-item" id="divLoading4">
                        
                        <div id="mysql_install"></div>
                         <div id="retry"></div>
                        <button data-steps="prev" type="button" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                        </button>
                        
                    </div>
                    <div class="layui-tab-item" id="divLoading5">
                        
                        <div id="admin"></div>
                       
                        
                        <button data-steps="prev" type="button" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                        </button>
                        
                    </div>
                    <div class="layui-tab-item text-center" id="divLoading6">
                     
                       
                       <i class="layui-icon layui-icon-ok layui-circle"
                           style="background: #52C41A;color: #fff;font-size:30px;font-weight:bold;padding: 20px;line-height: 80px;"></i>
                        <div style="font-size: 24px;color: #333;margin-top: 30px;">安装成功</div>
                        <div style="font-size: 14px;color: #666;margin-top: 20px;">欢迎使用木木导航系统！</div>
                        <div style="text-align: center;margin: 50px 0 25px 0;">
                            <button align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius" lay-filter="ZRindex" lay-submit>网站首页
                        </button>
                        <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="loginadmin" lay-submit>登录后台
                        </button>
                        </div>
                    </div>
                       
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
  
  
</div>
</body>
</html>