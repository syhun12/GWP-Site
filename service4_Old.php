<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 4;
$page_name = 'service4';
include $_SERVER['DOCUMENT_ROOT']."/inc/head.php";
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_subpage.php'; ?>

    <div class="mt-5 wrap-service">

        <!-- Banner -->
        <? include_once "./banner_business_kor.php"; ?>

        <!-- 01 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PLATFORM-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_ko'];
        ?>
		
		<div style="margin: 0 auto; text-align: center;"><img src="./assets/img/update.jpg" alt=""></div>
		
       <!-- <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition flex">
                <div class="txt-num color-gwp2">01</div>
                <div class="txt-headline">해외 전시 지원 <span class="font-14 fw-light color-aaa">OVERSEA EXHIBITION SUPPORT</span></div>
                <div class="txt-con"><?= $txt2 ?></div>
				<div>
					<div class="platform">
						<div class="komts">
							<p><img src="./assets/img/KOMTS_Logo.png" alt=""></p>
							<p style="margin-bottom:0; line-height:auto;">조선해양 2.5D 플랫폼</p>
						</div>
						<div class="metaverse">
							<p><img src="./assets/img/logo3.png" alt=""></p>
							<p style="margin-bottom:0; line-height:auto;">3D 메타버스 플랫폼 </p>
						</div>
					</div>
				</div>				
            </div>
        </div>-->

        <!--<?
        $arr_bg = ['./assets/img/komts.jpg','./assets/img/main-platform03.jpg'];
        $n2 = 1;
        for($n1=0; $n1<2; $n1++){
            $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PLATFORM-ele{$n2}-title1' ";
            $rowa = $DB->fetch_assoc($sqla);
            $txt_title1 = $rowa['txt_ko'];
            $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PLATFORM-ele{$n2}-title2' ";
            $rowa = $DB->fetch_assoc($sqla);
            $txt_title2 = $rowa['txt_ko'];
            $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PLATFORM-ele{$n2}-txt' ";
            $rowa = $DB->fetch_assoc($sqla);
            $txt_con = $rowa['txt_ko'];
            ?>
            <div class="wrap-01-exhibition bg-light">
                <div class="ele-01-exhibition">
                    <div class="txt-num color-gwp2">01</div>
                    <div class="font-18 fw-bold" style="margin-bottom: 1.1rem"><?= $txt_title1 ?> <span class="font-14 fw-light color-aaa"><?= $txt_title2 ?></span></div>
                    <div class="txt-con txt-margin"><?= $txt_con ?></div>
                </div>
                <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('<?= $arr_bg[$n1] ?>');"></div>
            </div>
            <?
            $n_count = '0'.$n2;
            $n2++;
        }
        ?>-->

		<div class="wrap-btn" style="text-align: center; margin:30px; 0"><?= $btn_quote ?></div>
    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
