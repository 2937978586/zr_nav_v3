<?php
/*
 * @Author : 孜然
 * @Url : zrv7.com
 * @Date : 2022-3-2 00:12
 * @Project : 孜然导航系统
 * @Qq : 2937978586
 */
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$title='购买广告';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">购买广告</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing" lay-filter="leixing">
                    <option value="">请选择广告类型</option>
                    <option value="1">文字广告</option>
                    <option value="2">图片广告</option>
                    </select>
                    </div>
                    </div>
                                          
                    <div id="html"></div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">到期时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="timetype" lay-filter="time">
                    <option value="">请选择到期时间</option>
                    <option value="1">月费</option>
                    <option value="2">永久</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="quantity" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">续费次数</label>
                   <div class="layui-input-block">
                   <input type="text" name="quantity" placeholder="填写续费月份的次数" value="1" class="layui-input"/>
                   </div>
                   </div>
                   </div>
                  
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;购买广告&emsp;</button>
                    </div>
                    <div class="layui-col-md2">
                    <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
                    </div>
                </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<script type="text/javascript" src="../assets/libs/layui/lay/modules/laydate.js"></script>  
<script>
function fileSelect(){
	$("#file").trigger("click");
}
function fileView(){
    layui.use(['notice'], function(){

  var notice = layui.notice;
	var shopimg = $("#shopimg").val();
	if(shopimg=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	
	}
	if(shopimg.indexOf('http') == -1)shopimg = '../'+shopimg;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+shopimg+'"></center>'
	});
    });
}
function fileUpload(){
layui.use(['notice'], function(){

  var notice = layui.notice;
	var fileObj = $("#file")[0].files[0];
	if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
		return;
	}
	var formData = new FormData();
	formData.append("do","upload");
	formData.append("type","shop");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax/ad_ajax.php?act=ad_img",
		data: formData,
		type: "POST",
		dataType: "json",
		cache: false,
		processData: false,
		contentType: false,
		success: function (data) {
			layer.close(ii);
			if(data.code == 0){
			    notice.msg('图片上传成功！', {icon: 1});

				$("#shopimg").val(data.url);
			}else{
            notice.msg(data.msg, {animateInside: true, icon: 2});
			}
		},
		error:function(data){
		    notice.msg('服务器错误！', {icon: 2});
			return false;
		}
	})
    });
}
</script>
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
 form.on('select(leixing)', function(data){
        var ii = notice.msg('正在执行中..', {icon: 4, close: true});
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=getadhtml",
            data : {id:data.value},
            dataType: "json",
            success: function(data) {
                notice.destroy();
                if (data.code == 0) {
                    notice.msg(data.msg, {icon: 1});
                    $("#html").html(data.data);
                    layui.use(['form', 'element','jquery', 'notice'], function () {
                        var form = layui.form;
                        var $ = layui.jquery;
                        var notice = layui.notice;
                        form.render();
                    });
                } else {
                    notice.msg(data.msg, {icon: 2});
                    $("#html").html("");
                }
            }
        });
        });
 form.on('select(weizhi)', function(data){
        var ii = notice.msg('正在执行中..', {icon: 4, close: true});
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=getweizhihtml",
            data : {id:data.value},
            dataType: "json",
            success: function(data) {
                notice.destroy();
                if (data.code == 0) {
                    notice.msg(data.msg, {icon: 1});
                    $("#weizhi").html(data.data);
                    layui.use(['form', 'element','jquery', 'notice'], function () {
                        var form = layui.form;
                        var $ = layui.jquery;
                        var notice = layui.notice;
                        form.render();
                    });
                } else {
                    notice.msg(data.msg, {icon: 2});
                    $("#weizhi").html("");
                }
            }
        });
        });
    form.on('submit(noticeBtn)', function (data) {
        var title = $("input[name='title']").val();         
        var leixing = $("select[name='leixing']").val();        
        var url = $("input[name='url']").val();        
        var img = $("input[name='img']").val();        
        var weizhi = $("select[name='weizhi']").val();        
        var timetype = $("select[name='timetype']").val();        
        var quantity = $("input[name='quantity']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 购买中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=add",
            data : {title:title,leixing:leixing,url:url,img:img,weizhi:weizhi,timetype:timetype,quantity:quantity,type:type},
            dataType: "json",
            success: function(data) {
                layer.close(ii);
                admin.btnLoading('[lay-filter="noticeBtn"]', false);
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
         form.on('select(time)', function(data){
            if(data.value == 1){
		        $("#quantity").css("display","inherit");
         	}else{
		        $("#quantity").css("display","none");
	        }
        });
});
</script>
<?php
} else {
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from mudao_ad WHERE user = '".$userrow['user']."'");
$con = "共有 <b>" . $numrows . "</b> 个广告";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">广告列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $userrow['user'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="1">上级用户</option>
                      <option value="2">广告标题</option>
                      <option value="3">广告链接</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加广告</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="AdTable"></table>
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
		url : 'ajax/ad_ajax.php?act=type&id='+data.value+'&type='+1,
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
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/ad_ajax.php?act=type&id='+data.value+'&type='+0,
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
            elem: '#AdTable',
            url: 'ajax/ad_ajax.php?act=AdList',
            text: {none: '未查询到相关的广告ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'url', title: '广告链接', minWidth:120 , sort: true},
                {field: 'title', title: '广告标题', minWidth:120 , sort: true},
                {field: 'leixing', title: '广告类型', minWidth:120 , sort: true},
                {field: 'weizhi', title: '广告位置', minWidth:120 , sort: true},
                {field: 'view', title: '点击', minWidth:105 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'editime', title: '到期时间', minWidth:160 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '操作', minWidth:100, sort: true, templet: function(zr) {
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
layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var tagsInput = layui.tagsInput;
    var admin = layui.admin;
    var notice = layui.notice;
});
//删除单条
function del(id) {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个广告吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/ad_ajax.php?act=del&id='+id,
                dataType : 'json',
                success : function(data) {
                    layer.close(ii);
                    admin.btnLoading('[lay-filter="del'+id+'"]', false);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                        setTimeout(function(){
                            window.location.reload();
                        },1000);
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('代码错误，', {animateInside: true, icon: 2});
                    return false;
                }
            });
        }, function(){
            parent.layer.close(confirmobj);
        });
    });
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加广告',
  area:['95%','95%'],
  content: 'ad_list.php?id=add'
}); 
}
</script>
<?php } ?>