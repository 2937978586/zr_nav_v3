<?php
require_once 'head.php';
$id=isset($_GET['id'])?$_GET['id']:null;
?>
<?php 
if($id=='add'){
$title='添加广告';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">添加广告</div>
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
                <div class="layui-form-item">
                    <label class="layui-form-label">广告标题</label>
                    <div class="layui-input-block">
                    <input type="text" name="title" placeholder="请输入广告的标题" class="layui-input" />
                    </div>
                </div>

                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告类型</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="leixing" lay-filter="leixing">
                    <option value="1">文字广告</option>
                    <option value="2">图片广告</option>
                    </select>
                    </div>
                    </div>
                    
                <div class="layui-form-item">
                    <label class="layui-form-label">跳转链接</label>
                    <div class="layui-input-block">
                    <input type="text" name="url" placeholder="请输入广告跳转的链接" class="layui-input" />
                    </div>
                </div>
                
                <div id="img" style="display:none">
           <div class="layui-form-item">
                <label class="layui-form-label">封面地址</label>
                <div class="layui-input-block">    
                <input type="file" id="file" onchange="fileUpload()" style="display:none;"/>
                <input type="text" class="layui-input" id="shopimg" name="img" placeholder="填写图片URL，没有请留空" style="padding-right: 80px;">    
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
                    <option value="1">网站首页</option>
                    <option value="2">申请收录</option>
                    <option value="3">搜索结果</option>
                    <option value="4">站点详细</option>
                    <option value="5">站点分类</option>
                    <option value="6">文章详细</option>
                    <option value="7">文章分类</option>
                    </select>
                    </div>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">到期时间</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="timetype" lay-filter="time">
                    <option value="2">永久</option>
                    <option value="1">月费</option>
                    <option value="3">自定义</option>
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
                    
                   <div id="zdy" style="display:none">
                   <div class="layui-form-item">
                   <label class="layui-form-label">自定义时间</label>
                   <div class="layui-input-block">
                   <input type="text" name="zdy" id="test" placeholder="填写到期时间" class="layui-input icon-date" autocomplete="off" required/>
                   </div>
                   </div>
                   </div>
                    
           <div class="layui-form-item" pane>
           <label class="layui-form-label">广告状态</label>
           <div class="layui-input-block">
           <input type="radio" name="type" value="1" title="显示" checked>
           <input type="radio" name="type" value="0" title="隐藏">
           </div>
           </div>
                  
              <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                    <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加广告&emsp;</button>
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
		url: "ajax/ad_ajax.php?act=ad_img",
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
        var timetype = $("select[name='timetype']").val();        
        var zdy = $("input[name='zdy']").val();
        var quantity = $("input[name='quantity']").val();
        var type = $("input[name='type']:checked").val();
        admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.ajax({
            type: "POST",
            url: "ajax/ad_ajax.php?act=add",
            data : {title:title,leixing:leixing,url:url,img:img,weizhi:weizhi,timetype:timetype,zdy:zdy,quantity:quantity,type:type},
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
            if(data.value == 1){
		        $("#quantity").css("display","inherit");
         	}else{
		        $("#quantity").css("display","none");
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
} else if ($id=='set') {
$title='广告配置';
?>
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">广告配置</div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">基础配置</li>
                  <li>文字价格</li>
                  <li>图片价格</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告审核</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="ad_check" default="<?php echo $conf['ad_check']; ?>" lay-filter="check">
                    <option <?php echo $conf['ad_check'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['ad_check'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
	                <pre>用于站长在后台审核广告安全性是否适合过审（不建议开启，不然客户付款之后没广告位会以为你跑路了）</pre>
                    </div>
                    <div id="ad_check"
                    <?php
                    if ($conf['ad_check'] == 1) {
                    } else {
                    echo 'style="display:none"';
                    }
                    ?>
                    >
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">游客审核</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="ad_check_youke" default="<?php echo $conf['ad_check_youke']; ?>">
                    <option <?php echo $conf['ad_check_youke'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['ad_check_youke'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">用户审核</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="ad_check_user" default="<?php echo $conf['ad_check_user']; ?>">
                    <option <?php echo $conf['ad_check_user'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['ad_check_user'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
                    </div>
                    </div>
                    
                    <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">广告跳转</label>
                    <div class="layui-input-block">
                    <select class="layui-input" name="ad_tz" default="<?php echo $conf['ad_tz']; ?>">
                    <option <?php echo $conf['ad_tz'] == 0 ? 'selected ' : '' ?>value="0">关闭</option>
                    <option <?php echo $conf['ad_tz'] == 1 ? 'selected ' : '' ?>value="1">开启</option>
                    </select>
                    </div>
	                <pre>开启后则开启统计广告点击量，并且会生成一个外链</pre>
                    </div>
                    
                    
                  </div>
                  
                  <div class="layui-tab-item">
    
                   <div class="layui-form-item">
                   <label class="layui-form-label">月费价格</label>
                   <div class="layui-input-block">
                   <input type="text" name="text_moon" placeholder="填写续费月份的价格" value="<?php echo $conf['text_moon']; ?>" class="layui-input"/>
                   </div>
                   </div>
                  
                   <div class="layui-form-item">
                   <label class="layui-form-label">永久价格</label>
                   <div class="layui-input-block">
                   <input type="text" name="text_permanent" placeholder="填写永久费用的价格" value="<?php echo $conf['text_permanent']; ?>" class="layui-input"/>
                   </div>
                   </div>
                  
                  
                  </div>

                  
                  <div class="layui-tab-item">
                <div class="layui-card-body" style="padding: 0;min-height: 216px;">
                    <div class="layui-tab layui-tab-vertical">
                        <ul class="layui-tab-title">
                            <li class="layui-this"><i class="layui-icon layui-icon-home"></i>首页广告</li>
                            <li><i class="layui-icon layui-icon-auz"></i>申请收录</li>
                            <li><i class="layui-icon layui-icon-fire"></i>搜索结果</li>
                            <li><i class="layui-icon layui-icon-light"></i>站点详细</li>
                            <li><i class="layui-icon layui-icon-diamond"></i>站点分类</li>
                            <li><i class="layui-icon layui-icon-read"></i>文章详细</li>
                            <li><i class="layui-icon layui-icon-water"></i>文章分类</li>
                        </ul>
                        <div class="layui-tab-content">
                        

                        <div class="layui-tab-item layui-show">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                         
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_home_moon" value="<?php echo $conf['ad_img_home_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：88" name="ad_img_home_permanent" value="<?php echo $conf['ad_img_home_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>

                           
                        </div>
                        </div>


                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：10" name="ad_img_apply_moon" value="<?php echo $conf['ad_img_apply_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：50" name="ad_img_apply_permanent" value="<?php echo $conf['ad_img_apply_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>

                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：5" name="ad_img_such_moon" value="<?php echo $conf['ad_img_such_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_such_permanent" value="<?php echo $conf['ad_img_such_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>

                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：5" name="ad_img_site_moon" value="<?php echo $conf['ad_img_site_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_site_permanent" value="<?php echo $conf['ad_img_site_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>

                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：5" name="ad_img_sites_moon" value="<?php echo $conf['ad_img_sites_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_sites_permanent" value="<?php echo $conf['ad_img_sites_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>
                        
                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：5" name="ad_img_post_moon" value="<?php echo $conf['ad_img_post_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_post_permanent" value="<?php echo $conf['ad_img_post_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>

                        <div class="layui-tab-item">                        
                         <div class="layui-row" style="float: left;width: 100%;">
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">月费价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：5" name="ad_img_posts_moon" value="<?php echo $conf['ad_img_posts_moon']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           <div class="layui-col-md6">
                              <div class="layui-form-item layui-form-text">
                              <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">永久价格</label>
                              <div class="layui-input-block">
                              <input type="text" placeholder="例如：30" name="ad_img_posts_permanent" value="<?php echo $conf['ad_img_posts_permanent']; ?>" class="layui-input">
                              </div>
                              </div>
                           </div>
                           
                        </div>
                        </div>

                            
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
         form.on('select(check)', function(data){
            if(data.value == 1){
                $("#ad_check").css("display","inherit");
            }else{
                $("#ad_check").css("display","none");
            }
        });
});
</script>
<?php
} else if ($id=='apply') {
$title='广告审核';
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_check_ad WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个待审广告";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">待审广告列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">广告标题</option>
                      <option value="3">广告链接</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加广告</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="ApplyTable"></table>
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
            elem: '#ApplyTable',
            url: 'ajax/ad_ajax.php?act=ApplyList',
            text: {none: '未查询到相关的待审广告ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'url', title: '广告链接', minWidth:120 , sort: true},
                {field: 'title', title: '广告标题', minWidth:120 , sort: true},
                {field: 'leixing', title: '广告类型', minWidth:120 , sort: true},
                {field: 'weizhi', title: '广告位置', minWidth:120 , sort: true},
                {field: 'editime', title: '到期时间', minWidth:160 , sort: true},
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个待审广告吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/ad_ajax.php?act=apply_del&id='+id,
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
  title:'审核广告 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=check_ad&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加广告',
  area:['95%','95%'],
  content: 'ad_list.php?id=add'
}); 
}
</script>
<?php
} else {
$sql = " 1";
$numrows = $DB->count("SELECT count(*) from zrdao_ad WHERE 1");
$con = "共有 <b>" . $numrows . "</b> 个广告";
?>
<div class="layui-fluid">
    <div class="layui-card">
      <div class="layui-card-header">广告列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?php echo $conf['name'];?></b> <?php echo $con?></blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                      <select name="type" class="layui-input" style="width: 100%;">
                      <option value="0">综合查询</option>
                      <option value="1">上级用户</option>
                      <option value="2">广告标题</option>
                      <option value="3">广告链接</option>
                      </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn icon-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i>搜索</button>
                        <a onclick="add()" class="layui-btn icon-btn"><i class="layui-icon layui-icon-addition"></i>添加广告</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="AdTable"></table>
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
		url : 'ajax/ad_ajax.php?act=type&id='+data.value+'&type='+1,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		    notice.msg('广告已显示', {icon: 1});
		},
		error:function(data){
		    notice.msg('服务器错误', {icon: 2});
			return false;
		}
	});
   }else{
 $.ajax({
		type : 'GET',
		url : 'ajax/ad_ajax.php?act=type&id='+data.value+'&type='+0,
		dataType : 'json',
		success : function(d) {
		    notice.destroy();
		     notice.msg('广告已隐藏', {icon: 1});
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
            elem: '#AdTable',
            url: 'ajax/ad_ajax.php?act=AdList',
            text: {none: '未查询到相关的广告ʕ ᵔᴥᵔ ʔ'},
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
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'url', title: '广告链接', minWidth:120 , sort: true},
                {field: 'title', title: '广告标题', minWidth:120 , sort: true},
                {field: 'leixing', title: '广告类型', minWidth:120 , sort: true},
                {field: 'weizhi', title: '广告位置', minWidth:120 , sort: true},
                {field: 'view', title: '点击', minWidth:105 , sort: true},
                {field: 'type', title: '状态', minWidth:105 , sort: true},
                {field: 'editime', title: '到期时间', minWidth:160 , sort: true},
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
        var confirmobj = parent.layui.admin.confirm('你确实要删除这个广告吗？', {
            icon: 3, btn: ['确定','取消']
        }, function(){
            parent.layer.close(confirmobj);
            admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type : 'GET',
                url : 'ajax/ad_ajax.php?act=del&id='+id,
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
  title:'编辑广告 - ID:'+id,
  area:['95%','95%'],
  content: 'edi_zrdao.php?edi=ad&id='+id
}); 
}
//添加弹窗
window.add = function(id){
layer.open({
  type: 2, 
  anim: 0,
  maxmin: true,
  title:'添加广告',
  area:['95%','95%'],
  content: 'ad_list.php?id=add'
}); 
}
</script>
<?php } ?>