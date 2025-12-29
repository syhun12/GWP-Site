<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/head.inc.php";
gotourl('/mng/config_form.php');
$chk_menu = '0';
$chk_sub_menu = '0';
include $_SERVER['DOCUMENT_ROOT']."/mng/head_menu.inc.php";
$n_limit = $n_limit_num;
$nowdate = date("Y-m-d");
?>
<div class="content-wrapper">
	<div class="row">
		<div class="col-xl-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">대시보드</h4>
                    <div class="mb-2">

                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
include $_SERVER['DOCUMENT_ROOT']."/mng/foot.inc.php";
?>