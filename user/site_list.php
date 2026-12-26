<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$ZR1= $DB->count("SELECT count(*) from mudao_site WHERE type=1");
$ZR2= $DB->count("SELECT count(*) from mudao_check_site WHERE type=1");
$title='添加站点';
if ($userrow['power'] == 2 || $userrow['power'] == 1) /*1为至尊会员 2为超级管理*/{
$no='';
} else {
$no='disabled';
}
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
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
            <blockquote class="layui-elem-quote">
            <i class="fa fa-bookmark" aria-hidden="true"></i>共计收录：<font color="green"><?php echo $ZR1; ?></font> - 待审网站：<font color="red"><?php echo $ZR2; ?></font></a>	               
            </blockquote>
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
$ZR=$DB->query("SELECT * FROM mudao_sort_site order by id asc");
while($row = $DB->fetch($ZR))
{
?>
<option value="<?php echo $row['id']?>"><?php echo $row['sortname']?></option>
<?php } ?>
                    </select>
                    </div>
                    </div>
<div class="layui-form-item">
<div class="layui-row">
<div class="layui-col-xs8">
<label class="layui-form-label">验证码</label>
<div class="layui-input-block">
<input type="text" class="layui-input" style="width:100%;" id="code" name="code" placeholder="填写图形验证码">
</div>
</div>
<div class="layui-col-xs4">
<div style="margin-left: 10px;">
<img id="codeimg" src="./code.php?r=<?php echo TIMESTAMP;?>" height="38" onclick="this.src='./code.php?r='+Math.random();" title="点击更换验证码" class="layadmin-user-login-codeimg">
</div>
</div>
</div>
</div>
                  </div>
                  <div class="layui-tab-item">
            <?php
            if ($userrow['power'] == 0) {
            echo '
            <blockquote class="layui-elem-quote">
            仅至尊会员以及平台管理权限可编辑
            </blockquote>';
            }
            ?>
                <div class="layui-form-item">
                    <label class="layui-form-label">日浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="day" value="0" placeholder="日浏览-不能小于0" class="layui-input" <?php echo $no?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">月浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="moon" value="0" placeholder="月浏览-不能小于0" class="layui-input" <?php echo $no?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="0" placeholder="总浏览-不能小于0" class="layui-input" <?php echo $no?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" value="0" placeholder="点赞量-不能小于0" class="layui-input" <?php echo $no?>/>
			    	</span>                    
                    </div>
                </div>
           <div class="layui-form-item" pane>
           <label class="layui-form-label">站点状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" checked <?php echo $no?>>
           <input type="radio" name="type" value="0" title="隐藏" <?php echo $no?>>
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
        var code = $("input[name='code']").val();
        var sortid = $("select[name='sortid']").val();        
        var day = $("input[name='day']").val();                      
        var moon = $("input[name='moon']").val();                      
        var view = $("input[name='view']").val();                      
        var love = $("input[name='love']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=add",
            data : {url:url,title:title,keywords:keywords,description:description,qq:qq,icp:icp,code:code,sortid:sortid,day:day,moon:moon,view:view,love:love,type:type},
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
                 $("#icp").val(data["icp"]);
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
});
</script>
<?php 
} else if($id=='kuai'){
$title='快审站点';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">快审站点</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
             
                   <div class="layui-form-item">
                   <label class="layui-form-label">快审链接</label>
                   <div class="layui-input-block">
                   <input type="text" name="url" placeholder="必须是存在在本站且已审核的链接" value="http://" class="layui-input"/>
                   </div>
	               <pre>注意链接填写是否写对了，不能错掉任何一个字符</pre>
                   </div>
                      
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">快审类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing" lay-filter="leixing">
                    <option value="">请选择快审类型</option>
                    <option value="1">快审站点</option>
                    <option value="2">置顶站点</option>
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
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;购买快审&emsp;</button>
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
            url: "ajax/site_ajax.php?act=getkuaihtml",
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
    form.on('submit(noticeBtn)', function (data) {
        var url = $("input[name='url']").val();         
        var leixing = $("select[name='leixing']").val();        
        var timetype = $("select[name='timetype']").val();        
        var quantity = $("input[name='quantity']").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 购买中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=kuai",
            data : {url:url,leixing:leixing,timetype:timetype,quantity:quantity},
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
$numrows = $DB->count("SELECT count(*) from mudao_site WHERE user = '".$userrow['user']."' ");
$con = "共有 <b>" . $numrows . "</b> 个站点";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">站点列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $userrow['user'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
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
            <table id="SiteTable"></table>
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
		url : 'ajax/site_ajax.php?act=type&id='+data.value+'&type='+0,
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
            elem: '#SiteTable',
            url: 'ajax/site_ajax.php?act=SiteList',
            text: {none: '未查询到相关的站点ʕ ᵔᴥᵔ ʔ'},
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
  content: 'edi.php?edi=site&id='+id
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
  content: 'site_list.php?id=add'
}); 
}
</script>
<?php } ?>