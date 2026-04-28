<?php /* Template Name: お客様の声 - 体験記 */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="journal-hero">
    <div class="journal-hero__inner">
      <div class="journal-hero__text">
        <h1 class="journal-hero__title">お客様の声<br>／滞在記</h1>
        <p class="journal-hero__subtitle">Customer Reviews　／　Stay Report</p>
      </div>
    </div>
  </section>

  <!-- ==================== Breadcrumb ==================== -->
  <nav class="breadcrumb">
    <a href="<?php echo esc_url(home_url('/voice/')); ?>" class="breadcrumb__link">お客様の声</a>
    <svg class="breadcrumb__arrow" width="6" height="9" viewBox="0 0 6 9" fill="none">
      <path d="M1 1L4.5 4.5L1 8" stroke="#352304" stroke-width="1.5"/>
    </svg>
    <span class="breadcrumb__current">滞在記</span>
  </nav>

  <!-- ==================== Article Grid ==================== -->
  <section class="journal-grid-section">
    <div class="journal-grid">
      <a href="https://y-sato.com/voice/42337.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-1.webp'); ?>" alt="断食リトリートで見つけた自分に戻る時間">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">【ゲスト体験談】"断食リトリート"で見つけた「自分に戻る時間」</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2025年12月08日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/diary/42188.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-2.webp'); ?>" alt="まこるさんの体験記">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">まこるさんの「やすらぎの里・体験記」</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2025年11月18日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/voice/40707.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-3.webp'); ?>" alt="養生館ゲストの養生記">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">養生館ゲストの「養生記」</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2025年07月15日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/yasuraginosato/36664.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice/blog-3.webp'); ?>" alt="永野さんの断食体験記">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">永野さんの断食体験記</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2024年03月05日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/diary/30456.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-5.webp'); ?>" alt="PRESIDENTに掲載されました">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">「PRESIDENT」に掲載されました</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2022年03月14日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/experiences/17492.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-6.webp'); ?>" alt="男の断食リトリート">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">男の断食リトリート3泊4日一人旅</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2016年05月31日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/experiences/14733.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-7.webp'); ?>" alt="中島克也さんの体験談">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">中島克也さんの体験談</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2014年07月23日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/diary/23514.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice/blog-2.webp'); ?>" alt="めぐろのY子さんの断食体験">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">めぐろのY子さん「やすらぎの里」断食体験！</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2019年04月22日</p>
          </div>
        </div>
      </a>

      <a href="https://y-sato.com/voice/27340.html" class="journal-grid__card">
        <div class="journal-grid__thumb">
          <img src="<?php echo yasuragi_asset('images/voice-journal/article-9.webp'); ?>" alt="土曜日一泊プランの体験談">
        </div>
        <div class="journal-grid__text">
          <h3 class="journal-grid__title">土曜日一泊プランの体験談</h3>
          <div class="journal-grid__bottom">
            <div class="journal-grid__divider"></div>
            <p class="journal-grid__date">2020年12月10日</p>
          </div>
        </div>
      </a>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="section cta-new">
    <div class="cta-new__buttons">
      <a href="#" class="cta-new__btn cta-new__btn--web">
        <img src="<?php echo yasuragi_asset('images/about/icon-web.svg'); ?>" alt="" class="cta-new__btn-icon">
        WEBで予約
      </a>
      <a href="tel:0557552660" class="cta-new__btn cta-new__btn--phone">
        <img src="<?php echo yasuragi_asset('images/about/icon-phone.svg'); ?>" alt="" class="cta-new__btn-icon cta-new__btn-icon--phone">
        電話で予約
      </a>
    </div>
    <div class="cta-new__download">
      <p class="cta-new__download-label"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">各間やコースの特徴と<br>違いがひと目でわかる</span></p>
      <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/about/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<?php get_footer(); ?>
