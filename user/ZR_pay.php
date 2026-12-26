<?php
include("../common/common.php");
$orderid = daddslashes($_GET['orderid']);
$name = daddslashes($_GET['name']);
$row=$DB->get_row("SELECT * FROM mudao_pay WHERE trade_no='{$orderid}' limit 1");
$type = $row['othertype'];
$arr = explode('|', $row['input']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>
<?=$conf['name']?> - 支付页面</title>
<link rel="stylesheet" href="../assets/libs/layui/css/layui.css" />
<link href="//cdn.staticfile.org/limonte-sweetalert2/7.33.1/sweetalert2.min.css" rel="stylesheet">
<link href="//cdn.staticfile.org/animate.css/3.7.2/animate.min.css" rel="stylesheet">
</head>
<style>
.information {
font-size: 0.9em;
color: black
}
</style>
<body style="background:#f5f5f5;;overflow-x: hidden;padding: 1em;font-family: '微软雅黑 Light'">
<div class="layui-container" style="padding: 0;margin-top: 1em;">
<div class="layui-row layui-col-space8">
<div class="layui-col-sm12" style="padding: 0em;">
<div class="layui-card" style="border-radius: 0.5em">
<div class="layui-card-header">
<a title="关闭当前窗口" href"../user">
<p style="margin-top: 0.5em;font-size: 1.2em">
<span class="layui-icon layui-icon-close"></span>
关闭当前窗口
</p>
</a>
</div>
<div class="layui-row layui-col-space8">
<div class="layui-col-xs2">
<div style="border-radius: 0.5em;width: 3em;text-align: center;height: 3em;line-height: 3em;color:white;margin: 0.8em;box-shadow: 3px 3px 16px #eee">
<?php
if(!$islogin2){
?>
<img src="../assets/img/pays.png" alt="孜然导航系统" width="35">
<?php
}else{
?>
<img src="//q4.qlogo.cn/headimg_dl?dst_uin=<?=$userrow['qq']?>&spec=100" alt="孜然导航系统" width="35">
<?php } ?>
</div>
</div>
<div class="layui-col-xs10">
<div class="layui-card-header" style="font-size: 1.1em;font-family: '微软雅黑 Light'">
下单信息
</div>
<?php
if($type=='buyye'){
echo'<div class="layui-card-body information">
<div>充值金额：'.$row['money'].' 元</div></div>';
}else{
echo'<div class="layui-card-body information">
<div>未创建订单</div></div>';
}
?>

</div>
</div>
</div>
</div>
<div class="layui-col-sm6" style="margin-top: 0.5em;">
<div class="layui-card" style="border-radius: 0.5em">
<div class="layui-card-header">
<img src="../assets/img/zr.png" style="height:23px; " />
<?=$conf['name']?>
<span style="float: right;">
<span class="layui-badge" style="background-color: lightsalmon">自动发货</span>
</span>
</div>
<div class="layui-row layui-col-space8">
<div class="layui-col-xs2">
<div style="border-radius: 0.5em;text-align: center;height: 3em;line-height: 3em;background-color: #ff6f58;color:white;margin: 0.8em;box-shadow: 3px 3px 16px #eee">
<img src="//q4.qlogo.cn/headimg_dl?dst_uin=<?=$conf['kfqq']?>&spec=100" style="width: 100%;border-radius: 0.5em" />
</div>
</div>
<div class="layui-col-xs10">
<div class="layui-card-header"
 style="font-size: 1.1em;line-height: 3.4em;height:auto;">
<?php if($row['name']==''){echo '请先选择购买的商品';}else{echo $row['name'];}?>
</div>
<div class="layui-card-body information layui-text" style="line-height: 2em">
<p>
<span onclick="layer.msg('份数×数量=购买数量')">购买数量</span>
<span
style="float: right;">1个</span>
</p>
<p>售价等级<span style="float: right;">
<a id="level">
<?php if($islogin2==1) {
echo'普通用户';
} else if ($islogin2!=1) {
echo'游客';
}
?>
</a>
</span>
</p>
<p>商品售价<span
style="float: right;">
<?=$row['money']?> 元</span>
</p>
<p style="float: right;margin-top: 0.8em;font-size: 1.05em">共1份 小计：<font
color="#ff4500"
style="font-size: 1.1em">￥
<?=$row['money']?>
</font>
</p>
</div>
</div>
</div>
</div>
</div>
<div class="layui-col-sm6" style="margin-top: 0.5em;">
<div class="layui-card" style="border-radius: 0.5em">
<div class="layui-card-body layui-form layui-form-pane" style="padding: 0.5em">
<input type="hidden" name="orderid" value="<?=$orderid?>" />
<input type="hidden" name="type" value="<?=$type?>" />
<div style="padding: 0.3em;border-radius: 0.3em;line-height: 2em;height: 2.5em;">
<input type="radio" name="pay" value="1"
 title="<p style='width:100%'><img src='/assets/img/alipay.png' width='13px' /> 支付宝</p>">
</div>
<div style="padding: 0.3em;border-radius: 0.3em;line-height: 2em;height: 2.5em;">
<input type="radio" name="pay" value="2"
 title="<p style='width:100%'><img src='/assets/img/wxpay.png' width='13px' /> 微信</p>">
</div>
<div style="padding: 0.3em;border-radius: 0.3em;line-height: 2em;height: 2.5em;">
<input type="radio" name="pay" value="3"
 title="<p style='width:100%'><img src='/assets/img/qqpay.png' width='13px' /> QQ钱包</p>">
</div>
<div style="padding: 0.3em;border-radius: 0.3em;line-height: 2em;height: 2.5em;">
<?php
if($islogin2==1){ //开始
?>
<?php
if($type!='buyye'){
?>
<input type="radio" name="pay"
 value="4"
 title="<p style='width:100%'><img src='/assets/img/moneypay.png' width='13px' /> 余额 <span style='color:#999;font-size:0.8em;margin-left:1em'>剩<?=$userrow['rmb']?>元</span></p>">
</div>
<?php
} else if ($type=='buyye') {
?>
<input type="radio" name="pay"
 value="4"
 disabled title="<p style='width:100%'><img src='/assets/img/moneypay.png' width='13px' /> 余额 <span style='color:#999;font-size:0.8em;margin-left:1em'>暂不支持</span></p>">
</div>
<?php
}
}else if ($islogin2!=1) { //结束
?>
<input type="radio" name="pay"
 value="4"
 disabled title="<p style='width:100%'><img src='/assets/img/moneypay.png' width='13px' /> 余额 <span style='color:#999;font-size:0.8em;margin-left:1em'>请先登录</span></p>">
</div>
<?php } ?>
<div style="padding: 0.3em;border-radius: 0.3em;line-height: 2em;height: 2.5em">
<input type="radio" name="pay" value="6"
 title="<p style='width:100%'><img src='/assets/img/payd.png' width='13px' /> 帮我付 (朋友代付)</p>">
</div>
</div>
</div>
</div>
<div class="layui-col-sm12">
<div class="layui-card" style="border-radius: 0.5em">
<div class="layui-card-body"
 style="padding: 0;height: 4em;line-height: 4em;text-align: right;border-radius: 0.8em">
<button class="layui-btn layui-btn-danger layui-btn-radius" id="btnSubmit"
style="float: right;margin:0.5em 1em 0 1em;background: linear-gradient(to right, #f85032, #e73827);margin-right: 0.5em;">
提交订单
</button>
<span style="font-size: 1.2em;float: right;text-indent: 0.5em">
<span
style="color: #A6A6A6;font-size: 1em">共1份，</span>
<span>合计：</span>
<fontcolor="#ff4500">￥
<?=$row['money']?>元</font>
</span>
</div>
</div>
</div>
</div>
</div>
<script src="//cdn.staticfile.org/jquery/3.4.1/jquery.min.js"></script>
<script type="text/javascript" src="../assets/libs/layui/layui.all.js"></script>
<script src="//cdn.staticfile.org/limonte-sweetalert2/7.33.1/sweetalert2.min.js"></script>
<script type="text/javascript" src="http://www.jq22.com/demo/copy20161120/dist/clipboard.min.js"></script>
<script>
var checkstandM = 297;
</script>
<script>
function copyLink(){
var e = document.getElementById("copy");
e.select(); // 选择对象
document.execCommand("Copy"); // 执行浏览器复制命令
layer.closeAll();
swal('恭喜','代付订单链接已经帮您复制到剪切板上啦，快去发送给朋友让他帮你付款吧~','success')
}
$(function(){
var orderid=$("input[name='orderid']").val();
if(orderid==''){
layer.msg('参数不全,请返回重新提交！');
}
$("#btnSubmit").click(function(){
var orderid=$("input[name='orderid']").val();
var pay=$('input:radio[name="pay"]:checked').val();
if(pay==null){
layer.msg('请先选择支付方式！');
}else if(pay==1){
layer.msg('正在跳转支付页面...',{icon:16,time:10000});
window.location.href="../other/submit.php?type=alipay&orderid="+orderid+"";
 
}else if(pay==2){
layer.msg('正在跳转支付页面...',{icon:16,time:10000});
window.location.href="../other/submit.php?type=wxpay&orderid="+orderid+"";
}else if(pay==3){
layer.msg('正在跳转支付页面...',{icon:16,time:10000});
window.location.href="../other/submit.php?type=qqpay&orderid="+orderid+"";
}else if(pay==4){
layer.msg('正在跳转支付页面...',{icon:16,time:10000});
window.location.href="../other/submit.php?type=alipay&orderid="+orderid+"";
}else if(pay==6){
friend();
}
});
 });
var level_arr = JSON.parse($("body").attr('data-level_arr')).level_arr;
var contents = '';
count = 1;
count_arr = 0;
$.each(level_arr, function (key, val) {
if (count == 1) {
tips = '<span style="float:right;margin-right: 1em;" >当前 <font color=red>' + val.price.toFixed(2) + '元</font></span>';
} else {
tips = '<span style="float:right;margin-right: 1em;color:seagreen;" >' + val.price.toFixed(2) + '元</span>';
}
contents += '<p>等级：' + val.name + tips + '</p>';
++count;
++count_arr;
});
if (count_arr <= 1) {
$("#level").attr('onclick', 'layer.msg(\'恭喜！您当前为最高等级密价！\')');
} else {
layer.tips('<font color="white">此商品有更多优惠哦！</font>', '#level', {tips: [3, 'red']});
$("#level").attr('onclick', 'layer.alert(\'' + contents + '\',{title:\'密价等级表\',btn:[\'朕已阅\',\'升级密价\'],shade: [0.8, \'#000\'],shadeClose:true,btn2:function(layero,index){window.open(\'/user/grade.php\')}})');
}

function custom_close(){
if 
(confirm("您确定要关闭本页吗？")){
window.opener=null;
window.open('','_self');
window.close();
}
else{}
}
function friend(){
 var index1 = layer.open({
title: '好友代付'
,btn:false
,closeBtn:1
,content: '<center style="color: seagreen">代付订单已经创建成功，发给好友帮你付款吧~</center><hr><textarea id="copy" class="layui-textarea">我钱不够买这个东西，能够帮我买一下嘛~，这是付款订单,谢谢啦 http://<?=$_SERVER['HTTP_HOST']?>/user/ZR_pay.php?orderid=<?=$orderid?></textarea><hr><center><button class="layui-btn layui-btn-fluid layui-btn-radius layui-btn-sm layui-btn-normal btssn" onclick="copyLink();">点击复制</button></center>'
});
}
</script>
</body>
</html>