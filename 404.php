<?php
/**
 * 404テンプレート
 */
get_header();
?>

<main class="error-page">
  <div class="error-page__inner">
    <h1 class="error-page__title">404</h1>
    <p class="error-page__message">お探しのページが見つかりませんでした。</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="error-page__link">トップページに戻る</a>
  </div>
</main>

<?php get_footer(); ?>
