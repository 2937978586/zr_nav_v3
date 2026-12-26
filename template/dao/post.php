<?php
/*
Name:孜然导航系统
Qq:2937978586
*/
$id = $_GET['id'];
$row_post = $DB->get_row("select * from zrdao_post where id='" . $id . "' and type=1 limit 1");
$sort = $DB->get_row("select * from zrdao_sort_post where id='" . $row_post['sortid'] . "' and type=1 limit 1");
if (!$row_post) {
echo "<script language='javascript'>window.location.href='../404.html';</script>";
}
$DB->query("update zrdao_post set view = view+".$conf['post_view']." where id='$id' ");
$title=$row_post['title'];
$keywords=$row_post['keywords'];
$description=$row_post['description'];
include("header.php");
?>
<div class="container">
<div id="main">
<div class="card board">
<span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
<a href="./">导航首页</a>&nbsp;»&nbsp;<a title="<?php echo $sort['sortname'];?>" href="<?php echo "../class_{$sort['id']}.html";?>"><?php echo $sort['sortname'];?></a>&nbsp;»&nbsp;<span><?php echo $row_post['title'];?></span>
</div>
<div class="card">
<div class="card-head"><i class="fa fa-book fa-fw"></i><?php echo $row_post['title']; ?></div>
<div class="card-body content">
<div class="post-info">
<span><i class="fa fa-clock-o fa-fw"></i><?php echo $row_post['time']; ?></span>
<span><i class="fa fa-eye fa-fw"></i><?php echo $row_post['view']; ?></span>
<span><i class="fa fa-folder-open fa-fw"></i><a href="<?php echo "../class_{$sort['id']}.html";?>"><?php echo $sort['sortname']; ?></a></span>
</div>
<?php echo $row_post['content']; ?>
</div>
</div>
<?php Ad('img','6');?>
</div>
<div id="side">
<div class="card">
<div class="card-head"><i class="fa fa-magnet fa-fw"></i>相关文章</div>
<div class="card-body">
<?php 
$ZR=$DB->query("SELECT * FROM zrdao_post where sortid = '".$sort['id']."' and type=1 order by ".$post_type." ".$Sql_fangshi." limit ".$post_list."");
while($aboutPost=$DB->fetch($ZR)) {
if (!$aboutPost['img']) { //如果文章没有设置封面
$img=getpic($aboutPost['content']);
} else { //如果设置了封面
$img=$aboutPost['img'];
}
?>
<a href="<?php echo "../post_{$aboutPost['id']}.html";?>" title="<?php echo $aboutPost['title']; ?>" <?=$target?> class="post-item side">
<div class="pic">
<img class="lazy-load" src="<?php echo $conf['post_img']; ?>" data-src="<?=$img?>" alt="<?=$aboutPost['title']?>">
</div>
<div class="text">
<div class="title"><?php echo $aboutPost['title']; ?></div>
<div class="info">
<span><i class="fa fa-eye fa-fw"></i><?php echo $aboutPost['view']; ?></span>
<span><i class="fa fa-clock-o fa-fw"></i><?php echo $aboutPost['time']; ?></span>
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