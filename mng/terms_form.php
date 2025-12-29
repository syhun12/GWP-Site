<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '5';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";

$bo_table = 'terms_t';
$title = "약관 관리";
$val_btn_submit = "확인";

$sql = "select * from {$bo_table} where act = 'privacy' ";
$row1 = $DB->fetch_assoc($sql);
$privacy = strip_tags($row1['t_content']);
$sql = "select * from {$bo_table} where act = 'customer' ";
$row2 = $DB->fetch_assoc($sql);
$customer = strip_tags($row2['t_content']);
?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?= $title ?></h4>

                    <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/terms_form_update.php" target="hidden_ifrm" enctype="multipart/form-data">

                        <div>
                            <div id="con_tab1">
                                <div class="row">
                                    <div class="col-sm-6">

                                        <div class="form-group row align-items-center">
                                            <label for="term_customer" class="col-sm-3 col-form-label">이용약관</label>
                                            <div class="col-sm-9">
                                                <textarea name="term_customer" id="term_customer" class="form-control"><?= $customer ?></textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row align-items-center">
                                            <label for="term_privacy" class="col-sm-3 col-form-label">개인정보처리방침</label>
                                            <div class="col-sm-9">
                                                <textarea name="term_privacy" id="term_privacy" class="form-control"><?= $privacy ?></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="p-3 mt-3 text-center">
                            <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>

    $(document).ready(function() {

        $('#term_customer').summernote({
            lang: 'ko-KR',
            height: 300,
            minHeight: null,
            maxHeight: null,
            placeholder: '내용을 입력바랍니다.',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['codeview']]
            ],
            callbacks: {
                onImageUpload : function(files) {
                    var w = 1;
                    for (var i = files.length - 1; i >= 0; i--) {
                        sendfile_summernote('term_customer', files[i], w, this);
                        w++;
                    }
                },
                onPaste: function (e) {
                    var clipboardData = e.originalEvent.clipboardData;
                    if (clipboardData && clipboardData.items && clipboardData.items.length) {
                        var item = clipboardData.items[0];
                        if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
                            e.preventDefault();
                        }
                    }
                },
                onImageLinkInsert: function(url) {
                    $img = $('<img>').attr({ src: url })
                    $('#term_customer').summernote('insertNode', $img[0]);
                }
            }
        });

        $('#term_privacy').summernote({
            lang: 'ko-KR',
            height: 300,
            minHeight: null,
            maxHeight: null,
            placeholder: '내용을 입력바랍니다.',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['codeview']]
            ],
            callbacks: {
                onImageUpload : function(files) {
                    var w = 1;
                    for (var i = files.length - 1; i >= 0; i--) {
                        sendfile_summernote('term_privacy', files[i], w, this);
                        w++;
                    }
                },
                onPaste: function (e) {
                    var clipboardData = e.originalEvent.clipboardData;
                    if (clipboardData && clipboardData.items && clipboardData.items.length) {
                        var item = clipboardData.items[0];
                        if (item.kind === 'file' && item.type.indexOf('image/') !== -1) {
                            e.preventDefault();
                        }
                    }
                },
                onImageLinkInsert: function(url) {
                    $img = $('<img>').attr({ src: url })
                    $('#term_privacy').summernote('insertNode', $img[0]);
                }
            }
        });

    });

    $("#frm_form").on("submit", function (){

        if ($('#term_customer').summernote('isEmpty')) {
            jalert("이용약관 내용을 입력해주세요.", '' , $('#term_customer').summernote('focus'));
            return false;
        }

        if ($('#term_privacy').summernote('isEmpty')) {
            jalert("개인정보처리방침 내용을 입력해주세요.", '' , $('#term_privacy').summernote('focus'));
            return false;
        }

    })
</script>
<?php
include "./foot.inc.php";
?>
