<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/head.php";
$config_dir = './data/uploads/config/';

$sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'slogan-title' ";
$row = $DB->fetch_assoc($sql);
$txt1 = $row['txt_ko'];
$sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'slogan-txt' ";
$row = $DB->fetch_assoc($sql);
$txt2 = $row['txt_ko'];
?>
    <!-- Masthead-->
    <header class="masthead_index">
        <div class="wrap-slick w-100">
            <?
            for($a=1; $a<=6; $a++){
                ?>
                <div>
                    <div class="slick-ele" style="background-image: linear-gradient( rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.2) ),url('./assets/img/main/<?= $a ?>.jpg'); ">
                        <div class="d-table-cell wrap-slick-content">
                            <div class="slick-main-title color-fff"><?= $txt1 ?></div>
                            <div class="slick-main-text color-fff"><?= $txt2 ?></div>
                        </div>
                    </div>
                </div>
                <?
            }
            ?>
        </div>
    </header>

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
    </script>

    <!-- About GW Pacific -->
    <?php
    $sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'About GW Pacific-title' ";
    $row = $DB->fetch_assoc($sql);
    $txt3 = $row['txt_ko'];
    $sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'About GW Pacific-txt' ";
    $row = $DB->fetch_assoc($sql);
    $txt4 = $row['txt_ko'];
    $sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'About GW Pacific-button' ";
    $row = $DB->fetch_assoc($sql);
    $txt5 = $row['txt_ko'];
    ?>
    <section class="page-section position-relative container">
        <div class="bg-norepeat bg-cover h-300px" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ),url('./assets/img/teamwork.jpg');">
            <div class="w-100 h-100 d-table">
                <div class="d-table-cell v-align-middle" style="padding: 0px 50px;">
                    <div class="color-gwp2 fw-bold font-30" style="margin-top: 15px;">About GW Pacific</div>
                    <div class="color-fff fw-light font-16 mt-3">
						<span class="color-111 fw-bold font-18"><?= $txt3 ?></span> <br><br>
                        <?= $txt4 ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="bgcolor-gwp2 position-absolute cursor-pointer box-main-about" onclick="move_url('./about.php')">
            <div class="color-fff" style="padding: 10px;">
                <div class="wrap-icon-box-main-about"><i class="xi-building"></i></div>
                <div class="wrap-text-box-main-about text-right"><?= $txt5 ?> <i class="xi-angle-right"></i></div>
            </div>
        </div>
    </section>

    <!-- Our Business -->
    <?php
    $sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'Our Business-title' ";
    $row = $DB->fetch_assoc($sql);
    $txt6 = $row['txt_ko'];
    $sql = "select txt_ko from txt_page_t where page = 'index' and screen = 'Our Business-txt' ";
    $row = $DB->fetch_assoc($sql);
    $txt7 = $row['txt_ko'];
    ?>
    <section class="page-section position-relative container section-ourbusi">
        <div class="">
            <div class="w-100 h-100 d-table">
                <div class="d-table-cell v-align-middle">
                    <div class="w-100 text-center">
                        <div class="fw-bold font-30 color-gwp2">Our Business</div>
                        <div class="mt-1 font-20 fw-bold"><?= $txt6 ?></div>
                        <div class="mt-3 font-16"><?= $txt7 ?></div>
                    </div>

                    <div class="reactive-flex justify-content-center mt-5">
                        <?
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
                            <div class="box-ourbusiness1" onclick="go_url('<?=$arr_link[$b]?>')" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ),url('<?=$arr_bg[$b]?>');">
                                <div class="inner-box-ourbusiness1">
                                    <div class="w-100 wrap-ele-inner-box-ourbusiness1" style="flex-direction: column;">
                                        <div>
                                            <div class="font-14 color-fff">Business</div>
                                            <div class="color-fff font-20 fw-bold mt-1"><?= $rowb['m_name'] ?> 사업</div>
                                        </div>
                                        <div class="font-14 color-fff non-show-part"><?=$arr_sub[$b]?></div>
                                        <div class="text-right non-show-part">
                                            <button class="btn-go1">바로가기 <i class="xi-angle-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?
                            $b++;
                        }
                        ?>
                    </div>

                    <div class="reactive-flex mt-5">
                        <div class="box-ourbusiness2" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ),url('./assets/img/contact.jpg');">
                            <div>
                                <div class="txt1">We care for our client's customers</div>
                                <div class="txt2">고객사의 고객까지 고려한 전략적인 마케팅을 수행합니다</div>
                            </div>
                            <div class="text-right">
                                <button class="bgcolor-gwp2 color-fff btn-ourbusiness2" onclick="move_url('<?= CDN_HTTP ?>/contactus.php')"><i class="xi-pen"></i> 온라인 문의</button>
                            </div>
                        </div>
                        <div class="box-ourbusiness2" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ),url('./assets/img/company.jpg'); background-position: center;">
                            <div>
                                <div class="txt1">BROCHURE DOWNLOAD</div>
                                <div class="txt2">회사소개서</div>
                            </div>
                            <div class="text-right">
                                <a href="<?= $config_dir.$config['comp_profile'] ?>" download="<?= $config['comp_profile_origin'] ?>">
                                    <button class="bgcolor-gwp2 color-fff btn-ourbusiness2"><i class="xi-folder-download"></i> 다운로드</button>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <script>
        $(".navbar-toggler").on("click", function (){
            if($("#mainNav").css("background-color") === 'rgba(0, 0, 0, 0)'){
                $("#mainNav").css("background-color","#fff");
                $(".nav-link").css("color","#666");
                $(".navbar-toggler").css("color","#666");
            }else{
                $("#mainNav").css("background-color","transparent");
                $(".nav-link").css("color","#fff");
                $(".navbar-toggler").css("color","#fff");
            }
        })
        function go_url(url){
            location.href = url;
        }
    </script>

<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>