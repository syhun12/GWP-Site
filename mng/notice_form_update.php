<?php
include "../lib_inc.php";

$bo_table = "notice_t";
$w = $_POST['w'];
$idx = $_POST['idx'];
$qstr = $_POST['qstr'];

$n_subject = $_POST['n_subject'];
$n_subject = str_replace("'","&#39;",$n_subject);
$n_subject = str_replace('"','&#34;',$n_subject);
$n_content = nl2br($_POST['n_content']);
$n_content = str_replace("'","&#39;",$n_content);
$n_content = str_replace('"','&#34;',$n_content);
$n_show = $_POST['n_show'];
if(!$n_show){ $n_show = 'N'; }
$n_show_act = $_POST['n_show_act'];

$n_top = $_POST['n_top'];
$n_use_new = $_POST['n_use_new'];
$n_new_period1 = $_POST['n_new_period1'];
$n_new_period2 = $_POST['n_new_period2'];
if(!$n_use_new){
    $n_use_new = 'N';
    $n_new_period1 = '';
    $n_new_period2 = '';
}

$sql_common = "n_subject = '{$n_subject}', ";
$sql_common .= "n_content = '{$n_content}', ";
$sql_common .= "n_show = '{$n_show}', ";
$sql_common .= "n_show_act = '{$n_show_act}', ";
$sql_common .= "n_top = '{$n_top}', ";
$sql_common .= "n_use_new = '{$n_use_new}', ";
$sql_common .= "n_new_period1 = '{$n_new_period1}', ";
$sql_common .= "n_new_period2 = '{$n_new_period2}', ";
if($w==''){
    $sql_common .= "n_updatedt = now(), ";
    $sql_common .= "n_datetime = now() ";
    $sql = "insert into {$bo_table} set ";
    $sql .= $sql_common;
    $DB->db_query($sql);
    $idx = $DB->insert_id();

}else{
    $sql_common .= "n_updatedt = now() ";
    $sql = "update {$bo_table} set ";
    $sql .= $sql_common;
    $sql .= "where idx = '{$idx}' ";
    $DB->db_query($sql);

}
echo $sql;

// 공지사항 노출 계정 설정
if($n_show_act=='s'){
    if($_POST['show_members']){
        $show_members = explode(",",$_POST['show_members']);
        if(count($show_members)>0){
            $sql = "delete from notice_mb_t where n_idx = '{$idx}' ";
            $DB->db_query($sql);
            foreach ($show_members as $memb){
                if(!$memb){continue;}
                $sql = "insert into notice_mb_t set ";
                $sql .= "n_idx = '{$idx}', ";
                $sql .= "mt_id = '{$memb}' ";
                $DB->db_query($sql);
            }
        }
    }
}

if($w==''){
    p_alert('공지사항이 추가 되었습니다.',"./notice_list.php");
}else{
    p_alert('공지사항이 수정 되었습니다.',"./notice_form.php?w=u&idx=".$idx."&".$qstr);
}
?>