<?php
/**
 * 検索結果テンプレート
 */
get_header();
?>

<main class="blog-page">
  <div class="blog-layout">
    <div class="blog-layout__inner">
      <div class="blog-main">
        <h2 class="blog-main__heading">「<?php echo esc_html(get_search_query()); ?>」の検索結果</h2>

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
                  <time class="blog-card__date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y年m月d日'); ?></time>
                  <h3 class="blog-card__title"><?php the_title(); ?></h3>
                  <p class="blog-card__excerpt"><?php echo get_the_excerpt(); ?></p>
                </div>
              </a>
            <?php endwhile; ?>
          </div>
          <nav class="blog-pagination">
            <?php the_posts_pagination(array('mid_size' => 2, 'prev_text' => '&lt;', 'next_text' => '&gt;')); ?>
          </nav>
        <?php else : ?>
          <p class="blog-empty">「<?php echo esc_html(get_search_query()); ?>」に一致する記事は見つかりませんでした。</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>
