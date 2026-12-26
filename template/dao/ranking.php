<?php
$title='排行榜单 - '.$conf['title'];
$keywords='排行榜单,'.$conf['keywords'];
$description='排行榜单,'.$conf['description'];
include("header.php");
?>
<div class="container">
<div class="card board">
<span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
<a href="../">导航首页</a>&nbsp;»&nbsp;<span>排行榜单</span>    
</div>
<div class="ranking">
<div class="oz-md-4 oz-sm-6 oz-md-12">
<div class="card">
<div class="card-head"><i>Day</i>日浏览榜</div>
<div class="card-body">
<?php
$ZR=$DB->query("select * from zrdao_site order by day desc limit 30");
$pai=0;
while($zr1 = $DB->fetch($ZR))
{
$pai=$pai+1;
?>
<a href="<?php echo "../site_{$zr1['id']}.html";?>" title="<?php echo $zr1['title'];?>" target="_blank" class="site-ranking">
<span class="rank"><?php echo $pai;?></span>
<span class="icon">
<img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $zr1['url'];?>" alt="<?php echo $zr1['title'];?>">
</span>
<span class="name"><?php echo $zr1['title'];?></span>
<span class="view"><?php echo $zr1['view'];?></span>
</a>  
<?php }?>
</div>
</div>
</div>

<div class="oz-md-4 oz-sm-6 oz-md-12">
<div class="card">
<div class="card-head"><i>Month</i>月浏览榜</div>
<div class="card-body">
<?php
$ZR=$DB->query("select * from zrdao_site order by moon desc limit 30");
$pai=0;
while($zr2 = $DB->fetch($ZR))
{
$pai=$pai+1;
?>
<a href="<?php echo "../site_{$zr2['id']}.html";?>" title="<?php echo $zr2['title'];?>" target="_blank" class="site-ranking">
<span class="rank"><?php echo $pai;?></span>
<span class="icon">
<img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $zr2['url'];?>" alt="<?php echo $zr2['title'];?>">
</span>
<span class="name"><?php echo $zr2['title'];?></span>
<span class="view"><?php echo $zr2['view'];?></span>
</a>  
<?php }?>
</div>
</div>
</div>

<div class="oz-md-4 oz-sm-6 oz-md-12">
<div class="card">
<div class="card-head"><i>Total</i>总浏览榜</div>
<div class="card-body">
<?php
$ZR=$DB->query("select * from zrdao_site order by view desc limit 30");
$pai=0;
while($zr3 = $DB->fetch($ZR))
{
$pai=$pai+1;
?>
<a href="<?php echo "../site_{$zr3['id']}.html";?>" title="<?php echo $zr3['title'];?>" target="_blank" class="site-ranking">
<span class="rank"><?php echo $pai;?></span>
<span class="icon">
<img class="lazy-load" src="<?php echo $conf['site_img']; ?>" data-src="<?php echo $conf['api_ico']?><?php echo $zr3['url'];?>" alt="<?php echo $zr3['title'];?>">
</span>
<span class="name"><?php echo $zr3['title'];?></span>
<span class="view"><?php echo $zr3['view'];?></span>
</a>  
<?php }?>
</div>
</div>
</div>
</div>
</div>

<?php
include("footer.php");
?>