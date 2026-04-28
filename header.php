<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header" id="header">
  <div class="header__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
      <img src="<?php echo yasuragi_asset('images/logo.webp'); ?>" alt="やすらぎの里" width="185" height="36">
    </a>
    <nav class="header__nav">
      <a href="<?php echo esc_url(home_url('/firsttime/')); ?>" class="header__nav-link" data-nav="firsttime">はじめての方へ</a>
      <a href="<?php echo esc_url(home_url('/repeater/')); ?>" class="header__nav-link" data-nav="repeater">リピーターの方へ</a>
      <div class="header__nav-dropdown">
        <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="header__nav-link" data-nav="plans">プラン紹介</a>
        <div class="header__dropdown-menu">
          <a href="<?php echo esc_url(home_url('/program/')); ?>" class="header__dropdown-link">プログラム一覧</a>
          <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="header__dropdown-link">一日の過ごし方</a>
        </div>
      </div>
      <div class="header__nav-dropdown">
        <a href="<?php echo esc_url(home_url('/facility/')); ?>" class="header__nav-link" data-nav="facility">施設紹介</a>
        <div class="header__dropdown-menu">
          <a href="<?php echo esc_url(home_url('/honkan/')); ?>" class="header__dropdown-link">本館</a>
          <a href="<?php echo esc_url(home_url('/yojyokan/')); ?>" class="header__dropdown-link">養生館</a>
          <a href="<?php echo esc_url(home_url('/kogenkan/')); ?>" class="header__dropdown-link">高原館</a>
        </div>
      </div>
      <a href="<?php echo esc_url(home_url('/about/')); ?>" class="header__nav-link" data-nav="about">やすらぎの里について</a>
      <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="header__nav-link" data-nav="faq">よくある質問</a>
    </nav>
    <div class="header__right">
      <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="header__btn header__btn--calendar">
        <svg class="header__btn-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.84977 5.40522C3.37302 5.40522 2.98633 5.79188 2.98633 6.26866C2.98633 6.74566 3.37302 7.1321 3.84977 7.1321C4.32655 7.1321 4.7132 6.74566 4.7132 6.26866C4.71323 5.79188 4.32655 5.40522 3.84977 5.40522Z" fill="white"/>
          <path d="M7.99967 5.40522C7.52267 5.40522 7.13623 5.79188 7.13623 6.26866C7.13623 6.74566 7.52267 7.1321 7.99967 7.1321C8.47645 7.1321 8.86311 6.74566 8.86311 6.26866C8.86314 5.79188 8.47645 5.40522 7.99967 5.40522Z" fill="white"/>
          <path d="M12.1498 7.1321C12.6266 7.1321 13.0133 6.74566 13.0133 6.26866C13.0133 5.79185 12.6266 5.40522 12.1498 5.40522C11.673 5.40522 11.2864 5.79188 11.2864 6.26866C11.2863 6.74569 11.673 7.1321 12.1498 7.1321Z" fill="white"/>
          <path d="M3.84977 8.83969C3.37302 8.83969 2.98633 9.22638 2.98633 9.70313C2.98633 10.1799 3.37302 10.5666 3.84977 10.5666C4.32655 10.5666 4.7132 10.1799 4.7132 9.70313C4.71323 9.22638 4.32655 8.83969 3.84977 8.83969Z" fill="white"/>
          <path d="M7.99967 8.83969C7.52267 8.83969 7.13623 9.22638 7.13623 9.70313C7.13623 10.1799 7.52267 10.5666 7.99967 10.5666C8.47645 10.5666 8.86311 10.1799 8.86311 9.70313C8.86314 9.22638 8.47645 8.83969 7.99967 8.83969Z" fill="white"/>
          <path d="M12.1498 10.5666C12.6266 10.5666 13.0133 10.1799 13.0133 9.70316C13.0133 9.22638 12.6266 8.83972 12.1498 8.83972C11.673 8.83972 11.2864 9.22641 11.2864 9.70316C11.2863 10.1799 11.673 10.5666 12.1498 10.5666Z" fill="white"/>
          <path d="M3.84977 12.2745C3.37302 12.2745 2.98633 12.6612 2.98633 13.1379C2.98633 13.6147 3.37302 14.0013 3.84977 14.0013C4.32655 14.0013 4.7132 13.6147 4.7132 13.1379C4.71323 12.6611 4.32655 12.2745 3.84977 12.2745Z" fill="white"/>
          <path d="M7.99967 12.2745C7.52267 12.2745 7.13623 12.6612 7.13623 13.1379C7.13623 13.6147 7.52267 14.0013 7.99967 14.0013C8.47645 14.0013 8.86311 13.6147 8.86311 13.1379C8.86314 12.6611 8.47645 12.2745 7.99967 12.2745Z" fill="white"/>
          <path d="M12.1498 14.0013C12.6266 14.0013 13.0133 13.6147 13.0133 13.1379C13.0133 12.6612 12.6266 12.2745 12.1498 12.2745C11.673 12.2745 11.2864 12.6612 11.2864 13.1379C11.2863 13.6147 11.673 14.0013 12.1498 14.0013Z" fill="white"/>
          <path d="M3.70667 2.79053C4.00302 2.79053 4.2432 2.55034 4.2432 2.25403V0.536531C4.24317 0.240188 4.00298 0 3.70667 0C3.40986 0 3.16992 0.240188 3.16992 0.536531V2.25403C3.16992 2.55034 3.40986 2.79053 3.70667 2.79053Z" fill="white"/>
          <path d="M7.99988 2.79053C8.29623 2.79053 8.53642 2.55034 8.53642 2.25403V0.536531C8.53642 0.240188 8.29623 0 7.99988 0C7.70332 0 7.46313 0.240188 7.46313 0.536531V2.25403C7.46313 2.55034 7.70332 2.79053 7.99988 2.79053Z" fill="white"/>
          <path d="M13.2588 1.40309V2.254C13.2588 2.78644 12.8256 3.21984 12.2927 3.21984C11.7603 3.21984 11.3269 2.7864 11.3269 2.254V1.40309H8.96566V2.254C8.96566 2.78644 8.53226 3.21984 7.99985 3.21984C7.46694 3.21984 7.03379 2.7864 7.03379 2.254V1.40309H4.67257V2.254C4.67257 2.78644 4.23913 3.21984 3.70672 3.21984C3.17385 3.21984 2.74066 2.7864 2.74066 2.254V1.40309H0.55835V16H15.4415V1.40309H13.2588ZM14.5826 7.98615V11.4207V11.7066V15.1413H10.2895H10.0033H5.99635H5.71013H1.41701V11.7066V11.4207V7.98615V3.97897H5.71013H5.99635H10.0033H10.2895H14.5826V7.98615Z" fill="white"/>
          <path d="M12.2926 2.79053C12.5892 2.79053 12.8294 2.55034 12.8294 2.25403V0.536531C12.8294 0.240188 12.5892 0 12.2926 0C11.9963 0 11.7561 0.240188 11.7561 0.536531V2.25403C11.7561 2.55034 11.9963 2.79053 12.2926 2.79053Z" fill="white"/>
        </svg>
        カレンダーから予約
      </a>
      <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="header__btn header__btn--plan">
        <svg class="header__btn-icon" viewBox="0 0 18 16" fill="currentColor">
          <rect x="4" y="0" width="14" height="1.5"/>
          <rect x="0" y="0" width="1.5" height="1.5"/>
          <rect x="4" y="6" width="14" height="1.5"/>
          <rect x="0" y="6" width="1.5" height="1.5"/>
          <rect x="4" y="13" width="14" height="1.5"/>
          <rect x="0" y="13" width="1.5" height="1.5"/>
        </svg>
        プランから予約
      </a>
    </div>
    <button class="header__hamburger" id="header-hamburger" aria-label="メニューを開く">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="sp-menu" id="sp-menu">
  <div class="sp-menu__header">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="sp-menu__logo">
      <img src="<?php echo yasuragi_asset('images/logo.webp'); ?>" alt="やすらぎの里" width="175" height="34">
    </a>
    <button class="sp-menu__close" id="sp-menu-close" aria-label="メニューを閉じる">
      <span></span><span></span>
    </button>
  </div>
  <nav class="sp-menu__nav">
    <a href="<?php echo esc_url(home_url('/firsttime/')); ?>" class="sp-menu__link">はじめての方へ<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    <a href="<?php echo esc_url(home_url('/repeater/')); ?>" class="sp-menu__link">リピーターの方へ<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    <div class="sp-menu__group">
      <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="sp-menu__link">プラン紹介<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      <a href="<?php echo esc_url(home_url('/program/')); ?>" class="sp-menu__sublink">プログラム一覧</a>
      <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="sp-menu__sublink">一日の過ごし方</a>
    </div>
    <div class="sp-menu__group">
      <a href="<?php echo esc_url(home_url('/facility/')); ?>" class="sp-menu__link">施設紹介<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      <a href="<?php echo esc_url(home_url('/honkan/')); ?>" class="sp-menu__sublink">本館</a>
      <a href="<?php echo esc_url(home_url('/yojyokan/')); ?>" class="sp-menu__sublink">養生館</a>
      <a href="<?php echo esc_url(home_url('/kogenkan/')); ?>" class="sp-menu__sublink">高原館</a>
    </div>
    <a href="<?php echo esc_url(home_url('/about/')); ?>" class="sp-menu__link">やすらぎの里に<br>ついて<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="sp-menu__link">よくある質問<svg width="6" height="10" viewBox="0 0 6 10" fill="none"><path d="M1 1L5 5L1 9" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
  </nav>
  <div class="sp-menu__buttons">
    <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="sp-menu__btn sp-menu__btn--calendar">
      <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path d="M3.84977 5.40522C3.37302 5.40522 2.98633 5.79188 2.98633 6.26866C2.98633 6.74566 3.37302 7.1321 3.84977 7.1321C4.32655 7.1321 4.7132 6.74566 4.7132 6.26866C4.71323 5.79188 4.32655 5.40522 3.84977 5.40522Z" fill="white"/><path d="M7.99967 5.40522C7.52267 5.40522 7.13623 5.79188 7.13623 6.26866C7.13623 6.74566 7.52267 7.1321 7.99967 7.1321C8.47645 7.1321 8.86311 6.74566 8.86311 6.26866C8.86314 5.79188 8.47645 5.40522 7.99967 5.40522Z" fill="white"/><path d="M12.1498 7.1321C12.6266 7.1321 13.0133 6.74566 13.0133 6.26866C13.0133 5.79185 12.6266 5.40522 12.1498 5.40522C11.673 5.40522 11.2864 5.79188 11.2864 6.26866C11.2863 6.74569 11.673 7.1321 12.1498 7.1321Z" fill="white"/><path d="M3.84977 8.83969C3.37302 8.83969 2.98633 9.22638 2.98633 9.70313C2.98633 10.1799 3.37302 10.5666 3.84977 10.5666C4.32655 10.5666 4.7132 10.1799 4.7132 9.70313C4.71323 9.22638 4.32655 8.83969 3.84977 8.83969Z" fill="white"/><path d="M7.99967 8.83969C7.52267 8.83969 7.13623 9.22638 7.13623 9.70313C7.13623 10.1799 7.52267 10.5666 7.99967 10.5666C8.47645 10.5666 8.86311 10.1799 8.86311 9.70313C8.86314 9.22638 8.47645 8.83969 7.99967 8.83969Z" fill="white"/><path d="M12.1498 10.5666C12.6266 10.5666 13.0133 10.1799 13.0133 9.70316C13.0133 9.22638 12.6266 8.83972 12.1498 8.83972C11.673 8.83972 11.2864 9.22641 11.2864 9.70316C11.2863 10.1799 11.673 10.5666 12.1498 10.5666Z" fill="white"/><path d="M3.84977 12.2745C3.37302 12.2745 2.98633 12.6612 2.98633 13.1379C2.98633 13.6147 3.37302 14.0013 3.84977 14.0013C4.32655 14.0013 4.7132 13.6147 4.7132 13.1379C4.71323 12.6611 4.32655 12.2745 3.84977 12.2745Z" fill="white"/><path d="M7.99967 12.2745C7.52267 12.2745 7.13623 12.6612 7.13623 13.1379C7.13623 13.6147 7.52267 14.0013 7.99967 14.0013C8.47645 14.0013 8.86311 13.6147 8.86311 13.1379C8.86314 12.6611 8.47645 12.2745 7.99967 12.2745Z" fill="white"/><path d="M12.1498 14.0013C12.6266 14.0013 13.0133 13.6147 13.0133 13.1379C13.0133 12.6612 12.6266 12.2745 12.1498 12.2745C11.673 12.2745 11.2864 12.6612 11.2864 13.1379C11.2863 13.6147 11.673 14.0013 12.1498 14.0013Z" fill="white"/><path d="M3.70667 2.79053C4.00302 2.79053 4.2432 2.55034 4.2432 2.25403V0.536531C4.24317 0.240188 4.00298 0 3.70667 0C3.40986 0 3.16992 0.240188 3.16992 0.536531V2.25403C3.16992 2.55034 3.40986 2.79053 3.70667 2.79053Z" fill="white"/><path d="M7.99988 2.79053C8.29623 2.79053 8.53642 2.55034 8.53642 2.25403V0.536531C8.53642 0.240188 8.29623 0 7.99988 0C7.70332 0 7.46313 0.240188 7.46313 0.536531V2.25403C7.46313 2.55034 7.70332 2.79053 7.99988 2.79053Z" fill="white"/><path d="M13.2588 1.40309V2.254C13.2588 2.78644 12.8256 3.21984 12.2927 3.21984C11.7603 3.21984 11.3269 2.7864 11.3269 2.254V1.40309H8.96566V2.254C8.96566 2.78644 8.53226 3.21984 7.99985 3.21984C7.46694 3.21984 7.03379 2.7864 7.03379 2.254V1.40309H4.67257V2.254C4.67257 2.78644 4.23913 3.21984 3.70672 3.21984C3.17385 3.21984 2.74066 2.7864 2.74066 2.254V1.40309H0.55835V16H15.4415V1.40309H13.2588ZM14.5826 7.98615V11.4207V11.7066V15.1413H10.2895H10.0033H5.99635H5.71013H1.41701V11.7066V11.4207V7.98615V3.97897H5.71013H5.99635H10.0033H10.2895H14.5826V7.98615Z" fill="white"/><path d="M12.2926 2.79053C12.5892 2.79053 12.8294 2.55034 12.8294 2.25403V0.536531C12.8294 0.240188 12.5892 0 12.2926 0C11.9963 0 11.7561 0.240188 11.7561 0.536531V2.25403C11.7561 2.55034 11.9963 2.79053 12.2926 2.79053Z" fill="white"/></svg>
      カレンダーから予約
    </a>
    <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="sp-menu__btn sp-menu__btn--plan">
      <svg width="18" height="16" viewBox="0 0 18 16" fill="currentColor"><rect x="4" y="0" width="14" height="1.5"/><rect x="0" y="0" width="1.5" height="1.5"/><rect x="4" y="6" width="14" height="1.5"/><rect x="0" y="6" width="1.5" height="1.5"/><rect x="4" y="13" width="14" height="1.5"/><rect x="0" y="13" width="1.5" height="1.5"/></svg>
      プランから予約
    </a>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="sp-menu__btn sp-menu__btn--contact">
      <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M21.9461 2.32775C21.8547 1.86566 21.6485 1.42893 21.3477 1.06176C21.2866 0.984672 21.2227 0.916094 21.1529 0.846527C20.6177 0.308559 19.8733 0 19.1105 0L2.88939 0C2.11806 0 1.39262 0.300781 0.846699 0.846828C0.777605 0.91575 0.713539 0.985016 0.650117 1.06455C0.350625 1.43017 0.145363 1.8663 0.0561172 2.32904C0.0188203 2.51075 0 2.69904 0 2.88952L0 14.2821C0 14.6785 0.0805235 15.0644 0.240152 15.4313C0.378297 15.7572 0.587898 16.0661 0.846527 16.3246C0.911668 16.3894 0.976379 16.4492 1.04547 16.5075C1.56256 16.9357 2.21732 17.1714 2.88939 17.1714L19.1105 17.1714C19.7869 17.1714 20.4411 16.9348 20.9568 16.5028C21.0257 16.447 21.0896 16.3885 21.1535 16.3246C21.4035 16.0748 21.6022 15.7879 21.745 15.4715L21.7638 15.4263C21.9205 15.0664 22 14.6817 22 14.2822L22 2.88952C22 2.70153 21.9819 2.512 21.9461 2.32775ZM1.4963 1.84405C1.53716 1.78423 1.58933 1.72283 1.65589 1.65576C1.98627 1.32554 2.42443 1.14383 2.88935 1.14383L19.1105 1.14383C19.5795 1.14383 20.0178 1.32584 20.3445 1.6564C20.4009 1.71342 20.4548 1.77671 20.5018 1.83996L20.6259 2.00668L11.9677 9.55268C11.7007 9.78669 11.3571 9.91547 10.9999 9.91547C10.6462 9.91547 10.3028 9.78699 10.0327 9.55298L1.38316 2.00883L1.4963 1.84405ZM1.14963 14.3827C1.14495 14.3517 1.14387 14.3172 1.14387 14.2821L1.14387 3.12542L7.86289 8.98683L1.21168 14.7859L1.14963 14.3827ZM19.9761 15.7975C19.7161 15.9476 19.4166 16.0272 19.1105 16.0272L2.88939 16.0272C2.58315 16.0272 2.28379 15.9476 2.02391 15.7975L1.75201 15.6399L8.62426 9.651L9.37741 10.3061C9.82919 10.6983 10.4053 10.9145 11 10.9145C11.5968 10.9145 12.1739 10.6983 12.6253 10.3061L13.3782 9.6507L20.2481 15.6403L19.9761 15.7975ZM20.8558 14.2821C20.8558 14.3166 20.8552 14.3507 20.8508 14.3811L20.7913 14.7881L14.1372 8.98996L20.8558 3.12825L20.8558 14.2821Z" fill="white"/></svg>
      お問い合わせ
    </a>
  </div>
  <div class="sp-menu__phone">
    <div class="sp-menu__phone-row">
      <svg width="21" height="27" viewBox="0 0 24 27" fill="none"><path d="M4.99936 1.14416C3.14417 2.34735 2.77972 6.10831 3.48014 9.1736C4.02562 11.5607 5.18536 14.7628 7.14096 17.778C8.98065 20.6146 11.5473 23.1581 13.5044 24.6297C16.0175 26.5193 19.6001 27.7203 21.4553 26.5171C22.3934 25.9087 23.7871 24.2465 23.8507 23.9482L20.1134 18.1857C19.9097 17.8717 18.6325 18.1587 17.9837 18.5262C17.1084 19.0221 16.3024 20.3527 16.3024 20.3527C15.7023 20.6994 15.1996 20.354 14.1494 19.8706C12.8586 19.2767 11.4073 17.4314 10.2523 15.7601C9.19734 14.024 8.10431 11.9463 8.08849 10.5255C8.07546 9.36946 7.96504 8.76966 8.5264 8.36307C8.5264 8.36307 10.07 8.16975 10.8798 7.5729C11.4799 7.13036 12.2629 6.08126 12.0592 5.76717L9.31852 1.54136C9.13917 1.26482 8.32189 0.00467648 8.32189 0.00467648C8.02357 -0.0588684 5.93745 0.535764 4.99936 1.14416Z" fill="#352304"/></svg>
      <a href="tel:0557-55-2668" class="sp-menu__phone-number">0557-55-2668</a>
    </div>
    <span class="sp-menu__phone-hours">【 受付時間 9:00～19:00 】</span>
  </div>
  <div class="sp-menu__sns">
    <a href="#" class="sp-menu__sns-link" aria-label="LINE"><img src="<?php echo yasuragi_asset('images/sns-line.webp'); ?>" alt="LINE" width="36" height="36"></a>
    <a href="#" class="sp-menu__sns-link" aria-label="Facebook"><img src="<?php echo yasuragi_asset('images/sns-facebook.webp'); ?>" alt="Facebook" width="36" height="36"></a>
    <a href="#" class="sp-menu__sns-link" aria-label="Instagram"><img src="<?php echo yasuragi_asset('images/sns-instagram.webp'); ?>" alt="Instagram" width="36" height="36"></a>
    <a href="#" class="sp-menu__sns-link" aria-label="YouTube"><img src="<?php echo yasuragi_asset('images/sns-youtube.webp'); ?>" alt="YouTube" width="39" height="36"></a>
    <a href="#" class="sp-menu__sns-link" aria-label="note"><img src="<?php echo yasuragi_asset('images/sns-note.webp'); ?>" alt="note" width="34" height="34"></a>
  </div>
</div>
