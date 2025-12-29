<?php
$m_name = "Portfolio";
$title = "Portfolio";
$mn_num1 = 3;
$mn_num2 = 1;
include $_SERVER['DOCUMENT_ROOT']."/inc/head.php";
$tbname = "reference_t";
$php_self = "./reference1.php";
$n_limit = 9;

$pg = $_GET['pg'];
$_colspan_txt = "5";
$qstr = "sfl=".$_GET['sfl']."&stx=".$_GET['stx']."&pg=";

$sql_where = "where (1) ";

if ($_GET['cate']) {
    $sql = "select * from reference_cate_t where cate_val = '{$_GET['cate']}' ";
    $rct = $DB->fetch_assoc($sql);
    $sql_where .= "and cate = '{$_GET['cate']}' ";
    $catea = $_GET['cate'];
} else {
    $sql = "select * from reference_cate_t order by c_order limit 1 ";
    $rct = $DB->fetch_assoc($sql);
    $sql_where .= "and cate = '{$rct['cate_val']}' ";
    $catea = $rct['cate_val'];
}

$sql_order = "order by r_order desc, idx desc ";

if($_GET['sfl'] && $_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}

$sql = "select * from {$tbname} ";
$sql_cnt = "select count(*) as cnt from {$tbname} ";

$row_cnt = $DB->fetch_assoc($sql_cnt.$sql_where);
$counts = $row_cnt['cnt'];
$n_page = ceil($counts / $n_limit_num);
if ($pg=="") { $pg = 1; }
$n_from = ($pg - 1) * $n_limit;
$counts = $counts - (($pg - 1) * $n_limit_num);

unset($list);
$sql .= $sql_where.$sql_order."limit ".$n_from.", ".$n_limit;
$list = $DB->select_query($sql);
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_subpage.php'; ?>

    <div class="mt-5 wrap-media">

        <div class="text-center">
            <div class="color-gwp2 font-14">PORTFOLIO</div>
            <div class="font-20 fw-bold"><?= $rct['cate_view_kor'] ?></div>
        </div>

        <div class="wrap-medialist mt-5">

            <?
            if(count($list)>0){
                $n = 0;
                foreach ($list as $row){
                    if($row['r_img']){
                        $txt_bg = "background-image:url('./data/uploads/reference/".$row['r_img']."'); background-position-y: top; ";
                    }else{
                        $txt_bg = "background-image:url('./assets/img/noimage.jpg'); background-position-y: center; ";
                    }
                    if($n%3==0){
                        ?>
                        <div class="row-medialist reactive-flex">
                        <?
                    }
                    ?>

                        <div class="ele-board1 cursor-pointer portfolio" id="portfolio<?= $n ?>">
                            <div class="padding-0-10">
                                    <div class="border-1-ddd">
                                        <div class="img-part" style="<?= $txt_bg ?>"></div>
                                        <div class="con-part">
                                            <div class="font-18 fw-bold txt-dot-list-line1"><?= $row['r_subject_kor'] ?></div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <?
                        if($row['r_img']){
                            ?>
                            <div class="dialog" id="portfolioModal<?= $n ?>" title="">
                                <div class="subject-modal-portfolio"><?= $row['r_subject_kor'] ?></div>
                                <img src="./data/uploads/reference/<?= $row['r_img'] ?>" class="wd-100" />
                            </div>
                            <?
                        }
                        ?>

                    <?
                    if($n%3==2){
                        ?>
                        </div>
                        <?
                    }
                    $n++;
                    ?>
                    <?
                }
            }else{
                ?>
                <div class="text-center font-14">자료가 없습니다.</div>
                <?
            }
            ?>

        </div>

        <?
        if ($n_page>1){
            echo page_listing_fr($pg, $n_page, $php_self."?".$qstr);
        }
        ?>

        <div style="margin-top: 30px;">
            <form method="get" action="<?= $php_self ?>" enctype="multipart/form-data">
                <input type="hidden" name="cate" value="<?= $catea ?>">
                <input type="hidden" name="sfl" value="r_subject_kor">
                <div class="d-flex border-1-ddd margin-0-auto" style="max-width: 300px; background-color: none!important;">
                    <input type="text" class="form-control form-control-sm border-0" name="stx" placeholder="제목 검색" value="<?= $_GET['stx'] ?>" >
                    <button type="submit" class="border-0"><i class="xi-search"></i></button>
                </div>
            </form>
        </div>

    </div>

</div>

<script>
    $( function() {
        // 현재 화면 넓이 구하기
        const wd = $("body").width();
        // console.log(wd);
        if(wd>=1400){
            $( ".dialog" ).dialog({
                autoOpen: false,
                width: '700',
                show: {
                    effect: "blind",
                    duration: 1000
                },
                hide: {
                    effect: "fade",
                    duration: 500
                }
            });
        }else if(wd<1400 && wd>=1200){
            $( ".dialog" ).dialog({
                autoOpen: false,
                width: '50%',
                show: {
                    effect: "blind",
                    duration: 1000
                },
                hide: {
                    effect: "fade",
                    duration: 500
                }
            });
        }else if(wd<1200 && wd>700){
            $( ".dialog" ).dialog({
                autoOpen: false,
                width: '60%',
                show: {
                    effect: "blind",
                    duration: 1000
                },
                hide: {
                    effect: "fade",
                    duration: 500
                }
            });
        }else{
            $( ".dialog" ).dialog({
                autoOpen: false,
                width: '100%',
                show: {
                    effect: "blind",
                    duration: 1000
                },
                hide: {
                    effect: "fade",
                    duration: 500
                }
            });
        }

        $( ".portfolio" ).on("click", function (){
            const strid = $(this).attr("id");
            const num1 = strid.replaceAll("portfolio","");
            console.log(num1);
            $( "#portfolioModal"+num1).dialog("open");
        });
    } );
</script>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail.php";
?>
