<?php
define("APP_AUTHOR", "GW Pacific");

//상단타이틀, URL 설정
define("APP_TITLE", 'GW PACIFIC');
define("APP_DOMAIN", '//gwpacific.com');
define("CDN_HTTP", '//gwpacific.com');
define("CDN_HTTP_ENG", '//gwpacific.com/index_eng.php');
define("ADMIN_NAME", 'GW Pacific');

define("MAIN_LOGO", CDN_HTTP.'/assets/img/GWP_ci.png');

define('EDITOR_LIB', CDN_HTTP."/lib/summernote");

//css, js 캐시 리셋
$v_txt = "20231101_03";

//게시판 리스팅수
$n_limit_num = 10;

//이미지 업로드 가능 확장자
$ct_image_ext = "jpg;png;gif;jpeg;bmp";

//노이미지 링크
$ct_no_img_url = CDN_HTTP."/img/no-image.png";

//업로드 링크
$ct_img_dir = $_SERVER['DOCUMENT_ROOT']."/data/uploads";
$ct_img_url = CDN_HTTP."/data/uploads";
?>
