<?php
$keyword = $_GET['keyword'];
if ($keyword) {
    $title='搜索['.$keyword.']的结果 - '.$conf['title'];
} else {
    $title=$conf['title'];
}
$keywords=$conf['keywords'];
$description=$conf['description'];
include("header.php");
$cntsort=$DB->count("SELECT count(*) from zrdao_sort_site WHERE 1");
$cntsite=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
$cntapply=$DB->count("SELECT count(*) from zrdao_check_site WHERE 1 ");
$cntlink=$DB->count("SELECT count(*) from zrdao_link WHERE 1");
?>
<?php if (!$keyword) { ?>
    <div class="container">
    <div class="sjwu">
        <ul class="sort">
            <li><a href="#置顶站点" class="move"><span>置顶推荐</span> <i class="fa fa-thumbs-o-up fa-fw"></i></a></li>
            <li><a href="#快审站点" class="move"><span>快审站点</span> <i class="fa fa-bolt fa-fw"></i></a></li>
            <?php SiteSortLi();?>
        </ul>
    </div>
    <!--公告头部-->
    <div id="main">
        <div class="card board">
            <span class="icon" style="background: url(../assets/images/gg.png) no-repeat 50% 50%/85%;height: 100%; width: 100px;"></span>
            <span class="icon"><i class="fa fa-bullhorn fa-fw"></i></span>
            <marquee scrollamount="4" behavior="scroll" onmouseover="this.stop()" onmouseout="this.start()"><b id="gonggao"><?php echo $conf['notice_html'];?></marquee>
        </div>
        <div id="置顶站点" class="card">
            <div class="card-head"><i class="fa fa-diamond" aria-hidden="true"></i><font style="color:red">置顶站点</font>
                <!--<a onclick="add()" class="more"><i class="fa fa-shopping-cart" aria-hidden="true"></i>购买置顶</a>-->
            </div>
            <div class="card-body">
                <?php SiteTui();?>
            </div>
        </div>
        <div id="快审站点" class="card">
            <div class="card-head"><i class="fa fa-bolt fa-fw" aria-hidden="true"></i><font style="color:red">快审站点</font>
                <!--<a href="apply.html" class="more"><i class="fa fa-bookmark" aria-hidden="true"></i>购买广告</a>-->
            </div>
            <div class="card-body">
                <?php SiteKuai();?>
            </div>
        </div>
        <?php Ad('img','1');?>
        <div class="card">
            <div class="wzgg">
                <?php Ad('text','');?>
            </div>
        </div>

        <?php Site('View');?>
        <!--首页底部图片广告-->
    </div>
    <!--搜索-->
<?php } else {?>
    <div class="container">
    <div id="main">
        <div class="card board">
            <span class="icon"><i class="fa fa-map-signs fa-fw"></i></span>
            <a href="../">导航首页</a>&nbsp;»&nbsp;<span>搜索「<?=$keyword?>」的结果</span>
        </div>
        <?php Ad('img','3');?>
        <div class="card">
            <div class="card-head">
                <i class="fa fa-search fa-fw"></i>搜索「<?=$keyword?>」的站点结果
            </div>
            <div class="card-body">
            </div>
            <?php
            $sql = " title like '%" . $keyword . "%' or keywords like '%" . $keyword . "%' or description like '%" . $keyword . "%'";
            $ZR=$DB->query("SELECT * FROM zrdao_site WHERE {$sql} and type=1 order by ".$type." ".$Sql_fangshi." limit ".$site_list."");
            while($row = $DB->fetch($ZR))
            {
                if ($conf['site']==0) { //关闭站点详细
                    if ($conf['site_tz']==0) { //关闭站点跳转
                        $Url=$row['url'];
                    } else { //开启
                        $Url='../goto.php?url='.$row['url'];
                    }
                } else { //开启
                    $Url='../site_'.$row['id'].'.html';
                }
                echo '<a href="'.$Url.'" title="'.$row['title'].'" "'.$target.'" class="site-item">
   <span class="icon">
   <img class="lazy-load" src="'.$conf['site_img'].'" data-src="'.$conf['api_ico'].$row['url'].'" alt="'.$row['title'].'">
   </span>
   <span class="name">'.$row['title'].'</span>
   </a>
   ';
            }
            ?>
        </div>
        <div class="card">
            <div class="card-head">
                <i class="fa fa-search fa-fw"></i>搜索「<?=$keyword?>」的文章结果
            </div>
            <div class="card-body">
            </div>
            <?php
            $sql = " title like '%" . $keyword . "%' or keywords like '%" . $keyword . "%' or description like '%" . $keyword . "%' or content like '%" . $keyword . "%'";
            $ZR=$DB->query("SELECT * FROM zrdao_post where {$sql} and type = '1' order by ".$post_type." ".$Sql_fangshi." limit ".$post_list."");
            while ($row = $DB->fetch($ZR)) {
                if (!$row['img']) { //如果文章没有设置封面
                    $img=getpic($row['content']);
                } else { //如果设置了封面
                    $img=$row['img'];
                }
                echo '
   <a href="../post_'.$row['id'].'.html" title="'.$row['title'].'" '.$target.' class="post-item side">
   <div class="pic">
   <img class="lazy-load" src="'.$conf['post_img'].'" data-src="'.$img.'" alt="'.$row['title'].'">
   </div>
   <div class="text">
   <div class="title">'.$row['title'].'</div>
   <div class="info">
   <span><i class="fa fa-eye fa-fw"></i>'.$row['view'].'</span>
   <span><i class="fa fa-clock-o fa-fw"></i>'.$row['time'].'</span>
   </div>
   </div>
   </a>
   ';
            }
            ?>
        </div>
    </div>
<?php }?>
    <div id="side">
        <div class="card">
            <div class="card-head"><i class="fa fa-bookmark" aria-hidden="true"></i>站点统计<a href="apply.html" title="申请收录" class="more"><i class="fa fa-plus-square" aria-hidden="true"></i>申请收录</a></div>
            <div class="card-body side-statistic">
                &nbsp;&nbsp;<strong>
                    共计收录：<font color="green"><?php echo $cntsite; ?></font> - 待审网站：<font color="red"><?php echo $cntapply; ?></font>
                </strong>
                <p>开设的分类：<b><?php echo $cntsort?></b> 个</p>
                <p>收录的站点：<b><?php echo $cntsite?></b> 个</p>
                <p>待审核站点：<b><?php echo $cntapply?></b> 个</p>
                <p>已发布公告：<b>1</b> 条</p>
                <p>已交换友链：<b><?php echo $cntlink;?></b> 个</p>
                <p>本站成立于：<?php echo $conf['time'];?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-line-chart fa-fw"></i>TOP10</div>
            <div class="card-body">
                <?php Top();?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-line-chart fa-fw"></i>最新收录</div>
            <div class="card-body">
                <?php Site('Time');?>
            </div>
        </div>


        <div class="card">
            <div class="card-head"><i class="fa fa-folder-open fa-fw"></i>文章分类</div>
            <div class="card-body">
                <?php PostSort();?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><i class="fa fa-leaf fa-fw"></i>文章内容</div>
            <div class="card-body">
                <?php Post();?>
            </div>
        </div>
        <!--首页侧边栏广告-->
    </div>
    <div class="card links">
        <div class="card-head"><i class="fa fa-link fa-fw"></i>友情链接
        </div>
        <div class="card-body">
            <?php Links();?>
        </div>
    </div>
    </div>
    <script>
        //添加弹窗
        window.add = function(id){
            layer.open({
                type: 2,
                anim: 0,
                maxmin: true,
                title:'购买置顶',
                area:['90%','50%'],
                content: 'site_list.php?id=add_site'
            });
        }
    </script>
<?php
include("footer.php");
?>