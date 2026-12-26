<?php
/**
 * Title：孜然导航系统模板函数库
 * Time：2022 2.26 16.57
 * Author：孜然
 **/
//系统导航
function Nav() {
    global $DB,$domain;
    global $target;
    $nav=$DB->query("SELECT * FROM zrdao_nav WHERE type=1");
    foreach($nav as $res)
    {
        if($res['url'] === '/' or $res['url'] === '../' or $res['url'] === './') {
            $res['url'] = 'http://'.$domain.'/';
        }
        echo '<li><a href="'.$res['url'].'" "'.$target.'" ><i class="fa '.$res['icon'].'"></i> '.$res['name'].'</a></li>';
    }
}
//站点分类标签
function SiteSortLi() {
    global $DB;
    global $target;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_sort_site WHERE type=1 order by sid ".$Sql_fangshi."");
    while($row = $DB->fetch($ZR)) {
        echo '<li><a href="#'.$row['sortname'].'" "'.$target.'" class="move"><span>'.$row['sortname'].'</span> <i class="fa '.$row['icon'].' fa-fw"></i></a></li>';
    }
}
//站点置顶
function SiteTui() {
    global $DB;
    global $conf;
    global $target;
    global $type;
    global $tui_list;
    global $ZR_time;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_site WHERE tui=1 and type=1 order by ".$type." ".$Sql_fangshi." limit ".$tui_list."");
    while($row = $DB->fetch($ZR))
    {
        if ($conf['site_tz']==0) { //关闭站点跳转
            $Url=$row['url'];
        } else { //开启
            $Url='../goto.php?url='.$row['url'];
        }
        if ($row['TuiEdiTime']=='0000-00-00 00:00:00' or $row['TuiEdiTime']>$ZR_time) {
            echo '<a href="'.$Url.'" title="'.$row['title'].'" "'.$target.'" class="site-item top">
   <span class="icon">
   <img class="lazy-load" src="'.$conf['site_img'].'" data-src="'.$conf['api_ico'].$row['url'].'" alt="'.$row['title'].'">
   </span>
   <span class="name">'.$row['title'].'</span>
   </a>
   ';
        }
    }
}
//站点快审
function SiteKuai() {
    global $DB;
    global $conf;
    global $target;
    global $type;
    global $kuai_list;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_site WHERE kuai=1 and type=1 order by ".$type." ".$Sql_fangshi." limit ".$kuai_list."");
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
        if ($row['KuaiEdiTime']=='0000-00-00 00:00:00' or $row['KuaiEdiTime']>$ZR_time) {
            echo '<a href="'.$Url.'" title="'.$row['title'].'" "'.$target.'" class="site-item top">
   <span class="icon">
   <img class="lazy-load" src="'.$conf['site_img'].'" data-src="'.$conf['api_ico'].$row['url'].'" alt="'.$row['title'].'">
   </span>
   <span class="name">'.$row['title'].'</span>
   </a>
   ';
        }
    }
}
//站点
function Site($Type) {
    global $DB;
    global $conf;
    global $target;
    global $type;
    global $site_list;
    global $Sql_fangshi;
    if ($Type=='View') {
        $result = $DB->query("SELECT * FROM zrdao_sort_site where type = '1' order by sid ".$Sql_fangshi."");
        while($rows = $DB->fetch($result)) {
            echo '
   <div id="'.$rows['sortname'].'" class="card">
   <div class="card-head">
   <i class="fa '.$rows['icon'].' fa-fw"></i>'.$rows['sortname'].'
   <a href="../sort_'.$rows['id'].'.html" title="查看更多" "'.$target.'" class="more"><i class="fa fa-chevron-right"></i></a>
   </div>
   <div class="card-body">
   ';
            $ZR=$DB->query("SELECT * FROM zrdao_site WHERE sortid=".$rows['id']." and type=1 order by ".$type." ".$Sql_fangshi." limit ".$site_list."");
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
            echo '
   </div>
   </div>'
            ;
        }
    } else if ($Type=='Time') {
        $ZR=$DB->query("select * from zrdao_site where type = '1' order by id desc limit 10");
        $pai=0;
        while($Time = $DB->fetch($ZR)) {
            if ($conf['site']==0) { //关闭站点详细
                if ($conf['site_tz']==0) { //关闭站点跳转
                    $Url=$Time['url'];
                } else { //开启
                    $Url='../goto.php?url='.$Time['url'];
                }
            } else { //开启
                $Url='../site_'.$Time['id'].'.html';
            }
            $pai=$pai+1;
            echo '
   <a href="'.$Url.'" title="'.$Time['title'].'" "'.$target.'" class="site-ranking">
   <span class="rank">'.$pai.'</span>
   <span class="icon">
   <img class="lazy-load" src="'.$conf['site_img'].'" data-src="'.$conf['api_ico'].$Time['url'].'" alt="'.$Time['title'].'">
   </span>
   <span class="name">'.$Time['title'].'</span>
   <span class="view">'.$Time['time'].'</span>
   </a>
   ';
        }
    }
}
//广告
function Ad($type,$weizhi) {
    global $DB;
    global $conf;
    global $target;
    global $ZR_time;
    global $Sql_fangshi;
    if ($type=="text") {
        $text = $DB->query("SELECT * FROM zrdao_ad where leixing = '1' and type = '1' order by id ".$Sql_fangshi."");
        while($row = $DB->fetch($text)) {
            if ($conf['ad_tz']==0) { //关闭站点跳转
                $Url=$row['url'];
            } else { //开启
                $Url='../common/Muban/Tz/Ad.php?url='.$row['url'].'&aid='.$row['id'].'';
            }
            if ($row['editime']=='0000-00-00 00:00:00' or $row['editime']>$ZR_time) {
                echo '
   <a href="'.$Url.'">'.$row['title'].'</a>
   ';
            }
        }
    } else if ($type=="img") {
        $ImgAds = $DB->query("SELECT * FROM zrdao_ad where leixing = '2' and weizhi='".$weizhi."' and type = '1' order by id ".$Sql_fangshi."");
        while($ImgAd = $DB->fetch($ImgAds)) {
            if ($conf['ad_tz']==0) { //关闭站点跳转
                $Url=$ImgAd['url'];
            } else { //开启
                $Url='../common/Muban/Tz/Ad.php?url='.$ImgAd['url'].'&aid='.$ImgAd['id'].'';
            }
            if ($ImgAd['editime']=='0000-00-00 00:00:00' or $ImgAd['editime']>$ZR_time) {
                echo '
   <div class="card">
   <a class="ad" href="'.$Url.'" '.$target.'>
   <img src="'.$ImgAd['img'].'" alt="">
   </a>
   </div>
   ';
            }
        }
    }
}
//热度统计
function Host() {
    global $DB;
    global $conf;
    global $DaySite;
    global $DayView;
    global $DayHostSite;
    global $MoonSite;
    global $MoonView;
    global $MoonHostSite;
    global $ViewSite;
    global $ViewView;
    global $ViewHostSite;
    global $AuthDay;
    echo '
   <p><b>今日总共有 '.$DaySite.' 个网站被点击了：<font color="red">'.$DayView.'</font>次</b></p>
   <p>今日最受欢迎的站点是：'.$DayHostSite.'</p>
   <p><b>本月总共有 '.$MoonSite.' 个网站被点击了：<font color="red">'.$MoonView.'</font>次</b></p>
   <p>今日最受欢迎的站点是：'.$MoonHostSite.'</p>
   <p><b>本月总共有 '.$ViewSite.' 个网站被点击了：<font color="red">'.$ViewView.'</font>次</b></p>
   <p>今日最受欢迎的站点是：'.$ViewHostSite.'</p>
   ';
}
//TOP10
function Top() {
    global $DB;
    global $conf;
    global $target;
    global $Sql_fangshi;
    $ZR=$DB->query("select * from zrdao_site where type = '1' order by view DESC limit 10");
    $pai=0;
    while($row = $DB->fetch($ZR)) {
        if ($conf['site']==0) { //关闭站点详细
            if ($conf['site_tz']==0) { //关闭站点跳转
                $Url=$row['url'];
            } else { //开启
                $Url='../goto.php?url='.$row['url'];
            }
        } else { //开启
            $Url='../site_'.$row['id'].'.html';
        }
        $pai=$pai+1;
        echo '
   <a href="'.$Url.'" title="'.$row['title'].'" '.$target.' class="site-ranking">
   <span class="rank">'.$pai.'</span>
   <span class="icon">
   <img class="lazy-load" src="'.$conf['site_img'].'" data-src="'.$conf['api_ico'].$row['url'].'" alt="'.$row['title'].'">
   </span>
   <span class="name">'.$row['title'].'</span>
   <span class="view">'.$row['view'].'</span>
   </a>
   ';
    }
}
//文章
function Post() {
    global $DB;
    global $conf;
    global $post_list;
    global $post_type;
    global $target;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_post where type = '1' order by ".$post_type." ".$Sql_fangshi." limit ".$post_list."");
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
}
//文章分类
function PostSort() {
    global $DB;
    global $conf;
    global $target;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_sort_post where type = '1' order by sid ".$Sql_fangshi."");
    while ($row = $DB->fetch($ZR)) {
        echo '
   <a href="../class_'.$row['id'].'.html" title="'.$row['sortname'].'" '.$target.' class="side-sort ">
   <i class="fa '.$row['icon'].' fa-fw"></i>'.$row['sortname'].'
   </a>
   ';
    }
}
//友情链接
function Links() {
    global $DB;
    global $conf;
    global $target;
    global $Sql_fangshi;
    $ZR=$DB->query("SELECT * FROM zrdao_link where type = '1' order by id ".$Sql_fangshi."");
    while ($row = $DB->fetch($ZR)) {
        echo '
   <a href="'.$row['url'].'" '.$target.' title="'.$row['name'].'" class="link-item"><img style="width:18px;height:18px;margin: 0 auto;" src="'.$conf['api_ico'].$row['url'].'"> '.$row['name'].'</a>
   ';
    }
}