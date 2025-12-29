<?php
$chk_menu = '1';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$title = "중요 정보 관리";
$val_btn_submit = "수정";

$upload_directory = '../data/uploads/config/';
$sql = "select * from config_t where idx = '1' ";
$row = $DB->fetch_assoc($sql);
?>

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?= $title ?></h4>

                        <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/config_form_update.php" enctype="multipart/form-data">

                            <div class="font-weight-700 font-16 mb-2">Footer 정보</div>
                            <div class="form-group row">
                                <label for="comp_name_kor" class="col-sm-2 col-form-label">회사명(국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_name_kor" id="comp_name_kor" class="form-control form-control-sm" value="<?= $row['comp_name_kor'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_name_eng" class="col-sm-2 col-form-label">회사명(영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_name_eng" id="comp_name_eng" class="form-control form-control-sm" value="<?= $row['comp_name_eng'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_addr_kor" class="col-sm-2 col-form-label">회사 주소(국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_addr_kor" id="comp_addr_kor" class="form-control form-control-sm" value="<?= $row['comp_addr_kor'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_addr_eng" class="col-sm-2 col-form-label">회사 주소(영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_addr_eng" id="comp_addr_eng" class="form-control form-control-sm" value="<?= $row['comp_addr_eng'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_boss_kor" class="col-sm-2 col-form-label">대표자명(국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_boss_kor" id="comp_boss_kor" class="form-control form-control-sm" value="<?= $row['comp_boss_kor'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_boss_eng" class="col-sm-2 col-form-label">대표자명(영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_boss_eng" id="comp_boss_eng" class="form-control form-control-sm" value="<?= $row['comp_boss_eng'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_tel" class="col-sm-2 col-form-label">문의 연락처</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_tel" id="comp_tel" class="form-control form-control-sm" value="<?= $row['comp_tel'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_tel_view" class="col-sm-2 col-form-label">문의 연락처(View)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_tel_view" id="comp_tel_view" class="form-control form-control-sm" value="<?= $row['comp_tel_view'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_email" class="col-sm-2 col-form-label">문의 이메일 주소</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="comp_email" id="comp_email" class="form-control form-control-sm" value="<?= $row['comp_email'] ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="font-weight-700 font-16 mb-2">META TAG 정보</div>
                            <div class="form-group row">
                                <label for="keyword" class="col-sm-2 col-form-label">meta keyword (국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="keyword" id="keyword" class="form-control form-control-sm" value="<?= $row['keyword'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="keyword_eng" class="col-sm-2 col-form-label">meta keyword (영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="keyword_eng" id="keyword_eng" class="form-control form-control-sm" value="<?= $row['keyword_eng'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="description" class="col-sm-2 col-form-label">meta description (국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="description" id="description" class="form-control form-control-sm" value="<?= $row['description'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="description_eng" class="col-sm-2 col-form-label">meta description (영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="text" name="description_eng" id="description_eng" class="form-control form-control-sm" value="<?= $row['description_eng'] ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="font-weight-700 font-16 mb-2">기타 정보</div>
                            <div class="form-group row">
                                <label for="comp_profile" class="col-sm-2 col-form-label">회사소개서(국문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="file" name="comp_profile" class="form-control form-control-sm" accept=".pdf">
                                        <?
                                        if($row['comp_profile']){
                                            ?>
                                            <div class="mt-2">
                                                <a href="<?= $upload_directory.$row['comp_profile'] ?>" download="<?= $row['comp_profile_origin'] ?>">
                                                    <input type="button" class="btn btn-sm btn-default" value="다운로드">
                                                </a>
                                            </div>
                                            <?
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="comp_profile_en" class="col-sm-2 col-form-label">회사소개서(영문)</label>
                                <div class="col-sm-10">
                                    <div>
                                        <input type="file" name="comp_profile_en" class="form-control form-control-sm" accept=".pdf">
                                        <?
                                        if($row['comp_profile_en']){
                                            ?>
                                            <div class="mt-2">
                                                <a href="<?= $upload_directory.$row['comp_profile_en'] ?>" download="<?= $row['comp_profile_en_origin'] ?>">
                                                    <input type="button" class="btn btn-sm btn-default" value="다운로드">
                                                </a>
                                            </div>
                                            <?
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <p class="p-3 text-center">
                                <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                            </p>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/foot.inc.php";
?>