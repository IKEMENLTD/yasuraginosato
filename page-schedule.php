<?php /* Template Name: 一日の過ごし方 */ ?>
<?php get_header(); ?>

  <!-- Hero Section -->
  <section class="hero hero--schedule">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/schedule/hero-schedule.webp'); ?>" alt="やすらぎの里 1日の流れ" class="hero__image pc-only">
      <img src="<?php echo yasuragi_asset('images/schedule/hero-schedule-sp.png'); ?>" alt="やすらぎの里 1日の流れ" class="hero__image sp-only">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">一日の<br class="sp-only">過ごし方</h1>
      <p class="hero__subtitle">Daily Schedule</p>
    </div>
  </section>

  <!-- Intro Section -->
  <section class="schedule-intro">
    <div class="schedule-intro__inner">
      <div class="schedule-intro__text">
        <h2 class="schedule-intro__title">気づいたら、<br class="sp-only">一日が整っている</h2>
        <p class="schedule-intro__desc">やすらぎの里での一日は、何かを頑張る時間ではありません。<br>おまかせの流れの中で、ただ過ごしているだけ。<br><br>それでも、気づいたら、体も心も整っている。<br>そんな一日です。</p>
      </div>
      <div class="schedule-intro__image">
        <img src="<?php echo yasuragi_asset('images/schedule/intro-image.webp'); ?>" alt="養生館・庭園露天風呂">
      </div>
    </div>
  </section>

  <!-- 本館での１日 Section - スクロール連動 -->
  <section class="honkan-day">
    <div class="honkan-day__header">
      <img src="<?php echo yasuragi_asset('images/schedule/honkan-deco.svg'); ?>" alt="" class="honkan-day__deco">
      <h2 class="honkan-day__title">本館での１日</h2>
    </div>
    <div class="honkan-day__scroll-area">
      <div class="honkan-day__sticky">
        <div class="honkan-day__line"></div>
        <div class="honkan-day__row">
          <button class="honkan-day__nav honkan-day__nav--prev" aria-label="前へ">
            <svg width="35" height="35" viewBox="0 0 35 35" fill="none"><circle cx="17.5" cy="17.5" r="17.5" fill="#E8D7AF"/><path d="M26.4723 18.1153C26.6676 17.92 26.6676 17.6034 26.4723 17.4082L23.2903 14.2262C23.0951 14.0309 22.7785 14.0309 22.5832 14.2262C22.388 14.4214 22.388 14.738 22.5832 14.9333L25.4117 17.7617L22.5832 20.5901C22.388 20.7854 22.388 21.102 22.5832 21.2973C22.7785 21.4925 23.0951 21.4925 23.2903 21.2973L26.4723 18.1153ZM9.40234 17.7617V18.2617H26.1188V17.7617V17.2617H9.40234V17.7617Z" fill="white" transform="scale(-1,1) translate(-35,0)"/></svg>
          </button>
          <div class="honkan-day__image-wrap">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-image.webp'); ?>" alt="目覚めのヨガ" class="honkan-day__img honkan-day__img--active" data-index="0">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-2.webp'); ?>" alt="朝の散歩" class="honkan-day__img" data-index="1">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-3.webp'); ?>" alt="施術の時間" class="honkan-day__img" data-index="2">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-4.webp'); ?>" alt="朝食" class="honkan-day__img" data-index="3">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-5.webp'); ?>" alt="自由時間" class="honkan-day__img" data-index="4">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-6.webp'); ?>" alt="夕方の体操" class="honkan-day__img" data-index="5">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-7.webp'); ?>" alt="夕食" class="honkan-day__img" data-index="6">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-8.webp'); ?>" alt="講座・安眠ヨガ" class="honkan-day__img" data-index="7">
            <img src="<?php echo yasuragi_asset('images/schedule/honkan-day-9.webp'); ?>" alt="消灯" class="honkan-day__img" data-index="8">
          </div>
          <div class="honkan-day__text-wrap">
            <div class="honkan-day__text-item honkan-day__text-item--active" data-index="0">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">6：30</span>
                <span class="honkan-day__name">目覚めのヨガ・瞑想</span>
              </div>
              <p class="honkan-day__desc">ゆっくり体を動かし、少しずつ目覚めていく。呼吸が深くなり、思考も静かになっていく。一日の始まりは、自分に戻る時間から。</p>
            </div>
            <div class="honkan-day__text-item" data-index="1">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">7：00</span>
                <span class="honkan-day__name">朝の散歩</span>
              </div>
              <p class="honkan-day__desc">朝の空気の中を歩く。それだけで、体が軽くなる。歩いた後は、海の見えるテラスでひと休み。静かな時間が、ゆっくり流れていきます。</p>
            </div>
            <div class="honkan-day__text-item" data-index="2">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">8：00</span>
                <span class="honkan-day__name">施術の時間</span>
              </div>
              <p class="honkan-day__desc">体に触れてもらうと、今の自分の状態に気づく。気持ちよさだけでなく、体と向き合う時間です。</p>
              <p class="honkan-day__note">※ 施術時間は8：00～15：00の間で、日によって変わります。</p>
            </div>
            <div class="honkan-day__text-item" data-index="3">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">10：00</span>
                <span class="honkan-day__name">朝食（断食の方はスムージー）</span>
              </div>
              <p class="honkan-day__desc">断食の方は、フレッシュなスムージー。空っぽになった体に、やさしく染み渡る。養生食の方は、素材の味を感じる、やさしい食事。</p>
            </div>
            <div class="honkan-day__text-item" data-index="4">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">日中</span>
                <span class="honkan-day__name">自由時間（散歩や観光、温泉三昧）</span>
              </div>
              <p class="honkan-day__desc">断食の方は、フレッシュなスムージー。空っぽになった体に、やさしく染み渡る。養生食の方は、素材の味を感じる、やさしい食事。</p>
            </div>
            <div class="honkan-day__text-item" data-index="5">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">17：00</span>
                <span class="honkan-day__name">夕方の体操（セルフケア）</span>
              </div>
              <p class="honkan-day__desc">自分の体をいたわる時間。自分で出来るケアを少しずつ身に着けていく。日常に戻ってからも続けられる整え方です。</p>
            </div>
            <div class="honkan-day__text-item" data-index="6">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">18：00</span>
                <span class="honkan-day__name">夕食（断食の方はお味噌汁）</span>
              </div>
              <p class="honkan-day__desc">断食の方は、具のないお味噌汁。それでも、不思議と満たされていく。養生食は、体にやさしく、美味しい食事。「整う食事」を体で感じる時間です。</p>
            </div>
            <div class="honkan-day__text-item" data-index="7">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">19：00</span>
                <span class="honkan-day__name">講座・安眠ヨガ</span>
              </div>
              <p class="honkan-day__desc">これからの暮らしをどう整えていくか。<br>無理なく続けられる方法をやさしく学びます。</p>
            </div>
            <div class="honkan-day__text-item" data-index="8">
              <div class="honkan-day__time-row">
                <span class="honkan-day__time">22：00</span>
                <span class="honkan-day__name">消灯</span>
              </div>
              <p class="honkan-day__desc">きづけば、自然と眠くなっている。刺激の少ない環境の中で、体が本来のリズムに戻っていく。ただ、流れに身をゆだねていくるだけ。</p>
            </div>
          </div>
          <button class="honkan-day__nav honkan-day__nav--next" aria-label="次へ">
            <svg width="35" height="35" viewBox="0 0 35 35" fill="none"><circle cx="17.5" cy="17.5" r="17.5" fill="#E8D7AF"/><path d="M26.4723 18.1153C26.6676 17.92 26.6676 17.6034 26.4723 17.4082L23.2903 14.2262C23.0951 14.0309 22.7785 14.0309 22.5832 14.2262C22.388 14.4214 22.388 14.738 22.5832 14.9333L25.4117 17.7617L22.5832 20.5901C22.388 20.7854 22.388 21.102 22.5832 21.2973C22.7785 21.4925 23.0951 21.4925 23.2903 21.2973L26.4723 18.1153ZM9.40234 17.7617V18.2617H26.1188V17.7617V17.2617H9.40234V17.7617Z" fill="white"/></svg>
          </button>
        </div>
        <div class="honkan-day__line"></div>
        <div class="honkan-day__dots">
          <button class="honkan-day__dot honkan-day__dot--active" data-index="0"></button>
          <button class="honkan-day__dot" data-index="1"></button>
          <button class="honkan-day__dot" data-index="2"></button>
          <button class="honkan-day__dot" data-index="3"></button>
          <button class="honkan-day__dot" data-index="4"></button>
          <button class="honkan-day__dot" data-index="5"></button>
          <button class="honkan-day__dot" data-index="6"></button>
          <button class="honkan-day__dot" data-index="7"></button>
          <button class="honkan-day__dot" data-index="8"></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ととのえる旅 Section -->
  <section class="totonoe-tabi">
    <img src="<?php echo yasuragi_asset('images/schedule/totonoe-tabi.webp'); ?>" alt="ととのえる、旅。" class="totonoe-tabi__illustration">
    <div class="totonoe-tabi__bottom">
      <img src="<?php echo yasuragi_asset('images/schedule/totonoe-timeline.webp'); ?>" alt="初日から最終日への流れ" class="totonoe-tabi__timeline pc-only">
      <img src="<?php echo yasuragi_asset('images/schedule/totonoe-timeline-sp.png'); ?>" alt="初日から最終日への流れ" class="totonoe-tabi__timeline-sp sp-only">
      <p class="totonoe-tabi__text">空っぽ→ゆるむ→満たされる</p>
    </div>
  </section>

  <!-- 3館の各プラン Section -->
  <section class="plan-cards-section">
    <div class="plan-cards-section__grid">
      <div class="plan-cards-section__card">
        <div class="plan-cards-section__img-wrap">
          <img src="<?php echo yasuragi_asset('images/schedule/plan-card-honkan.webp'); ?>" alt="本館" class="plan-cards-section__img">
          <span class="plan-cards-section__img-label">HONKAN</span>
        </div>
        <div class="plan-cards-section__info">
          <p class="plan-cards-section__title">３館の各プラン</p>
          <p class="plan-cards-section__link">詳しいスケジュールを見る→</p>
        </div>
      </div>
      <div class="plan-cards-section__card">
        <div class="plan-cards-section__img-wrap">
          <img src="<?php echo yasuragi_asset('images/schedule/plan-card-yojukan.webp'); ?>" alt="養生館" class="plan-cards-section__img">
          <span class="plan-cards-section__img-label">YOJYOKAN</span>
        </div>
        <div class="plan-cards-section__info">
          <p class="plan-cards-section__title">養生館4泊プラン</p>
          <p class="plan-cards-section__link">詳しいスケジュールを見る→</p>
        </div>
      </div>
      <div class="plan-cards-section__card">
        <div class="plan-cards-section__img-wrap">
          <img src="<?php echo yasuragi_asset('images/schedule/plan-card-kogenkan.webp'); ?>" alt="高原館" class="plan-cards-section__img">
          <span class="plan-cards-section__img-label">KOGENKAN</span>
        </div>
        <div class="plan-cards-section__info">
          <p class="plan-cards-section__title">高原館3泊プラン</p>
          <p class="plan-cards-section__link">詳しいスケジュールを見る→</p>
        </div>
      </div>
    </div>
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
      <p class="cta-new__download-label">３館のプランの特徴と違いが<br class="sp-only">ひと目でわかる</p>
      <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-new__download-link">
        <img src="<?php echo yasuragi_asset('images/icon-download.svg'); ?>" alt="" class="cta-new__download-icon">
        資料ダウンロードはこちら
      </a>
    </div>
  </section>

<script>
// 本館での１日 - スクロール連動(PC) & スライダー(SP)
document.addEventListener('DOMContentLoaded', function() {
  const scrollArea = document.querySelector('.honkan-day__scroll-area');
  if (!scrollArea) return;

  const images = scrollArea.querySelectorAll('.honkan-day__img');
  const textItems = scrollArea.querySelectorAll('.honkan-day__text-item');
  const dots = document.querySelectorAll('.honkan-day__dot');
  const prevBtn = document.querySelector('.honkan-day__nav--prev');
  const nextBtn = document.querySelector('.honkan-day__nav--next');
  const totalItems = images.length;
  let currentIndex = 0;

  function updateActive(index) {
    images.forEach(img => img.classList.remove('honkan-day__img--active'));
    textItems.forEach(item => item.classList.remove('honkan-day__text-item--active'));
    dots.forEach(dot => dot.classList.remove('honkan-day__dot--active'));
    if (images[index]) images[index].classList.add('honkan-day__img--active');
    if (textItems[index]) textItems[index].classList.add('honkan-day__text-item--active');
    if (dots[index]) dots[index].classList.add('honkan-day__dot--active');
    currentIndex = index;
  }

  function isMobile() {
    return window.innerWidth <= 768;
  }

  // PC: スクロール連動
  window.addEventListener('scroll', function() {
    if (isMobile()) return;
    const rect = scrollArea.getBoundingClientRect();
    const scrollHeight = scrollArea.offsetHeight - window.innerHeight;
    const progress = Math.max(0, Math.min(1, -rect.top / scrollHeight));
    const index = Math.min(Math.floor(progress * totalItems), totalItems - 1);
    updateActive(index);
  });

  // SP: ボタン操作
  if (prevBtn) {
    prevBtn.addEventListener('click', function() {
      const newIndex = (currentIndex - 1 + totalItems) % totalItems;
      updateActive(newIndex);
    });
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', function() {
      const newIndex = (currentIndex + 1) % totalItems;
      updateActive(newIndex);
    });
  }
  dots.forEach(function(dot) {
    dot.addEventListener('click', function() {
      updateActive(parseInt(dot.dataset.index));
    });
  });
});

// Meal Course Slider with Auto-play
document.addEventListener('DOMContentLoaded', function() {
  const sliders = document.querySelectorAll('.meal-course-new__slider');

  sliders.forEach(slider => {
    const slides = slider.querySelectorAll('.meal-course-new__slide');
    const dots = slider.querySelectorAll('.meal-course-new__dot');
    let currentIndex = 0;

    // スライドを切り替える関数
    function goToSlide(index) {
      slides.forEach(s => s.classList.remove('meal-course-new__slide--active'));
      dots.forEach(d => d.classList.remove('meal-course-new__dot--active'));
      slides[index].classList.add('meal-course-new__slide--active');
      dots[index].classList.add('meal-course-new__dot--active');
      currentIndex = index;
    }

    // 次のスライドへ
    function nextSlide() {
      const nextIndex = (currentIndex + 1) % slides.length;
      goToSlide(nextIndex);
    }

    // ドットクリックで切り替え
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => {
        goToSlide(index);
      });
    });

    // 3秒ごとに自動切り替え
    setInterval(nextSlide, 3000);
  });
});
</script>

<?php get_footer(); ?>
