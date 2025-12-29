<div id="wrap-navbar">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="<?=CDN_HTTP?>"><img src="<?=MAIN_LOGO?>" alt="" /></a>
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
                            <div class="nav-link <?= $txt_act ?>"><?= $navd1['m_name']?></div>
                            <?
                            if($navd1['idx']==3){
                                // Portflio 메뉴일 경우 카테고리 노출
                                $sql_cate = "select * from reference_cate_t order by c_order, idx ";
                                $list_cate = $DB->select_query($sql_cate);
                                if(count($list_cate)>0){
                                    // 카테고리가 있을 경우 노출
                                    echo '<ul class="nav-item sub-menu">';
                                    foreach ($list_cate as $cate){
                                        $url_cate = CDN_HTTP."/reference1.php?cate=".$cate['cate_val'];
                                        ?>
                                        <li class="nav-item list-style-none">
                                            <a class="nav-link under-menu" href="<?= $url_cate ?>" target="_self"><?= $cate['cate_view_kor'] ?></a>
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
                                            <a class="nav-link under-menu" href="<?= $navd2['m_link']?>" target="<?= $navd2['target']?>"><?= $navd2['m_name']?></a>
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
                    <li class="nav-item select-lang">
                        <select class="sel-lang" id="lang_site">
                            <option value="http://gwpacific.com/index.php">KOR</option>
                            <option value="http://gwpacific.com/index_eng.php">ENG</option>
                        </select>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</div>
<script>
/*    $(function () {
      let isOpen = false;

      $(".main-menu").on("mouseenter", function () {
        if (!isOpen) {
          $(".sub-menu").stop(true, true).slideDown(200);
          isOpen = true;
        }

        // 배경 흰색 + 글자 검정색 적용
        $("#mainNav").addClass("menu-hover-active");
      });

      $(".main-menu").on("mouseleave", function (e) {
        const to = e.relatedTarget;
        // 메뉴 전체 밖으로 벗어난 경우에만 닫기
        if (!$(this).has(to).length) {
          $(".sub-menu").stop(true, true).slideUp(200);
          $("#mainNav").removeClass("menu-hover-active");
          isOpen = false;
        }
      });
    });*/
/*    $(function () {
      const isDesktop = window.matchMedia("(min-width: 992px)").matches; // Bootstrap 기준 lg 이상

      if (isDesktop) {
        $(window).on("scroll", function () {
          if ($(this).scrollTop() > 50) {
            $("#mainNav")
              .addClass("navbar-scrolled navbar-light")
              .removeClass("navbar-dark");
          } else {
            $("#mainNav")
              .removeClass("navbar-scrolled navbar-light")
              .addClass("navbar-dark");
          }
        });
      }
    });*/


</script>
<script>
$(function () {
  const $mainNav = $("#mainNav");
  const $subMenus = $(".sub-menu");

  function isDesktop() {
    return window.innerWidth >= 992;
  }

  if (isDesktop()) {
    // PC 환경 - hover 시 전체 메뉴 열기
    $(".main-menu").on("mouseenter", function () {
      $subMenus.stop(true, true).slideDown(200);
      $mainNav.addClass("menu-hover-active");
    });

    $(".main-menu").on("mouseleave", function (e) {
      const to = e.relatedTarget;
      if (!$(this).has(to).length) {
        $subMenus.stop(true, true).slideUp(200);
        $mainNav.removeClass("menu-hover-active");
      }
    });

    // 스크롤 시 배경/텍스트 색상 전환
    $(window).on("scroll", function () {
      if ($(this).scrollTop() > 50) {
        $mainNav
          .addClass("navbar-scrolled navbar-light")
          .removeClass("navbar-dark");
      } else {
        $mainNav
          .removeClass("navbar-scrolled navbar-light")
          .addClass("navbar-dark");
      }
    });
  } else {
    // 모바일 아코디언 메뉴
    $subMenus.hide(); // 초기 숨김

    $(".main-menu > .nav-link").on("click", function (e) {
      e.preventDefault();
      const $targetSub = $(this).siblings(".sub-menu"); // 형제 요소로 정확히 탐색

      if ($targetSub.is(":visible")) {
        $targetSub.slideUp(200);
      } else {
        $(".sub-menu").slideUp(200);
        $targetSub.slideDown(200);
      }
    });
  }
});
</script>
