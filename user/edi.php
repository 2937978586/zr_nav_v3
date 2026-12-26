<?php
/*
 * @Author : 孜然
 * @Url : zrv7.com
 * @Date : 2021-11-27 11:20
 * @Project : 孜然导航系统
 * @Qq : 2937978586
 */
$edi=isset($_GET['edi'])?$_GET['edi']:null;
?>
<?php
if($edi=='common'){
$title='中枢无法修改';
require_once 'head.php';
?>
爬爬爬
<?php
}elseif($edi=='site'){
$title='站点修改';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM mudao_site WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此站点信息，请检查写法或者个人的使用原因",true);
if ($userrow['power']==0 or $userrow['power']==1) {
$no='disabled';
} else {
$no='';
}
?>
   <div class="layui-fluid">
       <div class="layui-card">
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
                <label class="layui-form-label">站点链接</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="url" id="url" value="<?php echo $row['url']?>" placeholder="请输入站点链接[必填]">
                <a id="tdk" lay-filter="tdk" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-unlink">
                </i>
                </a>
                </div>
            </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" id="title" value="<?php echo $row['title']?>" placeholder="请输入站点标题[必填]" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入站点关键词[必填，每个词用逗号隔开]" name="keywords" id="keywords" value="<?php echo $row['keywords']?>" class="layui-input">
                    </div>
                    </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" id="description" placeholder="请输入站点描述[必填]"><?php echo $row['description']?></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站长QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="icp" id="icp" placeholder="请输备案号[非必填]" value="<?php echo $row['icp']?>" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站长QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="qq" placeholder="请输入站长QQ[非必填，11位数字]" value="<?php echo $row['qq']?>" class="layui-input" />
			    	</span>                    
                    </div>
                </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">所属分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid" default="<?php echo $row['sortid'];?>" <?php echo $no;?>>
<?php
$ZR=$DB->query("SELECT * FROM mudao_sort_site order by id asc");
while($res = $DB->fetch($ZR))
{
if ($res['id']==$row['sortid']) {
$selected='selected';
} else {
$selected='';
}
?>
<option value="<?php echo $res['id'];?>" <?php echo $selected;?>><?php echo $res['sortname'];?></option>
<?php } ?>
                    </select>
                    </div>
                    </div>
                  </div>
                  <div class="layui-tab-item">
                <div class="layui-form-item">
                    <label class="layui-form-label">日浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="day" value="<?php echo $row['day']?>" placeholder="日浏览-不能小于0" class="layui-input" <?php echo $no;?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">月浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="moon" value="<?php echo $row['moon']?>" placeholder="月浏览-不能小于0" class="layui-input" <?php echo $no;?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="<?php echo $row['view']?>" placeholder="总浏览-不能小于0" class="layui-input" <?php echo $no;?>/>
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" value="<?php echo $row['love']?>" placeholder="点赞量-不能小于0" class="layui-input" <?php echo $no;?>/>
			    	</span>                    
                    </div>
                </div>
                
           <div class="layui-form-item" pane>
           <label class="layui-form-label">站点状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">用户</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="user">
                    <option value="<?php echo $row['user'];?>"><?php echo $row['user'];?></option>
                    </select>
                    </div>
                    </div>  
                  </div>
                  
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑站点&emsp;</button>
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
        var sortid = $("select[name='sortid']").val();        
        var kuai = $("select[name='kuai']").val();        
        var tui = $("select[name='tui']").val();  
        var day = $("input[name='day']").val();                      
        var moon = $("input[name='moon']").val();                      
        var view = $("input[name='view']").val();                      
        var love = $("input[name='love']").val();
        var type = $("input[name='type']:checked").val();
        var user = $("select[name='user']").val();  
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=edi&id=<?php echo $id;?>",
            data : {url:url,title:title,keywords:keywords,description:description,icp:icp,qq:qq,sortid:sortid,kuai:kuai,tui:tui,day:day,moon:moon,view:view,love:love,type:type,user:user},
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
    //孜然网址导航系统原创TDK获取写法，借鉴请留版权！
    //更新于孜然导航系统V2.8版本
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
}elseif($edi=='post'){
$title='编辑文章';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM mudao_post WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
 <div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
 
                <div class="layui-form-item">
                    <label class="layui-form-label">封面</label>
                    <div class="layui-input-block">
                    <input type="text" name="img" placeholder="非必填" value="<?php echo $row['img']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                                                                                                                                      
                                                                                                                                                                                                                                                                                                                                              
                <div class="layui-form-item">
                    <label class="layui-form-label">文章标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入您的文章标题[必填]" value="<?php echo $row['title']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="关键字词请用逗号隔开，一般3-8个为佳[必填]" name="keywords" value="<?php echo $row['keywords']?>" class="layui-input">
                    </div>
                    </div>

                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入文章描述必填]"><?php echo $row['description']?></textarea>
                    </div>
                </div>  
                                                                                                                                                                                                                                                                                                                                                                       
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid">
<?php
$ZR=$DB->query("SELECT * FROM mudao_sort_post order by id asc");
while($res = $DB->fetch($ZR))
{
if ($res['id']==$row['sortid']) {
$selected='selected';
} else {
$selected='';
}
?>
<option value="<?php echo $res['id'];?>" <?php echo $selected;?>><?php echo $res['sortname'];?></option>
<?php } ?>
                    </select>
                    </div>
                    </div>
                    
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章内容</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="content" placeholder="请输入文章内容[不限字数]"><?php echo $row['content']?></textarea>
                    </div>
                </div>  

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">是否推荐</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="tui">
                    <option <?php echo $row['tui'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['tui'] == 1 ? 'selected ' : '' ?> value="1">是</option>                                        
                    </select>
                    </div>
                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;修改文章&emsp;</button>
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
        var img = $("input[name='img']").val();    
        var title = $("input[name='title']").val();
        var keywords = $("input[name='keywords']").val(); 
        var description = $("textarea[name='description']").val();         
        var sortid = $("select[name='sortid']").val();        
        var content = $("textarea[name='content']").val(); 
        var tui = $("select[name='tui']").val();                                      
        admin.btnLoading('[lay-filter="noticeBtn"]',' 发布中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/post_ajax.php?act=edi&id=<?php echo $id;?>",
            data : {img:img,title:title,keywords:keywords,description:description,sortid:sortid,content:content,tui:tui},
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
                notice.msg('代码错误，', {animateInside: true, icon: 2});
                return false;
            }
        });
        return false;
    });
});
</script>
<?php
}elseif($edi=='link'){
$title='编辑友链';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM mudao_link WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此友链信息，请检查写法或者个人的使用原因",true);
if ($userrow['power']==0 or $userrow['power']==1) {
$no='disabled';
} else {
$no='';
}
?>
   <div class="layui-fluid">
       <div class="layui-card">
            <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">基础配置</li>
                  <li>详细配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="lid" placeholder="请输入分类的排序" class="layui-input"  value="<?php echo $row['lid']?>" <?php echo $no;?>/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">友链名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" placeholder="请输入交换的网站友链的名称" class="layui-input"  value="<?php echo $row['name']?>"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">友链链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="请输入您的友链链接[必填]" class="layui-input"  value="<?php echo $row['url']?>"/>
                    </div>
                </div>
                  </div>
                  <div class="layui-tab-item">
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">申请原因</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="content" placeholder="请输入分类的描述[必填]" required><?php echo $row['content']?></textarea>
                    </div>
                </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">建站年龄</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="day">
                    <option <?php echo $row['day'] == 1 ? 'selected ' : '' ?> value="1">小于一年</option>
                    <option <?php echo $row['day'] == 2 ? 'selected ' : '' ?> value="2">三年之内</option>
                    <option <?php echo $row['day'] == 3 ? 'selected ' : '' ?> value="3">大于三年</option>
                    </select>
                    </div>
                    </div>                
           <div class="layui-form-item" pane>
           <label class="layui-form-label">站点状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?> <?php echo $no;?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?> <?php echo $no;?>>
           </div>
           </div>
                  </div>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑友链&emsp;</button>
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
        var lid = $("input[name='lid']").val();
        var name = $("input[name='name']").val();
        var url = $("input[name='url']").val();
        var content = $("textarea[name='content']").val();
        var day = $("select[name='day']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/link_ajax.php?act=edi&id=<?php echo $id;?>",
            data : {lid:lid,name:name,url:url,content:content,day:day,type:type},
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
<?php } ?>