<?php
include "../lib_inc.php";
$w = $_REQUEST['w'];
$idx = $_POST['idx'];
$qstr = $_POST['qstr'];
$h_year = $_POST['h_year'];
$h_month = $_POST['h_month'];
$upload_directory = '../data/uploads/history/';
$bo_table = 'txt_page_t';

$page = $_POST['page'];
$screen = $_POST['screen'];

$txt_ko = nl2br($_POST['txt_ko']);
$txt_ko = str_replace("'","&#39;",$txt_ko);
$txt_ko = str_replace('"','&#34;',$txt_ko);

$txt_en = nl2br($_POST['txt_en']);
$txt_en = str_replace("'","&#39;",$txt_en);
$txt_en = str_replace('"','&#34;',$txt_en);

if($w==''){
    $sql = "insert into {$bo_table} set ";
    $sql .= "page = '{$page}', ";
    $sql .= "screen = '{$screen}', ";
    $sql .= "txt_ko = '{$txt_ko}', ";
    $sql .= "txt_en = '{$txt_en}' ";
    $DB->db_query($sql);

    $idx = $DB->insert_id();

    $golink = './txt_page_list.php?'.$qstr;
    alert("페이지별 텍스트가 정상적으로 완료되었습니다.",$golink);

}else{
    $sql = "update {$bo_table} set ";
    $sql .= "page = '{$page}', ";
    $sql .= "screen = '{$screen}', ";
    $sql .= "txt_ko = '{$txt_ko}', ";
    $sql .= "txt_en = '{$txt_en}' ";
    $sql .= "where idx = {$idx} ";
    $DB->db_query($sql);

    $golink = './txt_page_form.php?w=u&idx='.$idx."&".$qstr;
    alert("페이지별 텍스트가 정상적으로 수정되었습니다.",$golink);
}
?>