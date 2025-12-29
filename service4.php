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
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition flex">
                <div class="txt-title">해외전시 지원을 통해 <span class="color-gwp2">기업의 성장 발판</span>을 마련하세요</div>
                <div class="ador"><img src="./assets/img/ador.png"></div>
            </div>
        </div>

        <!-- wrap-02-exhibition을 flexbox로 설정 -->
        <div class="wrap-02-exhibition">
            <?
            $arr_bg = ['./assets/img/b2b.jpg','./assets/img/exhibition.jpg','./assets/img/marketing.jpg','./assets/img/export.jpg','./assets/img/vendor.jpg','./assets/img/goverment.jpg']; //배경이미지 선언
            $arr_bg2 = ['./assets/img/icon/cooperation.png','./assets/img/icon/exhibitor.png','./assets/img/icon/marketing.png','./assets/img/icon/logistics.png','./assets/img/icon/vendor.png','./assets/img/icon/government.png'];
            $n2 = 1;
            for($n1=0; $n1<6; $n1++) {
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
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('<?= $arr_bg[$n1] ?>')"></div>                    
                <div class="txt-con service4_area">
                    <!--<div class="icon" style="background-image: url('<?= $arr_bg2[$n1] ?>')"></div>-->
                    <h2 class="font-24 color_navy"><?= $txt_title1 ?></h2>
                    <p class="font-16" style="line-height:1.5"><?= $txt_con ?> <span style="font-size:12px;"><?= $txt_title2 ?></span></p>
                </div>
            </div>
            <?
                $n_count = '0'.$n2;
                $n2++;
            }
            ?>
        </div>

		<div class="wrap-btn" style="text-align: center; margin:30px; 0"><?= $btn_quote ?></div>
    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
