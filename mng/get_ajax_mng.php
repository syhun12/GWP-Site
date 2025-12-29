<?php
include "../lib_inc.php";

switch ($_POST['mode']){
    case "del_history":
        $idx = $_REQUEST['idx'];
        $upload_dir = '../data/uploads/history/';

        $sql = "select * from history_t where idx = '{$idx}' ";
        $row = $DB->fetch_query($sql);

        if($row['h_img']){
            unlink($upload_dir.$row['h_img']);
        }

        $sql = "delete from history_t where idx = '{$idx}' ";
        $DB->db_query($sql);
        break;
    case "del_media":
        $idx = $_REQUEST['idx'];
        $upload_dir = '../data/uploads/media/';

        $sql = "select * from media_t where idx = '{$idx}' ";
        $row = $DB->fetch_query($sql);

        if($row['m_img']){
            unlink($upload_dir.$row['m_img']);
        }

        $sql = "delete from media_t where idx = '{$idx}' ";
        $DB->db_query($sql);
        break;
}
?>