<?php
$m_name = "CONTACT";
$title = "Quote";
$mn_num1 = 5;
$mn_num2 = 1;
include $_SERVER['DOCUMENT_ROOT']."/inc/head_eng.php";

$sql = "select * from cate_quote_t where depth = 1 order by c_order ";
$clist1 = $DB->select_query($sql);

$sqla = "select * from menu_t where depth = 2 and parent_idx = '{$mn_num1}' and m_order = '{$mn_num2}' ";
$rowa = $DB->fetch_assoc($sqla);
$title_banner = $rowa['m_name_eng'];
?>
<div class="wrap-subpage container">

    <!-- Top Banner -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/topbanner_subpage_eng.php'; ?>

    <!-- History Menu -->
    <? include $_SERVER['DOCUMENT_ROOT'].'/historymenu_eng_subpage.php'; ?>

    <div class="mt-5 wrap-contact">

        <div class="text-center">
            <div class="color-gwp2 font-14">Contact</div>
            <div class="font-20 fw-bold"><?= $title_banner ?></div>
        </div>

        <div class="mt-5">
            <div class="font-16 text-center">
               If you send us your inquiry, we will reply to you as soon as possible.
            </div>
            <div class="font-14 color-777 text-right mt-3">
                "<spa class="color-gwp1">*</spa>" Marking means a required field.
            </div>
            <form id="form1" method="post" enctype="multipart/form-data" action="./contactus_update.php">
                <input type="hidden" name="language" value="en">
                <div class="wrap-form-contact">

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Type of inquiry</div>
                        </div>
                        <div class="div-td">
                            <select class="form-select form-select-sm" name="c_cate1" id="c_cate1">
                                <option value="">Please select an item for your inquiry.</option>
                                <?
                                if(count($clist1)>0){
                                    foreach ($clist1 as $cate){
                                        ?>
                                        <option value="<?= $cate['idx'] ?>"><?= $cate['c_name_eng'] ?></option>
                                        <?
                                    }
                                }
                                ?>
                            </select>
                            <select class="form-select form-select-sm" name="c_cate2" id="c_cate2">
                                <option>Please select your inquiry type</option>
                            </select>
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Contact</div>
                        </div>
                        <div class="div-td">
                            <input type="tel" class="form-control form-control-sm" name="c_hp" id="c_hp" placeholder="Please enter the contact information we can contact.&nbsp;&nbsp;&nbsp;&nbsp; ex) (area number)1234567 or 0101234567"/>
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Email</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_email" id="c_email" placeholder="Please enter the email adress we can contact.&nbsp;&nbsp;&nbsp;&nbsp; ex) example@gmail.com"/>
                        </div>
                    </div>
					
					<div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Company/Organization</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_compname" id="c_compname" placeholder="Please enter the name of the company/organization of the person inquiring."/>
                        </div>
                    </div>		

                    <div class="row-form-contact" style="margin-top: 30px;">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Title</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_subject" id="c_subject" placeholder=" ex) Inquire about 000corporate Promotion/Marketing quotes"/>
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Inquiry details</div>
                        </div>
                        <div class="div-td">
                            <textarea class="form-control form-control-sm contact-h" name="c_content" id="c_content" maxlength="300" rows="5" placeholder=""></textarea>
                            <div class="help">* Please write at least 50 words.</div>
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle">File Attachment 1</div>
                        </div>
                        <div class="div-td">
                            <input type="file" class="filestyle" name="file1" />
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle">File Attachment 2</div>
                        </div>
                        <div class="div-td">
                            <input type="file" class="filestyle" name="file2" />
                        </div>
                    </div>

                    <div class="row-form-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle">File Attachment 3</div>
                        </div>
                        <div class="div-td">
                            <input type="file" class="filestyle" name="file3" />
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <input type="submit" class="btn btn-primary" value="SEND">
                    </div>

                </div>
            </form>
        </div>

    </div>

</div>

<script>
    $("#c_hp").on("keyup", function (){
        let inputValue = $(this).val();
        inputValue = inputValue.replace(/[^0-9!@#$%^&*(),.?":{}|<>]/g, '');
        $(this).val(inputValue);
    })
    $("#c_cate1").on("change", function (){
        const cate1 = $(this).val();
        $.ajax({
            type: "POST",
            url: "./get_ajax.php",
            data: {
                mode:'chg_cate1_contactus',
                webtype:'eng',
                cate1:cate1,
            },
            cache: false,
            success: function(data){
                // console.log(data);
                $("#c_cate2").html(data);

            }
        });
    });

    $("#c_cate2").on("change", function (){
        const cate2 = $(this).val();
        $.ajax({
            type: "POST",
            url: "./get_ajax.php",
            data: {
                mode:'chg_cate2_contactus',
                webtype:'kor',
                cate2:cate2,
            },
            cache: false,
            success: function(data){
                // console.log(data);
                $("#c_content").attr('placeholder',data);

            }
        });
    });
    $("#form1").on("submit", function (){
        const c_cate1 = $("#c_cate1").val();
        const c_cate2 = $("#c_cate2").val();
        const c_compname = $("#c_compname").val();
        const c_hp = $("#c_hp").val();
        const c_email = $("#c_email").val();
        const c_subject = $("#c_subject").val();
        const c_content = $("#c_content").val();

        // 이메일 형식 정규식
        const regexr = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/;

        if(!c_cate1){
            // 문의 유형 미선택
            alert("Please select the type of inquiry.");
            $("#c_cate1").focus();
            return false;
        } else if(!c_cate2){
            // 문의 유형 미선택
            alert("Please select the type of inquiry.");
            $("#c_cate2").focus();
            return false;
        }else if(!c_hp){
            // 연락처 미입력
            alert("Please enter your contact information.");
            $("#c_hp").focus();
            return false;
        }else if(!c_email){
            // 이메일 미입력
            alert("Please enter your email.");
            $("#c_email").focus();
            return false;
        }else if(c_email.match(regexr) == null){
            // 이메일 형식이 아닌 경우
            alert("Please enter according to the email format.");
            $("#c_email").focus();
            return false;
        } else if(!c_compname){
            // 회사명 미입력
            alert("Please enter the company name.");
            $("#c_compname").focus();
            return false;
        }else if(!c_subject){
            // 제목 미입력
            alert("Please enter a title.");
            $("#c_subject").focus();
            return false;
        }else if(!c_content){
            // 문의 내용 미입력
            alert("Please enter your inquiry.");
            $("#c_content").focus();
            return false;
        }else if(c_content.length<50){
            // 문의 내용 미입력
            alert("Please write at least 50 words of your inquiry.");
            $("#c_content").focus();
            return false;
        }

    })
</script>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
