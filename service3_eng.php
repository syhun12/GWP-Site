<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 3;
$page_name = 'service3';
include $_SERVER['DOCUMENT_ROOT']."/inc/head_eng.php";
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage_eng.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_eng_subpage.php'; ?>

    <div class="mt-5 wrap-service">

        <!-- Banner -->
        <? include_once "./banner_business_eng.php"; ?>

        <!-- 01 -->
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">01</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">OPERATION OF ONLINE & OFFLINE EVENTS</div>
                <div class="txt-con txt-margin">We plan and operate various offline events held by institutions and companies such as exhibitions, conferences, forums, and seminars. We also operate a hybrid event that combines online and offline events using our own platform.
				</div>
				<div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/operation.jpg');"></div>
        </div>

        <!-- 02 -->
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">02</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">EVENT AGENCY & RECRUITMENT</div>
                <div class="txt-con txt-margin">It manages and supports all the processes of the event, including exhibition planning, promotion, recruitment, and operation, and realizes customer needs and ideas. It provides services to recruit exhibition participants and visitors and recruit buyers by utilizing the GWP network and target marketing strategy.
				</div>
				<div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/event3.jpg');"></div>
        </div>
		
		<!-- 03 -->
		<div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">03</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">EVENT PLANNING</div>
                <div class="txt-con txt-margin">By analyzing the characteristics, scale, client, and brand of the event, we support from event planning to successful operation such as budgeting, location selection, infra installation, marketing and promotion, and on-site adjustment. The GWP provides services in all directions of event planning.
				</div>
				<div class="wrap-btn"><?= $btn_quote ?></a>
                </div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/plan.jpg');"></div>
        </div>

    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
