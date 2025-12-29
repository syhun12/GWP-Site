<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 2;
$page_name = 'service2';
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
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'B2B-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition flex">
                <div class="txt-num color-gwp2">01</div>
                <div class="txt-headline">B2B 사업<span class="font-14 fw-light color-ddd">B2B</span></div>
                <div class="txt-con"><?= $txt2 ?></div>
				<div>
					<div class="title">PROCESS </div>
					<div class="process2" style="height: auto">
						<ul>
							<li class="fw-light">
								<p><img src="./assets/img/applicant.png" alt=""></p>
								<p class="fw-bold">B2B 신청</p>
								<p class="lh-1">바이어/셀러의 <br>매칭신청</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/Graph Report Script.png" alt=""></p>
								<p class="fw-bold">기업/제품분석 </p>
								<p class="lh-1">고객이 제공한 <br>정보를 기반으로 <br>분석</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/promise.png" alt=""></p>
								<p class="fw-bold">B2B 매칭</p>
								<p class="lh-1">적합한 기업과 <br>B2B 매칭 스케쥴 <br>조정</p>
							</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">
								<p><img src="./assets/img/meeting.png" alt=""></p>
								<p class="fw-bold">진행</p>
								<p class="lh-1">대면/비대면 <br>B2B 미팅 진행</p>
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
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
