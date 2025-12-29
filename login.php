<?
$title = "로그인";
include_once("./inc/head.php");
?>

<div class="sub_pg a-page">
  <div class="container">
    <div class="signin account">
      <div class="row">
        <div class="col-lg lf">
          <div class="signin-lf">
            <img class="pc" src="./img/a_bg.png" alt="무인키오스 통합관리페이지 DAEL"/>
            <img class="m" src="./img/a_m_bg.png" alt="무인키오스 통합관리페이지 DAEL"/>
          </div>
        </div>
        <div class="col-lg rg">
            <div class="signin-rg">
                <form id="form_login" class="group" method="post" action="login_update.php">
                    <div class="con-tit">
                      <p class="tit_h1 mb-4">LOGIN</p>
                      <p class="sub-txt">최상의 서비스로 최고의 가치를 창출할 수 있도록 항상 (주)다엘 이 함께 하겠습니다.</p>
                    </div>
                    <div class="ip_wr ip_valid">
                        <div class="ip_tit">
                            <h5>이메일</h5>
                        </div>
                        <input type="text" name="mt_id" id="mt_id" class="form-control" placeholder="이메일을 입력해 주세요." />
                    </div>

                    <div class="ip_wr ip_invalid pw pw-input">
                        <div class="ip_tit">
                            <h5>비밀번호</h5>
                        </div>
                        <input type="password" name="mt_pwd" id="mt_pwd" class="form-control" placeholder="비밀번호를 입력해 주세요." />
                        <span class="eye" onclick="set_view_pwd('mt_pwd')"><i class="ri-eye-off-line"></i></span>
                    </div>
                    
                    <div class="form-group">
                        <div class="checks_wr">
                            <div class="checks">
                                <label>
                                    <input type="checkbox" name="autologin" value="1">
                                    <span class="ic_box"><i class="ri-check-line"></i></span>
                                    <div class="chk_p">
                                        <p>자동로그인</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="find">
                          <a href="./find_pw.php" class="find-txt">비밀번호 찾기</a>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block btn-login">로그인</button>
                </form>
                <p class="text-center fs_16">회원이 아니신가요? <a href="./signup.php" class="ml-3 link-signup">회원가입</a></p>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
    $("#form_login").on("submit", function(){
        const mt_id = $("#mt_id").val();
        const mt_pwd = $("#mt_pwd").val();
        const result_chk_email = validEmailCheck(mt_id);

        if(!mt_id){
            alert("아이디를 입력해주세요.");
            $("#mt_id").focus();
            return false;
        }else if(result_chk_email!=true){
            alert("이메일 형식에 맞게 입력해주세요.");
            $("#mt_id").focus();
            return false;
        }else if(!mt_pwd){
            alert("비밀번호를 입력해주세요.");
            $("#mt_pwd").focus();
            return false;
        }
    })
</script>

<? include_once("./inc/tail.php"); ?>