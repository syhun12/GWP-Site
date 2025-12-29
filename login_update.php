<?
include('./lib_inc.php');

$back_url = "./login.php";

if ($_POST['mt_id']=="") {
    alert("잘못된 접근입니다.");
    exit;
}
if ($_POST['mt_pwd']=="") {
    alert("잘못된 접근입니다.",$back_url);
    exit;
}

$query = "select * from member_t where mt_id = '".$_POST['mt_id']."' ";
$cnt = $DB->count_query($query);
if ($cnt<1) {
    alert("입력하신 계정의 가입 내역을 찾을 수 없습니다.",$back_url);
    exit;
} else {
    $row = $DB->fetch_query($query);

    $query2 = "select password('".$_POST['mt_pwd']."') as ps from dual";
    $row2 = $DB->fetch_query($query2);

    if($row['mt_pwd'] == $row2['ps']) {
        if($row['mt_level']==1){
            alert("탈퇴한 회원입니다. 접속이 불가능합니다.",$back_url);
            exit;
        }

        if($_POST['autologin']){
            // 한달간 자동로그인 유지
            setcookie("_mt_idx",$row['idx'],(time()+3600*24*30),"/");
            setcookie("_mt_id",$row['mt_id'],(time()+3600*24*30),"/");
            setcookie("_mt_name",$row['mt_name'],(time()+3600*24*30),"/");
            setcookie("_mt_level",$row['mt_level'],(time()+3600*24*30),"/");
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

        p_gotourl("./index.php");
    } else {
        alert("아이디 및 비밀번호가 올바르지 않습니다.\\n\\n아이디, 비밀번호는 대문자, 소문자를 구분합니다.\\n\\n<Caps Lock>키가 켜져 있는지 확인하시고 다시 입력하십시오.",$back_url);
    }
}
?>