<?php
/*
 * @Author : 孜然
 * @Url : zrv7.com
 * @Date : 2021-10-15 20:56
 * @Project : 孜然导航系统
 * @Qq : 2937978586
 */
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$title='添加用户';
require_once 'head.php';
?>
 <div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">添加用户</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                            
                <div class="layui-form-item">
                    <label class="layui-form-label">用户名</label>
                    <div class="layui-input-block">
                    <input type="text" name="user" placeholder="请输入用户名[必填]" class="layui-input" />
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">密码</label>
                    <div class="layui-input-block">
                    <input type="text" name="pwd" placeholder="请输入用户密码[必填]" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">余额</label>
                    <div class="layui-input-block">
                    <input type="text" name="rmb" placeholder="请输入用户的余额[非必填]" value="0.00" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="qq" placeholder="请输入QQ[必填]" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">邮箱</label>
                    <div class="layui-input-block">
                    <input type="text" name="email" placeholder="请输入邮箱[必填]" class="layui-input" />
                    </div>
                </div>
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">用户权限</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="power">
                    <option value="0">普通用户</option>
                    <option value="1">至尊会员</option>
                    <option value="2">平台管理</option>                                                            
                    </select>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="type">
                    <option value="1">正常</option>
                    <option value="0">封禁</option>                    
                    </select>
                    </div>
                    </div>
                                                                                                                                                                                                                                                                                                                                                                
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加用户&emsp;</button>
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
        var user = $("input[name='user']").val();
        var pwd = $("input[name='pwd']").val();   
        var rmb = $("input[name='rmb']").val();        
        var qq = $("input[name='qq']").val();        
        var email = $("input[name='email']").val();        
        var power = $("select[name='power']").val();        
        var type = $("select[name='type']").val();        
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/user_ajax.php?act=add",
            data : {user:user,pwd:pwd,rmb:rmb,qq:qq,email:email,power:power,type:type},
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
} else if ($id=='set') {
$title='用户配置';
require_once 'head.php';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">用户配置</div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">文本配置</li>
                  <li>功能配置</li>
                  <li>资金配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  
               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">首页公告</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="set_user_view" placeholder="例如：添加站长免费送会员（支持HTML代码）"><?php echo $conf['set_user_view']; ?></textarea>
                    </div>
               </div>
               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">在线充值广告</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="set_user_recharge" placeholder="例如：最低充值10元（支持HTML代码）"><?php echo $conf['set_user_recharge']; ?></textarea>
                    </div>
               </div>
               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">自助升级公告</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="set_user_power" placeholder="例如：高权限有更多功能（支持HTML代码）"><?php echo $conf['set_user_power']; ?></textarea>
                    </div>
               </div>
                  </div>
                  <div class="layui-tab-item">
                  
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">注册开关</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="reg_open" default="<?php echo $conf['reg_open']; ?>">
                    <option <?php echo $conf['reg_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['reg_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">找回密码开关</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="zhaohui_open" default="<?php echo $conf['zhaohui_open']; ?>">
                    <option <?php echo $conf['zhaohui_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['zhaohui_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">注册默认权限</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="power_open" default="<?php echo $conf['power_open']; ?>">
                    <option <?php echo $conf['power_open'] == 0 ? 'selected ' : '' ?>value="0">普通用户</option>
                    <option <?php echo $conf['power_open'] == 1 ? 'selected ' : '' ?>value="1">至尊会员</option>
                    <option <?php echo $conf['power_open'] == 2 ? 'selected ' : '' ?>value="2">平台管理</option>
                    </select>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">注册验证方式</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="user_code" default="<?php echo $conf['user_code']; ?>">
                    <option <?php echo $conf['user_code'] == 0 ? 'selected ' : '' ?>value="0">关闭验证</option>
                    <option <?php echo $conf['user_code'] == 1 ? 'selected ' : '' ?>value="1">图片验证</option>
                    <option <?php echo $conf['user_code'] == 2 ? 'selected ' : '' ?>value="2">邮箱验证</option>
                    </select>
                    </div>
                    </div>
                    
                  </div>
                  <div class="layui-tab-item">
                  
                   <div class="layui-form-item layui-form-text">
                   <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">注册赠送余额</label>
                   <div class="layui-input-block">
                   <input type="text" placeholder="例如：10" name="set_user_rmb" value="<?php echo $conf['set_user_rmb']; ?>" class="layui-input">
                   </div>
                   </div>
                   
                   <div class="layui-form-item layui-form-text">
                   <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">最低充值余额</label>
                   <div class="layui-input-block">
                   <input type="text" placeholder="例如：1" name="set_user_rmbs" value="<?php echo $conf['set_user_rmbs']; ?>" class="layui-input">
                   </div>
                   </div>
                   
                   <div class="layui-form-item layui-form-text">
                   <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">至尊会员价格</label>
                   <div class="layui-input-block">
                   <input type="text" placeholder="例如：10" name="set_user_power1" value="<?php echo $conf['set_user_power1']; ?>" class="layui-input">
                   </div>
                   </div>
                    
                   <div class="layui-form-item layui-form-text">
                   <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">平台管理价格</label>
                   <div class="layui-input-block">
                   <input type="text" placeholder="例如：30" name="set_user_power2" value="<?php echo $conf['set_user_power2']; ?>" class="layui-input">
                   </div>
                   </div>
                    
                  </div>
              <hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">                  
             <div class="layui-col-md2">
             <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<script type="text/javascript">
layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var laydate = layui.laydate;
    var admin = layui.admin;
    var notice = layui.notice;
    laydate.render({
        elem: '#updatetime'
    });
    form.on('select(mail_cloud)', function(data){ 
        if(data.value == '0'){
            $("#frame_set1").show(500);
            $("#frame_set2").hide(500);
        }else{
            $("#frame_set1").hide(500);
            $("#frame_set2").show(500);
        }
    });
    form.on('submit(noticeBtn)', function (data) {
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.post('ajax.php?act=set', data.field, function (data) {
            layer.close(ii);
            notice.destroy();
            admin.btnLoading('[lay-filter="noticeBtn"]', false);
            if(data.code == 0){
                notice.msg('设置保存成功！', {animateInside: true, icon: 1});
            } else {
                notice.msg(data.msg, {animateInside: true, icon: 2});
            }
        });
        return false;
    });
});
</script>
<?php
} else {
$title='用户列表';
require_once 'head.php';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_user WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个用户";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">用户列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">UID</option>
                      <option value="2">用户名</option>
                      <option value="3">QQ号</option>
                      <option value="4">注册IP</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加用户</a>                        
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="UserTable"></table>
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
		url : 'ajax/user_ajax.php?act=UserSetorder&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('该用户已解封UID:'+data.value, {icon: 1});
		},
		error:function(data){
			layer.msg('服务器错误，联系孜然QQ寻求帮助：2937978586');
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/user_ajax.php?act=UserSetorder&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('该用户已封禁UID:'+data.value, {icon: 1});
		},
		error:function(data){
			layer.msg('服务器错误，联系孜然QQ寻求帮助：2937978586');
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
            elem: '#UserTable',
            url: 'ajax/user_ajax.php?act=UserList',
            text: {none: '未查询到相关的用户ʕ ᵔᴥᵔ ʔ'},
            toolbar: ['<p>',
            '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-normal icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
            '<button type="button" class="layui-btn layui-btn-sm layui-btn-primary" style="background-color: #eeeeee;" onclick="Refreshform()"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
            '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {type: 'checkbox'},
                {field: 'uid', title: 'UID', minWidth:70 , sort: true},
                {title: '头像', sort: true, templet: function(zr) {
                return '<img lay-tips="用户头像" lay-direction="1" lay-bg="#4facfe" src="//q4.qlogo.cn/headimg_dl?dst_uin='+zr.qq+'&spec=100" style="border-radius: 50%;width:26px;height:26px;margin-right:2px;vertical-align:middle;">';
                }, align: 'center', width: 90, unresize: true
                },
                {field: 'user', title: '用户名', minWidth:120 , sort: true},
                {field: 'rmb', title: '余额', minWidth:110 , sort: true},
                {field: 'power', title: '权限', minWidth:105 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'LogTime', title: '最近登录', minWidth:160 , sort: true},
                {field: 'RegTime', title: '注册时间', minWidth:160 , sort: true},
                {title: '快捷操作', minWidth:125, sort: true, templet: function(zr) {
                return '<button class="layui-btn layui-btn-normal layui-btn-xs icon-btn" data-dropdown="#dropdownExp'+zr.uid+'"><i class="layui-icon layui-icon-triangle-d"></i>&nbsp;<font size=2>展开操作</font></button><ul class="dropdown-menu-nav dropdown-bottom-left layui-hide" id="dropdownExp'+zr.uid+'"><div class="dropdown-anchor"></div><li class="title">操作</li><li><a onclick="editcx('+zr.uid+')" style="color:#007aff"><i class="layui-icon layui-icon-edit"></i>编辑用户</a></li><li><a href="javascript:czpwd('+zr.uid+');" style="color:#007aff"><i class="layui-icon layui-icon-password"></i>重置密码</a></li><li><a ew-href="http://wpa.qq.com/msgrd?v=3&uin='+zr.qq+'&site=qq&menu=yes" style="color:#007aff"><i class="layui-icon layui-icon-login-qq"></i>联系用户</a></li><hr><li><a href="javascript:del('+zr.uid+')" lay-filter="del'+zr.uid+'" style="color:red"><i class="layui-icon layui-icon-delete"></i>删除用户</span></a></li></ul>';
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
</script>
<script type="text/javascript">
layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var tagsInput = layui.tagsInput;
    var admin = layui.admin;
    var notice = layui.notice;
//编辑弹窗
window.editcx = function(uid){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'编辑用户 - ID:'+uid,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=user&id='+uid
}); 
}
//添加弹窗
window.add = function(uid){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加站点用户',
  area:['95%','95%'],
  content: 'user_list.php?id=add'
}); 
}
    form.on('submit(search)', function (data) {
        var kw=$("input[name='kw']").val();
        window.location.href = 'user_list.php?kw='+kw;
    });
    //UID复制
    $('#fzuid').click(function () {
        notice.destroy();
        var clipboard = new Clipboard('#fzuid');
        clipboard.on('success', function (e) {
            notice.msg('复制用户UID成功', {animateInside: true, icon: 1});
        });
        clipboard.on('error', function (e) {
            notice.msg('复制用户UID失败，请长按链接后手动复制', {animateInside: true, icon: 2});
        });
    });
});
//重置密码
function czpwd(uid) {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要将此用户的密码重置为123456吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/user_ajax.php?act=Cz_Pwd&uid='+uid,
                dataType : 'json',
                success : function(data) {
                    layer.close(ii);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('服务器错误', {animateInside: true, icon: 2});
                    return false;
                }
            });
        }, function(){
            parent.layer.close(confirmobj);
        });
    });
}
//删除用户
function del(uid) {
    layui.use(['form', 'element','layer','dropdown','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        var confirmobj = parent.layui.admin.confirm('你确实要删除此用户吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/user_ajax.php?act=del&uid='+uid,
                dataType : 'json',
                success : function(data) {
                    layer.close(ii);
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
                    notice.msg('服务器错误', {animateInside: true, icon: 2});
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