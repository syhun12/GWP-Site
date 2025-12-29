<?php
if ($_SESSION['_mt_level'] < 10) {
    alert("관리자만 접근할 수 있습니다.", APP_DOMAIN."/mng/login.php");
}
?>

<div class="container-scroller">
	<!-- 상단바 시작 -->
	<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
		<div class="navbar-brand-wrapper d-flex justify-content-center">
			<div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
				<a class="navbar-brand brand-logo" href="./">
                    <img src="<?=MAIN_LOGO?>" />
				</a>
				<a class="navbar-brand brand-logo-mini" href="./">
                    <img src="<?=CDN_HTTP?>/assets/img/og_img.png" />
				</a>
				<button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize"> <span class="mdi mdi-sort-variant"></span></button>
			</div>
		</div>
		<div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
			<ul class="navbar-nav navbar-nav-right">
				<li class="nav-item nav-profile dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown"><span class="nav-profile-name"><?=$_SESSION['_mt_name']?> 님 반갑습니다.</span></a>
					<div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
						<a href="../" class="dropdown-item" target="_blank"> <i class="mdi mdi-home text-primary"></i> 홈페이지</a>
						<a href="./logout.php" class="dropdown-item"> <i class="mdi mdi-logout text-primary"></i> 로그아웃</a>
					</div>
				</li>
			</ul>
			<button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas"> <span class="mdi mdi-menu"></span></button>
		</div>
	</nav>
	<!-- 상단바 끝 -->

	<div class="container-fluid page-body-wrapper">
		<!-- 왼쪽메뉴 시작 -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item<? if($chk_menu=='') { ?> active<? } ?>">
                    <a class="nav-link" href="./"> <i class="mdi mdi-home menu-icon"></i>
                        <span class="menu-title">대시보드</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='1') { ?> active<? } ?>">
                    <a class="nav-link" href="./config_form.php"> <i class="mdi mdi-information-outline menu-icon"></i>
                        <span class="menu-title">중요 정보 관리</span>
                    </a>
                </li>

                <!--<li class="nav-item<?/* if($chk_menu=='1') { */?> active<?/* } */?>">
                    <a class="nav-link" data-toggle="collapse" href="#member" aria-expanded="<?/* if($chk_menu=='1') { */?>true<?/* } else { */?>false<?/* } */?>" aria-controls="mainscreen">
                        <i class="mdi mdi-wrench-outline menu-icon"></i>
                        <span class="menu-title">메인 화면 관리</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse<?/* if($chk_menu=='1') { */?> show<?/* } */?>" id="mainscreen">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item <?/* if($chk_menu=='1' && $chk_sub_menu=='1') { */?>active<?/* } */?> "> <a class="nav-link" href="./mainslide_form.php">메인 슬라이드 슬로건</a></li>
                            <li class="nav-item <?/* if($chk_menu=='1' && $chk_sub_menu=='2') { */?>active<?/* } */?> "> <a class="nav-link" href="./member_list.php?mode=2">탈퇴회원 관리</a></li>
                            <?/*
                            if($_SESSION['_mt_level']==10){
                                */?>
                                <li class="nav-item <?/* if($chk_menu=='1' && $chk_sub_menu=='3') { */?>active<?/* } */?> "> <a class="nav-link" href="./admin_list.php">관리자 계정 관리</a></li>
                                <?/*
                            }
                            */?>
                        </ul>
                    </div>
                </li>-->

                <li class="nav-item<? if($chk_menu=='2') { ?> active<? } ?>">
                    <a class="nav-link" href="./history_list.php"> <i class="mdi mdi-history menu-icon"></i>
                        <span class="menu-title">연혁 관리</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='6') { ?> active<? } ?>">
                    <a class="nav-link" href="./portfolio_list.php"> <i class="mdi mdi-file-image menu-icon"></i>
                        <span class="menu-title">포트폴리오 관리</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='3') { ?> active<? } ?>">
                    <a class="nav-link" href="./media_list.php"> <i class="mdi mdi-newspaper menu-icon"></i>
                        <span class="menu-title">언론보도</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='4') { ?> active<? } ?>">
                    <a class="nav-link" href="./cate_quote_list.php"> <i class="mdi mdi-help-circle menu-icon"></i>
                        <span class="menu-title">견적 문의 카테고리</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='8') { ?> active<? } ?>">
                    <a class="nav-link" href="./quote_list.php"> <i class="mdi mdi-help-circle menu-icon"></i>
                        <span class="menu-title">견적 문의 내역</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='9') { ?> active<? } ?>">
                    <a class="nav-link" href="./inquiries_list.php"> <i class="mdi mdi-help-circle menu-icon"></i>
                        <span class="menu-title">일반 문의 내역</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='7') { ?> active<? } ?>">
                    <a class="nav-link" href="./txt_page_list.php"> <i class="mdi mdi-file-image menu-icon"></i>
                        <span class="menu-title">페이지별 텍스트 관리</span>
                    </a>
                </li>

                <li class="nav-item<? if($chk_menu=='10') { ?> active<? } ?>">
                    <a class="nav-link" href="./visit_list.php"> <i class="mdi mdi-file-image menu-icon"></i>
                        <span class="menu-title">방문 내역</span>
                    </a>
                </li>



                <!--<li class="nav-item<?/* if($chk_menu=='3') { */?> active<?/* } */?>">
                    <a class="nav-link" data-toggle="collapse" href="#customer" aria-expanded="<?/* if($chk_menu=='12') { */?>true<?/* } else { */?>false<?/* } */?>" aria-controls="customer">
                        <i class="mdi mdi-wrench-outline menu-icon"></i>
                        <span class="menu-title">고객센터 관리</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse<?/* if($chk_menu=='3') { */?> show<?/* } */?>" id="customer">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item <?/* if($chk_menu=='3' && $chk_sub_menu=='1') { */?>active<?/* } */?> "> <a class="nav-link" href="./notice_list.php">공지사항</a></li>
                            <li class="nav-item <?/* if($chk_menu=='3' && $chk_sub_menu=='2') { */?>active<?/* } */?> "> <a class="nav-link" href="./faq_list.php">FAQ</a></li>
                            <li class="nav-item <?/* if($chk_menu=='3' && $chk_sub_menu=='3') { */?>active<?/* } */?> "> <a class="nav-link" href="./faq_cate.php">FAQ 카테고리</a></li>
                        </ul>
                    </div>
                </li>-->


                <!--<li class="nav-item<?/* if($chk_menu=='4') { */?> active<?/* } */?>">
                    <a class="nav-link" href="./adbanner_list.php"> <i class="mdi mdi-account-star-outline menu-icon"></i>
                        <span class="menu-title">하단 광고 관리</span>
                    </a>
                </li>-->

                <!--<li class="nav-item<?/* if($chk_menu=='5') { */?> active<?/* } */?>">
                    <a class="nav-link" href="./terms_form.php"> <i class="mdi mdi-account-star-outline menu-icon"></i>
                        <span class="menu-title">약관 관리</span>
                    </a>
                </li>-->

            </ul>
        </nav>
		<!-- 왼쪽메뉴 끝 -->

		<div class="main-panel">