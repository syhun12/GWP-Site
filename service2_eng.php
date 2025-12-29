<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 2;
$page_name = 'service2';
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
        <?
        $sqla = "select txt_en from txt_page_t where page = '{$page_name}' and screen = 'B2B-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_en'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition flex">
                <div class="txt-num color-gwp2">01</div>
                <div class="txt-headline">B2B Business<span class="font-14 fw-light color-ddd">B2B</span></div>
                <div class="txt-con">We perform appropriate B2B matching by researching the industry, target customers, and requirements of customers who have gone through the B2B platform registration process and utilizing the corporate/product analysis results and the expertise and network of the B2B Business division.</div>
				<div>
					<div class="title">PROCESS </div>
					<div class="process2" style="height: auto">
						<ul>
							<li class="fw-light">
								<p><img src="./assets/img/applicant.png" alt=""></p>
								<p class="fw-bold">B2B Application</p>
								<p class="lh-1">Mactching request <br> from Buyer/Seller</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/Graph Report Script.png" alt=""></p>
								<p class="fw-bold">Corporate/Product Analysis</p>
								<p class="lh-1">Analysis based on <br> customer-provided info</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/promise.png" alt=""></p>
								<p class="fw-bold">B2B Matching</p>
								<p class="lh-1">Adjust the B2B matching schedule</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/meeting.png" alt=""></p>
								<p class="fw-bold">Proceed</p>
								<p class="lh-1">Conduct <br>on/offline <br>B2B meetings</p>
							</li>
						</ul>
					</div>
				</div>
                <div class="wrap-btn" style="text-align: center;"><?= $btn_quote ?></div>
				
            </div>
        </div>

    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
