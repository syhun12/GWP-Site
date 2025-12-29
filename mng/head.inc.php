<?php
include $_SERVER['DOCUMENT_ROOT']."/lib_inc.php";
//include $_SERVER['DOCUMENT_ROOT']."/config_mng_inc.php";

$sql = "select * from config_t ";
$config = $DB->fetch_assoc($sql);
?>
<!DOCTYPE html>
<html lang="ko">
    <head>
        <meta charset="UTF-8" />
        <meta name="subject" content="<?=APP_TITLE?>">
        <meta name="Generator" content="<?=APP_TITLE?>">
        <meta name="Author" content="<?=APP_TITLE?>">
        <meta name="keywords" content="<?=$config['keyword']?>">
        <meta name="description" content="<?=$config['description']?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no, shrink-to-fit=no" />

        <meta name="apple-mobile-web-app-title" content="<?=$_APP_TITLE?>" />
        <meta content="telephone=no" name="format-detection" />
        <meta name="apple-mobile-web-app-capable" content="yes" />
        <meta name="mobile-web-app-capable" content="yes">

        <meta property="og:type" content="website">
        <meta property="og:title" content="<?=APP_TITLE?>">
        <meta property="og:site_name" content="<?=APP_TITLE?>">
        <meta property="og:url" content="https:<?=CDN_HTTP?>">
        <meta property="og:description" content="<?=$config['description']?>">
        <meta property="og:keywords" content="<?=$config['keyword']?>">
        <meta property="og:image" content="<?=CDN_HTTP?>/assets/img/og_img.png">
        <meta property="og:image:width" content="800">
        <meta property="og:image:height" content="400">

        <meta name="theme-color" content="#ffffff" />
        <title><?=$_APP_TITLE?></title>

        <!--base css&js-->
        <link rel="stylesheet" type="text/css" href="<?=CDN_HTTP?>/css/base_mng.css" />
        <script type="text/javascript" src="<?=CDN_HTTP?>/js/base_mng.js"></script>

        <!--외부 lib css&js-->
        <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Noto+Sans+KR&display=swap" />
        <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" />

        <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment-with-locales.min.js"></script>

        <!-- jquery -->
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
        <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

        <!-- jquery-ui -->
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
        <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>

        <script type="text/javascript" src="<?=CDN_HTTP?>/js/jalert.js?v=<?=$v_txt?>"></script>

        <!-- Mng Custom -->
        <link rel="stylesheet" type="text/css" href="<?=CDN_HTTP?>/css/default_mng.css?v=<?=$v_txt?>" />
        <script type="text/javascript" src="<?=CDN_HTTP?>/js/default_mng.js?v=<?=$v_txt?>"></script>

        <!-- 주소검색 -->
        <script src="//t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>

        <!-- XEICON -->
        <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/xeicon@2.3.3/xeicon.min.css">

        <!-- summernote -->
        <?php if ($chk_webeditor=="Y") { ?>
            <link rel="stylesheet" type="text/css" href="<?=CDN_HTTP?>/lib/summernote/summernote-bs4.css" />
            <script type="text/javascript" src="<?=CDN_HTTP?>/lib/summernote/summernote-bs4.js"></script>
            <script type="text/javascript" src="<?=CDN_HTTP?>/lib/summernote/summernote-ko-KR.js"></script>
        <?php } ?>

        <link rel="stylesheet" href="<?=CDN_HTTP?>/css/jm_css.css">
        <script type="text/javascript" src="<?=CDN_HTTP?>/js/jm_js.js?v=<?=$v_txt?>"></script>
    </head>
    
    <body>