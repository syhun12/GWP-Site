<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '8';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = 'quote_t';

$sql_where = "where idx = '{$_GET['idx']}' ";
$sql_query = "select * from {$bo_table} ".$sql_where;
$row = $DB->fetch_assoc($sql_query);

$sql2 = "select * from cate_quote_t where idx = '{$row['c_cate1_idx']}' ";
$row2 = $DB->fetch_assoc($sql2);
$c_cate1 = $row2['c_name_kor'];

$sql3 = "select * from cate_quote_t where idx = '{$row['c_cate2_idx']}' ";
$row3 = $DB->fetch_assoc($sql3);
$c_cate2 = $row3['c_name_kor'];
if(!$c_cate2){ $c_cate2 = '미선택'; }

$_get_txt = "sfl=".$_GET['sfl'];
$_get_txt .= "&stx=".$_GET['stx'];
$_get_txt .= "&pg=".$_GET['pg'];
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">견적 문의 내용</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="" class="form-inline">
                                <div class="form-group mx-sm-1">
                                    <input type="button" class="btn btn-secondary" value="목록" onclick="location.href='<?= $_SERVER['HTTP_REFERER'] ?>'" />
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <form method="post" name="form2" id="form2" action="./cate_quote_list_update.php" class="form-inline">
                            <input type="hidden" name="act" id="act">
                            <input type="hidden" name="qstr" value="<?=$_get_txt?>">


                            <table class="table table-striped table-hover">
                                <tr>
                                    <td style="width: 100px;">기업명</td>
                                    <td><?= $row['c_compname'] ?></td>
                                </tr>
                                <tr>
                                    <td>연락처</td>
                                    <td><?= $row['c_hp'] ?></td>
                                </tr>
                                <tr>
                                    <td>이메일</td>
                                    <td><?= $row['c_email'] ?></td>
                                </tr>

                                <? if($row['c_cate1_idx'] || $row['c_cate2_idx']){ ?>
                                <tr>
                                    <td>카테고리</td>
                                    <td><?= $c_cate1." > ".$c_cate2 ?></td>
                                </tr>
                                <? } ?>

                                <tr>
                                    <td>제목</td>
                                    <td><?= $row['c_subject'] ?></td>
                                </tr>
                                <tr>
                                    <td>내용</td>
                                    <td><?= $row['c_content'] ?></td>
                                </tr>
                                <tr>
                                    <td>첨부 파일</td>
                                    <td>
                                        <?
                                        for($n=1; $n<=3; $n++){
                                            if($row['file'.$n]){
                                                $download_url = "https://gwpacific.com/data/uploads/quote/";
                                                $filelink = $download_url.$row['file'.$n];
                                                ?>
                                                <div>
                                                    <a href="<?= $filelink ?>" target="_blank" download="<?= $row['file'.$n.'_origin'] ?>">
                                                        <?= $row['file'.$n.'_origin'] ?>
                                                    </a>
                                                </div>
                                                <?
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>문의일시</td>
                                    <td><?= $row['c_datetime'] ?></td>
                                </tr>

                                <? if($row['ip_addr']){ ?>
                                <tr>
                                    <td>IP</td>
                                    <td><?= $row['ip_addr'] ?></td>
                                </tr>
                                <? } ?>
                            </table>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?
include "./foot.inc.php";
?>
