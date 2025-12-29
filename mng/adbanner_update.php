<?php
include "../lib_inc.php";
$upload_directory = '../data/adbanner/';
$ext_str = "jpg,jpeg,gif,png,JPG,JPEG,GIF,PNG";
$allowed_extensions = explode(',', $ext_str);

$bo_table = 'adbanner';
$act = $_POST['act'];
$idx = $_POST['idx'];
$a_file = '';

if($act=='seldel'){
    // 선택삭제

    if(count($_POST['chk'])>0){
        for($a=0;$a<count($_POST['chk']);$a++){
            $sqla = "select * from {$bo_table} where idx = '{$_POST['chk'][0]}' ";
            $rowa = $DB->fetch_assoc($sqla);
            if($rowa['a_file']){
                // 기존에 저장되어 있는 파일이 있을 경우 파일 삭제
                unlink($upload_directory.$rowa['a_file']);
            }

            $sql = "delete from {$bo_table} where idx = '{$_POST['chk'][0]}' ";
            $DB->db_query($sql);
        }

        $sql = "delete from {$bo_table} where idx = '{$idx}' ";
        $DB->db_query($sql);
        $sql = "select count(*) as cnt from {$bo_table} ";
        $row = $DB->fetch_query($sql);
        $sql = "ALTER TABLE {$bo_table} AUTO_INCREMENT={$row['cnt']} ";
        $DB->db_query($sql);

        p_alert("광고 배너가 삭제되었습니다.","./adbanner_list.php?".$_POST['qstr']);
    }


}else{
    $a_title = $_POST['a_title'];
    $a_link = $_POST['a_link'];
    $a_show = $_POST['a_show'];
    $a_order = $_POST['a_order'];
    $a_period1 = $_POST['a_period1'];
    $a_period2 = $_POST['a_period2'];

    $a_period2_temp = str_replace('-','',$a_period2);
    $a_period2_temp = str_replace(' ','',$a_period2_temp);

    if(date('Ymd')>$a_period2_temp){ $a_show = 'N'; }

    if(!$a_order){ $f_order = 0; }

    if($_FILES['a_file']['name']){
        $ext = substr($_FILES['a_file']['name'], strrpos($_FILES['a_file']['name'], '.') + 1);

        $file_name = "banner".date("YmdHis").'.'.$ext;
        if(!in_array($ext, $allowed_extensions)) {
            // 확장자 검사
            p_alert("업로드할 수 없는 확장자 입니다.","./adbanner_list.php?".$_POST['qstr']);
        }
        if(move_uploaded_file($_FILES['a_file']['tmp_name'], $upload_directory.$file_name)) {
            // 이미지 파일 저장 후,
            $tmpFilePath = $upload_directory.$file_name;

            if (getimagesize($tmpFilePath)){
                // 이미지 width, height 값 확인
                $imageInfo = getimagesize($tmpFilePath);
                $width = $imageInfo[0];
                $height = $imageInfo[1];
                // 이미지 용량 줄이기
                thumnail($upload_directory."/".$file_name, $file_name, $upload_directory."/", 400, 154);
                $a_file = $file_name;
            }
        } else {
            p_alert("파일이 업로드 되지 않았습니다.","./adbanner_list.php?".$_POST['qstr']);
        }
    }


    $sql_comm = "a_title = '{$a_title}', ";
    $sql_comm .= "a_link = '{$a_link}', ";
    if($a_file){ $sql_comm .= "a_file = '{$a_file}', "; }
    $sql_comm .= "a_order = '{$a_order}', ";
    $sql_comm .= "a_show = '{$a_show}', ";
    $sql_comm .= "a_period1 = '{$a_period1}', ";
    $sql_comm .= "a_period2 = '{$a_period2}', ";
    $sql_comm .= "a_datetime = now() ";

    if($act=='add'){
        $sql = "insert into {$bo_table} set ";
        $sql .= $sql_comm;
        $DB->db_query($sql);
        p_alert("광고 배너가 추가되었습니다.","./adbanner_list.php?".$_POST['qstr']);

    }else if($act=='mod'){
        if($a_file){
            // 새로운 파일이 첨부되었을 때
            $sqla = "select * from adbanner where idx = '{$idx}' ";
            $rowa = $DB->fetch_assoc($sqla);
            if($rowa['a_file']){
                // 기존에 저장되어 있는 파일이 있을 경우 파일 삭제
                unlink($upload_directory.$rowa['a_file']);
            }
        }

        $sql = "update {$bo_table} set ";
        $sql .= $sql_comm;
        $sql .= "where idx = '{$idx}' ";
        $DB->db_query($sql);
        p_alert("광고 배너가 수정되었습니다.","./adbanner_list.php?".$_POST['qstr']);

    }

}

?>