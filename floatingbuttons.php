<?php
/* linkedin */
$sql = "select s_link from social_t where act = 'linkedin' ";
$row = $DB->fetch_assoc($sql);
$linkedin = $row['s_link'];

/* facebook 네이버로 변경 필요*/
$sql = "select s_link from social_t where act = 'facebook' ";
$row = $DB->fetch_assoc($sql);
$facebook = $row['s_link'];

/* youtube 주석처리됨 */
$sql = "select s_link from social_t where act = 'youtube' ";
$row = $DB->fetch_assoc($sql);
$youtube = $row['s_link'];

/* kakao 주석처리됨 */
$sql = "select s_link from social_t where act = 'kakao' ";
$row = $DB->fetch_assoc($sql);
$kakao = $row['s_link'];
?>
<div class="wrap-right-floating d-inline-block">

    

    <!--<? if($linkedin){ ?>
    <div class="mt-1">
        <a href="<?= $linkedin ?>" target="_blank">
            <button class="btn-circle-floating" style="background-color: #007ab9;">
                <div class="circle-floating">
                    <div class="d-table-cell v-align-middle"><i class="xi-linkedin"></i></div>
                </div>
            </button>
        </a>
    </div>
    <? } ?>-->

	<!--페이스북으로 변경 필요-->
	<!--<? if($youtube){ ?> 
    <div class="mt-1">
        <a href="<?= $youtube ?>" target="_blank">
            <button class="btn-circle-floating" style="background-color: #1E4996;">
                <div class="circle-floating">
                    <div class="d-table-cell v-align-middle"><i class="xi-facebook"></i></div>
                </div>
            </button>
        </a>
    </div>
    <? } ?>-->
	
	<!--네이버블로그로 변경 필요-->
    <!--<? if($facebook){ ?>
    <div class="mt-1"> 
        <a href="<?= $naver ?>" target="_blank">
            <button class="btn-circle-floating" style="background-color: #00DD57;">
                <div class="circle-floating">
                    <div class="d-table-cell v-align-middle"><i class="xi-naver"></i></div>
                </div>
            </button>
        </a>
    </div>
    <? } ?>-->

    

   <!-- <? if($kakao){ ?>
    <div class="mt-1">
        <a href="<?= $kakao ?>" target="_blank">
            <button class="btn-circle-floating" style="background-color: #ffe812;">
                <div class="circle-floating">
                    <div class="d-table-cell v-align-middle"><i class="xi-kakaotalk" style="color: #381f1f;"></i></div>
                </div>
            </button>
        </a>
    </div>
    <? } ?>-->

	<div>
        <a href="#page-top">
            <button class="btn-circle-floating" style="background-color: #00a0e9;">
                <div class="circle-floating">
                    <div class="d-table-cell v-align-middle"><i class="xi-arrow-up"></i></div>
                </div>
            </button>
        </a>
    </div>
</div>