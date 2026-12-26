<?php
$title='关于本站 - '.$conf['title'];
$keywords='关于本站,'.$conf['keywords'];
$description='关于本站,'.$conf['description'];
include("header.php");
$cntsort=$DB->count("SELECT count(*) from zrdao_sort_site WHERE 1");
$cntsite=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
$cntapply=$DB->count("SELECT count(*) from zrdao_site_apply WHERE 1");
$cntlink=$DB->count("SELECT count(*) from zrdao_link WHERE 1");
?>
<div class="container">
    <ul class="sort">
        <li><a href="./"><span>返回首页</span> <i class="fa fa-reply fa-fw"></i></a></li>

                </ul>
	<div class="card board">
		<span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
		<a href="./">导航首页</a>&nbsp;»&nbsp;<span>关于本站</span>	</div>
		

  <div class="card">
    <div class="card-head"><i class="fa fa-info-circle fa-fw"></i>本站简介</div>
    <div class="card-body content">
      <p>本站名称：<?php echo $conf['name']; ?></p>
      <p>本站标题：<?php echo $conf['title']; ?></p>      
      <p>本站关键：<?php echo $conf['keywords']; ?></p>
      <p>本站描述：<?php echo $conf['description']; ?></p>
      <p>本站域名：<?php echo $domain; ?></p>
    </div>
  </div>
  
  <div class="card">
    <div class="card-head"><i class="fa fa-pie-chart fa-fw"></i>网站统计</div>
    <div class="card-body content">
				<p>开设的分类：<b><?php echo $cntsort?></b> 个</p>
				<p>收录的站点：<b><?php echo $cntsite?></b> 个</p>
	            <p>待审核站点：<b><?php echo $cntapply?></b> 个</p>
				<p>已发布公告：<b>1</b> 条</p>
				<p>已交换友链：<b><?php echo $cntlink;?></b> 个</p>
				<p>本站成立于：<b><?php echo $conf['time'];?></b></p>
    </div>
  </div>
  
  <div class="card">
    <div class="card-head"><i class="fa fa-handshake-o fa-fw"></i>关于合作</div>
    <div class="card-body content">
      <p>1.由于本站不同于其他导航网，用户的活跃度 粘贴度 点击量都领先同行，所以广告价格偏高 但效果绝对不错。</p>
      <p>2.广告不提供试用，先付款并款到帐后开始投放广告。</p>      
      <p>3.本站不负责广告图片的制作，请自备图片，若实在不会 小编也可已粗糙技术为您代工！</p>
      <p>4.图片广告价格会不定期做适当调整，以上价格仅为参考 一般是不会变动的，但具体价格以咨询客服的价格为准。</p>
      <p>5.本网站以最低1个月起投，多月投放可适当优惠，投放日期最多不超过12个月。</p>
      <p>6.本站没有给广告刷IP的行为，请自行查看斟酌，如在外面造谣说本站刷IP被发现的，一律下掉广告不退款且永不接受合作！</p>   
      <p>7.本站不接受色情，政治等违反法律的广告！</p>
      <p>8.如小编在到期之前询问是否续费的 请尽快回复，72小时内若不回复，我们有权提前下掉广告。</p>       
    </div>
  </div>
  
<?php
include("footer.php");
?>