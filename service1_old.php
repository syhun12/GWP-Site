<?php
$m_name = "SERVICE";
$title = "SERVICE";
$mn_num1 = 2;
$mn_num2 = 1;
include $_SERVER['DOCUMENT_ROOT']."/inc/head.php";
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_subpage.php'; ?>

    <div class="mt-5 wrap-service">

        <!-- Banner -->
        <div class="wrap-banner-exhibition" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url('./assets/img/marketing_banner.jpg'); background-position: center;">
            <div class="text-center">
                <div class="color-gwp2 font-14">Business Area</div>
                <div class="font-20 fw-bold color-fff mt-1">마케팅ㆍ홍보</div>
                <div class="font-14 color-fff mt-3">우리는 혁신적이고 창의적인 마케팅 솔루션을 제공하는 기업으로, 고객들의 비즈니스를 성공적으로 이끄는데 전념하고 있습니다.<br>다양한 산업 분야에서의 경험과 전문 지식을 바탕으로 고객사의 독특한 요구사항에 부응하는 맞춤형 전략을 제시합니다. </div>
            </div>
        </div>

        <!-- 01 -->
        <div class="wrap-01-exhibition">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">01</div>
                <div class="font-18 fw-bold">마 케 팅 <span class="font-14 fw-light color-ddd">MARKETING</span></div>
                <div class="txt-con">디지털마케팅(검색엔진,SNS 등), 기업 컨텐츠 마케팅(웹페이지, 브로슈어, 영상 등),<br>판매 프로모션, 이벤트 마케팅 등 다양한 방식의 맞춤형 마케팅 전략을 제공합니다.</div>
                <div class="wrap-btn">
                    <a href="https://komts.kr/2021/main/index_Hall1_kor.html" target="_blank">
                        <button class="btn-go2 bgcolor-gwp1">문의하기 <i class="xi-angle-right"></i></button>
                    </a>
                </div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/bg_exhibition_komth.jpg');"></div>
        </div>

        <!-- 02 -->
        <div class="wrap-01-exhibition bg-light">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">02</div>
                <div class="txt-headline">전시회 대행 및 섭외</div>
                <div class="txt-con">온라인 전시회 플랫폼 주솬사로서 최고의 열정과 헌신을 바탕으로 구성된 팀이 효율적으로 전시회를 관리합니다. 이를 통해 유연한 시간 관리와 누적된 경험으로 더 넓고 다양한 고객 기반을 확보하고 고객은 전시회에서 탁월한 성과를 만들어 낼 수 있습니다.</div>
                <div class="wrap-btn">
                    <button class="btn-go2 bgcolor-gwp1" onclick="move_url('./contactus.php')">문의하기 <i class="xi-angle-right"></i></button>
                </div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/people-2944065_1280.jpg');"></div>
        </div>

        <!-- 03 -->
        <div class="wrap-01-exhibition bg-light">
            <div class="ele-01-exhibition">
                <div class="txt-num color-gwp2">03</div>
                <div class="txt-headline">참여기업 콘텐츠 제작</div>
                <div class="txt-con">개최되는 전시회에 참여하는 기업들의 효과적인 성과달성 및 해외 시장 진출을 위하여 기업 콘텐츠를 제작합니다. 디지털 가상 부스, 국영문 기업 브로셔 등을 제작하고 기업 프로모션 영상을 기획 및 제작합니다.</div>
                <div class="wrap-btn">
                    <button class="btn-go2 bgcolor-gwp1" onclick="move_url('./contactus.php')">문의하기 <i class="xi-angle-right"></i></button>
                </div>
            </div>
            <div class="ele-01-exhibition bg-cover border-1-ddd" style="background-image: url('./assets/img/content-marketing.jpg');"></div>
        </div>

    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
