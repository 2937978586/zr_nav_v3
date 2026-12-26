<?php
$edi=isset($_GET['edi'])?$_GET['edi']:null;
?>
<?php
//总闸
if($id=='ZRNB'){
require_once 'head.php';
?>
请用下面的语句
<?php
}elseif($edi=='check_ad'){
$title='审核广告';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_check_ad WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此待审友链信息，请检查写法或者个人的使用原因",true);
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">审核广告</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
                <div class="layui-form-item">
                    <label class="layui-form-label">广告标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入广告的标题" value="<?php echo $row['title']?>" class="layui-input" />
                    </div>
                </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing" lay-filter="leixing">
                    <option <?php echo $row['leixing'] == 1 ? 'selected ' : '' ?> value="1">文字广告</option>
                    <option <?php echo $row['leixing'] == 2 ? 'selected ' : '' ?> value="2">图片广告</option>
                    </select>
                    </div>
                    </div>
                    
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" value="<?php echo $row['url']?>" placeholder="请输入广告跳转的链接" class="layui-input" />
                    </div>
                </div>
                
            <?php
            if ($row['leixing']==2) {
            ?>
           <div class="layui-form-item">
                <label class="layui-form-label">封面地址</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="填写图片URL，没有请留空" value="<?php echo $row['img']?>" style="padding-right: 80px;">    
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
                    <label class="layui-form-label">广告位置</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="weizhi">
                    <option <?php echo $row['weizhi'] == 1 ? 'selected ' : '' ?> value="1">网站首页</option>
                    <option <?php echo $row['weizhi'] == 2 ? 'selected ' : '' ?> value="2">申请收录</option>
                    <option <?php echo $row['weizhi'] == 3 ? 'selected ' : '' ?> value="3">搜索结果</option>
                    <option <?php echo $row['weizhi'] == 4 ? 'selected ' : '' ?> value="4">站点详细</option>
                    <option <?php echo $row['weizhi'] == 5 ? 'selected ' : '' ?> value="5">站点分类</option>
                    <option <?php echo $row['weizhi'] == 6 ? 'selected ' : '' ?> value="6">文章详细</option>
                    <option <?php echo $row['weizhi'] == 7 ? 'selected ' : '' ?> value="7">文章分类</option>
                    </select>
                    </div>
                    </div>
                    <?php } ?>
                    
           <div class="layui-form-item" pane>
           <label class="layui-form-label">广告状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
                  
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;审核广告&emsp;</button>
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
		url: "ajax.php?act=collect_post_img",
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
    form.on('submit(noticeBtn)', function (data) {
        var title = $("input[name='title']").val();         
        var leixing = $("select[name='leixing']").val();        
        var url = $("input[name='url']").val();        
        var img = $("input[name='img']").val();        
        var weizhi = $("select[name='weizhi']").val();        
        var timetype= $("select[name='timetype']").val();        
        var zdy = $("input[name='zdy']").val();  
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 审核中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=ok&id=<?php echo $id;?>",
            data : {title:title,leixing:leixing,url:url,img:img,weizhi:weizhi,timetype:timetype,zdy:zdy,type:type},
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
}elseif($edi=='ad'){
$title='编辑广告';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_ad WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此友链信息，请检查写法或者个人的使用原因",true);
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">编辑广告</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
                <div class="layui-form-item">
                    <label class="layui-form-label">广告标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入广告的标题" value="<?php echo $row['title']?>" class="layui-input" />
                    </div>
                </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing" lay-filter="leixing">
                    <option <?php echo $row['leixing'] == 1 ? 'selected ' : '' ?> value="1">文字广告</option>
                    <option <?php echo $row['leixing'] == 2 ? 'selected ' : '' ?> value="2">图片广告</option>
                    </select>
                    </div>
                    </div>
                    
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" value="<?php echo $row['url']?>" placeholder="请输入广告跳转的链接" class="layui-input" />
                    </div>
                </div>
                
                <div id="img" style="display:none">
           <div class="layui-form-item">
                <label class="layui-form-label">封面地址</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="填写图片URL，没有请留空" value="<?php echo $row['img']?>" style="padding-right: 80px;">    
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
                    <label class="layui-form-label">广告位置</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="weizhi">
                    <option <?php echo $row['weizhi'] == 1 ? 'selected ' : '' ?> value="1">网站首页</option>
                    <option <?php echo $row['weizhi'] == 2 ? 'selected ' : '' ?> value="2">申请收录</option>
                    <option <?php echo $row['weizhi'] == 3 ? 'selected ' : '' ?> value="3">搜索结果</option>
                    <option <?php echo $row['weizhi'] == 4 ? 'selected ' : '' ?> value="4">站点详细</option>
                    <option <?php echo $row['weizhi'] == 5 ? 'selected ' : '' ?> value="5">站点分类</option>
                    <option <?php echo $row['weizhi'] == 6 ? 'selected ' : '' ?> value="6">文章详细</option>
                    <option <?php echo $row['weizhi'] == 7 ? 'selected ' : '' ?> value="7">文章分类</option>
                    </select>
                    </div>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">到期时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="timetype" lay-filter="time">
                    <option <?php echo $row['timetype'] == 1 ? 'selected ' : '' ?> value="1">一月</option>
                    <option <?php echo $row['timetype'] == 2 ? 'selected ' : '' ?> value="2">永久</option>
                    <option <?php echo $row['timetype'] == 3 ? 'selected ' : '' ?> value="3">自定义</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="zdy" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">自定义时间</label>
                   <div class="layui-input-block">
                   <input type="text" name="zdy" id="test" placeholder="填写到期时间" value="<?php echo $row['time']?>" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
                   </div>
                    
           <div class="layui-form-item" pane>
           <label class="layui-form-label">广告状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
                  
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑广告&emsp;</button>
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
		url: "ajax.php?act=collect_post_img",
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
    form.on('submit(noticeBtn)', function (data) {
        var title = $("input[name='title']").val();         
        var leixing = $("select[name='leixing']").val();        
        var url = $("input[name='url']").val();        
        var img = $("input[name='img']").val();        
        var weizhi = $("select[name='weizhi']").val();        
        var timetype= $("select[name='timetype']").val();        
        var zdy = $("input[name='zdy']").val();  
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=edi&id=<?php echo $id;?>",
            data : {title:title,leixing:leixing,url:url,img:img,weizhi:weizhi,timetype:timetype,zdy:zdy,type:type},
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
         form.on('select(leixing)', function(data){
            if(data.value == 2){
		        $("#img").css("display","inherit");
         	}else{
		        $("#img").css("display","none");
	        }
        });
         form.on('select(time)', function(data){
            if(data.value == 3){
		        $("#zdy").css("display","inherit");
         	}else{
		        $("#zdy").css("display","none");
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
            elem: '#test',
            mark: {
            '2022-10-29': '16岁'
            ,'2023-10-29': '17岁'
            ,'2024-10-29': '成年'
            ,'2025-10-29': '19岁'
            ,'2026-10-29': '20岁'
            ,'2027-10-29': '21岁'
            ,'2028-10-29': '22岁'
            ,'2029-10-29': '23岁'
            ,'2030-10-29': '24岁'
            ,'2031-10-29': '25岁'
            ,'2032-10-29': '26岁'
            ,'2033-10-29': '27岁'
            ,'2034-10-29': '28岁'
            ,'2035-10-29': '29岁'
            ,'2036-10-29': '奔30'
            ,'2037-10-29': '31岁'
            ,'2038-10-29': '32岁'
            ,'2039-10-29': '33岁'
            ,'2040-10-29': '34岁'
            ,'2041-10-29': '35岁'
            ,'2042-10-29': '36岁'
            ,'2043-10-29': '37岁'
            ,'2044-10-29': '38岁'
            ,'2045-10-29': '39岁'
            ,'2046-10-29': '40岁'
            ,'2047-10-29': '41岁'
            ,'2048-10-29': '42岁'
            ,'2049-10-29': '43岁'
            ,'2050-10-29': '44岁'
            ,'2051-10-29': '45岁'
            ,'2052-10-29': '46岁'
            ,'2053-10-29': '47岁'
            ,'2054-10-29': '48岁'
            ,'2055-10-29': '49岁'
            ,'2056-10-29': '50岁'
            ,'2057-10-29': '51岁'
            ,'2058-10-29': '52岁'
            ,'2059-10-29': '53岁'
            ,'2060-10-29': '54岁'
            ,'2061-10-29': '55岁'
            ,'2062-10-29': '56岁'
            ,'2063-10-29': '57岁'
            ,'2064-10-29': '58岁'
            ,'2065-10-29': '59岁'
            ,'2066-10-29': '60岁'
            ,'2067-10-29': '61岁'
            ,'2068-10-29': '62岁'
            ,'2069-10-29': '63岁'
            ,'2070-10-29': '64岁'
            ,'2071-10-29': '65岁'
            ,'2072-10-29': '66岁'
            ,'2073-10-29': '67岁'
            ,'2074-10-29': '68岁'
            ,'2075-10-29': '69岁'
            ,'2076-10-29': '70岁'
            ,'2077-10-29': '71岁'
            ,'2078-10-29': '72岁'
            ,'2079-10-29': '73岁'
            ,'2080-10-29': '74岁'
            ,'2081-10-29': '75岁'
            ,'2082-10-29': '76岁'
            ,'2083-10-29': '77岁'
            ,'2084-10-29': '78岁'
            ,'2085-10-29': '79岁'
            ,'2086-10-29': '80岁'
            ,'2087-10-29': '81岁'
            ,'2088-10-29': '82岁'
            ,'2089-10-29': '83岁'
            ,'2090-10-29': '84岁'
            ,'2091-10-29': '85岁'
            ,'2092-10-29': '86岁'
            ,'2093-10-29': '87岁'
            ,'2094-10-29': '88岁'
            ,'2095-10-29': '89岁'
            ,'2096-10-29': '90岁'
            ,'2097-10-29': '91岁'
            ,'2098-10-29': '92岁'
            ,'2099-10-29': '93岁'
            ,'2100-10-29': '94岁' //世纪老人,哈哈哈
            ,'2101-10-29': '95岁'
            ,'2102-10-29': '96岁'
            ,'2103-10-29': '97岁'
            ,'2104-10-29': '98岁'
            ,'2105-10-29': '99岁'
            ,'2106-10-29': '100岁' //早已看淡生死
            ,'0-1-01': '孜然' //每年1月01日            
            ,'0-9-18': '导航网' //每年10月28日
            ,'0-11-27': '卡密站' //每年11月27日
            ,'0-9-05': '玩网日' //每年9月05日
            },
            type: 'datetime',
            trigger: 'click'
        });
});
</script>
<?php
}elseif($edi=='mingdan'){
$title='编辑明单';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_mingdan WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此名单信息，请检查写法或者个人的使用原因",true);
?>
 <div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
            <blockquote class="layui-elem-quote">
		    温馨提示：白名单不被系统拦截，黑名单会被拦截并且限制功能
		    <br />
		    可以在运行日志内获取不喜欢的人的IP，或者异常IP                        
            </blockquote> 
                                                                                                                                                                                                                                                                                                                                              
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">名单类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="type">
                    <option <?php echo $row['type'] == 1 ? 'selected ' : '' ?> value="1">黑名单</option>
                    <option <?php echo $row['type'] == 0 ? 'selected ' : '' ?> value="0">白名单</option>
                    </select>
                    </div>
                    </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">IP地址</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请查清楚IP地址[勿添管理员IP，否则系统错误]" name="ip" value="<?php echo $row['ip']?>" class="layui-input">
                    </div>
                    </div>

                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">名单描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="content" placeholder="对此IP的描述"><?php echo $row['content']?></textarea>
                    </div>
                </div>  
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑名单&emsp;</button>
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
        var type = $("select[name='type']").val();        
        var ip = $("input[name='ip']").val();            
        var content = $("textarea[name='content']").val(); 
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/md_ajax.php?act=edi&id=<?php echo $id;?>",
            data : {type:type,ip:ip,content:content},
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
}elseif($edi=='collect_rule'){
$title='编辑采集规则';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_collect_rule WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此友链信息，请检查写法或者个人的使用原因",true);
?>
 <div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                            
                <div class="layui-form-item">
                    <label class="layui-form-label">规则名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" placeholder="请输入规则名称" value="<?php echo $row['name']?>" class="layui-input" />
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">文章链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="请输入规则链接[带http]" value="<?php echo $row['url']?>" class="layui-input" />
                    </div>
                </div>
 
                	<div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">文章标题正则</label>
	                    <div class="layui-input-block">
                      	<textarea name="title" class="layui-textarea"><?php echo $row['title']?></textarea>
	                    </div>
	                </div>
                  </div>
                  
                  <div class="layui-col-xs6 layui-col-sm6 layui-col-md6">
                     <div class="layui-form-item layui-form-text">
	                    <label class="layui-form-label">文章内容正则</label>
	                    <div class="layui-input-block">
                      	<textarea name="content" class="layui-textarea"><?php echo $row['content']?></textarea>
	                    </div>
	                </div>
                  </div>
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="type">
                    <option <?php echo $row['type'] == 1 ? 'selected ' : '' ?> value="1">显示</option>
                    <option <?php echo $row['type'] == 0 ? 'selected ' : '' ?> value="0">隐藏</option>                                                            
                    </select>
                    </div>
                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑规则&emsp;</button>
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
                
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/collect_ajax.php?act=rule_edi&id=<?php echo $id;?>",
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
$row=$DB->get_row("SELECT * FROM zrdao_link WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此友链信息，请检查写法或者个人的使用原因",true);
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
                    <input type="text" name="lid" placeholder="请输入分类的排序" class="layui-input"  value="<?php echo $row['lid']?>"/>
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
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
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
<?php
}elseif($edi=='apply_link'){
$title='编辑待审友链';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_check_link WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">申请友链</div>    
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
                    <input type="text" name="lid" placeholder="请输入分类的排序" class="layui-input"  value="<?php echo $row['lid']?>"/>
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
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;审核友链&emsp;</button>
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
        var user = $("select[name='user']").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 执行中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/link_ajax.php?act=ok&id=<?php echo $id;?>",
            data : {lid:lid,name:name,url:url,content:content,day:day,type:type,user:user},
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
}elseif($edi=='post'){
$title='编辑文章';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_post WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此文章信息，请检查写法或者个人的使用原因",true);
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
                
                <div>
                <textarea name="content" id="content"><?php echo $row['content']?></textarea>
                </div>
                <br />
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid" default="<?php echo $row['sortid'];?>">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_post order by id asc");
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
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" placeholder="必填[默认为0]" value="<?php echo $row['view']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" placeholder="必填[默认为0]" value="<?php echo $row['love']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

           <div class="layui-form-item">
                <label class="layui-form-label">文章封面</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="http(s)://" value="<?php echo $row['img']?>" style="padding-right: 80px;">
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
                    <option <?php echo $row['tui'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['tui'] == 1 ? 'selected ' : '' ?> value="1">是</option>                                        
                    </select>
                    </div>
                    </div>
                    
           <div class="layui-form-item" pane>
           <label class="layui-form-label">文章状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
                 
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">
              <div class="layui-col-md2">
              <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑文章&emsp;</button>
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
            url: "ajax/post_ajax.php?act=edi&id=<?php echo $id;?>",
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
}elseif($edi=='post_sort'){
$title='编辑文章分类';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_sort_post WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="sid" placeholder="请输入分类的排序" value="<?php echo $row['sid']?>" class="layui-input" />
                    </div>
                </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="sortname" placeholder="请输入分类的标题（名称）" value="<?php echo $row['sortname']?>" class="layui-input" />
                    </div>
                </div>
                            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入分类的关键词" name="keywords" value="<?php echo $row['keywords']?>" class="layui-input">
                    </div>
                    </div>
                    
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">分类描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入分类的描述[必填]"><?php echo $row['description']?></textarea>
                    </div>
                </div>

          <div class="layui-form-item">
                <label class="layui-form-label">分类图标</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="icon" id="icon" placeholder="请填写程序图标" value="<?php echo $row['icon']?>" style="padding-right: 90px;">
                <a onclick="iconPopup(this)" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-search">
                </i>
                </a>
                </div>
            </div>
            
           <div class="layui-form-item" pane>
           <label class="layui-form-label">分类状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
                                                                                                                                                                                                                                                                                                                                                                
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑分类&emsp;</button>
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
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/post_ajax.php?act=sort_edi&id=<?php echo $id;?>",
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
                notice.msg('代码错误，', {animateInside: true, icon: 2});
                return false;
            }
        });
        return false;
    });
});
</script>
<?php
}elseif($edi=='site'){
$title='编辑站点';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_site WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
   <div class="layui-fluid">
       <div class="layui-card">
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
                    <label class="layui-form-label">备案号</label>
                    <div class="layui-input-block">
                    <input type="text" name="icp" id="icp" placeholder="请输入站点备案号[非必填]" value="<?php echo $row['icp']?>" class="layui-input" />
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
                    <select class="layui-input" name="sortid" default="<?php echo $row['sortid'];?>">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_site order by id asc");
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
                    <input type="text" name="day" value="<?php echo $row['day']?>" placeholder="日浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">月浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="moon" value="<?php echo $row['moon']?>" placeholder="月浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="<?php echo $row['view']?>" placeholder="总浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" value="<?php echo $row['love']?>" placeholder="点赞量-不能小于0" class="layui-input" />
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
                  </div>
                  <div class="layui-tab-item">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点快审</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="kuai" lay-filter="kuai">
                    <option <?php echo $row['kuai'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['kuai'] == 1 ? 'selected ' : '' ?> value="1">是</option>
                    </select>
                    </div>
                    </div>
                    
                    <div id="Kuai" style="display:
                    <?php 
                    if ($row['kuai']==1) {
                    echo 'inherit';
                    } else {
                    echo 'none';
                    }
                    ?>
                    ">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">快审时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="KuaiTimeType" lay-filter="kuai_time">
                    <option <?php echo $row['KuaiTimeType'] == 1 ? 'selected ' : '' ?> value="1">月费</option>
                    <option <?php echo $row['KuaiTimeType'] == 2 ? 'selected ' : '' ?> value="2">永久</option>
                    <option <?php echo $row['KuaiTimeType'] == 3 ? 'selected ' : '' ?> value="3">自定义</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="kuai_moon" style="display:
                   <?php 
                   if ($row['KuaiTimeType']==1) {
                   echo 'inherit';
                   } else {
                   echo 'none';
                   }
                   ?>
                   ">
                   <div class="layui-form-item">
                   <label class="layui-form-label">快审续费数</label>
                   <div class="layui-input-block">
                   <input type="text" name="kuai_quantity" placeholder="填写续费月份的次数" value="1" class="layui-input"/>
                   </div>
                   </div>
                   </div>
                   
                    <div id="kuai_zdy" style="display:
                    <?php 
                    if ($row['KuaiTimeType']==3) {
                    echo 'inherit';
                    } else {
                    echo 'none';
                    }
                    ?>
                    ">
                   <div class="layui-form-item">
                   <label class="layui-form-label">快审自定义</label>
                   <div class="layui-input-block">
                   <input type="text" name="kuai_zdy" id="kuai_test" placeholder="填写到期时间" value="<?php echo $row['KuaiEdiTime']?>" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
                   </div>
                   </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点置顶</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="tui" lay-filter="tui">
                    <option <?php echo $row['tui'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['tui'] == 1 ? 'selected ' : '' ?> value="1">是</option>
                    </select>
                    </div>
                    </div>
                    
                    <div id="Tui" style="display:
                    <?php 
                    if ($row['tui']==1) {
                    echo 'inherit';
                    } else {
                    echo 'none';
                    }
                    ?>
                    ">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">置顶时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="TuiTimeType" lay-filter="tui_time">
                    <option <?php echo $row['TuiTimeType'] == 1 ? 'selected ' : '' ?> value="1">月费</option>
                    <option <?php echo $row['TuiTimeType'] == 2 ? 'selected ' : '' ?> value="2">永久</option>
                    <option <?php echo $row['TuiTimeType'] == 3 ? 'selected ' : '' ?> value="3">自定义</option>
                    </select>
                    </div>
                    </div>
                    
                   <div id="tui_moon" style="display:
                   <?php 
                   if ($row['TuiTimeType']==1) {
                   echo 'inherit';
                   } else {
                   echo 'none';
                   }
                   ?>
                   ">
                   <div class="layui-form-item">
                   <label class="layui-form-label">置顶续费数</label>
                   <div class="layui-input-block">
                   <input type="text" name="tui_quantity" placeholder="填写续费月份的次数" value="1" class="layui-input"/>
                   </div>
                   </div>
                   </div>
                   
                    <div id="tui_zdy" style="display:
                    <?php 
                    if ($row['TuiTimeType']==3) {
                    echo 'inherit';
                    } else {
                    echo 'none';
                    }
                    ?>
                    ">
                   <div class="layui-form-item">
                   <label class="layui-form-label">置顶自定义</label>
                   <div class="layui-input-block">
                   <input type="text" name="tui_zdy" id="tui_test" placeholder="填写到期时间" value="<?php echo $row['TuiEdiTime']?>" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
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
            url: "ajax/site_ajax.php?act=edi&id=<?php echo $id;?>",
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
            '2022-10-29': '16岁'
            ,'2023-10-29': '17岁'
            ,'2024-10-29': '成年'
            ,'2025-10-29': '19岁'
            ,'2026-10-29': '20岁'
            ,'2027-10-29': '21岁'
            ,'2028-10-29': '22岁'
            ,'2029-10-29': '23岁'
            ,'2030-10-29': '24岁'
            ,'2031-10-29': '25岁'
            ,'2032-10-29': '26岁'
            ,'2033-10-29': '27岁'
            ,'2034-10-29': '28岁'
            ,'2035-10-29': '29岁'
            ,'2036-10-29': '奔30'
            ,'2037-10-29': '31岁'
            ,'2038-10-29': '32岁'
            ,'2039-10-29': '33岁'
            ,'2040-10-29': '34岁'
            ,'2041-10-29': '35岁'
            ,'2042-10-29': '36岁'
            ,'2043-10-29': '37岁'
            ,'2044-10-29': '38岁'
            ,'2045-10-29': '39岁'
            ,'2046-10-29': '40岁'
            ,'2047-10-29': '41岁'
            ,'2048-10-29': '42岁'
            ,'2049-10-29': '43岁'
            ,'2050-10-29': '44岁'
            ,'2051-10-29': '45岁'
            ,'2052-10-29': '46岁'
            ,'2053-10-29': '47岁'
            ,'2054-10-29': '48岁'
            ,'2055-10-29': '49岁'
            ,'2056-10-29': '50岁'
            ,'2057-10-29': '51岁'
            ,'2058-10-29': '52岁'
            ,'2059-10-29': '53岁'
            ,'2060-10-29': '54岁'
            ,'2061-10-29': '55岁'
            ,'2062-10-29': '56岁'
            ,'2063-10-29': '57岁'
            ,'2064-10-29': '58岁'
            ,'2065-10-29': '59岁'
            ,'2066-10-29': '60岁'
            ,'2067-10-29': '61岁'
            ,'2068-10-29': '62岁'
            ,'2069-10-29': '63岁'
            ,'2070-10-29': '64岁'
            ,'2071-10-29': '65岁'
            ,'2072-10-29': '66岁'
            ,'2073-10-29': '67岁'
            ,'2074-10-29': '68岁'
            ,'2075-10-29': '69岁'
            ,'2076-10-29': '70岁'
            ,'2077-10-29': '71岁'
            ,'2078-10-29': '72岁'
            ,'2079-10-29': '73岁'
            ,'2080-10-29': '74岁'
            ,'2081-10-29': '75岁'
            ,'2082-10-29': '76岁'
            ,'2083-10-29': '77岁'
            ,'2084-10-29': '78岁'
            ,'2085-10-29': '79岁'
            ,'2086-10-29': '80岁'
            ,'2087-10-29': '81岁'
            ,'2088-10-29': '82岁'
            ,'2089-10-29': '83岁'
            ,'2090-10-29': '84岁'
            ,'2091-10-29': '85岁'
            ,'2092-10-29': '86岁'
            ,'2093-10-29': '87岁'
            ,'2094-10-29': '88岁'
            ,'2095-10-29': '89岁'
            ,'2096-10-29': '90岁'
            ,'2097-10-29': '91岁'
            ,'2098-10-29': '92岁'
            ,'2099-10-29': '93岁'
            ,'2100-10-29': '94岁' //世纪老人,哈哈哈
            ,'2101-10-29': '95岁'
            ,'2102-10-29': '96岁'
            ,'2103-10-29': '97岁'
            ,'2104-10-29': '98岁'
            ,'2105-10-29': '99岁'
            ,'2106-10-29': '100岁' //早已看淡生死
            ,'0-1-01': '孜然' //每年1月01日            
            ,'0-9-18': '导航网' //每年10月28日
            ,'0-11-27': '卡密站' //每年11月27日
            ,'0-9-05': '玩网日' //每年9月05日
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
            '2022-10-29': '16岁'
            ,'2023-10-29': '17岁'
            ,'2024-10-29': '成年'
            ,'2025-10-29': '19岁'
            ,'2026-10-29': '20岁'
            ,'2027-10-29': '21岁'
            ,'2028-10-29': '22岁'
            ,'2029-10-29': '23岁'
            ,'2030-10-29': '24岁'
            ,'2031-10-29': '25岁'
            ,'2032-10-29': '26岁'
            ,'2033-10-29': '27岁'
            ,'2034-10-29': '28岁'
            ,'2035-10-29': '29岁'
            ,'2036-10-29': '奔30'
            ,'2037-10-29': '31岁'
            ,'2038-10-29': '32岁'
            ,'2039-10-29': '33岁'
            ,'2040-10-29': '34岁'
            ,'2041-10-29': '35岁'
            ,'2042-10-29': '36岁'
            ,'2043-10-29': '37岁'
            ,'2044-10-29': '38岁'
            ,'2045-10-29': '39岁'
            ,'2046-10-29': '40岁'
            ,'2047-10-29': '41岁'
            ,'2048-10-29': '42岁'
            ,'2049-10-29': '43岁'
            ,'2050-10-29': '44岁'
            ,'2051-10-29': '45岁'
            ,'2052-10-29': '46岁'
            ,'2053-10-29': '47岁'
            ,'2054-10-29': '48岁'
            ,'2055-10-29': '49岁'
            ,'2056-10-29': '50岁'
            ,'2057-10-29': '51岁'
            ,'2058-10-29': '52岁'
            ,'2059-10-29': '53岁'
            ,'2060-10-29': '54岁'
            ,'2061-10-29': '55岁'
            ,'2062-10-29': '56岁'
            ,'2063-10-29': '57岁'
            ,'2064-10-29': '58岁'
            ,'2065-10-29': '59岁'
            ,'2066-10-29': '60岁'
            ,'2067-10-29': '61岁'
            ,'2068-10-29': '62岁'
            ,'2069-10-29': '63岁'
            ,'2070-10-29': '64岁'
            ,'2071-10-29': '65岁'
            ,'2072-10-29': '66岁'
            ,'2073-10-29': '67岁'
            ,'2074-10-29': '68岁'
            ,'2075-10-29': '69岁'
            ,'2076-10-29': '70岁'
            ,'2077-10-29': '71岁'
            ,'2078-10-29': '72岁'
            ,'2079-10-29': '73岁'
            ,'2080-10-29': '74岁'
            ,'2081-10-29': '75岁'
            ,'2082-10-29': '76岁'
            ,'2083-10-29': '77岁'
            ,'2084-10-29': '78岁'
            ,'2085-10-29': '79岁'
            ,'2086-10-29': '80岁'
            ,'2087-10-29': '81岁'
            ,'2088-10-29': '82岁'
            ,'2089-10-29': '83岁'
            ,'2090-10-29': '84岁'
            ,'2091-10-29': '85岁'
            ,'2092-10-29': '86岁'
            ,'2093-10-29': '87岁'
            ,'2094-10-29': '88岁'
            ,'2095-10-29': '89岁'
            ,'2096-10-29': '90岁'
            ,'2097-10-29': '91岁'
            ,'2098-10-29': '92岁'
            ,'2099-10-29': '93岁'
            ,'2100-10-29': '94岁' //世纪老人,哈哈哈
            ,'2101-10-29': '95岁'
            ,'2102-10-29': '96岁'
            ,'2103-10-29': '97岁'
            ,'2104-10-29': '98岁'
            ,'2105-10-29': '99岁'
            ,'2106-10-29': '100岁' //早已看淡生死
            ,'0-1-01': '孜然' //每年1月01日            
            ,'0-9-18': '导航网' //每年10月28日
            ,'0-11-27': '卡密站' //每年11月27日
            ,'0-9-05': '玩网日' //每年9月05日
            },
            type: 'datetime',
            trigger: 'click'
        });
});
</script>
<?php
}elseif($edi=='site_sort'){
$title='编辑站点分类';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_sort_site WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="sid" placeholder="请输入分类的排序" value="<?php echo $row['sid']?>" class="layui-input" />
                    </div>
                </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="sortname" placeholder="请输入分类的标题（名称）" value="<?php echo $row['sortname']?>" class="layui-input" />
                    </div>
                </div>
                            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入分类的关键词" name="keywords" value="<?php echo $row['keywords']?>" class="layui-input">
                    </div>
                    </div>
                    
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">分类描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入分类的描述[必填]"><?php echo $row['description']?></textarea>
                    </div>
                </div>
                
          <div class="layui-form-item">
                <label class="layui-form-label">分类图标</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="icon" id="icon" placeholder="请填写程序图标" value="<?php echo $row['icon']?>" style="padding-right: 90px;">
                <a onclick="iconPopup(this)" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-search">
                </i>
                </a>
                </div>
            </div>
            
           <div class="layui-form-item" pane>
           <label class="layui-form-label">分类状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
           
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑分类&emsp;</button>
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
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=sort_edi&id=<?php echo $id;?>",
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
                notice.msg('代码错误，', {animateInside: true, icon: 2});
                return false;
            }
        });
        return false;
    });
});
</script>
<?php
}elseif($edi=='nav'){
$title='编辑导航';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_nav WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
            
                <div class="layui-form-item">
                    <label class="layui-form-label">序号</label>
                    <div class="layui-input-block">
                    <input type="text" name="nid" placeholder="请输入系统导航的排序" class="layui-input"  value="<?php echo $row['nid']?>" />
                    </div>
                </div>
            
                <div class="layui-form-item">
                    <label class="layui-form-label">名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" placeholder="请输入导航系统的标题（名称）" class="layui-input"  value="<?php echo $row['name']?>"/>
                    </div>
                </div>
                            
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">导航地址</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请输入导航系统直达URL" name="url"  value="<?php echo $row['url']?>" class="layui-input">
                    </div>
                    </div>
                    
          <div class="layui-form-item">
                <label class="layui-form-label">分类图标</label>
                <div class="layui-input-block">
                <input type="text" class="layui-input" name="icon" id="icon"  value="<?php echo $row['icon']?>" placeholder="请填写导航系统图标" style="padding-right: 100px;">
                <a onclick="iconPopup(this)" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-search">
                </i>
                </a>
                </div>
            </div>
            
           <div class="layui-form-item" pane>
           <label class="layui-form-label">导航状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" <?=$row['type']==1?'checked':''?>>
           <input type="radio" name="type" value="0" title="隐藏" <?=$row['type']==0?'checked':''?>>
           </div>
           </div>
           
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑导航&emsp;</button>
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
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/nav_ajax.php?act=edi&id=<?php echo $id;?>",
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
}elseif($edi=='user'){
$title='编辑用户';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_user WHERE uid='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
?>
 <div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <blockquote class="layui-elem-quote">
                注册IP：<?php echo $row['ip'] ;?>
                </blockquote>
                <div class="layui-form-item">
                    <label class="layui-form-label">用户名</label>
                    <div class="layui-input-block">
                    <input type="text" name="user" placeholder="请输入用户名[必填]" value="<?php echo $row['user']?>" class="layui-input" />
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">密码</label>
                    <div class="layui-input-block">
                    <input type="text" name="pwd" placeholder="请输入用户密码[必填]" value="<?php echo $row['pwd']?>" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">余额</label>
                    <div class="layui-input-block">
                    <input type="text" name="rmb" placeholder="请输入用户的余额[非必填]" value="<?php echo $row['rmb']?>" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="qq" placeholder="请输入QQ[必填]" value="<?php echo $row['qq']?>" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">邮箱</label>
                    <div class="layui-input-block">
                    <input type="text" name="email" placeholder="请输入邮箱[必填]" value="<?php echo $row['email']?>" class="layui-input" />
                    </div>
                </div>
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">用户权限</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="power">
                    <option <?php echo $row['power'] == 0 ? 'selected ' : '' ?> value="0">普通用户</option>
                    <option <?php echo $row['power'] == 1 ? 'selected ' : '' ?> value="1">至尊会员</option>
                    <option <?php echo $row['power'] == 2 ? 'selected ' : '' ?> value="2">平台管理</option>                                        
                    </select>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="type">
                    <option <?php echo $row['type'] == 1 ? 'selected ' : '' ?> value="1">正常</option> 
                    <option <?php echo $row['type'] == 0 ? 'selected ' : '' ?> value="0">封禁</option>                                        
                    </select>
                    </div>
                    </div>
                                                                                                                                                                                                                                                                                                                                                                
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑用户&emsp;</button>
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
        admin.btnLoading('[lay-filter="noticeBtn"]',' 编辑中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/user_ajax.php?act=edi&uid=<?php echo $id;?>",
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
                notice.msg('代码错误，', {animateInside: true, icon: 2});
                return false;
            }
        });
        return false;
    });
});
</script>
<?php
//站点列表_待审站点
}elseif($edi=='site_apply'){
$title='待审站点';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_check_site WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此用户信息，请检查写法或者个人的使用原因",true);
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
                    <label class="layui-form-label">备案号</label>
                    <div class="layui-input-block">
                    <input type="text" name="icp" id="icp" placeholder="请输入站点备案号[非必填]" value="<?php echo $row['icp']?>" class="layui-input" />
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
                    <select class="layui-input" name="sortid" default="<?php echo $row['sortid'];?>">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_site order by id asc");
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
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点快审</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="kuai">
                    <option <?php echo $row['kuai'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['kuai'] == 1 ? 'selected ' : '' ?> value="1">是</option>                                        
                    </select>
                    </div>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点权限</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="tui">
                    <option <?php echo $row['tui'] == 0 ? 'selected ' : '' ?> value="0">普通站点</option>                                        
                    <option <?php echo $row['tui'] == 1 ? 'selected ' : '' ?> value="1">置顶站点</option>                                                            
                    </select>
                    </div>
                    </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">日浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="day" value="<?php echo $row['day']?>" placeholder="日浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">月浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="moon" value="<?php echo $row['moon']?>" placeholder="月浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="<?php echo $row['view']?>" placeholder="总浏览-不能小于0" class="layui-input" />
			    	</span>                    
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" value="<?php echo $row['love']?>" placeholder="点赞量-不能小于0" class="layui-input" />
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
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;审核站点&emsp;</button>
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
        admin.btnLoading('[lay-filter="noticeBtn"]',' 审核中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/site_ajax.php?act=ok&id=<?php echo $id;?>",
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
}elseif($edi=='apply_post'){
$title='审核辑文章';
require_once 'head.php';
$id=isset($_GET['id'])?intval($_GET['id']):null;
$row=$DB->get_row("SELECT * FROM zrdao_check_post WHERE id='{$id}' limit 1");
if(!$row)sysmsge("本系统数据库内不存在此文章信息，请检查写法或者个人的使用原因",true);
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
                
                <div>
                <textarea name="content" id="content"><?php echo $row['content']?></textarea>
                </div>
                <br />
                
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章分类</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="sortid" default="<?php echo $row['sortid'];?>">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_post order by id asc");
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
                    <label class="layui-form-label">总浏览</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" placeholder="必填[默认为0]" value="<?php echo $row['view']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

                <div class="layui-form-item">
                    <label class="layui-form-label">点赞量</label>
                    <div class="layui-input-block">
                    <input type="text" name="love" placeholder="必填[默认为0]" value="<?php echo $row['love']?>" class="layui-input" />
                    </div>
                </div>                                                                                                                                                                      

           <div class="layui-form-item">
                <label class="layui-form-label">文章封面</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="http(s)://" value="<?php echo $row['img']?>" style="padding-right: 80px;">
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
                    <option <?php echo $row['tui'] == 0 ? 'selected ' : '' ?> value="0">否</option>
                    <option <?php echo $row['tui'] == 1 ? 'selected ' : '' ?> value="1">是</option>                                        
                    </select>
                    </div>
                    </div>
                    
           <div class="layui-form-item" pane>
           <label class="layui-form-label">文章状态</label>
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
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">
              <div class="layui-col-md2">
              <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑文章&emsp;</button>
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
        var user = $("select[name='user']").val();  
        admin.btnLoading('[lay-filter="noticeBtn"]',' 审核中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/post_ajax.php?act=ok&id=<?php echo $id;?>",
            data : {title:title,keywords:keywords,description:description,content:content,sortid:sortid,view:view,love:love,img:img,tui:tui,type:type,user:user},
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
<?php } ?>