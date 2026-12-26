<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$title='添加导航';
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">添加系统导航</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="nid" placeholder="请输入系统导航的排序" class="layui-input" value="1" />
                    </div>
                </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" placeholder="请输入导航系统的标题（名称）" class="layui-input" />
                    </div>
                </div>
                            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">导航地址</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入导航系统直达URL" name="url" value="http://" class="layui-input">
                    </div>
                    </div>
                    
          <div class="layui-form-item">
                <label class="layui-form-label">分类图标</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="icon" id="icon" placeholder="请填写导航系统图标" style="padding-right: 100px;">
                <a onclick="iconPopup(this)" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-search">
                </i>
                </a>
                </div>
            </div>
            
           <div class="layui-form-item" pane>
           <label class="layui-form-label">导航状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" checked>
           <input type="radio" name="type" value="0" title="隐藏">
           </div>
           </div>
           
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加导航&emsp;</button>
                    </div>
                    <div class="layui-col-md2">
                    <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="../assets/css/mian.css"/>
<script type="text/javascript" src="../assets/js/icon.js"></script>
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
        var nid = $("input[name='nid']").val();
        var name = $("input[name='name']").val();
        var url = $("input[name='url']").val();        
        var icon = $("input[name='icon']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/nav_ajax.php?act=add",
            data : {nid:nid,name:name,url:url,icon:icon,type:type},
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
});
</script>
<?php
} else {
$title='导航列表';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_nav WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个系统导航";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">系统导航列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">导航名称</option>
                      <option value="2">导航图标</option>
                      <option value="3">导航地址</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加系统导航</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="NavTable"></table>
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
		url : 'ajax/nav_ajax.php?act=type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('系统导航已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/nav_ajax.php?act=type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('系统导航已隐藏', {icon: 1});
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
            elem: '#NavTable',
            url: 'ajax/nav_ajax.php?act=NavList',
            text: {none: '未查询到相关的系统导航ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-normal icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox'},
                {field: 'nid', title: '序号', minWidth:90 , sort: true},
                {title: '图标', sort: true, templet: function(zr) {
                return '<i class="fa '+zr.icon+' fa-fw" aria-hidden="true" mdui-tooltip="{content: '+zr.icon+'}"></i>';
                }, align: 'center', width: 90, unresize: true
                },
                {field: 'name', title: '导航名称', minWidth:120 , sort: true},
                {field: 'url', title: '直达地址', minWidth:110 , sort: true},
                {field: 'type', title: '导航状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:160, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-xs layui-btn-normal" onclick="editcx('+zr.id+')"><i class="layui-icon layui-icon-edit"></i>编辑</a><a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个系统导航吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/nav_ajax.php?act=del&id='+id,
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
//编辑弹窗
window.editcx = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'编辑系统导航 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=nav&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加系统导航',
  area:['95%','95%'],
  content: 'nav_list.php?id=add'
}); 
}
</script>
<?php } ?>