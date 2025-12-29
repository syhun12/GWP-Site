<?
$title = "비밀번호 찾기";
include_once("./inc/head.php");

// echo '<br><br><br><br><br><br><br><br><br>';
// mailer("DAEL", "taeho@gwpacific.com", "nappeni@daum.net", "test", "test");
?>

<div class="sub_pg a-page">
  <div class="container">
    <div class="find-pw account">
      <div class="row">
        <div class="col-lg lf">
          <div class="signin-lf">
            <img class="pc" src="./img/a_bg.png" alt="무인키오스 통합관리페이지 DAEL"/>
            <img class="m" src="./img/a_m_bg.png" alt="무인키오스 통합관리페이지 DAEL"/>
          </div>
        </div>
        <div class="col-lg rg">
            <div class="pw-rg">
              <div class="con-tit mb-5">
                <p class="tit_h1">비밀번호 찾기</p>
                <p class="gray fs_15 sub-txt">가입하신 계정정보를 입력해주세요.</p>
              </div>
              
              <div class="group mb-5">
                <div class="ip_wr ip_valid">
                    <div class="ip_tit">
                        <h5>이메일</h5>
                    </div>
                    <input type="text" id="mt_id" class="form-control" placeholder="이메일을 입력해 주세요.">
                  </div>
                  <div class="form-row">
                    <div class="col-4">
                      <a href="./login.php">
                        <button type="button" class="btn btn-outline-light btn-block">돌아가기</button>
                      </a>
                    </div>
                    <div class="col-8">
                      <button type="button" id="btn-schpw" class="btn btn-primary btn-block" onclick="sch_pw()">비밀번호 찾기</button>
                    </div>
                  </div>
              </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
    function validEmailCheck_findpw(obj) {
        const pattern = /^[0-9a-zA-Z]([-_.]?[0-9a-zA-Z])*@[0-9a-zA-Z]([-_.]?[0-9a-zA-Z])*.[a-zA-Z]{2,3}$/i;
        return (obj.match(pattern) != null);
    }

    function sch_pw(){
        const mt_id = $("#mt_id").val();
        if(!mt_id){ alert("이메일을 입력해주세요."); $("#mt_id").focus(); return false; }
        const result_chkmail = validEmailCheck_findpw(mt_id);
        if(result_chkmail!=true){ alert("이메일 형식에 맞게 입력해주세요."); $("#mt_id").focus(); return false; }

        $.ajax({
            type: "POST",
            url: hostname + "/get_ajax.php",
            data: {
                mode:'sch_pw',
                mt_id:mt_id,
            },
            cache: false,
            success: function(data){
                console.log(data);
                const result_code = parseInt(data);
                if(result_code==1){
                    // 게정을 찾기 못했을 때
                    $("#findPwErrorNotUser").modal('show');
                }else if(result_code==2){
                    // 게정을 찾기 못했을 때
                    $("#findPwSuccess").modal('show');
                    $("#btn-schpw").attr('disabled', true);
                }else{
                    console.log(data);
                }
            }
        });
    }
</script>


<? include_once("./inc/tail.php"); ?>

<?
$title = "모달";
include_once("./inc/modal.php");
?>
