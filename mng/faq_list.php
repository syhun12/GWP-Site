<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '3';
$chk_sub_menu = '2';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = 'faq_t';
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 6;

$sql_where = "where (1) ";
$sql_order = "order by f_order desc, f_datetime desc ";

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
                    <h4 class="card-title">FAQ</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="" class="form-inline">

                                <div class="form-group mx-sm-1">
                                    <select name="sfl" id="sfl" class="form-control form-control-sm">
                                        <option value="f_subject" <? if($_GET['f_subject']=='Y'){ echo 'selected'; } ?> >질문</option>
                                        <option value="f_content" <? if($_GET['f_content']=='N'){ echo 'selected'; } ?> >답변</option>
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
                                    <input type="button" id="btn-delsel-faq" class="btn btn-danger" value="선택삭제" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-add-faq" class="btn btn-primary" value="게시물 추가" />
                                </div>
                            </form>
                        </div>
                        <script type="text/javascript">
                            $("#nshow").on("change",function (){
                                $("#frm_search").submit();
                            })
                        </script>
                    </div>

                    <div class="table-responsive">
                        <form method="post" name="form2" id="form2" action="./faq_update.php" target="hidden_ifrm" class="form-inline">
                            <input type="hidden" name="act" value="seldel">
                            <input type="hidden" name="qstr" value="<?=$_get_txt?>">

                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="1">
                                    </th>
                                    <th class="text-center" style="width:90px;">노출순위</th>
                                    <th class="text-center">질문</th>
                                    <th class="text-center">답변</th>
                                    <th class="text-center" style="width:140px;">노출여부</th>
                                    <th class="text-center" style="width:190px;">관리</th>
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
                                            <td class="text-center"><?=$row['f_order']?></td>
                                            <td class="text-center"><div class="textdot-list"><?=$row['f_subject']?></div></td>
                                            <td class="text-center"><div class="textdot-list"><?=$row['f_content']?></div></td>
                                            <td class="text-center">
                                                <select class="form-control form-control-sm" onchange="chg_fshow('<?=$row['idx']?>',this.value)">
                                                    <option value="N" <? if($row['f_show']=='N'){ echo 'selected'; } ?> >비노출</option>
                                                    <option value="Y" <? if($row['f_show']=='Y'){ echo 'selected'; } ?> >노출</option>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="faqmod(<?= $row['idx'] ?>)" />
                                                <input type="button" class="btn btn-outline-danger btn-sm" value="삭제" onclick="faqdel(<?= $row['idx'] ?>)" />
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

    $("#btn-delsel-faq").on("click", function (){
        // 선택 삭제
        const selectedCount = $(".chk_ele:checked").length;
        if(selectedCount<1){
            alert('삭제할 항목을 선택해주세요.');
            return false;
        }
        if(confirm("선택한 항목을 삭제하시겠습니까?")){
            $("#form2").submit();
        }
    })

    $("#btn-add-faq").on("click", function (){
        // 추가 버튼 클릭 시

        $("#modal-default").modal();
        $("#modal-default #form1").attr("action", "./faq_update.php");
        $("#title-modal").html('질문 추가');
        $("#form1 #act").val('add');
        $("#form1 #qstr").val('<?=$_get_txt?>');
        $("#form1 #idx").val('');
        $("#form1 #faq-dt").addClass("d-none");
        
        $("#form1 #f_cname").val('');
        $("#form1 #f_subject").val('');
        $("#form1 #f_content").val('');
        $("#form1 #f_show").val('Y');
        $("#form1 #f_order").val('');

    })

    function faqmod(idx){
        $.ajax({
            type: "POST",
            url: hostname + "/get_ajax.php",
            data: {
                mode:'get_moddata_faq',
                idx:idx,
            },
            dataType : "json",
            cache: false,
            success: function(data){
                // console.log(data);

                $("#modal-default").modal();
                $("#modal-default #form1").attr("action", "./faq_update.php");
                $("#title-modal").html('질문 수정');
                $("#form1 #act").val('mod');
                $("#form1 #qstr").val('<?=$_get_txt?>');
                $("#form1 #idx").val(data.idx);
                $("#form1 #faq-dt").html("작성일시 : "+data.f_datetime);
                $("#form1 #faq-dt").removeClass("d-none");

                $("#form1 #f_cname").val(data.f_cname);
                $("#form1 #f_subject").val(data.f_subject);
                $("#form1 #f_content").val(data.f_content);
                $("#form1 #f_show").val(data.f_show);
                $("#form1 #f_order").val(data.f_order);
            }
        });
    }

    function faqdel(idx){
        if(confirm("해당 항목을 삭제하시겠습니까?")){
            $.ajax({
                type: "POST",
                url: hostname + "/get_ajax.php",
                data: {
                    mode:'del_faq',
                    idx:idx,
                },
                cache: false,
                success: function(data){
                    alert('게시물이 삭제되었습니다.');
                    location.reload();
                }
            });
        }
    }


    function chg_fshow(idx,f_show){
        $.ajax({
            type: "POST",
            url: hostname + "/get_ajax.php",
            data: {
                mode:'chg_fshow_faq',
                idx:idx,
                f_show:f_show,
            },
            cache: false,
            success: function(data){
                // console.log(data);
            }
        });
    }
</script>

<?
$page_modal = 'faq';
include "./foot.inc.php";
?>
