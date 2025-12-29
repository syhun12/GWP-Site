<?php
include "../lib_inc.php";

$bo_table = "terms_t";
$arr1 = ['customer','privacy'];

$customer = $_POST['term_customer'];
$customer = str_replace("'","&#39;",$customer);
$customer = str_replace('"','&#34;',$customer);
$privacy = nl2br($_POST['term_privacy']);
$privacy = str_replace("'","&#39;",$privacy);
$privacy = str_replace('"','&#34;',$privacy);

if(count($arr1)>0){
    for ($a=0; $a<count($arr1); $a++){
        $act = $arr1[$a];
        $sql = "update {$bo_table} set ";
        if($act=='customer'){ $sql .= "t_content = '{$customer}', "; }
        else{ $sql .= "t_content = '{$privacy}', "; }
        $sql .= "t_datetime = now() ";
        $sql .= "where act = '{$arr1[$a]}' ";
        $DB->db_query($sql);
    }
}
p_alert('약관 내용이 수정되었습니다.');
