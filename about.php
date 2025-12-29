<?php
$m_name = "ABOUT";
$title = "ABOUT";
$mn_num1 = 1;
$mn_num2 = 1;
include $_SERVER['DOCUMENT_ROOT']."/inc/head.php";
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_subpage.php'; ?>

    <div class="mt-5 wrap-about">

		<!-- Banner -->
        <?
        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'banner-title' ";
        $row = $DB->fetch_assoc($sql);
        $txt1 = $row['txt_ko'];
        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'banner-txt' ";
        $row = $DB->fetch_assoc($sql);
        $txt2 = $row['txt_ko'];
        ?>
        <div class="wrap-banner-exhibition" style="background-image: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url('./assets/img/startup-594090_1280.jpg'); background-position: center; padding: 70px 0;">
            <div class="text-center">
                <div class="font-24 fw-bold color-fff mt-1"><?= $txt1 ?></div>
                <div class="font-14 color-fff mt-3"><?= $txt2 ?></div>
            </div>
        </div>

        <!-- VISION -->
        <?
        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-title' ";
        $row = $DB->fetch_assoc($sql);
        $txt3 = $row['txt_ko'];
        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-txt' ";
        $row = $DB->fetch_assoc($sql);
        $txt4 = $row['txt_ko'];

        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-box1-title' ";
        $row = $DB->fetch_assoc($sql);
        $txt5 = $row['txt_ko'];
        $sql = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-box1-txt' ";
        $row = $DB->fetch_assoc($sql);
        $txt6 = $row['txt_ko'];
        ?>
        <div class="wrap-vision bg-light">
            <div class="text-center">
                <div class="color-gwp2 font-14">VISION</div>
                <div class="font-20 fw-bold"><?= $txt3 ?></div>
                <div class="mt-3"><?= $txt4 ?></div>
            </div>
            <?
            $arr_bg = [
                    './assets/img/student-849822_1280.jpg',
                './assets/img/goal.jpg',
                './assets/img/knowhow.jpg',
                './assets/img/trust.jpg'
            ]
            ?>
            <div class="mt-4 reactive-flex justify-content-center">
                <?
                $n2 = 1;
                for($n1=0;$n1<4;$n1++){
                    $sqla = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-box{$n2}-title' ";
                    $rowa = $DB->fetch_assoc($sqla);
                    $txt_title = $rowa['txt_ko'];
                    $sqla = "select txt_ko from txt_page_t where page = 'about' and screen = 'VISION-box{$n2}-txt' ";
                    $rowa = $DB->fetch_assoc($sqla);
                    $txt_con = $rowa['txt_ko'];
                    ?>
                    <div class="box-main-why bg-cover bg-norepeat" style="background-image: linear-gradient( rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2) ),url('<?= $arr_bg[$n1] ?>');">
                        <div class="d-table-cell v-align-bottom">
                            <div class="whitebox-main-why">
                                <div class="d-table-cell v-align-top">
                                    <div class="color-gwp1 fw-bold font-16"><?= $txt_title ?></div>
                                    <div class="color-666 font-14"><?= $txt_con ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?
                    $n2++;
                }
                ?>
            </div>
        </div>

        <!-- history -->
        <?
        $sqla = "select txt_ko from txt_page_t where page = 'about' and screen = 'HISTORY-title' ";
        $rowa = $DB->fetch_assoc($sqla);
        $title_history = $rowa['txt_ko'];

        $sql = "select h_year from history_t group by h_year order by h_year desc";
        $list_history1 = $DB->select_query($sql);
        if(count($list_history1)>0){
            ?>
            <div class="wrap-history">
                <div class="text-center">
                    <div class="color-gwp2 font-14">HISTORY</div>
                    <div class="font-20 fw-bold"><?= $title_history ?></div>
                    <div class="mt-3">
                        <?
                        foreach ($list_history1 as $his1){
                            ?>
                            <div class="bigbox-history">
                                <div class="txt-year"><?= $his1['h_year'] ?></div>
                                <div class="wrap-monthcon">
                                    <?
                                    $sql = "select h_month, h_content from history_t where h_year = '{$his1['h_year']}' order by h_month desc";
                                    $list_history2 = $DB->select_query($sql);
                                    if(count($list_history2)>0){
                                        foreach ($list_history2 as $his2){
                                            ?>
                                            <div class="ele-monthcon">
                                                <div class="txt-month"><?= $his2['h_month'] ?></div>
                                                <div class="txt-con"><?= $his2['h_content'] ?></div>
                                            </div>
                                            <?
                                        }
                                    }
                                    ?>
                                </div>
                                <?
                                $sqlb = "select h_img from history_t where h_year = '{$his1['h_year']}' and h_img != '' ";
                                $listb = $DB->select_query($sqlb);
                                if(count($listb)>0){
                                    ?>
                                    <div class="about-img">
                                        <?
                                        foreach ($listb as $rowb){
                                            $img_dir = "./data/uploads/history/";
                                            ?>
                                            <div><img src="<?= $img_dir.$rowb['h_img'] ?>" alt="" class="wd-100"></div>
                                            <?
                                        }
                                        ?>
                                    </div>
                                    <?
                                }
                                ?>
                            </div>
                            <?
                        }
                        ?>
                    </div>					
                </div>
            </div>
            
            <?
        }
        ?>

    </div>
	<script>
      $('.about-img').slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          autoplay: true,
          autoplaySpeed: 2000,
          control:false,
      });
    </script>
</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
