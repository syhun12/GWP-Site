<?php
$chk_menu = '3';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$w = $_REQUEST['w'];
$idx = $_REQUEST['idx'];
$sfl = $_REQUEST['sfl'];
$stx = $_REQUEST['stx'];
$lang = $_REQUEST['lang'];
$pg = $_REQUEST['pg'];

$title = "언론보도";

if($_REQUEST['w']==''){ $val_btn_submit = "추가"; $title .= " 추가"; }
else{ $val_btn_submit = "수정"; $title .= " 수정"; }

if($w!=''){
    $upload_directory = '../data/uploads/media/';
    $sql = "select * from media_t where idx = '{$idx}' ";
    $row = $DB->fetch_assoc($sql);
}

$qstr = "sfl=".$sfl;
$qstr .= "&stx=".$stx;
if($lang){ $qstr .= "&lang=".$lang; }
$qstr .= "&pg=".$pg;
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?= $title ?></h4>

                        <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/media_form_update.php" enctype="multipart/form-data">
                            <input type="hidden" name="w" id="w" value="<?=$w?>" />
                            <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                            <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">국문/영문</label>
                                <div class="col-sm-10">
                                    <div>
                                        <select name="lang" id="lang" class="form-control form-control-sm" required>
                                            <option value="ko" <? if($row['lang']=='ko'){ echo 'selected'; } ?> >국문</option>
                                            <option value="en" <? if($row['lang']=='en'){ echo 'selected'; } ?> >영문</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">제목</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="m_subject" id="m_subject" class="form-control form-control-sm" value="<?= $row['m_subject'] ?>" placeholder="100자 이내 작성" required maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_media" class="col-sm-2 col-form-label">매체명</label>
                                <div class="col-sm-10">
                                    <div style="max-width: 300px">
                                        <input type="text" name="m_media" id="m_media" class="form-control form-control-sm" value="<?= $row['m_media'] ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_link" class="col-sm-2 col-form-label">링크 주소</label>
                                <div class="col-sm-10">
                                    <div style="max-width: 300px">
                                        <input type="text" name="m_link" id="m_link" class="form-control form-control-sm" value="<?= $row['m_link'] ?>" placeholder="https://" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="h_img" class="col-sm-2 col-form-label">이미지</label>
                                <div class="">
                                    <input type="file" name="m_img" id="m_img" class="form-control" accept="image/*">
                                    <?
                                    if($w!='' && $row['m_img']!=''){
                                        ?>
                                        <div class="mt-3" style="width: 300px;">
                                            <a href="<?= $upload_directory.$row['m_img'] ?>" target="_blank">
                                                <img src="<?= $upload_directory.$row['m_img'] ?>" alt="" class="wd-100">
                                            </a>
                                        </div>
                                        <?
                                    }
                                    ?>
                                </div>
                            </div>

                            <p class="p-3 text-center">
                                <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                                <input type="button" value="목록" onclick="location.href='./media_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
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