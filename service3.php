<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 3;
$page_name = 'service3';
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
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'ONOFFLINE-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">01</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">온,오프라인 행사 운영 <span class="font-14 fw-light color-aaa">OPERATION OF ONLINE & OFFLINE <EVENTS></EVENTS></span></div>
                <div class="txt-con txt-margin"><?= $txt2 ?></div>
				<div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/operation.jpg');"></div>
        </div>

        <!-- 02 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'AGENCY&RECRUITMENT-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt3 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">02</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">행사(전시회) 대행 및 섭외 <span class="font-14 fw-light color-aaa">EVENT AGENCY & RECRUITMENT <EVENTS></EVENTS></span></div>
                <div class="txt-con txt-margin"><?= $txt3 ?></div>
				<div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/event3.jpg');"></div>
        </div>
		
		<!-- 03 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PLANNING-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt4 = $rowa['txt_ko'];
        ?>
		<div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">03</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">행사 기획 <span class="font-14 fw-light color-aaa">EVENT PLANNING <EVENTS></EVENTS></span></div>
                <div class="txt-con txt-margin"><?= $txt4 ?></div>
				<div class="wrap-btn"><?= $btn_quote ?></a>
                </div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/plan.jpg');"></div>
        </div>

    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
