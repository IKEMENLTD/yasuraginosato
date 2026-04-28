<?php
/**
 * 投稿詳細テンプレート（article デザイン）
 */
get_header();

// 日付の分解
$post_year  = get_the_date('Y');
$post_month = get_the_date('n');
$post_day   = get_the_date('j');
?>

  <!-- ==================== Breadcrumb ==================== -->
  <nav class="breadcrumb">
    <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="breadcrumb__item">
      <svg class="breadcrumb__home-icon" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10.2979 0L0 7.35799V20H8.10896V13.2447H12.4843V20H20.5933V7.35799L10.2979 0Z" fill="#352304"/>
      </svg>
      ホーム
    </a>
    <span class="breadcrumb__separator">
      <svg width="5" height="9" viewBox="0 0 5 9" fill="none"><path d="M1 1L4 4.5L1 8" stroke="#352304" stroke-width="1"/></svg>
    </span>
    <span class="breadcrumb__current"><?php the_title(); ?></span>
  </nav>

  <!-- ==================== Main Layout ==================== -->
  <div class="blog-layout">
    <!-- ===== Article (Left Column) ===== -->
    <main class="article">
      <div class="article__inner">
        <!-- Article Header -->
        <div class="article__header">
          <div class="article__header-top">
            <div class="article__header-row">
              <div class="article__date-group">
                <span class="article__date-year"><?php echo $post_year; ?></span>
                <div class="article__date-md">
                  <span class="article__date-month"><?php echo $post_month; ?></span>
                  <span class="article__date-slash">/</span>
                  <span class="article__date-day"><?php echo $post_day; ?></span>
                </div>
              </div>
              <span class="article__header-line"></span>
              <h1 class="article__title"><?php the_title(); ?></h1>
            </div>
            <div class="article__meta-row">
              <?php $cats = get_the_category(); if ($cats) : ?>
              <div class="article__meta-item">
                <svg width="14" height="11" viewBox="0 0 14 11" fill="none"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 0 0 0.49167 0 1.09814V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="#352304"/></svg>
                <span class="article__category"><?php echo esc_html($cats[0]->name); ?></span>
              </div>
              <?php endif; ?>
              <div class="article__meta-item">
                <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M5 0C2.24 0 0 2.24 0 5s2.24 5 5 5 5-2.24 5-5S7.76 0 5 0zm0 9c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm.5-6.5h-1v3l2.5 1.5.5-.82-2-1.18V2.5z" fill="#9c9c9c"/></svg>
                <span class="article__date-label"><?php echo get_the_date('Y年m月d日'); ?></span>
              </div>
              <?php if (get_the_modified_date('Y-m-d') !== get_the_date('Y-m-d')) : ?>
              <div class="article__meta-item">
                <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="4.5" stroke="#9c9c9c"/><path d="M3 5h4M5 3v4" stroke="#9c9c9c"/></svg>
                <span class="article__date-label"><?php echo get_the_modified_date('Y年m月d日'); ?></span>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php if (has_post_thumbnail()) : ?>
          <div class="article__hero">
            <?php the_post_thumbnail('large', array('class' => 'article__hero-img')); ?>
          </div>
          <?php endif; ?>
        </div>

        <!-- Article Body -->
        <div class="article__body">
          <div class="article__content">
            <?php the_content(); ?>
          </div>

          <!-- CTA: Download -->
          <div class="article__cta-download">
            <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="article__cta-download-box" aria-label="資料ダウンロードはこちら"></a>
          </div>

          <!-- Reserve Button -->
          <div class="article__reserve">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="article__reserve-btn">予約する</a>
          </div>
        </div>

        <!-- Related Articles -->
        <div class="article__related">
          <div class="article__related-header">
            <span class="article__related-line"></span>
            <h3 class="article__related-title">関連記事</h3>
          </div>
          <div class="article__related-grid">
            <?php
            $current_tags = wp_get_post_tags(get_the_ID(), array('fields' => 'ids'));
            $related_args = array(
                'posts_per_page' => 3,
                'post__not_in'   => array(get_the_ID()),
                'post_status'    => 'publish',
            );
            if ($current_tags) {
                $related_args['tag__in'] = $current_tags;
            }
            $related = new WP_Query($related_args);
            if ($related->have_posts()) : while ($related->have_posts()) : $related->the_post();
            ?>
            <a href="<?php the_permalink(); ?>" class="article__related-card">
              <div class="article__related-thumb">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('thumbnail'); ?>
                <?php else : ?>
                  <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="">
                <?php endif; ?>
              </div>
              <div class="article__related-info">
                <p class="article__related-name"><?php the_title(); ?></p>
                <div class="article__related-meta">
                  <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M5 0C2.24 0 0 2.24 0 5s2.24 5 5 5 5-2.24 5-5S7.76 0 5 0zm0 9c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm.5-6.5h-1v3l2.5 1.5.5-.82-2-1.18V2.5z" fill="#9c9c9c"/></svg>
                  <span class="article__related-date"><?php echo get_the_date('Y年m月d日'); ?></span>
                </div>
              </div>
            </a>
            <?php endwhile; endif; wp_reset_postdata(); ?>
          </div>
        </div>
      </div>
    </main>

    <!-- ===== Sidebar (Right Column) ===== -->
    <aside class="sidebar">
      <!-- Author Widget -->
      <div class="sidebar__widget sidebar__author">
        <div class="sidebar__author-visual">
          <div class="sidebar__author-cover">
            <img src="<?php echo yasuragi_asset('images/blog/author-cover.webp'); ?>" alt="">
          </div>
          <div class="sidebar__author-avatar">
            <img src="<?php echo yasuragi_asset('images/blog/author-avatar.webp'); ?>" alt="やすらぎの里">
          </div>
        </div>
        <div class="sidebar__author-info">
          <h3 class="sidebar__author-name">やすらぎの里</h3>
          <p class="sidebar__author-desc">やすらぎの里は従来の「厳しい断食道場」とは異なり、やさしく、ととのえる断食をコンセプトにしています。<br><br>断食と合わせて、温泉・マッサージ・ヨガ・瞑想などを組み合わせ、体も心も軽くなる"リセットの旅"を実現。</p>
          <div class="sidebar__author-sns">
            <a href="#" class="sidebar__sns-link"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-1.webp'); ?>" alt="X"></a>
            <a href="#" class="sidebar__sns-link"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-2.webp'); ?>" alt="Facebook"></a>
            <a href="#" class="sidebar__sns-link"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-3.webp'); ?>" alt="Instagram"></a>
            <a href="#" class="sidebar__sns-link"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-4.webp'); ?>" alt="LINE"></a>
          </div>
        </div>
      </div>

      <!-- Popular Posts Widget -->
      <div class="sidebar__widget sidebar__popular">
        <div class="sidebar__widget-header">
          <span>人気記事</span>
        </div>
        <div class="sidebar__popular-list">
          <?php
          if (function_exists('wpp_get_mostpopular')) :
              // WP Popular Posts プラグインで人気順取得
              $popular_posts = new WP_Query(array(
                  'posts_per_page' => 3,
                  'post_status'    => 'publish',
                  'meta_key'       => 'wpp_views',
                  'orderby'        => 'meta_value_num',
                  'order'          => 'DESC',
              ));
              $popular = $popular_posts;
          else :
              $popular = new WP_Query(array(
                  'posts_per_page' => 3,
                  'post_status'    => 'publish',
              ));
          endif;
          $rank = 0;
          $rank_classes = array('gold', 'silver', 'bronze');
          if ($popular->have_posts()) : while ($popular->have_posts()) : $popular->the_post();
          $rank_class = isset($rank_classes[$rank]) ? $rank_classes[$rank] : 'bronze';
          $rank++;
          ?>
          <a href="<?php the_permalink(); ?>" class="sidebar__popular-item">
            <span class="sidebar__popular-rank sidebar__popular-rank--<?php echo $rank_class; ?>"><?php echo $rank; ?></span>
            <div class="sidebar__popular-thumb">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium'); ?>
              <?php else : ?>
                <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="">
              <?php endif; ?>
            </div>
            <div class="sidebar__popular-info">
              <p class="sidebar__popular-title"><?php the_title(); ?></p>
              <div class="sidebar__popular-meta">
                <?php $p_cats = get_the_category(); if ($p_cats) : ?>
                <svg width="15" height="12" viewBox="0 0 14 11" fill="none"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 0 0 0.49167 0 1.09814V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="#352304"/></svg>
                <span><?php echo esc_html($p_cats[0]->name); ?></span>
                <?php endif; ?>
              </div>
            </div>
          </a>
          <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>
      </div>

      <!-- Recent Posts Widget -->
      <div class="sidebar__widget sidebar__recent">
        <div class="sidebar__widget-header">
          <span>新着記事</span>
        </div>
        <div class="sidebar__recent-list">
          <?php
          $recent = new WP_Query(array(
              'posts_per_page' => 3,
              'post_status'    => 'publish',
          ));
          if ($recent->have_posts()) : while ($recent->have_posts()) : $recent->the_post();
          ?>
          <a href="<?php the_permalink(); ?>" class="sidebar__recent-item">
            <div class="sidebar__recent-thumb">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('thumbnail'); ?>
              <?php else : ?>
                <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="">
              <?php endif; ?>
            </div>
            <div class="sidebar__recent-info">
              <p class="sidebar__recent-title"><?php the_title(); ?></p>
              <div class="sidebar__recent-meta">
                <span class="sidebar__recent-meta-item">
                  <svg width="8" height="8" viewBox="0 0 10 10" fill="none"><path d="M5 0C2.24 0 0 2.24 0 5s2.24 5 5 5 5-2.24 5-5S7.76 0 5 0zm0 9c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm.5-6.5h-1v3l2.5 1.5.5-.82-2-1.18V2.5z" fill="#9c9c9c"/></svg>
                  <span class="sidebar__recent-date"><?php echo get_the_date('Y年m月d日'); ?></span>
                </span>
                <?php $r_cats = get_the_category(); if ($r_cats) : ?>
                <span class="sidebar__recent-meta-item">
                  <svg width="12" height="9" viewBox="0 0 14 11" fill="none"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 0 0 0.49167 0 1.09814V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="#9c9c9c"/></svg>
                  <span class="sidebar__recent-cat"><?php echo esc_html($r_cats[0]->name); ?></span>
                </span>
                <?php endif; ?>
              </div>
            </div>
          </a>
          <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>
      </div>

      <!-- Category Widget -->
      <div class="sidebar__widget sidebar__category">
        <div class="sidebar__widget-header">
          <span>カテゴリー</span>
        </div>
        <ul class="sidebar__category-list">
          <?php
          $categories = get_categories(array('hide_empty' => false));
          foreach ($categories as $cat) :
            if ($cat->slug === 'uncategorized') continue;
          ?>
          <li>
            <a href="<?php echo get_category_link($cat->term_id); ?>">
              <svg width="18" height="14" viewBox="0 0 14 11" fill="none"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 0 0 0.49167 0 1.09814V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="#352304"/></svg>
              <?php echo esc_html($cat->name); ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>

<script>
  if (history.scrollRestoration) {
    history.scrollRestoration = 'manual';
  }
  window.scrollTo(0, 0);
</script>

<?php get_footer(); ?>
