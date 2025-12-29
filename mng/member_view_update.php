<?php
include "../lib_inc.php";
$bo_table = 'member_t';
$w = $_POST['w'];
$idx = $_POST['idx'];
$mode = $_POST['mode'];
$qstr = $_POST['qstr'];


$upload_directory = '../data/member/';
$ext_str = "jpg,jpeg,gif,png,JPG,JPEG,GIF,PNG";
$allowed_extensions = explode(',', $ext_str);

$golink = './member_view.php?w=u&idx='.$idx.'&'.$qstr;

if($w=='' && $_POST['mt_id']){
    $sql = "select count(*) as cnt from {$bo_table} where mt_id = '{$_POST['mt_id']}' ";
    $mta = $DB->fetch_assoc($sql);
    if($mta['cnt']>0){ p_alert("이미 등록된 아이디입니다.","./member_list.php?mode=".$mode); exit; }
}

$mt_tel = str_replace("-","",$_POST['mt_tel']);
if($_POST['mt_pwd']!=$_POST['mt_pwd_re']){ p_alert("비밀번호가 다릅니다.",$golink); exit; }

$sql = "select * from {$bo_table} where idx = '{$idx}' ";
$mt = $DB->fetch_assoc($sql);

$mt_business_img = '';

if($_FILES['mt_business_img']['name']){
    $ext = substr($_FILES['mt_business_img']['name'], strrpos($_FILES['mt_business_img']['name'], '.') + 1);
    $file_name = "mt_business_img".$mt_tel.date("YmdHis").'.'.$ext;
    if(!in_array($ext, $allowed_extensions)) {
        // 확장자 검사
        p_alert("사업자 등록증 : 업로드할 수 없는 확장자 입니다.",$golink);
        exit;
    }
    if(move_uploaded_file($_FILES['mt_business_img']['tmp_name'], $upload_directory.$file_name)) {
        // 이미지 파일 저장 후,
        $tmpFilePath = $upload_directory.$file_name;

        if (getimagesize($tmpFilePath)){
            // 이미지 width, height 값 확인
            $imageInfo = getimagesize($tmpFilePath);
            $width = $imageInfo[0];
            $height = $imageInfo[1];
            // 이미지 용량 줄이기
            thumnail($upload_directory."/".$file_name, $file_name, $upload_directory."/", $width, $height);
            $mt_business_img = $file_name;
        }
    } else {
        p_alert("사업자 등록증 : 파일이 업로드 되지 않았습니다.",$golink);
        exit;
    }
}


$sql_common = "";

if($_POST['mt_id']){ $sql_common .= "mt_id = '{$_POST['mt_id']}', "; }
if($_POST['mt_pwd']){ $sql_common .= "mt_pwd = password('{$_POST['mt_pwd']}'), "; }
$sql_common .= "mt_level = '{$_POST['mt_level']}', ";
$sql_common .= "mt_comp = '{$_POST['mt_comp']}', ";
$sql_common .= "mt_name = '{$_POST['mt_name']}', ";
$sql_common .= "mt_bossname = '{$_POST['mt_bossname']}', ";
$sql_common .= "mt_tel = '{$mt_tel}', ";
$sql_common .= "mt_zip = '{$_POST['mt_zip']}', ";
$sql_common .= "mt_addr1 = '{$_POST['mt_addr1']}', ";
$sql_common .= "mt_addr2 = '{$_POST['mt_addr2']}', ";
$sql_common .= "mt_businum = '{$_POST['mt_businum']}' ";
if($mt_business_img){ $sql_common .= ", mt_business_img = '{$mt_business_img}' "; }
if($w == ''){ $sql_common .= ", mt_stat= '3' "; }

if($_POST['mt_stat']==1){
    // 탈퇴 회원일 경우
    if($_POST['mt_retire_reason']){
        $mt_retire_reason = nl2br($_POST['mt_retire_reason']);
        $mt_retire_reason = str_replace("'","&#39;",$mt_retire_reason);
        $mt_retire_reason = str_replace('"','&#34;',$mt_retire_reason);
        $sql_common .= ", mt_retire_reason = '{$mt_retire_reason}' ";
    }
}else if($_POST['mt_stat']==2){
    // 승인 대기 상태의 회원일 경우
    if($_POST['mt_approval']){
        // 회원 승인 여부 값을 받아왔을 때

        $sql_common .= ", mt_stat= '3' ";

        if($_POST['mt_approval']=='Y'){
            // 승인
            $sql_common .= ", mt_retire_reason = '' ";
            $sql_common .= ", mt_retiredt = '' ";
            $sql_common .= ", mt_approvaldt = now() ";
        }else if($_POST['mt_approval']=='N'){
            // 승인 거절 시 회원 정보 삭제

            $sql = "delete from {$bo_table} where idx = '{$idx}' ";
            $DB->db_query($sql);

            $sql = "select * from brand_t where mt_idx = '{$idx}' ";
            $lista = $DB->select_query($sql);
            if(count($lista)>0){
                foreach ($lista as $rowa){
                    if($rowa['mt_device_img']){ unlink($upload_directory.$rowa['mt_device_img']); }

                    // 지점 정보 삭제
                    $sqlb = "delete from branch_t where brand_idx = '{$rowa['idx']}' ";
                    $DB->db_query($sqlb);
                }
            }

            // 브랜드 정보 삭제
            $sql = "delete from brand_t where mt_idx = '{$idx}' ";
            $DB->db_query($sql);
            p_alert("승인 거절되어 회원 정보가 삭제되었습니다.","./member_list.php?mode=".$mode);
            exit;
        }
    }
}else if($_POST['mt_stat']==3){
    // 승인 완료 상태의 회원일 경우
}

if($w == ''){ $sql_common .= ", mt_datetime = now() "; }


if($w == 'u'){
    if($mt_business_img){ unlink($upload_directory.$mt['mt_business_img']); }

    $sql = "update {$bo_table} set ";
    $sql .= $sql_common;
    $sql .= " where idx = '{$idx}' ";
    $DB->db_query($sql);
}else{
    $sql = "insert into {$bo_table} set ";
    $sql .= $sql_common;
    $DB->db_query($sql);
    $idx = $DB->insert_id();
    $golink = './member_view.php?w=u&idx='.$idx.'&'.$qstr;
}

if(count($_POST['brand_idx'])>0){
    // 브랜드 정보가 있을 때

    for($b=0; $b<count($_POST['brand_idx']); $b++){

        $brand_idx = $_POST['brand_idx'][$b];
        $mt_brand = $_POST['mt_brand'][$b];
        $mt_devices = $_POST['mt_devices'][$b];
        $mt_device_imgname = $_FILES['mt_device_img']['name'][$b];
        $mt_device_imgname2 = $_FILES['mt_device_img2']['name'][$b];
        $mt_device_imgname3 = $_FILES['mt_device_img3']['name'][$b];
        $mt_device_imgname4 = $_FILES['mt_device_img4']['name'][$b];
        $mt_device_imgname5 = $_FILES['mt_device_img5']['name'][$b];
        if($brand_idx=='' && $mt_devices=='' && $mt_device_imgname=='' && $mt_device_imgname2=='' && $mt_device_imgname3=='' && $mt_device_imgname4=='' && $mt_device_imgname5==''){ continue; }
        $mt_device_img = '';
        $mt_device_img2 = '';
        $mt_device_img3 = '';
        $mt_device_img4 = '';
        $mt_device_img5 = '';

        $sql = "select * from brand_t where idx = '{$brand_idx}' ";
        $brandt = $DB->fetch_assoc($sql);

        if($mt_device_imgname){
            $ext = substr($mt_device_imgname, strrpos($mt_device_imgname, '.') + 1);
            $file_name = "mt_device_img".$mt_tel.$b.date("YmdHis").'.'.$ext;
            if(!in_array($ext, $allowed_extensions)) {
                // 확장자 검사
                p_alert("기종 이미지{$b} : 업로드할 수 없는 확장자 입니다.",$golink);
                exit;
            }
            if(move_uploaded_file($_FILES['mt_device_img']['tmp_name'][$b], $upload_directory.$file_name)) {
                // 이미지 파일 저장 후,
                $tmpFilePath = $upload_directory.$file_name;

                if (getimagesize($tmpFilePath)){
                    // 이미지 width, height 값 확인
                    $imageInfo = getimagesize($tmpFilePath);
                    $width = $imageInfo[0];
                    $height = $imageInfo[1];
                    // 이미지 용량 줄이기
                    thumnail($upload_directory."/".$file_name, $file_name, $upload_directory."/", $width, $height);
                    $mt_device_img = $file_name;
                }
            } else {
                p_alert("기종 이미지{$b} : 파일이 업로드 되지 않았습니다.",$golink);
                exit;
            }
        }

        for($z=2; $z<=5; $z++){
            if($_FILES['mt_device_img'.$z]['name'][$b]){
                $ext = substr($_FILES['mt_device_img'.$z]['name'][$b], strrpos($_FILES['mt_device_img'.$z]['name'][$b], '.') + 1);
                $file_name = "mt_device_img".$z.$mt_tel.$b.date("YmdHis").'.'.$ext;
                if(!in_array($ext, $allowed_extensions)) {
                    // 확장자 검사
                    p_alert("기종 이미지{$z}-{$b} : 업로드할 수 없는 확장자 입니다.",$golink);
                    exit;
                }
                if(move_uploaded_file($_FILES['mt_device_img'.$z]['tmp_name'][$b], $upload_directory.$file_name)) {
                    // 이미지 파일 저장 후,
                    $tmpFilePath = $upload_directory.$file_name;
    
                    if (getimagesize($tmpFilePath)){
                        // 이미지 width, height 값 확인
                        $imageInfo = getimagesize($tmpFilePath);
                        $width = $imageInfo[0];
                        $height = $imageInfo[1];
                        // 이미지 용량 줄이기
                        thumnail($upload_directory."/".$file_name, $file_name, $upload_directory."/", $width, $height);
                        if($z==2){ $mt_device_img2 = $file_name; }
                        else if($z==3){ $mt_device_img3 = $file_name; }
                        else if($z==4){ $mt_device_img4 = $file_name; }
                        else if($z==5){ $mt_device_img5 = $file_name; }
                    }
                } else {
                    p_alert("기종 이미지{$z}-{$b} : 파일이 업로드 되지 않았습니다.",$golink);
                    exit;
                }
            }
        }

        

        if($brand_idx){
            if($mt_device_img){
                // 새로운 이미지 첨부 시, 기존 이미지 삭제
                unlink($upload_directory.$brandt['mt_device_img']);
            }
            if($mt_device_img2){
                // 새로운 이미지 첨부 시, 기존 이미지 삭제
                unlink($upload_directory.$brandt['mt_device_img2']);
            }
            if($mt_device_img3){
                // 새로운 이미지 첨부 시, 기존 이미지 삭제
                unlink($upload_directory.$brandt['mt_device_img3']);
            }
            if($mt_device_img4){
                // 새로운 이미지 첨부 시, 기존 이미지 삭제
                unlink($upload_directory.$brandt['mt_device_img4']);
            }
            if($mt_device_img5){
                // 새로운 이미지 첨부 시, 기존 이미지 삭제
                unlink($upload_directory.$brandt['mt_device_img5']);
            }

            // brand_t 정보 삭제
            $sqlb = "delete from brand_t where idx = '{$brand_idx}' ";
            $DB->db_query($sqlb);

            // branch_t 정보 삭제
            $sqlb = "delete from branch_t where brand_idx = '{$brand_idx}' ";
            $DB->db_query($sqlb);
        }

        $sqlb_comm = "mt_idx = '{$idx}', ";
        $sqlb_comm .= "mt_brand = '{$mt_brand}', ";
        $sqlb_comm .= "mt_devices = '{$mt_devices}' ";

        if($mt_device_img){ $sqlb_comm .= ", mt_device_img = '{$mt_device_img}' "; }
        else if($brandt['mt_device_img']){ $sqlb_comm .= ", mt_device_img = '{$brandt['mt_device_img']}' "; }

        if($mt_device_img2){ $sqlb_comm .= ", mt_device_img2 = '{$mt_device_img2}' "; }
        else if($brandt['mt_device_img2']){ $sqlb_comm .= ", mt_device_img2 = '{$brandt['mt_device_img2']}' "; }

        if($mt_device_img3){ $sqlb_comm .= ", mt_device_img3 = '{$mt_device_img3}' "; }
        else if($brandt['mt_device_img3']){ $sqlb_comm .= ", mt_device_img3 = '{$brandt['mt_device_img3']}' "; }

        if($mt_device_img4){ $sqlb_comm .= ", mt_device_img4 = '{$mt_device_img4}' "; }
        else if($brandt['mt_device_img4']){ $sqlb_comm .= ", mt_device_img4 = '{$brandt['mt_device_img4']}' "; }

        if($mt_device_img5){ $sqlb_comm .= ", mt_device_img5 = '{$mt_device_img5}' "; }
        else if($brandt['mt_device_img5']){ $sqlb_comm .= ", mt_device_img5 = '{$brandt['mt_device_img5']}' "; }

        // 신규 등록
        $sqlb = "insert into brand_t set ";
        $sqlb .= $sqlb_comm;
        // echo $sqlb."<br>";
        $DB->db_query($sqlb);
        $brand_idx = $DB->insert_id();

        if(count($_POST['branch_idx'][$b])>0){
            // 지점 정보가 있을 때
            for($c=0; $c<count($_POST['branch_idx'][$b]); $c++){
                $branch_idx = $_POST['branch_idx'][$b][$c];
                $branch_name = $_POST['branch_name'][$b][$c];
                $room_num = $_POST['room_num'][$b][$c];

                if(!$branch_name && !$room_num){ continue; }

                $sqlc_comm = "brand_idx = '{$brand_idx}', ";
                $sqlc_comm .= "branch_name = '{$branch_name}', ";
                $sqlc_comm .= "room_num = '{$room_num}' ";

                $sqlc = "insert into branch_t set ";
                $sqlc .= $sqlc_comm;
                // echo $sqlc."<br>";
                $DB->db_query($sqlc);
            }
        }

    }
}

if($w==''){ p_alert("회원 정보가 등록 되었습니다.",$golink); }
else{ p_alert("회원 정보가 수정 되었습니다.",$golink); }

?>