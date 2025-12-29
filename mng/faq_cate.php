<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head.inc.php";
$chk_menu = '3';
$chk_sub_menu = '3';
include $_SERVER['DOCUMENT_ROOT'] . "/mng/head_menu.inc.php";
$bo_table = "faq_cate_t";
$n_limit = $n_limit_num;
$pg = $_GET['pg'];
$_colspan_txt = 8;

$sql = "select * from {$bo_table} order by cname asc ";
$list = $DB->select_query($sql);
$cnt_data = count($list);
$cnt_form = $cnt_data;
if($cnt_form<1){ $cnt_form = 1; }
?>
<style>
    .div-parent {
        margin-bottom: 10px;
    }
</style>
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">FAQ 카테고리</h4>

                        <div class="row no-gutters mb-2">
                            <div class="col-xl-3"></div>
                            <div class="col-xl-9">
                                <div class="float-right">
                                    <form method="get" name="frm_search" id="frm_search" action="<?= $php_self ?>" class="form-inline" onsubmit="return frm_search_chk(this);">

                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-info" value="저장" onclick="save_cate()" />
                                        </div>
                                        
                                        <div class="form-group mx-1">
                                            <input type="button" class="btn btn-primary btn_add_cate1" value="분류 추가" />
                                        </div>
                                    </form>
                                    <script type="text/javascript">
                                        function save_cate(){
                                            $("#fboardform").submit();
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>

                        <form name="fboardform" id="fboardform" action="./interest_prod_update.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" id="cnt_data" value="<?= $cnt_form ?>" />

                            <section id="anc_bo_basic">
                                <div class="tbl_frm01 tbl_wrap">
                                    <div class="wrap-interestprod-adm">

                                        <?
                                        if($cnt_data<1){
                                            // 저장된 대분류 데이터가 없을 때
                                            ?>
                                            <div class="div-body">
                                                <div class="div-parent d-flex">
                                                    <div class="td1">
                                                        <div class="d-table">
                                                            <div class="table-cell div-cname1">
                                                                <input type="text" class="form-control form-control-sm" name="cname[]" place>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="td2">
                                                        <input type="button" class="btn btn-danger btn_del_cate1" data-cnt="0" value="삭제">
                                                    </div>
                                                </div>
                                                <div class="wrap-div-child"></div>
                                            </div>
                                            <?
                                        }else{
                                            // 저장된 대분류 데이터가 있을 때
                                            $b = 0;
                                            foreach($list as $row){
                                                ?>
                                                <div class="div-body">
                                                    <div class="div-parent d-flex">
                                                        <div class="td1">
                                                            <div class="d-table">
                                                                <div class="table-cell div-cname1">
                                                                    <input type="text" class="form-control form-control-sm" name="cname[]" value="<?= $row['cname'] ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="td2"><input type="button" class="btn btn-danger btn_del_cate1" data-cnt="<?= $b ?>" value="삭제"></div>
                                                    </div>
                                                </div>
                                                <?
                                                $b++;
                                            }
                                        }
                                        ?>

                                    </div>
                                </div>
                            </section>

                        </form>

                        <script>
                            $(".btn_add_cate1").on("click", function (){
                                const cnt_data = parseInt($("#cnt_data").val());
                                const next_num = cnt_data+1;
                                let addtxt = '<div class="div-body">';
                                addtxt += '<div class="div-parent d-flex">';
                                addtxt += '<div class="td1">';
                                addtxt += '<div class="d-table">';
                                addtxt += '<div class="table-cell div-cname1">';
                                addtxt += '<input type="text" class="input_cname1 form-control form-control-sm" name="cname[]">';
                                addtxt += '</div>';
                                addtxt += '</div>';
                                addtxt += '</div>';
                                addtxt += '<div class="td2"><input type="button" class="btn btn-danger btn_del_cate1" data-cnt="'+next_num+'" value="삭제"></div>';
                                addtxt += '</div>';
                                addtxt += '</div>';

                                $("#cnt_data").val(next_num);
                                $(".wrap-interestprod-adm").append(addtxt);
                                
                            })

                            $(document).on("click", ".btn_del_cate1", function (){
                                const cnt_data = parseInt($("#cnt_data").val());
                                let next_num = cnt_data-1;
                                if(next_num<0){next_num = 0;}
                                $("#cnt_data").val(next_num);
                                $(this).closest(".div-body").remove();
                            })

                        </script>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    </script>
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/mng/foot.inc.php";
?>