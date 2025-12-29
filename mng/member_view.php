<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$mode = $_GET['mode'];
if(!$_GET['mode']){ $mode = 1; }
$chk_menu = '1';
$chk_sub_menu = $mode;
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";

$upload_directory = '../data/member/';
$w = $_GET['w'];
$idx = $_GET['idx'];
$sfl = $_GET['sfl'];
$stx = $_GET['stx'];
$pg = $_GET['pg'];

$title = "회원 정보";

if($w==''){ $val_btn_submit = "추가"; $title .= " 추가"; }
else{ $val_btn_submit = "수정"; $title .= " 수정"; }

$mt_level = 1;

$sql = "select * from member_t where idx = '{$idx}' ";
$row = $DB->fetch_assoc($sql);

$qstr = "sfl=".$sfl;
$qstr .= "&stx=".$stx;
$qstr .= "&mode=".$mode;
$qstr .= "&pg=".$pg;

$sql = "select * from brand_t where mt_idx = '{$idx}' order by idx asc ";
$brandt = $DB->select_query($sql);
$cnt_brand = count($brandt);
if(count($brandt)<1){ $cnt_brand = 0; }
if($cnt_brand>0){ $cnt_brand_temp = $cnt_brand - 1; }else{ $cnt_brand_temp = 0; }

?>
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?= $title ?></h4>

                    <form method="post" name="frm_form" id="frm_form" action="<?=CDN_HTTP?>/mng/member_view_update.php" target="hidden_ifrm" enctype="multipart/form-data">
                        <input type="hidden" name="w" id="w" value="<?=$w?>" />
                        <input type="hidden" name="idx" id="idx" value="<?=$idx?>" />
                        <input type="hidden" name="mode" id="mode" value="<?=$mode?>" />
                        <input type="hidden" name="qstr" id="qstr" value="<?=$qstr?>" />
                        <input type="hidden" name="mt_level" id="mt_level" value="<?=$mt_level?>" />

                        <div>
                            <div>
                                <div class="sub_tit_mng mb-3">계정 정보</div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group row align-items-center">
                                            <label for="mt_id" class="col-sm-3 col-form-label">아이디</label>
                                            <div class="col-sm-9">
                                                <input type="email" name="mt_id" id="mt_id" value="<?=$row['mt_id']?>" class="form-control form-control-sm" oninput="validEmail(this.value)" <? if($w=='u'){ ?>disabled<? } ?> />
                                                <small id="mt_id_help" class="form-text text-muted"></small>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label for="mt_pwd" class="col-sm-3 col-form-label">비밀번호<? if($w==""){echo ' <b class="text-danger">*</b>';}else{echo ' 변경';} ?></label>
                                            <div class="col-sm-9">
                                                <input type="password" name="mt_pwd" id="mt_pwd" value="" class="form-control form-control-sm" autocomplete="off" minlength="4" oninput="chk_spacebar(this)" />
                                                <small id="mt_pwd_help" class="form-text text-muted">* 비밀번호 변경 시, 비밀번호 확인까지 입력바랍니다.</small>
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label for="mt_pwd_re" class="col-sm-3 col-form-label">비밀번호 확인</label>
                                            <div class="col-sm-9">
                                                <input type="password" name="mt_pwd_re" id="mt_pwd_re" value="" class="form-control form-control-sm" autocomplete="off" minlength="4" oninput="pwd_chk(this.value)" />
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label for="mt_name" class="col-sm-3 col-form-label">담당자명</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="mt_name" id="mt_name" value="<?=$row['mt_name']?>" class="form-control form-control-sm" maxlength="30" oninput="chk_spacebar(this)" />
                                            </div>
                                        </div>
                                        <? if($w=='u'){ ?>
                                            <div class="form-group row align-items-center">
                                                <input type="hidden" name="mt_stat" id="mt_stat" value="<?=$row['mt_stat']?>" class="form-control form-control-sm" />
                                                <label for="mt_stat" class="col-sm-3 col-form-label">상태</label>
                                                <div class="col-sm-9">

                                                    <? if($row['mt_stat']==1){ ?>
                                                    <div>
                                                        <div class="d-flex">
                                                            <div class="d-table">
                                                                <div class="table-cell">탈퇴</div>
                                                                <div class="table-cell"><input type="button" value="탈퇴해지" class="btn btn-sm btn-info ml-3" onclick="chg_mbstat('<?= $row['idx'] ?>',3)"></div>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3">
                                                            <textarea class="form-control form-control-sm" rows="3" name="mt_retire_reason" id="mt_retire_reason" placeholder="탈퇴 사유"><?=$row['mt_retire_reason']?></textarea>
                                                        </div>

                                                        <? if($row['mt_retiredt']){ ?>
                                                        <div class="mt-3">
                                                            (<?= substr($row['mt_retiredt'],0,-3) ?> 탈퇴)
                                                        </div>
                                                        <? } ?>
                                                    </div>
                                                    <? }else if($row['mt_stat']==2){ ?>
                                                    <div>
                                                        <div class="d-flex">
                                                            <div class="d-table">
                                                                <select name="mt_approval" id="mt_approval" class="form-control form-control-sm">
                                                                    <option value="">승인대기</option>
                                                                    <option value="N">거절</option>
                                                                    <option value="Y">승인</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                        <script>
                                                            $("#mt_approval").on("change",function (){
                                                                if($(this).val()=='N'){
                                                                    if(confirm("승인 거절 시, 해당 회원의 정보가 모두 삭제됩니다. 승인 거절하시겠습니까?")){

                                                                    }else{
                                                                        $(this).val('');
                                                                    }
                                                                }
                                                            })
                                                        </script>
                                                    <? }else if($row['mt_stat']==3){
                                                        ?>
                                                        <div>
                                                            <div class="d-flex">
                                                                <div class="d-table">
                                                                    <div class="table-cell">승인</div>
                                                                    <div class="table-cell"><input type="button" value="탈퇴" class="btn btn-sm btn-info ml-3" onclick="chg_mbstat('<?= $row['idx'] ?>',1)"></div>
                                                                </div>
                                                            </div>
                                                            <? if($row['mt_approvaldt']){ ?>
                                                                <div class="mt-3">
                                                                    (<?= substr($row['mt_approvaldt'],0,-3) ?> 승인)
                                                                </div>
                                                            <? } ?>
                                                        </div>
                                                        <?
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        <? } ?>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div>
                                <div class="sub_tit_mng mb-3">회사 정보</div>
                                <div class="row">
                                    <div class="col-sm-6">

                                        <div class="form-group row align-items-center">
                                            <label for="mt_comp" class="col-sm-3 col-form-label">회사명</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="mt_comp" id="mt_comp" value="<?=$row['mt_comp']?>" class="form-control form-control-sm" />
                                            </div>
                                        </div>

                                        <div class="form-group row align-items-center">
                                            <label for="mt_bossname" class="col-sm-3 col-form-label">대표자명</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="mt_bossname" id="mt_bossname" value="<?=$row['mt_bossname']?>" class="form-control form-control-sm" maxlength="10" oninput="chk_spacebar(this)" />
                                            </div>
                                        </div>

                                        <div class="form-group row align-items-center">
                                            <label for="mt_tel" class="col-sm-3 col-form-label">전화번호</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="mt_tel" id="mt_tel" value="<?=$row['mt_tel']?>" class="form-control form-control-sm" placeholder=" '-' 없이 입력하세요." maxlength="11" oninput="telinput(this.value)" />
                                            </div>
                                        </div>

                                        <div class="form-group row align-items-center">
                                            <label for="mt_addr1" class="col-sm-3 col-form-label">주소</label>
                                            <div class="col-sm-9">
                                                <div class="d-flex">
                                                    <input type="text" name="mt_zip" id="mt_zip" class="form-control form-control-sm" value="<?=$row['mt_zip']?>" placeholder="우편번호" style="width:140px;">
                                                    <input type="button" class="btn btn-sm btn-info ml-3" onclick="sample2_execDaumPostcode()" value="우편번호 찾기">
                                                </div>
                                                <input type="text" name="mt_addr1" id="mt_addr1" value="<?=$row['mt_addr1']?>" class="form-control form-control-sm" placeholder="기본 주소" maxlength="100" />
                                                <input type="text" name="mt_addr2" id="mt_addr2" value="<?=$row['mt_addr2']?>" class="form-control form-control-sm" placeholder="상세 주소" maxlength="100" />
                                            </div>
                                        </div>

                                        <div class="form-group row align-items-center">
                                            <label for="mt_businum" class="col-sm-3 col-form-label">사업자번호</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="mt_businum" id="mt_businum" value="<?=$row['mt_businum']?>" class="form-control form-control-sm" placeholder="사업자 번호" maxlength="20" oninput="chk_spacebar(this)" />
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center">
                                            <label for="mt_business_img" class="col-sm-3 col-form-label">사업자 등록증</label>
                                            <div class="col-sm-9">
                                                <input type="file" name="mt_business_img" id="mt_business_img" class="form-control form-control-sm" />
                                                <small class="form-text text-muted">* 최대 2MB 용량의 jpg, png 파일을 선택해주세요.</small>
                                                <? if($row['mt_business_img']){ ?>
                                                <div>
                                                    <img src="<?= $upload_directory.$row['mt_business_img'] ?>" alt="<?= $row['mt_business_img_origin'] ?>" style="width:50%;" />
                                                </div>
                                                <? } ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="wrap_brand">
                                <input type="hidden" name="cnt_brand" id="cnt_brand" value="<?= $cnt_brand_temp ?>">
                                <div class="d-flex">
                                    <div class="sub_tit_mng d-table"><div class="table-cell">브랜드 정보</div></div>
                                    <div class="d-table" style="margin-left: 6px;">
                                        <div class="table-cell">
                                            <span class="mdi mdi-plus-circle cursor_pointer" onclick="addbrand()" style="font-size: 20px; color: #9a47dc;"></span>
                                        </div>
                                    </div>
                                </div>
                                <?
                                if($cnt_brand > 0){
                                    $num = 0;
                                    foreach ($brandt as $bt){
                                        $num2 = 0;

                                        $sqlb = "select * from branch_t where brand_idx = '{$bt['idx']}' ";
                                        $brt_list = $DB->select_query($sqlb);
                                        $cnt_branch = count($brt_list);
                                        if($cnt_branch>0){ $cnt_branch_temp = $cnt_branch - 1; }else{ $cnt_branch_temp = 0; }
                                        ?>
                                        <div class="row ele_brand">
                                            <div class="col-sm-6">
                                                <div>
                                                    <input type="hidden" id="brand_idx<?=$num?>" name="brand_idx[<?=$num?>]" value="<?=$bt['idx']?>">
                                                    <div class="form-group row align-items-center">
                                                        <label for="mt_brand<?=$num?>" class="col-sm-3 col-form-label">브랜드명</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="mt_brand[<?=$num?>]" id="mt_brand<?=$num?>" value="<?=$bt['mt_brand']?>" class="form-control form-control-sm" maxlength="100" />
                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <label for="mt_devices<?=$num?>" class="col-sm-3 col-form-label">출고 및 설치된 기종</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="mt_devices[<?=$num?>]" id="mt_devices<?=$num?>" value="<?=$bt['mt_devices']?>" class="form-control form-control-sm" placeholder="콤마(,)로 구분" />
                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <label for="mt_device_img<?=$num?>" class="col-sm-3 col-form-label">기종 이미지</label>
                                                        <div class="col-sm-9">
                                                            <input type="file" name="mt_device_img[<?=$num?>]" id="mt_device_img<?=$num?>" class="form-control form-control-sm" accept="image/*" />
                                                            <? if($bt['mt_device_img']){ ?>
                                                            <div class="wrap_img_mt_device">
                                                                <a href="<?= $upload_directory.$bt['mt_device_img'] ?>" target="_blank">
                                                                    <img src="<?= $upload_directory.$bt['mt_device_img'] ?>" alt="" class="img_mt_device">
                                                                </a>
                                                                <div style="color: red; margin-top: 10px;" >
                                                                    <button type="button" class="btn btn-sm btn-warning d-inline-block" onclick="del_brand_img('<?= $bt['idx'] ?>',1)">
                                                                        <span style="font-size: 14px;">이미지 삭제</span> <span class="mdi mdi-delete" style="font-size: 16px;"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <? } ?>

                                                            <input type="file" name="mt_device_img2[<?=$num?>]" id="mt_device_img2<?=$num?>" class="form-control form-control-sm" accept="image/*" />
                                                            <? if($bt['mt_device_img2']){ ?>
                                                            <div class="wrap_img_mt_device">
                                                                <a href="<?= $upload_directory.$bt['mt_device_img2'] ?>" target="_blank">
                                                                    <img src="<?= $upload_directory.$bt['mt_device_img2'] ?>" alt="" class="img_mt_device">
                                                                </a>
                                                                <div style="color: red; margin-top: 10px;" >
                                                                    <button type="button" class="btn btn-sm btn-warning d-inline-block" onclick="del_brand_img('<?= $bt['idx'] ?>',2)">
                                                                        <span style="font-size: 14px;">이미지 삭제</span> <span class="mdi mdi-delete" style="font-size: 16px;"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <? } ?>

                                                            <input type="file" name="mt_device_img3[<?=$num?>]" id="mt_device_img3<?=$num?>" class="form-control form-control-sm" accept="image/*" />
                                                            <? if($bt['mt_device_img3']){ ?>
                                                            <div class="wrap_img_mt_device">
                                                                <a href="<?= $upload_directory.$bt['mt_device_img3'] ?>" target="_blank">
                                                                    <img src="<?= $upload_directory.$bt['mt_device_img3'] ?>" alt="" class="img_mt_device">
                                                                </a>
                                                                <div style="color: red; margin-top: 10px;" >
                                                                    <button type="button" class="btn btn-sm btn-warning d-inline-block" onclick="del_brand_img('<?= $bt['idx'] ?>',3)">
                                                                        <span style="font-size: 14px;">이미지 삭제</span> <span class="mdi mdi-delete" style="font-size: 16px;"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <? } ?>

                                                            <input type="file" name="mt_device_img4[<?=$num?>]" id="mt_device_img4<?=$num?>" class="form-control form-control-sm" accept="image/*" />
                                                            <? if($bt['mt_device_img4']){ ?>
                                                            <div class="wrap_img_mt_device">
                                                                <a href="<?= $upload_directory.$bt['mt_device_img4'] ?>" target="_blank">
                                                                    <img src="<?= $upload_directory.$bt['mt_device_img4'] ?>" alt="" class="img_mt_device">
                                                                </a>
                                                                <div style="color: red; margin-top: 10px;" >
                                                                    <button type="button" class="btn btn-sm btn-warning d-inline-block" onclick="del_brand_img('<?= $bt['idx'] ?>',4)">
                                                                        <span style="font-size: 14px;">이미지 삭제</span> <span class="mdi mdi-delete" style="font-size: 16px;"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <? } ?>

                                                            <input type="file" name="mt_device_img5[<?=$num?>]" id="mt_device_img5<?=$num?>" class="form-control form-control-sm" accept="image/*" />
                                                            <? if($bt['mt_device_img5']){ ?>
                                                            <div class="wrap_img_mt_device">
                                                                <a href="<?= $upload_directory.$bt['mt_device_img5'] ?>" target="_blank">
                                                                    <img src="<?= $upload_directory.$bt['mt_device_img5'] ?>" alt="" class="img_mt_device">
                                                                </a>
                                                                <div style="color: red; margin-top: 10px;" >
                                                                    <button type="button" class="btn btn-sm btn-warning d-inline-block" onclick="del_brand_img('<?= $bt['idx'] ?>',5)">
                                                                        <span style="font-size: 14px;">이미지 삭제</span> <span class="mdi mdi-delete" style="font-size: 16px;"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <? } ?>

                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <div class="d-flex">
                                                            <div class="d-table"><div class="table-cell" style="font-size: 14px;">지점 등록</div></div>
                                                            <div class="d-table" style="margin-left: 6px;">
                                                                <div class="table-cell">
                                                                    <span class="mdi mdi-plus-circle cursor_pointer" onclick="addbranch('<?=$num?>')" style="font-size: 20px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="d-table">
                                                                <div class="table-cell">
                                                                    <label for="branch_excel<?=$num?>" class="mb-0">
                                                                        <div type="button" class="ml-2 btn btn-sm btn-excel-upload">Excel Upload</div>
                                                                    </label>

                                                                    <a href="<?= CDN_HTTP ?>/addvranch_excel_sample.xlsx" download="지점명 등록 엑셀 양식.xlsx" class="ml-1 btn btn-sm btn-excel-sample">Excel sample</a>

                                                                    <input type="file" name="branch_excel[]" id="branch_excel<?=$num?>" class="branch_excel d-none">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ele_branch">
                                                            <input type="hidden" id="cnt_branch<?=$num?>" value="<?= $cnt_branch_temp ?>" placeholder="cnt_branch">
                                                            <table id="tb-branch<?=$num?>" cellpadding="0" cellspacing="0" class="wd-100 tb-branch">
                                                                <tr>
                                                                    <th style="width: 160px;">지점명</th>
                                                                    <th>방 번호</th>
                                                                    <th style="width: 60px;"></th>
                                                                </tr>
                                                                <? if(count($brt_list)>0){ ?>
                                                                    <?
                                                                    foreach ($brt_list as $brt){
                                                                        ?>
                                                                        <tr class="tr_ele_branch">
                                                                            <td>
                                                                                <input type="hidden" name="branch_idx[<?=$num?>][<?=$num2?>]" id="branch_idx<?=$num?><?=$num2?>" value="<?=$brt['idx']?>">
                                                                                <input type="text" name="branch_name[<?=$num?>][<?=$num2?>]" id="branch_name<?=$num?><?=$num2?>" class="form-control form-control-sm" value="<?=$brt['branch_name']?>" maxlength="100">
                                                                            </td>
                                                                            <td><input type="text" name="room_num[<?=$num?>][<?=$num2?>]" id="room_num<?=$num?><?=$num2?>" class="form-control form-control-sm" value="<?=$brt['room_num']?>" placeholder="','를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>
                                                                            <td>
                                                                                <div class="text-center">
                                                                                    <span class="mdi mdi-minus-circle cursor_pointer" id="btn-del-branch<?=$num?><?=$num2?>" onclick="del_branch(this)" style="font-size: 30px; color: red;"></span>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <?
                                                                        $num2++;
                                                                    }
                                                                    ?>
                                                                <? }else{ ?>
                                                                    <tr class="tr_ele_branch">
                                                                        <td>
                                                                            <input type="hidden" name="branch_idx[<?=$num?>][0]" id="branch_idx<?=$num?>0" value="">
                                                                            <input type="text" name="branch_name[<?=$num?>][0]" id="branch_name<?=$num?>0" class="form-control form-control-sm" maxlength="100">
                                                                        </td>
                                                                        <td><input type="text" name="room_num[<?=$num?>][0]" id="room_num<?=$num?>0" class="form-control form-control-sm" placeholder="','를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>
                                                                        <td>
                                                                            <div class="text-center">
                                                                                <span class="mdi mdi-minus-circle cursor_pointer" id="btn-del-branch<?=$num?>0" onclick="del_branch(this)" style="font-size: 30px; color: red;"></span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                <? } ?>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row align-items-center">
                                                        <input type="button" class="btn btn-sm btn-danger" id="btn-del-brand<?=$num?>" value="브랜드 삭제" onclick="del_brand(this)">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?
                                        $num++;
                                    }
                                }else{
                                    ?>
                                    <div class="row ele_brand">
                                        <div class="col-sm-6">
                                            <div>
                                                <input type="hidden" name="brand_idx[0]">
                                                <div class="form-group row align-items-center">
                                                    <label for="mt_brand0" class="col-sm-3 col-form-label">브랜드명</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="mt_brand[0]" id="mt_brand0" class="form-control form-control-sm" maxlength="100" />
                                                    </div>
                                                </div>

                                                <div class="form-group row align-items-center">
                                                    <label for="mt_devices0" class="col-sm-3 col-form-label">출고 및 설치된 기종</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="mt_devices[0]" id="mt_devices0" class="form-control form-control-sm" placeholder="콤마(,)로 구분" />
                                                    </div>
                                                </div>

                                                <div class="form-group row align-items-center">
                                                    <label for="mt_device_img0" class="col-sm-3 col-form-label">기종 이미지</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" name="mt_device_img[0]" id="mt_device_img0" class="form-control form-control-sm" accept="image/*" />
                                                        <input type="file" name="mt_device_img2[0]" id="mt_device_img2" class="form-control form-control-sm" accept="image/*" />
                                                        <input type="file" name="mt_device_img3[0]" id="mt_device_img3" class="form-control form-control-sm" accept="image/*" />
                                                        <input type="file" name="mt_device_img4[0]" id="mt_device_img4" class="form-control form-control-sm" accept="image/*" />
                                                        <input type="file" name="mt_device_img5[0]" id="mt_device_img5" class="form-control form-control-sm" accept="image/*" />
                                                    </div>
                                                </div>

                                                <div class="form-group row align-items-center">
                                                    <div class="d-flex">
                                                        <div class="d-table"><div class="table-cell" style="font-size: 14px;">지점 등록</div></div>
                                                        <div class="d-table" style="margin-left: 6px;">
                                                            <div class="table-cell">
                                                                <span class="mdi mdi-plus-circle cursor_pointer" onclick="addbranch('0')" style="font-size: 20px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ele_branch">
                                                        <input type="hidden" id="cnt_branch0" value="" placeholder="cnt_branch">
                                                        <table id="tb-branch0" cellpadding="0" cellspacing="0" class="wd-100 tb-branch">
                                                            <tr>
                                                                <th style="width: 160px;">지점명</th>
                                                                <th>방 번호</th>
                                                                <th style="width: 60px;"></th>
                                                            </tr>
                                                            <tr class="tr_ele_branch">
                                                                <td>
                                                                    <input type="hidden" name="branch_idx[0][0]" id="branch_idx00" value="">
                                                                    <input type="text" name="branch_name[0][0]" id="branch_name00" class="form-control form-control-sm" maxlength="100">
                                                                </td>
                                                                <td><input type="text" name="room_num[0][0]" id="room_num00" class="form-control form-control-sm" placeholder="','를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>
                                                                <td></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <?
                                }
                                ?>
                            </div>

                        </div>

                        <p class="p-3 mt-3 text-center">
                            <input type="submit" value="<?= $val_btn_submit ?>" class="btn btn-info" />
                            <input type="button" value="목록" onclick="location.href='./member_list.php?<?=$qstr?>'" class="btn btn-outline-secondary mx-2" />
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="layer" style="display:none;position:fixed;overflow:hidden;z-index:1;-webkit-overflow-scrolling:touch;">
    <img src="//t1.daumcdn.net/postcode/resource/images/close.png" id="btnCloseLayer" style="cursor:pointer;position:absolute;right:-3px;top:-3px;z-index:1" onclick="closeDaumPostcode()" alt="닫기 버튼">
</div>
<script>
    // 우편번호 찾기 화면을 넣을 element
    var element_layer = document.getElementById('layer');

    function closeDaumPostcode() {
        // iframe을 넣은 element를 안보이게 한다.
        element_layer.style.display = 'none';
    }

    function sample2_execDaumPostcode() {
        new daum.Postcode({
            oncomplete: function(data) {
                // 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 각 주소의 노출 규칙에 따라 주소를 조합한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var addr = ''; // 주소 변수
                var extraAddr = ''; // 참고항목 변수

                //사용자가 선택한 주소 타입에 따라 해당 주소 값을 가져온다.
                if (data.userSelectedType === 'R') { // 사용자가 도로명 주소를 선택했을 경우
                    addr = data.roadAddress;
                } else { // 사용자가 지번 주소를 선택했을 경우(J)
                    addr = data.jibunAddress;
                }

                // 우편번호와 주소 정보를 해당 필드에 넣는다.
                document.getElementById('mt_zip').value = data.zonecode;
                document.getElementById("mt_addr1").value = addr;
                // 커서를 상세주소 필드로 이동한다.
                document.getElementById("mt_addr2").focus();

                // iframe을 넣은 element를 안보이게 한다.
                // (autoClose:false 기능을 이용한다면, 아래 코드를 제거해야 화면에서 사라지지 않는다.)
                element_layer.style.display = 'none';
            },
            width : '100%',
            height : '100%',
            maxSuggestItems : 5
        }).embed(element_layer);

        // iframe을 넣은 element를 보이게 한다.
        element_layer.style.display = 'block';

        // iframe을 넣은 element의 위치를 화면의 가운데로 이동시킨다.
        initLayerPosition();
    }

    // 브라우저의 크기 변경에 따라 레이어를 가운데로 이동시키고자 하실때에는
    // resize이벤트나, orientationchange이벤트를 이용하여 값이 변경될때마다 아래 함수를 실행 시켜 주시거나,
    // 직접 element_layer의 top,left값을 수정해 주시면 됩니다.
    function initLayerPosition(){
        var width = 300; //우편번호서비스가 들어갈 element의 width
        var height = 400; //우편번호서비스가 들어갈 element의 height
        var borderWidth = 5; //샘플에서 사용하는 border의 두께

        // 위에서 선언한 값들을 실제 element에 넣는다.
        element_layer.style.width = width + 'px';
        element_layer.style.height = height + 'px';
        element_layer.style.border = borderWidth + 'px solid';
        // 실행되는 순간의 화면 너비와 높이 값을 가져와서 중앙에 뜰 수 있도록 위치를 계산한다.
        element_layer.style.left = (((window.innerWidth || document.documentElement.clientWidth) - width)/2 - borderWidth) + 'px';
        element_layer.style.top = (((window.innerHeight || document.documentElement.clientHeight) - height)/2 - borderWidth) + 'px';
    }
</script>

<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
<script>
    $(".branch_excel").on("input", function (){
        const strid = $(this).attr("id");
        const stridnum = strid.replaceAll("branch_excel","");
        const num1 = parseInt(stridnum);

        const cnt_branch = $("#cnt_branch"+num1).val();
        let num2 = parseInt(cnt_branch)+1;

        const fileInput = document.getElementById("branch_excel"+num1);
        let reader = new FileReader();

        reader.onload = function(e) {
            let data = new Uint8Array(e.target.result);
            let workbook = XLSX.read(data, { type: "array" });

            // Process the Excel data
            let worksheet = workbook.Sheets[workbook.SheetNames[0]];
            let jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1 });

            // Process jsonData as per your requirements
            console.log(jsonData.length);
            if(jsonData.length>1){
                // 항목명 행 외 다른 행들의 값이 있다면
                for(let a=1; a<jsonData.length; a++){
                    const txt1 = jsonData[a][0];
                    const txt2 = jsonData[a][1];

                    let txthtml = '';

                    txthtml += '<tr class="tr_ele_branch">';
                    txthtml += '<td>';
                    txthtml += '<input type="hidden" name="branch_idx['+num1.toString()+']['+num2+']" id="branch_idx'+num1.toString()+num2+'" value="">';
                    txthtml += '<input type="text" name="branch_name['+num1.toString()+']['+num2+']" id="branch_name'+num1.toString()+num2+'" class="form-control form-control-sm" value="'+txt1+'" maxlength="100">';
                    txthtml += '</td>';
                    txthtml += '<td><input type="text" name="room_num['+num1.toString()+']['+num2+']" id="room_num'+num1.toString()+num2+'" class="form-control form-control-sm" value="'+txt2+'" placeholder="\',\'를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>';
                    txthtml += '<td>';
                    txthtml += '<div class="text-center">';
                    txthtml += '<span class="mdi mdi-minus-circle cursor_pointer" id="btn-del-branch'+num1.toString()+num2+'" onclick="del_branch(this)" style="font-size: 30px; color: red;"></span>';
                    txthtml += '</div>';
                    txthtml += '</td>';
                    txthtml += '</tr>';

                    $("#tb-branch"+num1.toString()).append(txthtml);
                    $("#cnt_branch"+num1).val(num2);

                    num2++;
                }
            }
        };

        reader.readAsArrayBuffer(fileInput.files[0]);
    })

    function chg_mbstat(idx,mt_stat){
        let txt_confirm = "";
        if(mt_stat==1){
            txt_confirm = "보고계신 회원을 탈퇴 처리하시겠습니까?";
        }else if(mt_stat==3){
            txt_confirm = "보고계신 회원의 탈퇴를 해제하시겠습니까? 해제 시, 승인 상태로 변경됩니다.";
        }

        if(confirm(txt_confirm)){
            $.ajax({
                type: "POST",
                url: hostname + "/get_ajax.php",
                data: {
                    mode:'chg_mbstat',
                    idx:idx,
                    mt_stat:mt_stat,
                },
                cache: false,
                success: function(data){
                    console.log(data);
                    location.reload();
                }
            });
        }
    }

    function addbranch(num1){
        let cnt_branch = $("#cnt_branch"+num1).val();
        if(!cnt_branch){ cnt_branch = 0; }
        let num2 = parseInt(cnt_branch)+1;
        let txthtml = '';

        txthtml += '<tr class="tr_ele_branch">';
        txthtml += '<td>';
        txthtml += '<input type="hidden" name="branch_idx['+num1.toString()+']['+num2+']" id="branch_idx'+num1.toString()+num2+'" value="">';
        txthtml += '<input type="text" name="branch_name['+num1.toString()+']['+num2+']" id="branch_name'+num1.toString()+num2+'" class="form-control form-control-sm" maxlength="100">';
        txthtml += '</td>';
        txthtml += '<td><input type="text" name="room_num['+num1.toString()+']['+num2+']" id="room_num'+num1.toString()+num2+'" class="form-control form-control-sm" placeholder="\',\'를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>';
        txthtml += '<td>';
        txthtml += '<div class="text-center">';
        txthtml += '<span class="mdi mdi-minus-circle cursor_pointer" id="btn-del-branch'+num1.toString()+num2+'" onclick="del_branch(this)" style="font-size: 30px; color: red;"></span>';
        txthtml += '</div>';
        txthtml += '</td>';
        txthtml += '</tr>';

        $("#tb-branch"+num1.toString()).append(txthtml);
        $("#cnt_branch"+num1).val(num2);
        $("#branch_name"+num1.toString()+num2.toString()).focus();
    }

    function del_branch(e){
        // 지점 삭제
        let cnt_branch = $("#cnt_branch").val();
        cnt_branch -= 1;
        if(cnt_branch<0){ cnt_branch = 0; }

        const cntnum = e.id.replaceAll("btn-del-branch","");
        const branch_idx = $("#branch_idx"+cntnum).val();
        if(branch_idx) {
            // 저장된 데이터가 들어있는 양식의 경우
            if(confirm("저장된 지점 정보를 삭제하시겠습니까?")){
                $.ajax({
                    type: "POST",
                    url: hostname + "/get_ajax.php",
                    data: {
                        mode:'del_branch',
                        idx:branch_idx,
                    },
                    cache: false,
                    success: function(data){
                        e.closest('.tr_ele_branch').remove();
                        $("#cnt_branch").val(cnt_branch);
                    }
                });
            }

        }else{
            e.closest('.tr_ele_branch').remove();
            $("#cnt_branch").val(cnt_branch);
        }
    }

    function del_brand_img(idx, numa){
        // 기종 이미지 삭제
        if(confirm("기종 이미지를 삭제하시겠습니까?")){
            $.ajax({
                type: "POST",
                url: hostname + "/get_ajax.php",
                data: {
                    mode:'del_brand_img',
                    idx:idx,
                    numa:numa,
                },
                cache: false,
                success: function(data){
                    location.reload();
                }
            });
        }
    }

    function del_brand(e){
        // 브랜드 정보 삭제
        let cnt_brand = $("#cnt_brand").val();
        cnt_brand -= 1;
        if(cnt_brand<0){ cnt_brand = 0; }

        const cntnum = e.id.replaceAll("btn-del-brand","");
        const brand_idx = $("#brand_idx"+cntnum).val();
        if(brand_idx) {
            // 저장된 데이터가 들어있는 양식의 경우
            if(confirm("저장된 브랜드 정보를 삭제하시겠습니까?")){
                $.ajax({
                    type: "POST",
                    url: hostname + "/get_ajax.php",
                    data: {
                        mode:'del_brand',
                        idx:brand_idx,
                    },
                    cache: false,
                    success: function(data){
                        e.closest('.ele_brand').remove();
                        $("#cnt_brand").val(cnt_brand);
                    }
                });
            }

        }else{
            e.closest('.ele_brand').remove();
            $("#cnt_brand").val(cnt_brand);
        }
    }

    function addbrand(){
        let cnt_brand = $("#cnt_brand").val();
        let cnt_num = 0;
        cnt_num = parseInt(cnt_brand)+1;
        // console.log("cnt_brand : "+cnt_brand);
        // console.log("cnt_num : "+cnt_num);

        let txthtml = '<div class="row ele_brand">';
            txthtml += '<div class="col-sm-6">';
                txthtml += '<div>';
                    txthtml += '<input type="hidden" id="brand_idx'+cnt_num+'" name="brand_idx['+cnt_num+']" value="">';
                    txthtml += '<div class="form-group row align-items-center">';
                        txthtml += '<label for="mt_brand'+cnt_num+'" class="col-sm-3 col-form-label">브랜드명</label>';
                        txthtml += '<div class="col-sm-9">';
                            txthtml += '<input type="text" name="mt_brand['+cnt_num+']" id="mt_brand'+cnt_num+'" value="" class="form-control form-control-sm" maxlength="100" />';
                        txthtml += '</div>';
                    txthtml += '</div>';
                    txthtml += '<div class="form-group row align-items-center">';
                        txthtml += '<label for="mt_devices'+cnt_num+'" class="col-sm-3 col-form-label">출고 및 설치된 기종</label>';
                        txthtml += '<div class="col-sm-9">';
                            txthtml += '<input type="text" name="mt_devices['+cnt_num+']" id="mt_devices'+cnt_num+'" value="" class="form-control form-control-sm" placeholder="콤마(,)로 구분" />';
                        txthtml += '</div>';
                    txthtml += '</div>';
                    txthtml += '<div class="form-group row align-items-center">';
                        txthtml += '<label for="mt_device_img'+cnt_num+'" class="col-sm-3 col-form-label">기종 이미지</label>';
                        txthtml += '<div class="col-sm-9">';
                            txthtml += '<input type="file" name="mt_device_img['+cnt_num+']" id="mt_device_img'+cnt_num+'" class="form-control form-control-sm" accept="image/*" />';
                            txthtml += '<input type="file" name="mt_device_img2['+cnt_num+']" id="mt_device_img2'+cnt_num+'" class="form-control form-control-sm" accept="image/*" />';
                            txthtml += '<input type="file" name="mt_device_img3['+cnt_num+']" id="mt_device_img3'+cnt_num+'" class="form-control form-control-sm" accept="image/*" />';
                            txthtml += '<input type="file" name="mt_device_img4['+cnt_num+']" id="mt_device_img4'+cnt_num+'" class="form-control form-control-sm" accept="image/*" />';
                            txthtml += '<input type="file" name="mt_device_img5['+cnt_num+']" id="mt_device_img5'+cnt_num+'" class="form-control form-control-sm" accept="image/*" />';
                        txthtml += '</div>';
                    txthtml += '</div>';

                    txthtml += '<div class="form-group row align-items-center">';
                        txthtml += '<div class="d-flex">';
                            txthtml += '<div class="d-table"><div class="table-cell" style="font-size: 14px;">지점 등록</div></div>';
                            txthtml += '<div class="d-table" style="margin-left: 6px;">';
                                txthtml += '<div class="table-cell">';
                                    txthtml += '<span class="mdi mdi-plus-circle cursor_pointer" onclick="addbranch(\''+cnt_num+'\')" style="font-size: 20px;"></span>';
                                txthtml += '</div>';
                            txthtml += '</div>';
                        txthtml += '</div>';
                        txthtml += '<div class="ele_branch">';
                            txthtml += '<input type="hidden" id="cnt_branch'+cnt_num+'" value="" placeholder="cnt_branch">';
                            txthtml += '<table id="tb-branch'+cnt_num+'" cellpadding="0" cellspacing="0" class="wd-100 tb-branch">';
                                txthtml += '<tr>';
                                    txthtml += '<th style="width: 160px;">지점명</th>';
                                    txthtml += '<th>방 번호</th>';
                                    txthtml += '<th style="width: 60px;"></th>';
                                txthtml += '</tr>';
                                txthtml += '<tr class="tr_ele_branch">';
                                    txthtml += '<td>';
                                        txthtml += '<input type="hidden" name="branch_idx['+cnt_num+'][0]" id="branch_idx'+cnt_num+'0" value="">';
                                        txthtml += '<input type="text" name="branch_name['+cnt_num+'][0]" id="branch_name'+cnt_num+'0" class="form-control form-control-sm" maxlength="100">';
                                    txthtml += '</td>';
                                    txthtml += '<td><input type="text" name="room_num['+cnt_num+'][0]" id="room_num'+cnt_num+'0" class="form-control form-control-sm" placeholder="\',\'를 이용하여 방 번호 리스트를 작성할 수 있습니다."></td>';
                                    txthtml += '<td></td>';
                                txthtml += '</tr>';
                            txthtml += '</table>';
                        txthtml += '</div>';
                    txthtml += '</div>';

                    txthtml += '<div class="form-group row align-items-center">';
                        txthtml += '<input type="button" class="btn btn-sm btn-danger" id="btn-del-brand'+cnt_num+'" value="브랜드 삭제" onclick="del_brand(this)">';
                    txthtml += '</div>';
                txthtml += '</div>';
            txthtml += '</div>';
        txthtml += '</div>';

        $(".wrap_brand").append(txthtml);
        $("#cnt_brand").val(cnt_num);
        $("#mt_brand"+cnt_num).focus();
    }

    function telinput(mt_tel){
        const regex = /^\d+$/;
        if (!regex.test(mt_tel)) {
            mt_tel = mt_tel.replace(/\D/g, '');
        }
        $("#mt_tel").val(mt_tel);
    }

    function pwd_chk(mt_pwd_re){
        const mt_pwd = $("#mt_pwd").val();

        let txtval = mt_pwd_re.replaceAll(' ','');
        $("#mt_pwd_re").val(txtval);

        if(mt_pwd != txtval){
            $("#mt_pwd_help").addClass('color-red');
            $("#mt_pwd_help").html('* 입력하신 비밀번호가 다릅니다.');
        }else{
            $("#mt_pwd_help").removeClass('color-red');
            $("#mt_pwd_help").html('* 비밀번호 변경 시, 비밀번호 확인까지 입력바랍니다.');
        }
    }

    function validEmail(obj){
        if(!obj){
            $("#mt_id_help").hide();
        }else{
            if(validEmailCheck(obj)==false){
                $("#mt_id_help").html('* 이메일 형식으로 입력해주세요. ex) xxx@000.000');
                $("#mt_id_help").show();
            }else{
                $.ajax({
                    type: "POST",
                    url: hostname + "/get_ajax.php",
                    data: {
                        mode:'chk_mt_id',
                        mt_id:obj,
                    },
                    cache: false,
                    success: function(data){
                        if(data=='N'){
                            $("#mt_id_help").html('* 이미 등록된 아이디입니다.');
                            $("#mt_id_help").show();
                        }else{
                            $("#mt_id_help").hide();
                        }
                    }
                });
            }
        }
    }

    $("#frm_form").on("submit", function (){

        const w = $("#w").val();
        const mt_id = $("#mt_id").val();
        const mt_pwd = $("#mt_pwd").val();
        const mt_pwd_re = $("#mt_pwd_re").val();
        const mt_brand = $("#mt_brand").val();
        const mt_comp = $("#mt_comp").val();
        const mt_name = $("#mt_name").val();
        const mt_bossname = $("#mt_bossname").val();
        const mt_tel = $("#mt_tel").val();
        const mt_addr1 = $("#mt_addr1").val();
        const mt_addr2 = $("#mt_addr2").val();

        if(w==''){
            if(!mt_id){
                alert('아이디를 입력해주세요.');
                $("#mt_id").focus();
                return false;
            }
            if(validEmailCheck(mt_id)==false){
                alert('이메일 형식으로 입력해주세요.');
                $("#mt_id").focus();
                return false;
            }
            if(!mt_pwd){
                alert('비밀번호를 입력해주세요.');
                $("#mt_pwd").focus();
                return false;
            }
            if(mt_pwd.length<4){
                alert('비밀번호를 4자리 이상 입력해주세요.');
                $("#mt_pwd").focus();
                return false;
            }
            if(!mt_pwd_re){
                alert('비밀번호 확인란을 입력해주세요.');
                $("#mt_pwd_re").focus();
                return false;
            }
            if(mt_pwd_re.length<4){
                alert('비밀번호를 4자리 이상 입력해주세요.');
                $("#mt_pwd_re").focus();
                return false;
            }
        }

        if(mt_pwd != mt_pwd_re){
            alert('입력하신 비밀번호가 다릅니다.');
            $("#mt_pwd_re").focus();
            return false;
        }

        if(!mt_name){
            alert('담당자명을 입력해주세요.');
            $("#mt_name").focus();
            return false;
        }


        if(!mt_comp){
            alert('회사명을 입력해주세요.');
            $("#mt_comp").focus();
            return false;
        }
        if(!mt_bossname){
            alert('대표자명을 입력해주세요.');
            $("#mt_bossname").focus();
            return false;
        }
        if(!mt_tel){
            alert('전화번호를 입력해주세요.');
            $("#mt_tel").focus();
            return false;
        }
        if(!mt_addr1){
            alert('주소를 입력해주세요.');
            $("#mt_addr1").focus();
            return false;
        }

    })

    $(function (){
    })
</script>
<?php
include "./foot.inc.php";
?>
