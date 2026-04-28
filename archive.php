<?php
/**
 * アーカイブテンプレート（カテゴリー・タグ）
 */
get_header();
?>

<main class="blog-page">
  <!-- Hero -->
  <section class="blog-hero">
    <div class="blog-hero__bg">
      <img src="<?php echo yasuragi_asset('images/blog/hero-blog.webp'); ?>" alt="ブログ" class="blog-hero__image">
    </div>
    <div class="blog-hero__overlay"></div>
  </section>

  <div class="blog-layout">
    <div class="blog-layout__inner">
      <!-- Main Content -->
      <div class="blog-main">
        <h2 class="blog-main__heading">
          <?php if (is_category()) : ?>
            <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.3803 2.90574H8.76256C7.86804 2.90574 7.14287 2.28001 7.14287 1.50814V1.3976C7.14287 0.625736 6.4177 0 5.52319 0H1.61968C0.725168 3.03358e-05 0 0.625767 0 1.39763V2.90574V4.40257V12.6024C0 13.3743 0.725168 14 1.61968 14H16.3803C17.2748 14 18 13.3743 18 12.6024V4.30338C18 3.53151 17.2748 2.90574 16.3803 2.90574Z" fill="#352304"/></svg>
            <?php single_cat_title(); ?>
          <?php elseif (is_tag()) : ?>
            #<?php single_tag_title(); ?>
          <?php endif; ?>
        </h2>

        <?php if (have_posts()) : ?>
          <div class="blog-list">
            <?php while (have_posts()) : the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="blog-card">
                <div class="blog-card__thumb">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large'); ?>
                  <?php else : ?>
                    <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="">
                  <?php endif; ?>
                </div>
                <div class="blog-card__body">
                  <div class="blog-card__meta">
                    <?php
                    $cats = get_the_category();
                    if ($cats) : ?>
                      <span class="blog-card__category">
                        <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.6503 2.49064H7.30213C6.5567 2.49064 5.95239 1.95429 5.95239 1.29269V1.19794C5.95239 0.536346 5.34809 0 4.60266 0H1.34974C0.604307 2.60021e-05 0 0.536372 0 1.19797V2.49064V3.77363V10.8021C0 11.4637 0.604307 12 1.34974 12H13.6503C14.3957 12 15 11.4637 15 10.8021V3.68861C15 3.02701 14.3957 2.49064 13.6503 2.49064Z" fill="#352304"/></svg>
                        <?php echo esc_html($cats[0]->name); ?>
                      </span>
                    <?php endif; ?>
                    <time class="blog-card__date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
                      <svg width="10" height="10" viewBox="0 0 10 10" fill="none"><path d="M8.28705 0.87693V1.409C8.28705 1.74153 8.01641 2.0124 7.68359 2.0124C7.35103 2.0124 7.08054 1.7415 7.08054 1.409V0.87693H5.60379V1.409C5.60379 1.74153 5.33315 2.0124 5.00032 2.0124C4.66739 2.0124 4.39691 1.7415 4.39691 1.409V0.87693H2.92035V1.409C2.92035 1.74153 2.6497 2.0124 2.31689 2.0124C1.98402 2.0124 1.71356 1.7415 1.71356 1.409V0.87693H0.34897V10H9.65103V0.87693H8.28705ZM9.11438 4.99135V7.13793V7.31663V9.46333H6.43119H6.25231H3.75021H3.56882H0.885693V7.31663V7.13793V4.99135V2.48686H3.56882H3.75021H6.25231H6.43119H9.11438V4.99135Z" fill="#352304"/></svg>
                      <?php echo get_the_date('Y年m月d日'); ?>
                    </time>
                  </div>
                  <h3 class="blog-card__title"><?php the_title(); ?></h3>
                  <p class="blog-card__excerpt"><?php echo get_the_excerpt(); ?></p>
                </div>
              </a>
            <?php endwhile; ?>
          </div>

          <nav class="blog-pagination">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => '&lt;',
                'next_text' => '&gt;',
            ));
            ?>
          </nav>
        <?php else : ?>
          <p class="blog-empty">記事が見つかりませんでした。</p>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <aside class="blog-sidebar">
        <div class="blog-sidebar__section">
          <h3 class="blog-sidebar__heading">検索</h3>
          <form role="search" method="get" class="blog-sidebar__search" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search" class="blog-sidebar__search-input" placeholder="キーワードを入力" value="<?php echo get_search_query(); ?>" name="s">
            <button type="submit" class="blog-sidebar__search-btn">
              <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M17.78 16.72L13.4 12.34C14.54 11.02 15.2 9.34 15.2 7.5C15.2 3.36 11.84 0 7.7 0C3.56 0 0.2 3.36 0.2 7.5C0.2 11.64 3.56 15 7.7 15C9.54 15 11.22 14.34 12.54 13.2L16.92 17.58C17.16 17.82 17.54 17.82 17.78 17.58C18.02 17.34 18.02 16.96 17.78 16.72ZM7.7 13.8C4.22 13.8 1.4 10.98 1.4 7.5C1.4 4.02 4.22 1.2 7.7 1.2C11.18 1.2 14 4.02 14 7.5C14 10.98 11.18 13.8 7.7 13.8Z" fill="#352304"/></svg>
            </button>
          </form>
        </div>
        <div class="blog-sidebar__section">
          <h3 class="blog-sidebar__heading">カテゴリー</h3>
          <ul class="blog-sidebar__categories">
            <?php
            $categories = get_categories(array('hide_empty' => true));
            foreach ($categories as $cat) : ?>
              <li>
                <a href="<?php echo get_category_link($cat->term_id); ?>">
                  <svg width="18" height="14" viewBox="0 0 18 14" fill="none"><path d="M16.3803 2.90574H8.76256C7.86804 2.90574 7.14287 2.28001 7.14287 1.50814V1.3976C7.14287 0.625736 6.4177 0 5.52319 0H1.61968C0.725168 3.03358e-05 0 0.625767 0 1.39763V2.90574V4.40257V12.6024C0 13.3743 0.725168 14 1.61968 14H16.3803C17.2748 14 18 13.3743 18 12.6024V4.30338C18 3.53151 17.2748 2.90574 16.3803 2.90574Z" fill="#352304"/></svg>
                  <span><?php echo esc_html($cat->name); ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</main>

<script>
  if (history.scrollRestoration) {
    history.scrollRestoration = 'manual';
  }
  window.scrollTo(0, 0);
</script>

<?php get_footer(); ?>
