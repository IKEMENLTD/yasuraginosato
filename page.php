<?php
/**
 * 固定ページデフォルトテンプレート
 */
get_header();
?>

<main class="page-default">
  <div class="page-default__inner">
    <h1 class="page-default__title"><?php the_title(); ?></h1>
    <div class="page-default__content">
      <?php the_content(); ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>
