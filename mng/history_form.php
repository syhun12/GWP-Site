<?php
$chk_menu = '2';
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

$title = "연혁";

if($_REQUEST['w']==''){ $val_btn_submit = "추가"; $title .= " 추가"; }
else{ $val_btn_submit = "수정"; $title .= " 수정"; }

if($w!=''){
    $upload_directory = '../data/uploads/history/';
    $sql = "select * from history_t where idx = '{$idx}' ";
    $row = $DB->fetch_assoc($sql);
}

$qstr = "sfl=".$sfl;
$qstr .= "&stx=".$stx;
if($nshow){ $qstr .= "&nshow=".$nshow; }
$qstr .= "&pg=".$pg;
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><?= $title ?></h4>

                        <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/history_form_update.php" enctype="multipart/form-data">
                            <input type="hidden" name="w" id="w" value="<?=$w?>" />
                            <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                            <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />

                            <div class="form-group row">
                                <label for="h_year" class="col-sm-2 col-form-label">연도</label>
                                <div class="col-sm-10">
                                    <div>
                                        <select name="h_year" id="h_year" class="form-control form-control-sm" required style="max-width: 120px;">
                                            <option value="">년</option>
                                            <?
                                            $y = Date("Y");
                                            for($a=$y; $a>=2018; $a--){
                                                ?>
                                                <option value="<?= $a ?>" <? if($row['h_year']==$a){echo 'selected';} ?> ><?= $a ?></option>
                                                <?
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="h_month" class="col-sm-2 col-form-label">월</label>
                                <div class="col-sm-10">
                                    <div>
                                        <select name="h_month" id="h_month" class="form-control form-control-sm" required style="max-width: 120px;">
                                            <option value="">월</option>
                                            <?
                                            $m = Date("m");
                                            for($b=1; $b<=12; $b++){
                                                $b_val = $b;
                                                if(strlen($b_val)<2){
                                                    $b_val = "0".$b;
                                                }
                                                ?>
                                                <option value="<?= $b_val ?>" <? if($row['h_month']==$b){echo 'selected';} ?> ><?= $b ?></option>
                                                <?
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <?php $editor_name = 'h_content'; ?>
                            <div class="form-group row">
                                <label for="<?=$editor_name?>" class="col-sm-2 col-form-label">내용</label>
                                <div class="col-sm-10">
                                    <textarea name="<?=$editor_name?>" id="<?=$editor_name?>"><?=$row[$editor_name]?></textarea>
                                    <script>
                                        $(document).ready(function() {
                                            $('#<?=$editor_name?>').summernote({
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
                                                            sendfile_summernote('<?=$editor_name?>', files[i], w, this);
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
                                                        $('#<?=$editor_name?>').summernote('insertNode', $img[0]);
                                                    }
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                            </div>

                            <?php $editor_name = 'h_content_eng'; ?>
                            <div class="form-group row">
                                <label for="<?=$editor_name?>" class="col-sm-2 col-form-label">내용(영문)</label>
                                <div class="col-sm-10">
                                    <textarea name="<?=$editor_name?>" id="<?=$editor_name?>"><?=$row[$editor_name]?></textarea>
                                    <script>
                                        $(document).ready(function() {
                                            $('#<?=$editor_name?>').summernote({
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
                                                            sendfile_summernote('<?=$editor_name?>', files[i], w, this);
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
                                                        $('#<?=$editor_name?>').summernote('insertNode', $img[0]);
                                                    }
                                                }
                                            });
                                        });
                                    </script>
                                </div>
                            </div>

                            <!--<div class="form-group row">
                                <label for="h_img" class="col-sm-2 col-form-label">이미지</label>
                                <div class="">
                                    <input type="file" name="h_img" id="h_img" class="form-control" accept="image/*">
                                    <div class="mt-1 font-14">* 권장 사이즈 : 16:9 비율</div>
                                    <?
                                    if($w!='' && $row['h_img']!=''){
                                        ?>
                                        <div class="mt-3" style="width: 300px;">
                                            <a href="<?= $upload_directory.$row['h_img'] ?>" target="_blank">
                                                <img src="<?= $upload_directory.$row['h_img'] ?>" alt="" class="wd-100">
                                            </a>
                                        </div>
                                        <?
                                    }
                                    ?>
                                </div>
                            </div>-->

                            <p class="p-3 text-center">
                                <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                                <input type="button" value="목록" onclick="location.href='./history_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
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