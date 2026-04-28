<?php /* Template Name: お客様の声 */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/voice/hero-bg.webp'); ?>" alt="お客様の声" class="hero__image pc-only">
      <img src="<?php echo yasuragi_asset('images/voice/hero-bg-sp.webp'); ?>" alt="お客様の声" class="hero__image sp-only">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">お客様の声</h1>
      <p class="hero__subtitle">Guest Voice</p>
    </div>
  </section>

  <!-- ==================== お客様の声セクション ==================== -->
  <section class="voice-section">
    <h2 class="voice-section__title">お客様の声</h2>

    <div class="voice-testimonials">
      <!-- Card 1: イラスト左、写真右 -->
      <div class="voice-card">
        <div class="voice-card__illustration">
          <img src="<?php echo yasuragi_asset('images/voice/illustration-1.webp'); ?>" alt="40代 / 女性" class="voice-card__illust-img">
        </div>
        <div class="voice-card__photo">
          <img src="<?php echo yasuragi_asset('images/voice/testimonial-1.webp'); ?>" alt="お客様の声">
        </div>
        <div class="voice-card__bottom">
          <div class="voice-card__bottom-illust">
            <img src="<?php echo yasuragi_asset('images/voice/illustration-1.webp'); ?>" alt="" class="voice-card__bottom-illust-img">
          </div>
          <span class="voice-card__bottom-label">40代 ／ 女性</span>
        </div>
      </div>

      <!-- Card 2: 写真左、イラスト右（逆配置） -->
      <div class="voice-card voice-card--reverse">
        <div class="voice-card__illustration">
          <img src="<?php echo yasuragi_asset('images/voice/illustration-2.webp'); ?>" alt="40代 / 女性" class="voice-card__illust-img">
        </div>
        <div class="voice-card__photo">
          <img src="<?php echo yasuragi_asset('images/voice/testimonial-2.webp'); ?>" alt="お客様の声">
        </div>
        <div class="voice-card__bottom voice-card__bottom--reverse">
          <div class="voice-card__bottom-illust">
            <img src="<?php echo yasuragi_asset('images/voice/illustration-2.webp'); ?>" alt="" class="voice-card__bottom-illust-img">
          </div>
          <span class="voice-card__bottom-label">40代 ／ 女性</span>
        </div>
      </div>

      <!-- Card 3: イラスト左、写真右 -->
      <div class="voice-card">
        <div class="voice-card__illustration">
          <img src="<?php echo yasuragi_asset('images/voice/illustration-3.webp'); ?>" alt="50代 / 女性" class="voice-card__illust-img">
        </div>
        <div class="voice-card__photo">
          <img src="<?php echo yasuragi_asset('images/voice/testimonial-3.webp'); ?>" alt="お客様の声">
        </div>
        <div class="voice-card__bottom">
          <div class="voice-card__bottom-illust">
            <img src="<?php echo yasuragi_asset('images/voice/illustration-3.webp'); ?>" alt="" class="voice-card__bottom-illust-img">
          </div>
          <span class="voice-card__bottom-label">50代 ／ 女性</span>
        </div>
      </div>

      <!-- Card 4: 写真左、イラスト右（逆配置） -->
      <div class="voice-card voice-card--reverse">
        <div class="voice-card__illustration">
          <img src="<?php echo yasuragi_asset('images/voice/illustration-4.webp'); ?>" alt="60代 / 女性" class="voice-card__illust-img">
        </div>
        <div class="voice-card__photo">
          <img src="<?php echo yasuragi_asset('images/voice/testimonial-4.webp'); ?>" alt="お客様の声">
        </div>
        <div class="voice-card__bottom voice-card__bottom--reverse">
          <div class="voice-card__bottom-illust">
            <img src="<?php echo yasuragi_asset('images/voice/illustration-4.webp'); ?>" alt="" class="voice-card__bottom-illust-img">
          </div>
          <span class="voice-card__bottom-label">60代 ／ 女性</span>
        </div>
      </div>
    </div>

    <a href="<?php echo esc_url(home_url('/voice-comment/')); ?>" class="voice-btn-more">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12.0009 23.5877C18.4012 23.5877 23.5896 18.3992 23.5896 11.9989C23.5896 5.59862 18.4012 0.410156 12.0009 0.410156C5.60057 0.410156 0.412109 5.59862 0.412109 11.9989C0.412109 18.3992 5.60057 23.5877 12.0009 23.5877Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17.8221 9.96875L11.9989 15.7919L6.17578 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>すべて見る</span>
    </a>
  </section>

  <!-- ==================== 動画セクション ==================== -->
  <section class="voice-video-section">
    <div class="voice-video-section__header">
      <img src="<?php echo yasuragi_asset('images/voice/section-decoration.webp'); ?>" alt="" class="voice-section-decoration">
      <h2 class="voice-video-section__title">動画</h2>
    </div>

    <div class="voice-video-cards">
      <a href="https://www.youtube.com/watch?v=kRO8oPBeoZU" target="_blank" rel="noopener noreferrer" class="voice-video-card">
        <div class="voice-video-card__thumb">
          <img src="https://img.youtube.com/vi/kRO8oPBeoZU/maxresdefault.jpg" alt="美容家・宮本洋子さん">
          <div class="voice-video-card__play">
            <svg width="68" height="48" viewBox="0 0 68 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="68" height="48" rx="12" fill="rgba(255,0,0,0.85)"/>
              <path d="M45 24L27 34V14L45 24Z" fill="white"/>
            </svg>
          </div>
        </div>
        <h3 class="voice-video-card__title">美容家・宮本洋子さん「やすらぎの里で完全リセット」</h3>
        <div class="voice-video-card__divider"></div>
      </a>
      <a href="https://www.youtube.com/watch?v=X6A9J-G9lho" target="_blank" rel="noopener noreferrer" class="voice-video-card">
        <div class="voice-video-card__thumb">
          <img src="https://img.youtube.com/vi/X6A9J-G9lho/maxresdefault.jpg" alt="樺沢紫苑先生">
          <div class="voice-video-card__play">
            <svg width="68" height="48" viewBox="0 0 68 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect width="68" height="48" rx="12" fill="rgba(255,0,0,0.85)"/>
              <path d="M45 24L27 34V14L45 24Z" fill="white"/>
            </svg>
          </div>
        </div>
        <h3 class="voice-video-card__title">精神科医でベストセラー作家・樺沢紫苑先生のYouTube「体を整える重要性」</h3>
        <div class="voice-video-card__divider"></div>
      </a>
    </div>

    <a href="<?php echo esc_url(home_url('/voice-video/')); ?>" class="voice-btn-more">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12.0009 23.5877C18.4012 23.5877 23.5896 18.3992 23.5896 11.9989C23.5896 5.59862 18.4012 0.410156 12.0009 0.410156C5.60057 0.410156 0.412109 5.59862 0.412109 11.9989C0.412109 18.3992 5.60057 23.5877 12.0009 23.5877Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17.8221 9.96875L11.9989 15.7919L6.17578 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>すべて見る</span>
    </a>
  </section>

  <!-- ==================== 滞在記セクション ==================== -->
  <section class="voice-blog-section">
    <div class="voice-blog-section__header">
      <img src="<?php echo yasuragi_asset('images/voice/section-decoration.webp'); ?>" alt="" class="voice-section-decoration">
      <h2 class="voice-blog-section__title">滞在記</h2>
    </div>

    <div class="voice-blog-cards">
      <a href="https://y-sato.com/voice/42337.html" target="_blank" rel="noopener noreferrer" class="voice-blog-card">
        <div class="voice-blog-card__thumb">
          <img src="<?php echo yasuragi_asset('images/voice/blog-1.webp'); ?>" alt="断食リトリート体験談">
        </div>
        <div class="voice-blog-card__text">
          <h3 class="voice-blog-card__title">【ゲスト体験談】"断食リトリート"で見つけた「自分に戻る時間」</h3>
          <div class="voice-blog-card__bottom">
            <div class="voice-blog-card__divider"></div>
            <time class="voice-blog-card__date">2025年12月08日</time>
          </div>
        </div>
      </a>
      <a href="https://y-sato.com/yasuraginosato/36664.html" target="_blank" rel="noopener noreferrer" class="voice-blog-card">
        <div class="voice-blog-card__thumb">
          <img src="<?php echo yasuragi_asset('images/voice/blog-3.webp'); ?>" alt="永野さんの断食体験記">
        </div>
        <div class="voice-blog-card__text">
          <h3 class="voice-blog-card__title">永野さんの断食体験記</h3>
          <div class="voice-blog-card__bottom">
            <div class="voice-blog-card__divider"></div>
            <time class="voice-blog-card__date">2024年03月05日</time>
          </div>
        </div>
      </a>
      <a href="https://y-sato.com/diary/23514.html" target="_blank" rel="noopener noreferrer" class="voice-blog-card">
        <div class="voice-blog-card__thumb">
          <img src="<?php echo yasuragi_asset('images/voice/blog-2.webp'); ?>" alt="めぐろのY子さん体験談">
        </div>
        <div class="voice-blog-card__text">
          <h3 class="voice-blog-card__title">めぐろのY子さん「やすらぎの里」断食体験！</h3>
          <div class="voice-blog-card__bottom">
            <div class="voice-blog-card__divider"></div>
            <time class="voice-blog-card__date">2019年04月22日</time>
          </div>
        </div>
      </a>
    </div>

    <a href="<?php echo esc_url(home_url('/voice-journal/')); ?>" class="voice-btn-more">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12.0009 23.5877C18.4012 23.5877 23.5896 18.3992 23.5896 11.9989C23.5896 5.59862 18.4012 0.410156 12.0009 0.410156C5.60057 0.410156 0.412109 5.59862 0.412109 11.9989C0.412109 18.3992 5.60057 23.5877 12.0009 23.5877Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17.8221 9.96875L11.9989 15.7919L6.17578 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>すべて見る</span>
    </a>
  </section>

  <!-- ==================== CTA Section ==================== -->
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
      <p class="cta-new__download-label"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">各間やコースの特徴と<br>違いがひと目でわかる</span></p>
      <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<?php get_footer(); ?>
