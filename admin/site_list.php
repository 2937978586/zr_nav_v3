<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add_site'){
$title='添加站点';
require_once 'head.php';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">添加站点</div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">内容配置</li>
                  <li>数据配置</li>
                  <li>盈利配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
          <div class="layui-form-item">
                <label class="layui-form-label">站点链接</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="url" id="url" value="http://" placeholder="请输入站点链接[必填]">
                <a id="tdk" lay-filter="tdk" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-unlink">
                </i>
                </a>
                </div>
            </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" id="title" placeholder="请输入站点标题[必填]" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入站点关键词[必填，每个词用逗号隔开]" name="keywords" id="keywords" class="layui-input">
                    </div>
                    </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" id="description" placeholder="请输入站点描述[必填]"></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">备案号</label>
                    <div class="layui-input-block">
                    <input type="text" name="icp" id="icp" placeholder="请输入站点备案号[非必填]" class="layui-input" />
			    	</span>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站长QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="qq" placeholder="请输入站长QQ[非必填，11位数字]" class="layui-input" />
			    	</span>
                    </div>
                </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">所属分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_site order by id asc");
while($row = $DB->fetch($ZR))
{
?>
<option value="<?php echo $row['id']?>"><?php echo $row['sortname']?></option>
<?php } ?>
                    </select>
                    </div>
                    </div>
                    

                  </div>
                  <div class="layui-tab-item">
                <div class="layui-form-item">
                    <label class="layui-form-label">日浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="day" value="0" placeholder="日浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">月浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="moon" value="0" placeholder="月浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="0" placeholder="总浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" value="0" placeholder="点赞量-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
           <div class="layui-form-item" pane>
           <label class="layui-form-label">站点状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" checked>
           <input type="radio" name="type" value="0" title="隐藏">
           </div>
           </div>
                  </div>
                  <div class="layui-tab-item">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点快审</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="kuai" lay-filter="kuai">
                    <option value="0">否</option>
                    <option value="1">是</option>
                    </select>
                    </div>
                    </div>
                    
                    <div id="Kuai" style="display:none">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">快审时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="KuaiTimeType" lay-filter="kuai_time">
                    <option value="2">永久</option>
                    <option value="1">月费</option>
                    <option value="3">自定义</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="kuai_moon" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">快审续费数</label>
                   <div class="layui-input-block">
                   <input type="text" name="kuai_quantity" placeholder="填写续费月份的次数" value="1" class="layui-input"/>
                   </div>
                   </div>
                   </div>
                    
                   <div id="kuai_zdy" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">快审自定义</label>
                   <div class="layui-input-block">
                   <input type="text" name="kuai_zdy" id="kuai_test" placeholder="填写到期时间" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
                   </div>
                   </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点置顶</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="tui" lay-filter="tui">
                    <option value="0">否</option>
                    <option value="1">是</option>
                    </select>
                    </div>
                    </div>
                    
                    <div id="Tui" style="display:none">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">置顶到期时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="TuiTimeType" lay-filter="tui_time">
                    <option value="2">永久</option>
                    <option value="1">月费</option>
                    <option value="3">自定义</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="tui_moon" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">置顶续费数</label>
                   <div class="layui-input-block">
                   <input type="text" name="tui_quantity" placeholder="填写续费月份的次数" value="1" class="layui-input"/>
                   </div>
                   </div>
                   </div>
                    
                   <div id="tui_zdy" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">置顶自定义</label>
                   <div class="layui-input-block">
                   <input type="text" name="tui_zdy" id="tui_test" placeholder="填写到期时间" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
                   </div>
                   </div>
                   
                  </div>
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加站点&emsp;</button>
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
        var url = $("input[name='url']").val();         
        var title = $("input[name='title']").val(); 
        var keywords = $("input[name='keywords']").val();        
        var description = $("textarea[name='description']").val();
        var icp = $("input[name='icp']").val();        
        var qq = $("input[name='qq']").val();        
        var sortid = $("select[name='sortid']").val();        
        var day = $("input[name='day']").val();                      
        var moon = $("input[name='moon']").val();                      
        var view = $("input[name='view']").val();                      
        var love = $("input[name='love']").val();
        var type = $("input[name='type']:checked").val();
        var kuai = $("select[name='kuai']").val();
        var KuaiTimeType = $("select[name='KuaiTimeType']").val();
        var kuai_quantity = $("input[name='kuai_quantity']").val();
        var kuai_zdy = $("input[name='kuai_zdy']").val();
        var tui = $("select[name='tui']").val();
        var TuiTimeType = $("select[name='TuiTimeType']").val();
        var tui_quantity = $("input[name='tui_quantity']").val();
        var tui_zdy = $("input[name='tui_zdy']").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=add",
            data : {url:url,title:title,keywords:keywords,description:description,icp:icp,qq:qq,sortid:sortid,day:day,moon:moon,view:view,love:love,type:type,kuai:kuai,KuaiTimeType:KuaiTimeType,kuai_quantity:kuai_quantity,kuai_zdy:kuai_zdy,tui:tui,TuiTimeType:TuiTimeType,tui_quantity:tui_quantity,tui_zdy:tui_zdy},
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
    $('#tdk').click(function() {
     var url = $("input[name='url']").val();
     var ii = notice.msg('正在获取中..', {icon: 4, close: true});
        $.ajax({
        type: "POST",
        dataType: "json",
        url: '../common/Api/zr_tdk.php?url='+$("#url").val(),
        success: function(data) {
            notice.destroy();
            if (data.code == 0) {
                 notice.msg(data.msg, {icon: 1});
                 $("#title").val(data["title"]);
                 $("#keywords").val(data["keywords"])
                 $("#description").html(data["description"])
                 $("#icp").val(data["icp"])
            } else {
                 notice.msg(data.msg, {icon: 2});
            }
        },
        error:function(data){
        notice.msg('服务器错误，可能是对方站点编程语言为Java或者服务器异常！', {animateInside: true, icon: 2});
        return false;
        }
    });
 });
         form.on('select(kuai)', function(data){
            if(data.value == 1){
		        $("#Kuai").css("display","inherit");
         	}else{
		        $("#Kuai").css("display","none");
	        }
        });
         form.on('select(tui)', function(data){
            if(data.value == 1){
		        $("#Tui").css("display","inherit");
         	}else{
		        $("#Tui").css("display","none");
	        }
        });
         form.on('select(kuai_time)', function(data){
            if(data.value == 1){ //月费
		        $("#kuai_moon").css("display","inherit");
         	}else{
		        $("#kuai_moon").css("display","none");
	        }
            if(data.value == 3){ //自定义
		        $("#kuai_zdy").css("display","inherit");
         	}else{
		        $("#kuai_zdy").css("display","none");
	        }
        });
         form.on('select(tui_time)', function(data){
            if(data.value == 1){ //月费
		        $("#tui_moon").css("display","inherit");
         	}else{
		        $("#tui_moon").css("display","none");
	        }
            if(data.value == 3){ //自定义
		        $("#tui_zdy").css("display","inherit");
         	}else{
		        $("#tui_zdy").css("display","none");
	        }
        });
});
</script>
<script type="text/javascript">
layui.use(['laydate', 'form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
    var laydate = layui.laydate;
    var form = layui.form;
    var $ = layui.jquery;
    var tagsInput = layui.tagsInput;
    var admin = layui.admin;
    var notice = layui.notice;
        laydate.render({
            elem: '#kuai_test',
            mark: {
            '0-10-29': '生日'
            ,'0-9-05': '玩网日'
            },
            type: 'datetime',
            trigger: 'click'
        });
});
</script>
<script type="text/javascript">
layui.use(['laydate', 'form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
    var laydate = layui.laydate;
    var form = layui.form;
    var $ = layui.jquery;
    var tagsInput = layui.tagsInput;
    var admin = layui.admin;
    var notice = layui.notice;
        laydate.render({
            elem: '#tui_test',
            mark: {
            '0-10-29': '生日'
            ,'0-9-05': '玩网日'
            },
            type: 'datetime',
            trigger: 'click'
        });
});
</script>
<?php
}else if($id=='apply'){
$title='待审站点';
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_check_site WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个待审站点";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">待审站点列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">站点链接</option>
                      <option value="3">站点标题</option>
                      <option value="4">所属分类</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加站点</a>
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
		url : 'ajax/site_ajax.php?act=apply_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('站点已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/site_ajax.php?act=apply_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('站点已隐藏', {icon: 1});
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
            url: 'ajax/site_ajax.php?act=ApplyList',
            text: {none: '未查询到相关的待审站点ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button class="layui-btn layui-btn-sm layui-btn-normal" lay-event="CheckDel"><i class="layui-icon layui-icon-release"></i>审核</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox', fixed: 'left'},
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'icon', title: '图标', minWidth:73 , sort: true , align: 'center', width: 90, unresize: true},
                {field: 'sortid', title: '所属分类', minWidth:120 , sort: true},
                {field: 'url', title: '链接', minWidth:120 , sort: true},
                {field: 'title', title: '站点标题', minWidth:120 , sort: true},
                {field: 'view', title: '总浏览', minWidth:100 , sort: true},
                {field: 'love', title: '点赞量', minWidth:100 , sort: true},
                {field: 'tui', title: '置顶', minWidth:90 , sort: true},
                {field: 'kuai', title: '快审', minWidth:90 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:160, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-xs layui-btn-normal" onclick="editcx('+zr.id+')"><i class="layui-icon layui-icon-release"></i>审核</a><a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
                }
                }
            ]]
        });
      table.on('toolbar(ApplyTable)', function(obj){
      var checkData = table.checkStatus(obj.config.id);
      var data = checkData.data;
      if(data.length == 0){
      notice.msg('请选择数据', {animateInside: true, icon: 2});
      }else{
      var confirmobj = parent.layui.admin.confirm('你确实要删除这些站点吗？', {icon: 3, btn: ['确定','取消']
      },function(){
      parent.layer.close(confirmobj);
      $.ajax({
            type:'POST',
            url:'ajax/site_ajax.php?act=SiteCheckDel',
            data:{data:data},
            dataType:'json',
            success:function (data){
                if(data.code == 0){
                notice.msg(data.msg, {animateInside: true, icon: 1});
                setTimeout(function(){
                window.location.reload();
                },1000);
                }else{
                notice.msg(data.msg, {animateInside: true, icon: 2});
                }
                },
                error:function(data){
                notice.msg('服务器错误 孜然QQ2937978586！', {animateInside: true, icon: 2});
                return false;
                }
        });
		});
    }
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个待审站点吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/site_ajax.php?act=apply_del&id='+id,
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
  title:'审核站点 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=site_apply&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加站点',
  area:['95%','95%'],
  content: 'site_list.php?id=add_site'
}); 
}
</script>
<?php
}else if($id=='addsort'){
$title='添加分类';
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
            url: "ajax/site_ajax.php?act=sort_add",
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
}else if($id=='sort'){
$title='站点分类';
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_sort_site WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个站点分类";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">站点分类列表</div>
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
		url : 'ajax/site_ajax.php?act=sort_type&id='+data.value+'&type='+1,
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
		url : 'ajax/site_ajax.php?act=sort_type&id='+data.value+'&type='+0,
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
            url: 'ajax/site_ajax.php?act=SortList',
            text: {none: '未查询到相关的站点分类ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'site', title: '分类站点', minWidth:110 , sort: true},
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
                url : 'ajax/site_ajax.php?act=sort_del&id='+id,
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
  content: 'edi_zrdao.php?edi=site_sort&id='+id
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
  content: 'site_list.php?id=addsort'
}); 
}
</script>
<?php
} else {
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_site WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个站点";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">站点列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">站点链接</option>
                      <option value="3">站点标题</option>
                      <option value="4">所属分类</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加站点</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="SiteTable" lay-filter="SiteTable"></table>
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
		url : 'ajax/site_ajax.php?act=type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('站点已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/site_ajax.php?act=type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('站点已隐藏', {icon: 1});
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
    layui.use(['layer', 'form', 'table', 'util', 'laydate', 'tableX', 'notice'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var form = layui.form;
        var table = layui.table;
        var util = layui.util;
        var laydate = layui.laydate;
        var tableX = layui.tableX;
        var notice = layui.notice;
        /* 渲染表格 */
        tableIns = table.render({
            elem: '#SiteTable',
            url: 'ajax/site_ajax.php?act=SiteList',
            text: {none: '未查询到相关的站点ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button class="layui-btn layui-btn-sm layui-btn-normal icon-btn" lay-event="CheckDel"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox', fixed: 'left'},
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'icon', title: '图标', minWidth:73 , sort: true , align: 'center', width: 90, unresize: true},
                {field: 'sortid', title: '所属分类', minWidth:120 , sort: true},
                {field: 'url', title: '链接', minWidth:120 , sort: true},
                {field: 'title', title: '站点标题', minWidth:120 , sort: true},
                {field: 'view', title: '总浏览', minWidth:100 , sort: true},
                {field: 'love', title: '点赞量', minWidth:100 , sort: true},
                {field: 'tui', title: '置顶', minWidth:90 , sort: true},
                {field: 'kuai', title: '快审', minWidth:90 , sort: true},
                {field: 'shou', title: '推送', minWidth:125 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:160, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-xs layui-btn-normal" onclick="editcx('+zr.id+')"><i class="layui-icon layui-icon-edit"></i>编辑</a><a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
                }
                }
            ]]
        });
      table.on('toolbar(SiteTable)', function(obj){
      var checkData = table.checkStatus(obj.config.id);
      var data = checkData.data;
      if(data.length == 0){
      notice.msg('请选择数据', {animateInside: true, icon: 2});
      }else{
      var confirmobj = parent.layui.admin.confirm('你确实要删除这些站点吗？', {icon: 3, btn: ['确定','取消']
      },function(){
      parent.layer.close(confirmobj);
      $.ajax({
            type:'POST',
            url:'ajax/site_ajax.php?act=SiteCheckDel',
            data:{data:data},
            dataType:'json',
            success:function (data){
                if(data.code == 0){
                notice.msg(data.msg, {animateInside: true, icon: 1});
                setTimeout(function(){
                window.location.reload();
                },1000);
                }else{
                notice.msg(data.msg, {animateInside: true, icon: 2});
                }
                },
                error:function(data){
                notice.msg('服务器错误 孜然QQ2937978586！', {animateInside: true, icon: 2});
                return false;
                }
        });
		});
    }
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
//删除单条
function del(id) {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个站点吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/site_ajax.php?act=del&id='+id,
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
  title:'编辑站点 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=site&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加站点',
  area:['95%','95%'],
  content: 'site_list.php?id=add_site'
}); 
}
</script>
<?php } ?>