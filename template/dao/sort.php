<?php
/*
Name:孜然导航系统
Qq:2937978586
*/
$id = $_GET['id'];
$row_sort = $DB->get_row("select * from zrdao_sort_site where id='" . $id . "' and type=1 limit 1");
if (!$row_sort) {
echo "<script language='javascript'>window.location.href='../404.html';</script>";
}
$title=$row_sort['sortname'].' - '.$conf['title'];
$keywords=$row_sort['keywords'];
$description=$row_sort['description'];
include("header.php");
?>
<div class="container">
<div id="main">
<div class="card board">
<span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
<a href="./">导航首页</a>&nbsp;»&nbsp;<span><?php echo $row_sort['sortname'];?></span>
</div>

<div id="推荐站点" class="card">
<div class="card-head">
<i class="fa fa-diamond" aria-hidden="true"></i><font style="color:red">置顶站点</font>
<a href="/user" class="more"><i class="fa fa-user" aria-hidden="true"></i>用户中心</a>
</div>
<div class="card-body">
<?php SiteTui();?>
</div>
</div>
<?php Ad('img','5');?>
<div id="<?php echo $row_sort['sortname'];?>" class="card">
<div class="card-head">
<i class="fa <?php echo $row_sort['icon'];?> fa-fw"></i><?php echo $row_sort['sortname'];?>
</div>
<div class="card-body">
<?php
$results = $DB->query("SELECT * FROM zrdao_site where sortid = '".$row_sort['id']."' and type=1 order by ".$type." ".$Sql_fangshi."");
while($row = $DB->fetch($results))
{
if ($conf['site']==0) { //关闭站点详细
if ($conf['site_tz']==0) {
$Url=$row['url'];
} else { //开启
$Url='../goto.php?url='.$row['url'];
}
} else {
$Url='../site_'.$row['id'].'.html';
}
?>
<a title="<?php echo $row['url'];?>" href="<?=$Url?>" <?=$target?> class="site-item" data-id="<?php echo $row['id'];?>">
<span class="icon"><img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $row['url'];?>"></span>
<span class="name"><?php echo $row['title'];?></span>
</a>
<?php }?>
</div>
</div>
</div>

<div id="side">
<div class="card">
<div class="card-head"><i class="fa fa-folder-open fa-fw"></i>站点分类</div>
<div class="card-body">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_site where type=1 order by sid ".$Sql_fangshi."");
while($sort = $DB->fetch($ZR))
{
if ($id==$sort['id']) {
$active='active';
} else {
$active='';
}
?>
<a href="<?php echo "../sort_{$sort['id']}.html";?>" title="<?php echo $sort['sortname']; ?>" <?=$target?> class="side-sort <?=$active?>">
<i class="fa <?php echo $sort['icon']; ?> fa-fw"></i><?php echo $sort['sortname']; ?>
</a>
<?php } ?>
</div>
</div>

<div class="card">
<div class="card-head"><i class="fa fa-bar-chart fa-fw"></i>分类站点总浏览TOP10</div>
<div class="card-body">
<?php
$ZR=$DB->query("select * from zrdao_site where type=1 and sortid=".$row_sort['id']." order by view desc limit 10");
$pai=0;
while($rs6 = $DB->fetch($ZR))
{
$pai=$pai+1;
if ($conf['site']==0) { //关闭站点详细
if ($conf['site_tz']==0) {
$Url=$row['url'];
} else { //开启
$Url='../goto.php?url='.$rs6['url'];
}
} else {
$Url='../site_'.$rs6['id'].'.html';
}
?>
<a href="<?=$Url?>" title="<?php echo $rs6['title'];?>" <?=$target?> class="site-ranking">
<span class="rank"><?php echo $pai;?></span>
<span class="icon">
<img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $rs6['url'];?>" alt="<?php echo $rs6['title'];?>">
</span>
<span class="name"><?php echo $rs6['title'];?></span>
<span class="view"><?php echo $rs6['view'];?></span>
</a>
<?php }?>
</div>
</div>
</div>
</div>
<?php
include("footer.php");
?>