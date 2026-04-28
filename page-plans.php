<?php /* Template Name: プラン紹介 */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero hero--plans">
    <div class="hero__collage">
      <div class="hero__collage-item hero__collage-item--left">
        <img src="<?php echo yasuragi_asset('images/plans/hero-3.webp'); ?>" alt="" class="hero__collage-img">
      </div>
      <div class="hero__collage-item hero__collage-item--center">
        <img src="<?php echo yasuragi_asset('images/plans/hero-4.webp'); ?>" alt="" class="hero__collage-img">
      </div>
      <div class="hero__collage-item hero__collage-item--top-right">
        <img src="<?php echo yasuragi_asset('images/plans/hero-2.webp'); ?>" alt="" class="hero__collage-img">
      </div>
      <div class="hero__collage-item hero__collage-item--bottom-right">
        <img src="<?php echo yasuragi_asset('images/plans/hero-1.webp'); ?>" alt="" class="hero__collage-img">
      </div>
    </div>
    <div class="hero__gradient-overlay"></div>
    <div class="hero__title-area hero__title-area--plans">
      <h1 class="hero__title">プラン紹介</h1>
      <p class="hero__subtitle">Plan Introduction</p>
    </div>
  </section>

  <!-- ==================== ととのえる、旅 Section ==================== -->
  <section class="section totonoe" id="intro">
    <div class="container">
      <h2 class="totonoe__title">ととのえる、旅。</h2>
      <p class="totonoe__subtitle totonoe__subtitle--pc"><span class="totonoe__highlight">ととのう</span>って、こういうことかもしれない。</p>
      <p class="totonoe__subtitle totonoe__subtitle--sp"><span class="totonoe__highlight">ととのう</span>って、<br>こういうことかもしれない。<br><br>日常から少し離れて、<br>体と心を整える時間。</p>
      <div class="totonoe__gallery-wrap">
        <div class="totonoe__gallery">
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-1.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-2.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-3.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-4.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-5.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-6.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <!-- ループ用に複製 -->
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-1.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-2.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-3.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-4.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-5.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
          <div class="totonoe__image-wrap">
            <img src="<?php echo yasuragi_asset('images/plans/totonoe-6.webp'); ?>" alt="やすらぎの里の風景" class="totonoe__image">
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ==================== 自分に合った日程で Section ==================== -->
  <section class="section section--cream schedule" id="schedule">
    <div class="container">
      <div class="schedule__header">
        <h2 class="schedule__title">自分に合った日程で</h2>
        <p class="schedule__subtitle">ご自分に合った日程から選びたい方へ</p>
      </div>

      <div class="schedule__cards">
        <!-- Top Row: 3 cards -->
        <div class="schedule__row schedule__row--top">
          <a href="#plan-6nights" class="schedule__card">
            <img src="<?php echo yasuragi_asset('images/plans/schedule-6nights-new.webp'); ?>" alt="本館６泊プラン" class="schedule__card-bg">
            <div class="schedule__card-overlay"></div>
            <div class="schedule__card-content">
              <span class="schedule__card-sub">しっかり整えたい方へ</span>
              <div class="schedule__card-name-row">
                <span class="schedule__card-label">本館６泊プラン</span>
                <svg class="schedule__card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/>
                  <path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/>
                </svg>
              </div>
            </div>
            <svg class="schedule__card-line" width="100" height="1" viewBox="0 0 100 1" fill="none"><line x1="0" y1="0.5" x2="100" y2="0.5" stroke="white" stroke-width="1" stroke-dasharray="2 2"/></svg>
          </a>
          <a href="#plan-4nights" class="schedule__card">
            <img src="<?php echo yasuragi_asset('images/plans/schedule-4nights-new.webp'); ?>" alt="養生館４泊プラン" class="schedule__card-bg">
            <div class="schedule__card-overlay"></div>
            <div class="schedule__card-content">
              <span class="schedule__card-sub">自分のペースで整えたい方へ</span>
              <div class="schedule__card-name-row">
                <span class="schedule__card-label">養生館４泊プラン</span>
                <svg class="schedule__card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/>
                  <path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/>
                </svg>
              </div>
            </div>
            <svg class="schedule__card-line" width="100" height="1" viewBox="0 0 100 1" fill="none"><line x1="0" y1="0.5" x2="100" y2="0.5" stroke="white" stroke-width="1" stroke-dasharray="2 2"/></svg>
          </a>
          <a href="#plan-3nights" class="schedule__card">
            <img src="<?php echo yasuragi_asset('images/plans/schedule-3nights-new.webp'); ?>" alt="高原館３泊プラン" class="schedule__card-bg">
            <div class="schedule__card-overlay"></div>
            <div class="schedule__card-content">
              <span class="schedule__card-sub">週末で整えたい方へ</span>
              <div class="schedule__card-name-row">
                <span class="schedule__card-label">高原館３泊プラン</span>
                <svg class="schedule__card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/>
                  <path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/>
                </svg>
              </div>
            </div>
            <svg class="schedule__card-line" width="100" height="1" viewBox="0 0 100 1" fill="none"><line x1="0" y1="0.5" x2="100" y2="0.5" stroke="white" stroke-width="1" stroke-dasharray="2 2"/></svg>
          </a>
        </div>

        <!-- Bottom Row: 2 cards -->
        <div class="schedule__row schedule__row--bottom">
          <a href="#plan-2nights" class="schedule__card">
            <img src="<?php echo yasuragi_asset('images/plans/schedule-2nights-new.webp'); ?>" alt="２泊３日プラン" class="schedule__card-bg">
            <div class="schedule__card-overlay"></div>
            <div class="schedule__card-content">
              <span class="schedule__card-sub">まずは、少し整えてみたい方へ</span>
              <div class="schedule__card-name-row">
                <span class="schedule__card-label">２泊３日プラン</span>
                <svg class="schedule__card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/>
                  <path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/>
                </svg>
              </div>
            </div>
            <svg class="schedule__card-line" width="100" height="1" viewBox="0 0 100 1" fill="none"><line x1="0" y1="0.5" x2="100" y2="0.5" stroke="white" stroke-width="1" stroke-dasharray="2 2"/></svg>
          </a>
          <a href="#plan-1night" class="schedule__card">
            <img src="<?php echo yasuragi_asset('images/plans/schedule-1night-new.webp'); ?>" alt="土曜１泊プラン" class="schedule__card-bg">
            <div class="schedule__card-overlay"></div>
            <div class="schedule__card-content">
              <span class="schedule__card-sub">体験してみたい方へ</span>
              <div class="schedule__card-name-row">
                <span class="schedule__card-label">土曜１泊プラン</span>
                <svg class="schedule__card-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/>
                  <path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/>
                </svg>
              </div>
            </div>
            <svg class="schedule__card-line" width="100" height="1" viewBox="0 0 100 1" fill="none"><line x1="0" y1="0.5" x2="100" y2="0.5" stroke="white" stroke-width="1" stroke-dasharray="2 2"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== どれを選べばいいか迷ったら Section ==================== -->

  <!-- 本館６泊プラン -->
  <section class="section section--cream plan-block" id="plan-6nights">
    <div class="plan-block__inner">
      <div class="plan-block__header">
        <h2 class="plan-block__section-title">どれを選べばいいか<br class="sp-only">迷ったら</h2>
        <p class="plan-block__section-sub">今の自分に合う過ごし方を<br class="sp-only">選んでみてください。</p>
      </div>
      <div class="plan-block__hero">
        <img src="<?php echo yasuragi_asset('images/plans/plan-honkan6.webp'); ?>" alt="本館６泊プラン" class="plan-block__hero-img">
        <h3 class="plan-block__hero-title">本館６泊プラン</h3>
      </div>
      <div class="plan-block__content">
        <h4 class="plan-block__heading">しっかり整えたい方へ</h4>
        <p class="plan-block__desc">日常から離れ、体と心を深く整える時間です。<br>断食・養生食・温泉・施術・講座などすべてのプログラムが６泊７日の流れとして設計されています。<br><br>人生のリズムを整えなおしたい方へ。</p>
      </div>
      <a href="#" class="plan-block__cta" style="background-color: #d28361;">
        <span class="plan-block__cta-icon">
          <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="plan-block__cta-text">本館６泊プラン（日曜～６泊）</span>
      </a>
    </div>
  </section>

  <!-- 養生館４泊プラン -->
  <section class="section section--cream plan-block" id="plan-4nights">
    <div class="plan-block__inner">
      <div class="plan-block__hero">
        <img src="<?php echo yasuragi_asset('images/plans/plan-yojyokan4.webp'); ?>" alt="養生館４泊プラン" class="plan-block__hero-img">
        <h3 class="plan-block__hero-title">養生館４泊プラン</h3>
      </div>
      <div class="plan-block__content">
        <h4 class="plan-block__heading">自分のペースで整えたい方へ</h4>
        <p class="plan-block__desc">深い緑に包まれた、静かな空間。<br>何かをするためではなく、何もしない時間を過ごす場所。<br>風にあたりながら、ただ、ぼーっとする。<br><br>それだけで、少しずつ整っていきます。</p>
      </div>
      <a href="#" class="plan-block__cta" style="background-color: #d7ab55;">
        <span class="plan-block__cta-icon">
          <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="plan-block__cta-text">養生館４泊プラン（水曜～４泊）</span>
      </a>
    </div>
  </section>

  <!-- 高原館３泊プラン -->
  <section class="section section--cream plan-block" id="plan-3nights">
    <div class="plan-block__inner">
      <div class="plan-block__hero">
        <img src="<?php echo yasuragi_asset('images/plans/plan-kogenkan3.webp'); ?>" alt="高原館３泊プラン" class="plan-block__hero-img">
        <h3 class="plan-block__hero-title">高原館３泊プラン</h3>
      </div>
      <div class="plan-block__content">
        <h4 class="plan-block__heading">週末＋αで、整えたい方へ</h4>
        <p class="plan-block__desc">森の中で、静かに過ごす。<br>温泉に入り、ゆっくり眠る。<br>それだけで、少し軽くなる。<br><br>まずは、気軽に整えてみたい方へ。</p>
      </div>
      <a href="#" class="plan-block__cta" style="background-color: #cbb66f;">
        <span class="plan-block__cta-icon">
          <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="plan-block__cta-text">高原館３泊プラン（木曜～３泊）</span>
      </a>
    </div>
  </section>

  <!-- ２泊３日プラン -->
  <section class="section section--cream plan-block" id="plan-2nights">
    <div class="plan-block__inner">
      <div class="plan-block__hero">
        <img src="<?php echo yasuragi_asset('images/plans/plan-2nights.webp'); ?>" alt="２泊３日プラン" class="plan-block__hero-img">
        <h3 class="plan-block__hero-title">２泊３日プラン</h3>
      </div>
      <div class="plan-block__content">
        <h4 class="plan-block__heading">まずは、少し整えてみる。</h4>
        <p class="plan-block__desc">いきなり長い滞在は不安な方へ。<br>まずは短い滞在で、やすらぎの里を体験してみてください。<br>&nbsp;<br>養生館平日２泊（水曜～２泊）、<br>養生館週末２泊（金曜～２泊）、高原館２泊（金曜～２泊）</p>
      </div>
      <div class="plan-block__cta-group">
        <a href="#" class="plan-block__cta" style="background-color: #a5b98a;">
          <span class="plan-block__cta-icon">
            <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <span class="plan-block__cta-text">養生館平日２泊プラン（水曜～2泊）</span>
        </a>
        <a href="#" class="plan-block__cta" style="background-color: #a5b98a;">
          <span class="plan-block__cta-icon">
            <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <span class="plan-block__cta-text">養生館週末２泊プラン（金曜～2泊）</span>
        </a>
        <a href="#" class="plan-block__cta" style="background-color: #a5b98a;">
          <span class="plan-block__cta-icon">
            <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <span class="plan-block__cta-text">高原館２泊プラン（金曜～2泊）</span>
        </a>
      </div>
    </div>
  </section>

  <!-- 土曜１泊プラン -->
  <section class="section section--cream plan-block" id="plan-1night">
    <div class="plan-block__inner">
      <div class="plan-block__hero">
        <img src="<?php echo yasuragi_asset('images/plans/plan-1night-sat.webp'); ?>" alt="土曜１泊プラン" class="plan-block__hero-img">
        <h3 class="plan-block__hero-title">土曜１泊プラン</h3>
      </div>
      <div class="plan-block__content">
        <h4 class="plan-block__heading">まずは雰囲気を感じてみたい方へ</h4>
        <p class="plan-block__desc">どんな場所か、まずは体験してみたい方に。<br>ご家族やご友人と一緒の参加もおすすめです。<br><br>最初の一歩としての滞在です。</p>
      </div>
      <a href="#" class="plan-block__cta" style="background-color: #a5b98a;">
        <span class="plan-block__cta-icon">
          <svg width="25" height="25" viewBox="0 0 25 25" fill="none"><rect x="0.76" y="0.76" width="23.48" height="23.48" rx="11.59" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.89 6.84L16.79 12.74L10.89 18.64" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="plan-block__cta-text">本館体験プラン（土曜１泊）</span>
      </a>
    </div>
  </section>

  <!-- ==================== 各プランのスケジュール Section ==================== -->
  <section class="section plan-schedule" id="plan-schedule">
    <div class="plan-schedule__inner">
      <div class="plan-schedule__header">
        <h2 class="plan-schedule__title">各プランの<br class="sp-only">スケジュール</h2>
        <p class="plan-schedule__desc">やすらぎの里の滞在は、すべて"整う<br class="sp-only">流れ"として設計されています。<br>そのため、スタート日は決まっています。</p>
      </div>
      <div class="plan-schedule__chart">
        <img src="<?php echo yasuragi_asset('images/plans/schedule-chart.webp'); ?>" alt="各プランのスケジュール表" class="plan-schedule__chart-img">
      </div>
      <p class="plan-schedule__note">この流れに身をゆだねることで、無理なく整っていきます。</p>
    </div>
  </section>

  <!-- ==================== やすらぎの里の３つの施設 Section ==================== -->
  <section class="section facilities-overview">
    <div class="section__header">
      <h2 class="section__title">施設から選ぶこともできます</h2>
      <p class="section__subtitle">どの館を選んでも、整う流れの中で過ごすことに変わりはありません。</p>
    </div>

    <!-- Facility Cards -->
    <div class="facility-cards">
      <!-- 本館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/honkan/honkan-exterior.webp'); ?>" alt="本館外観" class="facility-card__image">
          <span class="facility-card__label">HONKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">本館</h3>
          <p class="facility-card__description" style="text-align: center;">しっかり整えたい方へ</p>
        </div>
      </article>

      <!-- 養生館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/common/2287-3414.webp'); ?>" alt="養生館外観" class="facility-card__image">
          <span class="facility-card__label">YOJYOKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">養生館</h3>
          <p class="facility-card__description" style="text-align: center;">自分のペースで整えたい方へ</p>
        </div>
      </article>

      <!-- 高原館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/common/2287-3421.webp'); ?>" alt="高原館外観" class="facility-card__image">
          <span class="facility-card__label">KOGENKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">高原館</h3>
          <p class="facility-card__description" style="text-align: center;">まずは、整えたい方へ</p>
        </div>
      </article>
    </div>
  </section>

  <!-- ==================== 食事コース Section ==================== -->
  <section class="section food-course" id="food-course">
    <div class="food-course__inner">
      <div class="food-course__header">
        <h2 class="food-course__title">自分に合った<br>食事のコースが<br class="sp-only">選べます</h2>
        <p class="food-course__subtitle">やすらぎの里では、体調や目的に合わせて、食事のコースを選ぶことができます。<br class="pc-only">今の自分に合った方法で、整えていきます</p>
      </div>

      <!-- Course 01: 断食コース -->
      <div class="food-course__block">
        <div class="food-course__block-header">
          <span class="food-course__block-num">01</span>
          <h3 class="food-course__block-title">断食コース</h3>
        </div>
        <div class="food-course__block-content">
          <div class="food-course__row">
            <div class="food-course__text-col">
              <p class="food-course__text">酵素ジュースやスムージー、お味噌汁を取りながら行う、ゆるやかな断食です。<br><br>食生活を一度リセットし、お腹を空っぽにすることで、頭も体もすっきりしていきます。 6泊で3日断食、4泊で2日断食、2泊で1日断食。無理のない形で進めていきます。</p>
              <p class="food-course__text-note">※70歳以上の方は、面談で養生食に変更になる場合があります。<br>その方にあった食事をご案内します。</p>
            </div>
            <div class="food-course__img-col">
              <img src="<?php echo yasuragi_asset('images/plans/course-fasting1.webp'); ?>" alt="断食コース" class="food-course__img">
            </div>
          </div>
          <div class="food-course__row">
            <div class="food-course__img-col">
              <img src="<?php echo yasuragi_asset('images/plans/course-fasting2.webp'); ?>" alt="回復食" class="food-course__img food-course__img--short">
            </div>
            <div class="food-course__text-col">
              <p class="food-course__text">断食のあとは、回復食をしっかり取ります。<br>体にやさしい食事で、安心して日常に戻ることができます。</p>
            </div>
          </div>
        </div>
        <a href="#" class="food-course__link">
          <svg class="food-course__link-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.9999 23.5896C18.4002 23.5896 23.5887 18.4012 23.5887 12.0009C23.5887 5.60057 18.4002 0.412109 11.9999 0.412109C5.5996 0.412109 0.411133 5.60057 0.411133 12.0009C0.411133 18.4012 5.5996 23.5896 11.9999 23.5896Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.8231 9.96875L11.9999 15.7919L6.17676 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <span class="food-course__link-text">断食について詳しく見る</span>
        </a>
      </div>

      <!-- Course 02: 養生食コース -->
      <div class="food-course__block">
        <div class="food-course__block-header">
          <span class="food-course__block-num">02</span>
          <h3 class="food-course__block-title">養生食コース</h3>
        </div>
        <div class="food-course__block-content">
          <div class="food-course__row">
            <div class="food-course__text-col">
              <p class="food-course__text">体質や体調に合わせた食事で、無理なく整えていくコースです。<br><br>玄米や野菜を中心とした食事で、代謝を整え、自然と体のバランスが整っていきます。<br>正しい食生活を身につけたい方、しっかり食べながら整えたい方、自然の中でゆっくり過ごしたい方におすすめです。</p>
            </div>
            <div class="food-course__img-col">
              <img src="<?php echo yasuragi_asset('images/plans/course-yojoshoku1.webp'); ?>" alt="養生食コース" class="food-course__img">
            </div>
          </div>
          <div class="food-course__row">
            <div class="food-course__img-col">
              <img src="<?php echo yasuragi_asset('images/plans/course-yojoshoku2.webp'); ?>" alt="養生食" class="food-course__img">
            </div>
            <div class="food-course__text-col">
              <p class="food-course__text">養生食コースは、下記の２つのコースから選ぶことができます。</p>
              <div class="food-course__sub-item">
                <span class="food-course__sub-bullet"></span>
                <span class="food-course__sub-label">養生食（約500kcal）</span>
              </div>
              <p class="food-course__text">普通量の養生食が食べられます。健康的な食事をしっかり食べたい方におすすめ。</p>
              <div class="food-course__sub-item">
                <span class="food-course__sub-bullet"></span>
                <span class="food-course__sub-label">半減食（約300kcal）</span>
              </div>
              <p class="food-course__text">養生食の半分量の食事です。少し軽めの食事で整えたい方、断食をしてみたいけど自信がないにおすすめします。</p>
            </div>
          </div>
        </div>
        <a href="#" class="food-course__link">
          <svg class="food-course__link-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.9999 23.5896C18.4002 23.5896 23.5887 18.4012 23.5887 12.0009C23.5887 5.60057 18.4002 0.412109 11.9999 0.412109C5.5996 0.412109 0.411133 5.60057 0.411133 12.0009C0.411133 18.4012 5.5996 23.5896 11.9999 23.5896Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.8231 9.96875L11.9999 15.7919L6.17676 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <span class="food-course__link-text">養生食について詳しく見る</span>
        </a>
      </div>
    </div>
  </section>

  <!-- ==================== どのコースを選んでも Section ==================== -->
  <section class="section food-course-outro" id="food-course-outro">
    <div class="food-course-outro__inner">
      <h2 class="food-course-outro__title"><span class="pc-only">どのコースを選んでも、<br>整う流れの中で過ごします</span><span class="sp-only">どのコースを<br>選んでも、<br>整う流れの中で<br>過ごします</span></h2>
      <p class="food-course-outro__subtitle">体に必要なものを取りながら、無理なく整えていく方法です。<br>すべておまかせで、整っていきます。</p>
    </div>
  </section>

  <!-- ==================== リンクカード Section ==================== -->
  <section class="section link-cards">
    <div class="link-cards__grid">
      <!-- プログラム一覧 -->
      <a href="<?php echo esc_url(home_url('/program/')); ?>" class="link-card">
        <div class="link-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/plans/link-program-new.webp'); ?>" alt="プログラム一覧" class="link-card__bg">
          <div class="link-card__content">
            <h3 class="link-card__title">プログラム一覧</h3>
            <div class="link-card__underline"></div>
            <span class="link-card__link">
              プログラム一覧を見る
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/><path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/></svg>
            </span>
          </div>
        </div>
        <p class="link-card__desc">やすらぎの里のプランに含まれるプログラムや<br class="pc-only">オプションで追加できるプログラム。</p>
      </a>

      <!-- どんな風に過ごすの？ -->
      <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="link-card">
        <div class="link-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/plans/link-daily-new.webp'); ?>" alt="どんな風に過ごすの？" class="link-card__bg">
          <div class="link-card__content">
            <h3 class="link-card__title">どんな風に過ごすの？</h3>
            <div class="link-card__underline"></div>
            <span class="link-card__link">
              １日の流れを見る
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="9.75" stroke="white" stroke-width="0.5"/><path d="M13.8477 9.84769C14.043 9.65243 14.043 9.33585 13.8477 9.14059L10.6657 5.95861C10.4705 5.76334 10.1539 5.76334 9.95861 5.95861C9.76334 6.15387 9.76334 6.47045 9.95861 6.66571L12.787 9.49414L9.95861 12.3226C9.76334 12.5178 9.76334 12.8344 9.95861 13.0297C10.1539 13.2249 10.4705 13.2249 10.6657 13.0297L13.8477 9.84769ZM6.49414 9.49414V9.99414H13.4941V9.49414V8.99414H6.49414V9.49414Z" fill="white"/></svg>
            </span>
          </div>
        </div>
        <p class="link-card__desc">やすらぎの里では、決まった流れの中で過ごします。<br class="pc-only">体を動かし、温泉に入り、静かな時間を過ごす。<br class="pc-only">気づいたら、整っている。</p>
      </a>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="section cta-new">
    <div class="cta-new__buttons">
      <a href="#" class="cta-new__btn cta-new__btn--web">
        <img src="<?php echo yasuragi_asset('images/plans/icon-web.svg'); ?>" alt="" class="cta-new__btn-icon">
        WEBで予約
      </a>
      <a href="tel:0557552660" class="cta-new__btn cta-new__btn--phone">
        <img src="<?php echo yasuragi_asset('images/plans/icon-phone.svg'); ?>" alt="" class="cta-new__btn-icon cta-new__btn-icon--phone">
        電話で予約
      </a>
    </div>
    <div class="cta-new__download">
      <p class="cta-new__download-label">３館のプランの特徴と違いが<br class="sp-only">ひと目でわかる</p>
      <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/plans/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<?php get_footer(); ?>
