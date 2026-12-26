<?php
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php
if($id=='config'){
$title='网站配置';
require_once 'head.php';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">网站信息配置</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">基础配置</li>
                  <li>图片配置</li>
                  <li>站点配置</li>
                  <li>文章配置</li>
                  <li>签到配置</li>
                  <li>推送配置</li>
                  <li>采集配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                <div class="layui-form-item">
                    <label class="layui-form-label">网站名称</label>
                    <div class="layui-input-block">
                    <input type="text" name="name" value="<?php echo $conf['name']; ?>" placeholder="请输入您的网站名称" class="layui-input"/>
                    </div>
                </div>            
                                    
                <div class="layui-form-item">
                    <label class="layui-form-label">网站标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" value="<?php echo $conf['title']; ?>" placeholder="请输入您的网站标题" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">关键词</label>
                    <div class="layui-input-block">
                    <input type="text" name="keywords" value="<?php echo $conf['keywords']; ?>" placeholder="请输入您的网站关键词" class="layui-input"/>
                    </div>
                </div>

               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">网站描述</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="description" placeholder="请输入您的网站描述"><?php echo $conf['description']; ?></textarea>
                    </div>
                </div>                
<hr>
                <div class="layui-form-item">
                    <label class="layui-form-label">客服QQ</label>
                    <div class="layui-input-block">
                    <input type="text" name="kfqq" value="<?php echo $conf['kfqq']; ?>" placeholder="请输入您的客服QQ" class="layui-input"/>
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">联系邮箱</label>
                    <div class="layui-input-block">
                    <input type="text" name="email" value="<?php echo $conf['email']; ?>" placeholder="请输入您的联系邮箱" class="layui-input"/>
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">微信号</label>
                    <div class="layui-input-block">
                    <input type="text" name="weixin" value="<?php echo $conf['weixin']; ?>" placeholder="请输入您的个人使用微信" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">联系QQ群</label>
                    <div class="layui-input-block">
                    <input type="text" name="qqqun" value="<?php echo $conf['qqqun']; ?>" placeholder="请输入您的QQ群" class="layui-input"/>
                    </div>
                </div>
               <div class="layui-form-item">
               <label class="layui-form-label">建站时间</label>
               <div class="layui-input-block">
               <input type="text" name="time" id="test" value="<?php echo $conf['time']; ?>" placeholder="填写本网站程序建站时间" class="layui-input icon-date" autocomplete="off" required/>
               </div>
               </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">ICP备案号</label>
                    <div class="layui-input-block">
                    <input type="text" name="icp" value="<?php echo $conf['icp']; ?>" placeholder="ICP备案号填写" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">监控秘钥</label>
                    <div class="layui-input-block">
                    <input type="text" name="cronkey" value="<?php echo $conf['cronkey']; ?>" placeholder="用于全局监控秘钥" class="layui-input"/>
                    </div>
	                <pre>建议写的复杂一点，用于采集,推送等地方</pre>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">数据排序</label>
                    <div class="layui-input-block">
                        <select name="Sql_fangshi" default="<php echo $conf['Sql_fangshi']; ?>" class="layui-input">
                            <option <?php echo $conf['Sql_fangshi'] == 'ASC' ? 'selected ' : '' ?>value="ASC">正序 ASC</option>
                            <option <?php echo $conf['Sql_fangshi'] == 'DESC' ? 'selected ' : '' ?>value="DESC">倒序 DESC</option>
                        </select>
                    </div>
	                <pre>正序1-2-3 倒序3-2-1</pre>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">代办提醒</label>
                    <div class="layui-input-block">
                        <select name="check_msg" default="<php echo $conf['check_msg']; ?>" class="layui-input">
                            <option <?php echo $conf['check_msg'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                            <option <?php echo $conf['check_msg'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                        </select>
                    </div>
	                <pre>开启后，系统会在首页提醒您待处理的站点审核/广告审核/文章审核等</pre>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">浏览器跳转</label>
                    <div class="layui-input-block">
                        <select name="qqtz" default="<php echo $conf['qqtz']; ?>" class="layui-input">
                            <option <?php echo $conf['qqtz'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                            <option <?php echo $conf['qqtz'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                        </select>
                    </div>
	                <pre>此功能没有任何防红效果，理论上直接在QQ发域名推广都会拦截，建议生成防红链接进行推广</pre>
                </div>
                  </div>
                  <div class="layui-tab-item">
           <div class="layui-form-item">
                <label class="layui-form-label">Logo图片</label>  <div class="layui-input-block">    
                <input type="file" id="LoogImg" onchange="LoogImgUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Loog" name="logo_img" value="<?php echo $conf['logo_img']; ?>" placeholder="本地图片：assets/images/logo.png" style="padding-right: 80px;">    
                <a href="javascript:LookLoog()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:LoogImgSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookLoog(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Loog = $("#Loog").val();
	if(Loog=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Loog.indexOf('http') == -1)Loog = '../'+Loog;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Loog+'"></center>'
	});
    });
}
function LoogImgSelect(){
	$("#LoogImg").trigger("click");
}
function LoogImgUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#LoogImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","LoogImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Loog").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">背景图</label>  <div class="layui-input-block">    
                <input type="file" id="BannerImg" onchange="BannerUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Banner" name="banner_img" value="<?php echo $conf['banner_img']; ?>" placeholder="本地图片：assets/images/banner.png" style="padding-right: 80px;">    
                <a href="javascript:LookBanner()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:BannerSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookBanner(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Banner = $("#Banner").val();
	if(Banner=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Banner.indexOf('http') == -1)Banner = '../'+Banner;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Banner+'"></center>'
	});
    });
}
function BannerSelect(){
	$("#BannerImg").trigger("click");
}
function BannerUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#BannerImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","BannerImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Banner").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">微信图片</label>  <div class="layui-input-block">    
                <input type="file" id="WeixinImg" onchange="WeixinUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Weixin" name="weixin_img" value="<?php echo $conf['weixin_img']; ?>" placeholder="本地图片：assets/images/weixin.png" style="padding-right: 80px;">    
                <a href="javascript:LookWeixin()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:WeixinSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookWeixin(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Weixin = $("#Weixin").val();
	if(Weixin=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Weixin.indexOf('http') == -1)Weixin = '../'+Weixin;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Weixin+'"></center>'
	});
    });
}
function WeixinSelect(){
	$("#WeixinImg").trigger("click");
}
function WeixinUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#WeixinImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","WeixinImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Weixin").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">站点加载图</label>  <div class="layui-input-block">    
                <input type="file" id="SiteImg" onchange="SiteUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Site" name="site_img" value="<?php echo $conf['site_img']; ?>" placeholder="本地图片：assets/images/site_ing.gjf" style="padding-right: 80px;">    
                <a href="javascript:LookSite()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:SiteSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookSite(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Site = $("#Site").val();
	if(Site=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Site.indexOf('http') == -1)Site = '../'+Site;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Site+'"></center>'
	});
    });
}
function SiteSelect(){
	$("#SiteImg").trigger("click");
}
function SiteUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#SiteImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","SiteImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Site").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">文章封面图</label>  <div class="layui-input-block">    
                <input type="file" id="PostImg" onchange="PostUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Post" name="post_png" value="<?php echo $conf['post_png']; ?>" placeholder="本地图片：assets/images/post.png" style="padding-right: 80px;">    
                <a href="javascript:LookPost()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:PostSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookPost(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Post = $("#Post").val();
	if(Post=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Post.indexOf('http') == -1)Post = '../'+Post;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Post+'"></center>'
	});
    });
}
function PostSelect(){
	$("#PostImg").trigger("click");
}
function PostUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#PostImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","PostImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Post").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">文章加载图</label>  <div class="layui-input-block">    
                <input type="file" id="Post_ingImg" onchange="Post_ingUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Post_ing" name="post_img" value="<?php echo $conf['post_img']; ?>" placeholder="本地图片：assets/images/post_ing.gif" style="padding-right: 80px;">    
                <a href="javascript:LookPost_ing()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:Post_ingSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookPost_ing(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Post_ing = $("#Post_ing").val();
	if(Post_ing=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Post_ing.indexOf('http') == -1)Post_ing = '../'+Post_ing;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Post_ing+'"></center>'
	});
    });
}
function Post_ingSelect(){
	$("#Post_ingImg").trigger("click");
}
function Post_ingUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#Post_ingImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","Post_ingImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Post_ing").val(data.url);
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
           <div class="layui-form-item">
                <label class="layui-form-label">本地ICO图</label>  <div class="layui-input-block">    
                <input type="file" id="Ico_ingImg" onchange="Ico_ingUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="Ico_ing" name="ico_png" value="<?php echo $conf['ico_png']; ?>" placeholder="本地图片：assets/images/post_ing.gif" style="padding-right: 80px;">    
                <a href="javascript:LookIco_ing()" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                <i class="layui-icon layui-icon-picture">
                </i>
                </a>
                <a href="javascript:Ico_ingSelect()" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                <i class="layui-icon layui-icon-upload">
                </i>
                </a>
                </div>
            </div>
<script>
function LookIco_ing(){
    layui.use(['notice'], function(){
    var notice = layui.notice;
	var Ico_ing = $("#Ico_ing").val();
	if(Ico_ing=='') {
	    notice.msg('请先上传图片，才能预览！', {icon: 2});
		return;
	}
	if(Ico_ing.indexOf('http') == -1)Ico_ing = '../'+Ico_ing;
	layer.open({
		type: 1,
		area: ['360px', '400px'],
		title: false,
		btn:false,
		shade: 0.3,
		anim: 1,
		shadeClose: true,
		content: '<center><img width="300px" src="'+Ico_ing+'"></center>'
	});
    });
}
function Ico_ingSelect(){
	$("#Ico_ingImg").trigger("click");
}
function Ico_ingUpload(){
layui.use(['notice'], function(){
   var notice = layui.notice;
   var fileObj = $("#Ico_ingImg")[0].files[0];
   if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
   return;
   }
   var formData = new FormData();
	formData.append("type","Ico_ingImg");
	formData.append("file",fileObj);
	var ii = layer.load(2, {shade:[0.1,'#fff']});
	$.ajax({
		url: "ajax.php?act=SetImg",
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
				$("#Ico_ing").val(data.url);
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
                  </div>
                  <div class="layui-tab-item">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">申请收录</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="apply" default="<?php echo $conf['apply']; ?>">
                    <option <?php echo $conf['apply'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['apply'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">自动审核</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="check_url" default="<?php echo $conf['check_url']; ?>">
                    <option <?php echo $conf['check_url'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['check_url'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
	                <pre>用于检测对方站点是否做了本站友链，如果存在就自动过审友链和站点，达到流量互换作用</pre>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点详细</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="site" default="<?php echo $conf['site']; ?>">
                    <option <?php echo $conf['site'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['site'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点跳转</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="site_tz" default="<?php echo $conf['site_tz']; ?>">
                    <option <?php echo $conf['site_tz'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['site_tz'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
	                <pre>关闭则无外链跳转功能</pre>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">新窗口打开</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="target" default="<?php echo $conf['target']; ?>">
                    <option <?php echo $conf['target'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['target'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                    <hr>
                <div class="layui-form-item">
                    <label class="layui-form-label">置顶显示量</label>
                    <div class="layui-input-block">
                    <input type="text" name="tui_list" value="<?php echo $conf['tui_list']; ?>" placeholder="置顶站点显示数量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">快审显示量</label>
                    <div class="layui-input-block">
                    <input type="text" name="kuai_list" value="<?php echo $conf['kuai_list']; ?>" placeholder="快审站点显示数量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站点显示量</label>
                    <div class="layui-input-block">
                    <input type="text" name="site_list" value="<?php echo $conf['site_list']; ?>" placeholder="默认站点显示数量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">分页显示量</label>
                    <div class="layui-input-block">
                    <input type="text" name="page_list" value="<?php echo $conf['page_list']; ?>" placeholder="每个分页显示站点量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">刷新浏览量</label>
                    <div class="layui-input-block">
                    <input type="text" name="view" value="<?php echo $conf['view']; ?>" placeholder="刷新一次增加一次的浏览量" class="layui-input"/>
                    </div>
                </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">排行方案</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="ranking" default="<?php echo $conf['ranking']; ?>">
                    <option <?php echo $conf['ranking'] == 'id' ? 'selected ' : '' ?>value="id">ID排序</option>
                    <option <?php echo $conf['ranking'] == 'day' ? 'selected ' : '' ?>value="day">日浏览排序</option>
                    <option <?php echo $conf['ranking'] == 'moon' ? 'selected ' : '' ?>value="moon">月浏览排序</option>
                    <option <?php echo $conf['ranking'] == 'view' ? 'selected ' : '' ?>value="view">总浏览排序</option>
                    <option <?php echo $conf['ranking'] == 'love' ? 'selected ' : '' ?>value="love">点赞量排序</option>
                    <option <?php echo $conf['ranking'] == 'time' ? 'selected ' : '' ?>value="time">收录时间排序</option>
                    </select>
                    </div>
                    </div>
                    <hr>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">站点缩略图接口</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="不会填则默认为官方接口" value="<?php echo $conf['snapshot']; ?>" name="snapshot" class="layui-input">
                    </div>
                    </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">ICO图标接口</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="不会填则默认为本地" value="<?php echo $conf['api_ico']; ?>" name="api_ico" class="layui-input">
                    </div>
                    </div>
                    <hr>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">快审站点月费价格</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="例如：5" value="<?php echo $conf['site_kuai_moon']; ?>" name="site_kuai_moon" class="layui-input">
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">快审站点永久价格</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="例如：30" value="<?php echo $conf['site_kuai_permanent']; ?>" name="site_kuai_permanent" class="layui-input">
                    </div>
                    </div>
                    
                    <hr>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">置顶站点月费价格</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="例如：10" value="<?php echo $conf['site_tui_moon']; ?>" name="site_tui_moon" class="layui-input">
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">置顶站点永久价格</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="例如：80" value="<?php echo $conf['site_tui_permanent']; ?>" name="site_tui_permanent" class="layui-input">
                    </div>
                    </div>
                    
                    
                  </div>
                  <div class="layui-tab-item">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章投稿</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="post_open" default="<?php echo $conf['post_open']; ?>">
                    <option <?php echo $conf['post_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['post_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">文章显示量</label>
                    <div class="layui-input-block">
                    <input type="text" name="post_list" value="<?php echo $conf['post_list']; ?>" placeholder="默认文章显示数量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">刷新浏览量</label>
                    <div class="layui-input-block">
                    <input type="text" name="post_view" value="<?php echo $conf['post_view']; ?>" placeholder="刷新一次增加一次的浏览量" class="layui-input"/>
                    </div>
                </div>
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">排行方案</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="post_ranking" default="<?php echo $conf['post_ranking']; ?>">
                    <option <?php echo $conf['post_ranking'] == 'id' ? 'selected ' : '' ?>value="id">ID排序</option>
                    <option <?php echo $conf['post_ranking'] == 'view' ? 'selected ' : '' ?>value="view">总浏览排序</option>
                    <option <?php echo $conf['post_ranking'] == 'love' ? 'selected ' : '' ?>value="love">点赞量排序</option>
                    <option <?php echo $conf['post_ranking'] == 'time' ? 'selected ' : '' ?>value="time">发布时间排序</option>
                    </select>
                    </div>
                    </div>
                  </div>
                <div class="layui-tab-item">
                
                <div class="layui-form-item">
                    <label class="layui-form-label">签到开关</label>
                    <div class="layui-input-block">
                        <select name="qiandao_open" default="<php echo $conf['qiandao_open']; ?>" class="layui-input">
                            <option <?php echo $conf['qiandao_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                            <option <?php echo $conf['qiandao_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                        </select>
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">签到通知</label>
                    <div class="layui-input-block">
                        <select name="qiandao_msg" default="<php echo $conf['qiandao_msg']; ?>" class="layui-input">
                            <option <?php echo $conf['qiandao_msg'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                            <option <?php echo $conf['qiandao_msg'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                        </select>
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">签到奖励</label>
                    <div class="layui-input-block">
                    <input type="text" name="qiandao_rmb" value="<?php echo $conf['qiandao_rmb']; ?>" placeholder="例如：1 则签到获得1余额" class="layui-input"/>
                    </div>
                </div>            
                                    
                <div class="layui-form-item">
                    <label class="layui-form-label">连续签到</label>
                    <div class="layui-input-block">
                    <input type="text" name="qiandao_day" value="<?php echo $conf['qiandao_day']; ?>" placeholder="例如：5 则连续签到5天会有额外的随机奖励余额" class="layui-input" />
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">随机最小</label>
                    <div class="layui-input-block">
                    <input type="text" name="qiandao_rmbmin" value="<?php echo $conf['qiandao_rmbmin']; ?>" placeholder="例如：1则达到连续签到天数后，随机最小奖励余额就是1" class="layui-input"/>
                    </div>
                </div>
                
                <div class="layui-form-item">
                    <label class="layui-form-label">随机最大</label>
                    <div class="layui-input-block">
                    <input type="text" name="qiandao_rmbmax" value="<?php echo $conf['qiandao_rmbmax']; ?>" placeholder="例如：10则达到连续签到天数后，随机最大奖励余额就是10" class="layui-input"/>
                    </div>
                </div>
                
                 </div>
                  <div class="layui-tab-item">
                <div class="layui-form-item">
                    <label class="layui-form-label">百度接口</label>
                    <div class="layui-input-block">
                    <input type="text" name="baidu_token" value="<?php echo $conf['baidu_token']; ?>" placeholder="例如：http://data.zz.baidu.com/urls?site=xxxxxxxxx&token=xxxxxxxxx" class="layui-input"/>
                    </div>
	                <pre>申请地址：<a ew-href="https://ziyuan.baidu.com/">百度资源搜索平台<a/></pre>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站点地图量</label>
                    <div class="layui-input-block">
                    <input type="text" name="sitemap_site" value="<?php echo $conf['sitemap_site']; ?>" placeholder="请输入需要展示出来的站点地图量" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">文章地图量</label>
                    <div class="layui-input-block">
                    <input type="text" name="sitemap_post" value="<?php echo $conf['sitemap_post']; ?>" placeholder="请输入需要展示出来的文章地图量" class="layui-input"/>
                    </div>
                </div>
                  </div>
                 <div class="layui-tab-item">
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">采集开关</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="collect_open" default="<?php echo $conf['collect_open']; ?>">
                    <option <?php echo $conf['collect_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['collect_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">文章默认封面</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="collect_post_open" lay-filter="collect_post_type" default="<?php echo $conf['collect_post_open']; ?>">
                    <option <?php echo $conf['collect_post_open'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['collect_post_open'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
	                <pre>开启后讲默认使用此图片作为默认文章封面</pre>
                    </div>
                    
           <div id="collect_post_url"
           <?php
           if ($conf['collect_post_open'] == 1) {
           } else {
           echo 'style="display:none"';}
           ?>
           >
           <div class="layui-form-item">
                <label class="layui-form-label">封面地址</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="collect_post_url" value="" placeholder="填写图片URL，没有请留空" style="padding-right: 80px;">    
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
            </div>
                    
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">                  
             <div class="layui-col-md2">
             <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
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
            ,'0-11-27': '授权站' //每年11月27日
            ,'0-9-05': '玩网日' //每年9月05日
            },
            trigger: 'click'
        });
});
</script>
<?php
}elseif($id=='template'){
$title='前台模板';
require_once 'head.php';
$mblist=Template::getList();
$json = json_decode(file_get_contents(MuBanUrl.'MuBanSet/config.php'),true);
?>

<!-- App css -->
<link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css"/>
<link href="../assets/css/app.min.css" rel="stylesheet" type="text/css"/>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">模板相关配置</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane">
    <?php if ($conf['template']) {?>
    <h4>当前使用模板：</h4>
    <div class="row text-center">
        <div class="col-xs-6 col-sm-4">
        <a ew-href="<?php echo $json['url']?>" ew-title="<?php echo $json['name']?>"><img class="img-responsive img-thumbnail img-rounded" src="/template/<?php echo $conf['template']?>/preview.png" onerror="this.src='/assets/img/NoImg.png'"></a>
        </div>
        <div class="col-xs-6 col-sm-4">
        <p>模板名称：<font color="red"><?php echo $json['name']?></font></p>
        <p>适应版本：<font color="orange"><?php echo $json['version']?></font></p>
        <p>模板作者：<font color="blue"><?php echo $json['author']?></font></p>
        <p><font color="green"><?php echo $json['content']?></font></p>
        </div>
    </div>
    <hr/>
    <?php }?>
    <h4>更换模板：</h4>
    <div class="layui-row">
    <?php foreach($mblist as $template){?>
    <?php if ($conf['template'] == $template) {?>
    <div class="layui-col-xs6 layui-col-sm4 layui-col-md3 layui-anim layui-anim-upbit" style="box-shadow: 3px 3px 8px 1px whitesmoke;border-radius: 0.5rem;">
        <div class="layui-card" style="box-shadow: none;">
            <div class="layui-card-header layui-elip" align="center" title="<?php echo $template?>模板" onclick="layer.msg('<?php echo $template?>模板')"><?php echo $template?>模板</div>
            <div class="layui-card-body image_body"><a href="javascript:changeTemplate('<?php echo $template?>')"><img class="img-responsive img-thumbnail img-rounded" src="/template/<?php echo $template?>/preview.png" onerror="this.src='/assets/img/NoImg.png'" title="点击更换到该模板"/></a></div>
        </div>
    </div>
    <?php } else {?>
    <a href="javascript:changeTemplate('<?php echo $template?>')">
    <div class="layui-col-xs6 layui-col-sm4 layui-col-md3 layui-anim layui-anim-upbit" style="box-shadow: 3px 3px 8px 1px whitesmoke;border-radius: 0.5rem;">
        <div class="layui-card" style="box-shadow: none;">
            <div class="layui-card-header layui-elip" align="center" title="<?php echo $template?>模板" onclick="layer.msg('<?php echo $template?>模板')"><?php echo $template?>模板</div>
            <div class="layui-card-body image_body"><a href="javascript:changeTemplate('<?php echo $template?>')"><img class="img-responsive img-thumbnail img-rounded" src="/template/<?php echo $template?>/preview.png" onerror="this.src='/assets/img/NoImg.png'" title="点击更换到该模板"/></a></div>
        </div>
    </div>
    </a>
    <?php }?>
    <?php }?>
            </form>
        </div>
    </div>
</div>
<script>
function changeTemplate(template){
    var ii = layer.msg('正在更换中,请稍后...', {icon: 16, time: 10 * 1000});
    $.ajax({
        type : 'POST',
        url : 'ajax.php?act=set',
        data : {template:template},
        dataType : 'json',
        success : function(data) {
            layer.close(ii);
            if(data.code == 0){
                layer.msg('更换模板成功！', {
                    icon: 6,
                    end: function (layero, index) {
                        window.location.reload();
                    }
                });
            } else {
                layer.msg(data.msg, {icon: 5});
            }
        },
        error:function(data){
            layer.msg('服务器错误', {icon: 5});
            return false;
        }
    });
    return false;
}
</script>
<?php
}elseif($id=='set_template'){
$title='前台模板配置';
require_once 'head.php';
/*格式
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">模板配置 - <?php echo $conf['template'];?></div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">文本配置</li>
                  <li>功能配置</li>
                  <li>图片配置</li>
                  <li>拓展配置</li>  
                  <li>赞助配置</li>                                  
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  1
                  </div>
                  <div class="layui-tab-item">
                  2
                  </div>
                  
                  <div class="layui-tab-item">
                  3
                  </div>
                  
                  <div class="layui-tab-item">
                  4
                  </div>
                  
                  <div class="layui-tab-item">
                  5
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">                  
             <div class="layui-col-md2">
             <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
*/
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">模板配置 - <?php echo $conf['template'];?></div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">文本配置</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">前台可移动公告</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="notice_html" placeholder="公告_支持HTML代码"><?php echo $conf['notice_html']; ?></textarea>
                    </div>
                </div>
                  <div class="layui-tab-item layui-show">
               <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">全局底部HTML</label>
                    <div class="layui-input-block">
                    <textarea class="layui-textarea" name="foot_html" placeholder="底部_支持HTML代码"><?php echo $conf['foot_html']; ?></textarea>
                    </div>
                </div> 
                  </div>
                  
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">                  
             <div class="layui-col-md2">
             <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php
}elseif($id=='email'){
$title='邮箱发信';
require_once 'head.php';
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">邮箱发信配置</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane">

                <div class="layui-form-item">
                <label class="layui-form-label">SMTP服务器</label>
                <div class="layui-input-block">
                <input type="text" name="mail_smtp" value="<?php echo $conf['mail_smtp']; ?>" class="layui-input"/>
                </div>
                </div>
                
                <div class="layui-form-item">
                <label class="layui-form-label">SMTP端口</label>
                <div class="layui-input-block">
                <input type="text" name="mail_port" value="<?php echo $conf['mail_port']; ?>" class="layui-input"/>
                </div>
                </div>
                
                <div class="layui-form-item">
                <label class="layui-form-label">邮箱账号</label>
                <div class="layui-input-block">
                <input type="text" name="mail_name" value="<?php echo $conf['mail_name']; ?>" class="layui-input"/>
                </div>
                </div>
                
                <div class="layui-form-item">
                <label class="layui-form-label">邮箱密码</label>
                <div class="layui-input-block">
                <input type="text" name="mail_pwd" value="<?php echo $conf['mail_pwd']; ?>" class="layui-input"/>
                </div>
                </div>
                
                <hr>
                
                <div class="layui-form-item">
                <label class="layui-form-label">收信邮箱</label>
                <div class="layui-input-block">
                <input type="text" name="mail_recv" value="<?php echo $conf['mail_recv']; ?>" class="layui-input" placeholder="不填默认为发信邮箱"/>
                </div>
                </div>
                
                <div class="layui-form-item">
                <label class="layui-form-label">发信模板</label>
                <div class="layui-input-block">
                <select class="layui-input" name="email_temp" lay-filter="email_temp">
                <option <?php echo $conf['email_temp'] == 1 ? 'selected ' : '' ?>value="1">HTML_EMAIL模板1</option>
                <option <?php echo $conf['email_temp'] == 2 ? 'selected ' : '' ?>value="2">HTML_EMAIL模板2</option>
                <option <?php echo $conf['email_temp'] == 3 ? 'selected ' : '' ?>value="3">HTML_EMAIL模板3</option>
                <option <?php echo $conf['email_temp'] == 4 ? 'selected ' : '' ?>value="4">HTML_EMAIL模板4</option>
                <option <?php echo $conf['email_temp'] == 5 ? 'selected ' : '' ?>value="5">纯文本_EMAIL模板</option>
                </select>
                </div>
                </div>
                
              <fieldset class="layui-elem-field">
                <legend>关于邮箱</legend>
                <div class="layui-field-box">     
<?php
if ($conf['mail_name']) {
echo '<button type="button" class="layui-btn layui-btn-xs layui-btn-normal" id="mailtest">给 ';
echo $conf['mail_recv'] ? $conf['mail_recv'] : $conf['mail_name'];
echo ' 发一封测试邮件</button>';
}
?>
<br>
此功能为用户下单时给自己发邮件提醒。<br/>使用普通模式发信时，建议使用QQ邮箱，SMTP服务器smtp.qq.com，端口465，密码不是QQ密码也不是邮箱独立密码，是QQ邮箱设置界面生成的<a class="layui-btn layui-btn-xs layui-btn-warm" ew-href="http://service.mail.qq.com/cgi-bin/help?subtype=1&&no=1001256&&id=28"  target="_blank" rel="noreferrer">授权码</a>。为确保发信成功率，发信邮箱和收信邮箱最好同一个
                </div>
              </fieldset>        
                
                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;保存配置&emsp;</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
}elseif($id=='pay'){
$title='支付接口';
require_once 'head.php';
if ($conf['alipay_api']==2 || $conf['qqpay_api']==2 || $conf['wxpay_api']==2) {
    $ZR='';
} else if ($conf['alipay_api']!=2 || $conf['qqpay_api']!=2 || $conf['wxpay_api']!=2) {
    $ZR='display:none;';
}
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">支付接口配置</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane">
    <div class="layui-form-item">
        <label class="layui-form-label">支付宝</label>
        <div class="layui-input-block">
            <select class="layui-input" name="alipay_api" lay-filter="alipay_type">
                <option <?php echo $conf['alipay_api'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                <option <?php echo $conf['alipay_api'] == 1 ? 'selected ' : '' ?>value="1">支付宝官方即时到账接口</option>
                <option <?php echo $conf['alipay_api'] == 3 ? 'selected ' : '' ?>value="3">支付宝当面付扫码支付</option>
                <option <?php echo $conf['alipay_api'] == 2 ? 'selected ' : '' ?>value="2">易支付免签约接口</option>
                <option <?php echo $conf['alipay_api'] == 5 ? 'selected ' : '' ?>value="5">码支付免签约接口</option>
            </select>
        </div>
        <small id="payapi_06" 
        <?php
        if ($conf['alipay_api'] == 3) {
        } else {
        echo 'style="display:none"';}
        ?>
        >
        <font color="green">*支付宝当面付接口配置请修改other/f2fpay/config.php</font></small>
    </div>
        <div id="payapi_01" 
        <?php
        if ($conf['alipay_api'] == 1) {
        } else {
        echo 'style="display:none"';
        }
        ?>
        >
            <div class="layui-form-item">
                <label class="layui-form-label">合作者身份(PID)</label>
                <div class="layui-input-block">
                    <input type="text" name="alipay_pid2" class="layui-input" value="<?php echo $conf['alipay_pid2'];?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">收款账户(ACCOUNT)</label>
                <div class="layui-input-block">
                    <input type="text" name="alipay_account" class="layui-input" value="<?php echo $conf['alipay_account'];?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">安全校验码(Key)</label>
                <div class="layui-input-block">
                    <input type="text" name="alipay_key2" class="layui-input" value="<?php echo $conf['alipay_key2'];?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">支付宝手机网站支付</label> 
                <div class="layui-input-block">
                    <select class="layui-input" name="alipay2_api" lay-filter="alipay2_api">
                        <option <?php echo $conf['alipay2_api'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                        <option <?php echo $conf['alipay2_api'] == 1 ? 'selected ' : '' ?>value="1">支付宝手机网站支付接口</option>
                    </select>
                </div>
                <small id="payapi_02" 
                <?php
                if ($conf['alipay2_api'] == 1) {
                
                } else {
                echo 'style="display:none"';}
                ?>
                >
                相关信息与以上支付宝即时到账接口一致，开启前请确保已开通支付宝手机支付，否则会导致手机用户无法支付！</small>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">ＱＱ</label>
            <div class="layui-input-block">
                <select class="layui-input" name="qqpay_api" lay-filter="qqpay_type">
                    <option <?php echo $conf['qqpay_api'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['qqpay_api'] == 1 ? 'selected ' : '' ?>value="1">QQ钱包官方支付接口</option>
                    <option <?php echo $conf['qqpay_api'] == 2 ? 'selected ' : '' ?>value="2">易支付免签约接口</option>
                    <option <?php echo $conf['qqpay_api'] == 5 ? 'selected ' : '' ?>value="5">码支付免签约接口</option>
                </select>
            </div>
        </div>
        <div id="payapi_05"
        <?php
        if ($conf['qqpay_api'] == 1) {
        
        } else {
        echo 'style="display:none"';}
        ?>
         >
            <div class="layui-form-item">
                <label class="layui-form-label">MCH_ID</label>
                <div class="layui-input-block">
                    <input type="text" name="qqpay_mchid" value="<?php echo $conf['qqpay_mchid']; ?>" class="layui-input"/>
                </div>
                <small>商户号</small>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">MCH_KEY</label>
                <div class="layui-input-block">
                    <input type="text" name="qqpay_mchkey" value="<?php echo $conf['qqpay_mchkey']; ?>" class="layui-input"/>
                </div>
                <small>QQ钱包商户平台(http://qpay.qq.com/)获取</small>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">微信</label>
            <div class="layui-input-block">    
                <select class="layui-input" name="wxpay_api" lay-filter="wxpay_type">
                    <option <?php echo $conf['wxpay_api'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['wxpay_api'] == 1 ? 'selected ' : '' ?>value="1">微信官方扫码+公众号支付接口</option>
                    <option <?php echo $conf['wxpay_api'] == 3 ? 'selected ' : '' ?>value="3">微信官方扫码+H5支付接口</option>
                    <option <?php echo $conf['wxpay_api'] == 2 ? 'selected ' : '' ?>value="2">易支付免签约接口</option>
                    <option <?php echo $conf['wxpay_api'] == 5 ? 'selected ' : '' ?>value="5">码支付免签约接口</option>
                </select>
            </div>
        </div>
        <div id="payapi_04"
        <?php
        if ($conf['qqpay_api'] == 1 or $conf['qqpay_api'] == 3) {
        
        } else {
        echo 'style="display:none"';}
        ?>
        >
            <div class="layui-form-item">
                <label class="layui-form-label">APPID</label>
                <div class="layui-input-block">
                    <input type="text" name="wxpay_appid" value="<?php echo $conf['wxpay_appid']; ?>" class="layui-input"/>
                </div>
                <small>绑定支付的APPID（必须配置，开户邮件中可查看）</small>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">MCHID</label>
                <div class="layui-input-block">
                    <input type="text" name="wxpay_mchid" value="<?php echo $conf['wxpay_mchid']; ?>" class="layui-input"/>
                </div>
                <small>商户号（必须配置，开户邮件中可查看）</small>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">KEY</label>
                <div class="layui-input-block">
                    <input type="text" name="wxpay_key2" value="<?php echo $conf['wxpay_key2']; ?>" class="layui-input"/>
                </div>
                <small>商户支付密钥，参考开户邮件设置（必须配置，登录商户平台自行设置） <br>设置地址：https://pay.weixin.qq.com/index.php/account/api_cert</small>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">APPSECRET</label>
                <div class="layui-input-block">
                    <input type="text" name="wxpay_appsecret" value="<?php echo $conf['wxpay_appsecret']; ?>" class="layui-input"/>
                </div>
                <small>公众帐号secert（仅JSAPI支付的时候需要配置， 登录公众平台，进入开发者中心可设置）<br>获取地址：https://mp.weixin.qq.com/advanced/advanced?action=dev&t=advanced/dev&token=2005451881&lang=zh_CN</small>
            </div>
        </div>
        <div id="epay" style="<?php echo $ZR;?>">
            <div class="layui-form-item">
                <label class="layui-form-label">易支付接口</label>
                <div class="layui-input-block">
                    <input type="text" name="epay_url" class="layui-input" value="<?php echo $conf['epay_url'];?>" placeholder="填写对接的易支付URL,例如：http://pay.zr.cn/">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">商户ID</label>
                <div class="layui-input-block">
                    <input type="text" name="epay_pid" class="layui-input" placeholder="易支付ID,例如：123456" value="<?php echo $conf['epay_pid'];?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">商户密钥</label>
                <div class="layui-input-block">
                    <input type="text" name="epay_key" class="layui-input" placeholder="易支付密钥,例如：03bfg234sfftg" value="<?php echo $conf['epay_key'];?>">
                </div>
            </div>
        </div>
        <div id="codepay" style="display:<?php if ($conf['alipay_api']==5 || $conf['qqpay_api']==5 || $conf['wxpay_api']==5){echo'';}else{echo'none';}?>">
            <div class="layui-form-item">
                <label class="layui-form-label">码支付ID</label>
                <div class="layui-input-block">
                    <input type="text" name="codepay_id" class="layui-input" value="<?php echo $conf['codepay_id'];?>">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">码支付通信密钥</label>
                <div class="layui-input-block">
                    <input type="text" name="codepay_key" class="layui-input" value="<?php echo $conf['codepay_key'];?>">
                </div>
                <small><font color="green">codepay.fateqq.com 码支付支付宝和QQ需要挂电脑软件，微信不需要挂软件</font></small>
            </div>
        </div>
                              
                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;保存配置&emsp;</button>
                    </div>
                </div>
            </form>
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
    //支付宝
    form.on('select(alipay_type)', function(data){
    if (data.value == 1) { //支付宝官方即时到账接口
      $("#payapi_01").css("display","inherit");
    } else {
       $("#payapi_01").css("display","none");
    }
    if (data.value == 2) { //易支付
      $("#epay").css("display","inherit");
    } else {
       $("#epay").css("display","none");
    }
    if (data.value == 3) { //当面付
      $("#payapi_06").css("display","inherit");
    } else {
       $("#payapi_06").css("display","none");
    }
    if (data.value == 5) { //码支付
      $("#codepay").css("display","inherit");
    } else {
       $("#codepay").css("display","none");
    }
  });
    //QQ
    form.on('select(qqpay_type)', function(data){
    if (data.value == 1) {
      $("#payapi_05").css("display","inherit");
    } else {
       $("#payapi_05").css("display","none");
    }
    if (data.value == 2) { //易支付
      $("#epay").css("display","inherit");
    } else {
       $("#epay").css("display","none");
    }
    if (data.value == 5) { //码支付
      $("#codepay").css("display","inherit");
    } else {
       $("#codepay").css("display","none");
    }
  });
    //微信
    form.on('select(wxpay_type)', function(data){
    if (data.value == 1) {
      $("#payapi_04").css("display","inherit");
    } else {
       $("#payapi_04").css("display","none");
    }
    if (data.value == 3) {
      $("#payapi_04").css("display","inherit");
    } else {
       $("#payapi_04").css("display","none");
    }
    if (data.value == 2) { //易支付
      $("#epay").css("display","inherit");
    } else {
       $("#epay").css("display","none");
    }
    if (data.value == 5) { //码支付
      $("#codepay").css("display","inherit");
    } else {
       $("#codepay").css("display","none");
    }
  });
    //支付宝开关
    form.on('select(alipay2_api)', function(data){
    if (data.value == 1) { //开关
      $("#payapi_02").css("display","inherit");
    } else {
       $("#payapi_02").css("display","none");
    }
  });
});
</script>
<?php
}elseif($id=='kelong'){
$title='克隆站点';
require_once 'head.php';
?>
<div class="layui-fluid">
     <div class="layui-card">
       <div class="layui-card-header">克隆配置</div>
         <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">

            <blockquote class="layui-elem-quote">
            使用此功能可一键克隆目标站点的网站分类，以及网站数据，方便站长快速丰富网站内容
            <br />
            仅用于孜然导航系统，其他系统会导致克隆失败
            <b>本站URL：<?php echo $httpdomain?></b><p>
            <b>本站秘钥：<?php echo md5($conf['cronkey']);?></b><p>
            </blockquote>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">克隆类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing">
                    <option value="site">站点</option>
                    <option value="post">文章</option>
                    </select>
                    </div>
                    </div>  

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">克隆方式</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="fangshi">
                    <option value="1">清除数据</option>
                    <option value="0">保留数据</option>
                    </select>
                    </div>
                    </div>  

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">站点URL</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="例如：http://zrv7.com" name="url" class="layui-input">
                    </div>
                    </div>
                                        
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">克隆秘钥</label>
                    <div class="layui-input-block">
                    <input type="text" placeholder="请联系对方站长获取" name="key" class="layui-input">
                    </div>
                    </div>

                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="kelong">&emsp;确认克隆&emsp;</button>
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
    form.on('submit(kelong)', function (data) {
        var leixing = $("select[name='leixing']").val();
        var fangshi = $("select[name='fangshi']").val();
        var url = $("input[name='url']").val();  
        var key = $("input[name='key']").val();  
        admin.btnLoading('[lay-filter="kelong"]',' ');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax.php?act=kelong",
            data : {leixing:leixing,fangshi:fangshi,url:url,key:key},
            dataType: "json",
            success: function(data) {
                layer.close(ii);
                admin.btnLoading('[lay-filter="kelong"]', false);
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
}elseif($id=='pwd'){
$title='修改密码';
require_once 'head.php';
?>
<div class="layui-fluid">
<div class="layui-card" id="loading">
<div class="layui-card-header">管理员账号密码配置</div>
<div class="layui-card-body">
<form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
<div class="layui-form-item">
<label class="layui-form-label">用户名</label>
<div class="layui-input-block">
<input type="text" name="user" value="<?php echo $conf['admin_user']; ?>" class="layui-input" /></div>
</div>

<div class="layui-form-item">
<label class="layui-form-label">旧密码</i></label>
<div class="layui-input-block">
<input type="text" name="oldpwd" class="layui-input" placeholder="旧密码" lay-required/>
</div>
<br/>


<div class="layui-form-item">
<label class="layui-form-label">
<i class="layui-icon layui-icon-password"></i>
</label>
<div class="layui-input-block">
<input type="text" name="newpwd" class="layui-input" placeholder="新密码，最少六位" id="newpwd" onfocus=" passwordClear()" onblur="pwdComplex(),passwordValidate()" onkeyup="pwdComplex()" lay-required/>
</div>
<br/>

<div class="layui-form-item">
<label class="layui-form-label">重输密码</label>
<div class="layui-input-block">
<input type="text" name="newpwd2" class="layui-input" placeholder="请重新输入新密码"/>
</div>
</div>

<div class="layui-progress layui-progress-big" lay-filter="demo" lay-showPercent="true">
<span class="cinnerprogress" id="innerprogress" lay-percent="0%">
</span>
</div>
<br>

<div class="layui-form-item layui-row layui-col-space10 ">
<div class="layui-col-md2">
<button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="account">&emsp;提交&emsp;</button></div>
<div class="layui-col-md2">
<button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置&emsp;</button></div>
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
    form.on('submit(account)', function (data) {
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        admin.btnLoading('[lay-filter="account"]',' 修改中');
        $.post('ajax.php?act=account', data.field, function (data) {
            layer.close(ii);
            admin.btnLoading('[lay-filter="account"]', false);
            if(data.code == 0){
                notice.msg(data.msg, {animateInside: true, icon: 1});
                        top.location.replace(location.href = './login.php');
            } else {
                notice.msg(data.msg, {animateInside: true, icon: 2});
            }
        });
        return false;
    });
});
</script>
<script>
layui.use(['form', 'element','jquery', 'admin', 'notice'], function () {
var form = layui.form;
var $ = layui.jquery;
var admin = layui.admin;
var notice = layui.notice;
var element = layui.element;
 $('#formreset').click(function () {
document.getElementById("formBasForm").reset();
notice.msg('重置表单成功！', {icon: 1});
});
 
 window.pwdComplex = function() //用于判断密码强度的
{
var pwdobj=document.getElementById("newpwd"); //获取密码输入框对象
var pwdprogress=document.getElementById("innerprogress"); //获取span标签对象
var regxs = new Array();//定义一个数组用于存放不同的正则表达式
regxs[0]=/[^a-zA-Z0-9_]/g;
regxs[1]=/[a-z]/g;
regxs[2]=/[0-9]/g;
regxs[3]=/[A-Z]/g;
var val = pwdobj.value;//获取用户输入的密码
var len = val.length;//获取用户输入的密码长度
var sec = 0; //定义一个变量用于存放密码强度
if (len >= 6) //用于判断用户输入的密码强度
{ // 至少六个字符
for (var i = 0; i < regxs.length; i++) //遍历所有正则表达式，检测用户输入的密码符合哪些正则表达式，如果符合则强度+1
{
if (val.match(regxs[i]))
{
sec++;
}
}
}
if(sec==0) //通过不同的密码强度调用不同的样式
{

//setAttribute("class", "className")中class是指改变class这个属性，所以要带引号，className是span标签的类名，也是对应的样式名
pwdprogress.setAttribute("class","layui-progress-bar");
element.progress('demo', '0%');
}
else if(sec==1)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-red");
element.progress('demo', '10%');
}
else if(sec==2)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-orange");
element.progress('demo', '40%');
}
else if(sec==3)
{

pwdprogress.setAttribute("class","layui-progress-bar layui-bg-blue");
element.progress('demo', '70%');
}
else if(sec==4)
{

pwdprogress.setAttribute("class","layui-progress-bar");
element.progress('demo', '100%');
}
}

});
</script>
<?php } ?>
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
$('#mailtest').click(function () {
var ii = notice.msg('正在执行中..', {icon: 4, close: true});
    $.ajax({
        type: "GET",
        url: "ajax.php?act=mailtest",
        dataType: "json",
        success: function(data) {
            notice.destroy();
            if (data.code == 0) {
                notice.msg(data.msg, {icon: 1});
            } else {
                notice.msg(data.msg, {icon: 2});
            }
        }
    });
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
    //采集图片选择
    form.on('select(collect_post_type)', function(data){
    if (data.value == 1) { //开关
      $("#collect_post_url").css("display","inherit");
    } else {
       $("#collect_post_url").css("display","none");
    }
  });
});
</script> 