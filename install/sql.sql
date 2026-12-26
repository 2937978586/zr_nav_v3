-- ----------------------------
-- 表的结构 `mudao_check_ad` 待审广告
-- ----------------------------
DROP TABLE IF EXISTS `mudao_check_ad`;
CREATE TABLE IF NOT EXISTS `mudao_check_ad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `leixing` int(2) NOT NULL DEFAULT '0',
  `weizhi` int(2) NOT NULL DEFAULT '0',
  `user` text NOT NULL,
  `timetype` text NOT NULL,
  `editime` text NOT NULL,
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_check_site` 待审站点
-- ----------------------------
DROP TABLE IF EXISTS `mudao_check_site`;
CREATE TABLE IF NOT EXISTS `mudao_check_site` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `keywords` text NOT NULL,
  `description` text NOT NULL,    
  `qq` varchar(11) DEFAULT NULL,  
  `sortid` text NOT NULL,
  `url` text NOT NULL,
  `user` text NOT NULL,
  `time` text NOT NULL,
  `view` int(20) NOT NULL,
  `moon` int(20) NOT NULL,
  `day` int(20) NOT NULL,
  `love` text NOT NULL,
  `icp` text NOT NULL,
  `kuai` int(2) NOT NULL DEFAULT '0',  
  `tui` int(2) NOT NULL DEFAULT '0',
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `KuaiEdiTime` text NOT NULL,
  `KuaiTimeType` text NOT NULL,
  `TuiEdiTime` text NOT NULL,
  `TuiTimeType` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_check_post` 待审文章
-- ----------------------------
DROP TABLE IF EXISTS `mudao_check_post`;
CREATE TABLE IF NOT EXISTS `mudao_check_post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `title` text NOT NULL,
  `keywords` text NOT NULL,
  `description` text NOT NULL,    
  `content` text NOT NULL,
  `sortid` text NOT NULL,
  `view` int(20) NOT NULL,
  `love` int(20) NOT NULL,
  `tui` int(2) NOT NULL DEFAULT '0',
  `img` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `time` text NOT NULL,     
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_check_link` 待审友链-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_check_link`;
CREATE TABLE IF NOT EXISTS `mudao_check_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `lid` text NOT NULL,
  `name` text NOT NULL,
  `url` text NOT NULL,
  `content` text NOT NULL,
  `day` tinyint(1) unsigned NOT NULL DEFAULT '1',  
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',  
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_config` 系统配置-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_config`;
create table `mudao_config` (
  `k` varchar(32) NOT NULL,
  `v` text NULL,
  PRIMARY KEY (`k`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_link` 友情链接-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_link`;
CREATE TABLE IF NOT EXISTS `mudao_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `lid` text NOT NULL,
  `name` text NOT NULL,
  `url` text NOT NULL,
  `content` text NOT NULL,
  `day` tinyint(1) unsigned NOT NULL DEFAULT '1',  
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',  
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_ad` 广告-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_ad`;
CREATE TABLE IF NOT EXISTS `mudao_ad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `leixing` int(2) NOT NULL DEFAULT '0',
  `weizhi` int(2) NOT NULL DEFAULT '0',
  `type` int(2) NOT NULL DEFAULT '0',
  `view` text NOT NULL,
  `user` text NOT NULL,
  `timetype` text NOT NULL,
  `editime` text NOT NULL,
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_nav` 系统导航-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_nav`;
CREATE TABLE IF NOT EXISTS `mudao_nav` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nid` text NOT NULL,
  `name` text NOT NULL,
  `url` text NOT NULL,
  `icon` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_site` 站点列表-by木木 view总浏览 moon月浏览 day日浏览
-- ----------------------------
DROP TABLE IF EXISTS `mudao_site`;
CREATE TABLE IF NOT EXISTS `mudao_site` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `keywords` text NOT NULL,
  `description` text NOT NULL,    
  `qq` varchar(11) DEFAULT NULL,  
  `sortid` text NOT NULL,
  `url` text NOT NULL,
  `user` text NOT NULL,     
  `time` text NOT NULL,   
  `view` int(20) NOT NULL,
  `moon` int(20) NOT NULL,
  `day` int(20) NOT NULL,
  `date` text NOT NULL,
  `datem` text NOT NULL,
  `love` text NOT NULL,
  `icp` text NOT NULL,
  `kuai` int(2) NOT NULL DEFAULT '0',  
  `tui` int(2) NOT NULL DEFAULT '0',
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `shou` int(2) NOT NULL DEFAULT '0',
  `KuaiEdiTime` text NOT NULL,
  `KuaiTimeType` text NOT NULL,
  `TuiEdiTime` text NOT NULL,
  `TuiTimeType` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_post` 文章列表-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_post`;
CREATE TABLE IF NOT EXISTS `mudao_post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` text NOT NULL,
  `title` text NOT NULL,
  `keywords` text NOT NULL,
  `description` text NOT NULL,    
  `content` text NOT NULL,
  `sortid` text NOT NULL,
  `view` int(20) NOT NULL,
  `love` int(20) NOT NULL,
  `tui` int(2) NOT NULL DEFAULT '0',  
  `img` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_sort_site` 站点分类-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_sort_site`;
CREATE TABLE IF NOT EXISTS `mudao_sort_site` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sid` text NOT NULL,
  `sortname` text NOT NULL,
  `keywords` text NOT NULL,
  `description` text NOT NULL,  
  `icon` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `time` text NOT NULL,  
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_sort_post` 文章分类-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_sort_post`;
CREATE TABLE IF NOT EXISTS `mudao_sort_post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sid` text NOT NULL,
  `sortname` text NOT NULL,  
  `keywords` text NOT NULL,
  `description` text NOT NULL,    
  `icon` text NOT NULL,
  `time` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_user` 用户字段
-- ----------------------------
DROP TABLE IF EXISTS `mudao_user`;
CREATE TABLE `mudao_user` (
  `uid` INT(11) unsigned NOT NULL AUTO_INCREMENT,
  `userid` text NULL,
  `user` varchar(20) NOT NULL,
  `pwd` varchar(32) NOT NULL,
  `rmb` decimal(10,2) NOT NULL DEFAULT '0.00',
  `qq` varchar(12) NOT NULL,
  `email` varchar(80) NOT NULL,
  `power` tinyint(1) unsigned NOT NULL DEFAULT '0',   
  `type` tinyint(1) unsigned NOT NULL DEFAULT '0',
  `api_token` varchar(255) DEFAULT NULL,
  `api_ip` varchar(255) DEFAULT NULL,
  `access_token` text,
  `ip` varchar(255) DEFAULT NULL,
  `LogTime` text NOT NULL,
  `RegTime` text NOT NULL,
  PRIMARY KEY (`uid`),
  KEY `user` (`user`),
  KEY `qq` (`qq`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=2;

-- ----------------------------
-- 表的结构 `mudao_log` 运行日志-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_log`;
CREATE TABLE `mudao_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` int(11) unsigned NOT NULL DEFAULT '0',
  `type` varchar(20) NULL,
  `data` text NULL,
  `ip` varchar(20) DEFAULT NULL,
  `city` varchar(20) DEFAULT NULL,
  `date` datetime NOT NULL,
  `time` text NOT NULL,    
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_code` 发信邮箱验证码
-- ----------------------------
DROP TABLE IF EXISTS `mudao_code`;
CREATE TABLE `mudao_code` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` text NULL,
  `code` text NULL,
  `leixing` text NOT NULL,
  `ip` varchar(20) DEFAULT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '0',
  `editime` text NOT NULL,
  `time` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_chat` 在线聊天
-- ----------------------------
DROP TABLE IF EXISTS `mudao_chat`;
CREATE TABLE `mudao_chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(255) DEFAULT NULL,
  `user` varchar(255) DEFAULT NULL,
  `qq` varchar(255) DEFAULT NULL,
  `content` varchar(255) DEFAULT NULL,
  `time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_qiandao` 签到奖励
-- ----------------------------
DROP TABLE IF EXISTS `mudao_qiandao`;
CREATE TABLE `mudao_qiandao`(
  `id` INT(11) unsigned NOT NULL AUTO_INCREMENT,
  `uid` int(11) unsigned NOT NULL DEFAULT '1',
  `qq` VARCHAR(20) DEFAULT NULL,
  `rmb` int(11) NOT NULL DEFAULT '0',
  `date` date NOT NULL,
  `time` datetime NOT NULL,
  `continue` int(11) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY uid (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_collect_rule` 采集规则-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_collect_rule`;
CREATE TABLE IF NOT EXISTS `mudao_collect_rule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `url` text NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,  
  `type` tinyint(1) unsigned NOT NULL DEFAULT '1',   
  `time` text NOT NULL,     
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_collect_task` 采集任务-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_collect_task`;
CREATE TABLE IF NOT EXISTS `mudao_collect_task` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` text NOT NULL,
  `RuleId` text NOT NULL,
  `PostSortId` text NOT NULL,
  `SiteSortId` text NOT NULL,
  `TaskType` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `time` text NOT NULL,     
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_mingdan` 黑白名单-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_mingdan`;
CREATE TABLE IF NOT EXISTS `mudao_mingdan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip` text NOT NULL,
  `content` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '0',   
  `time` text NOT NULL,     
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `mudao_mistake` 错误站点-by木木
-- ----------------------------
DROP TABLE IF EXISTS `mudao_mistake`;
CREATE TABLE IF NOT EXISTS `mudao_mistake` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` text NOT NULL,
  `type` tinyint(1) unsigned NOT NULL DEFAULT '0',   
  `content` text NOT NULL,
  `user` text NOT NULL,     
  `time` text NOT NULL,     
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `mudao_pay` 支付订单列表
-- ----------------------------
DROP TABLE IF EXISTS `mudao_pay`;
CREATE TABLE `mudao_pay` (
  `id` INT(11) unsigned NOT NULL AUTO_INCREMENT,
  `trade_no` varchar(64) NOT NULL,
  `type` varchar(20) NULL,
  `othertype` varchar(20) NULL,
  `name` varchar(64) NULL,
  `money` varchar(32) NULL,
  `input` text NOT NULL,
  `addtime` datetime NULL,
  `endtime` datetime NULL,
  `ip` varchar(20) NULL,
  `uid` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `mudao_config`
-- ----------------------------
INSERT INTO `mudao_config` VALUES ('admin_user', 'admin');
INSERT INTO `mudao_config` VALUES ('admin_pwd', '123456');
INSERT INTO `mudao_config` VALUES ('cache', '');
INSERT INTO `mudao_config` VALUES ('name', '木木导航网');
INSERT INTO `mudao_config` VALUES ('kfqq', '123456');
INSERT INTO `mudao_config` VALUES ('email', '123456@qq.com');
INSERT INTO `mudao_config` VALUES ('weixin', '123456');
INSERT INTO `mudao_config` VALUES ('qqqun', '站长QQ群');
INSERT INTO `mudao_config` VALUES ('time', '2022-3-13');
INSERT INTO `mudao_config` VALUES ('snapshot', 'https://mini.s-shot.ru/1024x768/PNG/800/?');
INSERT INTO `mudao_config` VALUES ('apply', '1');
INSERT INTO `mudao_config` VALUES ('detail', '1');
INSERT INTO `mudao_config` VALUES ('order', 'id DESC');
INSERT INTO `mudao_config` VALUES ('autoPass', '0');
INSERT INTO `mudao_config` VALUES ('saveIco', '0');
INSERT INTO `mudao_config` VALUES ('title', '木木导航网 - 专注与分享');
INSERT INTO `mudao_config` VALUES ('keywords', '木木导航网,木木导航网,木木导航网');
INSERT INTO `mudao_config` VALUES ('description', '木木导航网的描述，作者QQ123456');
INSERT INTO `mudao_config` VALUES ('cronkey', 'ziran');

INSERT INTO `mudao_config` VALUES ('notice_html', 'Hi 我是描述');
INSERT INTO `mudao_config` VALUES ('foot_html', '暂无自定义内容');
INSERT INTO `mudao_config` VALUES ('icp', '暂无备案');

INSERT INTO `mudao_config` VALUES ('reg_open', '1');
INSERT INTO `mudao_config` VALUES ('power_open', '0');
INSERT INTO `mudao_config` VALUES ('zhaohui_open', '1');
INSERT INTO `mudao_config` VALUES ('set_user_view', '首页公告');
INSERT INTO `mudao_config` VALUES ('set_user_recharge', '在线充值公告');
INSERT INTO `mudao_config` VALUES ('set_user_power', '自助升级公告');
INSERT INTO `mudao_config` VALUES ('set_user_rmb', '1');
INSERT INTO `mudao_config` VALUES ('set_user_rmbs', '1');
INSERT INTO `mudao_config` VALUES ('set_user_power1', '10');
INSERT INTO `mudao_config` VALUES ('set_user_power2', '30');
INSERT INTO `mudao_config` VALUES ('user_code', '1');

INSERT INTO `mudao_config` VALUES ('adver_open', '1');
INSERT INTO `mudao_config` VALUES ('adver_time_type', '1');
INSERT INTO `mudao_config` VALUES ('adver_time', '1');
INSERT INTO `mudao_config` VALUES ('adver_buy_open', '4');
INSERT INTO `mudao_config` VALUES ('adver_money', '10');
INSERT INTO `mudao_config` VALUES ('adver_sh', '1');

INSERT INTO `mudao_config` VALUES ('sendemail', '1');
INSERT INTO `mudao_config` VALUES ('mail_cloud', '0');
INSERT INTO `mudao_config` VALUES ('mail_smtp', 'smtp.qq.com');
INSERT INTO `mudao_config` VALUES ('mail_port', '465');
INSERT INTO `mudao_config` VALUES ('mail_name', '123456@qq.com');
INSERT INTO `mudao_config` VALUES ('mail_pwd', 'qxvthyqttnrqdhdb');
INSERT INTO `mudao_config` VALUES ('email_temp', '1');
INSERT INTO `mudao_config` VALUES ('mail_recv', '12345678@qq.com');

INSERT INTO `mudao_config` VALUES ('template', 'dao');

INSERT INTO `mudao_config` VALUES ('logo_img', '../assets/images/logo.png');
INSERT INTO `mudao_config` VALUES ('banner_img', '../assets/images/banner.png');
INSERT INTO `mudao_config` VALUES ('weixin_img', '../assets/images/weixin.png');
INSERT INTO `mudao_config` VALUES ('site_img', '../assets/images/site_ing.gif');
INSERT INTO `mudao_config` VALUES ('post_png', '../assets/images/post_png.png');
INSERT INTO `mudao_config` VALUES ('post_img', '../assets/images/post_ing.gif');

INSERT INTO `mudao_config` VALUES ('api_ico', '../common/ico/?url=');
INSERT INTO `mudao_config` VALUES ('ico_png', '../common/ico/favicon.png');
INSERT INTO `mudao_config` VALUES ('alipay_api', '2');
INSERT INTO `mudao_config` VALUES ('tenpay_api', '2');
INSERT INTO `mudao_config` VALUES ('qqpay_api', '2');
INSERT INTO `mudao_config` VALUES ('wxpay_api', '2');
INSERT INTO `mudao_config` VALUES ('epays_open', '0');
INSERT INTO `mudao_config` VALUES ('cdnserver', '0');
INSERT INTO `mudao_config` VALUES ('cdnpublic', '0');
INSERT INTO `mudao_config` VALUES ('web_weihu', '0');
INSERT INTO `mudao_config` VALUES ('qqtz', '0');
INSERT INTO `mudao_config` VALUES ('new_user_list', '1');
INSERT INTO `mudao_config` VALUES ('baidujs', '0');
INSERT INTO `mudao_config` VALUES ('360js', '0');
INSERT INTO `mudao_config` VALUES ('is_reg', '0');
INSERT INTO `mudao_config` VALUES ('check_url', '1');
INSERT INTO `mudao_config` VALUES ('collect_open', '1');
INSERT INTO `mudao_config` VALUES ('collect_post_open', '0');
INSERT INTO `mudao_config` VALUES ('collect_post_url', '1');
INSERT INTO `mudao_config` VALUES ('baidu_token', 'http://data.zz.baidu.com/urls?site=xxxxxxxxx&token=xxxxxxxxx');
INSERT INTO `mudao_config` VALUES ('ad_check', '0');
INSERT INTO `mudao_config` VALUES ('ad_tz', '1');
INSERT INTO `mudao_config` VALUES ('ad_check_youke', '1');
INSERT INTO `mudao_config` VALUES ('ad_check_user', '1');
INSERT INTO `mudao_config` VALUES ('site', '1');
INSERT INTO `mudao_config` VALUES ('site_tz', '1');
INSERT INTO `mudao_config` VALUES ('tui_list', '15');
INSERT INTO `mudao_config` VALUES ('kuai_list', '15');
INSERT INTO `mudao_config` VALUES ('site_list', '25');
INSERT INTO `mudao_config` VALUES ('page_list', '25');
INSERT INTO `mudao_config` VALUES ('view', '1');
INSERT INTO `mudao_config` VALUES ('ranking', 'id');
INSERT INTO `mudao_config` VALUES ('target', '1');
INSERT INTO `mudao_config` VALUES ('post_open', '1');
INSERT INTO `mudao_config` VALUES ('post_list', '10');
INSERT INTO `mudao_config` VALUES ('post_ranking', 'id');
INSERT INTO `mudao_config` VALUES ('post_view', '1');
INSERT INTO `mudao_config` VALUES ('text_moon', '5');
INSERT INTO `mudao_config` VALUES ('text_permanent', '100');
INSERT INTO `mudao_config` VALUES ('ad_img_home_moon', '30');
INSERT INTO `mudao_config` VALUES ('ad_img_home_permanent', '88');
INSERT INTO `mudao_config` VALUES ('ad_img_apply_moon', '10');
INSERT INTO `mudao_config` VALUES ('ad_img_apply_permanent', '50');
INSERT INTO `mudao_config` VALUES ('ad_img_such_moon', '5');
INSERT INTO `mudao_config` VALUES ('ad_img_such_permanent', '30');
INSERT INTO `mudao_config` VALUES ('ad_img_site_moon', '5');
INSERT INTO `mudao_config` VALUES ('ad_img_site_permanent', '30');
INSERT INTO `mudao_config` VALUES ('ad_img_sites_moon', '5');
INSERT INTO `mudao_config` VALUES ('ad_img_sites_permanent', '30');
INSERT INTO `mudao_config` VALUES ('ad_img_post_moon', '5');
INSERT INTO `mudao_config` VALUES ('ad_img_post_permanent', '30');
INSERT INTO `mudao_config` VALUES ('ad_img_posts_moon', '5');
INSERT INTO `mudao_config` VALUES ('ad_img_posts_permanent', '30');
INSERT INTO `mudao_config` VALUES ('site_kuai_moon', '5');
INSERT INTO `mudao_config` VALUES ('site_kuai_permanent', '30');
INSERT INTO `mudao_config` VALUES ('site_tui_moon', '10');
INSERT INTO `mudao_config` VALUES ('site_tui_permanent', '80');
INSERT INTO `mudao_config` VALUES ('Sql_fangshi', 'DESC');
INSERT INTO `mudao_config` VALUES ('sitemap_site', '100');
INSERT INTO `mudao_config` VALUES ('sitemap_post', '100');
INSERT INTO `mudao_config` VALUES ('qiandao_open', '1');
INSERT INTO `mudao_config` VALUES ('qiandao_rmb', '1');
INSERT INTO `mudao_config` VALUES ('qiandao_rmbmin', '1');
INSERT INTO `mudao_config` VALUES ('qiandao_rmbmax', '10');
INSERT INTO `mudao_config` VALUES ('qiandao_day', '10');
INSERT INTO `mudao_config` VALUES ('qiandao_msg', '1');
INSERT INTO `mudao_config` VALUES ('check_msg', '1');

-- ----------------------------
-- 转存表中的数据 `mudao_nav`
-- ----------------------------
INSERT INTO `mudao_nav` (`id`, `nid`, `name`, `url`, `icon`, `type`, `time`) VALUES
(1, '1', '导航首页', './', 'fa-home', '1', '2022-02-21 07:15'),
(2, '2', '申请收录', '../apply.html', 'fa-plus-square', '1', '2022-02-21 08:15'),
(3, '3', '排行榜单', '../ranking.html', 'fa-flag', '1', '2022-02-21 09:15'),
(4, '4', '关于本站', '../about.html', 'fa-info-circle', '1', '2022-02-21 10:15'),
(5, '5', '用户后台', '../user', 'fa-user', '1', '2022-02-21 11:15')