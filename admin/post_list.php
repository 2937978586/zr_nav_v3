<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$title='发布文章';
require_once 'head.php';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">发布文章</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">内容配置</li>
                  <li>数据配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                <div class="layui-form-item">
                    <label class="layui-form-label">文章标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入您的文章标题[必填]" class="layui-input" />
                    </div>
                </div>
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="关键字词请用逗号隔开，一般3-8个为佳[必填]" name="keywords" class="layui-input">
                    </div>
                    </div>

                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入文章描述必填]"></textarea>
                    </div>
                </div>
                
                <div>
                <textarea name="content" id="content"></textarea>
                </div>
                <br />
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_post order by id asc");
while($row = $DB->fetch($ZR))
{
?>
<option value="<?php echo $row['id'];?>"><?php echo $row['sortname'];?></option>
<?php } ?>	
                    </select>
                    </div>
                    </div>
                    
                  </div>
                  <div class="layui-tab-item">
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" placeholder="必填[默认为0]" value="0" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" placeholder="必填[默认为0]" value="0" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

           <div class="layui-form-item">
                <label class="layui-form-label">文章封面</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" value="" placeholder="http(s)://" style="padding-right: 80px;">
                <a href="javascript:fileView()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:fileSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">是否推荐</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="tui">
                    <option value="0">否</option>
                    <option value="1">是</option>                    
                    </select>
                    </div>
                    </div>
                    
                 <div class="layui-form-item" pane>
                 <label class="layui-form-label">文章状态</label>
                 <div class="layui-input-block">
                 <input type="radio" name="type" value="1" title="显示" checked>
                 <input type="radio" name="type" value="0" title="封禁">
                 </div>
                 </div>
                 
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">
              <div class="layui-col-md2">
              <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;发布文章&emsp;</button>
              </div>
              <div class="layui-col-md2">
              <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<script type="text/javascript" src="../assets/libs/tinymce/tinymce.min.js"></script>
<script>
    layui.use(['layer', 'admin'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var admin = layui.admin;
        // 渲染富文本编辑器
        tinymce.init({
            selector: '#content',
            height: 525,
            branding: false,
            language: 'zh_CN',
            toolbar: [
            'fullscreen preview code | undo redo | link image media emoticons charmap anchor pagebreak codesample | ltr rtl',
            'bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | formatselect fontselect fontsizeselect'
            ],
            //指定需加载的插件
            plugins: 'code print preview fullscreen paste searchreplace save autosave link autolink image imagetools media table codesample lists advlist hr charmap emoticons anchor directionality pagebreak quickbars nonbreaking visualblocks visualchars wordcount',
            //codesample插件:
            codesample_languages: [
            {text: 'HTML/XML', value: 'markup'},
            {text: 'JavaScript', value: 'javascript'},
            {text: 'CSS', value: 'css'},
            {text: 'PHP', value: 'php'},
            {text: 'Ruby', value: 'ruby'},
            {text: 'Python', value: 'python'},
            {text: 'Java', value: 'java'},
            {text: 'C', value: 'c'},
            {text: 'C#', value: 'csharp'},
            {text: 'C++', value: 'cpp'}
            ],
            toolbar_drawer: 'sliding',
            images_upload_url: './ajax.php?act=zr_img',
            images_upload_base_path: '',
            //textpattern插件: 快速排版(可实现markdown写法)
            textpattern_patterns: [
            {start: '*', end: '*', format: 'italic'},
            {start: '**', end: '**', format: 'bold'},
            {start: '#', format: 'h1'},
            {start: '##', format: 'h2'},
            {start: '###', format: 'h3'},
            {start: '####', format: 'h4'},
            {start: '#####', format: 'h5'},
            {start: '######', format: 'h6'},
            {start: '1. ', cmd: 'InsertOrderedList'},
            {start: '* ', cmd: 'InsertUnorderedList'},
            {start: '- ', cmd: 'InsertUnorderedList'}
            ],
            });
    });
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
    form.on('submit(noticeBtn)', function (data) {
        var title = $("input[name='title']").val();
        var keywords = $("input[name='keywords']").val(); 
        var description = $("textarea[name='description']").val();         
        var content = tinymce.activeEditor.getContent();
        var sortid = $("select[name='sortid']").val();        
        var view = $("input[name='view']").val();            
        var love = $("input[name='love']").val();
        var img = $("input[name='img']").val();
        var tui = $("select[name='tui']").val();  
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 发布中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/post_ajax.php?act=add",
            data : {title:title,keywords:keywords,description:description,content:content,sortid:sortid,view:view,love:love,img:img,tui:tui,type:type},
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
		url: "ajax/post_ajax.php?act=img",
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
<?php
} else if ($id=='apply') {
$title='待审文章';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_check_post WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个待审文章";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">待审文章列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">文章标题</option>
                      <option value="3">所属分类</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>发布文章</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="ApplyTable"></table>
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
		url : 'ajax/post_ajax.php?act=apply_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('文章已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/post_ajax.php?act=apply_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('文章已隐藏', {icon: 1});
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
            elem: '#ApplyTable',
            url: 'ajax/post_ajax.php?act=ApplyList',
            text: {none: '未查询到相关的待审文章ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-normal icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox', fixed: 'left'},
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'sortid', title: '所属分类', minWidth:120 , sort: true},
                {field: 'title', title: '文章标题', minWidth:120 , sort: true},
                {field: 'view', title: '总浏览', minWidth:100 , sort: true},
                {field: 'love', title: '点赞量', minWidth:100 , sort: true},
                {field: 'tui', title: '推荐', minWidth:90 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:160, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-xs layui-btn-normal" onclick="editcx('+zr.id+')"><i class="layui-icon layui-icon-release"></i>审核</a><a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个待审文章吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/post_ajax.php?act=apply_del&id='+id,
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
  title:'审核文章 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=apply_post&id='+id
}); 
}
//发布弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'发布文章',
  area:['95%','95%'],
  content: 'post_list.php?id=add'
}); 
}
</script>
<?php
} else if ($id=='add_sort') {
$title='添加文章分类';
require_once 'head.php';
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">添加分类</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="sid" placeholder="请输入分类的排序" class="layui-input" value="1" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="sortname" placeholder="请输入分类的标题（名称）" class="layui-input" />
                    </div>
                </div>
                            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入分类的关键词" name="keywords" required class="layui-input">
                    </div>
                    </div>
                    
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">分类描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入分类的描述[必填]" required></textarea>
                    </div>
                </div>
                
          <div class="layui-form-item">
                <label class="layui-form-label">分类图标</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="icon" id="icon" placeholder="请填写分类图标" style="padding-right: 100px;">
                <a onclick="iconPopup(this)" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-search">
                </i>
                </a>
                </div>
            </div>
            
           <div class="layui-form-item" pane>
           <label class="layui-form-label">分类状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" checked>
           <input type="radio" name="type" value="0" title="隐藏">
           </div>
           </div>
            
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加分类&emsp;</button>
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
        var sid = $("input[name='sid']").val();
        var sortname = $("input[name='sortname']").val();
        var keywords = $("input[name='keywords']").val();        
        var description = $("textarea[name='description']").val();
        var icon = $("input[name='icon']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/post_ajax.php?act=sort_add",
            data : {sid:sid,sortname:sortname,keywords:keywords,description:description,icon:icon,type:type},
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
} else if ($id=='sort') {
$title='文章分类列表';
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_sort_post WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个文章分类";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">文章分类列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">分类序号</option>
                      <option value="2">分类标题</option>
                      <option value="3">分类图标</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加分类</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="SortTable"></table>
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
		url : 'ajax/post_ajax.php?act=sort_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('分类已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/post_ajax.php?act=sort_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('分类已隐藏', {icon: 1});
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
            elem: '#SortTable',
            url: 'ajax/post_ajax.php?act=SortList',
            text: {none: '未查询到相关的文章分类ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'sid', title: '序号', minWidth:90 , sort: true},
                {title: '图标', sort: true, templet: function(zr) {
                return '<i class="fa '+zr.icon+' fa-fw" aria-hidden="true" mdui-tooltip="{content: '+zr.icon+'}"></i>';
                }, align: 'center', width: 90, unresize: true
                },
                {field: 'sortname', title: '分类标题', minWidth:120 , sort: true},
                {field: 'post', title: '分类文章', minWidth:110 , sort: true},
                {field: 'type', title: '分类状态', minWidth:105 , sort: true},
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个分类吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/post_ajax.php?act=sort_del&id='+id,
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
  title:'编辑分类 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=post_sort&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加分类',
  area:['95%','95%'],
  content: 'post_list.php?id=add_sort'
}); 
}
</script>
<?php
} else {
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_post WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个文章";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">文章列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">文章标题</option>
                      <option value="3">所属分类</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>发布文章</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="PostTable"></table>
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
		url : 'ajax/post_ajax.php?act=type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('文章已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/post_ajax.php?act=type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('文章已隐藏', {icon: 1});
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
            elem: '#PostTable',
            url: 'ajax/post_ajax.php?act=PostList',
            text: {none: '未查询到相关的文章ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-normal icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox', fixed: 'left'},
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'sortid', title: '所属分类', minWidth:120 , sort: true},
                {field: 'title', title: '文章标题', minWidth:120 , sort: true},
                {field: 'view', title: '总浏览', minWidth:100 , sort: true},
                {field: 'love', title: '点赞量', minWidth:100 , sort: true},
                {field: 'tui', title: '推荐', minWidth:90 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个文章吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/post_ajax.php?act=del&id='+id,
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
  title:'编辑文章 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=post&id='+id
}); 
}
//发布弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'发布文章',
  area:['95%','95%'],
  content: 'post_list.php?id=add'
}); 
}
</script>
<?php } ?>