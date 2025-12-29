<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/lib_inc.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/inc/mode_chk.php');
$_SESSION['_language'] = 'ko';

// 방문자 데이터 추가
add_visitdata($_SESSION['_language']);


$sql = "select * from config_t where idx = 1 ";
$config = $DB->fetch_assoc($sql);

$btn_quote = '<button class="btn-go2 bgcolor-gwp1" onclick="move_url(\'./contactus.php\')">견적문의 <i class="xi-angle-right"></i></button>';
?>

<!doctype html>
<html lang="ko"><head>
	<meta charset="UTF-8">
    <meta name="subject" content="<?=APP_TITLE?>">
	<meta name="Generator" content="<?=APP_TITLE?>">
	<meta name="Author" content="<?=APP_TITLE?>">
    <meta name="keywords" content="<?=$config['keyword']?>">
    <meta name="description" content="<?=$config['description']?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#ffffff">

    <meta name="apple-mobile-web-app-title" content="<?=APP_TITLE?>">
	<meta content="telephone=no" name="format-detection">
	<meta name="apple-mobile-web-app-capable" content="yes">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?=APP_TITLE?>">
    <meta property="og:site_name" content="<?=APP_TITLE?>">
    <meta property="og:url" content="https:<?=CDN_HTTP?>">
    <meta property="og:description" content="<?=$config['description']?>">
    <meta property="og:keywords" content="<?=$config['keyword']?>">
    <meta property="og:image" content="<?=CDN_HTTP?>/assets/img/og_img.png">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="400">

    <link rel="icon" type="image/x-icon" href="<?=CDN_HTTP?>/assets/img/favicon.ico" />

	<title>GW Pacific<? if($title){echo " | ".$title;} ?></title>

	<!-- 제이쿼리 -->
    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

    <!-- jquery-ui -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS
    <script src="<?=CDN_HTTP?>/js/scripts.js"></script>-->

    <!-- Slick Slider -->
    <link rel="stylesheet" type="text/css" href="./lib/slick181/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="./lib/slick181/slick/slick-theme.css"/>
    <script type="text/javascript" src="<?=CDN_HTTP?>/lib/slick181/slick/slick.min.js"></script>

	<!-- xe아이콘 -->
<!--	<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/xeicon@2.3.3/xeicon.min.css">-->
	<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/@xpressengine/xeicon@2.3.3/xeicon.min.css">
	<!--<link rel="stylesheet" href="<?=CDN_HTTP?>/css/xeicon.min.css">-->

	<!-- 리믹스 아이콘 -->
	<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">

	<!-- ie css 변수적용 -->
	<script src="https://cdn.jsdelivr.net/gh/nuxodin/ie11CustomProperties@4.1.0/ie11CustomProperties.min.js"></script>

	<!-- 폰트-->
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.6/dist/web/variable/pretendardvariable-dynamic-subset.css"/>
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.6/dist/web/static/pretendard.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- bootstrap file style-->
    <script type="text/javascript" src="<?=CDN_HTTP?>/lib/bootstrap-filestyle/src/bootstrap-filestyle.min.js"> </script>

    <!-- JS 
    <script type="text/javascript" src="<?=CDN_HTTP?>/js/scripts.js"></script>-->
    <script type="text/javascript" src="<?=CDN_HTTP?>/js/jm_js.js" defer></script>

    <link href="<?=CDN_HTTP?>/css/styles.css" rel="stylesheet" />
    <link href="<?=CDN_HTTP?>/css/default.css" rel="stylesheet">
    <link href="<?=CDN_HTTP?>/css/jm_css.css" rel="stylesheet">
		
	<!-- 반응형 CSS-->
	<link rel="stylesheet" href="<?=CDN_HTTP?>/css/mobile.css">
	
	<!-- 반응형 CSS-->
	<link rel="stylesheet" href="<?=CDN_HTTP?>/css/mobile.css">
	
	<!-- Android & PWA -->
    <link rel="icon" type="image/png" sizes="192x192" href="/www/assets/gw_icon192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="/www/assets/gw_icon512.png">

    <!-- iOS Safari -->
    <link rel="apple-touch-icon" sizes="192x192" href="/assets/gw_icon192.png">

    <!-- 앱 이름 설정 (홈화면에서 보임) -->
    <meta name="apple-mobile-web-app-title" content="GW Pacific">
    <meta name="application-name" content="GW Pacific">

    <!-- 앱 전체화면 표시 옵션 (iOS & Android 공통) -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="mobile-web-app-capable" content="yes">

</head>

<body id="page-top">
<?
$sql_nav_depth1 = "select * from menu_t where depth = 1 order by m_order ";
$list_nav_depth1 = $DB->select_query($sql_nav_depth1);
?>
<!-- Navigation-->
<?
$uri = $_SERVER[ "REQUEST_URI" ];
if($uri=='/' || $uri=='/index.php'){
    include_once './inc/nav_index.php';
}else{
    include_once './inc/nav.php';
}
?>
<div class="container position-relative hide">
    <div style="width: 100%; height: 100px; background-color: rgba(255,255,255,0.7); position: fixed; top: 70px; z-index: 9999;"></div>
</div>

	
	<!--
<script>
    $("#lang_site").on("change",function (){
        if($(this).val()=='kor'){
            location.href = '/';
        }else{
            location.href = '/';
        }
    })
</script>-->