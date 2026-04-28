<?php /* Template Name: よくある質問 */ ?>
<?php get_header(); ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/faq/hero-faq.webp'); ?>" alt="よくある質問" class="hero__image pc-only">
      <img src="<?php echo yasuragi_asset('images/faq/hero-faq-sp.webp'); ?>" alt="よくある質問" class="hero__image sp-only">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">よくある質問</h1>
      <p class="hero__subtitle">FAQ</p>
    </div>
  </section>

  <!-- Spacer Section with Tab Navigation -->
  <div class="faq-spacer">
    <nav class="faq-tab-nav">
      <a href="#stay" class="faq-tab-nav__item">
        <span class="faq-tab-nav__text">滞在について</span>
        <svg class="faq-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
          <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
        </svg>
      </a>
      <span class="faq-tab-nav__divider"></span>
      <a href="#program" class="faq-tab-nav__item">
        <span class="faq-tab-nav__text">プログラムについて</span>
        <svg class="faq-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
          <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
        </svg>
      </a>
      <span class="faq-tab-nav__divider"></span>
      <a href="#facility" class="faq-tab-nav__item">
        <span class="faq-tab-nav__text">施設について</span>
        <svg class="faq-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
          <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
        </svg>
      </a>
      <span class="faq-tab-nav__divider"></span>
      <a href="#fasting" class="faq-tab-nav__item">
        <span class="faq-tab-nav__text">断食について</span>
        <svg class="faq-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
          <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
        </svg>
      </a>
      <span class="faq-tab-nav__divider"></span>
      <a href="#other" class="faq-tab-nav__item">
        <span class="faq-tab-nav__text">その他</span>
        <svg class="faq-tab-nav__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="10" cy="10" r="9.75" stroke="#352304" stroke-width="0.5"/>
          <path d="M9.64059 13.3477C9.83585 13.543 10.1524 13.543 10.3477 13.3477L13.5297 10.1657C13.7249 9.97045 13.7249 9.65387 13.5297 9.45861C13.3344 9.26334 13.0178 9.26334 12.8226 9.45861L9.99414 12.287L7.16571 9.45861C6.97045 9.26334 6.65387 9.26334 6.45861 9.45861C6.26334 9.65387 6.26334 9.97045 6.45861 10.1657L9.64059 13.3477ZM9.99414 5.99414H9.49414V12.9941H9.99414H10.4941V5.99414H9.99414Z" fill="#352304"/>
        </svg>
      </a>
    </nav>
  </div>

  <!-- FAQ Intro -->
  <section class="faq-intro">
    <div class="faq-intro__inner">
      <h2 class="faq-intro__title">はじめての方が<br class="sp-only">感じる不安に、<br>お答えします。</h2>
      <p class="faq-intro__desc">断食のこと、体力のこと、過ごし方のこと。<br>はじめての方が感じやすい不安を、事前に解消していただけるようにまとめました。<br>ここで、少し安心していただけたら嬉しいです。</p>
    </div>
  </section>

  <!-- FAQ Featured (断食について) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">断</span>食について</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">断食って、つらくないですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">最初は、そう感じる方がほとんどです。<br>でも実際には、「思っていたより楽だった」と感じる方が多いです。<br><br>やすらぎの里の断食は、お味噌汁やスムージーを取りながら行う、やさしい断食です。お茶やお水、梅酢水なども自由に飲めるので、空腹を強く感じることはあまりありません。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">自分にもできるか不安です。</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">日常から離れ、誘惑の少ない自然の中で過ごすことで、無理なく続けられる環境が整っています。<br>また、同じ目的で来られている方がいることで、一人ではできなかった方も、自然とやり遂げられています。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">リバウンドが心配です。</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">やすらぎの里では、滞在中だけでなく、その後の生活も大切にしています。<br>体が軽くなることで、無理なく運動を始められたり、味覚が変わることで、自然と食生活が整っていきます。<br>帰宅後も気になることはメールでご相談いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">どのくらい体重が減りますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">個人差はありますが、1週間の滞在で3kg前後、週末の滞在で1〜2kg程度が目安です。<br>体の内側がリセットされることで、その後も整いやすい状態になります。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- FAQ Featured (滞在・過ごし方について) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">滞</span>在・過ごし方<br class="sp-only">について</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">どの施設を選べばいいですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">迷った場合は、滞在日数で選んでいただくのがおすすめです。<br>・しっかり整えたい方 → 本館（6泊）<br>・自分のペースで整えたい方 → 養生館（4泊）<br>・まずは気軽に整えたい方 → 高原館（3泊）<br>どの施設でも、整う流れの中で過ごせます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">滞在中はどう過ごせばいいですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">やすらぎの里では、おまかせの流れの中で過ごせます。<br>ヨガや散歩、施術、講座などを受けながら、午後は自由な時間。散歩や温泉、何もしない時間を楽しむ方も多くいらっしゃいます。無理なく、自分のペースで過ごせます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">体力に自信がありませんが大丈夫ですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">ご安心ください。プログラムはすべて自由参加です。<br>その日の体調に合わせて、無理なく過ごせます。運動もゆるやかなものが中心です。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">チェックイン・チェックアウトは何時ですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">チェックインは　１２：００<br>チェックアウトは　１１：００<br>となっています。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">送迎はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">それぞれの施設で、インとアウトの日に伊豆高原駅まで送迎をしています。<br>ご利用になる方は、伊豆高原駅の改札を出て右手の桜並木口を出た路線バスの乗り場の近くでお待ち下さい。<br>他の曜日は送迎はございませんので、ご了承ください。<br>本館<br>迎え（日曜１２：２５、１３：２５）<br>送り（土曜１０：００、１０：３０、日曜１０：００）<br>養生館<br>迎え（水、金曜１２：２５）<br>送り（金曜１１：００、日曜１０：００）<br>高原館<br>迎え（木、金曜１３：２５）<br>送り（日曜１０：２０）<br>送迎バスは待ち合わせ時間に出発致します。<br><br>※歩くと駅から30分～50分かかります。坂道が多いので、体力がある方以外お勧めしません。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">自分の荷物は送れますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">お荷物は、やすらぎの里・各館の住所に、ご自分のお名前でお送りください。<br>館によっては、前日が休館の場合もございますので、入所日当日の午前中指定でお願いします。<br>（運送会社によっては受付できない場合もございます。その場合、営業所にお預かりとなり、当日に発送になります）</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">タオルはお部屋にありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">バスタオル、フェイスタオルはお部屋に一組づつございます。<br>1日1組ご利用できます。次の日にリネン室で交換をお願い致します。<br>浴衣は無料で貸出ししております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">歯ブラシや髭剃りはありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">歯ブラシ、髭剃りは簡易的なものをご用意しております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お薬の服用について</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">普段、服用されているお薬は、普段通り飲みながらおこなっています。<br>ご心配な方は、かかりつけの先生にご相談ください。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">飲み物はどのようなものがありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">お水、はぶ茶、日替わり茶など飲めるようになっています。<br>飲み物は食堂で自由に、お飲みいただけます。出かけるときに水筒があるといいので、小さめのものがあればお持ちください。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">どんなアメニティがありますか</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">歯ブラシ、髭剃りはロビーにご用意してあります。<br>浴室には、ボディーソープ、シャンプー、コンディショナーがございます。お部屋には、タオル、バスタオルがあり、1日1組ご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">女性１人での参加は可能ですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、大丈夫です。半分以上は女性1人で参加される方です。<br>同じ目的で来られている方が多いため、自然と安心して過ごせます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">子供と一緒に滞在できますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">静かな環境を守るために、ご利用は12歳以上とさせていただいております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">生理中でも滞在できますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、大丈夫です。お風呂は貸切り風呂をご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">グループで滞在できますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">グループでのご利用は、4名様までとさせていただいております。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- FAQ Featured (プログラムについて) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">プ</span>ログラムについて</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">マッサージなどは別料金ですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">いいえ、基本的な施術は滞在費に含まれています。<br>マッサージやカッピングなどを組み合わせた施術を、滞在中に受けることができます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">どんな施術をするのですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">マッサージやカッピングなどを組み合わせて４０分程おこないます。<br>基本の施術代は、料金に含まれておりますので、基本の滞在では追加料金はかかりません。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">有料のオプションにはどのようなものがありあますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">マッサージや鍼灸、アロマトリートメントなどがあります。<br>館や曜日によって、受付け状況が異なりますので、チェックイン後、フロントにてご相談ください。<br><br>オプションメニューについて→</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">プログラムは参加しなければいけませんか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">体操や散歩、講座などは自由参加です。<br>ご自分のペースでご参加ください。施術や食事は、体調を確認するため、参加されない場合はお声をかけさせていただきます。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- FAQ Featured (施設について) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">施</span>設について</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お部屋はどのようになっていますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">1人用のシングル、2人用のツインがあります。<br>お部屋の広さや設備により、スタンダードとデラックスのタイプをご用意しています。詳しくは各施設ページをご覧ください。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">Wifiは使えますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、すべての館でご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">温泉はどのような設備ですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">男女別の大浴場、露天風呂、貸切り風呂があり、自由にご利用いただけます。<br>施設ごとに特徴のある温泉もお楽しみいただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">駐車場はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、無料でご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">冷蔵庫はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">冷蔵庫は各館の食堂にあり、ご自由に利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">どのようなものを持っていけばいいですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">体操などがありますので、動きやすい衣服（Tシャツ、ジャージ等）をお持ちくださいお散歩に行くので、運動靴（スニーカー）、帽子、日焼け止め、必要ならサングラスもあるといいです。<br>お部屋には、ティッシュ、ドライヤー、目覚まし時計があります。<br>タオル、バスタオルは、1日1組ご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">館内着はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">薄手の7分袖の館内着が用意してあります。<br>滞在中に1着となり、何枚も利用したい方は有料、もしくはご自分で洗濯をしてご利用いただいております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お洗濯はできますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、出来ます。<br>洗濯機、洗剤（無料）、乾燥機（15分50円）がございます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お部屋にテレビはありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">本館は客室にテレビがありますが、養生館と高原館はテレビはございません。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お部屋にトレイはありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">高原館は全室トイレ付き、本館はデラックスルームのみトイレ付、養生館は全室トイレは共用となります。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">岩盤浴とサウナはどこにありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">本館と高原館には「岩盤浴」があり、養生館は屋上の露天風呂に「サウナ」と「水風呂」があります。予約制1日1回無料で、ご利用いただけます。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">お部屋からの眺望について</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">本館は2階のお部屋からは海が見えます。1階のお部屋からは海は見えません。<br>養生館は、一部のデラックスルームから海が見えます。他のお部屋からは森が見えます。<br>高原館は、すべてのお部屋で木々を眺められます。<br>（詳細は各館のお部屋案内をご覧ください）</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">喫煙場所はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">館内はすべて禁煙となっております。屋外に指定の喫煙場所をご用意してあります。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- FAQ Featured (ご予約について) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">ご</span>予約について</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">滞在費のお支払いはどうなっていますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">滞在費は銀行振込みか、クレジットカードの事前決済となっております。<br>予約日が近くてお振込みが間に合わない方は、滞在中に現金かクレジットカードでも承ります。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">キャンセル料を教えてください</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">キャンセル料は下記の規定となっております。<br>連絡なしの不泊／<br>不着：100％、当日：100％、1日前まで：50％、7日前～：30％、<br>14日前～：20％、21日前～：10％<br><br>・日程変更の場合もキャンセル料が発生します。<br>・天災等で公共交通機関が利用できない場合以外は、体調不良等でもキャンセル料が発生します。<br>・滞在プランはセット料金となっておりますので、途中でお帰りになる場合もご返金はございません。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">予約後の変更・取り消し・返金について</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">宿泊日の22日前までは、オンラインで可能です。<br>それ以降の日程はお電話でお問合せください。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">宿泊予約はいつからできますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">ご予約希望日の6か月前の同日から受付けております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">キャンセル待ちはできますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">ご予約希望日が満室の場合、オンライン予約とお電話で承っております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">領収書の発行はしてもらえますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">はい、可能です。現地でフロントにお声かけください。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- FAQ Featured (その他) -->
  <section class="faq-featured">
    <h2 class="faq-featured__title"><span class="faq-featured__title-accent">そ</span>の他</h2>
    <div class="faq-featured__list">
      <details class="faq-featured__item" open>
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">近くにコンビニなどはありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">歩いて30～40分ほどのところに、コンビニとドラックストアがあります。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">近くにATMや郵便局はありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">伊豆高原駅周辺に、銀行と郵便局があります。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">伊豆高原の気候はどうですか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">東京とほぼ同じような気温になります。<br>館内は冷暖房が効いていますが、外を散歩することも多いので、寒い時期はしっかりした上着もお持ちください。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">虫よけは持って行った方がいい？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">虫よけはご用意しております。</p>
        </div>
      </details>
      <details class="faq-featured__item">
        <summary class="faq-featured__question-row">
          <span class="faq-featured__q">Q.</span>
          <span class="faq-featured__question">周辺に観光スポットはありますか？</span>
        </summary>
        <div class="faq-featured__answer">
          <span class="faq-featured__a">A.</span>
          <p class="faq-featured__answer-text">伊豆高原駅からバスで30分ほどのところに、リフトで登れる大室山があります。<br>頂上からの眺めは絶景で伊豆でも人気のスポットです。お車の方は、城ケ崎の吊り橋や一碧湖にも行かれる方が多いです。</p>
        </div>
      </details>
    </div>
  </section>

  <!-- お問合せセクション -->
  <section class="faq-contact">
    <div class="faq-contact__inner">
      <h2 class="faq-contact__title">お問合せ</h2>
      <p class="faq-contact__desc">もし気になることがあれば、お気軽にご相談ください。<br>安心して、最初の一歩を踏み出していただけたら嬉しいです。</p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="faq-contact__btn">
      <svg class="faq-contact__btn-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12.0009 23.5887C18.4012 23.5887 23.5896 18.4002 23.5896 11.9999C23.5896 5.5996 18.4012 0.411133 12.0009 0.411133C5.60057 0.411133 0.412109 5.5996 0.412109 11.9999C0.412109 18.4002 5.60057 23.5887 12.0009 23.5887Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17.8241 9.96875L12.0009 15.7919L6.17773 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>お問合せはこちら</span>
    </a>
  </section>

  <!-- CTA Section (プラン一覧と同じスタイル) -->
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
      <p class="cta-new__download-label"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">３館のプランの特徴と違いが<br>ひと目でわかる</span></p>
      <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/plans/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<script>
  // ページロード時にスクロール位置をリセット
  if (history.scrollRestoration) {
    history.scrollRestoration = 'manual';
  }
  window.scrollTo(0, 0);
</script>

<?php get_footer(); ?>
