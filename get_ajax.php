<?php
include "./lib_inc.php";

switch ($_POST['mode']){

    case "chg_cate1_contactus":
        $webtype = $_POST['webtype'];
        $cate1 = $_POST['cate1'];

        $sql = "select * from cate_quote_t where depth = 2 and parent_idx = '{$cate1}' order by c_order ";
        $clist2 = $DB->select_query($sql);
        if($webtype=='kor'){
            echo '<option value="">문의 항목을 선택해주세요.</option>';
        }else{
            echo '<option value="">Please select an item for your inquiry.</option>';
        }

        if(count($clist2)>0){
            foreach ($clist2 as $row){
                if($webtype=='kor'){
                    echo '<option value="'.$row['idx'].'">'.$row['c_name_kor'].'</option>';
                }else{
                    echo '<option value="'.$row['idx'].'">'.$row['c_name_eng'].'</option>';
                }

            }
        }

        break;
    case "chg_cate2_contactus":
        $webtype = $_POST['webtype'];
        $cate2 = $_POST['cate2'];

        $sql = "select * from cate_quote_t where idx = '{$cate2}' ";
        $row = $DB->fetch_assoc($sql);

        if($webtype=='kor'){
            echo str_replace("&#13;","",$row['c_con_placeholder']);
        }else{
            echo str_replace("&#13;","",$row['c_con_placeholder_en']);
        }

        break;

}