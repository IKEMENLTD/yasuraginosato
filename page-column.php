<?php /* Template Name: コラム */ ?>
<?php get_header(); ?>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero__bg">
        <img src="<?php echo yasuragi_asset('images/column/hero.webp'); ?>" alt="" class="hero__image">
        <div class="hero__overlay"></div>
      </div>
      <div class="hero__title-area">
        <h1 class="hero__title">コラム</h1>
        <p class="hero__subtitle">COLUMN</p>
      </div>
    </section>

    <!-- Category Filter (FAQページと同じスタイル) -->
    <div class="column-spacer">
      <nav class="column-tab-nav">
        <a href="#stay" class="column-tab-nav__item">
          <span class="column-tab-nav__text">滞在について</span>
          <svg class="column-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
            <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
          </svg>
        </a>
        <span class="column-tab-nav__divider"></span>
        <a href="#program" class="column-tab-nav__item">
          <span class="column-tab-nav__text">プログラムについて</span>
          <svg class="column-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
            <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
          </svg>
        </a>
        <span class="column-tab-nav__divider"></span>
        <a href="#facility" class="column-tab-nav__item">
          <span class="column-tab-nav__text">施設について</span>
          <svg class="column-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
            <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
          </svg>
        </a>
        <span class="column-tab-nav__divider"></span>
        <a href="#fasting" class="column-tab-nav__item">
          <span class="column-tab-nav__text">断食について</span>
          <svg class="column-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
            <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
          </svg>
        </a>
        <span class="column-tab-nav__divider"></span>
        <a href="#other" class="column-tab-nav__item">
          <span class="column-tab-nav__text">その他</span>
          <svg class="column-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
            <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
          </svg>
        </a>
      </nav>
    </div>

    <!-- Articles Section (Placeholder) -->
    <section class="articles">
      <div class="container">
        <div class="articles__placeholder">
          <p class="articles__placeholder-text">コラム記事は準備中です</p>
          <p class="articles__placeholder-subtext">近日公開予定</p>
        </div>
      </div>
    </section>

    <!-- CTA Section (プラン一覧ページと同じ) -->
    <section class="section cta-new">
      <div class="cta-new__buttons">
        <a href="#" class="cta-new__btn cta-new__btn--web">
          <img src="<?php echo yasuragi_asset('images/icon-web.svg'); ?>" alt="" class="cta-new__btn-icon">
          WEBで予約
        </a>
        <a href="tel:0557552660" class="cta-new__btn cta-new__btn--phone">
          <img src="<?php echo yasuragi_asset('images/icon-phone.svg'); ?>" alt="" class="cta-new__btn-icon cta-new__btn-icon--phone">
          電話で予約
        </a>
      </div>
      <div class="cta-new__download">
        <p class="cta-new__download-label">各館やコースの特徴と違いがひと目でわかる</p>
        <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-new__download-link">
          <img src="<?php echo yasuragi_asset('images/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
          資料ダウンロードはこちら
        </a>
      </div>
    </section>
  </main>

  <script>
    // Mobile menu toggle
    const menuToggle = document.querySelector('.header__menu-toggle');
    const nav = document.querySelector('.nav');

    if (menuToggle) {
      menuToggle.addEventListener('click', () => {
        nav.classList.toggle('is-open');
        menuToggle.classList.toggle('is-active');
      });
    }

  </script>

<?php get_footer(); ?>
