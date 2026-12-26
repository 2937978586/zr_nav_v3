<div class="footer">
<div class="footer-top">
<div class="about">
<a href="../apply.html" style="" class="font1_1" target="_blank">申请收录</a> - <a href="../user" style="" class="font1_1" target="_blank">用户中心</a> - <a href="javascript:;" onclick="window.open('../goto.php?url=http://www.baidu.com/s?wd=site:<?php echo $domain; ?>');return false;">百度收录</a> - <a href="../sitemap.xml" style="" class="font1_1" target="_blank">网站地图</a>
<p><?php echo $conf['name'] ;?> - Copyright @ All rights Reserved </br>
<?php if ($conf['icp']) {?>
<img src="/template/dao/images/police.png"> <a style="color: #919191;" target="_blank" href="../goto.php?url=https://beian.miit.gov.cn/"><?php echo $conf['icp'];?></a>
<?php } ?>
</br><?php echo $conf['foot_html'];?></p>
</div>
</div>
</div>

<ul class="suspend">
<li class="back-top" onclick="backTop()">
<i class="fa fa-chevron-up"></i>
<span class="more">返回顶部</span>
</li>
<li> 
<a href="http://wpa.qq.com/msgrd?v=3&amp;uin=<?php echo $conf['kfqq'];?>&amp;site=qq&amp;menu=yes" target="_blank">
<i class="fa fa-qq"></i>
<span class="more"><?php echo $conf['kfqq'];?></span>
</a>
</li>

<li>
<a href="mailto:<?php echo $conf['email']; ?>" target="_blank">
<i class="fa fa-envelope"></i>
<span class="more"><?php echo $conf['email']; ?></span>
</a>
</li>

<li>
<i class="fa fa-weixin"></i>
<span class="more weixin">
<img src="<?php echo $conf['weixin_img'];?>" alt="微信二维码"></span>
</li>
</ul>

<script src="<?php echo MuBanUrl; ?>js/main.js"></script>
</body>
<html>