<?php

include("../common/common.php");
if($islogin==1){
}else sysmsg("您还未登录，请先登录",2,'./login.php',true);
//自定义时间
$thtime = date("Y-m-d").' 00:00:00';
$towtime = date("Y-m-d ".'00:00:00'."",strtotime(" -1 day"));
//统计
$zr1=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
$zr2=$DB->count("SELECT count(*) from zrdao_post WHERE 1");
$zr3=$DB->count("SELECT count(*) from zrdao_user WHERE 1");
$zr4=$DB->count("SELECT count(*) from zrdao_pay WHERE 1");
//待审
$zr5=$DB->count("SELECT count(*) from zrdao_check_site WHERE 1 ");
$zr6=$DB->count("SELECT count(*) from zrdao_check_post WHERE 1 ");
$zr7=$DB->count("SELECT count(*) from zrdao_check_link WHERE 1 ");
$zr8=$DB->count("SELECT count(*) from zrdao_check_ad WHERE 1 ");
//今日
$zr9=$DB->count("SELECT count(*) from zrdao_site where time > '$thtime'");
$zr10=$DB->count("SELECT count(*) from zrdao_post where time > '$thtime'");
$zr11=$DB->count("SELECT count(*) from zrdao_user where RegTime > '$thtime'");
$zr12=$DB->count("SELECT count(*) from zrdao_pay where addtime > '$thtime'");
//总统计
$ZR1=$DB->count("SELECT sum(view) from zrdao_site");
$ZR2=$DB->count("SELECT sum(view) from zrdao_post");
$ZR3=$DB->count("SELECT sum(view) from zrdao_ad");
$ZR4=$DB->count("SELECT sum(money) from zrdao_pay where status=1");
//昨天
$ZR5=$DB->count("SELECT count(*) from zrdao_site where time >= '$towtime'");
$ZR6=$DB->count("SELECT count(*) from zrdao_user where RrgTime >= '$towtime'");
//收录率
$shoulu=$zr9/$zr1*100;
$shoulu=substr($shoulu,0,2);
$bshoulu=$ZR5/$zr1*100;
$bshoulu=substr($bshoulu,0,2);
if ($shoulu>$bshoulu) {
   $shoulubi=$shoulu-$bshoulu;
   $siteclass='top';
   $sitetips='增长';
} else {
   $shoulubi=$bshoulu-$shoulu;
   $siteclass='bottom';
   $sitetips='下降';
}
//注册率
$zhuce=$zr11/$zr3*100;
$zhuce=substr($zhuce,0,2);
$bzhuce=$ZR6/$zr3*100;
$bzhuce=substr($bzhuce,0,2);
if ($zhuce>$bzhuce) {
   $zhucebi=$zhuce-$bzhuce;
   $zhuceclass='top';
   $zhucetips='增长';
} else {
   $zhucebi=$bzhuce-$zhuce;
   $zhuceclass='bottom';
   $zhucetips='下降';
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="renderer" content="webkit">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">
  <link rel="stylesheet" href="../assets/libs/layui/css/layui.css" media="all">
  <link rel="stylesheet" href="../assets/layuiadmin/admin.css" media="all">
  <link rel="stylesheet" href="../assets/module/admin.css?v=318"/>
</head>
<body>
    <div class="layui-fluid">
    <div class="layui-row layui-col-space15">
      <div class="layui-col-md8">
        <div class="layui-row layui-col-space15">
          <div class="layui-col-md6">
            <div class="layui-card">
              <div class="layui-card-header">快捷方式</div>
              <div class="layui-card-body">
                
                <div class="layui-carousel layadmin-carousel layadmin-shortcut" id="Set">
                  <div carousel-item>
                    <ul class="layui-row layui-col-space10">
                      <li class="layui-col-xs3">
                       <a ew-href="site_list.php?id=add_site">                      
                          <i class="layui-icon layui-icon-auz"></i>
                          <cite>添加站点</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="post_list.php?id=add">
                          <i class="layui-icon layui-icon-read"></i>
                          <cite>发布文章</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="user_list.php?id=add">
                          <i class="layui-icon layui-icon-user"></i>
                          <cite>添加用户</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="link_list.php?id=add">
                          <i class="layui-icon layui-icon-theme"></i>
                          <cite>添加友链</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="nav_list.php?id=add">
                          <i class="layui-icon layui-icon-find-fill"></i>
                          <cite>添加导航</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="ad_list.php?id=add">
                          <i class="layui-icon layui-icon-survey"></i>
                          <cite>添加广告</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="md_list.php?id=add">
                          <i class="layui-icon layui-icon-diamond"></i>
                          <cite>添加名单</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="collect_list.php?id=task">
                          <i class="layui-icon layui-icon-fire"></i>
                          <cite>采集任务</cite>
                        </a>
                      </li>
                    </ul>
                    <ul class="layui-row layui-col-space10">
                      <li class="layui-col-xs3">
                        <a ew-href="set_zrdao.php?id=config">
                          <i class="layui-icon layui-icon-set"></i>
                          <cite>系统配置</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="user_list.php?id=set">
                          <i class="layui-icon layui-icon-water"></i>
                          <cite>用户配置</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="ad_list.php?id=set">
                          <i class="layui-icon layui-icon-engine"></i>
                          <cite>广告配置</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="set_zrdao.php?id=email">
                          <i class="layui-icon layui-icon-email"></i>
                          <cite>邮箱发信</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="set_zrdao.php?id=pay">
                          <i class="layui-icon layui-icon-rmb"></i>
                          <cite>支付接口</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="set_zrdao.php?id=template">
                          <i class="layui-icon layui-icon-templeate-1"></i>
                          <cite>更换模板</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="zrnb_zrdao.php?id=update">
                          <i class="layui-icon layui-icon-about"></i>
                          <cite>版本检测</cite>
                        </a>
                      </li>
                      <li class="layui-col-xs3">
                        <a ew-href="set_zrdao.php?id=kelong">
                          <i class="layui-icon layui-icon-fonts-clear"></i>
                          <cite>站点克隆</cite>
                        </a>
                      </li>
                    </ul>
                    
                  </div>
                </div>
                
              </div>
            </div>
          </div>
         <div class="layui-col-md6">
          <div class="layui-card">
            <div class="layui-card-header">网站数据</div>
            <div class="layui-card-body">

              <div class="layui-carousel layadmin-carousel layadmin-backlog" id="View">
                <div carousel-item>
                  <ul class="layui-row layui-col-space10">
                    <li class="layui-col-xs6">
                      <a ew-href="site_list.php" class="layadmin-backlog-body">
                        <h3>站点统计</h3>
                        <p><cite><?php echo $zr1;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a ew-href="post_list.php" class="layadmin-backlog-body">
                        <h3>文章统计</h3>
                        <p><cite><?php echo $zr2;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a ew-href="user_list.php" class="layadmin-backlog-body">
                        <h3>用户统计</h3>
                        <p><cite><?php echo $zr3;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                        <a ew-href="list.php?id=pay" class="layadmin-backlog-body">
                        <h3>订单统计</h3>
                        <p><cite><?php echo $zr4;?></cite></p>
                      </a>
                    </li>
                  </ul>
                  <ul class="layui-row layui-col-space10">
                    <li class="layui-col-xs6">
                      <a ew-href="site_list.php?id=apply" class="layadmin-backlog-body">
                        <h3>待审站点</h3>
                        <p><cite style="color: #FF5722;"><?php echo $zr5;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a ew-href="post_list.php?id=apply" class="layadmin-backlog-body">
                        <h3>待审文章</h3>
                        <p><cite style="color: #FF5722;"><?php echo $zr6;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a ew-href="link_list.php?id=apply" class="layadmin-backlog-body">
                        <h3>待审友链</h3>
                        <p><cite style="color: #FF5722;"><?php echo $zr7;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a ew-href="ad_list.php?id=apply" class="layadmin-backlog-body">
                        <h3>待审广告</h3>
                        <p><cite style="color: #FF5722;"><?php echo $zr8;?></cite></p>
                      </a>
                    </li>
                  </ul>
                  
                  <ul class="layui-row layui-col-space10">
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('今日新增站点-24H', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>今日站点</h3>
                        <p><cite style="color: blue;"><?php echo $zr9;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('今日新增文章-24H', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>今日文章</h3>
                        <p><cite style="color: blue;"><?php echo $zr10;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('今日新增用户-24H', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>今日注册</h3>
                        <p><cite style="color: blue;"><?php echo $zr11;?></cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('今日新增订单-24H', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>今日订单</h3>
                        <p><cite style="color: blue;"><?php echo $zr12;?></cite></p>
                      </a>
                    </li>
                  </ul>

                  <ul class="layui-row layui-col-space10">
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('全站总站点访问量', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>站点总访问量</h3>
                        <p><cite style="color: orange;">
                        <?php
                        if (!$ZR1) {
                        echo '0';
                        } else {
                        echo $ZR1;
                        }
                        ?>
                        </cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('全站总文章访问量', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>文章总访问量</h3>
                        <p><cite style="color: orange;">
                        <?php
                        if (!$ZR2) {
                        echo '0';
                        } else {
                        echo $ZR2;
                        }
                        ?>
                        </cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('广告总点击量', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>广告总点击量</h3>
                        <p><cite style="color: orange;">
                        <?php
                        if (!$ZR3) {
                        echo '0';
                        } else {
                        echo $ZR3;
                        }
                        ?>
                          </cite></p>
                      </a>
                    </li>
                    <li class="layui-col-xs6">
                      <a href="javascript:;" onclick="layer.tips('全站总交易额', this, {tips: 1});" class="layadmin-backlog-body">
                        <h3>全站总交易额</h3>
                        <p><cite style="color: orange;">
                        <?php
                        if (!$ZR4) {
                        echo '0';
                        } else {
                        echo $ZR4;
                        }
                        ?>
                        </cite></p>
                      </a>
                    </li>
                  </ul>
                  
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="layui-col-md12">
          <div class="layui-card">
            <div class="layui-card-header">数据概览</div>
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">浏览器访问分布</li>
                  <li>今日访客分布</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  请等待4.0版本
                  </div>
                  
                  <div class="layui-tab-item">
                  请等待4.0版本更新
                  </div>
                </div>
            </div>
          </div>

            <div class="layui-card">
              <div class="layui-card-header">快捷概览</div>
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">站点浏览</li>
                  <li>文章浏览</li>
                  <li>广告点击</li>
                  <li>用户余额</li>
                  <li>收益排行</li>
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  <table id="Site"></table>
                  </div>
                  
                  <div class="layui-tab-item">
                  <table id="Post"></table>
                  </div>
                  
                  <div class="layui-tab-item">
                  <table id="Ad"></table>
                  </div>
                  
                  <div class="layui-tab-item">
                  <table id="User"></table>
                  </div>
                  
                  <div class="layui-tab-item">
                  <table id="Pay"></table>
                  </div>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

            
      <div class="layui-col-md4">
        <div class="layui-card">
          <div class="layui-card-header">版本信息</div>
          <div class="layui-card-body layui-text">
            <table class="layui-table">
              <colgroup>
                <col width="100">
                <col>
              </colgroup>
              <tbody>
                <tr>
                  <td>当前版本</td>
                  <td>
                      <?php echo ZR_VERSION; ?>
                  </td>
                </tr>
                <tr>
                  <td>更新时间</td>
                  <td>
                      <?php echo UPDATE_TIME; ?>
                 </td>
                </tr>
                <tr>
                  <td>功能简介</td>
                  <td>功能强/模板多/自定义</td>
                </tr>
                <tr>
                  <td>获取渠道</td>
                  <td style="padding-bottom: 0;">
                    <div class="layui-btn-container">
                    <a ew-href="http://zrv7.com/user" class="layui-btn layui-btn-sm layui-btn-danger">代理登录</a>
                    <a href="http://zrv7.com" target="_blank" class="layui-btn layui-btn-sm">前往官网</a>
                   </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
<div class="layui-card">
	<div class="layui-card-header">安全中心</div>
	<div class="layui-card-body">
		<table class="layui-table layui-text">
			<colgroup>
				<col width="90">
				<col>
			</colgroup>
			<tbody>
				<?php
$sec_msg = sec_check();
foreach($sec_msg as $row){
$rows=explode("&nbsp;",$row);
echo '<tr><td>'.$rows[0].'</td><td>'.$rows[1].'</td></tr>';
}
if(count($sec_msg)==0)echo ' <tr><td><span class="layui-btn layui-btn-sm layui-btn-common-green">正常</span></td><td>暂未发现网站安全问题</td></tr>';
?>
			</tbody>
		</table>
	</div>
</div>
        
        <div class="layui-card">
          <div class="layui-card-header">效果报告</div>
          <div class="layui-card-body layadmin-takerates">
            <div class="layui-progress" lay-showPercent="yes">
              <h3>收录率（日同比 <?php echo $shoulubi.'%'?> <span class="layui-edge layui-edge-<?php echo $siteclass?>" lay-tips="<?php echo $sitetips?>" lay-offset="-15"></span>）</h3>
              <div class="layui-progress-bar" lay-percent="<?php echo $shoulu.'%'?>"></div>
            </div>
            <div class="layui-progress" lay-showPercent="yes">
              <h3>注册率（日同比 <?php echo $zhucebi.'%'?> <span class="layui-edge layui-edge-<?php echo $zhuceclass?>" lay-tips="<?php echo $zhucetips?>" lay-offset="-15"></span>）</h3>
              <div class="layui-progress-bar" lay-percent="<?php echo $zhuce.'%'?>"></div>
            </div>
          </div>
        </div>
        
<div class="layui-card">
	<div class="layui-card-header">官方信息</div>
	<div class="layui-card-body">

		<div class="console-user-group">
			<img src="https://q2.qlogo.cn/headimg_dl?dst_uin=2937978586&spec=100" class="console-user-group-head" alt="" />
			<div class="console-user-group-name">孜然</div>
			<div class="console-user-group-desc">项目负责人</div>
			<span class="layui-badge layui-badge-green">在线</span>
		</div>

		<div class="console-user-group">
			<img src="https://q2.qlogo.cn/headimg_dl?dst_uin=85762836&spec=100" class="console-user-group-head" alt="" />
			<div class="console-user-group-name">岚悬</div>
			<div class="console-user-group-desc">项目合作</div>
			<span class="layui-badge layui-badge-green">在线</span>
		</div>

	</div>
</div>

<div class="layui-card">
	<div class="layui-card-header">官方程序</div>
	<div class="layui-card-body">
		<div class="layui-carousel admin-carousel admin-news" id="workplaceNewsCarousel">
			<div carousel-item>
				<div>

					<a href="http://zrv7.com" target="_blank" style="color:#fff;background-color: #009688;background-image: linear-gradient(to right,#009688,#5fb878);">
						孜然导航 - 孜然第一个经典作品</a>
				</div>

				<div>
					<a href="http://zrv7.com" target="_blank" style="color:#fff;background-color: #009fde;background-image: linear-gradient(to right,#009fde,#00beff);">
						孜然授权 - 多权限多功能快捷授权系统</a>
				</div>

			</div>
		</div>
	</div>
</div>

        <div class="layui-card">
        <div class="layui-card-header">
          公告必知
         <a  onclick="layer.msg('清理一下缓存就看到的新公告啦！！',{icon:6})"class="layui-badge layui-bg-blue layuiadmin-badge">公告没更新？</a>
        </div>
        <div class="layui-card-body layuiadmin-card-list">
        ✌︎( ᐛ )✌︎官方群：678484243
          <hr><p>
            阅读<span class="layuiadmin-span-color">已有：9999+ <i class="layui-icon"></i></span>
          </p>
        </div>
      </div>
    </div>
 </div>
 </div>
<!-- js部分 -->
<script type="text/javascript" src="../../assets/libs/layui/layui.js"></script>
<script type="text/javascript" src="../../assets/js/common.js?v=318"></script>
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
            elem: '#Site',
            url: 'ajax.php?act=SiteList',
            text: {none: '未查询到相关的站点浏览ʕ ᵔᴥᵔ ʔ'},
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'view', title: '总浏览', minWidth:90 , sort: true},
                {field: 'id', title: 'ID', minWidth:90 , sort: true},
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'url', title: '链接', minWidth:90 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true}
            ]]
        });
        tableIns = table.render({
            elem: '#Post',
            url: 'ajax.php?act=PostList',
            text: {none: '未查询到相关的文章浏览ʕ ᵔᴥᵔ ʔ'},
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'view', title: '总浏览', minWidth:90 , sort: true},
                {field: 'id', title: 'ID', minWidth:90 , sort: true},
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true}
            ]]
        });
        tableIns = table.render({
            elem: '#Ad',
            url: 'ajax.php?act=AdList',
            text: {none: '未查询到相关的广告点击ʕ ᵔᴥᵔ ʔ'},
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'view', title: '总点击', minWidth:90 , sort: true},
                {field: 'id', title: 'ID', minWidth:90 , sort: true},
                {field: 'title', title: '标题', minWidth:90 , sort: true},
                {field: 'url', title: '链接', minWidth:90 , sort: true},
                {field: 'leixing', title: '广告类型', minWidth:150 , sort: true},
                {field: 'time', title: '操作时间', minWidth:160 , sort: true}
            ]]
        });
        tableIns = table.render({
            elem: '#User',
            url: 'ajax.php?act=UserList',
            text: {none: '未查询到相关的用户余额ʕ ᵔᴥᵔ ʔ'},
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'rmb', title: '总余额', minWidth:90 , sort: true},
                {field: 'uid', title: 'UID', minWidth:90 , sort: true},
                {field: 'user', title: '用户名', minWidth:90 , sort: true},
                {field: 'power', title: '权限', minWidth:100 , sort: true},
                {field: 'LogTime', title: '登录时间', minWidth:160 , sort: true}
            ]]
        });
        tableIns = table.render({
            elem: '#Pay',
            url: 'ajax.php?act=PayList',
            text: {none: '未查询到相关的收益排行ʕ ᵔᴥᵔ ʔ'},
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {field: 'money', title: '总支付', minWidth:90 , sort: true},
                {field: 'id', title: 'ID', minWidth:90 , sort: true},
                {field: 'user', title: '用户', minWidth:90 , sort: true},
                {field: 'name', title: '商品', minWidth:90 , sort: true},
                {field: 'type', title: '方式', minWidth:90 , sort: true},
                {field: 'status', title: '支付状态', minWidth:120 , sort: true},
                {field: 'addtime', title: '操作时间', minWidth:160 , sort: true}
            ]]
        });
    });
</script>
<script>
layui.use(['layer', 'carousel', 'element'], function () {
var $ = layui.jquery;
var layer = layui.layer;
var carousel = layui.carousel;
var device = layui.device();
var othis = $(this);
// 快捷工具
carousel.render({
elem: '#Set',
width: '100%',
arrow: 'none',
interval: othis.data('interval'),
autoplay: othis.data('autoplay') === true,
trigger: (device.ios || device.android) ? 'click' : 'hover',
anim: othis.data('anim')
});
layui.define(function(exports){
// 数据一览
carousel.render({
elem: '#View',
width: '100%',
arrow: 'none',
interval: othis.data('interval'),
autoplay: othis.data('autoplay') === true,
trigger: (device.ios || device.android) ? 'click' : 'hover',
anim: othis.data('anim')
});
});
// 渲染轮播
carousel.render({
elem: '#workplaceNewsCarousel',
width: '100%',
height: '70px',
arrow: 'none',
autoplay: true,
trigger: device.ios || device.android ? 'click' : 'hover',
anim: 'fade'
});
});
</script>
    <style>
        /** 应用快捷块样式 */
        .console-app-group {
            padding: 16px;
            border-radius: 4px;
            text-align: center;
            background-color: #fff;
            cursor: pointer;
            display: block;
        }

        .console-app-group .console-app-icon {
            width: 32px;
            height: 32px;
            line-height: 32px;
            margin-bottom: 6px;
            display: inline-block;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            font-size: 32px;
            color: #69c0ff;
        }

        .console-app-group:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, .08);
        }

        /** //应用快捷块样式 */

        /** 小组成员 */
        .console-user-group {
            position: relative;
            padding: 10px 0 10px 60px;
        }

        .console-user-group .console-user-group-head {
            width: 32px;
            height: 32px;
            position: absolute;
            top: 50%;
            left: 12px;
            margin-top: -16px;
            border-radius: 50%;
        }

        .console-user-group .layui-badge {
            position: absolute;
            top: 50%;
            right: 8px;
            margin-top: -10px;
        }

        .console-user-group .console-user-group-name {
            line-height: 1.2;
        }

        .console-user-group .console-user-group-desc {
            color: #8c8c8c;
            line-height: 1;
            font-size: 12px;
            margin-top: 5px;
        }

        /** 卡片轮播图样式 */
        .admin-carousel .layui-carousel-ind {
            position: absolute;
            top: -41px;
            text-align: right;
        }

        .admin-carousel .layui-carousel-ind ul {
            background: 0 0;
        }

        .admin-carousel .layui-carousel-ind li {
            background-color: #e2e2e2;
        }

        .admin-carousel .layui-carousel-ind li.layui-this {
            background-color: #999;
        }

        /** 广告位轮播图 */
        .admin-news .layui-carousel-ind {
            height: 45px;
        }

        .admin-news a {
            display: block;
            line-height: 70px;
            text-align: center;
        }

        /** 最新动态时间线 */
        .layui-timeline-dynamic .layui-timeline-item {
            padding-bottom: 0;
        }

        .layui-timeline-dynamic .layui-timeline-item:before {
            top: 16px;
        }

        .layui-timeline-dynamic .layui-timeline-axis {
            width: 9px;
            height: 9px;
            left: 1px;
            top: 7px;
            background-color: #cbd0db;
        }

        .layui-timeline-dynamic .layui-timeline-axis.active {
            background-color: #0c64eb;
            box-shadow: 0 0 0 2px rgba(12, 100, 235, .3);
        }

        .dynamic-card-body {
            box-sizing: border-box;
            overflow: hidden;
        }

        .dynamic-card-body:hover {
            overflow-y: auto;
            padding-right: 9px;
        }

        /** 优先级徽章 */
        .layui-badge-priority {
            border-radius: 50%;
            width: 20px;
            height: 20px;
            padding: 0;
            line-height: 18px;
            border-width: 2px;
            font-weight: 600;
        }
    </style>
<script>
layui.use(['form', 'notice'], function () {
        var $ = layui.jquery;
        var form = layui.form;
        var notice = layui.notice;
        $.ajax({
		type : 'GET',
		url : 'ajax.php?act=msg',
		dataType : 'json',
		success : function(data) {
		if (data.code==1) {
		if(data.site>0){
          notice.info({
          title: '待审站点',
          message: '<a ew-href="site_list.php?id=apply" ew-title="待审站点">您有<b>'+data.site+'</b>个待审站点！</a>'
          });
		}
		if(data.post>0){
          notice.info({
          title: '待审文章',
          message: '<a ew-href="post_list.php?id=apply" ew-title="待审文章">您有<b>'+data.post+'</b>篇待审文章！</a>'
          });
		}
		if(data.link>0){
          notice.info({
          title: '待审友链',
          message: '<a ew-href="link_list.php?id=apply" ew-title="待审友链">您有<b>'+data.link+'</b>个待审友链！</a>'
          });
		}
		if(data.ad>0){
          notice.info({
          title: '待审广告',
          message: '<a ew-href="ad_list.php?id=apply" ew-title="待审广告">您有<b>'+data.ad+'</b>个待审广告！</a>'
          });
		}
		}
		},
		error:function(data){
            notice.msg('获取信息通知失败！<br>请稍后刷新界面重试...', {icon: 2});
			return false;
		}
	});
});
</script>
</body>
</html>