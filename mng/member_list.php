<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$mode = $_GET['mode'];
$chk_menu = '1';
$chk_sub_menu = $mode;
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 8;

$_get_txt = "sfl=".$_GET['sfl'];
$_get_txt .= "&stx=".$_GET['stx'];
$_get_txt .= "&mode=".$mode;
$_get_txt .= "&pg=";

$sql_where = "where mt_level < 9 ";
if($mode==1){
    $sql_where .= "and mt_level >= 2 ";
}else{
    // 탈퇴회원 관리
    $sql_where .= "and mt_level = 1 ";
}

$sql_order = "order by idx desc ";

if($_GET['stx']){
    $sql_where .= "and {$_GET['sfl']} like '%{$_GET['stx']}%' ";
}

$sql_cnt = "select count(*) as cnt from member_t ";

$row_cnt = $DB->fetch_assoc($sql_cnt.$sql_where);
$total_count = $row_cnt['cnt'];
$n_page = ceil($total_count / $n_limit);
if($pg=="") $pg = 1;
$n_from = ($pg - 1) * $n_limit;

unset($list);
$sql_query = "select * from member_t ".$sql_where.$sql_order."limit ".$n_from.", ".$n_limit;
$list = $DB->select_query($sql_query);
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">회원관리</h4>

                    <div class="p-3 float-right">
                        <div class="row">
                            <form method="get" name="frm_search" id="frm_search" action="<?=$_SERVER['PHP_SELF']?>" class="form-inline" onsubmit="return frm_search_chk(this);">
                                <input type="hidden" name="mode" value="<?=$_GET['mode']?>" />
                                <div class="form-group mx-sm-1">
                                    <select name="sfl" id="sfl" class="form-control form-control-sm" required>
                                        <option value="mt_id" <? if($_GET['sfl']=="mt_id"){echo 'selected';} ?>>아이디</option>
                                        <option value="mt_name" <? if($_GET['sfl']=="mt_name"){echo 'selected';} ?>>담당자명</option>
                                        <option value="mt_comp" <? if($_GET['sfl']=="mt_comp"){echo 'selected';} ?>>회사명</option>
                                        <option value="mt_tel" <? if($_GET['sfl']=="mt_tel"){echo 'selected';} ?>>전화번호</option>
                                        <option value="mt_businum" <? if($_GET['sfl']=="mt_businum"){echo 'selected';} ?>>사업자번호</option>
                                    </select>
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="text" class="form-control form-control-sm" style="width:200px;" name="stx" id="stx" value="<?=$_GET['stx']?>" required />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="submit" class="btn btn-secondary" value="검색" />
                                </div>

                                <div class="form-group mx-sm-1">
                                    <input type="button" class="btn btn-secondary" value="초기화" onclick="location.href='./member_list.php?mode=<?=$mode?>'" />
                                </div>

                                <?
                                if($_GET['mode']!=2){
                                    ?>
                                    <div class="form-group mx-sm-1">
                                        <input type="button" class="btn btn-primary" value="브랜드 추가" onclick="location.href='./member_view.php'" />
                                    </div>
                                    <?
                                }
                                ?>
                            </form>
                        </div>
                        <script type="text/javascript">
                            function frm_search_chk(f) {
                                if(f.stx.value=="") {
                                    alert("검색어를 입력바랍니다.");
                                    f.stx.focus();
                                    return false;
                                }

                                return true;
                            }
                        </script>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                            <tr>
                                <th class="text-center" style="width:80px;">번호</th>
                                <th class="text-center">가입일시</th>
                                <th class="text-center">아이디</th>
                                <th class="text-center">담당자명</th>
                                <th class="text-center">회사명</th>
                                <th class="text-center">전화번호</th>
                                <th class="text-center">사업자번호</th>
                                <th class="text-center">관리</th>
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
                                        <td class="text-center"><?=$counts?></td>
                                        <td class="text-center"><?= $row['mt_datetime'] ?></td>
                                        <td class="text-center"><?=$row['mt_id']?></td>
                                        <td class="text-center"><?=$row['mt_name']?></td>
                                        <td class="text-center"><?=$row['mt_comp']?></td>
                                        <td class="text-center"><?= $row['mt_tel'] ?></td>
                                        <td class="text-center"><?= $row['mt_businum'] ?></td>
                                        <td class="text-center">
                                            <input type="button" class="btn btn-outline-info btn-sm" value="자세히" onclick="location.href='./member_view.php?w=u&idx=<?=$row['idx']?>&<?=$_get_txt.$pg?>'" />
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
<?
include "./foot.inc.php";
?>
