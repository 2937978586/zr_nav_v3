<?php
/*
Name:孜然导航系统
Qq:2937978586
*/
$id = $_GET['id'];
$row_list = $DB->get_row("select * from zrdao_site where id='" . $id . "' and type=1 limit 1");
$sort = $DB->get_row("select * from zrdao_sort_site where id='" . $row_list['sortid'] . "' and type=1 limit 1");
if (!$row_list or $conf['site']==0) {
echo "<script language='javascript'>window.location.href='../404.html';</script>";
}
$date = date("Y-m-d",time());
$datem = date("Y-m",time());
$zero1=strtotime($date);
$zero2=strtotime($datem);
if($row_list != 0){
$rdate=$row_list['date'];
$datey=$row_list['datem'];
$zero11=strtotime($rdate);
$zero22=strtotime($datey);
if($zero1==$zero11 and $zero2==$zero22 ){
$DB->query("update zrdao_site set view = view+".$conf['view']." , moon = moon+".$conf['view']." , day = day+".$conf['view']." where id='$id' ");
}
elseif($zero11 < $zero1 and $zero2==$zero22 ){
$DB->query("update zrdao_site set view = view+".$conf['view']." , moon = moon+".$conf['view']." , day = 1 , date = '$date' where id='$id' ");
}
elseif($zero2 > $zero22 ){
$DB->query("update zrdao_site set view = view+".$conf['view']." , moon = 1 , day = 1  , date = '$date' , datem = '$datem' where id='$id' ");
}
else{
$DB->query("update zrdao_site set view = view+".$conf['view']." where id='$id' ");
} 
} 
preg_match("/^(http:\/\/|https:\/\/)?([^\/]+)/i", $row_list['url'], $matches); 
$web = $matches[2]; 
$title=$row_list['title'];
$keywords=$row_list['keywords'];
$description=$row_list['description'];
include("header.php");
//获取星级
function getStarNum($view) {
   $grade=$view >=50 ? 5 : floor($view / 10);
    echo $grade;
}
if ($conf['site_tz']==0) {
   $GoUrl=$row_list['url'];
   $KuaiUrl='';
} else { //开启
   $GoUrl='../goto.php?url='.$row_list['url'];
   $KuaiUrl='../goto.php?url=';
}
?>
<div class="container">
<div class="card board">
<span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
<a href="./">导航首页</a>&nbsp;»&nbsp;<a title="<?php echo $sort['sortname'];?>" href="<?php echo "../sort_{$row_list['sortid']}.html";?>"><?php echo $sort['sortname'];?></a>&nbsp;»&nbsp;<span><?php echo $row_list['title'];?></span>
</div>
    <div class="card">
      <div class="card-body">
        <div class="site-main">
          <span class="title"><?php echo $row_list['title']; ?></span>
          <span class="oz-xs-12 oz-sm-6 oz-lg-4">今日点击：<?php echo $row_list['day'];?>次</span>
          <span class="oz-xs-12 oz-sm-6 oz-lg-4">本月点击：<?php echo $row_list['moon'];?>次</span>
          <span class="oz-xs-12 oz-sm-6 oz-lg-4">累计点击：<?php echo $row_list['view'];?>次</span>
          <span class="oz-xs-12 oz-sm-6 oz-lg-4">站点域名：<?php echo $web; ?></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">站点星级：<img class="lazy-load" src="<?php echo MuBanUrl; ?>images/star/<?php getStarNum($row_list['view']); ?>.png" alt=""></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">收录日期：<?php echo $row_list['time'];?></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">备案信息：
          <?php
          if (!$row_list['icp']) {
          echo '暂无备案';
          } else {
          echo $row_list['icp'];
          }
          ?>
          </span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">站长ＱＱ：<?php if(!empty($row_list['qq'])) { ?>
              <a title="<?php echo $row_list['qq']; ?>" href="http://wpa.qq.com/msgrd?v=3&uin=<?php echo $row_list['qq']; ?>&site=qq&menu=yes" target="_blank"><?php echo $row_list['qq']; ?></a>
              <?php } else {
                  echo '暂无';
              } ?></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">所属分类：<a href="<?php echo "../sort_{$row_list['sortid']}.html";?>"><?php echo $sort['sortname'];?></a></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">百度权重：<a href="https://baidurank.aizhan.com/baidu/<?php echo $web; ?>/" target="_blank"><img class="lazy-load" src="https://baidurank.aizhan.com/api/br?domain=<?php echo $web; ?>&style=images" oncontextmenu="return false" ondragstart="return false" alt=""></a></span>
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">移动权重：<a href="https://baidurank.aizhan.com/baidu/<?php echo $web; ?>/" target="_blank"><img class="lazy-load" src="https://baidurank.aizhan.com/api/mbr?domain=<?php echo $web; ?>&style=images" oncontextmenu="return false" ondragstart="return false" alt=""></a></span>          
          <span class="oz-xs-6 oz-sm-6 oz-lg-4">搜狗权重：<a href="https://sogourank.aizhan.com/mobail/<?php echo $web; ?>/" target="_blank"><img class="lazy-load" src="https://sogourank.aizhan.com/api/br?domain=<?php echo $web; ?>&type=sogou" oncontextmenu="return false" ondragstart="return false" alt=""></a></span>

             <i class="fa fa-newspaper-o" aria-hidden="true">快捷查询：</i>
             <a href="<?=$KuaiUrl?>http://whois.chinaz.com/?DomainName=<?php echo $web; ?>" title="Whois查询" <?=$target?>>Whois查询</a> | 
             <a href="<?=$KuaiUrl?>http://seo.chinaz.com/?host=<?php echo $web; ?>" title="SEO综合查询" <?=$target?>>SEO综合查询</a> | 
             <a href="<?=$KuaiUrl?>http://alexa.chinaz.com/?Domain=<?php echo $web; ?>" title="Alexa排名查询" <?=$target?>>Alexa排名查询</a> | 
             <a href="<?=$KuaiUrl?>http://pr.chinaz.com/?PRAddress=<?php echo $web; ?>" title="PR查询" <?=$target?>>PR查询</a> | 
             <a href="<?=$KuaiUrl?>http://tool.chinaz.com/speedtest.aspx?host=<?php echo $web; ?>" title="网站测速" <?=$target?>>网站测速</a> |  
             <a href="<?=$KuaiUrl?>http://icp.chinaz.com/?s=<?php echo $web; ?>" title="ICP备案查询" <?=$target?>>ICP备案查询</a> | 
             <a href="<?=$KuaiUrl?>http://link.chinaz.com/?wd=<?php echo $web; ?>" title="友情链接检测" <?=$target?>>友情链接检测</a> | 
             <a href="<?=$KuaiUrl?>http://rank.chinaz.com/?host=<?php echo $web; ?>" title="百度权重查询" <?=$target?>>百度权重查询</a> | 
             <a href="<?=$KuaiUrl?>http://tool.chinaz.com/webscan/?host=<?php echo $web; ?>" title="网站安全检测" <?=$target?>>网站安全检测</a> |  
          	 <a href="<?=$KuaiUrl?>http://www.baidu.com/s?wd=site:<?php echo $web; ?>" title="百度收录查询" <?=$target?>>百度收录查询</a>
        </div>
        <div class="site-side">
          <div class="snapshot">
            <img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['snapshot'] . $row_list['url']; ?>" alt="">
          </div>
          <a title="<?php echo $row_list['url']; ?>" href="<?php echo $GoUrl; ?>" "'.$target.'" class="oz-btn oz-btn-lg oz-btn-block oz-bg-green">
          <i class="fa fa-send-o fa-fw" aria-hidden="true"></i> 网站直达
            </a>
          <button class="oz-btn oz-btn-lg oz-btn-block oz-bg-blue" onclick="addLove(this, <?php echo $row_list['id']; ?>)">
            <i class="fa fa-thumbs-o-up fa-fw" aria-hidden="true"></i> 点赞 [<?php echo $row_list['love']; ?>]
          </button>
           <!--
           <a href="http://<?php echo $domain;?>/links/share<?php echo $row_list['id'];?>.html" class="oz-btn oz-btn-lg oz-btn-block oz-bg-yellow">
           <i class="fa fa-shopping-cart fa-fw"></i>推荐站点
          </a>
          <button class="oz-btn oz-btn-lg oz-btn-block oz-bg-red" data-toggle="modal" data-target="#myModal">
           <i class="fa fa-bug fa-fw"></i>举报站点
          </button>
          -->
        </div>
      </div>
    </div>
<?php Ad('img','4');?>
    <div class="card">
      <div class="card-head">
        <i class="fa fa-feed fa-fw" aria-hidden="true"></i> 站点信息
        <span class="more" style="color:green" id="Baidu_site">已推送！</span>
      </div>
      <div class="card-body content">
      <p>站点域名：<font><?php echo $web; ?></font></p>      
      <p>站点标题：<font><?php echo $row_list['title'];?></font></p>
      <p>站点关键：<font><?php echo $row_list['keywords'];?></font></p>
      <p>站点描述：<font><?php echo $row_list['description'];?></font></p>
      </div>
    </div>
            <div class="card">
            <div class="card-head">
            <i class="fa fa-cubes" aria-hidden="true"></i> 相关站点
            </div>
            <div class="card-body">
			<?php
            $ZR = $DB->query("SELECT * FROM zrdao_site WHERE sortid=".$row_list['sortid']." and type=1 order by ".$type." ".$Sql_fangshi." limit ".$site_list."");
            while($rows = $DB->fetch($ZR)) {
            if ($conf['site']==0) { //关闭站点详细
            if ($conf['site_tz']==0) {
            $Url=$rows['url'];
            } else { //开启
            $Url='../goto.php?url='.$rows['url'];
            }
            } else {
            $Url='../site_'.$rows['id'].'.html';
            }
            ?>
            <a href="<?php echo $Url;?>" <?=$target?> class="site-item" title="<?php echo $rows['title'];?>" data-id="<?php echo $rows['id'];?>">
            <span class="icon"><img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $rows['url'];?>"></span>
            <span class="name"><?php echo $rows['title'];?></span>
            </a>
            <?php }?>
      </div>
    </div>
    </div>
  </div>
<?php
include("footer.php");
?>