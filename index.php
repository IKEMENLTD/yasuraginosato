<?php
/**
 * メインテンプレート（フォールバック）
 * ブログ一覧・カテゴリー・タグアーカイブ用
 */
get_header();
?>

<main class="blog-page">
  <section class="blog-hero">
    <div class="blog-hero__inner">
      <h1 class="blog-hero__title">
        <?php if (is_category()) : ?>
          <?php single_cat_title(); ?>
        <?php elseif (is_tag()) : ?>
          <?php single_tag_title('#'); ?>
        <?php elseif (is_search()) : ?>
          「<?php echo esc_html(get_search_query()); ?>」の検索結果
        <?php else : ?>
          ブログ
        <?php endif; ?>
      </h1>
    </div>
  </section>

  <div class="blog-content">
    <div class="blog-content__inner">
      <?php if (have_posts()) : ?>
        <div class="blog-list">
          <?php while (have_posts()) : the_post(); ?>
            <article class="blog-card">
              <a href="<?php the_permalink(); ?>" class="blog-card__link">
                <div class="blog-card__thumb">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large'); ?>
                  <?php else : ?>
                    <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="" width="400" height="300">
                  <?php endif; ?>
                </div>
                <div class="blog-card__body">
                  <time class="blog-card__date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
                  <?php
                  $cats = get_the_category();
                  if ($cats) : ?>
                    <span class="blog-card__cat"><?php echo esc_html($cats[0]->name); ?></span>
                  <?php endif; ?>
                  <h2 class="blog-card__title"><?php the_title(); ?></h2>
                </div>
              </a>
            </article>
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
  </div>
</main>

<?php get_footer(); ?>
