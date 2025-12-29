<?php
include "../lib_inc.php";
$act = $_POST['act'];
$qstr = $_POST['qstr'];
$bo_table = "cate_quote_t";

if(count($_REQUEST['chk'])>0){
    for($a=0;$a<count($_REQUEST['chk']);$a++){
        $idx = $_REQUEST['chk'][$a];
        if($act=="mod"){
            $c_name_kor = $_REQUEST['c_name_kor'][$idx];
            $c_name_eng = $_REQUEST['c_name_eng'][$idx];
            $c_order = $_REQUEST['c_order'][$idx];
            $sql = "update {$bo_table} set c_name_kor = '{$c_name_kor}', c_name_eng = '{$c_name_eng}', c_order = '{$c_order}' where idx = '{$idx}' ";
            $DB->db_query($sql);
        }else if($act=="del"){
            $sql = "delete from {$bo_table} where idx = '{$idx}' ";
            $DB->db_query($sql);
        }
    }
}
gotourl('./cate_quote_list.php?'.$qstr);
?>