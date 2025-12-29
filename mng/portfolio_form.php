<?php
$chk_menu = '6';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$w = $_REQUEST['w'];
$idx = $_REQUEST['idx'];
$sfl = $_REQUEST['sfl'];
$stx = $_REQUEST['stx'];
$nshow = $_REQUEST['nshow'];
$pg = $_REQUEST['pg'];

$title = "포트폴리오";

if($w==''){
    $val_btn_submit = "추가";
    $title .= " 추가";
    $required = "required";
}else{
    $val_btn_submit = "수정";
    $title .= " 수정";
    $required = "";

    $upload_directory = '../data/uploads/reference/';
    $sql = "select * from reference_t where idx = '{$idx}' ";
    $row = $DB->fetch_assoc($sql);
}


$qstr = "sfl=".$sfl;
$qstr .= "&stx=".$stx;
$qstr .= "&pg=".$pg;

$sql = "select * from reference_cate_t order by cate_view_kor asc ";
$clist = $DB->select_query($sql);
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?= $title ?></h4>

                        <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/portfolio_form_update.php" enctype="multipart/form-data">
                            <input type="hidden" name="w" id="w" value="<?=$w?>" />
                            <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                            <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">제목(국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="r_subject_kor" id="r_subject_kor" class="form-control form-control-sm" value="<?= $row['r_subject_kor'] ?>" placeholder="100자 이내 작성" required maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">제목(영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="r_subject_eng" id="r_subject_eng" class="form-control form-control-sm" value="<?= $row['r_subject_eng'] ?>"  placeholder="100자 이내 작성" required maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">카테고리</label>
                                <div class="col-sm-10">
                                    <div>
                                        <select name="cate" id="cate" class="custom-select" required>
                                            <option value="">카테고리 선택</option>
                                            <?
                                            if(count($clist)>0){
                                                foreach ($clist as $cate){
                                                    if($cate['cate_val']==$row['cate']){ $selected = "selected"; }else{ $selected = ""; }
                                                    ?>
                                                    <option value="<?= $cate['cate_val'] ?>" <?= $selected ?> ><?= $cate['cate_view_kor'] ?></option>
                                                    <?
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="m_subject" class="col-sm-2 col-form-label">노출 순서</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="number" name="r_order" id="r_order" class="form-control form-control-sm" value="<?= $row['r_order'] ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="r_img" class="col-sm-2 col-form-label">이미지</label>
                                <div class="">
                                    <input type="file" name="r_img" id="r_img" class="form-control" <?= $required ?> accept="image/*">
                                    <?
                                    if($w!='' && $row['r_img']!=''){
                                        ?>
                                        <div class="mt-3" style="width: 300px;">
                                            <a href="<?= $upload_directory.$row['r_img'] ?>" target="_blank">
                                                <img src="<?= $upload_directory.$row['r_img'] ?>" alt="" class="wd-100">
                                            </a>
                                        </div>
                                        <?
                                    }
                                    ?>
                                </div>
                            </div>

                            <p class="p-3 text-center">
                                <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                                <input type="button" value="목록" onclick="location.href='./portfolio_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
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