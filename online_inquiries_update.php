<?php
include "./lib_inc.php";

$upload_dir = $_SERVER['DOCUMENT_ROOT']."/data/uploads/contact/";
$download_url = "https://gwpacific.com/data/uploads/contact/";
$bo_table = 'contact_t';

$language = $_POST['language'];
$c_name1 = $_POST['c_name1'];
$c_name2 = $_POST['c_name2'];
$c_hp = $_POST['c_hp'];
$c_email = $_POST['c_email'];
$c_subject = $_POST['c_subject'];
$c_subject = str_replace("'","&#39;",$c_subject);
$c_subject = str_replace('"','&#34;',$c_subject);
$c_content = nl2br($_POST['c_content']);
$c_content = str_replace("'","&#39;",$c_content);
$c_content = str_replace('"','&#34;',$c_content);

if(!$c_email){
    // 이메일이 없을 경우
}else if(strlen($c_email) != strlen(str_replace(" ","",$c_email))){
    // 이메일에 띄어쓰기가 있을 경우
}else if((int)$c_hp<1){
    // 연락처가 문자일 경우
}else if(strlen($c_name1)>20){
    // 성의 길이가 20자 이상일 경우
}else{

    $file1 = "";
    $file1_origin = "";

    if($_FILES['file1']['name']){
        $file1_origin = $_FILES['file1']['name'];
        $ext = substr($file1_origin, strrpos($file1_origin, '.') + 1);
        $file_name = "file1".date("YmdHis").'.'.$ext;

        if(move_uploaded_file($_FILES['file1']['tmp_name'], $upload_dir.$file_name)) {
            // 이미지 파일 저장 후,
            $file1 = $file_name;
        } else {
            if($language=='en'){
                alert("file1(".$file1_origin.") was not uploaded.","./contactus.php");
            }else{
                alert("file1(".$file1_origin.")이 업로드 되지 않았습니다.","./contactus.php");
            }

        }
    }

    $sql = "insert into {$bo_table} set ";
    $sql .= "c_name1 = '{$c_name1}', ";
    $sql .= "c_name2 = '{$c_name2}', ";
    $sql .= "c_hp = '{$c_hp}', ";
    $sql .= "c_email = '{$c_email}', ";
    $sql .= "c_subject = '{$c_subject}', ";
    $sql .= "c_content = '{$c_content}', ";
    if($file1){
        $sql .= "file1 = '{$file1}', ";
        $sql .= "file1_origin = '{$file1_origin}', ";
    }
    $sql .= "ip_addr = '{$_SERVER["REMOTE_ADDR"]}', ";
    $sql .= "c_datetime = now() ";
    $DB->db_query($sql);

    $sql = "select s_link from social_t where act = 'linkedin' ";
    $row = $DB->fetch_assoc($sql);
    $url_linkedin = $row['s_link'];

    $sql = "select s_link from social_t where act = 'facebook' ";
    $row = $DB->fetch_assoc($sql);
    $url_facebook = $row['s_link'];

    $sql = "select s_link from social_t where act = 'blog' ";
    $row = $DB->fetch_assoc($sql);
    $url_blog = $row['s_link'];


    // 담당자에게 메일 발송

    $mail_subject = "새로운 일반 문의가 접수되었습니다.";


    $mail_con = '<a href="'.CDN_HTTP.'" target="_blank"><img src="'.CDN_HTTP.'/assets/img/GWP_ci.png" alt="" style="width: 128px;" /></a>';

    $mail_con .= '<div style="margin-top: 10px; font-weight: bold;">'.$mail_subject.'</div>';
    $mail_con .= '<div style="width:100%; max-width: 600px; font-size: 14px;">';

    $mail_con .= '<div style="border: 1px solid #ddd;">';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">성명</div>';
    $mail_con .= '<div style="padding: 10px;">'.$c_name2." ".$c_name1.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">연락처</div>';
    $mail_con .= '<div style="padding: 10px;">'.$c_hp.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">이메일</div>';
    $mail_con .= '<div style="padding: 10px;">'.$c_email.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">제목</div>';
    $mail_con .= '<div style="padding: 10px;">'.$c_subject.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">문의 내용</div>';
    $mail_con .= '<div style="padding: 10px;">'.$c_content.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">첨부 파일</div>';
    $mail_con .= '<div style="padding: 10px;">';
    if($file1){
        $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">첨부파일 다운로드</a></div>';
    }

    $mail_con .= '</div>';
    $mail_con .= '</div>';

    $mail_con .= '</div>';

    $mail_con .= '</div>';

    send_mail_quote_mng("[GWPACIFIC] ".$mail_subject,$mail_con);


    // 작성자에게 메일 발송

    if($language=='en'){
        $mail_subject = "You have filled out a general inquiry.";
    }else{
        $mail_subject = "일반 문의를 신청하셨습니다.";
    }

    $mail_con = '<a href="'.CDN_HTTP.'" target="_blank"><img src="'.CDN_HTTP.'/assets/img/GWP_ci.png" alt="" style="width: 128px;" /></a>';
    $mail_con .= '<div style="margin-top: 10px; font-weight: bold;">'.$mail_subject.'</div>';

    $mail_con .= '<div style="width:100%; max-width: 600px; font-size: 14px;">';

    $mail_con .= '<div style="border: 1px solid #ddd;">';

    $mail_con .= '<div style="display: flex;">';
    if($language=='en'){
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Name</div>';
    }else{
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">성명</div>';
    }
    $mail_con .= '<div style="padding: 10px;">'.$c_name2." ".$c_name1.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    if($language=='en'){
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Contact</div>';
    }else{
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">연락처</div>';
    }
    $mail_con .= '<div style="padding: 10px;">'.$c_hp.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    if($language=='en'){
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Email</div>';
    }else{
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">이메일</div>';
    }
    $mail_con .= '<div style="padding: 10px;">'.$c_email.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    if($language=='en'){
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Title</div>';
    }else{
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">제목</div>';
    }
    $mail_con .= '<div style="padding: 10px;">'.$c_subject.'</div>';
    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex;">';
    if($language=='en'){
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Inquiry details</div>';
    }else{
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">문의 내용</div>';
    }
    $mail_con .= '<div style="padding: 10px;">'.$c_content.'</div>';
    $mail_con .= '</div>';

    if($language=='en'){
        $mail_con .= '<div style="display: flex;">';
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">File Attachment</div>';
        $mail_con .= '<div style="padding: 10px;">';
        if($file1){
            $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">File download</a></div>';
        }
        $mail_con .= '</div>';
        $mail_con .= '</div>';
    }else{
        $mail_con .= '<div style="display: flex;">';
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">첨부 파일</div>';
        $mail_con .= '<div style="padding: 10px;">';
        if($file1){
            $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">첨부파일 다운로드</a></div>';
        }
        $mail_con .= '</div>';
        $mail_con .= '</div>';
    }


    $mail_con .= '</div>';

    $mail_con .= '<div style="display: flex; justify-content: space-between; margin-top: 20px; padding: 10px; background-color: #eee;">';
    $mail_con .= '<div>';
    $mail_con .= '<div style="font-weight: 700;">GWPACIFIC</div>';
    $mail_con .= '<div style="margin-top: 10px;"> + 82 51 714 7127 | <a href="mailto:info@gwpacific.com">info@gwpacific.com</a></div>';
    $mail_con .= '<div style="margin-top: 10px;">Copyright © GW Pacific.2018</div>';
    $mail_con .= '</div>';
    $mail_con .= '<div>';
    $mail_con .= '<div class="wrap-sns">';
    $mail_con .= '<a href="'.$url_linkedin.'" target="_blank"><img src="https://glocal-plus.com/theme/basic/img/sns_in.png" alt="Linkedin" style="width: 26px;"></a>';
    $mail_con .= '<a href="'.$url_facebook.'" target="_blank" style="margin-left: 10px;"><img src="https://glocal-plus.com/theme/basic/img/sns_facebook.png" alt="Facebook" style="width: 26px;"></a>';
    $mail_con .= '<a href="'.$url_blog.'" target="_blank" style="margin-left: 10px;"><img src="https://glocal-plus.com/theme/basic/img/sns_naver.png" alt="Blog" style="width: 26px;"></a>';
    $mail_con .= '</div>';

    $mail_con .= '</div>';
    $mail_con .= '</div>';

    $mail_con .= '</div>';

    send_mail_quote_member($c_email,"[GWPACIFIC] ".$mail_subject,$mail_con);

}


if($language=='en'){
    alert("The general inquiry has been registered successfully. We will check and reply to you.","./online_inquiries.php");
}else{
    alert("일반 문의가 정상적으로 등록되었습니다. 확인 후, 답변 드리겠습니다.","./online_inquiries.php");
}
?>