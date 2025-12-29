<?php echo "<!-- nav_test.php loaded -->"; ?>
<div id="wrap-navbar">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="<?=CDN_HTTP?>/assets/img/logo.png" alt="GW Pacific">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <i class="xi-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
                    <?php
                    if(count($list_nav_depth1)>0){
                        foreach ($list_nav_depth1 as $row) {
                            $sql_nav_depth2 = "select * from menu_t where parent_idx = '".$row['idx']."' order by m_order ";
                            $list_nav_depth2 = $DB->select_query($sql_nav_depth2);
                            ?>
                            <li class="nav-item <?php if(count($list_nav_depth2) > 0){ echo 'sub-menu'; } ?>">
                                <?php if(count($list_nav_depth2) > 0){ ?>
                                    <a class="nav-link" href="javascript:void(0);"><?= $row['m_name'] ?></a>
                                    <ul class="under-menu">
                                        <?php
                                        foreach ($list_nav_depth2 as $row2) {
                                            ?>
                                            <li><a class="nav-link-sub" href="<?= $row2['m_link'] ?>"><?= $row2['m_name'] ?></a></li>
                                            <?php
                                        }
                                        ?>
                                    </ul>
                                <?php } else { ?>
                                    <a class="nav-link" href="<?= $row['m_link'] ?>"><?= $row['m_name'] ?></a>
                                <?php } ?>
                            </li>
                            <?php
                        }
                    }
                    ?>
                    <li class="nav-item">
                        <select class="form-select sel-lang" id="lang_site">
                            <option value="kor" <?php if($_SESSION['_language'] == 'ko'){ echo 'selected'; } ?>>KOR</option>
                            <option value="eng" <?php if($_SESSION['_language'] == 'en'){ echo 'selected'; } ?>>ENG</option>
                        </select>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<script>
$(document).ready(function() {
    // 스크롤 시 네비게이션 바 스타일 변경
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('#mainNav').addClass('navbar-shrink');
        } else {
            $('#mainNav').removeClass('navbar-shrink');
        }
    });

    // 모바일 메뉴 토글
    $('.navbar-toggler').click(function() {
        $('#mainNav').toggleClass('bg-white');
        $('.nav-link').toggleClass('text-dark');
    });

    // 서브메뉴 토글
    $('.sub-menu > .nav-link').click(function(e) {
        e.preventDefault();
        $(this).next('.under-menu').slideToggle();
    });
});
</script>