<?php
$m_name = "MEDIA";
$title = "MEDIA";
$mn_num1 = 4;
$mn_num2 = 1;
include $_SERVER['DOCUMENT_ROOT']."/inc/head_eng.php";
$php_self = "./media1.php";
$n_limit = 9;

$pg = $_GET['pg'];
$_colspan_txt = "5";
$qstr = "sfl=".$_GET['sfl']."&stx=".$_GET['stx']."&pg=";

$tbname = "media_t";
$sql_where = "where lang = 'en' ";
$sql_order = "order by idx desc ";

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

$sqla = "select * from menu_t where depth = 2 and parent_idx = '{$mn_num1}' and m_order = '{$mn_num2}' ";
$rowa = $DB->fetch_assoc($sqla);
$title_banner = $rowa['m_name_eng'];
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage_eng.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_eng_subpage.php'; ?>

    <div class="mt-5 wrap-media">

        <div class="text-center">
            <div class="color-gwp2 font-14">MEDIA</div>
            <div class="font-20 fw-bold"><?= $title_banner ?></div>
        </div>

        <div class="wrap-medialist mt-5">

            <?
            if(count($list)>0){
                $n = 0;
                foreach ($list as $row){
                    if($row['m_img']){
                        $txt_bg = "background-image:url('./data/uploads/media/".$row['m_img']."'); background-position-y: top; ";
                    }else{
                        $txt_bg = "background-image:url('./assets/img/noimage.jpg'); background-position-y: center; ";
                    }
                    if($n%3==0){
                        ?>
                        <div class="row-medialist reactive-flex">
                        <?
                    }
                    ?>

                        <div class="ele-board1">
                            <div class="padding-0-10">
                                <? if($row['m_link']){ ?>
                                <a href="<?= $row['m_link'] ?>" target="_blank">
                                    <? } ?>
                                    <div class="border-1-ddd">
                                        <div class="img-part" style="<?= $txt_bg ?>"></div>
                                        <div class="con-part">
                                            <div class="font-18 fw-bold txt-dot-list-line1"><?= $row['m_subject'] ?></div>
                                            <div class="font-14 mt-2"><?= $row['m_media'] ?></div>
                                        </div>
                                    </div>
                                    <? if($row['m_link']){ ?>
                                </a>
                                <? } ?>
                            </div>
                        </div>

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
                <div class="text-center font-14">There is no data.</div>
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
                <div class="d-flex border-1-ddd margin-0-auto" style="max-width: 300px;">
                    <select name="sfl" class="form-select form-select-sm" style="width: 100px;">
                        <option value="m_subject" <? if($_GET['sfl']=='selected'){ echo 'selected'; } ?> >제목</option>
                        <option value="m_media" <? if($_GET['sfl']=='m_media'){ echo 'selected'; } ?> >매체명</option>
                    </select>
                    <input type="text" class="form-control form-control-sm border-0" name="stx" placeholder="" value="<?= $_GET['stx'] ?>" >
                    <button type="submit" class="border-0"><i class="xi-search"></i></button>
                </div>
            </form>
        </div>


    </div>

</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
