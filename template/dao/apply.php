<?php
/*
 * @Author : 孜然
 * @Url : zrv7.com
 * @Date : 2021-10-7 03:58
 * @Project : 孜然导航系统
 * @Qq : 2937978586
 */
$title='申请收录 - '.$conf['title'];
$keywords='申请收录,'.$conf['keywords'];
$description='申请收录,'.$conf['description'];
include("header.php");
$cntsite=$DB->count("SELECT count(*) from zrdao_site WHERE 1");
$cntapply=$DB->count("SELECT count(*) from zrdao_check_site WHERE 1 ");
?>
<div class="container">
    <div class="card board">
        <span class="icon"><i class="fa fa-home"></i></span>
        <a href="../">导航首页</a>&nbsp;»&nbsp;<span>申请收录</span>
    </div>
    <div class="card">
        <div class="card-head">
            <i class="fa fa-bookmark" aria-hidden="true"></i>共计收录：<font color="green"><?php echo $cntsite; ?></font> - 待审网站：<font color="red"><?php echo $cntapply; ?></font></a>
        </div>
    </div>
    <?php Ad('img','2');?>
    <div class="card">
        <div class="card-head">
            <i class="fa fa-plus-square fa-fw"></i>申请收录
            <a href="../user" class="more">快审站点</a>
        </div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">站点链接</label>
                    <div class="layui-input-block">
                        <input type="text" class="layui-input" name="url" id="url" value="http://" placeholder="请输入站点链接[必填]">
                        <a id="tdk" lay-filter="tdk" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                            获取TDK</a>
                    </div>
                </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点分类</label>
                    <div class="layui-input-block">
                        <select class="layui-input" name="sortid">
                            <?php
                            $ZR=$DB->query("SELECT * FROM zrdao_sort_site order by sid asc");
                            while($row = $DB->fetch($ZR))
                            {
                                ?>
                                <option value="<?php echo $row['id'];?>"><?php echo $row['sortname'];?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">站长QQ</label>
                    <div class="layui-input-block">
                        <input type="text" name="qq" placeholder="请输入您的QQ[非必填]" class="layui-input" />
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">网站标题</label>
                    <div class="layui-input-block">
                        <input type="text" name="title" id="title" placeholder="请输入您的网站标题[必填]"  class="layui-input" />
                    </div>
                </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label" style="padding-left: 0;padding-right: 0;">关键词</label>
                    <div class="layui-input-block">
                        <input type="text" placeholder="关键字词请用逗号隔开，一般3-8个为佳[必填]" name="keywords" id="keywords" class="layui-input">
                    </div>
                </div>
                <div class="layui-form-item layui-form-text">
                    <label class="layui-form-label">站点描述</label>
                    <div class="layui-input-block">
                        <textarea class="layui-textarea" name="description" id="description" placeholder="请输入网站描述[必填]" ></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">备案号</label>
                    <div class="layui-input-block">
                        <input type="text" name="icp" id="icp" placeholder="请输入您的备案号[非必填]" class="layui-input" />
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-row">
                        <div class="layui-col-xs8">
                            <label class="layui-form-label">验证码</label>
                            <div class="layui-input-block">
                                <input type="text" class="layui-input" style="width:100%;" id="code" name="code" placeholder="填写图形验证码">
                            </div>
                        </div>
                        <div class="layui-col-xs4">
                            <div style="margin-left: 10px;">
                                <img id="codeimg" src="../user/code.php?r=<?php echo TIMESTAMP;?>" height="38" onclick="this.src='../user/code.php?r='+Math.random();" title="点击更换验证码" class="layadmin-user-login-codeimg">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="oz-center" style="margin-bottom: 8px">
                    <button class="oz-btn oz-bg-blue" type="submit" lay-submit lay-filter="noticeBtn" style="margin-right: 10px">
                        <i class="fa fa-telegram fa-fw" aria-hidden="true"></i> 立即提交
                    </button>
                    <button class="oz-btn oz-bg-red" type="reset" id="formreset"><i class="fa fa-refresh fa-fw" aria-hidden="true"></i>
                        重置输入
                    </button>
                </div>
        </div>
        </form>
    </div>
</div>
</div>
<script type="text/javascript">
    layui.use(['form', 'element','jquery', 'admin', 'tagsInput', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var tagsInput = layui.tagsInput;
        var admin = layui.admin;
        var notice = layui.notice;
        $('#formreset').click(function () {
            document.getElementById("formBasForm").reset();
            notice.destroy();
            notice.msg('重置表单成功！', {animateInside: true, icon: 1});
        });
        form.on('submit(noticeBtn)', function (data) {
            var url = $("input[name='url']").val();
            var qq = $("input[name='qq']").val();
            var title = $("input[name='title']").val();
            var keywords = $("input[name='keywords']").val();
            var description = $("textarea[name='description']").val();
            var icp = $("input[name='icp']").val();
            var sortid = $("select[name='sortid']").val();
            var code = $("input[name='code']").val();
            admin.btnLoading('[lay-filter="noticeBtn"]',' 添加中');
            var ii = layer.load(2, {shade:[0.1,'#fff']});
            notice.destroy();
            $.ajax({
                type: "POST",
                url: "../common/ajax.php?act=apply",
                data : {url:url,qq:qq,title:title,keywords:keywords,description:description,icp:icp,sortid:sortid,code:code},
                dataType: "json",
                success: function(data) {
                    layer.close(ii);
                    admin.btnLoading('[lay-filter="noticeBtn"]', false);
                    if (data.code == 0) {
                        notice.msg(data.msg, {animateInside: true, icon: 1});
                    } else {
                        notice.msg(data.msg, {animateInside: true, icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('代码错误，站长QQ2937978586', {animateInside: true, icon: 2});
                    return false;
                }
            });
            return false;
        });
        //孜然网址导航系统原创TDK获取写法，借鉴请留版权！
        //更新于孜然导航系统V2.8版本
        $('#tdk').click(function() {
            var url = $("input[name='url']").val();
            var ii = notice.msg('正在获取中..', {icon: 4, close: true});
            $.ajax({
                type: "POST",
                dataType: "json",
                url: '/common/Api/zr_tdk.php?url='+$("#url").val(),
                success: function(data) {
                    notice.destroy();
                    if (data.code == 0) {
                        notice.msg(data.msg, {icon: 1});
                        $("#title").val(data["title"]);
                        $("#keywords").val(data["keywords"])
                        $("#description").html(data["description"])
                        $("#icp").val(data["icp"])
                    } else {
                        notice.msg(data.msg, {icon: 2});
                    }
                },
                error:function(data){
                    notice.msg('服务器错误！', {animateInside: true, icon: 2});
                    return false;
                }
            });
        });
    });
</script>
<?php
include("footer.php");
?>
</body>
</html>