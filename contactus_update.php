<?php
include "./lib_inc.php";

$upload_dir = $_SERVER['DOCUMENT_ROOT']."/data/uploads/quote/";
$download_url = "https://gwpacific.com/data/uploads/quote/";
$bo_table = 'quote_t';
$language = $_POST['language'];
$c_cate1_idx = $_POST['c_cate1'];
$c_cate2_idx = $_POST['c_cate2'];
$c_hp = $_POST['c_hp'];
$c_email = $_POST['c_email'];

$sql1 = "select * from cate_quote_t where idx = '{$c_cate1_idx}' ";
$cate1 = $DB->fetch_assoc($sql1);
$sql2 = "select * from cate_quote_t where idx = '{$c_cate2_idx}' ";
$cate2 = $DB->fetch_assoc($sql2);

if($c_hp=="1" || strlen($c_hp)<9 || (int)$c_hp<1){

}else if(strlen($c_email) != strlen(str_replace(" ","",$c_email))){
    // 이메일에 띄어쓰기가 있을 경우
}else if($c_email=="lori.dietrich@gmail.com" || $c_email=="king.monnier@outlook.com" || $c_email=="noreplyhere@aol.com"){
}else{

    $c_compname = $_POST['c_compname'];
    $c_subject = $_POST['c_subject'];
    $c_subject = str_replace("'","&#39;",$c_subject);
    $c_subject = str_replace('"','&#34;',$c_subject);

    $c_content = nl2br($_POST['c_content']);
    if(mb_strlen($c_content,'utf8')<50){
        if($language=='en'){
            alert('Please write at least 50 words of your inquiry.',"./contactus.php");
        }else{
            alert('문의 내용을 최소 50자 이상 작성해주세요.',"./contactus.php");
        }
    }
    $c_content = str_replace("'","&#39;",$c_content);
    $c_content = str_replace('"','&#34;',$c_content);

    if(strpos($c_content,"Selling at")!=false){
    }else if(strpos($c_content,"toxic links")!=false){
    }else if(strpos($c_content,"drugs")!=false){
    }else if(strpos($c_content,"viagra")!=false){
    }else if(strpos($c_content,"Data Entry Virtual Assistant")!=false){
    }else if(strpos($c_content,"blazeleadgeneration.com")!=false){
    }else if(strpos("a".$c_content,"Enhance Your Networking with")!=false){
    }else if(strpos("a".$c_content,"Power of Dropshipping")!=false){
    }else{
        $file1 = "";
        $file2 = "";
        $file3 = "";
        $file1_origin = "";
        $file2_origin = "";
        $file3_origin = "";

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

        if($_FILES['file2']['name']){
            $file2_origin = $_FILES['file2']['name'];
            $ext = substr($file2_origin, strrpos($file2_origin, '.') + 1);
            $file_name = "file2".date("YmdHis").'.'.$ext;

            if(move_uploaded_file($_FILES['file2']['tmp_name'], $upload_dir.$file_name)) {
                // 이미지 파일 저장 후,
                $file2 = $file_name;
            } else {
                if($language=='en'){
                    alert("file2(".$file2_origin.") was not uploaded.","./contactus.php");
                }else{
                    alert("file2(".$file2_origin.")이 업로드 되지 않았습니다.","./contactus.php");
                }
            }
        }

        if($_FILES['file3']['name']){
            $file3_origin = $_FILES['file3']['name'];
            $ext = substr($file3_origin, strrpos($file3_origin, '.') + 1);
            $file_name = "file3".date("YmdHis").'.'.$ext;

            if(move_uploaded_file($_FILES['file3']['tmp_name'], $upload_dir.$file_name)) {
                // 이미지 파일 저장 후,
                $file3 = $file_name;
            } else {
                if($language=='en'){
                    alert("file3(".$file3_origin.") was not uploaded.","./contactus.php");
                }else{
                    alert("file3(".$file3_origin.")이 업로드 되지 않았습니다.","./contactus.php");
                }
            }
        }

        $sql = "insert into {$bo_table} set ";
        $sql .= "c_cate1_idx = '{$c_cate1_idx}', ";
        $sql .= "c_cate2_idx = '{$c_cate2_idx}', ";
        $sql .= "c_hp = '{$c_hp}', ";
        $sql .= "c_email = '{$c_email}', ";
        $sql .= "c_compname = '{$c_compname}', ";
        $sql .= "c_subject = '{$c_subject}', ";
        $sql .= "c_content = '{$c_content}', ";
        if($file1){
            $sql .= "file1 = '{$file1}', ";
            $sql .= "file1_origin = '{$file1_origin}', ";
        }
        if($file2){
            $sql .= "file2 = '{$file2}', ";
            $sql .= "file2_origin = '{$file2_origin}', ";
        }
        if($file3){
            $sql .= "file3 = '{$file3}', ";
            $sql .= "file3_origin = '{$file3_origin}', ";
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

        $mail_subject = "새로운 견적 문의가 접수되었습니다.";

        $mail_con = '<a href="'.CDN_HTTP.'" target="_blank"><img src="'.CDN_HTTP.'/assets/img/GWP_ci.png" alt="" style="width: 128px;" /></a>';

        $mail_con .= '<div style="margin-top: 10px; font-weight: bold;">'.$mail_subject.'</div>';
        $mail_con .= '<div style="width:100%; max-width: 600px; font-size: 14px;">';

        $mail_con .= '<div style="border: 1px solid #ddd;">';

        $mail_con .= '<div style="display: flex; margin-top: 10px;">';
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">문의 유형</div>';
        $mail_con .= '<div style="padding: 10px;">'.$cate1['c_name_kor'].'>'.$cate2['c_name_kor'].'</div>';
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
        $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">기업/단체명</div>';
        $mail_con .= '<div style="padding: 10px;">'.$c_compname.'</div>';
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
            $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">첨부파일1 다운로드</a></div>';
        }
        if($file2){
            $mail_con .= '<div><a href="'.$download_url.$file2.'" download="'.$file2_origin.'">첨부파일1 다운로드</a></div>';
        }
        if($file3){
            $mail_con .= '<div><a href="'.$download_url.$file3.'" download="'.$file3_origin.'">첨부파일1 다운로드</a></div>';
        }

        $mail_con .= '</div>';
        $mail_con .= '</div>';

        $mail_con .= '</div>';

        $mail_con .= '</div>';

        send_mail_quote_mng($mail_subject,$mail_con);


        // 작성자에게 메일 발송

        if($language=='en'){
            $mail_subject = "You have filled out the quotation inquiry.";
        }else{
            $mail_subject = "견적 문의를 신청하셨습니다.";
        }

        $mail_con = '<a href="'.CDN_HTTP.'" target="_blank"><img src="'.CDN_HTTP.'/assets/img/GWP_ci.png" alt="" style="width: 128px;" /></a>';
        $mail_con .= '<div style="margin-top: 10px; font-weight: bold;">'.$mail_subject.'</div>';

        $mail_con .= '<div style="width:100%; max-width: 600px; font-size: 14px;">';

        $mail_con .= '<div style="border: 1px solid #ddd;">';

        $mail_con .= '<div style="display: flex; margin-top: 10px;">';
        if($language=='en'){
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Type of inquiry</div>';
        }else{
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">문의 유형</div>';
        }
        $mail_con .= '<div style="padding: 10px;">'.$cate1['c_name_kor'].'>'.$cate2['c_name_kor'].'</div>';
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
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">Company/Organization</div>';
        }else{
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">기업/단체명</div>';
        }
        $mail_con .= '<div style="padding: 10px;">'.$c_compname.'</div>';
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

        $mail_con .= '<div style="display: flex;">';
        if($language=='en'){
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">File Attachment 1</div>';
        }else{
            $mail_con .= '<div style="width: 140px; padding: 10px; font-weight: bold; background-color: #eee;">첨부 파일</div>';
        }
        $mail_con .= '<div style="padding: 10px;">';

        if($language=='en'){
            if($file1){
                $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">File1 download</a></div>';
            }
            if($file2){
                $mail_con .= '<div><a href="'.$download_url.$file2.'" download="'.$file2_origin.'">File1 download</a></div>';
            }
            if($file3){
                $mail_con .= '<div><a href="'.$download_url.$file3.'" download="'.$file3_origin.'">File1 download</a></div>';
            }
        }else{
            if($file1){
                $mail_con .= '<div><a href="'.$download_url.$file1.'" download="'.$file1_origin.'">첨부파일1 다운로드</a></div>';
            }
            if($file2){
                $mail_con .= '<div><a href="'.$download_url.$file2.'" download="'.$file2_origin.'">첨부파일1 다운로드</a></div>';
            }
            if($file3){
                $mail_con .= '<div><a href="'.$download_url.$file3.'" download="'.$file3_origin.'">첨부파일1 다운로드</a></div>';
            }
        }

        $mail_con .= '</div>';
        $mail_con .= '</div>';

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

        send_mail_quote_member($c_email,$mail_subject,$mail_con);
    }

}

if($language=='en'){
    alert("Your online quotation inquiry has been registered normally. We will check and reply to you.","./contactus.php");
}else{
    alert("온라인 견적 문의가 정상적으로 등록되었습니다. 확인 후, 답변 드리겠습니다.","./contactus.php");
}
?>