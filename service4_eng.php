<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 4;
$page_name = 'service4';
include $_SERVER['DOCUMENT_ROOT']."/inc/head_eng.php";
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage_eng.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_eng_subpage.php'; ?>

    <div class="mt-5 wrap-service">

        <!-- Banner -->
        <div class="wrap-banner-exhibition" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url('./assets/img/marketing_banner.jpg') ;">
            <div class="text-center">
                <div class="color-gwp2 font-14">Business Area</div>
                <div class="font-20 fw-bold color-fff mt-1">Exhibition Support</div>
                <div class="font-14 color-fff mt-3">We are carrying out an overseas exhibition support project to help companies advance into overseas exhibitions.</div>
            </div>
        </div>

        <!-- 01 -->
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition flex">
                <div class="txt-title">Establish a <span class="color-gwp2">“foundation for corporate growth”</span> through overseas exhibition support</div>
                <div class="ador"><img src="./assets/img/ador.png"></div>
            </div>
        </div>
        <div class="wrap-02-exhibition">
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/b2b.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/cooperation.png')"></div>
                    <h2 class="font-24 color_navy">Overseas exhibition local B2B support</h2>
                    <p class="font-16" style="line-height:1.25">Customized exhibition local B2B meeting matching possible through our global buyer DB <span style="font-size:12px;"></span></p>
                </div>
            </div>
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/exhibition.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/exhibitor.png')"></div>
                    <h2 class="font-24 color_navy">Total local support for global exhibitions</h2>
                    <p class="font-16" style="line-height:1.25">Support for procedures for participating in overseas exhibitions<br><span style="font-size:12px;">(Exhibition participation support including customized exhibition selection, booth support, participation management, and buyer solicitation)</span></p>
                </div>
            </div>
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/marketing.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/marketing.png')"></div>
                    <h2 class="font-24 color_navy">Local Marketing & Promotion</h2>
                    <p class="font-16" style="line-height:1.25">Conduct marketing processes and promotions through market research and competitor analysis <span style="font-size:12px;">(Establishment/implementation of various marketing strategies such as content development, strategy, and promotion channel selection)</span></p>
                </div>
            </div>
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/export.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/logistics.png')"></div>
                    <h2 class="font-24 color_navy">Initial exports</h2>
                    <p class="font-16" style="line-height:1.25">Initial export procedure support for companies beginning to export <span style="font-size:12px;">(Market analysis, product analysis, export document preparation, etc.)</span></p>
                </div>
            </div>
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/vendor.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/vendor.png')"></div>
                    <h2 class="font-24 color_navy">Support for vendor registration and local business visits</h2>
                    <p class="font-16" style="line-height:1.25">Interpreting, local contact, meeting coordination, etc. for local meetings and vendor registration with global ship owners<span style="font-size:12px;"></span></p>
                </div>
            </div>
            <div class="ele-02-exhibition">
                <div class="support_img" style="background-image: url('./assets/img/goverment.jpg')"></div>                    
                <div class="txt-con service4_area" style="padding-top: 45px;">
                    <div class="icon" style="background-image: url('./assets/img/icon/government.png')"></div>
                    <h2 class="font-24 color_navy">National support project</h2>
                    <p class="font-16" style="line-height:1.25">Support for exhibition participation in accordance with the characteristics of each national support project. Securing national support funds by establishing business strategies and conducting consulting. <span style="font-size:12px;"></span></p>
                </div>
            </div>
        </div>
		<div class="wrap-btn" style="text-align: center; margin:30px; 0"><?= $btn_quote ?></div>
    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
