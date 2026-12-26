<?php
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php
if($id=='recharge'){
$title='在线充值';
require_once 'head.php';
?>
<div class="layui-fluid">
	<div class="layui-card">
		<div class="layui-card-header">在线充值</div>
		<div class="layui-card-body">

			<form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
				<div id="recharge">
					<div class="layui-form-item">
						<label class="layui-form-label">账户余额</label>
						<div class="layui-input-block">
							<input type="text" class="layui-input" value="<?php echo $userrow['rmb']?>" disabled />
						</div>
					</div>

					<div class="layui-form-item">
						<label class="layui-form-label">充值金额</label>
						<div class="layui-input-block">
							<input type="text" name="money" id="money" placeholder="请输入充值金额" class="layui-input" required />
						</div>
					</div>

					<fieldset class="layui-elem-field">
						<legend>支付公告</legend>
						<div class="layui-field-box">
						<?php echo $conf['set_user_recharge'];?>
						</div>
					</fieldset>

					<div class="layui-form-item layui-row layui-col-space10 ">
						<div class="layui-col-md2">
							<button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;确定充值&emsp;</button>
						</div>
						<div class="layui-col-md2">
							<button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
						</div>
					</div>
				</div>
		</div>
	</div>
	<script type="text/javascript">
		layui.use(['form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
				    var form = layui.form;
				    var $ = layui.jquery;
				    var tagsInput = layui.tagsInput;
				    var admin = layui.admin;
				    var notice = layui.notice;
				    $('#formreset').click(function () {
				        document.getElementById("formBasForm").reset();
				        notice.destroy();
				        notice.msg('重置表单成功！', {animateInside: true, icon: 1});
				    });
				    form.on('submit(noticeBtn)', function (data) {
				        var money = $("input[name='money']").val();
				        admin.btnLoading('[lay-filter="noticeBtn"]',' 充值中');
				        var ii = layer.load(2, {shade:[0.1,'#fff']});
				        notice.destroy();
				        $.ajax({
				            type: "POST",
				            url: "ajax.php?act=recharge",
				            data : {money:money},
				            dataType: "json",
				            success: function(data) {            
				                layer.close(ii);
				                admin.btnLoading('[lay-filter="noticeBtn"]', false);
								if(data.status == 1){
								layer.msg('正在跳转支付页面...',{icon:16,time:10000});
						        window.location.href="ZR_pay.php?orderid="+data.trade_no;
								}
				                if (data.code == 0) {
				                    notice.msg(data.msg, {animateInside: true, icon: 1});
				                } else {
				                    notice.msg(data.msg, {animateInside: true, icon: 2});
				                }
				            },
				            error:function(data){
				                notice.msg('代码错误！', {animateInside: true, icon: 2});
				                return false;
				            }
				        });
				        return false;
				    });
				});
	</script>
<?php
} else if ($id=='power') {
$title='升级权限';
require_once 'head.php';
?>
	<style>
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
padding-left: 0px;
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
.zr-avatar {
display: inline-block;
text-align: center;
background: #ccc;
color: #fff;
white-space: nowrap;
position: relative;
overflow: hidden;
vertical-align: middle;
width: 32px;
height: 32px;
line-height: 32px;
border-radius: 50%;
}
.zr-avatar.zr-avatar-icon {
font-size: 18px;
}
.zr-avatar-small {
width: 24px;
height: 24px;
line-height: 24px;
border-radius: 50%;
}
.zr-avatar-small.ivu-avatar-icon {
font-size: 14px;
}
.console-app-group {
padding: 16px;
border-radius: 4px;
text-align: left;
background-color: #fff;
cursor: pointer;
display: block;

}
.console-app-group .console-app-icon {
width: 32px;
height: 32px;
line-height: 32px;
margin-bottom: 6px;
display: inline-block;
-webkit-box-sizing: border-box;
-moz-box-sizing: border-box;
box-sizing: border-box;
font-size: 32px;
color: #69c0ff;
}

.console-app-group:hover {
box-shadow: 0 0 15px rgba(0, 0, 0, .08);
}
.ZRyy{
box-shadow: 0 0 20px rgba(0, 0, 0, .20);
}
.ZRbg{
box-shadow: 0 0 20px rgba(0, 0, 0, .20);
background-image: url('/assets/zr/htmlimg/auth-bj.png');
background-repeat: no-repeat;

}

</style>
	<div class="layui-fluid">
		<div class="layui-card ">
<?php
if($userrow['power']==0){
$user_type='<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-badge layui-bg-gray">&emsp;普通用户&emsp;</span>';
$bg='background-image: linear-gradient(to right, #c4c5c7 0%, #dcdddf 52%, #ebebeb 100%);';
$next_type='下一等级：<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-btn-danger">&emsp;至&nbsp;尊&nbsp;会&nbsp;员&emsp;</span>';
} else if ($userrow['power']==1) {
$user_type='<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-btn-danger">&emsp;至&nbsp;尊&nbsp;会&nbsp;员&emsp;</span>';
$next_type='下一等级：<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-btn-warm">&nbsp;平台管理&nbsp;</span>';
$bg='background-image: linear-gradient(to right, #f78ca0 0%, #f9748f 19%, #fd868c 60%, #fe9a8b 100%);';
} else if ($userrow['power']==2) {
$user_type='<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-btn-warm" style="background-image:url(/assets/images/vip.jpg);background-size:cover;">&emsp;平台管理&emsp;</span>';
$bg='background-image:url(/assets/images/vip2.jpg);background-size:cover;';
$next_type='最高权限';
}else{
$user_type='<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-badge layui-bg-gray">&emsp;普通用户&emsp;</span>';
$bg='background-image: linear-gradient(to right, #c4c5c7 0%, #dcdddf 52%, #ebebeb 100%);';
$next_type='下一等级：<span class="pull-right layui-btn layui-btn-sm layui-btn-radius layui-btn-danger">&emsp;至&nbsp;尊&nbsp;会&nbsp;员&emsp;</span>';
}
?>
						<div class="layui-card" style="<?php echo $bg;?>border-radius: 25px">
							<div style="padding: 25px;color:#fff">
								<h2>当前等级：
									<?php echo $user_type;?>
								</h2>
								<br>
								<h2>
									<?php echo $next_type ;?>
								</h2>
							</div>
			</div>
		</div>
		<div class="layui-card">
			<div class="layui-card-body layui-form" id="loading">
				<div class="layui-card layui-form-item" style="height: 50px;background-image: linear-gradient(to right, #f78ca0 0%, #f9748f 19%, #fd868c 60%, #fe9a8b 100%);color:#fff">
					<div class="inline-block" style="margin-top: 7px;margin-left: 12px;">
						<input type="radio" value="1" name="power" lay-filter="power" checked />
					</div>
					<div class="pull-right" style="font-size:17px;margin-top: 14px;margin-right: 12px;">至尊会员</div>
				</div>
				<div class="layui-card layui-form-item" style="height: 50px;background-image:url(/assets/images/vip2.jpg);background-size:cover;color:#fff">
					<div class="inline-block" style="margin-top: 7px;margin-left: 12px;">
						<input type="radio" value="2" name="power" lay-filter="power" />
					</div>
					<div class="pull-right" style="font-size:17px;margin-top: 14px;margin-right: 12px;">平台管理</div>
				</div>
				<button type="button" id="noticeBtn" class="layui-btn layui-btn-fluid" lay-filter="noticeBtn">点 击 升 级</button>
			</div>
		</div>
       <div class="layui-card">
            <div class="layui-card-body">
					<fieldset class="layui-elem-field">
						<legend>升级公告</legend>
						<div class="layui-field-box">
						<?php echo $conf['set_user_power'];?>
						</div>
					</fieldset>
      </div>
  </div>
		<script>
			layui.use(['admin','form', 'element','jquery', 'notice'], function () {
		var admin = layui.admin;
		var form = layui.form;
		var $ = layui.jquery;
		var notice = layui.notice;
		
		$('#noticeBtn').click(function () {
		var id = $("select[name='cx']").val();
		var power = $("input[name='power']:checked").val();
		if (id=="") {
		notice.msg('请选择你要升级权限的程序！', {icon: 3});
		return false;
		} else if (power == "") {
		notice.msg('请选择你要升级的权限！', {icon: 3});
		return false;
		}
		
		admin.showLoading('#loading', 2, '.8');
		admin.btnLoading('[lay-filter="noticeBtn"]','提交中');
		
		$.ajax({
		type: "POST",
		url: "ajax.php?act=up_power",
		data : {id:id,power:power},
		dataType: "json",
		 
		success: function(data) {
		admin.btnLoading('[lay-filter="noticeBtn"]', false);
		admin.removeLoading('#loading', true, true); 
		if (data.code == 0) {
		notice.msg(data.msg, {icon: 1});
		} else {
		notice.msg(data.msg, {icon: 2});
		}
		}
		});
		});
		
		form.on('select(cx)', function (data) {
		$("#ZR"+data.value).click();
		});
		form.on('radio(power)', function (data) {
		
		form.render('radio');
		});
		 
		});
	</script>
<?php
} else if ($id=='qiandao') {
$title='每日签到';
require_once 'head.php';
?>
		<?php
$_SESSION['isqiandao']=$userrow['uid'];

$day = date("Y-m-d");
$lastday = date("Y-m-d",strtotime("-1 day"));
$count1=$DB->count("SELECT count(*) FROM mudao_qiandao WHERE date='$day'");
$count2=$DB->count("SELECT count(*) FROM mudao_qiandao WHERE date='$lastday'");
$count3=$DB->count("SELECT count(*) FROM mudao_qiandao");
$rmbcount=$DB->count("SELECT sum(rmb) FROM mudao_qiandao WHERE uid='{$userrow['uid']}'");
if ($row = $DB->get_row("SELECT * FROM mudao_qiandao WHERE uid='{$userrow['uid']}' and date='$day' order by id desc limit 1")) {
$isqiandao = true;
$continue = $row['continue'];
}else{
if ($row = $DB->get_row("SELECT * FROM mudao_qiandao WHERE uid='{$userrow['uid']}' and date='$lastday' order by id desc limit 1")) {
$continue = $row['continue'];
}else{
$continue = 0;
}
$isqiandao = false;
}
$rs=$DB->query("SELECT * FROM mudao_qiandao order by id desc limit 10");
$qqrow=array();
$qdrow=array();
while($res = $DB->fetch($rs)){
if(count($qqrow)<5){
$qqrow[]=$res['qq'];
}
$qdrow[]=$res;
}
?>
		<link rel="stylesheet" href="../assets/layuiadmin/layui.css" media="all">
		<link rel="stylesheet" href="../assets/layuiadmin/admin.css" media="all">
		<link rel="stylesheet" href="../assets/layuiadmin/template.css" media="all">
		<style type="text/css">
			.zr_bg {
						            margin: 0;
						            
						            font-family: "Exo", sans-serif;
						            color: #fff;
						            background: linear-gradient(-45deg, #F0F2F0, #000C40,#ff7e5f,#ef32d9,#89fffd,#c2e59c,#64b3f4);
						             background-size: 1915%;
						            animation: gradientBG 20s ease infinite;
						        }
						
						.zr_title .layui-layer-title{
						            margin: 0;
						            
						            font-family: "Exo", sans-serif;
						            color: #fff;
						            background: linear-gradient(-45deg, #F0F2F0, #000C40,#ff7e5f,#ef32d9,#89fffd,#c2e59c,#64b3f4);
						             background-size: 1915%;
						            animation: gradientBG 20s ease infinite;
						        }
						
						@keyframes gradientBG {
						            0% {
						                background-position: 0% 50%;
						            }
						            50% {
						                background-position: 100% 50%;
						            }
						            100% {
						                background-position: 0% 50%;
						            }
						        }
						
						.container {
						            width: 100%;
						            position: absolute;
						            top: 35%;
						            text-align: center;
						        }
						
						
						    .fleott a {
						        width: auto;
						        text-align: center;
						        height: 3em;
						        line-height: 3em;
						        display: flex;
						        float: left;
						        display: block;
						        cursor: pointer;
						        transition: all 0.3s;
						        padding: 0 1em 0 1em;
						    }
						
						    .fleott a:hover {
						        color: #f20d0d;
						    }
						
						
						    .zr_active {
						        background: rgba(242, 13, 13, .06);
						        border-radius: 6px;
						        font-weight: 700;
						        color: #f20d0d;
						    }
		</style>
		<div class="layui-fluid layadmin-homepage-fluid">
			<div class="layui-row">
				<div class="layadmin-homepage-panel layadmin-homepage-shadow">
					<div class="layui-card">
						<div class="layui-card-header" style="padding-right:0;">
							签到公告
						</div>
						<div class="layui-card-body" style="padding: 0;">
							<div class="layui-row layui-col-space10">
								<div class="layui-col-xs2 layui-col-sm1" style="text-align: right;font-weight: 700;color: black;height: 3em;line-height: 3em;">
								暂无
								</div>

							</div>
						</div>
					</div>
				</div>

				<div class="layui-col-xs12 layui-col-sm12">
					<div class="layadmin-homepage-panel layadmin-homepage-shadow">
						<div class="layui-card-header zr_bg" style="color:white">
							<center>每日签到</center>
						</div>
						<div class="layui-card" style="height:300px">
							<img style="width: 100%;height: 175px;" src="https://bing.ioliu.cn/v1/rand?h=175">
							<div style="padding-left: 5px;float: left;">
								<iframe width="300" scrolling="no" height="60" frameborder="0" allowtransparency="true" src="//i.tianqi.com/index.php?c=code&id=12&icon=1&num=2&site=12"></iframe>
							</div>
							<div style="padding-right: 5px;float: right;">
								<h5 class="widget-heading">
									<font color="black" style="text-shadow: #fff 3px 3px 3px;font-size: 22px;">
										<strong>已刮分：
<?php
$rmb=$DB->count("SELECT sum(rmb) from mudao_qiandao WHERE 1");
echo $rmb;
?>
元
									</font>
								</h5>
								<h5 class="widget-heading">
									<font color="black" style="text-shadow: #fff 3px 3px 3px;font-size: 22px;">
										<strong>总奖励：
											<?php if($rmbcount == ''){echo '0';}else{echo $rmbcount;}?>余额</strong>
									</font>
								</h5>
								<h5 class="widget-heading block-right">
									<font color="black" style="text-shadow: #fff 3px 3px 3px;font-size: 22px;">
										<strong>
											<i class="fa fa-calendar-check-o"></i> 已连续签到
											<?php echo $continue?>天
										</strong>
									</font>
								</h5>

							</div>
						</div>
						<div class="layui-form-item">

							<div class="layui-footer text-center">
								<button type="button" class="layui-btn layui-btn-info" onclick="qiandao()" style="display: inline-block;width:50%">
									<span style="font-size:16px">
										<b>
											<i class="layui-icon layui-icon-ok-circle"></i>
											<?php echo $isqiandao==true?'今天已签到':'立即签到';?>
										</b>
									</span>
								</button>
								<a class="layui-btn layui-btn-danger" onclick="share()" style="display: inline-block;width:40%">
									<span style="font-size:16px">
										<b>
											<i class="layui-icon layui-icon-share"></i>分享
										</b>
									</span>
								</a>

							</div>

						</div>
					</div>


					<div class="layadmin-homepage-panel layadmin-homepage-shadow">
						<div class="layui-card-header zr_bg" style="color:white">
							<center>最新签到榜</center>
						</div>
						<div class="layui-card">
							<div class="layui-group text-center">
								<div class="layui-card-body">
									<?php
foreach($qqrow as $row){
	echo '						<img src="http://q4.qlogo.cn/headimg_dl?dst_uin='.$row.'&spec=100" alt="签到用户" width="60" height="60" style="border:1px solid #FFF;-moz-box-shadow:0 0 3px #AAA;-webkit-box-shadow:0 0 3px #AAA;border-radius: 50%;box-shadow:0 0 3px #AAA;padding:3px;margin-right: 3px;margin-left: 6px;">';
}
?>
								</div>
							</div>
							<table class="layui-table">
								<thead>
									<tr>
										<th style="font-size: 13px;" class="text-center">
											今日签到
											<br>
											<?=	$count1?>
						</div>人
						</th>
						<th style="font-size: 13px;" class="text-center">
							昨日签到
							<br>
							<?=	$count2?>人
						</th>
						<th style="font-size: 13px;" class="text-center">
							累计签到
							<br>
							<?=	$count3?>人
						</th>
						</tr>
						</thead>
						<tbody>
							<?php
foreach($qdrow as $row){
	echo '						<tr>
							<th colspan="3" style="font-size: 13px;">
								<span class="layui-btn layui-btn-xs layui-btn-normal" style="float:right"><small>连续'.$row['continue'].'天</small></span>
								<i class="fa fa-user"></i> uid:'.$row['uid'].' 在'.date("H:i",strtotime($row['time'])).'签到获得奖励'.$row['rmb'].'余额!
							</th>
						</tr>';
}
?>
						</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<script>
			function share(){
						layer.open({
						        type: 1
						        ,title: false
						        ,closeBtn: 0
						        ,area:'300px'
						        ,shade: 0.8
						        ,id: 'LAY_layuipro'
						        ,btn: ['知道了']
						        ,btnAlign: 'c'
						        ,moveOut:true
						        ,moveType: 0 
						        
						        
							        ,content: '<div style="background: linear-gradient(to right, #00b09b, #96c93d);color:#eeeeee;padding:0.5em"><div class="layui-card-body"><div class="layui-form-item"><div class="layui-input-block">广告语</div><textarea id="fxggc" class="layui-input" style="height:100px;" rows="5" cols="30" readonly="" unselectable="on">网站<?=$conf['title']?>每天签到奖励余额哦！快来和我一起领取吧！网址:http://<?=$_SERVER['HTTP_HOST']?>/每天签到领取余额兑换豪礼建议收藏网站可天天领取</textarea></div></div></div>'
						      });		
						}
						
						
						function qiandao(){
								$.ajax({
								 type: "get",
								 url: "ajax.php?act=qiandao",
								 dataType: "json",
								 success: function(data){
									if(data.code == 0){
										layer.alert(data.msg,{icon:6},function(){
											window.location.reload();
										})
									}else{
										layer.alert(data.msg,{icon:5})
									}
								 },
								 error: function(){
									layer.alert('签到失败，请稍后刷新重试！'); 
								 }
							   });
							}
		</script>
<?php
}else{
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from mudao_pay WHERE uid = '".$userrow['uid']."' ");
$con = "共有 <b>" . $numrows . "</b> 条支付订单";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">支付订单</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">UID</option>
                      <option value="2">购买商品</option>
                      <option value="3">IP地址</option>
                      <option value="4">支付金额</option>
                      <option value="5">支付订单</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a href="javascript:pao()" lay-filter="pao" class="layui-btn layui-btn-danger icon-btn"><i class="layui-icon layui-icon-delete"></i>一键跑路</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="PayTable"></table>
        </div>
    </div>
</div>
<script>
layui.use(['form', 'element','jquery', 'tagsInput', 'laydate', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var laydate = layui.laydate;
        var notice = layui.notice;
        form.on('switch(switchTest)', function(data){
            var ii = notice.msg('正在执行中..', {icon: 4, close: true});
             if(this.checked){
          $.ajax({
		type : 'GET',
		url : 'ajax/list_ajax.php?act=pay_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		notice.destroy();
        if (d.code == 0) {
        notice.msg(d.msg, {animateInside: true, icon: 1});
        } else {
        notice.msg(d.msg, {animateInside: true, icon: 2});
        }
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/list_ajax.php?act=pay_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
            notice.msg(d.msg, {animateInside: true, icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
  }); 
}
});   
});
</script>
<script>
    var tableIns;
    layui.use(['layer', 'form', 'table', 'util', 'laydate', 'tableX'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var form = layui.form;
        var table = layui.table;
        var util = layui.util;
        var laydate = layui.laydate;
        var tableX = layui.tableX;
        /* 渲染表格 */
        tableIns = table.render({
            elem: '#PayTable',
            url: 'ajax/list_ajax.php?act=PayList',
            text: {none: '未查询到相关的支付订单ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-normal icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox'},
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'trade_no', title: '支付订单', minWidth:150 , sort: true},
                {field: 'name', title: '购买商品', minWidth:120 , sort: true},
                {field: 'money', title: '支付金额', minWidth:105 , sort: true},
                {field: 'type', title: '支付方式', minWidth:105 , sort: true},
                {field: 'ip', title: '操作IP', minWidth:150 , sort: true},
                {field: 'status', title: '支付状态', minWidth:105 , sort: true},
                {field: 'addtime', title: '运行时间', minWidth:160 , sort: true},
                {title: '操作', minWidth:98, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
                }
                }
            ]]
        });
    });
//表单序列化成json对象
function serializeObject(dom){  
    var obj=new Object();  
    $.each($(dom).serializeArray(),function(index,param){  
        if(!(param.name in obj)){  
            obj[param.name]=param.value;  
        }  
    });  
    return obj;  
};
//搜索
$('#searchBtn').click(function(){
  var data = serializeObject('form');
  //重载表格
  tableIns.reload({
    where: data
    ,page: {
      curr: 1 //重新从第 1 页开始
    }
  });
})
//刷新表格
function Refreshform(){
tableIns.reload();
}
//一键跑路
function pao() {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要跑路吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="pao"]', ' 跑路中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/list_ajax.php?act=PayPao',
                dataType : 'json',
                success : function(data) {
                    layer.close(ii);
                    admin.btnLoading('[lay-filter="pao"]', false);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                        setTimeout(function(){
                        window.location.reload();
                        },800);
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('服务器错误，联系孜然QQ寻求帮助：2937978586', {animateInside: true, icon: 2});
                    return false;
                }
            });
        }, function(){
            parent.layer.close(confirmobj);
        });
    });
}
//删除单条
function del(id) {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要删除这条支付订单吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/list_ajax.php?act=PayDel&id='+id,
                dataType : 'json',
                success : function(data) {
                    layer.close(ii);
                    admin.btnLoading('[lay-filter="del'+id+'"]', false);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                        setTimeout(function(){
                        window.location.reload();
                        },800);
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('服务器错误，联系孜然QQ寻求帮助：2937978586', {animateInside: true, icon: 2});
                    return false;
                }
            });
        }, function(){
            parent.layer.close(confirmobj);
        });
    });
}
</script>
<?php } ?>