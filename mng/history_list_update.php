<?php
include "../lib_inc.php";

$chk_ele = $_REQUEST['chk_ele'];
$qstr = $_REQUEST['qstr'];
if(count($chk_ele)>0){
    for($a=0; $a<count($chk_ele); $a++){
        $idx = $chk_ele[$a];
        $upload_dir = '../data/uploads/history/';

        $sql = "select * from history_t where idx = '{$idx}' ";
        $row = $DB->fetch_query($sql);

        if($row['h_img']){
            unlink($upload_dir.$row['h_img']);
        }

        $sql = "delete from history_t where idx = '{$idx}' ";
        $DB->db_query($sql);
    }
}
alert("선택하신 자료가 정상적으로 삭제 되었습니다.","./history_list.php?".$qstr);
?>