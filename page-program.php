<?php /* Template Name: プログラム一覧 */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/program/hero-program.webp'); ?>" alt="やすらぎの里 プログラム" class="hero__image">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">プログラム<br class="sp-only">一覧</h1>
      <p class="hero__subtitle">Program List</p>
    </div>
  </section>

  <!-- ==================== プログラム紹介 Section ==================== -->
  <section class="program-overview" id="overview">
    <div class="program-overview__inner">
      <div class="program-overview__header">
        <h2 class="program-overview__title">体と心が、<br>おまかせで整う<br class="sp-only">プログラム</h2>
        <p class="program-overview__desc">やすらぎの里では、さまざまなプログラムを通して、自然と整っていく流れを体験します。<br>何かを頑張るのではなく、身をゆだねることで整っていく。そんな時間です。</p>
      </div>
      <div class="program-overview__diagram">
        <img src="<?php echo yasuragi_asset('images/program/totonoe-diagram.webp'); ?>" alt="ととのえる旅 - 断食・養生食、プロの施術、温泉・岩盤浴、ヨガ・瞑想、自然・散歩、癒しスタッフ" class="program-overview__diagram-img">
      </div>
    </div>
  </section>

  <!-- ==================== 滞在に含まれているプログラム Section ==================== -->
  <section class="program-included-new" id="included">
    <div class="program-included-new__bg">
      <div class="program-included-new__bg-overlay"></div>
      <img src="<?php echo yasuragi_asset('images/program/program-bg-green.webp'); ?>" alt="" class="program-included-new__bg-image">
      <img src="<?php echo yasuragi_asset('images/program/leaf-decoration.webp'); ?>" alt="" class="program-included-new__leaf pc-only">
      <img src="<?php echo yasuragi_asset('images/program/leaf-decoration-sp.webp'); ?>" alt="" class="program-included-new__leaf sp-only">
    </div>
    <div class="program-included-new__cream"></div>
    <div class="program-included-new__content">
      <div class="program-included-new__header">
        <h2 class="program-included-new__title">滞在に含まれている<br>プログラム</h2>
        <p class="program-included-new__description">やすらぎの里の滞在では、<br>体をゆるめる施術、呼吸やヨガ、食の時間、講座、<br class="pc-only">これらが、ひとつの流れとして組み合わさています。</p>
      </div>
      <div class="program-included-new__cards">
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">基</span>本の施術</p>
          <p class="program-card__sub">（マッサージなど）</p>
        </div>
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">個</span>別面談</p>
        </div>
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">呼</span>吸法、</p>
          <p class="program-card__sub">ヨガ、セルフケア</p>
        </div>
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">食</span>べる瞑想</p>
        </div>
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">生</span>活改善講座</p>
        </div>
        <div class="program-card">
          <p class="program-card__title"><span class="program-card__accent">温</span>泉や岩盤浴</p>
          <p class="program-card__sub">（サウナ）の利用</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 滞在中無料で受けられるプログラム Section ==================== -->
  <section class="program-free-new" id="free">
    <div class="program-free-new__container">
      <div class="program-free-new__header">
        <h2 class="program-free-new__title">滞在中無料で受けられるプログラム</h2>
        <p class="program-free-new__description">やすらぎの里では、マッサージや<br class="sp-only">カッピングなどの施術がついています。<br>多くのリピーターの方が「この施術が楽しみで来ています」とおっしゃいます。</p>
        <p class="program-free-new__note">※各館で施術内容は少し異なります。</p>
      </div>

      <div class="program-free-new__grid">
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-massage.webp'); ?>" alt="マッサージ"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">全</span>身マッサージ</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-cupping.webp'); ?>" alt="カッピング"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">カ</span>ッピング</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-intestine.webp'); ?>" alt="腸のマッサージ"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">腸</span>のマッサージ</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-yoga.webp'); ?>" alt="ヨガ"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">ヨ</span>ガ</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-castor.webp'); ?>" alt="ひまし油湿布"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">ひ</span>まし油湿布</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-hotpack.webp'); ?>" alt="ホットパック"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">ホ</span>ットパック</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-walk.webp'); ?>" alt="トレイルウォーク"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">自</span>然の中の散歩</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-mendan.webp'); ?>" alt="面談"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">個</span>別面談</p>
        </div>
        <div class="program-free-new__item">
          <div class="program-free-new__image"><img src="<?php echo yasuragi_asset('images/program/free-lecture.webp'); ?>" alt="講座"></div>
          <p class="program-free-new__label"><span class="program-free-new__accent--green">講</span>座</p>
        </div>
      </div>

    </div>
  </section>

  <!-- ==================== さらにしっかり整えたい方 Section ==================== -->
  <section class="program-option-section">
    <div class="program-option-section__inner">
      <div class="program-option-section__header">
        <h2 class="program-option-section__title">さらにしっかり<br class="sp-only">整えたい方</h2>
        <p class="program-option-section__desc">さらにしっかり整えたい方へ<br>ご希望の方には、オプションで追加できる施術もあります。<br>自分へのご褒美として、より深く整える時間がもてます。</p>
      </div>
      <div class="program-option-section__grid">
        <div class="program-option-section__item">
          <div class="program-option-section__image"><img src="<?php echo yasuragi_asset('images/program/option-acupuncture.webp'); ?>" alt="鍼灸"></div>
          <p class="program-option-section__label"><span class="program-option-section__accent">鍼</span>灸</p>
        </div>
        <div class="program-option-section__item">
          <div class="program-option-section__image"><img src="<?php echo yasuragi_asset('images/program/option-aroma.webp'); ?>" alt="アロマトリートメント"></div>
          <p class="program-option-section__label"><span class="program-option-section__accent">ア</span>ロマトリートメント</p>
        </div>
      </div>
      <a href="#" class="program-option-section__more">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.0009 23.5887C18.4012 23.5887 23.5896 18.4002 23.5896 11.9999C23.5896 5.5996 18.4012 0.411133 12.0009 0.411133C5.60057 0.411133 0.412109 5.5996 0.412109 11.9999C0.412109 18.4002 5.60057 23.5887 12.0009 23.5887Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M17.8241 9.96826L12.0009 15.7914L6.17773 9.96826" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>施術オプションの詳しい内容を見る</span>
      </a>
    </div>
  </section>

  <!-- ==================== どんな風に過ごすの？ Section ==================== -->
  <section class="program-howto">
    <div class="program-howto__inner">
      <h2 class="program-howto__title">どんな風に<br class="sp-only">過ごすの？</h2>
      <p class="program-howto__desc">やすらぎの里では、おまかせの流れの中で過ごせます。<br>適度に体を動かし、自由に温泉に入り、静かな時間を過ごす。<br><br>気づいたら、一日が整っている。</p>
      <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="program-howto__more">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.0009 23.5887C18.4012 23.5887 23.5896 18.4002 23.5896 11.9999C23.5896 5.5996 18.4012 0.411133 12.0009 0.411133C5.60057 0.411133 0.412109 5.5996 0.412109 11.9999C0.412109 18.4002 5.60057 23.5887 12.0009 23.5887Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M17.8241 9.96826L12.0009 15.7914L6.17773 9.96826" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>１日の流れを見る</span>
      </a>
    </div>
  </section>

  <!-- ==================== 気づいたら、整っている Section ==================== -->
  <section class="program-closing">
    <div class="program-closing__inner">
      <h2 class="program-closing__title">気づいたら、整っている。</h2>
      <p class="program-closing__desc">どのプログラムも、それだけで完結するものではありません。<br>組み合わさることで、整う流れが生まれます。<br><br>そして、気づいたら、整っている。<br>がんばらなくていい。ゆだねるだけで、整っていきます。</p>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="section cta-new">
    <div class="cta-new__buttons">
      <a href="#" class="cta-new__btn cta-new__btn--web">
        <img src="<?php echo yasuragi_asset('images/program/icon-web.svg'); ?>" alt="" class="cta-new__btn-icon">
        WEBで予約
      </a>
      <a href="tel:0557552660" class="cta-new__btn cta-new__btn--phone">
        <img src="<?php echo yasuragi_asset('images/program/icon-phone.svg'); ?>" alt="" class="cta-new__btn-icon cta-new__btn-icon--phone">
        電話で予約
      </a>
    </div>
    <div class="cta-new__download">
      <p class="cta-new__download-label"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">３館のプランの特徴と違いが<br>ひと目でわかる</span></p>
      <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/program/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<?php get_footer(); ?>
