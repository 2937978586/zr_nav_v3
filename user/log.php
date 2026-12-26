<?php
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from mudao_log WHERE uid=".$userrow['uid']."");
$con = "共有 <b>" . $numrows . "</b> 条运行日志";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">运行日志</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $userrow['user'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="1">UID</option>
                      <option value="2">IP地址</option>
                      <option value="3">操作地点</option>
                      <option value="4">日志详细</option>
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
            <table id="loginRecordTable"></table>
        </div>
    </div>
</div>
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
            elem: '#loginRecordTable',
            url: 'ajax/list_ajax.php?act=LogList',
            text: {none: '未查询到相关的运行日志ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'user', title: '操作者', minWidth:90 , sort: true},
                {field: 'type', title: '日志类型', minWidth:150 , sort: true},
                {field: 'data', title: '日志详细', minWidth:150 , sort: true},
                {field: 'ip', title: '操作IP', minWidth:150 , sort: true},
                {field: 'city', title: '操作地点', minWidth:150 , sort: true},
                {field: 'time', title: '运行时间', minWidth:160 , sort: true},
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
                url : 'ajax/list_ajax.php?act=LogPao',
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这条运行日志吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/list_ajax.php?act=LogDel&id='+id,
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