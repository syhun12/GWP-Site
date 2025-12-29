<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
$chk_menu = '1';
$chk_sub_menu = '1';
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$sql = "select * from mainslide_slogan ";
$list_slogan = $DB->select_query($sql);

$_act_txt = " 수정";

$_get_txt = "sel_search=".$_GET['sel_search']."&search_txt=".$_GET['search_txt']."&pg=".$_GET['pg'];
?>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">메인 슬라이드 슬로건</h4>

                        <form method="post" name="frm_form" id="frm_form" action="./mainslide_form_update.php" onsubmit="return frm_form_chk(this);" enctype="multipart/form-data">

                            <div class="wrap-form-mainslogan">
                                <div></div>
                            </div>

                        </form>
                        <script type="text/javascript">
                            <?php if ($row['ft_show']) { ?>$('#ft_show').val('<?=$row['ft_show']?>');<?php } ?>

                            function frm_form_chk(f) {
                                if(f.ft_title.value=="") {
                                    jalert("제목을 입력해주세요.", '' , f.ft_title.focus());
                                    return false;
                                }
                                if ($('#<?=$editor_name?>').summernote('isEmpty')) {
                                    jalert("내용을 입력해주세요.", '' , $('#<?=$editor_name?>').summernote('focus'));
                                    return false;
                                }

                                $('#splinner_modal').modal('toggle');

                                return true;
                            }
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/foot.inc.php";
?>