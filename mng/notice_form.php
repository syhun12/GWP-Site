<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
$chk_menu = '3';
$chk_sub_menu = '1';
$chk_webeditor = 'Y';
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";

$w = $_GET['w'];
$idx = $_GET['idx'];
$sfl = $_GET['sfl'];
$stx = $_GET['stx'];
$nshow = $_GET['nshow'];
$pg = $_GET['pg'];

$title = "공지사항";

if($w==''){ $val_btn_submit = "추가"; $title .= " 추가"; }
else{ $val_btn_submit = "수정"; $title .= " 수정"; }

$sql_top_cnt = "select count(*) as cnt from notice_t where n_top = 'Y' ";
$row_top_cnt = $DB->fetch_assoc($sql_top_cnt);
$top_cnt = $row_top_cnt['cnt'];

$sql = "select * from notice_t where idx = '{$idx}' ";
$row = $DB->fetch_assoc($sql);

$show_members = '';
$arr_mt_id = array();
if($w!=''){
    $sql = "select * from notice_mb_t where n_idx = '{$row['idx']}' ";
    $nmt_list = $DB->select_query($sql);
    if(count($nmt_list)>0){
        $a=0;
        foreach ($nmt_list as $nmt){
            $sqlb = "select mt_comp from member_t where mt_id = '{$nmt['mt_id']}' ";
            $mtb = $DB->fetch_assoc($sqlb);

            $show_members .= $nmt['mt_id'].',';
            $arr_mt_id[$a]['mt_id'] = $nmt['mt_id'];
            $arr_mt_id[$a]['mt_comp'] = $mtb['mt_comp'];

            $a++;
        }
    }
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
					<h4 class="card-title">공지사항</h4>

					<form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/notice_form_update.php" onsubmit="return frm_form_chk(this);" target="hidden_ifrm" enctype="multipart/form-data">
                        <input type="hidden" name="w" id="w" value="<?=$w?>" />
                        <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                        <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />
                        <input type="hidden" name="top_cnt" id="top_cnt" value="<?=$top_cnt?>" />

					<div class="form-group row">
						<label for="nt_title" class="col-sm-2 col-form-label">노출 설정</label>
						<div class="col-sm-10">
                            <div>
                                <input type="hidden" name="show_members" id="show_members" class="form-control form-control-sm" value="<?= $show_members ?>">
                                <select name="n_show_act" id="n_show_act" class="form-control form-control-sm" onchange="chg_show_act(this.value)">
                                    <option value="a" <? if($row['n_show_act']=='a'){echo 'selected';} ?> >전체 회원</option>
                                    <option value="s" <? if($row['n_show_act']=='s'){echo 'selected';} ?> >회원 선택</option>
                                </select>
                            </div>
                            <div id="wrap-stx-mtid">
                                <input type="email" id="stx_mtid" value="" class="form-control form-control-sm" placeholder="아이디 입력" maxlength="50" oninput="keyup_mtid(this.value)" />
                                <div id="result_sch_mtid"></div>
                                <div id="wrap-ele-mbs" class="d-flex mt-1">
                                    <?
                                    if($w!='' && count($arr_mt_id)>0){
                                        for($c=0; $c<count($arr_mt_id); $c++) {
                                            ?>
                                            <div class="ele-mbs">
                                                <div><? echo $arr_mt_id[$c]['mt_id'].' | '.$arr_mt_id[$c]['mt_comp']; ?></div>
                                                <div class="ml-2"><i class="mdi mdi-close cursor_pointer" style="color: #111;" onclick="del_show_mb('<?= $arr_mt_id[$c]['mt_id'] ?>',this)"></i></div>
                                            </div>
                                            <?
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
						</div>
					</div>
                    <script>
                        function chg_show_act(n_show_act){
                            if(n_show_act=='s'){
                                $("#wrap-stx-mtid").show();
                            }else{
                                $("#show_members").val('');
                                $("#stx_mtid").val('');
                                $("#result_sch_mtid").html('');
                                $("#wrap-ele-mbs").html('');
                                $("#wrap-stx-mtid").hide();
                            }

                        }
                        function keyup_mtid(mt_id){
                            if (mt_id.length>0){
                                $.ajax({
                                    type: "POST",
                                    url: hostname + "/get_ajax.php",
                                    data: {
                                        mode:'sch_mt_id_notice',
                                        mt_id:mt_id,
                                    },
                                    cache: false,
                                    success: function(data){
                                        if(data!='n'){
                                            $("#result_sch_mtid").show();
                                            $("#result_sch_mtid").html(data);
                                        }
                                    }
                                });
                            }else{
                                $("#result_sch_mtid").hide();
                            }
                        }

                        function click_mtid(mt_id,mt_comp){
                            let temp_txt = '';
                            let show_members = $("#show_members").val();
                            if(show_members.indexOf(mt_id)<0){
                                temp_txt = '<div class="ele-mbs"><div>' + mt_id + ' | ' + mt_comp + '</div><div class="ml-2"><i class="mdi mdi-close cursor_pointer" style="color: #111;" onclick="del_show_mb(\''+mt_id+'\',this)"></i></div></div>';
                                $("#wrap-ele-mbs").append(temp_txt);
                            }else{
                                show_members = show_members.replaceAll(mt_id+',','');
                            }
                            show_members += mt_id+',';
                            $("#show_members").val(show_members);

                            // 입력한 아이디 삭제
                            $("#stx_mtid").val('');
                            // 검색 아이디 미리보기 비노출
                            $("#result_sch_mtid").hide();
                        }

                        function del_show_mb(mt_id,e){
                            let show_members = $("#show_members").val();
                            show_members = show_members.replaceAll(mt_id+',','');
                            $("#show_members").val(show_members);
                            console.log(e);
                            e.closest('.ele-mbs').remove();

                        }

                        $(function (){
                            const n_show_act = $("#n_show_act").val();
                            if(n_show_act=='s'){
                                $("#wrap-stx-mtid").show();
                            }

                        })
                    </script>

                    <div class="form-group row">
                        <label for="nt_title" class="col-sm-2 col-form-label">제목</label>
                        <div class="col-sm-10">
                            <input type="text" name="n_subject" id="n_subject" value="<?=$row['n_subject']?>" class="form-control form-control-sm" />
                        </div>
                    </div>

                    <?php $editor_name = 'n_content'; ?>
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
                    <div class="form-group row">
                        <label for="n_top" class="col-sm-2 col-form-label">상단 고정</label>
                        <div class="col-sm-2">
                            <select name="n_top" id="n_top" class="form-control form-control-sm">
                                <option value="N" <? if($row['n_top']=='N'){ echo 'selected'; } ?> >N</option>
                                <option value="Y" <? if($row['n_top']=='Y'){ echo 'selected'; } ?> >Y</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="n_use_new" class="col-sm-2 col-form-label">new 표시 기간</label>
                        <div class="col-sm-2">
                            <div>
                                <input type="checkbox" name="n_use_new" id="n_use_new" value="Y" <? if($row['n_use_new']=='Y'){echo 'checked';} ?> >
                                <label for="n_use_new">사용</label>
                            </div>
                            <div id="div_new_period" class="<? if($row['n_use_new']!='Y'){echo 'd-none';} ?>">
                                <input type="text" name="n_new_period1" id="n_new_period1" class="form-control form-control-sm datepicker" value="<?= $row['n_new_period1'] ?>" placeholder="시작시간">
                                <span> ~ </span>
                                <input type="text" name="n_new_period2" id="n_new_period2" class="form-control form-control-sm datepicker" value="<?= $row['n_new_period2'] ?>" placeholder="마감시간">
                            </div>
                        </div>
                    </div>
					<div class="form-group row">
						<label for="n_show" class="col-sm-2 col-form-label">노출여부</label>
						<div class="col-sm-2">
                            <select name="n_show" id="n_show" class="form-control form-control-sm">
                                <option value="Y" <? if($row['n_show']=='Y'){ echo 'selected'; } ?> >Y</option>
                                <option value="N" <? if($row['n_show']=='N'){ echo 'selected'; } ?> >N</option>
                            </select>
						</div>
					</div>

                    <? if($w=='u'){ ?>
                    <div class="form-group row">
                        <label for="n_updatedt" class="col-sm-2 col-form-label">수정 일시</label>
                        <div class="col-sm-2">
                            <?= substr($row['n_updatedt'],0,-3) ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="n_updatedt" class="col-sm-2 col-form-label">등록 일시</label>
                        <div class="col-sm-2">
                            <?= substr($row['n_datetime'],0,-3) ?>
                        </div>
                    </div>
                    <? } ?>

					<p class="p-3 text-center">
                        <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                        <input type="button" value="목록" onclick="location.href='./notice_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
					</p>

					</form>
					<script type="text/javascript">
                        $("#n_use_new").on("click", function (){
                            if($(this).is(":checked")){
                                // 체크가 되었다면
                                $("#div_new_period").removeClass('d-none');
                            }else{
                                $("#n_new_period1").val('');
                                $("#n_new_period2").val('');
                                $("#div_new_period").addClass('d-none');
                            }
                        })

						function frm_form_chk(f) {
                            const n_new_period1 = $("#n_new_period1").val();
                            const n_new_period2 = $("#n_new_period2").val();

							if(f.n_subject.value=="") {
								jalert("제목을 입력해주세요.", '' , f.n_subject.focus());
								return false;
							}
                            if ($('#<?=$editor_name?>').summernote('isEmpty')) {
								jalert("내용을 입력해주세요.", '' , $('#<?=$editor_name?>').summernote('focus'));
								return false;
							}

                            if(f.n_top.value=='Y' && f.top_cnt.value>=10) {
                                jalert("상단 고정 게시물은 최대 10개까지만 등록 가능합니다.", '' , f.n_top.focus());
                                return false;
                            }

                            if($("#n_use_new").is(":checked")){
                                if(!n_new_period1){
                                    alert("시작일을 입력하세요.");
                                    $("#n_new_period1").focus();
                                    return false;
                                }
                                if(!n_new_period2){
                                    alert("종료일을 입력하세요.");
                                    $("#n_new_period2").focus();
                                    return false;
                                }
                            }

							$('#splinner_modal').modal('toggle');

							return true;
						}

                        $(function (){
                            $("#n_new_period1").datepicker({
                                dateFormat: "yy-mm-dd",
                                onSelect: function(selectedDate) {
                                    let startDate = $(this).datepicker("getDate");
                                    if (startDate !== null) {
                                        $("#n_new_period2").datepicker("option", "minDate", startDate);
                                    }
                                }
                            });

                            $("#n_new_period2").datepicker({
                                dateFormat: "yy-mm-dd",
                            });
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