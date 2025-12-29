<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 1;
$page_name = 'service1';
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

        <!-- 01 마케팅 -->
        <?
        $sqla = "select txt_en from txt_page_t where page = '{$page_name}' and screen = 'MARKETING-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt2 = $rowa['txt_en'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">01</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">MARKETING</div>
                <div class="txt-con"><?= $txt2 ?></div>
				<div class="">
					<div class="title">PROCESS </div>
					<div class="process">
						<ul>
							<li class="fw-light">Customer Needs <br> Analysis</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">Proper Market <br> Analysis</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">Apply to Marketing <br>channels and Platform</li>
							<li class="fw-light "><i class="xi-angle-right"></i></li>
							<li class="fw-light">Implementation and <br>follow-up management</li>
						</ul>
					</div>
				</div>
                <div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/marketing_01.jpg');"></div>
        </div>

        <!-- 02 컨설팅 -->
        <?
        $sqla = "select txt_en from txt_page_t where page = '{$page_name}' and screen = 'CONSULTING-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt3 = $rowa['txt_en'];
        ?>
        <div class="wrap-01-exhibition bg-light">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">02</div>
                <div class="font-18 fw-bold" style="margin-bottom: 1.1rem">CONSULTING</div>
                <div class="txt-con"><?= $txt3 ?></div>
				<div>
					<div class="title">PROCESS</div>
					<div class="process">
						<ul>
                          <li class="fw-light">Customer Needs <br>Analysis</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Extablish strategy to <br>complement vulnerabilities</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Select Target<br>market</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Implement customized <br>commercialization<br>strategies</li>
                      </ul>
					</div>					
				</div>
                <div class="wrap-btn"><?= $btn_quote ?></div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/consulting.jpg');"></div>
        </div>

        <!-- 03 -->
        <?
        $sqla = "select txt_en from txt_page_t where page = '{$page_name}' and screen = 'PROMOTION-txt' ";
        $rowa = $DB->fetch_assoc($sqla);
        $txt4 = $rowa['txt_en'];
        ?>
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">03</div>
                <div class="txt-headline">PROMOTION</div>
                <div class="txt-con"><?= $txt4 ?></div>
				<div>
					<div class="title">PROCESS</div>
					<div class="process">
						<ul>
                          <li class="fw-light">Customer Needs <br>Analysis</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Create and select <br>content </li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Select effective <br>promotion channel</li>
                          <li class="fw-light"><i class="xi-angle-right"></i></li>
                          <li class="fw-light">Implement target market <br>customized advertisement</li>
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
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
