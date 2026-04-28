<?php
/**
 * ブログ一覧テンプレート（投稿ページ用）
 */
get_header();
?>

  <!-- ==================== Hero ==================== -->
  <section class="blog-hero">
    <div class="blog-hero__bg">
      <img src="<?php echo yasuragi_asset('images/blog/hero-blog.webp'); ?>" alt="ブログ" class="blog-hero__image">
    </div>
    <div class="blog-hero__overlay"></div>

    <!-- Slider (inside hero) -->
    <div class="blog-slider">
    <div class="blog-slider__track">
      <a href="#" class="blog-slider__item">
        <div class="blog-slider__thumb">
          <img src="<?php echo yasuragi_asset('images/blog/slide-1.webp'); ?>" alt="" class="blog-slider__img">
        </div>
        <div class="blog-slider__meta">
          <svg class="blog-slider__cat-icon" width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 2.38353e-05 0 0.491674 0 1.09814V2.28309V3.45916V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="white"/></svg>
          <span class="blog-slider__category">やすらぎ通信</span>
        </div>
        <div class="blog-slider__caption">
          <p class="blog-slider__title">記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル</p>
          <div class="blog-slider__date">
            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.40625 3.37812C2.10828 3.37812 1.86646 3.61992 1.86646 3.91791C1.86646 4.21604 2.10828 4.45756 2.40625 4.45756C2.70424 4.45756 2.94575 4.21604 2.94575 3.91791C2.94577 3.61992 2.70424 3.37812 2.40625 3.37812Z" fill="white"/><path d="M5 3.37812C4.70187 3.37812 4.46021 3.61992 4.46021 3.91791C4.46021 4.21604 4.70187 4.45756 5 4.45756C5.29799 4.45756 5.53965 4.21604 5.53965 3.91791C5.53967 3.61992 5.29799 3.37812 5 3.37812Z" fill="white"/><path d="M7.59375 4.45756C7.89174 4.45756 8.13326 4.21604 8.13326 3.91791C8.13326 3.6199 7.89174 3.37812 7.59375 3.37812C7.29576 3.37812 7.05396 3.61992 7.05396 3.91791C7.05394 4.21606 7.29576 4.45756 7.59375 4.45756Z" fill="white"/><path d="M2.40625 5.52481C2.10828 5.52481 1.86646 5.76649 1.86646 6.06446C1.86646 6.36243 2.10828 6.60411 2.40625 6.60411C2.70424 6.60411 2.94575 6.36243 2.94575 6.06446C2.94577 5.76649 2.70424 5.52481 2.40625 5.52481Z" fill="white"/><path d="M5 5.52481C4.70187 5.52481 4.46021 5.76649 4.46021 6.06446C4.46021 6.36243 4.70187 6.60411 5 6.60411C5.29799 6.60411 5.53965 6.36243 5.53965 6.06446C5.53967 5.76649 5.29799 5.52481 5 5.52481Z" fill="white"/><path d="M7.59375 6.60411C7.89174 6.60411 8.13326 6.36243 8.13326 6.06448C8.13326 5.76649 7.89174 5.52483 7.59375 5.52483C7.29576 5.52483 7.05396 5.76651 7.05396 6.06448C7.05394 6.36245 7.29576 6.60411 7.59375 6.60411Z" fill="white"/><path d="M2.40625 7.67156C2.10828 7.67156 1.86646 7.91324 1.86646 8.21121C1.86646 8.50918 2.10828 8.75086 2.40625 8.75086C2.70424 8.75086 2.94575 8.50918 2.94575 8.21121C2.94577 7.91322 2.70424 7.67156 2.40625 7.67156Z" fill="white"/><path d="M5 7.67156C4.70187 7.67156 4.46021 7.91324 4.46021 8.21121C4.46021 8.50918 4.70187 8.75086 5 8.75086C5.29799 8.75086 5.53965 8.50918 5.53965 8.21121C5.53967 7.91322 5.29799 7.67156 5 7.67156Z" fill="white"/><path d="M7.59375 8.75086C7.89174 8.75086 8.13326 8.50918 8.13326 8.21121C8.13326 7.91324 7.89174 7.67156 7.59375 7.67156C7.29576 7.67156 7.05396 7.91324 7.05396 8.21121C7.05394 8.50918 7.29576 8.75086 7.59375 8.75086Z" fill="white"/><path d="M2.31671 1.74408C2.50204 1.74408 2.65213 1.59396 2.65213 1.40877V0.335332C2.65211 0.150118 2.50199 0 2.31671 0C2.13128 0 1.98132 0.150118 1.98132 0.335332V1.40877C1.98132 1.59396 2.13128 1.74408 2.31671 1.74408Z" fill="white"/><path d="M5.00005 1.74408C5.18534 1.74408 5.33546 1.59396 5.33546 1.40877V0.335332C5.33546 0.150118 5.18534 0 5.00005 0C4.8146 0 4.66464 0.150118 4.66464 0.335332V1.40877C4.66464 1.59396 4.8146 1.74408 5.00005 1.74408Z" fill="white"/><path d="M8.28705 0.87693V1.409C8.28705 1.74153 8.01641 2.0124 7.68359 2.0124C7.35103 2.0124 7.08054 1.7415 7.08054 1.409V0.87693H5.60379V1.409C5.60379 1.74153 5.33315 2.0124 5.00032 2.0124C4.66739 2.0124 4.39691 1.7415 4.39691 1.409V0.87693H2.92035V1.409C2.92035 1.74153 2.6497 2.0124 2.31689 2.0124C1.98402 2.0124 1.71356 1.7415 1.71356 1.409V0.87693H0.34897V10H9.65103V0.87693H8.28705ZM9.11438 4.99135V7.13793V7.31663V9.46333H6.43119H6.25231H3.75021H3.56882H0.885693V7.31663V7.13793V4.99135V2.48686H3.56882H3.75021H6.25231H6.43119H9.11438V4.99135Z" fill="white"/><path d="M7.68311 1.74408C7.86854 1.74408 8.01854 1.59396 8.01854 1.40877V0.335332C8.01854 0.150118 7.86854 0 7.68311 0C7.49787 0 7.34775 0.150118 7.34775 0.335332V1.40877C7.34775 1.59396 7.49787 1.74408 7.68311 1.74408Z" fill="white"/></svg>
            <span>2025年00月00日</span>
          </div>
        </div>
      </a>
      <a href="#" class="blog-slider__item">
        <div class="blog-slider__thumb">
          <img src="<?php echo yasuragi_asset('images/blog/slide-2.webp'); ?>" alt="" class="blog-slider__img">
        </div>
        <div class="blog-slider__meta">
          <svg class="blog-slider__cat-icon" width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 2.38353e-05 0 0.491674 0 1.09814V2.28309V3.45916V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="white"/></svg>
          <span class="blog-slider__category">やすらぎ通信</span>
        </div>
        <div class="blog-slider__caption">
          <p class="blog-slider__title">記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル</p>
          <div class="blog-slider__date">
            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.40625 3.37812C2.10828 3.37812 1.86646 3.61992 1.86646 3.91791C1.86646 4.21604 2.10828 4.45756 2.40625 4.45756C2.70424 4.45756 2.94575 4.21604 2.94575 3.91791C2.94577 3.61992 2.70424 3.37812 2.40625 3.37812Z" fill="white"/><path d="M5 3.37812C4.70187 3.37812 4.46021 3.61992 4.46021 3.91791C4.46021 4.21604 4.70187 4.45756 5 4.45756C5.29799 4.45756 5.53965 4.21604 5.53965 3.91791C5.53967 3.61992 5.29799 3.37812 5 3.37812Z" fill="white"/><path d="M7.59375 4.45756C7.89174 4.45756 8.13326 4.21604 8.13326 3.91791C8.13326 3.6199 7.89174 3.37812 7.59375 3.37812C7.29576 3.37812 7.05396 3.61992 7.05396 3.91791C7.05394 4.21606 7.29576 4.45756 7.59375 4.45756Z" fill="white"/><path d="M2.40625 5.52481C2.10828 5.52481 1.86646 5.76649 1.86646 6.06446C1.86646 6.36243 2.10828 6.60411 2.40625 6.60411C2.70424 6.60411 2.94575 6.36243 2.94575 6.06446C2.94577 5.76649 2.70424 5.52481 2.40625 5.52481Z" fill="white"/><path d="M5 5.52481C4.70187 5.52481 4.46021 5.76649 4.46021 6.06446C4.46021 6.36243 4.70187 6.60411 5 6.60411C5.29799 6.60411 5.53965 6.36243 5.53965 6.06446C5.53967 5.76649 5.29799 5.52481 5 5.52481Z" fill="white"/><path d="M7.59375 6.60411C7.89174 6.60411 8.13326 6.36243 8.13326 6.06448C8.13326 5.76649 7.89174 5.52483 7.59375 5.52483C7.29576 5.52483 7.05396 5.76651 7.05396 6.06448C7.05394 6.36245 7.29576 6.60411 7.59375 6.60411Z" fill="white"/><path d="M2.40625 7.67156C2.10828 7.67156 1.86646 7.91324 1.86646 8.21121C1.86646 8.50918 2.10828 8.75086 2.40625 8.75086C2.70424 8.75086 2.94575 8.50918 2.94575 8.21121C2.94577 7.91322 2.70424 7.67156 2.40625 7.67156Z" fill="white"/><path d="M5 7.67156C4.70187 7.67156 4.46021 7.91324 4.46021 8.21121C4.46021 8.50918 4.70187 8.75086 5 8.75086C5.29799 8.75086 5.53965 8.50918 5.53965 8.21121C5.53967 7.91322 5.29799 7.67156 5 7.67156Z" fill="white"/><path d="M7.59375 8.75086C7.89174 8.75086 8.13326 8.50918 8.13326 8.21121C8.13326 7.91324 7.89174 7.67156 7.59375 7.67156C7.29576 7.67156 7.05396 7.91324 7.05396 8.21121C7.05394 8.50918 7.29576 8.75086 7.59375 8.75086Z" fill="white"/><path d="M2.31671 1.74408C2.50204 1.74408 2.65213 1.59396 2.65213 1.40877V0.335332C2.65211 0.150118 2.50199 0 2.31671 0C2.13128 0 1.98132 0.150118 1.98132 0.335332V1.40877C1.98132 1.59396 2.13128 1.74408 2.31671 1.74408Z" fill="white"/><path d="M5.00005 1.74408C5.18534 1.74408 5.33546 1.59396 5.33546 1.40877V0.335332C5.33546 0.150118 5.18534 0 5.00005 0C4.8146 0 4.66464 0.150118 4.66464 0.335332V1.40877C4.66464 1.59396 4.8146 1.74408 5.00005 1.74408Z" fill="white"/><path d="M8.28705 0.87693V1.409C8.28705 1.74153 8.01641 2.0124 7.68359 2.0124C7.35103 2.0124 7.08054 1.7415 7.08054 1.409V0.87693H5.60379V1.409C5.60379 1.74153 5.33315 2.0124 5.00032 2.0124C4.66739 2.0124 4.39691 1.7415 4.39691 1.409V0.87693H2.92035V1.409C2.92035 1.74153 2.6497 2.0124 2.31689 2.0124C1.98402 2.0124 1.71356 1.7415 1.71356 1.409V0.87693H0.34897V10H9.65103V0.87693H8.28705ZM9.11438 4.99135V7.13793V7.31663V9.46333H6.43119H6.25231H3.75021H3.56882H0.885693V7.31663V7.13793V4.99135V2.48686H3.56882H3.75021H6.25231H6.43119H9.11438V4.99135Z" fill="white"/><path d="M7.68311 1.74408C7.86854 1.74408 8.01854 1.59396 8.01854 1.40877V0.335332C8.01854 0.150118 7.86854 0 7.68311 0C7.49787 0 7.34775 0.150118 7.34775 0.335332V1.40877C7.34775 1.59396 7.49787 1.74408 7.68311 1.74408Z" fill="white"/></svg>
            <span>2025年00月00日</span>
          </div>
        </div>
      </a>
      <a href="#" class="blog-slider__item">
        <div class="blog-slider__thumb">
          <img src="<?php echo yasuragi_asset('images/blog/slide-3.webp'); ?>" alt="" class="blog-slider__img">
        </div>
        <div class="blog-slider__meta">
          <svg class="blog-slider__cat-icon" width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 2.38353e-05 0 0.491674 0 1.09814V2.28309V3.45916V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="white"/></svg>
          <span class="blog-slider__category">やすらぎ通信</span>
        </div>
        <div class="blog-slider__caption">
          <p class="blog-slider__title">記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル</p>
          <div class="blog-slider__date">
            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.40625 3.37812C2.10828 3.37812 1.86646 3.61992 1.86646 3.91791C1.86646 4.21604 2.10828 4.45756 2.40625 4.45756C2.70424 4.45756 2.94575 4.21604 2.94575 3.91791C2.94577 3.61992 2.70424 3.37812 2.40625 3.37812Z" fill="white"/><path d="M5 3.37812C4.70187 3.37812 4.46021 3.61992 4.46021 3.91791C4.46021 4.21604 4.70187 4.45756 5 4.45756C5.29799 4.45756 5.53965 4.21604 5.53965 3.91791C5.53967 3.61992 5.29799 3.37812 5 3.37812Z" fill="white"/><path d="M7.59375 4.45756C7.89174 4.45756 8.13326 4.21604 8.13326 3.91791C8.13326 3.6199 7.89174 3.37812 7.59375 3.37812C7.29576 3.37812 7.05396 3.61992 7.05396 3.91791C7.05394 4.21606 7.29576 4.45756 7.59375 4.45756Z" fill="white"/><path d="M2.40625 5.52481C2.10828 5.52481 1.86646 5.76649 1.86646 6.06446C1.86646 6.36243 2.10828 6.60411 2.40625 6.60411C2.70424 6.60411 2.94575 6.36243 2.94575 6.06446C2.94577 5.76649 2.70424 5.52481 2.40625 5.52481Z" fill="white"/><path d="M5 5.52481C4.70187 5.52481 4.46021 5.76649 4.46021 6.06446C4.46021 6.36243 4.70187 6.60411 5 6.60411C5.29799 6.60411 5.53965 6.36243 5.53965 6.06446C5.53967 5.76649 5.29799 5.52481 5 5.52481Z" fill="white"/><path d="M7.59375 6.60411C7.89174 6.60411 8.13326 6.36243 8.13326 6.06448C8.13326 5.76649 7.89174 5.52483 7.59375 5.52483C7.29576 5.52483 7.05396 5.76651 7.05396 6.06448C7.05394 6.36245 7.29576 6.60411 7.59375 6.60411Z" fill="white"/><path d="M2.40625 7.67156C2.10828 7.67156 1.86646 7.91324 1.86646 8.21121C1.86646 8.50918 2.10828 8.75086 2.40625 8.75086C2.70424 8.75086 2.94575 8.50918 2.94575 8.21121C2.94577 7.91322 2.70424 7.67156 2.40625 7.67156Z" fill="white"/><path d="M5 7.67156C4.70187 7.67156 4.46021 7.91324 4.46021 8.21121C4.46021 8.50918 4.70187 8.75086 5 8.75086C5.29799 8.75086 5.53965 8.50918 5.53965 8.21121C5.53967 7.91322 5.29799 7.67156 5 7.67156Z" fill="white"/><path d="M7.59375 8.75086C7.89174 8.75086 8.13326 8.50918 8.13326 8.21121C8.13326 7.91324 7.89174 7.67156 7.59375 7.67156C7.29576 7.67156 7.05396 7.91324 7.05396 8.21121C7.05394 8.50918 7.29576 8.75086 7.59375 8.75086Z" fill="white"/><path d="M2.31671 1.74408C2.50204 1.74408 2.65213 1.59396 2.65213 1.40877V0.335332C2.65211 0.150118 2.50199 0 2.31671 0C2.13128 0 1.98132 0.150118 1.98132 0.335332V1.40877C1.98132 1.59396 2.13128 1.74408 2.31671 1.74408Z" fill="white"/><path d="M5.00005 1.74408C5.18534 1.74408 5.33546 1.59396 5.33546 1.40877V0.335332C5.33546 0.150118 5.18534 0 5.00005 0C4.8146 0 4.66464 0.150118 4.66464 0.335332V1.40877C4.66464 1.59396 4.8146 1.74408 5.00005 1.74408Z" fill="white"/><path d="M8.28705 0.87693V1.409C8.28705 1.74153 8.01641 2.0124 7.68359 2.0124C7.35103 2.0124 7.08054 1.7415 7.08054 1.409V0.87693H5.60379V1.409C5.60379 1.74153 5.33315 2.0124 5.00032 2.0124C4.66739 2.0124 4.39691 1.7415 4.39691 1.409V0.87693H2.92035V1.409C2.92035 1.74153 2.6497 2.0124 2.31689 2.0124C1.98402 2.0124 1.71356 1.7415 1.71356 1.409V0.87693H0.34897V10H9.65103V0.87693H8.28705ZM9.11438 4.99135V7.13793V7.31663V9.46333H6.43119H6.25231H3.75021H3.56882H0.885693V7.31663V7.13793V4.99135V2.48686H3.56882H3.75021H6.25231H6.43119H9.11438V4.99135Z" fill="white"/><path d="M7.68311 1.74408C7.86854 1.74408 8.01854 1.59396 8.01854 1.40877V0.335332C8.01854 0.150118 7.86854 0 7.68311 0C7.49787 0 7.34775 0.150118 7.34775 0.335332V1.40877C7.34775 1.59396 7.49787 1.74408 7.68311 1.74408Z" fill="white"/></svg>
            <span>2025年00月00日</span>
          </div>
        </div>
      </a>
      <a href="#" class="blog-slider__item">
        <div class="blog-slider__thumb">
          <img src="<?php echo yasuragi_asset('images/blog/slide-1.webp'); ?>" alt="" class="blog-slider__img">
        </div>
        <div class="blog-slider__meta">
          <svg class="blog-slider__cat-icon" width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7402 2.28309H6.81532C6.11959 2.28309 5.55557 1.79143 5.55557 1.18497V1.09811C5.55557 0.49165 4.99155 0 4.29581 0H1.25975C0.56402 2.38353e-05 0 0.491674 0 1.09814V2.28309V3.45916V9.90189C0 10.5083 0.56402 11 1.25975 11H12.7402C13.436 11 14 10.5083 14 9.90189V3.38122C14 2.77476 13.436 2.28309 12.7402 2.28309Z" fill="white"/></svg>
          <span class="blog-slider__category">やすらぎ通信</span>
        </div>
        <div class="blog-slider__caption">
          <p class="blog-slider__title">記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル記事タイトル</p>
          <div class="blog-slider__date">
            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.40625 3.37812C2.10828 3.37812 1.86646 3.61992 1.86646 3.91791C1.86646 4.21604 2.10828 4.45756 2.40625 4.45756C2.70424 4.45756 2.94575 4.21604 2.94575 3.91791C2.94577 3.61992 2.70424 3.37812 2.40625 3.37812Z" fill="white"/><path d="M5 3.37812C4.70187 3.37812 4.46021 3.61992 4.46021 3.91791C4.46021 4.21604 4.70187 4.45756 5 4.45756C5.29799 4.45756 5.53965 4.21604 5.53965 3.91791C5.53967 3.61992 5.29799 3.37812 5 3.37812Z" fill="white"/><path d="M7.59375 4.45756C7.89174 4.45756 8.13326 4.21604 8.13326 3.91791C8.13326 3.6199 7.89174 3.37812 7.59375 3.37812C7.29576 3.37812 7.05396 3.61992 7.05396 3.91791C7.05394 4.21606 7.29576 4.45756 7.59375 4.45756Z" fill="white"/><path d="M2.40625 5.52481C2.10828 5.52481 1.86646 5.76649 1.86646 6.06446C1.86646 6.36243 2.10828 6.60411 2.40625 6.60411C2.70424 6.60411 2.94575 6.36243 2.94575 6.06446C2.94577 5.76649 2.70424 5.52481 2.40625 5.52481Z" fill="white"/><path d="M5 5.52481C4.70187 5.52481 4.46021 5.76649 4.46021 6.06446C4.46021 6.36243 4.70187 6.60411 5 6.60411C5.29799 6.60411 5.53965 6.36243 5.53965 6.06446C5.53967 5.76649 5.29799 5.52481 5 5.52481Z" fill="white"/><path d="M7.59375 6.60411C7.89174 6.60411 8.13326 6.36243 8.13326 6.06448C8.13326 5.76649 7.89174 5.52483 7.59375 5.52483C7.29576 5.52483 7.05396 5.76651 7.05396 6.06448C7.05394 6.36245 7.29576 6.60411 7.59375 6.60411Z" fill="white"/><path d="M2.40625 7.67156C2.10828 7.67156 1.86646 7.91324 1.86646 8.21121C1.86646 8.50918 2.10828 8.75086 2.40625 8.75086C2.70424 8.75086 2.94575 8.50918 2.94575 8.21121C2.94577 7.91322 2.70424 7.67156 2.40625 7.67156Z" fill="white"/><path d="M5 7.67156C4.70187 7.67156 4.46021 7.91324 4.46021 8.21121C4.46021 8.50918 4.70187 8.75086 5 8.75086C5.29799 8.75086 5.53965 8.50918 5.53965 8.21121C5.53967 7.91322 5.29799 7.67156 5 7.67156Z" fill="white"/><path d="M7.59375 8.75086C7.89174 8.75086 8.13326 8.50918 8.13326 8.21121C8.13326 7.91324 7.89174 7.67156 7.59375 7.67156C7.29576 7.67156 7.05396 7.91324 7.05396 8.21121C7.05394 8.50918 7.29576 8.75086 7.59375 8.75086Z" fill="white"/><path d="M2.31671 1.74408C2.50204 1.74408 2.65213 1.59396 2.65213 1.40877V0.335332C2.65211 0.150118 2.50199 0 2.31671 0C2.13128 0 1.98132 0.150118 1.98132 0.335332V1.40877C1.98132 1.59396 2.13128 1.74408 2.31671 1.74408Z" fill="white"/><path d="M5.00005 1.74408C5.18534 1.74408 5.33546 1.59396 5.33546 1.40877V0.335332C5.33546 0.150118 5.18534 0 5.00005 0C4.8146 0 4.66464 0.150118 4.66464 0.335332V1.40877C4.66464 1.59396 4.8146 1.74408 5.00005 1.74408Z" fill="white"/><path d="M8.28705 0.87693V1.409C8.28705 1.74153 8.01641 2.0124 7.68359 2.0124C7.35103 2.0124 7.08054 1.7415 7.08054 1.409V0.87693H5.60379V1.409C5.60379 1.74153 5.33315 2.0124 5.00032 2.0124C4.66739 2.0124 4.39691 1.7415 4.39691 1.409V0.87693H2.92035V1.409C2.92035 1.74153 2.6497 2.0124 2.31689 2.0124C1.98402 2.0124 1.71356 1.7415 1.71356 1.409V0.87693H0.34897V10H9.65103V0.87693H8.28705ZM9.11438 4.99135V7.13793V7.31663V9.46333H6.43119H6.25231H3.75021H3.56882H0.885693V7.31663V7.13793V4.99135V2.48686H3.56882H3.75021H6.25231H6.43119H9.11438V4.99135Z" fill="white"/><path d="M7.68311 1.74408C7.86854 1.74408 8.01854 1.59396 8.01854 1.40877V0.335332C8.01854 0.150118 7.86854 0 7.68311 0C7.49787 0 7.34775 0.150118 7.34775 0.335332V1.40877C7.34775 1.59396 7.49787 1.74408 7.68311 1.74408Z" fill="white"/></svg>
            <span>2025年00月00日</span>
          </div>
        </div>
      </a>
    </div>
    <div class="blog-slider__dots">
      <span class="blog-slider__dot blog-slider__dot--active"></span>
      <span class="blog-slider__dot"></span>
      <span class="blog-slider__dot"></span>
      <span class="blog-slider__dot"></span>
      <span class="blog-slider__dot"></span>
      <span class="blog-slider__dot"></span>
      <span class="blog-slider__dot"></span>
    </div>
  </div>
  </section>

  <!-- ==================== Main Content ==================== -->
  <div class="blog-content">
    <!-- Article List (Left) -->
    <main class="blog-main">
      <!-- Tab Navigation -->
      <nav class="blog-tabs">
        <a href="#" class="blog-tabs__item blog-tabs__item--active" data-tab="new">新着記事</a>
        <a href="#" class="blog-tabs__item" data-tab="yasuragi-news">やすらぎ通信</a>
        <a href="#" class="blog-tabs__item" data-tab="customer-voice">お客様の声</a>
        <a href="#" class="blog-tabs__item" data-tab="others">その他</a>
      </nav>

      <!-- 新着記事（全カテゴリ・新着順） -->
      <div class="blog-tab-content blog-tab-content--active" data-tab-content="new">
        <div class="blog-articles">
          <?php
          $new_query = new WP_Query(array(
              'posts_per_page' => 10,
              'post_status' => 'publish',
          ));
          if ($new_query->have_posts()) : while ($new_query->have_posts()) : $new_query->the_post();
          ?>
          <div class="blog-card">
            <div class="blog-card__thumb">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium_large', array('class' => 'blog-card__img')); ?>
              <?php else : ?>
                <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="" class="blog-card__img">
              <?php endif; ?>
            </div>
            <div class="blog-card__body">
              <h3 class="blog-card__title"><?php the_title(); ?></h3>
              <p class="blog-card__excerpt"><?php echo get_the_excerpt(); ?></p>
              <div class="blog-card__footer">
                <div class="blog-card__date">
                  <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 0C7.75703 0 10 2.24305 10 5C10 7.75711 7.75703 10 5 10C2.24297 10 0 7.75711 0 5C0 2.24305 2.24297 0 5 0ZM5 8.80951C7.10053 8.80951 8.80951 7.10068 8.80951 5C8.80951 2.89947 7.10053 1.19049 5 1.19049C2.89947 1.19049 1.19049 2.89947 1.19049 5C1.19049 7.10068 2.89947 8.80951 5 8.80951Z" fill="#9C9C9C"/><path d="M4.95239 2.26172C5.20258 2.26172 5.40542 2.46451 5.40542 2.71475V4.76568L6.85165 6.21191C7.02862 6.38875 7.02862 6.67563 6.85165 6.85262C6.67473 7.02947 6.3879 7.02947 6.21094 6.85262L4.49932 5.14104V4.67686V2.71475C4.49932 2.46451 4.70215 2.26172 4.95239 2.26172Z" fill="#9C9C9C"/></svg>
                  <span><?php echo get_the_date('Y年m月d日'); ?></span>
                </div>
                <a href="<?php the_permalink(); ?>" class="blog-card__readmore">READ MORE <span class="blog-card__arrow">≫</span></a>
              </div>
            </div>
          </div>
          <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>
      </div>

      <?php
      // カテゴリ別タブ
      $category_tabs = array(
          'yasuragi-news' => 'やすらぎ通信',
          'customer-voice' => 'お客様の声',
          'others' => 'その他',
      );
      foreach ($category_tabs as $tab_slug => $tab_name) :
          $cat = get_category_by_slug($tab_slug);
          $cat_query = new WP_Query(array(
              'posts_per_page' => 10,
              'post_status' => 'publish',
              'cat' => $cat ? $cat->term_id : 0,
          ));
      ?>
      <div class="blog-tab-content" data-tab-content="<?php echo $tab_slug; ?>">
        <div class="blog-articles">
          <?php if ($cat_query->have_posts()) : while ($cat_query->have_posts()) : $cat_query->the_post(); ?>
          <div class="blog-card">
            <div class="blog-card__thumb">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium_large', array('class' => 'blog-card__img')); ?>
              <?php else : ?>
                <img src="<?php echo yasuragi_asset('images/blog/no-image.webp'); ?>" alt="" class="blog-card__img">
              <?php endif; ?>
            </div>
            <div class="blog-card__body">
              <h3 class="blog-card__title"><?php the_title(); ?></h3>
              <p class="blog-card__excerpt"><?php echo get_the_excerpt(); ?></p>
              <div class="blog-card__footer">
                <div class="blog-card__date">
                  <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 0C7.75703 0 10 2.24305 10 5C10 7.75711 7.75703 10 5 10C2.24297 10 0 7.75711 0 5C0 2.24305 2.24297 0 5 0ZM5 8.80951C7.10053 8.80951 8.80951 7.10068 8.80951 5C8.80951 2.89947 7.10053 1.19049 5 1.19049C2.89947 1.19049 1.19049 2.89947 1.19049 5C1.19049 7.10068 2.89947 8.80951 5 8.80951Z" fill="#9C9C9C"/><path d="M4.95239 2.26172C5.20258 2.26172 5.40542 2.46451 5.40542 2.71475V4.76568L6.85165 6.21191C7.02862 6.38875 7.02862 6.67563 6.85165 6.85262C6.67473 7.02947 6.3879 7.02947 6.21094 6.85262L4.49932 5.14104V4.67686V2.71475C4.49932 2.46451 4.70215 2.26172 4.95239 2.26172Z" fill="#9C9C9C"/></svg>
                  <span><?php echo get_the_date('Y年m月d日'); ?></span>
                </div>
                <a href="<?php the_permalink(); ?>" class="blog-card__readmore">READ MORE <span class="blog-card__arrow">≫</span></a>
              </div>
            </div>
          </div>
          <?php endwhile; else : ?>
          <p class="blog-articles__empty">このカテゴリーの記事はまだありません。</p>
          <?php endif; wp_reset_postdata(); ?>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- Pagination -->
      <div class="blog-pagination">
        <?php
        the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => '&lt;',
            'next_text' => '&gt;',
        ));
        ?>
      </div>
    </main>

    <!-- Sidebar (Right) -->
    <aside class="blog-sidebar">
      <!-- Author -->
      <div class="blog-sidebar__author">
        <div class="blog-sidebar__author-visual">
          <div class="blog-sidebar__author-cover">
            <img src="<?php echo yasuragi_asset('images/blog/author-cover.webp'); ?>" alt="" class="blog-sidebar__author-cover-img">
          </div>
          <div class="blog-sidebar__author-avatar">
            <img src="<?php echo yasuragi_asset('images/blog/author-avatar.webp'); ?>" alt="" class="blog-sidebar__author-avatar-img">
          </div>
        </div>
        <div class="blog-sidebar__author-info">
          <h3 class="blog-sidebar__author-name">やすらぎの里</h3>
          <p class="blog-sidebar__author-desc">やすらぎの里は従来の「厳しい断食道場」とは異なり、やさしく、ととのえる断食をコンセプトにしてい ます。<br><br>断食と合わせて、温泉・マッサージ・ヨガ・瞑想などを組み合わせ、体も心も軽くなる"リセットの旅"を 実現。</p>
          <div class="blog-sidebar__author-sns">
            <a href="#" class="blog-sidebar__sns-link" aria-label="Instagram"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-1.webp'); ?>" alt="Instagram" width="21" height="19"></a>
            <a href="#" class="blog-sidebar__sns-link" aria-label="YouTube"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-2.webp'); ?>" alt="YouTube" width="21" height="21"></a>
            <a href="#" class="blog-sidebar__sns-link" aria-label="LINE"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-3.webp'); ?>" alt="LINE" width="21" height="21"></a>
            <a href="#" class="blog-sidebar__sns-link" aria-label="note"><img src="<?php echo yasuragi_asset('images/blog/sns-icon-4.webp'); ?>" alt="note" width="21" height="21"></a>
          </div>
        </div>
      </div>

      <!-- Popular Articles -->
      <div class="blog-sidebar__section">
        <h3 class="blog-sidebar__heading">人気記事</h3>
        <div class="blog-sidebar__popular">
          <a href="#" class="blog-sidebar__popular-item">
            <span class="blog-sidebar__popular-rank blog-sidebar__popular-rank--gold">1</span>
            <div class="blog-sidebar__popular-thumb">
              <img src="<?php echo yasuragi_asset('images/blog/popular-1.webp'); ?>" alt="">
            </div>
            <div class="blog-sidebar__popular-info">
              <p class="blog-sidebar__popular-title">ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文</p>
              <div class="blog-sidebar__popular-cat">
                <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.6503 2.49064H7.30213C6.5567 2.49064 5.95239 1.95429 5.95239 1.29269V1.19794C5.95239 0.536346 5.34809 0 4.60266 0H1.34974C0.604307 2.60021e-05 0 0.536372 0 1.19797V2.49064V3.77363V10.8021C0 11.4637 0.604307 12 1.34974 12H13.6503C14.3957 12 15 11.4637 15 10.8021V3.68861C15 3.02701 14.3957 2.49064 13.6503 2.49064Z" fill="#352304"/></svg>
                <span>お客様の声</span>
              </div>
            </div>
          </a>
          <a href="#" class="blog-sidebar__popular-item">
            <span class="blog-sidebar__popular-rank blog-sidebar__popular-rank--silver">2</span>
            <div class="blog-sidebar__popular-thumb">
              <img src="<?php echo yasuragi_asset('images/blog/popular-2.webp'); ?>" alt="">
            </div>
            <div class="blog-sidebar__popular-info">
              <p class="blog-sidebar__popular-title">ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文</p>
              <div class="blog-sidebar__popular-cat">
                <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.6503 2.49064H7.30213C6.5567 2.49064 5.95239 1.95429 5.95239 1.29269V1.19794C5.95239 0.536346 5.34809 0 4.60266 0H1.34974C0.604307 2.60021e-05 0 0.536372 0 1.19797V2.49064V3.77363V10.8021C0 11.4637 0.604307 12 1.34974 12H13.6503C14.3957 12 15 11.4637 15 10.8021V3.68861C15 3.02701 14.3957 2.49064 13.6503 2.49064Z" fill="#352304"/></svg>
                <span>やすらぎ通信</span>
              </div>
            </div>
          </a>
          <a href="#" class="blog-sidebar__popular-item">
            <span class="blog-sidebar__popular-rank blog-sidebar__popular-rank--bronze">3</span>
            <div class="blog-sidebar__popular-thumb">
              <img src="<?php echo yasuragi_asset('images/blog/popular-1.webp'); ?>" alt="">
            </div>
            <div class="blog-sidebar__popular-info">
              <p class="blog-sidebar__popular-title">ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文ブログ説明文</p>
              <div class="blog-sidebar__popular-cat">
                <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.6503 2.49064H7.30213C6.5567 2.49064 5.95239 1.95429 5.95239 1.29269V1.19794C5.95239 0.536346 5.34809 0 4.60266 0H1.34974C0.604307 2.60021e-05 0 0.536372 0 1.19797V2.49064V3.77363V10.8021C0 11.4637 0.604307 12 1.34974 12H13.6503C14.3957 12 15 11.4637 15 10.8021V3.68861C15 3.02701 14.3957 2.49064 13.6503 2.49064Z" fill="#352304"/></svg>
                <span>お客様の声</span>
              </div>
            </div>
          </a>
        </div>
      </div>

      <!-- Categories -->
      <div class="blog-sidebar__section">
        <h3 class="blog-sidebar__heading">カテゴリー</h3>
        <ul class="blog-sidebar__categories">
          <li><a href="#"><svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.3803 2.90574H8.76256C7.86804 2.90574 7.14287 2.28001 7.14287 1.50814V1.3976C7.14287 0.625736 6.4177 0 5.52319 0H1.61968C0.725168 3.03358e-05 0 0.625767 0 1.39763V2.90574V4.40257V12.6024C0 13.3743 0.725168 14 1.61968 14H16.3803C17.2748 14 18 13.3743 18 12.6024V4.30338C18 3.53151 17.2748 2.90574 16.3803 2.90574Z" fill="#352304"/></svg><span>やすらぎ通信</span></a></li>
          <li><a href="#"><svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.3803 2.90574H8.76256C7.86804 2.90574 7.14287 2.28001 7.14287 1.50814V1.3976C7.14287 0.625736 6.4177 0 5.52319 0H1.61968C0.725168 3.03358e-05 0 0.625767 0 1.39763V2.90574V4.40257V12.6024C0 13.3743 0.725168 14 1.61968 14H16.3803C17.2748 14 18 13.3743 18 12.6024V4.30338C18 3.53151 17.2748 2.90574 16.3803 2.90574Z" fill="#352304"/></svg><span>お客様の声</span></a></li>
          <li><a href="#"><svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.3803 2.90574H8.76256C7.86804 2.90574 7.14287 2.28001 7.14287 1.50814V1.3976C7.14287 0.625736 6.4177 0 5.52319 0H1.61968C0.725168 3.03358e-05 0 0.625767 0 1.39763V2.90574V4.40257V12.6024C0 13.3743 0.725168 14 1.61968 14H16.3803C17.2748 14 18 13.3743 18 12.6024V4.30338C18 3.53151 17.2748 2.90574 16.3803 2.90574Z" fill="#352304"/></svg><span>その他</span></a></li>
        </ul>
      </div>
    </aside>
  </div>

<script>
  if (history.scrollRestoration) {
    history.scrollRestoration = 'manual';
  }
  window.scrollTo(0, 0);

  // タブ切り替え
  document.querySelectorAll('.blog-tabs__item').forEach(function(tab) {
    tab.addEventListener('click', function(e) {
      e.preventDefault();
      var target = this.getAttribute('data-tab');

      // タブのアクティブ切り替え
      document.querySelectorAll('.blog-tabs__item').forEach(function(t) {
        t.classList.remove('blog-tabs__item--active');
      });
      this.classList.add('blog-tabs__item--active');

      // コンテンツの表示切り替え
      document.querySelectorAll('.blog-tab-content').forEach(function(c) {
        c.classList.remove('blog-tab-content--active');
      });
      document.querySelector('[data-tab-content="' + target + '"]').classList.add('blog-tab-content--active');
    });
  });
</script>

<?php get_footer(); ?>
