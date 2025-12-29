<?php
include "../lib_inc.php";

$act = $_POST['act'];
$idx = $_POST['idx'];

if($act=='seldel'){
    // 선택삭제

    if(count($_POST['chk'])>0){
        for($a=0;$a<count($_POST['chk']);$a++){
            $sql = "delete from faq_t where idx = '{$_POST['chk'][$a]}' ";
            $DB->db_query($sql);
        }

        p_alert("Faq가 삭제되었습니다.","./faq_list.php?".$_POST['qstr']);
    }


}else{
    $f_cname = $_POST['f_cname'];
    $f_subject = nl2br($_POST['f_subject']);
    $f_subject = str_replace("'","&#39;",$f_subject);
    $f_subject = str_replace('"','&#34;',$f_subject);
    $f_content = nl2br($_POST['f_content']);
    $f_content = str_replace("'","&#39;",$f_content);
    $f_content = str_replace('"','&#34;',$f_content);
    $f_show = $_POST['f_show'];
    $f_order = $_POST['f_order'];
    if(!$f_order){ $f_order = 0; }
    
    $sql_comm = "f_cname = '{$f_cname}', ";
    $sql_comm .= "f_subject = '{$f_subject}', ";
    $sql_comm .= "f_content = '{$f_content}', ";
    $sql_comm .= "f_show = '{$f_show}', ";
    $sql_comm .= "f_order = '{$f_order}', ";
    $sql_comm .= "f_datetime = now() ";

    if($act=='add'){
        $sql = "insert into faq_t set ";
        $sql .= $sql_comm;
        $DB->db_query($sql);
        p_alert("Faq가 추가되었습니다.","./faq_list.php?".$_POST['qstr']);

    }else if($act=='mod'){
        $sql = "update faq_t set ";
        $sql .= $sql_comm;
        $sql .= "where idx = '{$idx}' ";
        $DB->db_query($sql);
        p_alert("Faq가 수정되었습니다.","./faq_list.php?".$_POST['qstr']);

    }

}

?>