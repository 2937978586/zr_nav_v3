<?php
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php
if($id=='chongzhi'){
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
<input type="text" class="layui-input" value="<?php echo $userrow['rmb']?>" disabled/>
</div>
</div>

<div class="layui-form-item">
<label class="layui-form-label">充值金额</label>
<div class="layui-input-block">
<input type="text" name="money" id="money" placeholder="请输入充值金额" class="layui-input" required/>
</div>
</div>

<fieldset class="layui-elem-field">
<legend>关于支付</legend>
<div class="layui-field-box">
如果支付接口死了导致无法在线支付，请联系站长QQ：<?php echo $conf['kfqq'];?>
<br />
在线充值只支持微信支付，如果需要找站长补余额的话，支持三网：QQ/微信/支付宝
<br />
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
		        window.location.href="../user/ZR_pay.php?orderid="+data.trade_no;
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
}elseif($id=='shengji'){
$title='权限升级';
require_once 'head.php';
?>

<?php } ?>