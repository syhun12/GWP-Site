<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '7';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = "txt_page_t";
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 5;

$sql_order = "order by page asc, screen asc, idx asc ";
$sql_where = "where (1) ";
if($_GET['sfl_page']){
    $sql_where .= "and page = '{$_GET['sfl_page']}' ";
}
if($_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}


$sql_cnt = "select count(*) as cnt from {$bo_table} ";
$row_cnt = $DB->fetch_assoc($sql_cnt.$sql_where);
$count_query = $row_cnt['cnt'];
$counts = $count_query;
$n_page = ceil($count_query / $n_limit);
if ($pg == "") { $pg = 1; }
$n_from = ($pg - 1) * $n_limit;
$counts = $counts - (($pg - 1) * $n_limit);

unset($list);
$query = "select * from {$bo_table} ";
$sql_query = $query . $sql_where . $sql_order . " limit " . $n_from . ", " . $n_limit;
$list = $DB->select_query($sql_query);

$_get_txt = "sfl_page=" . $_GET['sfl_page'];
//$_get_txt .= "&sfl=" . $_GET['sfl'];
//$_get_txt .= "&stx=" . $_GET['stx'];
$_get_txt .= "&pg=";

$php_self = "./txt_page_list.php";

$sqla = "select distinct(page) as page from {$bo_table} order by page ";
$list_page = $DB->select_query($sqla);
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">페이지별 텍스트 관리</h4>

                        <div class="row no-gutters mb-2">
                            <div class="col-xl-3"></div>
                            <div class="col-xl-9">
                                <div class="float-right">
                                    <form method="get" name="frm_search" id="frm_search" action="<?= $php_self ?>" class="form-inline" onsubmit="return frm_search_chk(this);">

                                        <select class="form-control form-control-sm" name="sfl_page" id="sfl_page">
                                            <option value="">Page 구분</option>
                                            <?
                                            foreach ($list_page as $ele){
                                                ?>
                                                <option value="<?= $ele['page'] ?>" <? if($ele['page']==$_GET['sfl_page']){ echo 'selected'; } ?> ><?= $ele['page'] ?></option>
                                                <?
                                            }
                                            ?>
                                        </select>

                                        <!--<input type="hidden" name="sfl" id="sfl" value="n_subject">-->

                                        <!--<div class="form-group mx-1">
                                            <input type="text" class="form-control form-control-sm" style="width:200px;" name="stx" id="stx" value="<?/*= $_GET['stx'] */?>"/>
                                        </div>-->

                                        <div class="form-group mx-1">
                                            <input type="submit" class="btn btn-info" value="검색"/>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-secondary" value="초기화" onclick="location.href='./txt_page_list.php'"/>
                                        </div>
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-primary" value="신규등록" onclick="location.href='./txt_page_form.php?sfl_page=<?=$_GET['sfl_page']?>'"/>
                                        </div>
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-danger" value="선택 삭제" onclick="del_sel()"/>
                                        </div>
                                    </form>
                                    <script type="text/javascript">
                                        $("#sfl_page").on("change", function () {
                                            $("#frm_search").submit();
                                        })

                                        function frm_search_chk(f) {
                                            return true;
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>

                        <form id="form1" method="post" action="./txt_page_list_update.php">
                            <input type="hidden" name="qstr" value="<?= $_get_txt.$pg ?>">
                            <table class="table inx-table inx-table-card">
                                <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="y">
                                    </th>
                                    <th class="text-center">페이지</th>
                                    <th class="text-center">화면 또는 특정 위치</th>
                                    <th class="text-center">국문</th>
                                    <th class="text-center">영문</th>
                                    <th class="text-center" style="width:190px;">관리</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if ($list) {
                                    foreach ($list as $row) {
                                        ?>
                                        <tr>
                                            <td class="text-center color-red"><input type="checkbox" class="chk_ele" name="chk_ele[]" value="<?= $row['idx'] ?>"></td>
                                            <td class="text-center"><?= $row['page'] ?></td>
                                            <td class="text-center"><?= $row['screen'] ?></td>
                                            <td class="text-center"><div class="textdot-list"><?=$row['txt_ko']?></div></td>
                                            <td class="text-center"><div class="textdot-list"><?=$row['txt_en']?></div></td>
                                            <td class="text-center">
                                                <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="location.href='./txt_page_form.php?w=u&idx=<?=$row['idx']?>&<?=$_get_txt.$pg?>'" />
                                                <input type="button" class="btn btn-outline-danger btn-sm" value="삭제" onclick="del_history(<?= $row['idx'] ?>)" />
                                            </td>
                                        </tr>
                                        <?php
                                        $counts--;
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="<?= $_colspan_txt ?>" class="text-center"><b>자료가 없습니다.</b></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                </tbody>
                            </table>
                        </form>
                        <?php
                        if ($n_page > 1) {
                            echo page_listing($pg, $n_page, $php_self . "?" . $_get_txt);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function del_sel(){
            const cnt = $(".chk_ele:checked").length;
            if(cnt<1){
                alert("최소 1개 이상의 자료를 선택해주세요.");
            }else{
                $("#form1").submit();
            }
        }

        $("#chk_all").on("click",function (){
            if($("#chk_all").is(":checked")){
                $(".chk_ele").prop("checked",true);
            }else{
                $(".chk_ele").prop("checked",false);
            }
        });
        $(".chk_ele").on("click",function (){
            $("#chk_all").prop("checked",false);
        });

        function del_history(idx,strlink=""){
            if(confirm("해당 자료를 삭제하시겠습니까?")){
                $.ajax({
                    type: "POST",
                    url: "./get_ajax_mng.php",
                    data: {
                        mode:'del_history',
                        idx:idx,
                    },
                    cache: false,
                    success: function(data){
                        console.log(data);
                        if(strlink!=""){
                            location.href = strlink;
                        }else{
                            location.reload();
                        }
                    }
                });
            }
        }
    </script>
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/foot.inc.php";
?>