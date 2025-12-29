<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/head_test.php";
include $_SERVER['DOCUMENT_ROOT']."/inc/nav_test.php";
$config_dir = './data/uploads/config/';

$txt1 = "GW PACIFIC에 오신 것을 환영합니다!";
$txt2 = "고객의 성공을 위한 최고의 파트너";
$txt3 = "GW Pacific은 글로벌 마케팅 전문 기업입니다.";
$txt4 = "다양한 산업에서 축적된 경험과 노하우로 고객의 성장을 지원합니다.";
$txt6 = "주요 사업 영역";
$txt7 = "마케팅, B2B, 행사 운영, 해외 전시 지원 등";

//$sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'slogan-title' ";
//$row = $DB->fetch_assoc($sql);
// $txt1 = $row['txt_ko'];
//$sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'slogan-txt' ";
//$row = $DB->fetch_assoc($sql);
//$txt2 = $row['txt_ko'];
?>

<!-- Hero Section -->
<header class="masthead_index">
    <div class="wrap-slick w-100">
        <?php
        for($a=1; $a<=6; $a++){
        ?>
        <div>
            <div class="slick-ele" style="background-image: linear-gradient( rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.3) ),url('./assets/img/main/<?= $a ?>.jpg'); ">
                <div class="container">
                    <div class="row min-vh-100 align-items-center">
                        <div class="col-lg-8">
                            <h1 class="text-white mb-4"><?= $txt1 ?></h1>
                            <p class="text-white lead mb-5"><?= $txt2 ?></p>
                            <a href="./contactus.php" class="btn btn-primary btn-lg">문의하기</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</header>

<!-- About Section -->
<section class="section bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="./assets/img/teamwork.jpg" alt="About GW Pacific" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">About GW Pacific</h2>
                <p class="lead mb-4"><?= $txt3 ?></p>
                <p class="mb-4"><?= $txt4 ?></p>
                <a href="./about.php" class="btn btn-primary">자세히 보기</a>
            </div>
        </div>
    </div>
</section>

<!-- Business Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3">Our Business</h2>
            <p class="lead"><?= $txt6 ?></p>
            <p><?= $txt7 ?></p>
        </div>

        <div class="row g-4">
            <?php
            $sqlb = "select * from menu_t where parent_idx = 2 order by m_order ";
            $listb = $DB->select_query($sqlb);
            $b = 0;
            $arr_bg = ['./assets/img/marketing_01.jpg','./assets/img/b2b_01.jpg','./assets/img/conference.jpg','./assets/img/komts.jpg'];
            $arr_link = ['/service1.php','/service2.php','/service3.php','/service4.php'];
            $arr_sub = [
                '<ul><li>다양한 마케팅</li><li>맞춤형 컨설팅</li><li>몰입도 높은 홍보</li></ul>',
                '<ul><li>비대면 B2B 미팅</li><li>B2B 관련 컨설팅</li><li>미팅 후속 지원</li></ul>',
                '<ul><li>온ㆍ오프라인 행사 운영</li><li>행사(전시회)대행 및 섭외</li><li>행사 기획</li></ul>',
                '<ul><li>해외 전시 현지 B2B지원</li><li>글로벌 전시회 토탈 현지 지원</li><li>현지 마케팅, 홍보 등</li></ul>',
            ];

            foreach ($listb as $rowb) {
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100" onclick="go_url('<?=$arr_link[$b]?>')">
                    <img src="<?=$arr_bg[$b]?>" class="card-img-top" alt="<?= $rowb['m_name'] ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $rowb['m_name'] ?> 사업</h5>
                        <p class="card-text"><?=$arr_sub[$b]?></p>
                        <a href="<?=$arr_link[$b]?>" class="btn btn-outline-primary">자세히 보기</a>
                    </div>
                </div>
            </div>
            <?php
                $b++;
            }
            ?>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 border-0">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">We care for our client's customers</h3>
                        <p class="card-text mb-4">고객사의 고객까지 고려한 전략적인 마케팅을 수행합니다</p>
                        <a href="<?= CDN_HTTP ?>/contactus.php" class="btn btn-primary">
                            <i class="xi-pen"></i> 온라인 문의
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">BROCHURE DOWNLOAD</h3>
                        <p class="card-text mb-4">회사소개서</p>
                        <a href="<?= $config_dir.$config['comp_profile'] ?>" download="<?= $config['comp_profile_origin'] ?>" class="btn btn-primary">
                            <i class="xi-folder-download"></i> 다운로드
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function(){
    $('.wrap-slick').slick({
        autoplay: true,
        draggable: true,
        arrows: false,
        speed: 900,
        infinite: true,
    });
});

function go_url(url){
    location.href = url;
}
</script>

<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>