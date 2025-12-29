<?php
include "../lib_inc.php";
$w = $_REQUEST['w'];
$idx = $_POST['idx'];
$qstr = $_POST['qstr'];
$upload_directory = '../data/uploads/media/';
$bo_table = 'media_t';

$lang = $_POST['lang'];

$m_subject = nl2br($_POST['m_subject']);
$m_subject = str_replace("'","&#39;",$m_subject);
$m_subject = str_replace('"','&#34;',$m_subject);

$m_media = nl2br($_POST['m_media']);
$m_media = str_replace("'","&#39;",$m_media);
$m_media = str_replace('"','&#34;',$m_media);

$m_link = $_POST['m_link'];

$m_img = '';
if($_FILES['m_img']['name']){
    if($w=="u"){
        $sqla = "select * from {$bo_table} where idx = '{$idx}' ";
        $rowa = $DB->fetch_assoc($sqla);
        if($rowa['m_img']){ unlink($upload_directory.$rowa['m_img']); }
    }
    $origin_name = $_FILES['m_img']['name'];
    $ext = substr($origin_name, strrpos($origin_name, '.') + 1);
    $file_name = "m_img".date("YmdHis").'.'.$ext;

    if(move_uploaded_file($_FILES['m_img']['tmp_name'], $upload_directory.$file_name)) {
        // 이미지 파일 저장 후,
        $m_img = $file_name;
    } else {
        alert("파일이 업로드 되지 않았습니다.","./media_form.php?".$qstr);
    }
}

if($w==''){
    $sql = "insert into {$bo_table} set ";
    $sql .= "lang = '{$lang}', ";
    $sql .= "m_subject = '{$m_subject}', ";
    $sql .= "m_media = '{$m_media}', ";
    if($m_img) {
        $sql .= "m_img = '{$m_img}', ";
    }
    $sql .= "m_link = '{$m_link}', ";
    $sql .= "m_datetime = NOW() ";
    $DB->db_query($sql);
    $idx = $DB->insert_id();

    $golink = './media_form.php?w=u&idx='.$idx;
    alert("언론보도 등록이 정상적으로 완료되었습니다.",$golink);

}else{
    $sql = "update {$bo_table} set ";
    $sql .= "lang = '{$lang}', ";
    $sql .= "m_subject = '{$m_subject}', ";
    $sql .= "m_media = '{$m_media}', ";
    if($m_img) {
        $sql .= "m_img = '{$m_img}', ";
    }
    $sql .= "m_link = '{$m_link}' ";
    $sql .= "where idx = {$idx} ";
    $DB->db_query($sql);

    $golink = './media_form.php?w=u&idx='.$idx."&".$qstr;
    alert("언론보도 수정이 정상적으로 완료되었습니다.",$golink);
}
?>