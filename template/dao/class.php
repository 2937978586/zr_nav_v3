<?php
/*
Name:孜然导航系统
Qq:2937978586
*/
$id = $_GET['id'];
$row_sort = $DB->get_row("select * from zrdao_sort_post where id='" . $id . "' and type=1 limit 1");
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

<div id="推荐文章" class="card">
<div class="card-head">
<i class="fa fa-diamond" aria-hidden="true"></i><font style="color:red">推荐文章</font>
<a href="/user" class="more"><i class="fa fa-user" aria-hidden="true"></i>用户中心</a>
</div>
<div class="card-body">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_post where tui = '1' and type=1 order by ".$post_type." ".$Sql_fangshi."");
while($zr_tui = $DB->fetch($ZR))
{
if (!$zr_tui['img']) {
$img=getpic($zr_tui['content']);
} else {
$img=$zr_tui['img'];
}
?>
<a href="<?php echo "../post_{$zr_tui['id']}.html";?>" title="<?php echo $zr_tui['title'];?>" <?=$target?> class="post-item ">
<div class="pic">
<img class="lazy-load" src="<?php echo $conf['post_img']; ?>" data-src="<?=$img?>" alt="">
</div>
<div class="text">
<div class="title"><?php echo $zr_tui['title'];?></div>
<div class="info">
<span><i class="fa fa-eye fa-fw"></i><?php echo $zr_tui['view'];?></span>
<span><i class="fa fa-clock-o fa-fw"></i><?php echo $zr_tui['time'];?></span>
</div>
</div>
</a>
<?php } ?>
</div>
</div>
<?php Ad('img','7');?>
<div id="<?php echo $row_sort['sortname'];?>" class="card">
<div class="card-head">
<i class="fa <?php echo $row_sort['icon'];?> fa-fw"></i><?php echo $row_sort['sortname'];?>
</div>
<div class="card-body">
<?php
$results = $DB->query("SELECT * FROM zrdao_post where sortid = '".$row_sort['id']."' and type=1 order by ".$post_type." ".$Sql_fangshi."");
while($zrwz = $DB->fetch($results))
{
if (!$zrwz['img']) {
$img=getpic($zrwz['content']);
} else {
$img=$zrwz['img'];
}
?>
<a href="<?php echo "../post_{$zrwz['id']}.html";?>" title="<?php echo $zrwz['title'];?>" <?=$target?> class="post-item ">
<div class="pic">
<img class="lazy-load" src="<?php echo $conf['post_img']; ?>" data-src="<?=$img?>" alt="">
</div>
<div class="text">
<div class="title"><?php echo $zrwz['title'];?></div>
<div class="info">
<span><i class="fa fa-eye fa-fw"></i><?php echo $zrwz['view'];?></span>
<span><i class="fa fa-clock-o fa-fw"></i><?php echo $zrwz['time'];?></span>
</div>
</div>
</a>
<?php }?>
</div>
</div>
</div>

<div id="side">
<div class="card">
<div class="card-head"><i class="fa fa-folder-open fa-fw"></i>文章分类</div>
<div class="card-body">
<?php
$ZR=$DB->query("SELECT * FROM zrdao_sort_post where type=1 order by sid asc");
while($zr_sort = $DB->fetch($ZR))
{
if ($id==$zr_sort['id']) {
$active='active';
} else {
$active='';
}
?>
<a href="<?php echo "../class_{$zr_sort['id']}.html";?>" title="<?php echo $zr_sort['sortname']; ?>" <?=$target?> class="side-sort <?=$active?>">
<i class="fa <?php echo $zr_sort['icon']; ?> fa-fw"></i><?php echo $zr_sort['sortname']; ?>
</a>
<?php } ?>      
</div>
</div>

<div class="card">
<div class="card-head"><i class="fa fa-bar-chart fa-fw"></i>分类总浏览TOP10</div>
<div class="card-body">
<?php $result=$DB->query("select * from zrdao_post where sortid = '".$row_sort['id']."' and type=1 order by view desc limit 10");
while($zr_top=$DB->fetch($result)) {
if (!$zr_top['img']) {
$img=getpic($zr_top['content']);
} else {
$img=$zr_top['img'];
}
?>
<a href="<?php echo "../post_{$zr_top['id']}.html";?>" title="<?php echo $zr_top['title']; ?>" <?=$target?> class="post-item side">
<div class="pic">
<img class="lazy-load" src="<?php echo $conf['post_img']; ?>" data-src="<?=$img?>" alt="">
</div>
<div class="text">
<div class="title"><?php echo $zr_top['title']; ?></div>
<div class="info">
<span><i class="fa fa-eye fa-fw"></i><?php echo $zr_top['view']; ?></span>
<span><i class="fa fa-clock-o fa-fw"></i><?php echo $zr_top['time']; ?></span>
</div>
</div>
</a>
<?php } ?>
</div>
</div>
</div>
</div>

<?php
include("footer.php");
?>