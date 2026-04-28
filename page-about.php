<?php /* Template Name: やすらぎの里について */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/about/hero-about.webp'); ?>" alt="やすらぎの里 私たちについて" class="hero__image">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">やすらぎの里<br class="sp-only">について</h1>
      <p class="hero__subtitle">About Yasuragi no Sato</p>
    </div>
  </section>

  <!-- ==================== こころとからだのやすらぎ ==================== -->
  <section class="about-catchphrase">
    <img src="<?php echo yasuragi_asset('images/about/leaf-catchphrase.webp'); ?>" alt="" class="about-catchphrase__leaf">
    <div class="about-catchphrase__inner">
      <h2 class="about-catchphrase__title">こころとからだの<br class="sp-only">やすらぎ</h2>
    </div>
  </section>

  <!-- ==================== 駆け足の人生セクション ==================== -->
  <section class="about-intro">
    <img src="<?php echo yasuragi_asset('images/about/about-intro-bg.webp'); ?>" alt="" class="about-intro__bg pc-only">
    <img src="<?php echo yasuragi_asset('images/about/about-intro-sp.webp'); ?>" alt="" class="about-intro__bg sp-only">
    <div class="about-intro__overlay"></div>
    <div class="about-intro__content">
      <p>駆け足の人生を少し立ち止まってみませんか。</p>
      <p>鳴り止まない通知、<br>画面を開けば流れてくる情報、<br>誰かと比べてしまう気持ち、<br>気づけば背負っている、<br>役割や期待に囲まれて生きている</p>
      <p>脳は、休む間もなく、ずっと考え続けている。<br>休むことを、忘れてしまう。</p>
      <p>だからこそ、現代における断食施設の意味は、胃腸を休めることだけではありません。</p>
      <p>食べないことで、いつの間にか、走り続けていた思考が、静かになります。</p>
      <p>何もしない時間の中で、心と体が、本来のリズムを思い出していく。</p>
      <p>人生のコンセントをそっと抜く場所。</p>
      <p>滞在を終えた方が、よくこう言われます。</p>
      <p>「空っぽで、満たされた」</p>
      <p>あなたが、自分に戻る時間を。</p>
      <p>やすらぎの里でお待ちしています。</p>
      <p>やすらぎの里　代表<br>大沢　剛</p>
      <p><a href="https://y-sato.com/story.html" class="about-intro__link">もっと、大沢を知りたい方は→</a></p>
    </div>
  </section>

  <!-- ==================== やすらぎへの道ボタン ==================== -->
  <section class="about-story-btn">
    <a href="https://y-sato.com/story.html" class="about-story-btn__link">
      <svg class="about-story-btn__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="12" cy="12" r="11.5" stroke="white"/>
        <path d="M8 10.5L12 14.5L16 10.5" stroke="white" stroke-width="1.5"/>
      </svg>
      <span>３０年目の「やすらぎへの道」</span>
    </a>
  </section>

  <!-- ==================== スタッフ紹介 ==================== -->
  <section class="staff-new" id="staff">
    <div class="staff-new__header">
      <h2 class="staff-new__title">私たちが<br class="sp-only">支えています</h2>
      <p class="staff-new__subtitle">やすらぎの里では、ひとりひとりの状態に寄り添いながら、<br class="pc-only">安心して過ごせる時間を大切にしています。</p>
    </div>

    <div class="staff-new__grid">
      <!-- 大沢 剛 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-osawa.webp'); ?>" alt="大沢 剛" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">大</span>沢 剛</h3>
            <span class="staff-card-new__role">（代表）</span>
          </div>
          <p class="staff-card-new__description">これまでに10万人以上の方をサポート。はじめての方でも安心して任せられるよう、一人ひとりに合わせて寄り添います。</p>
          <a href="https://y-sato.com/story.html" class="staff-card-new__book-link">
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="12" cy="12" r="11.5" stroke="#604D44"/>
              <path d="M10.5 8L14.5 12L10.5 16" stroke="#604D44" stroke-width="1.5"/>
            </svg>
            著書を見る
          </a>
        </div>
      </article>

      <!-- 白坂 章彦 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-shirasaka.webp'); ?>" alt="白坂 章彦" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">白</span>坂 章彦</h3>
            <span class="staff-card-new__role">（人事担当）</span>
          </div>
          <p class="staff-card-new__description">スタッフ一人ひとりが、安心して働ける環境づくりを担当。やすらぎの空気を内側から支えています。</p>
        </div>
      </article>

      <!-- 野村 みゆき -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-nomura.webp'); ?>" alt="野村 みゆき" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">野</span>村 みゆき</h3>
            <span class="staff-card-new__role">（養生館館長）</span>
          </div>
          <p class="staff-card-new__description">養生館の面談や講座を担当。やさしい言葉と笑顔で、安心して過ごせる時間をつくります。</p>
        </div>
      </article>

      <!-- 近藤 忠 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-kondo.webp'); ?>" alt="近藤 忠" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">近</span>藤 忠</h3>
            <span class="staff-card-new__role">（高原館）</span>
          </div>
          <p class="staff-card-new__description">高原館の面談や講座、施術を担当。穏やかな雰囲気で、心と体の緊張をゆるめていきます。</p>
        </div>
      </article>

      <!-- 井原 武 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-ihara.webp'); ?>" alt="井原 武" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">井</span>原 武</h3>
            <span class="staff-card-new__role">（鍼灸マッサージ師）</span>
          </div>
          <p class="staff-card-new__description">施術歴４０年のベテラン。体の変化を感じられる施術で、多くのリピーターに指示されています。</p>
        </div>
      </article>

      <!-- 田島 ゆう子 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-tajima.webp'); ?>" alt="田島 ゆう子" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">田</span>島 ゆう子</h3>
            <span class="staff-card-new__role">（鍼灸マッサージ師）</span>
          </div>
          <p class="staff-card-new__description">施術やプログラムを担当。体を整える楽しさを伝えていきます。</p>
        </div>
      </article>

      <!-- 梅山久子 -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-umeyama.webp'); ?>" alt="梅山久子" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">梅</span>山 久子</h3>
            <span class="staff-card-new__role">（フロント・予約担当）</span>
          </div>
          <p class="staff-card-new__description">最初の一歩を安心して踏み出せるように。いつも笑顔でお迎えします。</p>
        </div>
      </article>

      <!-- 海ちゃん -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-umi.webp'); ?>" alt="海ちゃん" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">海</span>ちゃん</h3>
            <span class="staff-card-new__role">（癒し部長）</span>
          </div>
          <p class="staff-card-new__description">見ているだけで、少し力が抜ける存在。やすらぎの里のやさしい癒しです。</p>
        </div>
      </article>

      <!-- 風太くん -->
      <article class="staff-card-new">
        <div class="staff-card-new__image-wrap">
          <img src="<?php echo yasuragi_asset('images/about/staff-futa.webp'); ?>" alt="風太くん" class="staff-card-new__image">
        </div>
        <div class="staff-card-new__content">
          <div class="staff-card-new__name-row">
            <h3 class="staff-card-new__name"><span class="staff-card-new__accent">風</span>太くん</h3>
            <span class="staff-card-new__role">（看板犬見習い）</span>
          </div>
          <p class="staff-card-new__description">元気いっぱいの存在が、場の空気をやわらかくしてくれます。</p>
        </div>
      </article>
    </div>

    <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="staff-new__more">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="12" cy="12" r="11.5" stroke="white"/>
        <path d="M8 10.5L12 14.5L16 10.5" stroke="white" stroke-width="1.5"/>
      </svg>
      <span>１日の流れを見る</span>
    </a>
  </section>

  <!-- ==================== 理念セクション ==================== -->
  <section class="about-philosophy">
    <div class="about-philosophy__header">
      <h2 class="about-philosophy__title">心やすらぐ人生を<br>支える場所で<br class="sp-only">ありたい。</h2>
      <div class="about-philosophy__rinen">
        <p>やすらぎの里の理念<br>「　<span class="about-philosophy__accent">心やすらぐ幸せな<span class="sp-only">　　　<br>　　　</span><span class="pc-only"> </span>人生への貢献</span>　　」</p>
      </div>
    </div>
    <div class="about-philosophy__body">
      <p>私たちは、やすらぎの里と関わる<br class="sp-only">すべての人の<br><span class="about-philosophy__green">心やすらぐ幸せな人生へ</span><br class="sp-only">貢献するために存在しています。</p>
      <p>そのために、まずは働くスタッフ自身が、<br>心身ともに健やかであること。<br>その状態で、お客様に「やすらぎの場」を提供すること。</p>
      <p>やすらぎの里の事業を通じて、スタッフもお客様も幸せになる。<br>そして、お客様が日常に戻り、自分や周りの人を大切にしていく。<br>そんな<span class="about-philosophy__green">「幸せの輪」を広げていきたい</span>と考えています。</p>
      <p>心のやすらぎを土台にした、<br class="sp-only">本当の幸せを実現する社会へ。</p>
      <p>それが、私たちの目指す未来です。</p>
    </div>
  </section>

  <!-- ==================== 紹介動画 ==================== -->
  <section class="about-video">
    <h2 class="about-video__title">やすらぎの里<br class="sp-only">紹介動画</h2>
    <div class="about-video__player">
      <p>動画が入ります。</p>
    </div>
  </section>

  <!-- ==================== スタッフ募集 ==================== -->
  <section class="recruit" id="recruit">
    <div class="recruit__bg">
      <img src="<?php echo yasuragi_asset('images/about/recruit-bg.webp'); ?>" alt="" class="recruit__bg-image">
    </div>
    <img src="<?php echo yasuragi_asset('images/about/leaf-recruit.webp'); ?>" alt="" class="recruit__decoration">
    <div class="recruit__content">
      <h2 class="recruit__title">この場所を一緒に<br class="sp-only">つくる仲間を<br>募集しています。</h2>
      <div class="recruit__image-wrap">
        <img src="<?php echo yasuragi_asset('images/about/staff-group.webp'); ?>" alt="やすらぎの里スタッフ集合写真" class="recruit__image">
      </div>
      <div class="recruit__link-wrap">
        <a href="#" class="recruit__link">
          <img src="<?php echo yasuragi_asset('images/about/arrow-icon.svg'); ?>" alt="" class="recruit__link-icon">
          <span class="recruit__link-text">募集詳細</span>
        </a>
      </div>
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
      <p class="cta-new__download-label"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">３館のプランの特徴と違いが<br>ひと目でわかる</span></p>
      <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/about/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<?php get_footer(); ?>
