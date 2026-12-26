<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add_rule'){
$title='添加规则';
require_once 'head.php';
?>
 <div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">添加采集规则</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                            
                <div class="layui-form-item">
                    <label class="layui-form-label">规则名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" placeholder="请输入规则名称" class="layui-input" />
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">文章链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="可用变量：{ZR}" class="layui-input" />
                    </div>
                </div>
 
                	<div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">文章标题正则</label>
	                    <div class="layui-input-block">
                      	<textarea name="title" placeholder="标题正则 不会写就花钱买买一条" class="layui-textarea"></textarea>
	                    </div>
	                </div>
                  </div>
                  
                  <div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">文章内容正则</label>
	                    <div class="layui-input-block">
                      	<textarea name="content" placeholder="内容正则 不会写就花钱买买一条" class="layui-textarea"></textarea>
	                    </div>
	                </div>
                  </div>
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="type">
                    <option value="1">显示</option>
                    <option value="0">隐藏</option>                    
                    </select>
                    </div>
                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加规则&emsp;</button>
                    </div>
                    <div class="layui-col-md2">
                    <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
                    </div>
                </div>
            </form>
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
        var name = $("input[name='name']").val();
        var url = $("input[name='url']").val();
        var title = $("textarea[name='title']").val();
        var content = $("textarea[name='content']").val();
        var type = $("select[name='type']").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/collect_ajax.php?act=add_rule",
            data : {name:name,url:url,title:title,content:content,type:type},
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
} else if ($id=='task') {
$title='采集任务';
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_collect_task WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个采集任务";
?>
 <div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">采集任务列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">任务链接</option>
                      <option value="2">所属规则</option>
                      <option value="3">任务类型</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加任务</a>
                        <a href="javascript:pao()" lay-filter="pao" class="layui-btn layui-btn-danger icon-btn"><i class="layui-icon layui-icon-delete"></i>一键跑路</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="TaskTable"></table>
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
		url : 'ajax/collect_ajax.php?act=task_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('此任务已采集', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/collect_ajax.php?act=task_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('此任务已未采集', {icon: 1});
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
            elem: '#TaskTable',
            url: 'ajax/collect_ajax.php?act=TaskList',
            text: {none: '未查询到相关的采集任务ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'url', title: '任务链接', minWidth:120 , sort: true},
                {field: 'RuleId', title: '所属规则', minWidth:120 , sort: true},
                {field: 'TaskType', title: '任务类型', minWidth:120 , sort: true},
                {field: 'PostSortId', title: '文章分类', minWidth:120 , sort: true},
                {field: 'SiteSortId', title: '站点分类', minWidth:120 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {field: 'Act', title: '快捷操作', minWidth:185 , sort: true}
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
                url : 'ajax/collect_ajax.php?act=Pao',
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个采集任务吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/collect_ajax.php?act=task_del&id='+id,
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
  title:'编辑采集规则 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=collect_rule&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加采集任务',
  area:['95%','95%'],
  content: 'collect_list.php?id=add_task'
}); 
}
</script>
<?php
} else if ($id=='add_task') {
$title='添加采集任务';
require_once 'head.php';
$cid=daddslashes(intval($_GET['cid']));
if ($cid) {
$row=$DB->get_row("SELECT * FROM zrdao_collect_rule WHERE id='{$cid}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此采集规则，请检查写法或者个人的使用原因",true);
$url=$row['url'];
} else {
$url='';
}
?>
 <div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">生成采集任务</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">

                <div class="layui-form-item">
                    <label class="layui-form-label">文章链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="cjUrl" placeholder="可用变量：{ZR}" class="layui-input" value="<?php echo $url?>"/>
                    </div>
                </div>
 
                	<div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">从1开始</label>
	                    <div class="layui-input-block">
                      	<textarea name="oneNum" placeholder="默认为1" class="layui-textarea">1</textarea>
	                    </div>
	                </div>
                  </div>
                  
                  <div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">到#结束</label>
	                    <div class="layui-input-block">
                      	<textarea name="twoNum" placeholder="请输入自定义变量数量" class="layui-textarea"></textarea>
	                    </div>
	                </div>
                  </div>

                  <div class="layui-form layui-form-pane">
                    <div class="layui-form-item layui-form-text">
                    <div class="layui-input-block">
                      <label class="layui-form-label">生成内容</label>
                      <textarea placeholder="生成后的内容显示在这里" name="scUrl" id="scUrl" rows="10" class="layui-textarea"></textarea>
                    </div>
                  </div>
              </div>
              <?php
              if (!$cid) {
              ?>
              <div class="layui-form-item layui-form-text">
              <label class="layui-form-label">所属规则</label>
              <div class="layui-input-block">
              <select class="layui-input" name="RuleId">
              <?php
              $ZR=$DB->query("SELECT * FROM zrdao_collect_rule order by id asc");
              while($row = $DB->fetch($ZR)) {
              ?>
              <option value="<?php echo $row['id']?>"><?php echo $row['name']?></option>
              <?php }?>
              </select>
              </div>
              </div>
              <?php }?>

              <div class="layui-form-item layui-form-text">
              <label class="layui-form-label">任务类型</label>
              <div class="layui-input-block">
              <select class="layui-input" name="TaskType">
              <option value="3">全采集</option>
              <option value="2">仅文章</option>
              <option value="1">仅站点</option>
              </select>
              </div>
              </div>
              <div class="layui-form-item layui-form-text">
              <label class="layui-form-label">文章分类</label>
              <div class="layui-input-block">
              <select class="layui-input" name="PostSortId">
              <?php
              $ZR=$DB->query("SELECT * FROM zrdao_sort_post order by id asc");
              while($post = $DB->fetch($ZR))
              {
              ?>
              <option value="<?php echo $post['id'];?>"><?php echo $post['sortname'];?></option>
              <?php } ?>
              </select>
              </div>
              </div>
              <div class="layui-form-item layui-form-text">
              <label class="layui-form-label">站点分类</label>
              <div class="layui-input-block">
              <select class="layui-input" name="SiteSortId">
              <?php
              $ZR=$DB->query("SELECT * FROM zrdao_sort_site order by id asc");
              while($site = $DB->fetch($ZR)) {
              ?>
              <option value="<?php echo $site['id']?>"><?php echo $site['sortname']?></option>
              <?php }?>
              </select>
              </div>
              </div>

                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="caijidz">&emsp;地址生成&emsp;</button>
                    </div>                    
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加任务&emsp;</button>
                    </div>
                    <div class="layui-col-md2">
                    <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
                    </div>
                </div>
            </form>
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
    //地址生成
    form.on('submit(caijidz)', function (data) {
        var cjUrl = $("input[name='cjUrl']").val();
        var oneNum = $("textarea[name='oneNum']").val();
        var twoNum = $("textarea[name='twoNum']").val();
        admin.btnLoading('[lay-filter="caijidz"]',' 生成中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/collect_ajax.php?act=sctask",
            data : {cjUrl:cjUrl,oneNum:oneNum,twoNum:twoNum},
            dataType: "json",
            success: function(data) {
                layer.close(ii);
                admin.btnLoading('[lay-filter="caijidz"]', false);
                if (data.code == 0) {
                    notice.msg(data.msg, {animateInside: true, icon: 1});
                    $('#scUrl').html(data.scUrl);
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
        //添加任务
        form.on('submit(noticeBtn)', function (data) {
        var scUrl = $("textarea[name='scUrl']").val();
        var RuleId = $("select[name='RuleId']").val();
        var TaskType = $("select[name='TaskType']").val();
        var PostSortId = $("select[name='PostSortId']").val();
        var SiteSortId = $("select[name='SiteSortId']").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/collect_ajax.php?act=addtask&cid=<?php echo $cid;?>",
            data : {scUrl:scUrl,RuleId:RuleId,TaskType:TaskType,PostSortId:PostSortId,SiteSortId:SiteSortId},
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
} else if ($id=='jk') {
$title='采集监控';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">采集监控</div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">

            <blockquote class="layui-elem-quote">
		    温馨提示：孜然导航系统采集功能完全正常，系统不自带采集接口，请自己研究或者花钱购买采集接口。                        
            </blockquote>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">全局秘钥</label>
                    <div class="layui-input-block">
                    <input type="text" value="<?php echo $conf['cronkey']; ?>" placeholder="无法编辑" class="layui-input"/>
                    </div>
                </div>
                <hr>
              <fieldset class="layui-elem-field">
                <legend>监控地址</legend>
                <div class="layui-field-box">
                http://<?php echo $domain;?>/cron.php?zr=Collect&cronkey=<?php echo $conf['cronkey']; ?>
            	<br />
            	访问一次监控地址就生成一条文章或站点SQL，可用监控网或者宝塔的内置监控。
                </div>
              </fieldset>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php
} else {
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_collect_rule WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个采集规则";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">采集规则列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">采集链接</option>
                      <option value="2">标题正则</option>
                      <option value="3">内容正则</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加采集规则</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="CollectRuleTable"></table>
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
		url : 'ajax/collect_ajax.php?act=rule_type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('采集规则已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/collect_ajax.php?act=rule_type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('采集规则已隐藏', {icon: 1});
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
            elem: '#CollectRuleTable',
            url: 'ajax/collect_ajax.php?act=RuleList',
            text: {none: '未查询到相关的采集规则ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'id', title: 'ID', minWidth:70 , sort: true},
                {field: 'name', title: '采集名称', minWidth:120 , sort: true},
                {field: 'url', title: '采集链接', minWidth:120 , sort: true},
                {field: 'task', title: '任务量', minWidth:100 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:220, sort: true, templet: function(zr) {
                return '<a class="layui-btn layui-btn-xs layui-btn-normal" onclick="editcx('+zr.id+')"><i class="layui-icon layui-icon-edit"></i>编辑</a><a class="layui-btn layui-btn-xs layui-btn-warm" onclick="addtask('+zr.id+')"><i class="layui-icon layui-icon-link"></i>生成</a><a class="layui-btn layui-btn-danger layui-btn-xs" href="javascript:del('+zr.id+')" lay-filter="del'+zr.id+'"><i class="layui-icon">&#xe640;</i>删除</a>';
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个采集规则吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/collect_ajax.php?act=rule_del&id='+id,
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
//生成任务
window.addtask = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'生成任务 - ID:'+id,
  area:['95%','95%'],
  content: 'collect_list.php?id=add_task&cid='+id
}); 
}
//编辑弹窗
window.editcx = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'编辑采集规则 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=collect_rule&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加采集任务',
  area:['95%','95%'],
  content: 'collect_list.php?id=add_task'
}); 
}
</script>
<?php } ?>