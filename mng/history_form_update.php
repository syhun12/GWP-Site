<?php
include "../lib_inc.php";
$w = $_REQUEST['w'];
$idx = $_POST['idx'];
$qstr = $_POST['qstr'];
$h_year = $_POST['h_year'];
$h_month = $_POST['h_month'];
$upload_directory = '../data/uploads/history/';
$bo_table = 'history_t';

$h_content = nl2br($_POST['h_content']);
$h_content = str_replace("'","&#39;",$h_content);
$h_content = str_replace('"','&#34;',$h_content);

$h_content_eng = nl2br($_POST['h_content_eng']);
$h_content_eng = str_replace("'","&#39;",$h_content_eng);
$h_content_eng = str_replace('"','&#34;',$h_content_eng);

$h_img = '';
if($_FILES['h_img']['name']){
    if($w=="u"){
        $sqla = "select * from {$bo_table} where idx = '{$idx}' ";
        $rowa = $DB->fetch_assoc($sqla);
        if($rowa['h_img']){ unlink($upload_directory.$rowa['h_img']); }
    }
    $origin_name = $_FILES['h_img']['name'];
    $ext = substr($origin_name, strrpos($origin_name, '.') + 1);
    $file_name = "h_img".date("YmdHis").'.'.$ext;

    if(move_uploaded_file($_FILES['h_img']['tmp_name'], $upload_directory.$file_name)) {
        // 이미지 파일 저장 후,
        $h_img = $file_name;
    } else {
        alert("파일이 업로드 되지 않았습니다.","./history_form.php?".$qstr);
    }
}

if($w==''){
    $sql = "insert into {$bo_table} set ";
    $sql .= "h_year = '{$h_year}', ";
    $sql .= "h_month = '{$h_month}', ";
    $sql .= "h_content = '{$h_content}', ";
    $sql .= "h_content_eng = '{$h_content_eng}', ";
    if($h_img) {
        $sql .= "h_img = '{$h_img}', ";
    }
    $sql .= "h_datetime = NOW() ";
    $DB->db_query($sql);

    $idx = $DB->insert_id();

    $golink = './history_form.php?w=u&idx='.$idx;
    alert("연혁 등록이 정상적으로 완료되었습니다.",$golink);

}else{
    $sql = "update {$bo_table} set ";
    $sql .= "h_year = '{$h_year}', ";
    $sql .= "h_month = '{$h_month}', ";
    $sql .= "h_content = '{$h_content}', ";
    $sql .= "h_content_eng = '{$h_content_eng}', ";
    if($h_img) {
        $sql .= "h_img = '{$h_img}', ";
    }
    $sql .= "h_datetime = NOW() ";
    $sql .= "where idx = {$idx} ";
    $DB->db_query($sql);

    $golink = './history_form.php?w=u&idx='.$idx."&".$qstr;
    alert("연혁 수정이 정상적으로 완료되었습니다.",$golink);
}
?>