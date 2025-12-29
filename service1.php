<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 1;
$page_name = 'service1';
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

        <!-- 01 마케팅 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'MARKETING-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">01</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">마 케 팅 <span class="font-14 fw-light color-aaa">MARKETING</span></div>
                <div class="txt-con"><?= $txt2 ?></div>
				<div class="">
					<div class="title">PROCESS </div>
					<div class="process">
						<ul>
							<li class="fw-light">고객니즈<br>분석</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">적합한<br>시장분석</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">마케팅채널<br>및 플랫폼 적용</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">수행 및 <br>사후관리</li>
						</ul>
					</div>
				</div>
                <div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/marketing_01.jpg');"></div>
        </div>

        <!-- 02 컨설팅 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'CONSULTING-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt3 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition bg-light">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">02</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">컨 설 팅 <span class="font-14 fw-light color-aaa">CONSULTING</span></div>
                <div class="txt-con"><?= $txt3 ?></div>
				<div>
					<div class="title">PROCESS</div>
					<div class="process">
						<ul>
                          <li class="fw-light">고객 니즈<br>분석</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">취약점 보완<br>전략 수립</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">타겟<br>시장 선정</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">맟춤 사업화<br>전략수립 및 실행</li>
                      </ul>
					</div>					
				</div>
                <div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/consulting.jpg');"></div>
        </div>

        <!-- 03 -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = '{$page_name}' and screen = 'PROMOTION-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt4 = $rowa['txt_ko'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">03</div>
                <div class="txt-headline">홍보 <span class="font-14 fw-light color-aaa">PROMOTION</span></div>
                <div class="txt-con"><?= $txt4 ?></div>
				<div>
					<div class="title">PROCESS</div>
					<div class="process">
						<ul>
                          <li class="fw-light">고객 니즈<br>분석</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">컨텐츠 제작 <br>및 선정</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">알맞은 홍보 <br>매체 선정</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">타겟시장 맞춤 <br>홍보진행</li>
                      </ul>
					</div>					
				</div>
                <div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/adverting.jpg');"></div>
        </div>

    </div>
	<script>
		$('.reference-img').slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          autoplay: true,
          autoplaySpeed: 2000,
          control:false,
          arrow:false,
      });
	</script>
</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
