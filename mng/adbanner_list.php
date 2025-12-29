<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '4';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = 'adbanner';
$upload_directory = '../data/adbanner/';
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 10;

$sql_where = "where (1) ";
$sql_order = "order by a_order desc, a_datetime desc ";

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
                    <h4 class="card-title">하단 광고 관리</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="<?=$_SERVER['PHP_SELF']?>" class="form-inline" target="hidden_ifrm" onsubmit="return frm_search_chk(this);">
                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-delsel-adbanner" class="btn btn-danger" value="선택삭제" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" id="btn-add-adbanner" class="btn btn-primary" value="광고 추가" />
                                </div>
                            </form>
                        </div>
                        <script type="text/javascript">
                            $("#nshow").on("change",function (){
                                $("#frm_search").submit();
                            })
                            function frm_search_chk(f) {

                                return true;
                            }
                        </script>
                    </div>

                    <div class="table-responsive">
                        <form method="post" name="form2" id="form2" action="./adbanner_update.php" target="hidden_ifrm" class="form-inline">
                            <input type="hidden" name="act" value="seldel">
                            <input type="hidden" name="qstr" value="<?=$_get_txt?>">

                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="1">
                                    </th>
                                    <th class="text-center" style="width:80px;">순번</th>
                                    <th class="text-center" style="width:150px;">등록일시</th>
                                    <th class="text-center">제목</th>
                                    <th class="text-center">배너 이미지</th>
                                    <th class="text-center" style="width:180px;">노출 기간</th>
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
                                                <input type="checkbox" class="chk_ele" name="chk" value="<?=$row['idx']?>">
                                            </td>
                                            <td class="text-center"><?=$counts?></td>
                                            <td class="text-center"><?=substr($row['a_datetime'],0,-3)?></td>
                                            <td class="text-center"><?=$row['a_title']?></td>
                                            <td class="text-center">
                                                <? if($row['a_file']){ ?>
                                                    <a href="<?= CDN_HTTP.'/data/adbanner/'.$row['a_file'] ?>" target="_blank">
                                                        <img src="<?= CDN_HTTP.'/data/adbanner/'.$row['a_file'] ?>" alt="" width="700" height="200" />
                                                    </a>
                                                <? } ?>
                                            </td>
                                            <td class="text-center">
                                                <? if($row['a_period1'] && $row['a_period2']){ ?>
                                                    <?=$row['a_period1']?> ~ <?=$row['a_period2']?>
                                                <? } ?>
                                            </td>
                                            <td class="text-center">
                                                <select class="form-control form-control-sm" onchange="chg_ashow('<?=$row['idx']?>',this.value)">
                                                    <option value="N" <? if($row['a_show']=='N'){ echo 'selected'; } ?> >비노출</option>
                                                    <option value="Y" <? if($row['a_show']=='Y'){ echo 'selected'; } ?> >노출</option>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="adbannermod(<?= $row['idx'] ?>)" />
                                                <input type="button" class="btn btn-outline-danger btn-sm" value="삭제" onclick="adbannerdel(<?= $row['idx'] ?>)" />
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

    $("#btn-delsel-adbanner").on("click", function (){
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

    $("#btn-add-adbanner").on("click", function (){
        // 추가 버튼 클릭 시

        $("#modal-default").modal();
        $("#modal-default #form1").attr("action", "./adbanner_update.php");
        $("#title-modal").html('광고 추가');
        $("#form1 #act").val('add');
        $("#form1 #qstr").val('<?=$_get_txt?>');
        $("#form1 #idx").val('');
        $("#form1 #adbanner-dt").addClass("d-none");

        $("#form1 #a_title").val('');
        $("#form1 #a_link").val('');
        $("#form1 .div_afile").html('');
        $("#form1 .div_afile").hide();
        $("#form1 #a_order").val('');
        $("#form1 #a_show").val('N');
        $("#form1 #a_period1").val('');
        $("#form1 #a_period2").val('');

    })

    function adbannermod(idx){
        $.ajax({
            type: "POST",
            url: hostname + "/get_ajax.php",
            data: {
                mode:'get_moddata_adbanner',
                idx:idx,
            },
            dataType : "json",
            cache: false,
            success: function(data){
                // console.log(data);

                $("#modal-default").modal();
                $("#modal-default #form1").attr("action", "./adbanner_update.php");
                $("#title-modal").html('광고 수정');
                $("#form1 #act").val('mod');
                $("#form1 #qstr").val('<?=$_get_txt?>');
                $("#form1 #idx").val(data.idx);
                $("#form1 #adbanner-dt").html("등록일시 : "+data.a_datetime);
                $("#form1 #adbanner-dt").removeClass("d-none");

                $("#form1 #a_title").val(data.a_title);
                $("#form1 #a_link").val(data.a_link);
                if(data.a_file){
                    $("#form1 .div_afile").html('<a href="<?= CDN_HTTP.'/data/adbanner/' ?>'+data.a_file+'" target="_blank"><img src="<?= CDN_HTTP.'/data/adbanner/' ?>'+data.a_file+'" class="img_afile" /></a>');
                }else{
                    $("#form1 .div_afile").html('');
                }
                $("#form1 .div_afile").show();
                $("#form1 #a_order").val(data.a_order);
                $("#form1 #a_show").val(data.a_show);
                if(data.a_show=='Y'){ $("#form1 #tr_a_period").show(); }else{ $("#form1 #tr_a_period").hide(); }
                $("#form1 #a_period1").val(data.a_period1);
                $("#form1 #a_period2").val(data.a_period2);
            }
        });
    }

    function adbannerdel(idx){
        if(confirm("해당 항목을 삭제하시겠습니까?")){
            $.ajax({
                type: "POST",
                url: hostname + "/get_ajax.php",
                data: {
                    mode:'del_adbanner',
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


    function chg_ashow(idx,a_show){
        $.ajax({
            type: "POST",
            url: hostname + "/get_ajax.php",
            data: {
                mode:'chg_ashow_adbanner',
                idx:idx,
                a_show:a_show,
            },
            cache: false,
            success: function(data){
                // console.log(data);
            }
        });
    }
</script>

<?
$page_modal = 'adbanner';
include "./foot.inc.php";
?>
