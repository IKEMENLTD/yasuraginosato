<?php /* Template Name: リピーターの方へ */ ?>
<?php get_header(); ?>

  <main>
    <!-- ==================== 1. Hero ==================== -->
    <section class="rp-hero">
      <div class="rp-hero__bg">
        <img src="<?php echo yasuragi_asset('images/repeater/hero.webp'); ?>" alt="" class="rp-hero__bg-image rp-hero__bg-image--pc">
        <img src="<?php echo yasuragi_asset('images/repeater/hero-sp.webp'); ?>" alt="" class="rp-hero__bg-image rp-hero__bg-image--sp">
      </div>
      <div class="rp-hero__gradient"></div>
      <div class="rp-hero__content">
        <h1 class="rp-hero__title">ふたたび、<br class="sp-br">やすらぎへ</h1>
        <p class="rp-hero__subtitle">Return to serenity</p>
      </div>
    </section>

    <!-- ==================== 2. おかえりなさい ==================== -->
    <section class="rp-welcome">
      <img src="<?php echo yasuragi_asset('images/repeater/wave-top-left.svg'); ?>" alt="" class="rp-welcome__wave rp-welcome__wave--top" aria-hidden="true">
      <img src="<?php echo yasuragi_asset('images/repeater/wave-bottom-right.svg'); ?>" alt="" class="rp-welcome__wave rp-welcome__wave--bottom" aria-hidden="true">
      <div class="rp-welcome__inner">
        <h2 class="rp-welcome__heading">おかえりなさい。<br>また、<span class="rp-accent">整え直す<br class="sp-br">時間を。</span></h2>
        <div class="rp-welcome__body">
          <p class="rp-welcome__text">少し整えたいときも、少し崩れてしまったときも。<br>ここは、いつでも戻ってこれる場所です。</p>
          <div class="rp-welcome__photo">
            <img src="<?php echo yasuragi_asset('images/repeater/welcome-photo.webp'); ?>" alt="" class="rp-welcome__photo-img">
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 3. 空き室表示について ==================== -->
    <section class="rp-availability">
      <div class="rp-availability__inner">
        <h2 class="rp-section-title">空き室表示について</h2>
        <p class="rp-availability__note">※空き室がある場合、カレンダーにはプランの開始日のみが表示されます。</p>
        <!-- PC用: 詳しく見るリンク+ボタン -->
        <a href="<?php echo esc_url(home_url('/availability/')); ?>" class="rp-availability__detail-link rp-availability__pc-only">
          <span>詳しく見る</span>
          <svg width="18" height="7" viewBox="0 0 18 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 3.5H17M17 3.5L11 0.5M17 3.5L11 6.5" stroke="#352304" stroke-width="1"/>
          </svg>
        </a>
        <a href="#" class="rp-btn-dark rp-availability__pc-only">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.0028 23.5877C18.4031 23.5877 23.5916 18.3992 23.5916 11.9989C23.5916 5.59862 18.4031 0.410156 12.0028 0.410156C5.60253 0.410156 0.414062 5.59862 0.414062 11.9989C0.414062 18.3992 5.60253 23.5877 12.0028 23.5877Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M17.8221 9.96875L11.9989 15.7919L6.17578 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>3館の空き室を見る</span>
        </a>
        <!-- SP用: インラインコンテンツ -->
        <div class="rp-availability__sp-content">
          <div class="rp-availability__calendar-wrap">
            <img src="<?php echo yasuragi_asset('images/repeater/calendar-sp.webp'); ?>" alt="カレンダー表示例" class="rp-availability__calendar-img">
          </div>
          <p class="rp-availability__explain">現在の予約画面では、<br>システムの都合上、1泊あたりの料金表示になっています。<br>ですが、実際は――</p>
          <img src="<?php echo yasuragi_asset('images/repeater/formula-sp.webp'); ?>" alt="表示金額 × 泊数 = 滞在料金" class="rp-availability__formula-img">
          <p class="rp-availability__result">となります。</p>
        </div>
      </div>
    </section>

    <!-- ==================== 4. いつものように、選べます ==================== -->
    <section class="rp-select">
      <img src="<?php echo yasuragi_asset('images/repeater/wave-select.svg'); ?>" alt="" class="rp-select__wave rp-select__wave--pc">
      <img src="<?php echo yasuragi_asset('images/repeater/wave-select-sp.svg'); ?>" alt="" class="rp-select__wave rp-select__wave--sp">
      <div class="rp-select__inner">
        <div class="rp-select__header">
          <h2 class="rp-section-title">いつものように、<br class="sp-br">選べます。</h2>
          <p class="rp-select__subtitle">「館」と「泊数」から、<br class="sp-br">すぐに選べます</p>
          <p class="rp-select__desc">迷わず、ここからお進みください。</p>
        </div>
        <div class="rp-select__cards">
          <!-- 本館 6泊 -->
          <div class="rp-plan-card">
            <div class="rp-plan-card__header">
              <span>本館</span><span>6泊</span>
            </div>
            <div class="rp-plan-card__body">
              <div class="rp-plan-card__image">
                <img src="<?php echo yasuragi_asset('images/repeater/card-honkan.webp'); ?>" alt="本館">
              </div>
              <div class="rp-plan-card__info">
                <div class="rp-plan-card__tags">
                  <span class="rp-plan-card__tag">日曜スタート</span>
                  <span class="rp-plan-card__duration">6泊7日</span>
                </div>
                <div class="rp-plan-card__subtitle">しっかり整えたい方向け</div>
                <p class="rp-plan-card__description">施術が充実、一番人気。</p>
              </div>
            </div>
            <a href="https://reserve.489ban.net/client/y-sato/0/plan/availability/room/stay?date=2026-03-11&roomTags[22889]=1&roomTags[22987]=1&searchTagMode=1#calForm" class="rp-plan-card__cta">
              <span>本館6泊の空室を見る</span>
              <span class="rp-plan-card__dot"></span>
            </a>
          </div>
          <!-- 養生館 4泊 -->
          <div class="rp-plan-card">
            <div class="rp-plan-card__header">
              <span>養生館</span><span>4泊</span>
            </div>
            <div class="rp-plan-card__body">
              <div class="rp-plan-card__image">
                <img src="<?php echo yasuragi_asset('images/repeater/card-yojyokan.webp'); ?>" alt="養生館">
              </div>
              <div class="rp-plan-card__info">
                <div class="rp-plan-card__tags">
                  <span class="rp-plan-card__tag">水曜スタート</span>
                  <span class="rp-plan-card__duration">4泊5日</span>
                </div>
                <div class="rp-plan-card__subtitle">落ち着いた和の環境</div>
                <p class="rp-plan-card__description">自分のペースで過ごしたい方へ</p>
              </div>
            </div>
            <a href="https://reserve.489ban.net/client/y-sato/0/plan/availability/room/stay?date=2026-03-11&roomTags[22891]=1&roomTags[22988]=1&searchTagMode=1#calForm" class="rp-plan-card__cta">
              <span>養生館4泊の空室を見る</span>
              <span class="rp-plan-card__dot"></span>
            </a>
          </div>
          <!-- 高原館 3泊 -->
          <div class="rp-plan-card">
            <div class="rp-plan-card__header">
              <span>高原館</span><span>3泊</span>
            </div>
            <div class="rp-plan-card__body">
              <div class="rp-plan-card__image">
                <img src="<?php echo yasuragi_asset('images/repeater/card-kogenkan.webp'); ?>" alt="高原館">
              </div>
              <div class="rp-plan-card__info">
                <div class="rp-plan-card__tags">
                  <span class="rp-plan-card__tag">木曜スタート</span>
                  <span class="rp-plan-card__duration">3泊4日</span>
                </div>
                <div class="rp-plan-card__subtitle">週末+αでリセット</div>
                <p class="rp-plan-card__description">週末で静かに整えたい方へ</p>
              </div>
            </div>
            <a href="https://reserve.489ban.net/client/y-sato/0/plan/availability/room/stay?date=2026-03-11&roomTags[22890]=1&roomTags[22989]=1&roomTags[22997]=1&searchTagMode=1#calForm" class="rp-plan-card__cta">
              <span>高原館3泊の空室を見る</span>
              <span class="rp-plan-card__dot"></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 5. お久しぶりの方へ ==================== -->
    <section class="rp-longabsent">
      <h2 class="rp-section-title">お久しぶりの方へ</h2>
      <div class="rp-longabsent__hero">
        <img src="<?php echo yasuragi_asset('images/repeater/nature-terrace.webp'); ?>" alt="" class="rp-longabsent__hero-img">
      </div>
      <div class="rp-longabsent__text">
        <p>久しぶりに来ると、<br>「ああ、こんな時間だったな」と思い出すはずです。<br>朝の澄んだ空気。自然の中を歩く時間。静かに眠れる夜。</p>
        <p>「何かを足す」のではなく、<br>もともとの自分に戻っていく時間。</p>
      </div>
      <div class="rp-timeline">
        <p class="rp-timeline__intro">初日から最終日まで<br>流れの中で自然に整っていく。</p>
        <!-- PC版タイムライングラフィック -->
        <div class="rp-timeline__graphic rp-timeline__graphic--pc">
          <div class="rp-timeline__track">
            <div class="rp-timeline__bar">
              <span class="rp-timeline__dot rp-timeline__dot--start"></span>
              <span class="rp-timeline__dot rp-timeline__dot--2"></span>
              <span class="rp-timeline__dot rp-timeline__dot--3"></span>
              <span class="rp-timeline__dot rp-timeline__dot--4"></span>
              <span class="rp-timeline__dot rp-timeline__dot--end"></span>
            </div>
            <div class="rp-timeline__gold-circles">
              <span class="rp-timeline__gold rp-timeline__gold--outer"></span>
              <span class="rp-timeline__gold rp-timeline__gold--inner"></span>
            </div>
            <div class="rp-timeline__arrow">
              <svg width="54" height="17" viewBox="0 0 54 17" fill="none">
                <line x1="27" y1="0" x2="27" y2="12" stroke="#EBC165" stroke-width="2" stroke-linecap="round"/>
                <line x1="0.5" y1="0.5" x2="7" y2="10.5" stroke="#EBC165" stroke-width="2" stroke-linecap="round"/>
                <line x1="53.5" y1="0.5" x2="47" y2="10.5" stroke="#EBC165" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
          </div>
          <div class="rp-timeline__labels">
            <span class="rp-timeline__label rp-timeline__label--start">初日</span>
            <span class="rp-timeline__label rp-timeline__label--end">最終日</span>
          </div>
        </div>
        <!-- SP版タイムライングラフィック -->
        <div class="rp-timeline__graphic rp-timeline__graphic--sp">
          <img src="<?php echo yasuragi_asset('images/repeater/timeline-sp.svg'); ?>" alt="" class="rp-timeline__graphic-img" width="72" height="566">
        </div>
        <h3 class="rp-timeline__flow">空っぽ→ゆるむ→満たされる</h3>
        <p class="rp-timeline__tagline">30年磨かれ続けた、<span class="rp-accent">感動体験</span></p>
      </div>
    </section>

    <!-- ==================== 6. 迷ったときの目安 ==================== -->
    <section class="rp-guide">
      <img src="<?php echo yasuragi_asset('images/repeater/wave-guide.svg'); ?>" alt="" class="rp-guide__wave">
      <div class="rp-guide__inner">
        <div class="rp-guide__header">
          <h2 class="rp-section-title">迷ったときの、<br class="sp-br">かんたん目安</h2>
          <p class="rp-guide__subtitle">どれを選べばいいか迷ったら</p>
        </div>
        <div class="rp-guide__cards">
          <div class="rp-guide-card">
            <div class="rp-guide-card__image">
              <img src="<?php echo yasuragi_asset('images/repeater/guide-honkan.webp'); ?>" alt="本館 6泊 - 一番人気の滞在">
            </div>
            <p class="rp-guide-card__caption">しっかり整えたい方へ</p>
          </div>
          <div class="rp-guide-card">
            <div class="rp-guide-card__image">
              <img src="<?php echo yasuragi_asset('images/repeater/guide-yojyokan.webp'); ?>" alt="養生館 4泊 - 落ち着く和風で">
            </div>
            <p class="rp-guide-card__caption">自分のペースで整えたい方へ</p>
          </div>
          <div class="rp-guide-card">
            <div class="rp-guide-card__image">
              <img src="<?php echo yasuragi_asset('images/repeater/guide-kogenkan.webp'); ?>" alt="高原館 3泊 - 週末で静かにリセット">
            </div>
            <p class="rp-guide-card__caption">週末で整えたい方へ</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 7. FAQ ==================== -->
    <section class="rp-faq">
      <div class="rp-faq__inner">
        <h2 class="rp-faq__title">よくある「リピーターの<br class="sp-br">方からの質問」</h2>
        <div class="rp-faq__list">
          <div class="rp-faq-item">
            <div class="rp-faq-item__q">
              <span class="rp-faq-item__label rp-faq-item__label--q">Q.</span>
              <span class="rp-faq-item__text">久しぶりでも参加できますか?</span>
            </div>
            <div class="rp-faq-item__a">
              <span class="rp-faq-item__label rp-faq-item__label--a">A.</span>
              <span class="rp-faq-item__text">もちろんです。<br class="sp-br">初参加の方も多いのでご安心ください。</span>
            </div>
          </div>
          <div class="rp-faq-item">
            <div class="rp-faq-item__q">
              <span class="rp-faq-item__label rp-faq-item__label--q">Q.</span>
              <span class="rp-faq-item__text">体力が落ちていて不安です</span>
            </div>
            <div class="rp-faq-item__a">
              <span class="rp-faq-item__label rp-faq-item__label--a">A.</span>
              <span class="rp-faq-item__text">無理のないプログラムに調整します。</span>
            </div>
          </div>
          <div class="rp-faq-item">
            <div class="rp-faq-item__q">
              <span class="rp-faq-item__label rp-faq-item__label--q">Q.</span>
              <span class="rp-faq-item__text">前と同じ感じで過ごせますか?</span>
            </div>
            <div class="rp-faq-item__a">
              <span class="rp-faq-item__label rp-faq-item__label--a">A.</span>
              <span class="rp-faq-item__text">はい。干渉しすぎない距離感も変わっていません。</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Closing Banner -->
      <div class="rp-closing">
        <div class="rp-closing__inner">
          <div class="rp-closing__image">
            <img src="<?php echo yasuragi_asset('images/repeater/closing-banner.webp'); ?>" alt="" class="rp-closing__img rp-closing__img--pc">
            <img src="<?php echo yasuragi_asset('images/repeater/closing-banner-sp.webp'); ?>" alt="" class="rp-closing__img rp-closing__img--sp">
            <div class="rp-closing__overlay"></div>
            <div class="rp-closing__text">
              <p class="rp-closing__quote">「空っぽで、満たされる」</p>
              <p class="rp-closing__copy">やすらぎの里は、体と心を整える<br>人生のピットインのような場所です。<br>また必要なときに帰ってきてください。</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 8. 予約ボタン ==================== -->
    <section class="rp-reserve">
      <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="rp-reserve__btn rp-reserve__btn--orange">
        <svg width="27" height="29" viewBox="0 0 27 29" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5.96586 9.79688C5.10175 9.79688 4.40088 10.4977 4.40088 11.3619C4.40088 12.2264 5.10175 12.9268 5.96586 12.9268C6.83002 12.9268 7.53084 12.2264 7.53084 11.3619C7.5309 10.4977 6.83002 9.79688 5.96586 9.79688Z" fill="white"/><path d="M13.4878 9.79688C12.6233 9.79688 11.9229 10.4977 11.9229 11.3619C11.9229 12.2264 12.6233 12.9268 13.4878 12.9268C14.352 12.9268 15.0528 12.2264 15.0528 11.3619C15.0529 10.4977 14.352 9.79688 13.4878 9.79688Z" fill="white"/><path d="M21.0093 12.9268C21.8735 12.9268 22.5743 12.2264 22.5743 11.3619C22.5743 10.4976 21.8735 9.79688 21.0093 9.79688C20.1452 9.79688 19.4443 10.4977 19.4443 11.3619C19.4443 12.2265 20.1452 12.9268 21.0093 12.9268Z" fill="white"/><path d="M5.96586 16.0215C5.10175 16.0215 4.40088 16.7224 4.40088 17.5865C4.40088 18.4506 5.10175 19.1514 5.96586 19.1514C6.83002 19.1514 7.53084 18.4506 7.53084 17.5865C7.5309 16.7224 6.83002 16.0215 5.96586 16.0215Z" fill="white"/><path d="M13.4878 16.0215C12.6233 16.0215 11.9229 16.7224 11.9229 17.5865C11.9229 18.4506 12.6233 19.1514 13.4878 19.1514C14.352 19.1514 15.0528 18.4506 15.0528 17.5865C15.0529 16.7224 14.352 16.0215 13.4878 16.0215Z" fill="white"/><path d="M21.0093 19.1524C21.8735 19.1524 22.5743 18.4516 22.5743 17.5874C22.5743 16.7233 21.8735 16.0225 21.0093 16.0225C20.1452 16.0225 19.4443 16.7233 19.4443 17.5874C19.4443 18.4516 20.1452 19.1524 21.0093 19.1524Z" fill="white"/><path d="M5.96586 22.2471C5.10175 22.2471 4.40088 22.9479 4.40088 23.8121C4.40088 24.6762 5.10175 25.377 5.96586 25.377C6.83002 25.377 7.53084 24.6762 7.53084 23.8121C7.5309 22.9479 6.83002 22.2471 5.96586 22.2471Z" fill="white"/><path d="M13.4878 22.2471C12.6233 22.2471 11.9229 22.9479 11.9229 23.8121C11.9229 24.6762 12.6233 25.377 13.4878 25.377C14.352 25.377 15.0528 24.6762 15.0528 23.8121C15.0529 22.9479 14.352 22.2471 13.4878 22.2471Z" fill="white"/><path d="M21.0093 25.377C21.8735 25.377 22.5743 24.6762 22.5743 23.8121C22.5743 22.9479 21.8735 22.2471 21.0093 22.2471C20.1452 22.2471 19.4443 22.9479 19.4443 23.8121C19.4443 24.6762 20.1452 25.377 21.0093 25.377Z" fill="white"/><path d="M5.70626 5.05784C6.24338 5.05784 6.67872 4.6225 6.67872 4.08543V0.972463C6.67866 0.43534 6.24332 0 5.70626 0C5.16828 0 4.7334 0.43534 4.7334 0.972463V4.08543C4.7334 4.6225 5.16828 5.05784 5.70626 5.05784Z" fill="white"/><path d="M13.4875 5.05784C14.0246 5.05784 14.46 4.6225 14.46 4.08543V0.972463C14.46 0.43534 14.0246 0 13.4875 0C12.95 0 12.5146 0.43534 12.5146 0.972463V4.08543C12.5146 4.6225 12.95 5.05784 13.4875 5.05784Z" fill="white"/><path d="M23.0195 2.54297V4.08524C23.0195 5.05028 22.2344 5.83583 21.2685 5.83583C20.3035 5.83583 19.518 5.05022 19.518 4.08524V2.54297H15.2383V4.08524C15.2383 5.05028 14.4527 5.83583 13.4877 5.83583C12.5218 5.83583 11.7367 5.05022 11.7367 4.08524V2.54297H7.45702V4.08524C7.45702 5.05028 6.67142 5.83583 5.70643 5.83583C4.74059 5.83583 3.95544 5.05022 3.95544 4.08524V2.54297H0V28.9999H26.9757V2.54297H23.0195ZM25.419 14.4748V20.6998V21.2181V27.4435H17.6377H17.1189H9.85638H9.3376H1.55631V21.2181V20.6999V14.4748V7.21174H9.3376H9.85638H17.1189H17.6377H25.419V14.4748Z" fill="white"/><path d="M21.2683 5.05784C21.8058 5.05784 22.2412 4.6225 22.2412 4.08543V0.972463C22.2412 0.43534 21.8059 0 21.2683 0C20.7312 0 20.2959 0.43534 20.2959 0.972463V4.08543C20.2959 4.6225 20.7312 5.05784 21.2683 5.05784Z" fill="white"/>
        </svg>
        <span>カレンダーから予約</span>
      </a>
      <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="rp-reserve__btn rp-reserve__btn--green">
        <svg width="34" height="29" viewBox="0 0 34 29" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g clip-path="url(#clip_rp_list)"><path d="M32.3908 0H8.21073C7.88077 0 7.61328 0.128129 7.61328 0.286184V2.43257C7.61328 2.59062 7.88077 2.71875 8.21073 2.71875H32.3908C32.7208 2.71875 32.9883 2.59062 32.9883 2.43257V0.286184C32.9883 0.128129 32.7208 0 32.3908 0Z" fill="white"/><path d="M2.79585 0H0.649466C0.49141 0 0.363281 0.128129 0.363281 0.286184V2.43257C0.363281 2.59062 0.49141 2.71875 0.649466 2.71875H2.79585C2.9539 2.71875 3.08203 2.59062 3.08203 2.43257V0.286184C3.08203 0.128129 2.9539 0 2.79585 0Z" fill="white"/><path d="M32.3908 10.875H8.21073C7.88077 10.875 7.61328 11.0031 7.61328 11.1612V13.3076C7.61328 13.4656 7.88077 13.5937 8.21073 13.5937H32.3908C32.7208 13.5937 32.9883 13.4656 32.9883 13.3076V11.1612C32.9883 11.0031 32.7208 10.875 32.3908 10.875Z" fill="white"/><path d="M2.79585 10.875H0.649466C0.49141 10.875 0.363281 11.0031 0.363281 11.1612V13.3076C0.363281 13.4656 0.49141 13.5937 0.649466 13.5937H2.79585C2.9539 13.5937 3.08203 13.4656 3.08203 13.3076V11.1612C3.08203 11.0031 2.9539 10.875 2.79585 10.875Z" fill="white"/><path d="M32.3908 23.5625H8.21073C7.88077 23.5625 7.61328 23.6906 7.61328 23.8487V25.9951C7.61328 26.1531 7.88077 26.2812 8.21073 26.2812H32.3908C32.7208 26.2812 32.9883 26.1531 32.9883 25.9951V23.8487C32.9883 23.6906 32.7208 23.5625 32.3908 23.5625Z" fill="white"/><path d="M2.79585 23.5625H0.649466C0.49141 23.5625 0.363281 23.6906 0.363281 23.8487V25.9951C0.363281 26.1531 0.49141 26.2812 0.649466 26.2812H2.79585C2.9539 26.2812 3.08203 26.1531 3.08203 25.9951V23.8487C3.08203 23.6906 2.9539 23.5625 2.79585 23.5625Z" fill="white"/></g>
          <defs><clipPath id="clip_rp_list"><rect width="33.35" height="29" fill="white"/></clipPath></defs>
        </svg>
        <span>プランから予約</span>
      </a>
    </section>
  </main>

<?php get_footer(); ?>
