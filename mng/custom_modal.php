<style>

</style>
<div class="modal note-modal" id="modal-default">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="title-modal" class="modal-title"></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" aria-hidden="true">×</button>
            </div>
        <?
        switch ($page_modal){
            case 'aaa':
                ?>

                <?
                break;
            case 'faq':
                ?>
                <div class="modal-body" style="padding-top: 0px;">
                    <form id="form1" method="post" target="hidden_ifrm" enctype="multipart/form-data">
                        <input type="hidden" name="act" id="act">
                        <input type="hidden" name="idx" id="idx">
                        <input type="hidden" name="qstr" id="qstr">

                        <div class="text-right d-none" id="faq-dt">작성일시 : </div>

                        <div style="margin-top: 10px;">분류</div>
                        <div style="margin-top: 10px;">
                            <select name="f_cname" id="f_cname" class="form-control form-control-sm" required>
                                <option value="">선택</option>
                                <?
                                $sqlz = "select * from faq_cate_t order by cname asc ";
                                $listz = $DB->select_query($sqlz);
                                if(count($listz)>0){
                                    foreach($listz as $rowz){
                                        ?>
                                        <option value="<?= $rowz['cname'] ?>"><?= $rowz['cname'] ?></option>
                                        <?
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div style="margin-top: 10px;">질문</div>
                        <div style="margin-top: 10px;">
                            <input type="text" name="f_subject" id="f_subject" class="form-control form-control-sm" required placeholder="질문을 작성해주세요." />
                            <!-- <textarea name="f_subject" id="f_subject" placeholder="질문을 작성해주세요." rows="5" class="form-control form-control-sm" required></textarea> -->
                        </div>

                        <div style="margin-top: 10px;">답변</div>
                        <div style="margin-top: 10px;"><textarea name="f_content" id="f_content" placeholder="답변을 작성해주세요." rows="5" class="form-control form-control-sm" required></textarea></div>

                        <div style="margin-top: 10px;">
                            <table cellspacing="0" cellpadding="0" style="width: 100%">
                                <tr>
                                    <td style="width: 120px;">노출 순위</td>
                                    <td>
                                        <input type="number" name="f_order" id="f_order" class="form-control form-control-sm" placeholder="숫자가 높을수록 우선 순위">
                                        <div style="font-size:14px;">* 노출순서가 높을수록 상위로 노출됩니다.</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>노출 여부</td>
                                    <td>
                                        <select name="f_show" id="f_show" class="form-control form-control-sm">
                                            <option value="Y">노출</option>
                                            <option value="N">비노출</option>
                                        </select>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <input type="button" class="btn btn-primary note-btn note-btn-primary note-image-btn" value="확인" onclick="submit_form1()">
                </div>
                <script>
                    $("#form1").on("submit", function (){
                        const f_cname = $("#f_cname").val();
                        const f_subject = $("#f_subject").val();
                        const f_content = $("#f_content").val();
                        if(!f_cname){ jalert("분류를 선택해주세요."); $("#f_cname").focus(); return false; }
                        if(!f_subject){ jalert("질문을 작성해주세요."); $("#f_subject").focus(); return false; }
                        if(!f_content){ jalert("답변을 작성해주세요."); $("#f_content").focus(); return false; }
                    })
                </script>
                <?
                break;

            case "adbanner":
                ?>
                <div class="modal-body" style="padding-top: 0px;">
                    <form id="form1" method="post" target="hidden_ifrm" enctype="multipart/form-data">
                        <input type="hidden" name="act" id="act">
                        <input type="hidden" name="idx" id="idx">
                        <input type="hidden" name="qstr" id="qstr">

                        <div class="text-right d-none" id="adbanner-dt">등록일시 : </div>

                        <div style="margin-top: 10px;">
                            <table cellspacing="0" cellpadding="0" style="width: 100%">
                                <tr>
                                    <td style="width: 120px;">제목</td>
                                    <td><input type="text" name="a_title" id="a_title" placeholder="제목" class="form-control form-control-sm" maxlength="100" required></td>
                                </tr>
                                <tr>
                                    <td style="width: 120px;">URL 연결</td>
                                    <td><input type="text" name="a_link" id="a_link" placeholder="https://" class="form-control form-control-sm" maxlength="255"></td>
                                </tr>
                                <tr>
                                    <td>광고 배너 첨부</td>
                                    <td>
                                        <div><input type="file" name="a_file" id="a_file" class="form-control form-control-sm" accept="image/*"></div>
                                        <div class="div-tip">* 광고 배너 사이즈 : 400px x 154px</div>
                                        <div class="div_afile"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>노출 순위</td>
                                    <td><input type="number" name="f_order" id="f_order" class="form-control form-control-sm" placeholder="숫자가 높을수록 우선 순위"></td>
                                </tr>
                                <tr>
                                    <td>노출 여부</td>
                                    <td>
                                        <select name="a_show" id="a_show" class="form-control form-control-sm">
                                            <option value="N">비노출</option>
                                            <option value="Y">노출</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr id="tr_a_period">
                                    <td>노출 기간</td>
                                    <td>
                                        <div id="div_a_period">
                                            <input type="text" name="a_period1" id="a_period1" class="form-control form-control-sm datepicker" placeholder="시작시간">
                                            <span> ~ </span>
                                            <input type="text" name="a_period2" id="a_period2" class="form-control form-control-sm datepicker" placeholder="마감시간">
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </form>
                </div>
                <script>
                    $("#a_show").on("change", function(){
                        const txtval = $(this).val();
                        if(txtval=='Y'){ $("#tr_a_period").show(); }
                        else{ $("#tr_a_period").hide(); }
                    })
                </script>

                <div class="modal-footer">
                    <input type="button" class="btn btn-primary note-btn note-btn-primary note-image-btn" value="확인" onclick="submit_form1()">
                </div>
                <script>
                    let startDate = '';

                    $("#form1").on("submit", function (){
                        const a_title = $("#a_title").val();
                        const a_link = $("#a_link").val();
                        const act = $("#act").val();
                        if(!a_title){ jalert("제목을 입력해주세요."); $("#a_title").focus(); return false; }
                        if(!a_link){ jalert("URL을 입력해주세요."); $("#a_link").focus(); return false; }
                        if(act!='mod'){
                            // 신규 등록일 때
                            const fileInput = document.getElementById("a_file");
                            if(!fileInput.files[0]){
                                // 파일을 첨부하지 않았을 경우
                                jalert("파일을 첨부해주세요.");
                                $("#a_file").focus();
                                return false;
                            }

                        }

                    })

                    $(function (){
                        $("#a_period1").datepicker({
                            dateFormat: "yy-mm-dd",
                            onSelect: function(selectedDate) {
                                let startDate = $(this).datepicker("getDate");
                                if (startDate !== null) {
                                    $("#a_period2").datepicker("option", "minDate", startDate);
                                }
                            }
                        });

                        $("#a_period2").datepicker({
                            dateFormat: "yy-mm-dd",
                        });
                    })
                </script>
                <?
                break;
        }
        ?>
        </div>
    </div>

</div>


<!-- common -->

<div class="modal fade" id="splinner_modal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="text-center">
                <div class="spinner-border m-5" role="status">
                </div>
            </div>
            <div class="text-center mb-5">
                <span class="text-secondary">처리중입니다. 잠시만 기다려주세요.</span>
            </div>
        </div>
    </div>
</div>