<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '3';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = "notice_t";
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 5;


// 상단 고정 게시글 조회
$sql_noti = "select * from {$bo_table} where n_top = 'Y' ";
$top_list = $DB->select_query($sql_noti);
$cnt_top = count($top_list);
if($cnt_top > 0){ $n_limit = $n_limit - $cnt_top; }

$sql_order = "order by n_datetime desc ";
$sql_where = "where n_top = 'N' ";
if($_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}
if($_GET['nshow']){
    $sql_where .= "and n_show = '{$_GET['nshow']}' ";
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


$_get_txt = "sfl=" . $_GET['sfl'];
$_get_txt .= "&stx=" . $_GET['stx'];
if ($_GET['nshow']) { $_get_txt .= "&nshow=" . $_GET['nshow']; }
$_get_txt .= "&pg=";

$php_self = "./notice_list.php";
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">공지사항</h4>

                        <div class="row no-gutters mb-2">
                            <div class="col-xl-3"></div>
                            <div class="col-xl-9">
                                <div class="float-right">
                                    <form method="get" name="frm_search" id="frm_search" action="<?= $php_self ?>" class="form-inline" onsubmit="return frm_search_chk(this);">
                                        <div class="form-group mx-sm-1">
                                            <select name="nshow" id="nshow" class="form-control form-control-sm">
                                                <option value="">전체</option>
                                                <option value="Y" <? if ($_GET['nshow'] == 'Y') { echo 'selected'; } ?> >노출</option>
                                                <option value="N" <? if ($_GET['nshow'] == 'N') { echo 'selected'; } ?> >비노출</option>
                                            </select>
                                        </div>

                                        <input type="hidden" name="sfl" id="sfl" value="n_subject">

                                        <div class="form-group mx-1">
                                            <input type="text" class="form-control form-control-sm" style="width:200px;" name="stx" id="stx" value="<?= $_GET['stx'] ?>"/>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="submit" class="btn btn-info" value="검색"/>
                                        </div>

                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-secondary" value="초기화" onclick="location.href='./notice_list.php'"/>
                                        </div>
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-primary" value="신규등록" onclick="location.href='./notice_form.php'"/>
                                        </div>
                                    </form>
                                    <script type="text/javascript">
                                        $("#nshow").on("change", function () {
                                            $("#frm_search").submit();
                                        })

                                        function frm_search_chk(f) {
                                            return true;
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>

                        <table class="table inx-table inx-table-card">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-center" style="width:80px;">번호</th>
                                <th class="text-center" style="width:180px;">작성일시</th>
                                <th class="text-center">제목</th>
                                <th class="text-center" style="width:140px;">노출여부</th>
                                <th class="text-center" style="width:190px;">관리</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            // 상단 고정 게시글
                            if($cnt_top > 0){
                                foreach($top_list as $trow) {
                                    ?>
                                    <tr>
                                        <td class="text-center color-red">[공지]</td>
                                        <td class="text-center"><?= substr($trow['n_datetime'], 0, -3) ?></td>
                                        <td class="text-center"><div class="textdot-list"><?=$trow['n_subject']?></div></td>
                                        <td class="text-center">
                                            <select class="form-control form-control-sm" onchange="chg_nshow('<?=$trow['idx']?>',this.value)">
                                                <option value="Y" <? if($trow['n_show']=='Y'){ echo 'selected'; } ?> >노출</option>
                                                <option value="N" <? if($trow['n_show']=='N'){ echo 'selected'; } ?> >비노출</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="location.href='./notice_form.php?w=u&idx=<?=$trow['idx']?>&<?=$_get_txt.$pg?>'" />
                                            <input type="button" class="btn btn-outline-danger btn-sm" value="삭제" onclick="del_notice(<?= $trow['idx'] ?>)" />
                                        </td>
                                    </tr>
                                    <?
                                }
                            }
                            ?>

                            <?php
                            if ($list) {
                                foreach ($list as $row) {
                                    ?>
                                    <tr>
                                        <td class="text-center"><?=$counts?></td>
                                        <td class="text-center"><?= substr($row['n_datetime'], 0, -3) ?></td>
                                        <td class="text-center"><div class="textdot-list"><?=$row['n_subject']?></div></td>
                                        <td class="text-center">
                                            <select class="form-control form-control-sm" onchange="chg_nshow('<?=$row['idx']?>',this.value)">
                                                <option value="Y" <? if($row['n_show']=='Y'){ echo 'selected'; } ?> >노출</option>
                                                <option value="N" <? if($row['n_show']=='N'){ echo 'selected'; } ?> >비노출</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="button" class="btn btn-outline-info btn-sm" value="수정" onclick="location.href='./notice_form.php?w=u&idx=<?=$row['idx']?>&<?=$_get_txt.$pg?>'" />
                                            <input type="button" class="btn btn-outline-danger btn-sm" value="삭제" onclick="del_notice(<?= $row['idx'] ?>)" />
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
        function del_notice(idx,strlink=""){
            if(confirm("해당 글을 삭제하시겠습니까?")){
                $.ajax({
                    type: "POST",
                    url: hostname + "/get_ajax.php",
                    data: {
                        mode:'del_notice',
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

        function chg_nshow(idx,n_show){
            $.ajax({
                type: "POST",
                url: hostname + "/get_ajax.php",
                data: {
                    mode:'chg_nshow_notice',
                    idx:idx,
                    n_show:n_show,
                },
                cache: false,
                success: function(data){
                    console.log(data);
                }
            });
        }
    </script>
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/foot.inc.php";
?>