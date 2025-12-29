<?php
include "../lib_inc.php";
$bo_table = "config_t";
$sqla = "select * from {$bo_table} where idx = '1' ";
$config = $DB->fetch_assoc($sqla);

$back_url = "./config_form.php";

$comp_name_kor = $_POST['comp_name_kor'];
$comp_name_eng = $_POST['comp_name_eng'];
$comp_addr_kor = $_POST['comp_addr_kor'];
$comp_addr_eng = $_POST['comp_addr_eng'];
$comp_boss_kor = $_POST['comp_boss_kor'];
$comp_boss_eng = $_POST['comp_boss_eng'];
$comp_tel = $_POST['comp_tel'];
$comp_tel_view = $_POST['comp_tel_view'];
$comp_email = $_POST['comp_email'];
$keyword = $_POST['keyword'];
$keyword_eng = $_POST['keyword_eng'];
$description = $_POST['description'];
$description_eng = $_POST['description_eng'];

$upload_directory = '../data/uploads/config/';

$comp_profile = '';
$comp_profile_origin = '';
$comp_profile_en = '';
$comp_profile_en_origin = '';

if($_FILES['comp_profile']['name']){
    if($config['comp_profile']){ unlink($upload_directory.$config['comp_profile']); }
    $origin_name = $_FILES['comp_profile']['name'];
    $ext = substr($origin_name, strrpos($origin_name, '.') + 1);
    $file_name = "introduction_".date("YmdHis").'.'.$ext;

    if(move_uploaded_file($_FILES['comp_profile']['tmp_name'], $upload_directory.$file_name)) {
        // 파일 저장 후,
        $comp_profile = $file_name;
        $comp_profile_origin = $origin_name;
    } else {
        alert("회사소개서(국문) 파일이 업로드 되지 않았습니다.",$back_url);
    }
}

if($_FILES['comp_profile_en']['name']){
    if($config['comp_profile_en']){ unlink($upload_directory.$config['comp_profile_en']); }
    $origin_name = $_FILES['comp_profile_en']['name'];
    $ext = substr($origin_name, strrpos($origin_name, '.') + 1);
    $file_name = "introduction_en_".date("YmdHis").'.'.$ext;

    if(move_uploaded_file($_FILES['comp_profile_en']['tmp_name'], $upload_directory.$file_name)) {
        // 파일 저장 후,
        $comp_profile_en = $file_name;
        $comp_profile_en_origin = $origin_name;
    } else {
        alert("회사소개서(영문) 파일이 업로드 되지 않았습니다.",$back_url);
    }
}

$sql = "update {$bo_table} set ";
$sql .= "comp_name_kor = '{$comp_name_kor}', ";
$sql .= "comp_name_eng = '{$comp_name_eng}', ";
$sql .= "comp_addr_kor = '{$comp_addr_kor}', ";
$sql .= "comp_addr_eng = '{$comp_addr_eng}', ";
$sql .= "comp_boss_kor = '{$comp_boss_kor}', ";
$sql .= "comp_boss_eng = '{$comp_boss_eng}', ";
$sql .= "comp_tel = '{$comp_tel}', ";
$sql .= "comp_tel_view = '{$comp_tel_view}', ";
$sql .= "comp_email = '{$comp_email}', ";
$sql .= "keyword = '{$keyword}', ";
$sql .= "keyword_eng = '{$keyword_eng}', ";
$sql .= "description = '{$description}', ";
$sql .= "description_eng = '{$description_eng}', ";
if($comp_profile){
    $sql .= "comp_profile = '{$comp_profile}', ";
    $sql .= "comp_profile_origin = '{$comp_profile_origin}', ";
}
if($comp_profile_en){
    $sql .= "comp_profile_en = '{$comp_profile_en}', ";
    $sql .= "comp_profile_en_origin = '{$comp_profile_en_origin}', ";
}
$sql .= "c_datetime = NOW() ";
$sql .= "where idx = 1 ";
$DB->db_query($sql);

alert("중요 정보가 정상적으로 수정되었습니다.",$back_url);
?>