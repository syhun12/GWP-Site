<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '8';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = 'quote_t';
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 6;

$sql_where = "where (1) ";
$sql_order = "order by c_datetime desc ";

if($_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}

$sql_cnt = "select count(*) as cnt from {$bo_table} ";

$row_cnt = $DB->fetch_assoc($sql_cnt.$sql_where);
$total_count = $row_cnt['cnt'];
$n_page = ceil($total_count / $n_limit);
if($pg==""){ $pg = 1; }
$n_from = ($pg - 1) * $n_limit;

unset($list);
$sql_query = "select * from {$bo_table} ".$sql_where.$sql_order."limit ".$n_from.", ".$n_limit;
$list = $DB->select_query($sql_query);

$_get_txt = "sfl=".$_GET['sfl'];
$_get_txt .= "&stx=".$_GET['stx'];
$_get_txt .= "&pg=";
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">견적 문의 내역</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="" class="form-inline">

                                <div class="form-group mx-sm-1">
                                    <select name="sfl" id="sfl" class="form-control form-control-sm">
                                        <option value="">전체</option>
                                        <option value="c_email" <? if($_GET['sfl']=='c_email'){ echo 'selected'; } ?> >E-mail</option>
                                        <option value="c_hp" <? if($_GET['sfl']=='c_hp'){ echo 'selected'; } ?> >연락처</option>
                                        <option value="c_compname" <? if($_GET['sfl']=='c_compname'){ echo 'selected'; } ?> >기업명</option>
                                        <option value="c_subject" <? if($_GET['sfl']=='c_subject'){ echo 'selected'; } ?> >제목</option>
                                    </select>
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="text" class="form-control form-control-sm" style="width:200px;" name="stx" id="stx" value="<?=$_GET['stx']?>" placeholder="키워드 검색" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="submit" class="btn btn-info" value="검색" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" class="btn btn-secondary" value="초기화" onclick="location.href='<?=$_SERVER['PHP_SELF']?>'" />
                                </div>

                                <!--<div class="form-group mx-sm-1">
                                    <input type="button" id="btn-delsel-cate" class="btn btn-danger" value="선택삭제" />
                                </div>-->
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <form method="post" name="form2" id="form2" action="./cate_quote_list_update.php" class="form-inline">
                            <input type="hidden" name="act" id="act">
                            <input type="hidden" name="qstr" value="<?=$_get_txt?>">

                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <!--<th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="1">
                                    </th>-->
                                    <th class="text-center">제목</th>
                                    <th class="text-center">연락처</th>
                                    <th class="text-center">이메일</th>
                                    <th class="text-center">기업명</th>
                                    <th class="text-center">문의일시</th>
                                    <th class="text-center">자세히</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
                                if($list) {
                                    $k = 0;
                                    foreach($list as $row) {
                                        $counts = $total_count - (($pg - 1) * $n_limit) - $k;
                                        ?>
                                        <tr>
                                            <!--<td class="text-center">
                                                <input type="checkbox" class="chk_ele" name="chk[]" value="<?php /*=$row['idx']*/?>">
                                            </td>-->
                                            <td class="text-center"><?= $row['c_subject'] ?></td>
                                            <td class="text-center"><?= $row['c_hp'] ?></td>
                                            <td class="text-center"><?= $row['c_email'] ?></td>
                                            <td class="text-center"><?= $row['c_compname'] ?></td>
                                            <td class="text-center"><?= substr($row['c_datetime'],0,-3) ?></td>
                                            <td class="text-center">
                                                <a href="./quote_view.php?idx=<?= $row['idx'] ?>&<?= $_get_txt.$pg ?>">
                                                    <input type="button" value="자세히" class="btn btn-sm btn-info" />
                                                </a>
                                            </td>
                                        </tr>
                                        <?
                                        $k++;
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="<?=$_colspan_txt?>" class="text-center"><b>자료가 없습니다.</b></td>
                                    </tr>
                                    <?
                                }
                                ?>
                                </tbody>
                            </table>
                        </form>
                    </div>

                    <?
                    if($n_page>1) {
                        echo page_listing($pg, $n_page, $_SERVER['PHP_SELF']."?".$_get_txt);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#chk_all").on("click", function (){
        if($(this).is(':checked')){
            $(".chk_ele").prop("checked",true);
        }else{
            $(".chk_ele").prop("checked",false);
        }
    })

    $(".chk_ele").on("click", function (){
        if($(this).is(':checked')){

        }else{
            $("#chk_all").prop("checked",false);
        }
    })
</script>

<?
include "./foot.inc.php";
?>
