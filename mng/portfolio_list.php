<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '6';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = "reference_t";
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 6;
$upload_dir = '../data/uploads/reference/';

$sql_order = "order by r_order desc, r_datetime desc ";
$sql_where = "where (1) ";
if($_GET['cate']){
    $sql_where .= "and cate = '{$_GET['cate']}' ";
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

$_get_txt = "cate=" . $_GET['cate'];
$_get_txt .= "&sfl=" . $_GET['sfl'];
if($_GET['stx']){
    $_get_txt .= "&stx=" . $_GET['stx'];
}
$_get_txt .= "&pg=";

$php_self = "./portfolio_list.php";
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">포트폴리오 관리</h4>

                        <div class="row no-gutters mb-2">
                            <div class="col-xl-3"></div>
                            <div class="col-xl-9">
                                <div class="float-right">
                                    <form method="get" name="frm_search" id="frm_search" action="<?= $php_self ?>" class="form-inline" onsubmit="return frm_search_chk(this);">

                                        <div class="form-group mx-1">
                                            <select class="form-control form-control-sm" name="cate" id="cate">
                                                <option value="">전체 카테고리</option>
                                                <?
                                                $sqla = "select * from reference_cate_t order by c_order, idx ";
                                                $lista = $DB->select_query($sqla);
                                                foreach ($lista as $catea){
                                                    $selected = "";
                                                    if($catea['cate_val']==$_GET['cate']){ $selected = 'selected'; }
                                                    ?>
                                                    <option value="<?= $catea['cate_val'] ?>" <?= $selected ?> ><?= $catea['cate_view_kor'] ?></option>
                                                    <?
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group mx-1">
                                            <select class="form-control form-control-sm" name="sfl" id="sfl">
                                                <option value="r_subject_kor" <? if($_GET['sfl']=='r_subject_kor'){ echo 'selected'; } ?> >제목(국문)</option>
                                                <option value="r_subject_eng" <? if($_GET['sfl']=='r_subject_eng'){ echo 'selected'; } ?> >제목(영문)</option>
                                            </select>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="text" class="form-control form-control-sm" style="width:200px;" name="stx" id="stx" value="<?= $_GET['stx'] ?>"/>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="submit" class="btn btn-info" value="검색"/>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-secondary" value="초기화" onclick="location.href='./portfolio_list.php'"/>
                                        </div>
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-primary" value="사진 추가" onclick="location.href='./portfolio_form.php'"/>
                                        </div>
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-danger" value="선택 삭제" onclick="del_sel()"/>
                                        </div>
                                    </form>
                                    <script type="text/javascript">
                                        $("#cate").on("change", function () {
                                            $("#frm_search").submit();
                                        })

                                        function frm_search_chk(f) {
                                            return true;
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>

                        <form id="form1" method="post" action="./portfolio_list_update.php">
                            <input type="hidden" name="qstr" value="<?= $_get_txt.$pg ?>">
                            <table class="table inx-table inx-table-card">
                                <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width:80px;">
                                        <input type="checkbox" id="chk_all" value="y">
                                    </th>
                                    <th class="text-center">카테고리</th>
                                    <th class="text-center">제목(국문)</th>
                                    <th class="text-center">제목(영문)</th>
                                    <th class="text-center">이미지</th>
                                    <th class="text-center">노출 순서</th>
                                    <th class="text-center">등록일시</th>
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
                                            <td class="text-center">
                                                <?
                                                $sqla = "select * from reference_cate_t where  cate_val = '{$row['cate']}' ";
                                                $rowa = $DB->fetch_assoc($sqla);
                                                echo $rowa['cate_view_kor'];
                                                ?>
                                            </td>
                                            <td class="text-center"><?= $row['r_subject_kor'] ?></td>
                                            <td class="text-center"><?= $row['r_subject_eng'] ?></td>
                                            <td class="text-center">
                                                <?
                                                if($row['r_img']){
                                                    ?>
                                                    <a href="<?= $upload_dir ?>/<?= $row['r_img'] ?>" target="_blank">
                                                        <img src="<?= $upload_dir ?>/<?= $row['r_img'] ?>" class="wd-100" />
                                                    </a>
                                                    <?
                                                }
                                                ?>
                                            </td>
                                            <td class="text-center"><?= $row['r_order'] ?></td>
                                            <td class="text-center"><?= $row['r_datetime'] ?></td>
                                            <td class="text-center">
                                                <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="location.href='./portfolio_form.php?w=u&idx=<?=$row['idx']?>&<?=$_get_txt.$pg?>'" />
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
    </script>
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/foot.inc.php";
?>