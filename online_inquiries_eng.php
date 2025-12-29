<?php
$m_name = "CONTACT";
$title = "CONTACT";
$mn_num1 = 5;
$mn_num2 = 2;
include $_SERVER['DOCUMENT_ROOT']."/inc/head_eng.php";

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
            <div class="color-gwp2 font-14">CONTACT</div>
            <div class="font-20 fw-bold"><?= $title_banner ?></div>
        </div>

        <div class="mt-5">
            <div class="font-16 text-center">
                If you send us your inquiry, we will reply to you as soon as possible.
            </div>
            <div class="font-14 color-777 text-right mt-3">
                "<spa class="color-gwp1">*</spa>" Marking means a required field.
            </div>
            <form id="form1" method="post" enctype="multipart/form-data" action="./online_inquiries_update.php">
                <input type="hidden" name="language" value="en">
                <div class="wrap-form-contact">

                    <div class="row-form-contact row-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> First Name</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_name2" id="c_name2" placeholder="Please enter the name of the person inquiring."/>
                        </div>
                    </div>

                    <div class="row-form-contact row-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Last Name</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_name1" id="c_name1" placeholder="Please enter the name of the person inquiring."/>
                        </div>
                    </div>
					
                    <div class="row-form-contact row-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Contact</div>
                        </div>
                        <div class="div-td">
                            <input type="tel" class="form-control form-control-sm" name="c_hp" id="c_hp" placeholder="Please enter the contact information we can contact"/>
                        </div>
                    </div>

                    <div class="row-form-contact row-contact">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Email</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_email" id="c_email" placeholder="Please enter the email adress we can contact"/>
                        </div>
                    </div>				

                    <div class="row-form-contact row-contact2" style="margin-top: 50px;">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Title</div>
                        </div>
                        <div class="div-td">
                            <input type="text" class="form-control form-control-sm" name="c_subject" id="c_subject" placeholder="e.g.) Inquire about 000corporate Promotion/Marketing quotes"/>
                        </div>
                    </div>

                    <div class="row-form-contact row-contact2">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle"><spa class="color-gwp1">*</spa> Inquiry details</div>
                        </div>
                        <div class="div-td">
                            <textarea class="form-control form-control-sm contact-h" name="c_content" id="c_content" maxlength="300" rows="5" placeholder="Please enter the inquiry in detail. &#13;&#10;&#13;&#10; Project Schedule: &#13;&#10;&#13;&#10; Project Budget: &#13;&#10;&#13;&#10; Project Details:"></textarea>
                        </div>
                    </div>
					
					<div class="row-form-contact row-contact2">
                        <div class="div-th d-table">
                            <div class="d-table-cell v-align-middle">File Attachment</div>
                        </div>
                        <div class="div-td">
                            <input type="file" class="filestyle" name="file1" />
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <input type="submit" class="btn btn-primary" value="Confirm">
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
    
    $("#form1").on("submit", function (){
        const c_name1 = $("#c_name1").val();
        const c_name2 = $("#c_name2").val();
        const c_hp = $("#c_hp").val();
        const c_email = $("#c_email").val();
        const c_subject = $("#c_subject").val();
        const c_content = $("#c_content").val();
        // 이메일 형식 정규식
        const regexr = /^[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_\.]?[0-9a-zA-Z])*\.[a-zA-Z]{2,3}$/;

        if(!c_name2){
            // 이름 미입력
            alert("Please enter your name");
            $("#c_name2").focus();
            return false;
        }else if(!c_name1){
            // 이름 미입력
            alert("Please enter your name");
            $("#c_name1").focus();
            return false;
        }else if(!c_hp){
            // 연락처 미입력
            alert("Please enter your contact");
            $("#c_hp").focus();
            return false;
        }else if(!c_email){
            // 이메일 미입력
            alert("Please enter your email");
            $("#c_email").focus();
            return false;
        }else if(c_email.match(regexr) == null){
            // 이메일 형식이 아닌 경우
            alert("Please enter according to the email format.");
            $("#c_email").focus();
            return false;
        }else if(!c_subject){
            // 제목 미입력
            alert("Please enter title");
            $("#c_subject").focus();
            return false;
        }else if(!c_content){
            // 문의 내용 미입력
            alert("Please enter your inquiry.");
            $("#c_content").focus();
            return false;
        }

    })
</script>
<?php
include $_SERVER['DOCUMENT_ROOT']."/inc/tail_eng.php";
?>
