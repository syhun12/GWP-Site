<?php
$chk_menu = '2';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$w = $_REQUEST['w'];
$idx = $_REQUEST['idx'];
$sfl_page = $_REQUEST['sfl_page'];
$sfl = $_REQUEST['sfl'];
$stx = $_REQUEST['stx'];
$pg = $_REQUEST['pg'];

$title = "페이지별 텍스트";
$bo_table = "txt_page_t";

if($_REQUEST['w']==''){ $val_btn_submit = "추가"; $title .= " 추가"; }
else{ $val_btn_submit = "수정"; $title .= " 수정"; }

if($w!=''){
    $upload_directory = '../data/uploads/history/';
    $sql = "select * from {$bo_table} where idx = '{$idx}' ";
    $row = $DB->fetch_assoc($sql);
    $sfl_page = $row['page'];
}else{

}

$qstr = "sfl_page=".$sfl_page;
//$qstr .= "&sfl=".$sfl;
//$qstr .= "&stx=".$stx;
$qstr .= "&pg=".$pg;
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?= $title ?></h4>

                        <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/txt_page_form_update.php" enctype="multipart/form-data">
                            <input type="hidden" name="w" id="w" value="<?=$w?>" />
                            <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                            <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />

                            <div class="form-group row">
                                <label for="page" class="col-sm-2 col-form-label">페이지 명</label>
                                <div class="col-sm-10">
                                    <input type="text" name="page" id="page" class="form-control form-control-sm" placeholder="페이지 명" value="<?= $sfl_page ?>" required />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="screen" class="col-sm-2 col-form-label">화면 또는 특정 위치</label>
                                <div class="col-sm-10">
                                    <input type="text" name="screen" id="screen" class="form-control form-control-sm" placeholder="화면 또는 특정 위치" value="<?= $row['screen'] ?>" required />
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="txt_ko" class="col-sm-2 col-form-label">국문</label>
                                <div class="col-sm-10">
                                    <textarea name="txt_ko" id="txt_ko" class="form-control form-control-sm" rows="5" placeholder="국문 텍스트 입력"><?= strip_tags($row['txt_ko']) ?></textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="txt_en" class="col-sm-2 col-form-label">영문</label>
                                <div class="col-sm-10">
                                    <textarea name="txt_en" id="txt_en" class="form-control form-control-sm" rows="5" placeholder="영문 텍스트 입력"><?= strip_tags($row['txt_en']) ?></textarea>
                                </div>
                            </div>

                            <p class="p-3 text-center">
                                <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                                <input type="button" value="목록" onclick="location.href='./txt_page_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
                            </p>

                        </form>
                        <script type="text/javascript">
                            $(function (){

                            })
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/foot.inc.php";
?>