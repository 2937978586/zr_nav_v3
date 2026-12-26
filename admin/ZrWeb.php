<?php
$id=isset($_GET['id'])?$_GET['id']:null;
require_once 'head.php';
?>
<?php
if($id=='shop'){
$title='模板商店';
?>
<?php
zrtxt("<h2>待更新</h2>",1,'/',true);
?>
<?php
}elseif($id=='wjt'){
$title='宝塔规则';
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">宝塔伪静态</div>
        <div class="layui-card-body">
                <div class="layui-form layui-form-pane">
                  <div class="layui-form-item" pane="">
                    <label class="layui-form-label">伪静态</label>
                    <div class="layui-input-block">
                    <input type="checkbox" lay-skin="switch" lay-text="" checked/>
          </div>
          </div>
请将以下内容添加到伪静态规则
<?php if(webServer()=='nginx'){?>
<pre class="layui-code">
当前服务器Web软件为：<font color="red"><b><?php echo webServer();?></b></font>
if (!-d $request_filename){
    set $rule_0 1$rule_0;
}
if (!-f $request_filename){
    set $rule_0 2$rule_0;
}
if ($rule_0 = "21"){
 rewrite ^/site_([0-9]+)\.html$ /?mod=site&id=$1;
}
 rewrite ^/sort_([0-9]+)\.html$ /?mod=sort&id=$1;
 rewrite ^/class_([0-9]+)\.html$ /?mod=class&id=$1;
 rewrite ^/post_([0-9]+)\.html$ /?mod=post&id=$1;
 rewrite ^/vip_([0-9]+)\.html$ /?mod=vip&id=$1;
 rewrite ^/sitemap.xml$ /common/Api/sitemap/sitemap.php;
 rewrite ^/sitemap.txt$ /common/Api/sitemap/sitemap2.php;
 rewrite ^/([a-zA-Z0-9_-]+).html$ /index.php?mod=$1;
<?php }elseif(webServer()=='apache'){?>
<pre class="layui-code">
当前服务器Web软件为：<font color="red"><b><?php echo webServer();?></b></font>
<IfModule mod_rewrite.c>
  Options +FollowSymlinks
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond %{REQUEST_FILENAME} !-f

  ErrorDocument 404 /?mod=404 
  RewriteRule ^site_([0-9]+)\.html$ ?mod=site&id=$1
  RewriteRule ^sort_([0-9]+)\.html$ ?mod=sort&id=$1
  RewriteRule ^class_([0-9]+)\.html$ ?mod=class&id=$1
  RewriteRule ^post_([0-9]+)\.html$ ?mod=post&id=$1
  RewriteRule ^vip_([0-9]+)\.html$ ?mod=vip&id=$1
  RewriteRule ^sitemap.xml$ common/Api/sitemap/sitemap.php
  RewriteRule ^sitemap.txt$ common/Api/sitemap/sitemap2.php
  RewriteRule ^([a-zA-Z0-9_-]+).html$ index.php?mod=$1
 </IfModule>
</pre>
<?php }else{
  echo '<pre class="layui-code">为匹配到相关规则</pre> ';
}?>
</pre>  
        </div>
    </div>
</div>
<script>
layui.use(['form', 'element','jquery', 'tagsInput', 'laydate', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var laydate = layui.laydate;
        var notice = layui.notice;
});
</script>
<?php
}elseif($id=='update'){
$title='在线更新';
$query = curl_get('/common/api/zr_check.php?url='.$domain.'&authcode='.authcode.'&version='.ZR_VERSION.'&ZRid=1');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">版本检测</div>
        <div class="layui-card-body">
                <div class="layui-form-item">
                <table class="layui-table layuiadmin-page-table">
      <tbody>
      <tr>
        <th><strong>当前版本</strong></th>
        <td><?php echo ZR_VERSION; ?></td>
      </tr>
      <tr>
        <th><strong>最新版本</strong></th>
        <td>
        <?php
        $version=file_get_contents('/ajax.php?act=version&ZRid=1');
        if ($version) {
        echo $version;
        } else {
        echo '<strong>官网链接失败！！</strong>';
        }
        ?>
        </td>
      </tr>
      <tr>
        <th><strong>授权状态</strong></th>
        <td>
        <?php
        if ($query = json_decode($query, true)) {
        if ($query['code']==0) {
        echo '<strong>正版授权</strong>';
        } else if ($query['code']!=0) {
        echo '<strong>'.$query['msg'].'</strong>';
        }
        } else {
        echo '<strong>官网链接失败！！</strong>';
        }
        ?>
        </td>
      </tr>
      </tbody>
      </table>
        <?php
        if ($query = json_decode($query, true)) {
           if ($query['update_log']) {
              echo '
              <fieldset class="layui-elem-field">
                <legend>源码更新日志</legend>
                <div class="layui-field-box">
                '.$query['update_log'].'
              </fieldset>';
           }
           if ($query['sql_update']) {
              echo '
              <fieldset class="layui-elem-field">
                <legend>SQL更新日志</legend>
                <div class="layui-field-box">
                '.$query['sql_update'].'
              </fieldset>';
           }
        }
        ?>
      </div>
             <hr style="width:0px"><hr>
             <div class="layui-form-item layui-row layui-col-space10 ">
             <div class="layui-col-md2">
             <?php
             $version=file_get_contents('/ajax.php?act=version&ZRid=1');
             if (ZR_VERSION<$version) { //V2.9<V3.0
             ?>
             <button type="button" class="layui-btn layui-btn-fluid" id="Check">立即更新</button></div>
             <?php
             } else if ($version<ZR_VERSION) { //V1.0<V2.9
             ?>
             <button type="button" class="layui-btn layui-btn-fluid">错误！</button></div>
             <?php
             } else if (ZR_VERSION==$version) {
             ?>
             <button type="button" class="layui-btn layui-btn-fluid">最新版本无需更新</button></div>
             <?php } ?>
             </div>
      </div>
<script type="text/javascript">
layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var laydate = layui.laydate;
    var admin = layui.admin;
    var notice = layui.notice;
    $('#Check').click(function() {
     var ii = notice.msg('正在获取中..', {icon: 4, close: true});
        $.ajax({
        type: "POST",
        dataType: "json",
        url: "ajax.php?act=update",
        success: function(data) {
            notice.destroy();
            if (data.code == 0) {
            //弹窗
            layer.confirm('<table class="layui-table" style="white-space: nowrap;" lay-skin="line"><tbody><tr><th><strong>执行时间</strong></th><td>'+data.time+'</td></tr><tr><th><strong>状态码</strong></th><td>'+data.codes+'</td></tr><tr><th><strong>版本号</strong></th><td>'+data.update_log+'</td></tr></tbody></table>', {
            btn: ['更新','取消'] //按钮
            }, function(){
            notice.msg('还没有写好嗷！', {icon: 2});
            }, function(){
            });
            } else {
            notice.msg(data.msg, {icon: 2});
            }
        },
        error:function(data){
        notice.msg('服务器错误 终端链接失败！', {animateInside: true, icon: 2});
        return false;
        }
    });
 });
});
</script>
<?php
}elseif($id=='zr'){
$title='开发团队';
?>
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
   <div class="layui-fluid">
       <div class="layui-card">
         <div class="layui-card-header">开发团队</div>    
            <div class="layui-card-body">
             <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">   
                      
              <div class="layui-tab layui-tab-brief layadmin-latestData">
                <ul class="layui-tab-title">
                  <li class="layui-this">关于官网</li>
                  <li>感谢客户</li>
                  <li>优秀网站</li>                  
                </ul>
                <div class="layui-tab-content">
                  <div class="layui-tab-item layui-show">
                  
                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">孜然</div>
                        <div class="console-user-group-desc">孜然导航系统作者</div>
                        <span class="layui-badge layui-badge-green">售后,售前</span>
                    </div>
                    
                    <div class="console-user-group">
                        <img src="../common/ico/?url=zrv7.com" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">正版查询</div>
                        <div class="console-user-group-desc">认准zrv7.com</div>
                        <span class="layui-badge layui-badge-green">官方网站</span>
                    </div>
                    
                    <div class="console-user-group">
                        <img src="../common/ico/?url=zrv7.com" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">官网群聊</div>
                        <div class="console-user-group-desc">678484243</div>
                        <span class="layui-badge layui-badge-green">官方群聊</span>
                    </div>
                    
                   </div>
                  <div class="layui-tab-item">
                  
                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=10001&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">小V</div>
                        <div class="console-user-group-desc">愿意花很多时间为我讲解建站这些相关知识，那个时候很笨，真的什么都不会，你愿意花四五天时间给我讲解这些相关的知识，让我从搭建都不会的小菜鸡，慢慢到现在这个路程</div>
                    </div>

                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=1010282338&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">主题狐站长</div>
                        <div class="console-user-group-desc">在我兴致勃勃的做资源网的时候，他无私的给我很多有用的源码，也愿意为我讲解一些SEO相关知识</div>
                    </div>

                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=81427804&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">爱尚</div>
                        <div class="console-user-group-desc">给予我服务器，特别稳定，也经常为我停供BUG，如果没有这位老哥的帮助我真的可能玩不下去这个网络</div>
                    </div>
                  
                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=892106521&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">911</div>
                        <div class="console-user-group-desc">这位老哥是我本地做表白墙的老哥，他在我困难的时候给予我经济帮助，也不会看因为我年龄而排挤，并且给我很多有用的帮助</div>
                    </div>
                    
                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=85762836&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">岚悬</div>
                        <div class="console-user-group-desc">岚悬防洪作者，孜然的好兄弟</div>
                    </div>
                    
                    <div class="console-user-group">
                        <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=2769693841&spec=100" class="console-user-group-head" alt=""/>
                        <div class="console-user-group-name">粥辞</div>
                        <div class="console-user-group-desc">粥辞易支付，孜然的好大哥，PHP他最牛逼</div>
                    </div>
                    
                  </div>

                  <div class="layui-tab-item">
            <blockquote class="layui-elem-quote">
            使用本系统，并且做得出类拔萃，联系孜然，孜然会给你添加在这的
            </blockquote>
              <hr style="width:0px"><hr>       
              <div class="layui-form-item layui-row layui-col-space10 ">                  
             <div class="layui-col-md2">
             <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">刷新</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<script type="text/javascript">
layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice'], function () {
    var form = layui.form;
    var $ = layui.jquery;
    var laydate = layui.laydate;
    var admin = layui.admin;
    var notice = layui.notice;
    laydate.render({
        elem: '#updatetime'
    });
    form.on('submit(noticeBtn)', function (data) {
        var ii = layer.load(2, {shade:[0.1,'#fff']});
        notice.destroy();
        $.post('ajax.php', data.field, function (data) {
            layer.close(ii);
            notice.destroy();
            admin.btnLoading('[lay-filter="noticeBtn"]', false);
            if(data.code == 0){
                notice.msg('刷新成功！', {animateInside: true, icon: 1});
            } else {
                notice.msg('刷新成功！', {animateInside: true, icon: 1});
            }
        });
        return false;
    });
});
</script>
<?php
} else if ($id=='tuiguang') {
?>
       <div class="layui-fluid">
            <div class="layui-card">
                <div class="layui-card-header">广告词推广列表</div>
                <div class="layui-card-body" style="min-height: 240px;">
                    <div class="layui-collapse" lay-shrink="_all">
                        <div class="layui-colla-item">
                            <h2 class="layui-colla-title">QQ群推广①</h2>
                            <div class="layui-colla-content layui-show">
                             <?=$conf['name']?><br />
                             新站一键收录站点<br />
                             http://<?=$_SERVER['HTTP_HOST']?>/apply.html<br />
                             每天自动提交各大搜索引擎<br />
                             欢迎大佬们提交，能给个友联的就给一个 不能就算了<br />
                             如果打扰了，十分抱歉，请直接撤回，感谢!<br />
                             免费一起互换友联dd<br />
                            </div>
                        </div>
                        <div class="layui-colla-item">
                            <h2 class="layui-colla-title">QQ群推广②</h2>
                            <div class="layui-colla-content">
                            <?=$conf['name']?><br />
                            欢迎免费提交收录！<br />
                            添加友链，自动过审<br />
                            交换友链，广告合作！<br />
                            每日自动提交百度收录<br />
                            请添加QQ:<?=$conf['kfqq']?><br />
                            收录地址http://<?=$_SERVER['HTTP_HOST']?>/apply.html
                            </div>
                        </div>
                        <div class="layui-colla-item">
                            <h2 class="layui-colla-title">广告位推广</h2>
                            <div class="layui-colla-content">
                            【<?=$conf['name']?>】自助广告<br />
                            【日IP稳定800+，内有大量优质广告】<br />
                            【首页文字】永久<?=$conf['text_permanent']?>元 月费<?=$conf['text_moon']?>元<br />
                            【首页图片】永久<?=$conf['ad_img_home_permanent']?>元 月费<?=$conf['ad_img_home_moon']?>元<br />
                            可观看广告的实时点击量，从来不搞虚的！<br />
                            开通地址http://<?=$_SERVER['HTTP_HOST']?>/user
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<script>
    layui.use(['admin', 'table', 'element'], function () {
        var $ = layui.jquery;
        var admin = layui.admin;
        var table = layui.table;
        var element = layui.element;
    });
</script>
<?php } ?>