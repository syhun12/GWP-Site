<!-- Floating Buttons -->
<?php
include $_SERVER['DOCUMENT_ROOT'].'/floatingbuttons.php';
$sql = "select s_link from social_t where act = 'linkedin' ";
$row = $DB->fetch_assoc($sql);
$url_linkedin = $row['s_link'];

$sql = "select s_link from social_t where act = 'facebook' ";
$row = $DB->fetch_assoc($sql);
$url_facebook = $row['s_link'];

$sql = "select s_link from social_t where act = 'blog' ";
$row = $DB->fetch_assoc($sql);
$url_blog = $row['s_link'];

$sql = "select * from familysite_t where f_type = 'ko' order by f_order, idx";
$list_f = $DB->select_query($sql);

?>

<!-- Footer -->
<footer class="footer py-4">
    <div class="container">
        <div class="row space-between">
            <div class="col-lg-4 my-3 my-lg-0 text-left wrap-left-footer">
                <img src="<?=CDN_HTTP?>/assets/img/GWP_ci.png" alt="" style="height: 30px;">
                <div class="mt-2">
                    <div class="fw-bold font-16"><?= $config['comp_name_kor'] ?></div>
                    <div class="font-14 mt-2"><?= $config['comp_addr_kor'] ?></div>
                    <div class="reactive-flex font-14">
                        <div><span class="show-part">문의</span> <a href="tel:<?= $config['comp_tel'] ?>"><?= $config['comp_tel_view'] ?></a></div>
                        <span class="show-part">&nbsp;|&nbsp;</span>
                        <div><a href="mailto:info@gwpacific.com"><?= $config['comp_email'] ?></a></div>
                    </div>
                    <div class="font-12 mt-4">Copyright &copy; <?= $config['comp_name_eng'] ?>.2018</div>
                </div>
            </div>
			<div class="menu-footer" style="width: auto!important">
				<div class="sns">
					<ul>
						<li class="linkedin font-24"><a href="<?= $url_linkedin ?>" target="_blank" style="color: #aaa"><i class="xi-linkedin"></i></a></li>
						<!--<li class="facebook font-24"><a href="<?= $url_facebook ?>" target="_blank" style="color: #aaa"><i class="xi-facebook"></i></a></li>-->
						<li class="naver font-24"><a href="<?= $url_blog ?>" target="_blank" style="color: #aaa"><i class="xi-naver"></i></a></li>
					</ul>
				</div>
                <!--<? if(count($list_f)>0){ ?>
                <select class="form-select form-select-sm" style="max-width: 150px" onChange="window.open(value,'_blank');">
                    <option value="">Family Site</option>
                    <?
                    foreach ($list_f as $fs){
                        ?>
                        <option value="<?= $fs['f_url'] ?>"><?= $fs['f_name'] ?></option>
                        <?
                    }
                    ?>
                </select>
                <? } ?>-->
            </div>

            <!--<? if($_SERVER["REMOTE_ADDR"]!='115.22.171.101'){ ?>
            <div class="menu-footer" style="width: auto!important">
				<div class="sns">
					<ul>
						<li class="linkedin font-24"><a href="<?= $url_linkedin ?>" target="_blank" style="color: #aaa"><i class="xi-linkedin"></i></a></li>
						<li class="facebook font-24"><a href="<?= $url_facebook ?>" target="_blank" style="color: #aaa"><i class="xi-facebook"></i></a></li>
						<li class="naver font-24"><a href="<?= $url_blog ?>" target="_blank" style="color: #aaa"><i class="xi-naver"></i></a></li>
					</ul>
				</div>
                <? if(count($list_f)>0){ ?>
                <select class="form-select form-select-sm" style="max-width: 150px" onChange="window.open(value,'_blank');">
                    <option value="">Family Site</option>
                    <?
                    foreach ($list_f as $fs){
                        ?>
                        <option value="<?= $fs['f_url'] ?>"><?= $fs['f_name'] ?></option>
                        <?
                    }
                    ?>
                </select>
                <? } ?>
            </div>
            <? } ?>-->

        </div>
    </div>
</footer>

</body>
</html>