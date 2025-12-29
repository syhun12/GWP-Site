<?php

    include $_SERVER['DOCUMENT_ROOT']."/lib_inc.php";

    if ($_POST['mt_id']=="") {
        alert("잘못된 접근입니다.");
    }
    if ($_POST['mt_pwd']=="") {
        alert("잘못된 접근입니다.");
    }

    $query = "select * from member_t where mt_id = '".$_POST['mt_id']."' ";
    $cnt = $DB->count_query($query);

    if ($cnt<1) {
        alert("잘못된 접근입니다.");
    } else {
        $row = $DB->fetch_query($query);

        $query2 = "select password('".$_POST['mt_pwd']."') as ps from dual";
        $row2 = $DB->fetch_query($query2);

        if($row['mt_pwd'] == $row2['ps']) {
            if($row['mt_level']<9){
                alert("관리자만 접속 가능합니다.");
            }

            unset($arr_query);
            $arr_query = array(
                'mt_last' => "now()",
            );

            $where_query = "idx = '".$row['idx']."'";

            $DB->update_query('member_t', $arr_query, $where_query);

            $_mt_idx = $_SESSION['_mt_idx'] = $row['idx'];
            $_mt_id = $_SESSION['_mt_id'] = $row['mt_id'];
            $_mt_name = $_SESSION['_mt_name'] = $row['mt_name'];
            $_mt_level = $_SESSION['_mt_level'] = $row['mt_level'];

            gotourl("./");
        } else {
            alert("아이디 및 비밀번호가 올바르지 않습니다.\\n\\n아이디, 비밀번호는 대문자, 소문자를 구분합니다.\\n\\n<Caps Lock>키가 켜져 있는지 확인하시고 다시 입력하십시오.");
        }
    }

    include $_SERVER['DOCUMENT_ROOT']."/tail.inc.php";
