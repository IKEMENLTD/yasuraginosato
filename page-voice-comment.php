<?php /* Template Name: お客様の声 - コメント */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero ==================== -->
  <section class="hero">
    <div class="hero__inner">
      <div class="hero__text">
        <h1 class="hero__title">お客様の声</h1>
        <p class="hero__subtitle">Customer Reviews</p>
      </div>
    </div>
  </section>

  <!-- ==================== Breadcrumb ==================== -->
  <nav class="breadcrumb">
    <div class="breadcrumb__inner">
      <a href="<?php echo esc_url(home_url('/voice/')); ?>" class="breadcrumb__item">お客様の声</a>
      <svg class="breadcrumb__sep" width="5" height="9" viewBox="0 0 5 9" fill="none"><path d="M1 1L4 4.5L1 8" stroke="#352304" stroke-width="1"/></svg>
      <span class="breadcrumb__item breadcrumb__item--current">コメント</span>
    </div>
  </nav>

  <!-- ==================== Intro Section ==================== -->
  <section class="intro">
    <div class="intro__inner">
      <h2 class="intro__title">やすらぎの里で過<br class="sp-only">ごした方の声を<br>ご紹介します。</h2>

      <div class="intro__featured">
        <div class="intro__featured-photo">
          <img src="<?php echo yasuragi_asset('images/voice-comment/featured-photo.webp'); ?>" alt="">
        </div>
        <div class="intro__featured-content">
          <h3 class="intro__featured-heading">気づいたら、ずっと頑張り続けていました。</h3>
          <div class="intro__featured-attr">
            <span>50代</span>
            <span class="intro__featured-divider"></span>
            <span>女性</span>
          </div>
          <p class="intro__featured-text">家族のこと、仕事のこと。<br>自分のことは後回しで、気づけば心も体も疲れていました。<br>やすらぎの里に来て、何もしない時間の中で、「これでいいんだ」と思えたんです。<br>それから少しずつ、自分を大切にできるようになりました。<br>今では、人生の節目に戻ってくる場所になっています。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== Comments Section ==================== -->
  <section class="comments">
    <div class="comments__inner">
      <h2 class="comments__title">「空っぽで、満たされた」</h2>

      <!-- Page 1 -->
      <div class="comments__list" data-page="1">
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-1.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-1.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>40代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-1.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
        <div class="comments__card comments__card--reverse">
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-2.webp'); ?>" alt="お客様の手書きコメント">
          </div>
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-2.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-2.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>40代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
        </div>
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-3.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-3.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-3.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
        <div class="comments__card comments__card--reverse">
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-4.webp'); ?>" alt="お客様の手書きコメント">
          </div>
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-4.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-4.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>60代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Page 2 -->
      <div class="comments__list" data-page="2" style="display:none;">
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-5.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-5.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-5.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
        <div class="comments__card comments__card--reverse">
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-6.webp'); ?>" alt="お客様の手書きコメント">
          </div>
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-6.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-6.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
        </div>
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-7.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-7.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-7.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
        <div class="comments__card comments__card--reverse">
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-8.webp'); ?>" alt="お客様の手書きコメント">
          </div>
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-8.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-8.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Page 3 -->
      <div class="comments__list" data-page="3" style="display:none;">
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-9.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-9.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>20代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-9.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
        <div class="comments__card comments__card--reverse">
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-10.webp'); ?>" alt="お客様の手書きコメント">
          </div>
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-10.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-10.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
        </div>
        <div class="comments__card">
          <div class="comments__card-photo">
            <img src="<?php echo yasuragi_asset('images/voice-comment/person-11.webp'); ?>" alt="">
            <img src="<?php echo yasuragi_asset('images/voice-comment/avatar-frame-11.png'); ?>" alt="" class="comments__card-avatar sp-only">
            <div class="comments__card-attr">
              <span>50代</span>
              <span class="comments__card-divider"></span>
              <span>女性</span>
            </div>
          </div>
          <div class="comments__card-letter">
            <img src="<?php echo yasuragi_asset('images/voice-comment/letter-11.webp'); ?>" alt="お客様の手書きコメント">
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="comments__pagination">
        <span class="comments__pagination-count">全11件</span>
        <div class="comments__pagination-pages">
          <a href="#" class="comments__pagination-page comments__pagination-page--active">1</a>
          <a href="#" class="comments__pagination-page">2</a>
          <a href="#" class="comments__pagination-page">3</a>
          <a href="#" class="comments__pagination-next">
            <svg width="12" height="24" viewBox="0 0 12 24" fill="none"><path d="M2 2L10 12L2 22" stroke="#352304" stroke-width="1.5"/></svg>
          </a>
        </div>
      </div>

      <!-- Related Links -->
      <div class="comments__related">
        <a href="<?php echo esc_url(home_url('/firsttime/')); ?>" class="comments__related-card">
          <img src="<?php echo yasuragi_asset('images/voice-comment/related-firsttime.webp'); ?>" alt="" class="comments__related-bg">
          <div class="comments__related-content">
            <span class="comments__related-label">はじめての方へ</span>
            <span class="comments__related-arrow">
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <circle cx="20" cy="20" r="19.5" stroke="white"/>
                <path d="M8 20H32M32 20L26 14M32 20L26 26" stroke="white" stroke-width="1"/>
              </svg>
            </span>
          </div>
        </a>
        <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="comments__related-card">
          <img src="<?php echo yasuragi_asset('images/voice-comment/related-plans.webp'); ?>" alt="" class="comments__related-bg">
          <div class="comments__related-content">
            <span class="comments__related-label">プラン紹介</span>
            <span class="comments__related-arrow">
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <circle cx="20" cy="20" r="19.5" stroke="white"/>
                <path d="M8 20H32M32 20L26 14M32 20L26 26" stroke="white" stroke-width="1"/>
              </svg>
            </span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="cta">
    <div class="cta__inner">
      <div class="cta__buttons">
        <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="cta__btn cta__btn--orange">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <path d="M23.5625 0H2.4375C1.09125 0 0 1.09125 0 2.4375V23.5625C0 24.9088 1.09125 26 2.4375 26H23.5625C24.9088 26 26 24.9088 26 23.5625V2.4375C26 1.09125 24.9088 0 23.5625 0ZM23.9688 23.5625C23.9688 23.7862 23.7862 23.9688 23.5625 23.9688H2.4375C2.21375 23.9688 2.03125 23.7862 2.03125 23.5625V5.28125H23.9688V23.5625ZM22.5781 2.74375C22.5781 3.27625 22.1463 3.70813 21.6138 3.70813C21.0813 3.70813 20.6494 3.27625 20.6494 2.74375C20.6494 2.21125 21.0813 1.77937 21.6138 1.77937C22.1463 1.77937 22.5781 2.21125 22.5781 2.74375ZM19.0 2.74375C19.0 3.27625 18.5681 3.70813 18.0356 3.70813C17.5031 3.70813 17.0713 3.27625 17.0713 2.74375C17.0713 2.21125 17.5031 1.77937 18.0356 1.77937C18.5681 1.77937 19.0 2.21125 19.0 2.74375ZM15.4219 2.74375C15.4219 3.27625 14.99 3.70813 14.4575 3.70813C13.925 3.70813 13.4931 3.27625 13.4931 2.74375C13.4931 2.21125 13.925 1.77937 14.4575 1.77937C14.99 1.77937 15.4219 2.21125 15.4219 2.74375Z" fill="#fffbf1"/>
            <rect x="4.875" y="9.75" width="7.719" height="1.625" fill="#fffbf1"/>
            <rect x="4.875" y="13.8125" width="7.719" height="1.625" fill="#fffbf1"/>
            <rect x="4.875" y="17.875" width="16.656" height="1.625" fill="#fffbf1"/>
            <rect x="15.4375" y="9.75" width="6.094" height="6.094" fill="#fffbf1"/>
          </svg>
          <span>WEBで予約</span>
        </a>
        <a href="tel:0557552668" class="cta__btn cta__btn--green">
          <img src="<?php echo yasuragi_asset('images/voice-comment/phone-icon.png'); ?>" alt="" width="35" height="26">
          <span>電話で予約</span>
        </a>
      </div>
      <a href="<?php echo esc_url(yasuragi_asset('assets/download.pdf')); ?>" target="_blank" download class="cta__download">
        <p class="cta__download-sub">３館のプランの特徴と違いが<br class="sp-only">ひと目でわかる</p>
        <div class="cta__download-main-row">
          <svg class="cta__download-icon" width="21" height="26" viewBox="0 0 20.578 26" fill="none">
            <path d="M7.383 0L0 7.382V26H20.578V0H7.383ZM18.871 24.293H1.707V8.378H8.379V8.378L8.379 1.707H18.871V24.293Z" fill="#fffbf1"/>
          </svg>
          <p class="cta__download-main">資料ダウンロードはこちら</p>
        </div>
      </a>
    </div>
  </section>

  <script>
  (function() {
    var pages = document.querySelectorAll('.comments__list[data-page]');
    var btns = document.querySelectorAll('.comments__pagination-page');
    var nextBtn = document.querySelector('.comments__pagination-next');

    function switchPage(num) {
      pages.forEach(function(p) {
        p.style.display = p.dataset.page === String(num) ? '' : 'none';
      });
      btns.forEach(function(b) {
        if (b.textContent.trim() === String(num)) {
          b.classList.add('comments__pagination-page--active');
        } else {
          b.classList.remove('comments__pagination-page--active');
        }
      });
      var activeList = document.querySelector('.comments__list[data-page="' + num + '"]');
      if (activeList) {
        var rect = activeList.getBoundingClientRect();
        var headerH = document.querySelector('#header-placeholder') ? document.querySelector('#header-placeholder').offsetHeight : 60;
        window.scrollTo({ top: window.pageYOffset + rect.top - headerH - 50, behavior: 'smooth' });
      }
    }

    btns.forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        switchPage(parseInt(this.textContent.trim()));
      });
    });

    if (nextBtn) {
      nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        var current = document.querySelector('.comments__pagination-page--active');
        var next = current.nextElementSibling;
        if (next && next.classList.contains('comments__pagination-page')) {
          switchPage(parseInt(next.textContent.trim()));
        }
      });
    }
  })();
  </script>

<?php get_footer(); ?>
