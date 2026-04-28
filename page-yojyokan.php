<?php /* Template Name: 養生館 */ ?>
<?php get_header(); ?>

  <!-- ==================== Hero Section ==================== -->
  <section class="hero hero--yojyokan">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/yojyokan/hero-yojyokan-new.webp'); ?>" alt="やすらぎの里 養生館" class="hero__image pc-only">
      <img src="<?php echo yasuragi_asset('images/yojyokan/hero-yojyokan-sp.png'); ?>" alt="やすらぎの里 養生館" class="hero__image sp-only">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">養生館</h1>
      <p class="hero__subtitle">Yojokan</p>
    </div>
  </section>


  <!-- ==================== 養生館詳細 ==================== -->
  <section class="section facility-detail facility-detail--yojyokan" id="detail">
    <div class="facility-detail__content">
      <div class="facility-detail__header">
        <h2 class="facility-detail__title">養生館</h2>
      </div>

      <div class="facility-detail__intro">
        <h3 class="facility-detail__catchphrase">静かに、自分に戻る場所。</h3>
        <p class="facility-detail__description">養生館は、深い緑に包まれた、落ち着いた空間です。<br>何かをするためではなく、何もしない時間を過ごすための場所。<br class="pc-only">屋上に上がると、遠くに海が見える。</p>
        <p class="facility-detail__description">風にあたりながら、ただ、ぼーっとする時間。<br>それだけで、少しずつ整っていきます。</p>
      </div>

      <div class="facility-features">
          <div class="facility-features__row">
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.7809 11.2138C19.6411 10.8146 19.2542 10.3544 18.971 10.0791C18.2996 9.42787 17.5769 9.10256 17.2229 8.91213C16.9593 8.75404 16.6248 8.84987 16.4734 9.12635C16.3232 9.40225 16.4221 9.73975 16.6773 9.91311C18.3509 11.0551 18.6267 12.4241 17.4158 13.8529C17.0538 14.2796 16.5704 14.6171 15.8606 15.015C14.6991 15.6656 12.3022 16.2382 10 16.2351C7.69773 16.2381 5.3009 15.6656 4.13941 15.015C3.4302 14.6171 2.9468 14.2796 2.58422 13.8529C1.37328 12.4241 1.64914 11.0551 3.32398 9.91311C3.57789 9.73975 3.67738 9.40225 3.52664 9.12635C3.37648 8.84987 3.04078 8.75404 2.77836 8.91213C2.42375 9.10256 1.70047 9.42787 1.03031 10.0791C0.745898 10.3544 0.358906 10.8146 0.219766 11.2138C0.0799609 11.6117 0 12.0469 0 12.501C0 12.9704 0.0878906 13.4294 0.249023 13.8572C0.531016 14.6073 1.02113 15.2567 1.6382 15.8122C2.56715 16.6447 3.79398 17.2856 5.21852 17.7348C6.64367 18.1822 8.27027 18.4318 10 18.4318C11.7297 18.4318 13.3563 18.1822 14.7815 17.7348C16.2061 17.2856 17.4329 16.6447 18.3618 15.8122C18.9789 15.2567 19.4696 14.6073 19.751 13.8572C19.9121 13.4294 20.0006 12.9704 20 12.501C20.0006 12.0469 19.92 11.6117 19.7809 11.2138Z" fill="#352304"/><path d="M9.35563 12.2685C9.63028 12.8765 9.97942 13.2756 10.2443 13.4905C10.5141 13.7059 10.7289 13.7743 10.8949 13.6803C11.0622 13.5863 11.0976 13.3489 11.0353 13.0156C10.973 12.6805 10.8339 12.2789 10.7381 11.7979C10.6398 11.3218 10.5739 10.7078 10.5739 10.0273C10.5764 9.69343 10.602 9.35956 10.6691 9.02815C10.7351 8.69491 10.8486 8.36347 11.003 7.95331C11.1574 7.54558 11.3234 7.06464 11.4052 6.58491C11.4907 6.10393 11.5041 5.63827 11.4815 5.21405C11.4297 4.37788 11.2642 3.6314 10.9896 3.02104C10.7155 2.41253 10.3652 2.01397 10.1003 1.79913C9.83051 1.58366 9.61567 1.5153 9.44965 1.60932C9.28242 1.70331 9.24762 1.94136 9.31047 2.27401C9.37274 2.60972 9.51188 3.01069 9.6077 3.49167C9.70598 3.96714 9.77188 4.58175 9.77188 5.26171C9.76942 5.59557 9.74379 5.92944 9.67664 6.26085C9.61071 6.59409 9.49719 6.92554 9.34215 7.33569C9.18774 7.74401 9.02231 8.22436 8.94055 8.70534C8.85508 9.18569 8.84043 9.65139 8.86426 10.0756C8.91555 10.9117 9.08098 11.6582 9.35563 12.2685Z" fill="#352304"/><path d="M12.8553 10.8775C12.9359 11.2156 13.0482 11.5311 13.185 11.804C13.4621 12.3564 13.8075 12.6957 14.0626 12.8691C14.3239 13.043 14.5314 13.0851 14.6932 12.9832C14.8549 12.8813 14.8891 12.6573 14.8287 12.3557C14.7694 12.0518 14.637 11.6996 14.551 11.2888C14.4619 10.8836 14.4033 10.3513 14.4118 9.76234C14.4179 9.47488 14.4472 9.19289 14.5143 8.91457C14.5815 8.63442 14.6932 8.35426 14.85 7.99414C15.0051 7.63707 15.1802 7.20434 15.2724 6.76184C15.3676 6.31934 15.3896 5.88535 15.3707 5.49473C15.3505 5.10227 15.2981 4.75191 15.2175 4.41195C15.1369 4.07442 15.0246 3.75887 14.8873 3.48606C14.6108 2.93309 14.2653 2.59371 14.0096 2.42098C13.7484 2.24703 13.5409 2.20492 13.3791 2.30684C13.2173 2.40875 13.1838 2.63215 13.2436 2.9343C13.3034 3.23766 13.4359 3.59043 13.5219 4.00059C13.611 4.40586 13.6696 4.93809 13.6611 5.52649C13.6537 5.81395 13.6251 6.09594 13.5573 6.37426C13.4902 6.65442 13.3779 6.93457 13.2216 7.29527C13.0654 7.65235 12.8908 8.08567 12.7992 8.5282C12.704 8.97133 12.6827 9.40469 12.7016 9.79469C12.7223 10.1871 12.7748 10.5375 12.8553 10.8775Z" fill="#352304"/><path d="M5.06355 10.8776C5.14413 11.2157 5.25644 11.5313 5.39437 11.8041C5.67148 12.3565 6.0157 12.6959 6.27206 12.8692C6.53331 13.0432 6.74081 13.0853 6.90195 12.9834C7.06429 12.8815 7.09788 12.6574 7.03745 12.3559C6.97824 12.0525 6.84581 11.6998 6.75913 11.289C6.67003 10.8837 6.61144 10.3515 6.61995 9.76251C6.62667 9.47505 6.65597 9.19305 6.7237 8.91473C6.79023 8.63458 6.90132 8.35442 7.05878 7.9943C7.21441 7.63723 7.38898 7.2045 7.48054 6.762C7.57636 6.3195 7.59835 5.88552 7.57882 5.49489C7.55867 5.10243 7.5062 4.7527 7.42683 4.41212C7.34624 4.07458 7.23273 3.75903 7.09601 3.48622C6.8189 2.93384 6.47343 2.59387 6.21831 2.42055C5.95706 2.24661 5.74956 2.20509 5.58722 2.30704C5.42609 2.40895 5.39191 2.63235 5.45292 2.9345C5.51214 3.23786 5.64398 3.59001 5.73003 4.00079C5.81913 4.40606 5.87773 4.93829 5.86921 5.52669C5.86187 5.81415 5.8332 6.09614 5.76546 6.37446C5.69831 6.65462 5.58722 6.93477 5.42976 7.29548C5.27472 7.65255 5.09956 8.08587 5.00738 8.52841C4.91277 8.97091 4.89081 9.40489 4.91034 9.79489C4.93171 10.1873 4.98359 10.5377 5.06355 10.8776Z" fill="#352304"/></svg>
              温泉
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.8673 13.5024C17.808 13.4579 17.7378 13.4344 17.664 13.4344C17.5772 13.4344 17.4949 13.4672 17.432 13.5262C17.3117 13.6391 17.2895 13.8216 17.3795 13.9604C17.8625 14.7049 18.1393 15.3499 18.1393 15.7302C18.1393 16.5253 17.6111 17.2237 16.5697 17.8064C15.4955 18.4069 14.1692 18.7116 12.6278 18.7116C11.0864 18.7116 9.76125 18.4158 8.68751 17.8323C7.65009 17.2695 7.12391 16.5933 7.12391 15.8229C7.12391 15.4219 7.47013 14.7502 8.07337 13.9802C8.17627 13.8487 8.16941 13.6638 8.05683 13.5404C7.99267 13.47 7.90148 13.4299 7.80625 13.4299C7.74048 13.4299 7.67632 13.4489 7.62104 13.485C7.18686 13.7682 6.83379 14.0769 6.57151 14.4027C6.16518 14.9068 5.95898 15.4689 5.95898 16.0726C5.95898 16.6407 6.13007 17.1727 6.46781 17.6551C6.79788 18.1265 7.29662 18.561 7.9503 18.947C9.16365 19.6657 10.6502 20.0003 12.6278 20.0003C14.6054 20.0003 16.081 19.6568 17.3093 18.9191C18.6328 18.122 19.3038 17.1331 19.3038 15.9799C19.3038 15.0509 18.8204 14.2177 17.8673 13.5028V13.5024Z" fill="#352304"/><path d="M12.8706 6.92595C12.8202 6.89762 12.7633 6.88306 12.7056 6.88306C12.6067 6.88306 12.5127 6.92635 12.4482 7.00161C11.7424 7.82463 11.3845 8.71198 11.3845 9.63898C11.3845 10.3528 11.5919 11.1661 12.0015 12.0558C12.3925 12.9153 12.591 13.6719 12.591 14.304C12.591 14.6981 12.4203 15.4143 12.1104 16.3206C12.0576 16.4748 12.1217 16.6455 12.263 16.7265C12.3142 16.756 12.3723 16.7714 12.4316 16.7714C12.5309 16.7714 12.6249 16.7281 12.6895 16.6528C13.4069 15.814 13.7555 14.8805 13.7555 13.7998C13.7555 13.0472 13.5659 12.246 13.1914 11.4181C12.8158 10.5984 12.6253 9.85384 12.6253 9.20482C12.6253 8.81799 12.7686 8.15076 13.0288 7.32653C13.0772 7.17318 13.0107 7.00485 12.8702 6.92635L12.8706 6.92595Z" fill="#352304"/><path d="M9.91053 7.42344C9.86131 7.39673 9.80522 7.38257 9.74953 7.38257C9.64825 7.38257 9.55303 7.42748 9.48846 7.50558C8.87997 8.24079 8.57129 9.0286 8.57129 9.84635C8.57129 10.4942 8.75852 11.2306 9.12692 12.0346C9.48201 12.8305 9.65471 13.4957 9.65471 14.0687C9.65471 14.4122 9.51025 15.0357 9.24838 15.8243C9.19673 15.9801 9.2629 16.1505 9.40615 16.2298C9.45618 16.2577 9.51308 16.2723 9.57038 16.2723C9.67246 16.2723 9.76769 16.2269 9.83266 16.148C10.4416 15.4051 10.7506 14.5534 10.7506 13.6155C10.7506 12.9252 10.5791 12.196 10.241 11.4483C9.9061 10.7074 9.73622 10.0349 9.73622 9.44982C9.73622 9.0197 9.92022 8.32738 10.0748 7.822C10.122 7.66743 10.0534 7.49951 9.91134 7.42303L9.91053 7.42344Z" fill="#352304"/><path d="M15.7509 7.42572C15.7017 7.39942 15.646 7.38525 15.5903 7.38525C15.4887 7.38525 15.393 7.43017 15.3285 7.50907C14.726 8.24185 14.4202 9.02562 14.4202 9.83892C14.4202 10.4795 14.6086 11.2215 14.9798 12.0442C15.3273 12.815 15.5036 13.4964 15.5036 14.0689C15.5036 14.4108 15.3579 15.0319 15.094 15.8177C15.0416 15.9735 15.1077 16.1443 15.2514 16.224C15.3014 16.2519 15.3583 16.2665 15.4156 16.2665C15.5177 16.2665 15.6133 16.2211 15.6779 16.1418C16.2844 15.4005 16.5914 14.5504 16.5914 13.6157C16.5914 12.9279 16.42 12.1983 16.0818 11.4481C15.7469 10.7129 15.577 10.0437 15.577 9.45857C15.577 9.02562 15.7606 8.33128 15.9148 7.82468C15.962 7.67011 15.893 7.50219 15.7509 7.42572Z" fill="#352304"/><path d="M15.5371 0H11.082L0 10L0.587509 10.6551L7.81153 4.13207L9.81939 4.69774L12.1363 4.04508L14.4533 4.69774L16.7706 4.04508L18.9371 4.65526L22.379 8.00801L23.0004 7.38488L15.5371 0ZM16.7706 3.13021L14.4533 3.78288L12.1363 3.13021L9.81939 3.78288L8.58505 3.4353L11.4185 0.881282H15.1731L17.668 3.3831L16.7706 3.13021Z" fill="#352304"/></svg>
              露天風呂
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.7809 11.2138C19.6411 10.8146 19.2542 10.3544 18.971 10.0791C18.2996 9.42787 17.5769 9.10256 17.2229 8.91213C16.9593 8.75404 16.6248 8.84987 16.4734 9.12635C16.3232 9.40225 16.4221 9.73975 16.6773 9.91311C18.3509 11.0551 18.6267 12.4241 17.4158 13.8529C17.0538 14.2796 16.5704 14.6171 15.8606 15.015C14.6991 15.6656 12.3022 16.2382 10 16.2351C7.69773 16.2381 5.3009 15.6656 4.13941 15.015C3.4302 14.6171 2.9468 14.2796 2.58422 13.8529C1.37328 12.4241 1.64914 11.0551 3.32398 9.91311C3.57789 9.73975 3.67738 9.40225 3.52664 9.12635C3.37648 8.84987 3.04078 8.75404 2.77836 8.91213C2.42375 9.10256 1.70047 9.42787 1.03031 10.0791C0.745898 10.3544 0.358906 10.8146 0.219766 11.2138C0.0799609 11.6117 0 12.0469 0 12.501C0 12.9704 0.0878906 13.4294 0.249023 13.8572C0.531016 14.6073 1.02113 15.2567 1.6382 15.8122C2.56715 16.6447 3.79398 17.2856 5.21852 17.7348C6.64367 18.1822 8.27027 18.4318 10 18.4318C11.7297 18.4318 13.3563 18.1822 14.7815 17.7348C16.2061 17.2856 17.4329 16.6447 18.3618 15.8122C18.9789 15.2567 19.4696 14.6073 19.751 13.8572C19.9121 13.4294 20.0006 12.9704 20 12.501C20.0006 12.0469 19.92 11.6117 19.7809 11.2138Z" fill="#352304"/><path d="M9.35563 12.2685C9.63028 12.8765 9.97942 13.2756 10.2443 13.4905C10.5141 13.7059 10.7289 13.7743 10.8949 13.6803C11.0622 13.5863 11.0976 13.3489 11.0353 13.0156C10.973 12.6805 10.8339 12.2789 10.7381 11.7979C10.6398 11.3218 10.5739 10.7078 10.5739 10.0273C10.5764 9.69343 10.602 9.35956 10.6691 9.02815C10.7351 8.69491 10.8486 8.36347 11.003 7.95331C11.1574 7.54558 11.3234 7.06464 11.4052 6.58491C11.4907 6.10393 11.5041 5.63827 11.4815 5.21405C11.4297 4.37788 11.2642 3.6314 10.9896 3.02104C10.7155 2.41253 10.3652 2.01397 10.1003 1.79913C9.83051 1.58366 9.61567 1.5153 9.44965 1.60932C9.28242 1.70331 9.24762 1.94136 9.31047 2.27401C9.37274 2.60972 9.51188 3.01069 9.6077 3.49167C9.70598 3.96714 9.77188 4.58175 9.77188 5.26171C9.76942 5.59557 9.74379 5.92944 9.67664 6.26085C9.61071 6.59409 9.49719 6.92554 9.34215 7.33569C9.18774 7.74401 9.02231 8.22436 8.94055 8.70534C8.85508 9.18569 8.84043 9.65139 8.86426 10.0756C8.91555 10.9117 9.08098 11.6582 9.35563 12.2685Z" fill="#352304"/><path d="M12.8553 10.8775C12.9359 11.2156 13.0482 11.5311 13.185 11.804C13.4621 12.3564 13.8075 12.6957 14.0626 12.8691C14.3239 13.043 14.5314 13.0851 14.6932 12.9832C14.8549 12.8813 14.8891 12.6573 14.8287 12.3557C14.7694 12.0518 14.637 11.6996 14.551 11.2888C14.4619 10.8836 14.4033 10.3513 14.4118 9.76234C14.4179 9.47488 14.4472 9.19289 14.5143 8.91457C14.5815 8.63442 14.6932 8.35426 14.85 7.99414C15.0051 7.63707 15.1802 7.20434 15.2724 6.76184C15.3676 6.31934 15.3896 5.88535 15.3707 5.49473C15.3505 5.10227 15.2981 4.75191 15.2175 4.41195C15.1369 4.07442 15.0246 3.75887 14.8873 3.48606C14.6108 2.93309 14.2653 2.59371 14.0096 2.42098C13.7484 2.24703 13.5409 2.20492 13.3791 2.30684C13.2173 2.40875 13.1838 2.63215 13.2436 2.9343C13.3034 3.23766 13.4359 3.59043 13.5219 4.00059C13.611 4.40586 13.6696 4.93809 13.6611 5.52649C13.6537 5.81395 13.6251 6.09594 13.5573 6.37426C13.4902 6.65442 13.3779 6.93457 13.2216 7.29527C13.0654 7.65235 12.8908 8.08567 12.7992 8.5282C12.704 8.97133 12.6827 9.40469 12.7016 9.79469C12.7223 10.1871 12.7748 10.5375 12.8553 10.8775Z" fill="#352304"/><path d="M5.06355 10.8776C5.14413 11.2157 5.25644 11.5313 5.39437 11.8041C5.67148 12.3565 6.0157 12.6959 6.27206 12.8692C6.53331 13.0432 6.74081 13.0853 6.90195 12.9834C7.06429 12.8815 7.09788 12.6574 7.03745 12.3559C6.97824 12.0525 6.84581 11.6998 6.75913 11.289C6.67003 10.8837 6.61144 10.3515 6.61995 9.76251C6.62667 9.47505 6.65597 9.19305 6.7237 8.91473C6.79023 8.63458 6.90132 8.35442 7.05878 7.9943C7.21441 7.63723 7.38898 7.2045 7.48054 6.762C7.57636 6.3195 7.59835 5.88552 7.57882 5.49489C7.55867 5.10243 7.5062 4.7527 7.42683 4.41212C7.34624 4.07458 7.23273 3.75903 7.09601 3.48622C6.8189 2.93384 6.47343 2.59387 6.21831 2.42055C5.95706 2.24661 5.74956 2.20509 5.58722 2.30704C5.42609 2.40895 5.39191 2.63235 5.45292 2.9345C5.51214 3.23786 5.64398 3.59001 5.73003 4.00079C5.81913 4.40606 5.87773 4.93829 5.86921 5.52669C5.86187 5.81415 5.8332 6.09614 5.76546 6.37446C5.69831 6.65462 5.58722 6.93477 5.42976 7.29548C5.27472 7.65255 5.09956 8.08587 5.00738 8.52841C4.91277 8.97091 4.89081 9.40489 4.91034 9.79489C4.93171 10.1873 4.98359 10.5377 5.06355 10.8776Z" fill="#352304"/></svg>
              サウナ水風呂
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.094 15.8892C18.003 15.8892 17.1152 14.9749 17.1152 13.8511C17.1152 12.7273 18.003 11.813 19.094 11.813C20.1851 11.813 21.0728 12.7273 21.0728 13.8511C21.0728 14.9749 20.1851 15.8892 19.094 15.8892Z" fill="#352304"/><path d="M11.0586 4.07622C9.96755 4.07622 9.07983 3.1619 9.07983 2.03811C9.07983 0.914324 9.96755 0 11.0586 0C12.1497 0 13.0374 0.914324 13.0374 2.03811C13.0374 3.1619 12.1497 4.07622 11.0586 4.07622Z" fill="#352304"/><path d="M0 19.5332V16.9502H13.5648C13.5648 16.9502 16.3929 19.5307 16.3954 19.5332H0Z" fill="#352304"/><path d="M20.6746 16.9502H22.3951V17.4971L20.6746 16.9502Z" fill="#352304"/><path d="M22.1483 20.0001C22.1011 20.0001 22.0539 19.9959 22.007 19.9881L17.3001 19.1747C17.1395 19.1469 16.9906 19.0741 16.8692 18.964L16.7348 18.841L13.9042 16.258L0.000488281 16.2597V13.3775L2.81294 13.1855L7.60501 5.28407C7.97705 4.66856 8.64324 4.28662 9.34373 4.28662C9.72424 4.28662 10.0943 4.39883 10.4134 4.61079C11.0534 5.03554 11.2636 5.84388 11.375 6.50053L11.7781 9.42928L13.7024 12.8144C13.9792 13.3014 13.8199 13.9298 13.3469 14.2149C13.1948 14.3068 13.0213 14.3554 12.8462 14.3554C12.5448 14.3554 12.2631 14.2178 12.0739 13.9776L9.45026 10.6561C9.42282 10.6216 9.39982 10.5826 9.38166 10.5406L9.31912 10.3968L8.08075 12.4449H9.92438L11.5086 14.4506C11.8366 14.8666 12.324 15.1051 12.8458 15.1051C13.1504 15.1051 13.4506 15.0212 13.7145 14.862C14.1108 14.6231 14.3932 14.2386 14.5099 13.7798C14.6091 13.3891 14.5776 12.9852 14.4231 12.6219C14.802 12.8472 15.2773 13.3322 15.3169 13.3792L18.2451 16.9625L22.3997 18.2837C22.8488 18.4266 23.101 18.9187 22.9626 19.3813C22.8516 19.7516 22.5243 20.0001 22.1487 20.0001H22.1483Z" fill="#352304"/></svg>
              マッサージルーム
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" width="27" height="20" viewBox="0 0 27 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_workation)"><path d="M26.903 17.4121L24.4988 14.2881V1.15089C24.4988 0.515503 23.9999 0 23.3851 0H3.61494C3.00006 0 2.50172 0.515503 2.50172 1.15089V14.2886L0.0970313 17.4121C0.0342773 17.4933 0 17.5947 0 17.6988V19.0813C0 19.5886 0.397617 19.9995 0.888574 19.9995H26.1114C26.6024 19.9995 27 19.5886 27 19.0813V17.6988C27 17.5941 26.9662 17.4933 26.903 17.4121ZM4.07268 1.62389H22.9279V12.6647H4.07268V1.62389ZM16.0376 18.908H10.9624V17.5195H16.0376V18.908Z" fill="#352304"/></g><defs><clipPath id="clip0_workation"><rect width="27" height="20" fill="white"/></clipPath></defs></svg>
              ワーケーションルーム
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" width="30" height="20" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.7089" cy="17.9572" r="2.04289" fill="#352304"/><path d="M28.6616 5.8377C20.8732 -1.94624 8.22125 -1.94556 0.433442 5.8377C-0.144481 6.41557 -0.144481 7.35093 0.433442 7.92942C1.01125 8.50598 1.94661 8.50666 2.52448 7.92942C5.8412 4.61213 10.1875 2.95923 14.5475 2.95735C18.9075 2.95866 23.2539 4.61344 26.5712 7.92942C27.1484 8.50598 28.0845 8.50598 28.6617 7.92942C29.2395 7.35155 29.2395 6.41557 28.6616 5.8377Z" fill="#352304"/><path d="M5.66141 11.0656C5.08292 11.6436 5.08292 12.5782 5.66141 13.1567C6.23797 13.734 7.17458 13.734 7.75187 13.1567C9.62771 11.2815 12.0808 10.3481 14.5474 10.3468C17.0147 10.3481 19.4672 11.2815 21.343 13.1567C21.9209 13.734 22.8568 13.734 23.4341 13.1567C24.0113 12.5795 24.0113 11.6429 23.4341 11.0656C18.5286 6.16398 10.5663 6.16466 5.66141 11.0656Z" fill="#352304"/></svg>
              フリー Wi-Fi
            </span>
          </div>
        </div>

        <div class="facility-gallery">
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3231.webp'); ?>" alt="養生館 施設写真1" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3234.webp'); ?>" alt="養生館 施設写真2" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3237.webp'); ?>" alt="養生館 施設写真3" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3241.webp'); ?>" alt="養生館 施設写真4" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3244.webp'); ?>" alt="養生館 施設写真5" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/yojyokan/2287-3247.webp'); ?>" alt="養生館 施設写真6" class="facility-gallery__image">
          </div>
        </div>

      <!-- ==================== 養生館の客室 ==================== -->
      <div class="rooms-content" id="rooms">
        <div class="rooms-content__top-bg">
          <div class="rooms-content__header">
            <h2 class="section__title">養生館の客室</h2>
            <p class="facility-detail__description">必要なものだけがあり、余計なものがない。<br>だから、自然と落ち着いてきます。</p>
            <p class="facility-detail__description">全室にデスク、チェア、ドライヤー、フリーWifi。</p>
          </div>

          <!-- シングル・スタンダード（クリーム背景内） -->
          <article class="room-card">
            <div class="room-card__header">
              <h3 class="room-card__title"><span class="pc-only">シングル・スタンダード（1名様用）</span><span class="sp-only">シングル・スタンダード<br>（1名様用）</span></h3>
              <p class="room-card__subtitle">Single Standard Room</p>
            </div>
            <div class="room-card__image-single">
              <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
              <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-standard.webp'); ?>" alt="シングル・スタンダード">
              <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
            </div>
            <p class="room-card__description">リーズナブルなシングルルーム。お部屋の広さ:12m²、シングルベット、デスク、洗面。</p>
          </article>
        </div>

      <div class="room-cards">
        <!-- ツイン・スタンダード -->
        <article class="room-card room-card--alt-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">ツイン・スタンダード（2名様用）</span><span class="sp-only">ツイン・スタンダード<br>（2名様用）</span></h3>
            <p class="room-card__subtitle">Twin Standard Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-twin-standard.webp'); ?>" alt="ツイン・スタンダード">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">畳の和室にマットレスの和ベット仕様。お部屋の広さ:18m²、シングルマットレス×2、デスク。</p>
        </article>

        <!-- シングル・デラックス 101号室 -->
        <article class="room-card room-card--cream-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">シングル・デラックス（101号室）</span><span class="sp-only">シングル・デラックス<br>（101号室）</span></h3>
            <p class="room-card__subtitle">Single Deluxe Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-deluxe-101.webp'); ?>" alt="シングル・デラックス 101号室">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">1階で食堂やお風呂に近く、階段の昇り降りが少ないお部屋。音が外に響かないのでオンライン会議が多い方にもおすすめです。お部屋の広さ:22m²、ダブルベット、可動式デスク、外部モニター、ワークチェア、リラックスチェア。</p>
        </article>

        <!-- シングル・デラックス 201号室 -->
        <article class="room-card room-card--alt-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">シングル・デラックス（201号室）</span><span class="sp-only">シングル・デラックス<br>（201号室）</span></h3>
            <p class="room-card__subtitle">Single Deluxe Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-deluxe-201.webp'); ?>" alt="シングル・デラックス 201号室">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">目の前に広がる森が眺められる、日当たりのいいお部屋。お部屋の広さ:21m²、ダブルベット、可動式デスク、外部モニター、ワークチェア、リラックスチェア。</p>
        </article>

        <!-- シングル・デラックス 202号室 -->
        <article class="room-card room-card--cream-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">シングル・デラックス（202号室）</span><span class="sp-only">シングル・デラックス<br>（202号室）</span></h3>
            <p class="room-card__subtitle">Single Deluxe Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-deluxe-202.webp'); ?>" alt="シングル・デラックス 202号室">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">デスクがある部屋と寝室が別にあるので、オンとオフを切り替えたい方におすすめ。お部屋の広さ:24m²、ダブルベット、可動式デスク、外部モニター、ワークチェア、リラックスチェア。</p>
        </article>

        <!-- シングル・デラックス 204号室 -->
        <article class="room-card room-card--alt-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">シングル・デラックス（204号室）</span><span class="sp-only">シングル・デラックス<br>（204号室）</span></h3>
            <p class="room-card__subtitle">Single Deluxe Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-deluxe-204.webp'); ?>" alt="シングル・デラックス 204号室">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">角部屋で、日当たりがいい開放的なお部屋です。お部屋の広さ:19m²、ダブルベット、可動式デスク、外部モニター、ワークチェア、リラックスチェア。</p>
        </article>

        <!-- シングル・デラックス 206号室 -->
        <article class="room-card room-card--cream-bg">
          <div class="room-card__header">
            <h3 class="room-card__title"><span class="pc-only">シングル・デラックス（206号室）</span><span class="sp-only">シングル・デラックス<br>（206号室）</span></h3>
            <p class="room-card__subtitle">Single Deluxe Room</p>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/yojyokan/yojyokan-single-deluxe-206.webp'); ?>" alt="シングル・デラックス 206号室">
            <img src="<?php echo yasuragi_asset('images/yojyokan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">中庭を向いたお部屋で、日差しが少ない分、しっかり休める雰囲気。お部屋の広さ:17m²、ダブルベット、可動式デスク、外部モニター、ワークチェア、リラックスチェア。</p>
        </article>
      </div>
      </div>
    </div>
  </section>

  <!-- ==================== 対応プラン ==================== -->
  <section class="section plans-section plans-section--yojyokan" id="plans">
    <div class="plans-section__content">
      <div class="plans-section__line"></div>
      <div class="plans-section__header">
        <h2 class="plans-section__title">対応プラン</h2>
        <p class="plans-section__subtitle">養生館は、<br class="sp-only">自分のペースで整えたい方の<br class="sp-only">ための場所です。</p>
      </div>

      <div class="plans-section__buttons">
        <a href="<?php echo esc_url(home_url('/plans/#yojyokan-4')); ?>" class="plans-section__btn">
          <span class="plans-section__btn-text">養生館4泊プラン(おすすめ)</span>
        </a>
        <a href="<?php echo esc_url(home_url('/plans/#yojyokan-weekday')); ?>" class="plans-section__btn">
          <span class="plans-section__btn-text">養生館平日2泊プラン</span>
        </a>
        <a href="<?php echo esc_url(home_url('/plans/#yojyokan-weekend')); ?>" class="plans-section__btn">
          <span class="plans-section__btn-text">養生館週末2泊プラン</span>
        </a>
      </div>

      <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="plans-section__more-btn">
        <svg class="pc-only" width="24" height="24" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24.24 12.5001C24.24 6.01623 18.9838 0.760012 12.4999 0.760012C6.01601 0.760012 0.759793 6.01623 0.759794 12.5001C0.759794 18.984 6.01601 24.2402 12.4999 24.2402C18.9838 24.2402 24.24 18.984 24.24 12.5001Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.87732 7.01836L15.7765 12.9176L9.87732 18.8168" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <svg class="sp-only" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.9999 23.5896C18.4002 23.5896 23.5887 18.4012 23.5887 12.0009C23.5887 5.60057 18.4002 0.412109 11.9999 0.412109C5.5996 0.412109 0.411133 5.60057 0.411133 12.0009C0.411133 18.4012 5.5996 23.5896 11.9999 23.5896Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/><path d="M17.8231 9.96875L11.9999 15.7919L6.17676 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span class="pc-only">もっと見る</span><span class="sp-only">もっと詳しく見る</span>
      </a>
    </div>
  </section>

  <!-- ==================== 養生館1日の流れ ==================== -->
  <section class="section schedule-section schedule-section--yojyokan" id="schedule">
    <div class="schedule-section__content">
      <h2 class="schedule-section__title">養生館1日の流れ</h2>

      <div class="schedule-section__timeline">
        <div class="schedule-section__item">
          <span class="schedule-section__time">6時30分</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">朝のヨガ・瞑想</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">7時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">朝の散歩</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">7時45分</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">朝のドリンク</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">9時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">施術(滞在に含まれる)</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">10時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">朝食(断食の方はスムージー)</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">日中</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">自由時間(散歩や観光、温泉三昧)</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">17時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">夕方の体操(ヨガや食べる瞑想など)</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">18時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">夕食(断食の方はお味噌汁)</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">19時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">安眠ヨガや生活習慣講座</span>
        </div>

        <div class="schedule-section__item">
          <span class="schedule-section__time">22時</span>
          <span class="schedule-section__separator"></span>
          <span class="schedule-section__activity">消灯</span>
        </div>
      </div>

      <div class="schedule-section__link-wrap">
        <a href="<?php echo esc_url(home_url('/program/#schedule')); ?>" class="schedule-section__link">1週間のスケジュールを見る→</a>
      </div>
    </div>
  </section>

  <!-- ==================== 施設紹介 ==================== -->
  <section class="section facilities-overview" id="other">
    <div class="facility-cards">
      <!-- 本館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/honkan/honkan-exterior.webp'); ?>" alt="本館外観" class="facility-card__image">
          <span class="facility-card__label">HONKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">本館</h3>
          <p class="facility-card__description">お部屋から海が見えて、眺めのいいテラスがあります。温泉の他に岩盤浴があり、開放感のある明るい雰囲気の洋館です。</p>
        </div>
      </article>

      <!-- 養生館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/common/2287-3414.webp'); ?>" alt="養生館外観" class="facility-card__image">
          <span class="facility-card__label">YOJYOKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">養生館</h3>
          <p class="facility-card__description">深い緑の中にあり、和風の落ち着いた雰囲気です。屋上からの眺めがよく、海の見える露天風呂もあります。</p>
        </div>
      </article>

      <!-- 高原館 -->
      <article class="facility-card">
        <div class="facility-card__image-wrap">
          <img src="<?php echo yasuragi_asset('images/common/2287-3421.webp'); ?>" alt="高原館外観" class="facility-card__image">
          <span class="facility-card__label">KOGENKAN</span>
        </div>
        <div class="facility-card__content">
          <h3 class="facility-card__title">高原館</h3>
          <p class="facility-card__description">大室山の麓の森の中にあり、全室にトイレと洗面があります。岩盤浴があり、森の中にある静かな洋館です。</p>
        </div>
      </article>
    </div>
  </section>

  <!-- ==================== CTA Section ==================== -->
  <section class="cta-section" id="cta">
    <div class="cta-section__inner">
      <div class="cta-section__buttons">
        <a href="#" class="cta-section__btn cta-section__btn--web">
          <img src="<?php echo yasuragi_asset('images/icons/icon-calendar.svg'); ?>" alt="" class="cta-section__icon">
          <span>WEBで予約</span>
        </a>
        <a href="tel:0557552660" class="cta-section__btn cta-section__btn--phone">
          <img src="<?php echo yasuragi_asset('images/icons/icon-phone.svg'); ?>" alt="" class="cta-section__icon">
          <span>電話で予約</span>
        </a>
      </div>
      <div class="cta-section__download">
        <p class="cta-section__download-subtitle"><span class="pc-only">各間やコースの特徴と違いがひと目でわかる</span><span class="sp-only">３館のプランの特徴と違いが<br>ひと目でわかる</span></p>
        <a href="<?php echo esc_url(home_url('/assets/download.pdf')); ?>" target="_blank" download class="cta-section__download-link">
          <img src="<?php echo yasuragi_asset('images/icons/icon-document.svg'); ?>" alt="" class="cta-section__icon">
          <span>資料ダウンロードはこちら</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Scripts -->
  <script src="<?php echo yasuragi_asset('js/main.js'); ?>" defer></script>

<?php get_footer(); ?>
