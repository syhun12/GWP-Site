<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '4';
$chk_sub_menu = '2';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = 'cate_quote_t';
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 6;

$sql_where = "where (1) ";
$sql_order = "order by depth asc, parent_idx asc, c_order asc ";

if($_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}

if($_GET['sfl_depth']){
    $sql_where .= "and depth = '{$_GET['sfl_depth']}' ";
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
if($_GET['sfl_depth']){
    $_get_txt .= "&sfl_depth=".$_GET['sfl_depth'];
}
$_get_txt .= "&pg=";
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">견적 문의 카테고리</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="" class="form-inline">

                                <div class="form-group mx-sm-1">
                                    <select name="sfl_depth" id="sfl_depth" class="form-control form-control-sm">
                                        <option value="">전체</option>
                                        <option value="1" <? if($_GET['sfl_depth']=='1'){ echo 'selected'; } ?> >부모 카테고리</option>
                                        <option value="2" <? if($_GET['sfl_depth']=='2'){ echo 'selected'; } ?> >하위 카테고리</option>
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

                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-modsel-cate" class="btn btn-info" value="선택수정" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-delsel-cate" class="btn btn-danger" value="선택삭제" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-add-cate" class="btn btn-primary" value="게시물 추가" />
                                </div>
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
                                    <th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="1">
                                    </th>
                                    <th class="text-center" style="width:100px;">구분</th>
                                    <th class="text-center">대메뉴(하위 카테고리 용)</th>
                                    <th class="text-center">카테고리명(국문)</th>
                                    <th class="text-center">카테고리명(국문)</th>
                                    <th class="text-center" style="width:140px;">노출순서</th>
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
                                            <td class="text-center">
                                                <input type="checkbox" class="chk_ele" name="chk[]" value="<?=$row['idx']?>">
                                            </td>
                                            <td class="text-center">
                                                <?
                                                if($row['depth']==1){ echo '부모'; }
                                                else if($row['depth']==2){ echo '하위'; }
                                                else { echo '-'; }
                                                ?>
                                            </td>
                                            <td class="text-center">
                                                <?
                                                if($row['parent_idx']){
                                                    $sqlb = "select * from {$bo_table} where depth = '1' and idx = '{$row['parent_idx']}' ";
                                                    $rowb = $DB->fetch_assoc($sqlb);
                                                    echo $rowb['c_name_kor']."<br>".$rowb['c_name_eng'];
                                                }
                                                ?>
                                            </td>
                                            <td class="text-center"><input type="text" class="form-control" name="c_name_kor[<?=$row['idx']?>]" value="<?=$row['c_name_kor']?>"></td>
                                            <td class="text-center"><input type="text" class="form-control" name="c_name_eng[<?=$row['idx']?>]" value="<?=$row['c_name_eng']?>"></td>
                                            <td class="text-center"><input type="number" class="wd-100 text-center" name="c_order[<?=$row['idx']?>]" value="<?=$row['c_order']?>"></td>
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
    $("#btn-add-cate").on("click", function (){

    })
    $("#btn-modsel-cate").on("click", function (){
        if(confirm("선택하신 자료를 수정하시겠습니까?")){
            if($(".chk_ele:checked").length>0){
                $("#act").val("mod");
                $("#form2").submit();
            }else{
                alert("최소 1개 이상의 자료를 선택하세요.");
            }
        }
    })
    $("#btn-delsel-cate").on("click", function (){
        if(confirm("선택하신 자료를 삭제하시겠습니까?")){
            if($(".chk_ele:checked").length>0){
                $("#act").val("del");
                $("#form2").submit();
            }else{
                alert("최소 1개 이상의 자료를 선택하세요.");
            }
        }
    })

    $("#sfl_depth").on("change", function (){
        $("#frm_search").submit();
    })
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
$page_modal = 'faq';
include "./foot.inc.php";
?>
