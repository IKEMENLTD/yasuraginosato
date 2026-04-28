<?php /* Template Name: お知らせ */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/hero/hero-main.webp'); ?>" alt="やすらぎの里 お知らせ" class="hero__image">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">お知らせ</h1>
      <p class="hero__subtitle">News</p>
    </div>
  </section>

  <!-- ==================== News Content ==================== -->
  <section class="section news-content" id="news">
    <div class="container container--wide">
      <div class="news-layout">
        <!-- Main Content -->
        <main class="news-main">
          <!-- Category Filter -->
          <div class="news-filter">
            <button class="news-filter__btn news-filter__btn--active" data-category="all">すべて</button>
            <button class="news-filter__btn" data-category="info">お知らせ</button>
            <button class="news-filter__btn" data-category="availability">空き状況</button>
            <button class="news-filter__btn" data-category="voice">お客様の声</button>
            <button class="news-filter__btn" data-category="campaign">キャンペーン</button>
          </div>

          <!-- News List -->
          <div class="news-list">
            <!-- Article 1 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3414.webp'); ?>" alt="直近の空き状況" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--availability">空き状況</span>
                    <time class="news-card__date" datetime="2025-01-15">2025年01月15日</time>
                  </div>
                  <h2 class="news-card__title">やすらぎの里・3館の直近の空き状況をお知らせします</h2>
                  <p class="news-card__excerpt">忙しすぎる都会を離れて、温泉三昧とマッサージで、心身をリセットしませんか。タイミングが合えば、直前の申し込みでも大丈夫です！</p>
                </div>
              </a>
            </article>

            <!-- Article 2 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3421.webp'); ?>" alt="年末年始特別プラン" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--campaign">キャンペーン</span>
                    <time class="news-card__date" datetime="2025-01-10">2025年01月10日</time>
                  </div>
                  <h2 class="news-card__title">年末年始特別プラン 7泊8日のご案内</h2>
                  <p class="news-card__excerpt">年末年始を楽しんだ後に無理なくリセット。特別な体験ではなく、日常を取り戻すための旅。それが、やすらぎの里での時間です。</p>
                </div>
              </a>
            </article>

            <!-- Article 3 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3414.webp'); ?>" alt="断食で脳スッキリ" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--voice">お客様の声</span>
                    <time class="news-card__date" datetime="2025-01-05">2025年01月05日</time>
                  </div>
                  <h2 class="news-card__title">高原館ゲスト体験談（解析編）・断食で脳スッキリ</h2>
                  <p class="news-card__excerpt">ゲストの皆さんから「断食したら頭がスッキリした」という声を頻繁に耳にします。これは、単なる気分的なものではありません。</p>
                </div>
              </a>
            </article>

            <!-- Article 4 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3421.webp'); ?>" alt="スタッフ募集" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--info">お知らせ</span>
                    <time class="news-card__date" datetime="2025-01-01">2025年01月01日</time>
                  </div>
                  <h2 class="news-card__title">スタッフ募集のお知らせ</h2>
                  <p class="news-card__excerpt">やすらぎの里では、一緒に働く仲間を募集しています。施術スタッフ、フロントスタッフなど、詳細は募集要項をご覧ください。</p>
                </div>
              </a>
            </article>

            <!-- Article 5 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3414.webp'); ?>" alt="お客様の声" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--voice">お客様の声</span>
                    <time class="news-card__date" datetime="2024-12-20">2024年12月20日</time>
                  </div>
                  <h2 class="news-card__title">何もしない時間が、こんなに必要だったんだと気づきました</h2>
                  <p class="news-card__excerpt">30代女性・自営業の方からいただいた体験談です。お腹とあたまを「空っぽ」にすることで、今まで感じたことのない心身の軽やかさを味わえたそうです。</p>
                </div>
              </a>
            </article>

            <!-- Article 6 -->
            <article class="news-card">
              <a href="#" class="news-card__link">
                <div class="news-card__image-wrap">
                  <img src="<?php echo yasuragi_asset('images/common/2287-3421.webp'); ?>" alt="温泉で脳をリフレッシュ" class="news-card__image">
                </div>
                <div class="news-card__content">
                  <div class="news-card__meta">
                    <span class="news-card__category news-card__category--info">お知らせ</span>
                    <time class="news-card__date" datetime="2024-12-15">2024年12月15日</time>
                  </div>
                  <h2 class="news-card__title">温泉や岩盤浴、サウナで脳をリフレッシュ</h2>
                  <p class="news-card__excerpt">温泉と岩盤浴、サウナで脳をリフレッシュ。脳疲労も解消されて集中力が蘇ります。断食と組み合わせることで、さらに効果的です。</p>
                </div>
              </a>
            </article>
          </div>

          <!-- Pagination -->
          <nav class="pagination" aria-label="ページネーション">
            <span class="pagination__item pagination__item--current" aria-current="page">1</span>
            <a href="#" class="pagination__item">2</a>
            <a href="#" class="pagination__item">3</a>
            <span class="pagination__ellipsis">...</span>
            <a href="#" class="pagination__item">10</a>
            <a href="#" class="pagination__next" aria-label="次のページ">
              <span>次へ</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 18l6-6-6-6"/>
              </svg>
            </a>
          </nav>
        </main>

        <!-- Sidebar -->
        <aside class="news-sidebar">
          <!-- Popular Articles -->
          <div class="sidebar-section">
            <h3 class="sidebar-section__title">人気記事</h3>
            <ul class="popular-list">
              <li class="popular-item">
                <a href="#" class="popular-item__link">
                  <span class="popular-item__rank">1</span>
                  <span class="popular-item__title">高原館ゲスト体験談・断食で脳スッキリ</span>
                </a>
              </li>
              <li class="popular-item">
                <a href="#" class="popular-item__link">
                  <span class="popular-item__rank">2</span>
                  <span class="popular-item__title">直近の空き状況をお知らせします</span>
                </a>
              </li>
              <li class="popular-item">
                <a href="#" class="popular-item__link">
                  <span class="popular-item__rank">3</span>
                  <span class="popular-item__title">年末年始特別プラン 7泊8日</span>
                </a>
              </li>
              <li class="popular-item">
                <a href="#" class="popular-item__link">
                  <span class="popular-item__rank">4</span>
                  <span class="popular-item__title">何もしない時間の大切さに気づきました</span>
                </a>
              </li>
              <li class="popular-item">
                <a href="#" class="popular-item__link">
                  <span class="popular-item__rank">5</span>
                  <span class="popular-item__title">温泉や岩盤浴で脳をリフレッシュ</span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Categories -->
          <div class="sidebar-section">
            <h3 class="sidebar-section__title">カテゴリ</h3>
            <ul class="category-list">
              <li class="category-item">
                <a href="#" class="category-item__link">
                  <span class="category-item__name">お知らせ</span>
                  <span class="category-item__count">24</span>
                </a>
              </li>
              <li class="category-item">
                <a href="#" class="category-item__link">
                  <span class="category-item__name">空き状況</span>
                  <span class="category-item__count">12</span>
                </a>
              </li>
              <li class="category-item">
                <a href="#" class="category-item__link">
                  <span class="category-item__name">お客様の声</span>
                  <span class="category-item__count">48</span>
                </a>
              </li>
              <li class="category-item">
                <a href="#" class="category-item__link">
                  <span class="category-item__name">キャンペーン</span>
                  <span class="category-item__count">8</span>
                </a>
              </li>
            </ul>
          </div>

          <!-- Voice Types -->
          <div class="sidebar-section">
            <h3 class="sidebar-section__title">お客様の声</h3>
            <ul class="voice-list">
              <li class="voice-item">
                <a href="#" class="voice-item__link">動画</a>
              </li>
              <li class="voice-item">
                <a href="#" class="voice-item__link">コメント</a>
              </li>
              <li class="voice-item">
                <a href="#" class="voice-item__link">滞在記</a>
              </li>
            </ul>
          </div>

          <!-- CTA Banner -->
          <div class="sidebar-cta">
            <p class="sidebar-cta__text">お客様の声や<br>体験談も多数</p>
            <a href="#" class="sidebar-cta__btn">体験談をもっと見る</a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="section cta" id="cta">
    <div class="container">
      <div class="cta__content">
        <h2 class="cta__title">心身をリセットする滞在へ</h2>
        <p class="cta__description">断食 × 温泉 × 自然の力で、<br>体の内側からスッキリ軽やかに。</p>
        <div class="cta__buttons">
          <a href="#" class="cta__btn cta__btn--primary">WEBで予約</a>
          <a href="tel:0557552660" class="cta__btn cta__btn--secondary">電話で相談</a>
        </div>
        <p class="cta__phone">TEL: 0557-55-2660（受付時間 8:30〜18:00）</p>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
