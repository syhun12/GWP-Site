<?
$sqla = "select * from menu_t where depth = 2 and parent_idx = '{$mn_num1}' and m_order = '{$mn_num2}' ";
$rowa = $DB->fetch_assoc($sqla);
$title_banner = $rowa['m_name_eng'];

$sqla = "select txt_en from txt_page_t where page = '{$page_name}' and screen = 'banner-txt' ";
$rowa = $DB->fetch_assoc($sqla);
$txt1 = $rowa['txt_en'];
?>
<div class="wrap-banner-exhibition" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url('./assets/img/marketing_banner.jpg'); background-position: center;">
    <div class="text-center">
        <div class="color-gwp2 font-14">Business Area</div>
        <div class="font-20 fw-bold color-fff mt-1"><?= $title_banner ?></div>
        <div class="font-14 color-fff mt-3"><?= $txt1 ?></div>
    </div>
</div>