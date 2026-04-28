<?php /* Template Name: はじめての方へ */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero">
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">はじめて<br class="sp-only">の方へ</h1>
      <p class="hero__subtitle">For First-Time Visitors</p>
    </div>
  </section>

  <!-- ==================== 導入セクション ==================== -->
  <section class="intro" id="intro">
    <img src="<?php echo yasuragi_asset('images/leaf-left.svg'); ?>" alt="" class="intro__leaf intro__leaf--left" aria-hidden="true">
    <img src="<?php echo yasuragi_asset('images/leaf-right.svg'); ?>" alt="" class="intro__leaf intro__leaf--right" aria-hidden="true">
    <img src="<?php echo yasuragi_asset('images/firsttime/intro-deco-left.svg'); ?>" alt="" class="intro__deco intro__deco--left" aria-hidden="true">
    <img src="<?php echo yasuragi_asset('images/firsttime/intro-deco-right.svg'); ?>" alt="" class="intro__deco intro__deco--right" aria-hidden="true">
    <div class="intro__content">
      <h2 class="intro__title"><span class="intro__title--accent">断食</span>、自分に<br class="sp-only">できるだろうか</h2>
      <p class="intro__text">食べないなんて、体に大丈夫なのか。<br class="pc-only">つらくならないか。</p>
      <p class="intro__text">そんなふうに感じるのは、とても<br class="sp-only">自然なことです。</p>
    </div>
  </section>

  <!-- ==================== 初めてでも、大丈夫です ==================== -->
  <section class="daijoubu" id="daijoubu">
    <div class="daijoubu__bg-group">
      <img src="<?php echo yasuragi_asset('images/wave-decoration.svg'); ?>" alt="" class="daijoubu__wave daijoubu__wave--pc pc-only" aria-hidden="true">
      <img src="<?php echo yasuragi_asset('images/firsttime/wave-deco-sp.svg'); ?>" alt="" class="daijoubu__wave daijoubu__wave--sp sp-only" aria-hidden="true">
    </div>
    <div class="daijoubu__inner">
      <h2 class="daijoubu__title">初めてでも、<br class="sp-only">大丈夫です</h2>

      <p class="daijoubu__text">やすらぎの里の断食は、<br>ただ食べないだけの断食ではありません。</p>

      <div class="daijoubu__circles">
        <div class="daijoubu__circle"><span>生姜湯</span></div>
        <div class="daijoubu__circle"><span>酵素<br>ドリンク</span></div>
        <div class="daijoubu__circle"><span>フレッシュ<br>スムージー</span></div>
        <div class="daijoubu__circle"><span>梅酢水</span></div>
        <div class="daijoubu__circle"><span>お味噌汁</span></div>
      </div>

      <div class="daijoubu__body">
        <p class="daijoubu__text">体に必要なものを取りながら、<br>無理なく過ごせるように<br class="sp-only">設計されています。</p>
        <p class="daijoubu__text">そして多くの方がこう感じます。</p>
        <p class="daijoubu__quote">思っていたより、<br class="sp-only">つらくない</p>
        <p class="daijoubu__text">温泉に入ったり、自然の中を散歩したり、<br>体をゆるめる時間の中で、<br class="sp-only">空腹もやわらいでいきます。</p>
      </div>

      <!-- ととのえる旅 ダイアグラム（トップページと同一） -->
      <div class="top-design__diagram">
        <div class="top-design__center">
          <div class="top-design__center-inner">
            <span class="top-design__center-sub">すべておまかせ</span>
            <span class="top-design__center-title">「ととのえる、旅。」</span>
          </div>
        </div>
        <div class="top-design__item top-design__item--1">
          <img src="<?php echo yasuragi_asset('images/top/icon-fasting.webp'); ?>" alt="断食・養生食">
        </div>
        <div class="top-design__item top-design__item--2">
          <img src="<?php echo yasuragi_asset('images/top/icon-massage.webp'); ?>" alt="プロの施術">
        </div>
        <div class="top-design__item top-design__item--3">
          <img src="<?php echo yasuragi_asset('images/top/icon-onsen.webp'); ?>" alt="温泉・岩盤浴">
        </div>
        <div class="top-design__item top-design__item--4">
          <img src="<?php echo yasuragi_asset('images/top/icon-yoga.webp'); ?>" alt="ヨガ・瞑想">
        </div>
        <div class="top-design__item top-design__item--5">
          <img src="<?php echo yasuragi_asset('images/top/icon-nature.webp'); ?>" alt="自然・散歩">
        </div>
        <div class="top-design__item top-design__item--6">
          <img src="<?php echo yasuragi_asset('images/top/icon-staff.webp'); ?>" alt="癒しスタッフ">
        </div>
        <img src="<?php echo yasuragi_asset('images/top/line-tr.svg'); ?>" alt="" class="top-design__line top-design__line--tr" aria-hidden="true">
        <img src="<?php echo yasuragi_asset('images/top/line-tl.svg'); ?>" alt="" class="top-design__line top-design__line--tl" aria-hidden="true">
        <img src="<?php echo yasuragi_asset('images/top/line-br.svg'); ?>" alt="" class="top-design__line top-design__line--br" aria-hidden="true">
        <img src="<?php echo yasuragi_asset('images/top/line-bl.svg'); ?>" alt="" class="top-design__line top-design__line--bl" aria-hidden="true">
        <img src="<?php echo yasuragi_asset('images/top/line-r.svg'); ?>" alt="" class="top-design__line top-design__line--r" aria-hidden="true">
        <img src="<?php echo yasuragi_asset('images/top/line-l.svg'); ?>" alt="" class="top-design__line top-design__line--l" aria-hidden="true">
        <div class="top-design__bottom-text">
          <p class="top-design__bottom-title">体と心が整う流れに、ゆだねる滞在。</p>
          <p class="top-design__bottom-sub">自分でがんばらない、「ととのえる、旅。」</p>
        </div>
      </div>

      <div class="daijoubu__cta">
        <a href="#" class="daijoubu__btn">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 23.59C18.4 23.59 23.59 18.4 23.59 12C23.59 5.6 18.4 0.41 12 0.41C5.6 0.41 0.41 5.6 0.41 12C0.41 18.4 5.6 23.59 12 23.59Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M17.82 9.97L12 15.79L6.18 9.97" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          「やすらぎの里の断食」を読む
        </a>
      </div>
    </div>
  </section>

  <!-- ==================== どんな方が参加していますか？ ==================== -->
  <section class="participants" id="participants">
    <div class="participants__inner">
      <!-- 上ブロック -->
      <div class="participants__block">
        <h2 class="participants__title">どんな方が参加していますか？</h2>
        <div class="participants__image-wrap">
          <img src="<?php echo yasuragi_asset('images/firsttime-participants1.webp'); ?>" alt="参加者の様子" class="participants__image">
        </div>
        <p class="participants__text">参加される方の多くは、女性の方です。<br>特に多いのは、</p>
        <ul class="participants__list">
          <li class="participants__list-item">ずっと頑張ってきた方</li>
          <li class="participants__list-item">役割を果たし続けてきた方</li>
        </ul>
        <p class="participants__text">そして、ふと「<span class="participants__accent">少し立ち止まりたい</span>」<br class="sp-only">そう感じたときに来られます。</p>
      </div>

      <!-- 下ブロック -->
      <div class="participants__block">
        <div class="participants__image-wrap">
          <img src="<?php echo yasuragi_asset('images/firsttime-participants2.webp'); ?>" alt="一人での滞在の様子" class="participants__image">
        </div>
        <p class="participants__text">一人で参加される方がほとんどです。<br>日常の役割から少し離れ<br>自分のための時間を過ごす。<br>そんな滞在を多くの方が体験されています。</p>
      </div>
    </div>
  </section>

  <!-- ==================== なぜスタート日が決まっているのですか？ ==================== -->
  <section class="startday" id="startday">
    <div class="startday__inner">
      <h2 class="startday__title">なぜスタート日が<br class="sp-only">決まっているの<br class="sp-only">ですか？</h2>

      <div class="startday__image-wrap">
        <img src="<?php echo yasuragi_asset('images/firsttime-startday.webp'); ?>" alt="やすらぎの里の滞在の様子" class="startday__image">
      </div>

      <p class="startday__text">やすらぎの里の滞在は決まった<br class="sp-only">曜日から始まります。<br>それは、ただの宿泊ではなく<br><span class="startday__accent">心と体を整える流れ</span><br>として設計されているからです。</p>

      <div class="startday__flow">
        <div class="startday__flow-heading">
          <p class="startday__flow-lead">初日から最終日まで<br>流れの中で自然に整っていく。</p>
        </div>

        <div class="startday__timeline">
          <img src="<?php echo yasuragi_asset('images/firsttime-timeline.webp'); ?>" alt="初日から最終日への流れ" class="startday__timeline-img pc-only">
          <img src="<?php echo yasuragi_asset('images/firsttime/timeline-sp.svg'); ?>" alt="初日から最終日への流れ" class="startday__timeline-img sp-only">
        </div>

        <div class="startday__flow-label">
          <p class="startday__flow-tagline">空っぽ→ゆるむ→満たされる</p>
        </div>
      </div>

      <p class="startday__flow-sub">30年磨かれ続けた、<span class="startday__accent">感動体験</span></p>

      <p class="startday__text">この流れを体で感じていただくため<br class="sp-only">すべてのプログラムが<br>スタートから組み立てられています。</p>
    </div>
  </section>

  <!-- ==================== 体験談 ==================== -->
  <section class="testimonial" id="testimonial">
    <div class="testimonial__inner">
      <h2 class="testimonial__title">体験談</h2>
      <div class="testimonial__card">
        <div class="testimonial__card-body">
          <p class="testimonial__card-heading">人生の節目にはいつもやすらぎの里がありました。</p>
          <p class="testimonial__card-text">頑張り続けて心も体も疲れていた頃やすらぎの里に出会いました。滞在するうちに「これでいいんだ」と思えるようになりました。それから 25 年。 人生の節目にはいつも、やすらぎの里があります。</p>
          <p class="testimonial__card-attr">50 代 女性</p>
        </div>
        <div class="testimonial__card-image-wrap">
          <img src="<?php echo yasuragi_asset('images/firsttime-testimonial.webp'); ?>" alt="体験者の様子" class="testimonial__card-image pc-only">
          <img src="<?php echo yasuragi_asset('images/firsttime/testimonial-sp.png'); ?>" alt="体験者の様子" class="testimonial__card-image sp-only">
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 初めての方におすすめプラン ==================== -->
  <section class="rec-plans" id="rec-plans">
    <div class="rec-plans__inner">
      <h2 class="rec-plans__title"><span class="pc-only">初めての方におすすめプラン</span><span class="sp-only">滞在スタイルに<br>合わせて選べる<br>プラン</span></h2>
      <div class="rec-plans__grid">
        <!-- カード1: 2泊3日 -->
        <a href="#" class="rec-plans__card">
          <div class="rec-plans__card-header">
            <p class="rec-plans__card-subtitle">まずは体験してみたい方へ</p>
            <hr class="rec-plans__card-line">
            <p class="rec-plans__card-duration">2 泊 3 日</p>
          </div>
          <div class="rec-plans__card-image-wrap">
            <img src="<?php echo yasuragi_asset('images/plan-2nights.webp'); ?>" alt="2泊3日プラン" class="rec-plans__card-image">
          </div>
        </a>
        <!-- カード2: 3泊4日 -->
        <a href="#" class="rec-plans__card">
          <div class="rec-plans__card-header">
            <p class="rec-plans__card-subtitle">週末でリセット体験</p>
            <hr class="rec-plans__card-line">
            <p class="rec-plans__card-duration">3 泊 4 日</p>
          </div>
          <div class="rec-plans__card-image-wrap">
            <img src="<?php echo yasuragi_asset('images/plan-3nights.webp'); ?>" alt="3泊4日プラン" class="rec-plans__card-image">
          </div>
        </a>
        <!-- カード3: 4泊5日 -->
        <a href="#" class="rec-plans__card">
          <div class="rec-plans__card-header">
            <p class="rec-plans__card-subtitle">自分のペースで整える</p>
            <hr class="rec-plans__card-line">
            <p class="rec-plans__card-duration">4 泊 5 日</p>
          </div>
          <div class="rec-plans__card-image-wrap">
            <img src="<?php echo yasuragi_asset('images/plan-4nights.webp'); ?>" alt="4泊5日プラン" class="rec-plans__card-image">
          </div>
        </a>
        <!-- カード4: 6泊7日 -->
        <a href="#" class="rec-plans__card">
          <div class="rec-plans__card-header">
            <p class="rec-plans__card-subtitle">しっかり整えたい方へ</p>
            <hr class="rec-plans__card-line">
            <p class="rec-plans__card-duration">6 泊 7 日</p>
          </div>
          <div class="rec-plans__card-image-wrap">
            <img src="<?php echo yasuragi_asset('images/plan-6nights.webp'); ?>" alt="6泊7日プラン" class="rec-plans__card-image">
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- ==================== CTAセクション ==================== -->
  <section class="ft-cta" id="ft-cta">
    <!-- ヒーロー画像 + テキストオーバーレイ -->
    <div class="ft-cta__hero">
      <img src="<?php echo yasuragi_asset('images/cta-hero.webp'); ?>" alt="やすらぎの里の夜景" class="ft-cta__hero-image pc-only">
      <img src="<?php echo yasuragi_asset('images/firsttime/cta-hero-sp.png'); ?>" alt="やすらぎの里の夜景" class="ft-cta__hero-image sp-only">
      <div class="ft-cta__hero-text">
        <h2 class="ft-cta__hero-title">ととのえる、旅。</h2>
        <p class="ft-cta__hero-body pc-only">ここには、やすらぎがあります。<br><br>これからの人生を<br>静かに選びなおす。</p>
        <p class="ft-cta__hero-body sp-only">ここには、<br>やすらぎがあります。<br><br>これからの人生を<br>静かに選びなおす。</p>
      </div>
    </div>

    <!-- ボタン群 -->
    <div class="ft-cta__actions">
      <!-- 2つの白ボタン -->
      <div class="ft-cta__buttons">
        <a href="#" class="ft-cta__btn ft-cta__btn--white">
          <img src="<?php echo yasuragi_asset('images/icon-bed.webp'); ?>" alt="" width="30" height="30" aria-hidden="true">
          <span class="pc-only">空室を確認する</span><span class="sp-only">空室を見る</span>
          <svg width="23" height="23" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="11" stroke="#352304" stroke-width="1.5"/><path d="M10 8l4 4-4 4" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        <a href="#" class="ft-cta__btn ft-cta__btn--white">
          <img src="<?php echo yasuragi_asset('images/icon-calendar.webp'); ?>" alt="" width="30" height="30" aria-hidden="true">
          <span>プランを見る</span>
          <svg width="23" height="23" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="11" stroke="#352304" stroke-width="1.5"/><path d="M10 8l4 4-4 4" stroke="#352304" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>

      <!-- 資料ダウンロード -->
      <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="ft-cta__download">
        <p class="ft-cta__download-sub"><span class="pc-only">３館のプランの特徴と違いがひと目でわかる</span><span class="sp-only">３館のプランの特徴と違いが<br>ひと目でわかる</span></p>
        <div class="ft-cta__download-main">
          <svg class="ft-cta__download-icon" width="21" height="26" viewBox="0 0 21 26" fill="none" aria-hidden="true"><path d="M7.38278 0L0 7.38232V26H20.5776V0H7.38278ZM18.8709 24.293H1.70701V8.37845H8.37891V1.70661H18.8709V24.293Z" fill="white"/></svg>
          <p class="ft-cta__download-title">資料ダウンロードはこちら</p>
        </div>
      </a>

      <!-- 無料メール講座 -->
      <a href="#" class="ft-cta__mail-course">
        <img src="<?php echo yasuragi_asset('images/cta-mail-course.webp'); ?>" alt="断食をする前に 無料メール講座" class="ft-cta__mail-course-img pc-only">
        <img src="<?php echo yasuragi_asset('images/firsttime/mail-course-sp.png'); ?>" alt="断食をする前に 無料メール講座" class="ft-cta__mail-course-img sp-only">
      </a>
    </div>
  </section>

<?php get_footer(); ?>
