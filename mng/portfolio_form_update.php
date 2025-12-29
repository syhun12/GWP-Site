<?php
include "../lib_inc.php";
$w = $_REQUEST['w'];
$idx = $_POST['idx'];
$qstr = $_POST['qstr'];
$upload_directory = '../data/uploads/reference/';
$bo_table = 'reference_t';
$cate = $_REQUEST['cate'];
$r_order = $_REQUEST['r_order'];
$r_subject_kor = nl2br($_POST['r_subject_kor']);
$r_subject_kor = str_replace("'","&#39;",$r_subject_kor);
$r_subject_kor = str_replace('"','&#34;',$r_subject_kor);

$r_subject_eng = nl2br($_POST['r_subject_eng']);
$r_subject_eng = str_replace("'","&#39;",$r_subject_eng);
$r_subject_eng = str_replace('"','&#34;',$r_subject_eng);

$r_img = '';
$r_img_origin = '';
if($_FILES['r_img']['name']){
    if($w=="u"){
        $sqla = "select * from {$bo_table} where idx = '{$idx}' ";
        $rowa = $DB->fetch_assoc($sqla);
        if($rowa['r_img']){ unlink($upload_directory.$rowa['r_img']); }
    }
    $origin_name = $_FILES['r_img']['name'];
    $ext = substr($origin_name, strrpos($origin_name, '.') + 1);
    $file_name = "r_img".date("YmdHis").'.'.$ext;

    if(move_uploaded_file($_FILES['r_img']['tmp_name'], $upload_directory.$file_name)) {
        // 이미지 파일 저장 후,
        $r_img = $file_name;
        $r_img_origin = $_FILES['r_img']['name'];
    } else {
        alert("파일이 업로드 되지 않았습니다.","./media_form.php?".$qstr);
    }
}

if($w==''){
    $sql = "insert into {$bo_table} set ";
    $sql .= "cate = '{$cate}', ";
    $sql .= "r_subject_kor = '{$r_subject_kor}', ";
    $sql .= "r_subject_eng = '{$r_subject_eng}', ";
    $sql .= "r_order = '{$r_order}', ";
    if($r_img) {
        $sql .= "r_img = '{$r_img}', ";
        $sql .= "r_img_origin = '{$r_img_origin}', ";
    }
    $sql .= "r_datetime = NOW() ";
    $DB->db_query($sql);
    $idx = $DB->insert_id();

    $golink = './portfolio_form.php?w=u&idx='.$idx;
    alert("포트폴리오 등록이 정상적으로 완료되었습니다.",$golink);

}else{
    $sql = "update {$bo_table} set ";
    $sql .= "cate = '{$cate}', ";
    $sql .= "r_subject_kor = '{$r_subject_kor}', ";
    $sql .= "r_subject_eng = '{$r_subject_eng}', ";
    $sql .= "r_order = '{$r_order}', ";
    if($r_img) {
        $sql .= "r_img = '{$r_img}', ";
        $sql .= "r_img_origin = '{$r_img_origin}', ";
    }
    $sql .= "r_updatetime = NOW() ";
    $sql .= "where idx = {$idx} ";
    $DB->db_query($sql);

    $golink = './portfolio_form.php?w=u&idx='.$idx."&".$qstr;
    alert("포트폴리오 수정이 정상적으로 완료되었습니다.",$golink);
}
?>