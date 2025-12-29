<div id="wrap-navbar">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="subNav">
        <div class="container">
            <a class="navbar-brand" href="<?=CDN_HTTP_ENG?>"><img src="<?=MAIN_LOGO?>" alt="" /></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars ms-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                    <?
                    if(count($list_nav_depth1)>0){
                        foreach ($list_nav_depth1 as $navd1) {
                            $txt_act = '';
                            if($mn_num1==$navd1['m_order']){ $txt_act = 'active'; }

                            $sql_nav_depth2 = "select * from menu_t where depth = 2 and parent_idx = {$navd1['idx']} order by m_order ";
                            $list_nav_depth2 = $DB->select_query($sql_nav_depth2);
                            ?>
                            <li class="nav-item main-menu">
                            <div class="nav-link-sub <?= $txt_act ?>"><?= $navd1['m_name']?></div>
                            <?
                            if($navd1['idx']==3){
                                // Portflio 메뉴일 경우 카테고리 노출
                                $sql_cate = "select * from reference_cate_t order by c_order, idx ";
                                $list_cate = $DB->select_query($sql_cate);
                                if(count($list_cate)>0){
                                    // 카테고리가 있을 경우 노출
                                    echo '<ul class="nav-item sub-menu">';
                                    foreach ($list_cate as $cate){
                                        $url_cate = CDN_HTTP."/reference1_eng.php?cate=".$cate['cate_val'];
                                        ?>
                                        <li class="nav-item list-style-none">
                                            <a class="nav-link-sub under-menu" href="<?= $url_cate ?>" target="_self"><?= $cate['cate_view_eng'] ?></a>
                                        </li>
                                        <?
                                    }
                                    echo '</ul>';
                                }

                            }else if(count($list_nav_depth2)>0){
                                ?>
                                <ul class="nav-item sub-menu">
                                    <?
                                    foreach ($list_nav_depth2 as $navd2){
                                        ?>
                                        <li class="nav-item list-style-none">
                                            <a class="nav-link-sub under-menu" href="<?= $navd2['m_link_eng']?>" target="<?= $navd2['target']?>"><?= $navd2['m_name_eng']?></a>
                                        </li>
                                        <?
                                    }
                                    ?>
                                </ul>
                                <?
                            }
                            ?>

                            </li>
                            <?
                        }
                    }
                    ?>
                    <? include_once './inc/lang_site_en.php'; ?>
                </ul>
            </div>

        </div>
    </nav>
</div>
<!--
<script>
    $(function() { // ready
        $(".main-menu").on("hover", function() {
            $(".sub-menu").stop().slideDown();
        }).on("mouseleave", function() {
            $(".sub-menu").stop().slideUp();
        })
    });//메뉴 드롭다운 JS
	
	window.addEventListener('DOMContentLoaded', event => {

    // Navbar shrink function
    var navbarShrink = function () {
        const navbarCollapsible = document.body.querySelector('#subNav');
        if (!navbarCollapsible) {
            return;
        }
        if (window.scrollY === 0) {
            navbarCollapsible.classList.remove('navbar-shrink')
        } else {
            navbarCollapsible.classList.add('navbar-shrink')
        }

    };

    // Shrink the navbar 
    navbarShrink();

    // Shrink the navbar when page is scrolled
    document.addEventListener('scroll', navbarShrink);

    //  Activate Bootstrap scrollspy on the main nav element
    const mainNav = document.body.querySelector('#subNav');
    if (mainNav) {
        new bootstrap.ScrollSpy(document.body, {
            target: '#mainNav',
            rootMargin: '0px 0px -40%',
        });
    };

    // Collapse responsive navbar when toggler is visible
    const navbarToggler = document.body.querySelector('.navbar-toggler');
    const responsiveNavItems = [].slice.call(
        document.querySelectorAll('#navbarResponsive .nav-item')
    );
    responsiveNavItems.map(function (responsiveNavItem) {
        responsiveNavItem.addEventListener('click', () => {
            if (window.getComputedStyle(navbarToggler).display !== 'none') {
                navbarToggler.click();
            }
        });
    });

});
	


</script>
-->