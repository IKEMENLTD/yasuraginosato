<?php /* Template Name: 高原館 */ ?>
<?php get_header(); ?>

  <!-- Hero Section -->
  <section class="hero hero--kogenkan">
    <div class="hero__bg">
      <img src="<?php echo yasuragi_asset('images/kogenkan/hero-kogenkan.webp'); ?>" alt="高原館 外観" class="hero__image pc-only">
      <img src="<?php echo yasuragi_asset('images/kogenkan/hero-kogenkan-sp.png'); ?>" alt="高原館 外観" class="hero__image sp-only">
    </div>
    <div class="hero__layer">
      <img src="<?php echo yasuragi_asset('images/kogenkan/hero-kogenkan-layer.webp'); ?>" alt="" class="hero__layer-image">
    </div>
    <div class="hero__overlay"></div>
    <div class="hero__title-area hero__title-area--center">
      <h1 class="hero__title">高原館</h1>
      <p class="hero__subtitle">Kougenkan</p>
    </div>
  </section>

  <!-- Facility Detail -->
  <section class="facility-detail facility-detail--kogenkan">
    <div class="container">
      <div class="facility-detail__header">
        <h2 class="facility-detail__title">高原館</h2>
      </div>
      <div class="facility-detail__intro">
        <h3 class="facility-detail__catchphrase">まずは、少し整えてみる。</h3>
        <p class="facility-detail__description">高原館は、静かな森の中で気軽に過ごせる施設です。<br>長い滞在ではなく、まずは気軽にリセットしたい方に。</p>
        <p class="facility-detail__description">森の中で静かに過ごす 大室山の麓の森の中にあり、全室にトイレと<br class="pc-only">洗面があります。岩盤浴があり、森の中にある静かな洋館です。<br class="pc-only">全館フリーwifi。</p>
      </div>
        <!-- Figma: フィーチャータグ 20px アイコン付き -->
        <div class="facility-features" style="display:block!important;padding:0!important;">
          <div class="facility-features__row" style="display:flex!important;flex-wrap:wrap!important;justify-content:center!important;gap:16px!important;">
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.7809 11.2138C19.6411 10.8146 19.2542 10.3544 18.971 10.0791C18.2996 9.42787 17.5769 9.10256 17.2229 8.91213C16.9593 8.75404 16.6248 8.84987 16.4734 9.12635C16.3232 9.40225 16.4221 9.73975 16.6773 9.91311C18.3509 11.0551 18.6267 12.4241 17.4158 13.8529C17.0538 14.2796 16.5704 14.6171 15.8606 15.015C14.6991 15.6656 12.3022 16.2382 10 16.2351C7.69773 16.2381 5.3009 15.6656 4.13941 15.015C3.4302 14.6171 2.9468 14.2796 2.58422 13.8529C1.37328 12.4241 1.64914 11.0551 3.32398 9.91311C3.57789 9.73975 3.67738 9.40225 3.52664 9.12635C3.37648 8.84987 3.04078 8.75404 2.77836 8.91213C2.42375 9.10256 1.70047 9.42787 1.03031 10.0791C0.745898 10.3544 0.358906 10.8146 0.219766 11.2138C0.0799609 11.6117 0 12.0469 0 12.501C0 12.9704 0.0878906 13.4294 0.249023 13.8572C0.531016 14.6073 1.02113 15.2567 1.6382 15.8122C2.56715 16.6447 3.79398 17.2856 5.21852 17.7348C6.64367 18.1822 8.27027 18.4318 10 18.4318C11.7297 18.4318 13.3563 18.1822 14.7815 17.7348C16.2061 17.2856 17.4329 16.6447 18.3618 15.8122C18.9789 15.2567 19.4696 14.6073 19.751 13.8572C19.9121 13.4294 20.0006 12.9704 20 12.501C20.0006 12.0469 19.92 11.6117 19.7809 11.2138Z" fill="#352304"/><path d="M9.35563 12.2685C9.63028 12.8765 9.97942 13.2756 10.2443 13.4905C10.5141 13.7059 10.7289 13.7743 10.8949 13.6803C11.0622 13.5863 11.0976 13.3489 11.0353 13.0156C10.973 12.6805 10.8339 12.2789 10.7381 11.7979C10.6398 11.3218 10.5739 10.7078 10.5739 10.0273C10.5764 9.69343 10.602 9.35956 10.6691 9.02815C10.7351 8.69491 10.8486 8.36347 11.003 7.95331C11.1574 7.54558 11.3234 7.06464 11.4052 6.58491C11.4907 6.10393 11.5041 5.63827 11.4815 5.21405C11.4297 4.37788 11.2642 3.6314 10.9896 3.02104C10.7155 2.41253 10.3652 2.01397 10.1003 1.79913C9.83051 1.58366 9.61567 1.5153 9.44965 1.60932C9.28242 1.70331 9.24762 1.94136 9.31047 2.27401C9.37274 2.60972 9.51188 3.01069 9.6077 3.49167C9.70598 3.96714 9.77188 4.58175 9.77188 5.26171C9.76942 5.59557 9.74379 5.92944 9.67664 6.26085C9.61071 6.59409 9.49719 6.92554 9.34215 7.33569C9.18774 7.74401 9.02231 8.22436 8.94055 8.70534C8.85508 9.18569 8.84043 9.65139 8.86426 10.0756C8.91555 10.9117 9.08098 11.6582 9.35563 12.2685Z" fill="#352304"/><path d="M12.8553 10.8775C12.9359 11.2156 13.0482 11.5311 13.185 11.804C13.4621 12.3564 13.8075 12.6957 14.0626 12.8691C14.3239 13.043 14.5314 13.0851 14.6932 12.9832C14.8549 12.8813 14.8891 12.6573 14.8287 12.3557C14.7694 12.0518 14.637 11.6996 14.551 11.2888C14.4619 10.8836 14.4033 10.3513 14.4118 9.76234C14.4179 9.47488 14.4472 9.19289 14.5143 8.91457C14.5815 8.63442 14.6932 8.35426 14.85 7.99414C15.0051 7.63707 15.1802 7.20434 15.2724 6.76184C15.3676 6.31934 15.3896 5.88535 15.3707 5.49473C15.3505 5.10227 15.2981 4.75191 15.2175 4.41195C15.1369 4.07442 15.0246 3.75887 14.8873 3.48606C14.6108 2.93309 14.2653 2.59371 14.0096 2.42098C13.7484 2.24703 13.5409 2.20492 13.3791 2.30684C13.2173 2.40875 13.1838 2.63215 13.2436 2.9343C13.3034 3.23766 13.4359 3.59043 13.5219 4.00059C13.611 4.40586 13.6696 4.93809 13.6611 5.52649C13.6537 5.81395 13.6251 6.09594 13.5573 6.37426C13.4902 6.65442 13.3779 6.93457 13.2216 7.29527C13.0654 7.65235 12.8908 8.08567 12.7992 8.5282C12.704 8.97133 12.6827 9.40469 12.7016 9.79469C12.7223 10.1871 12.7748 10.5375 12.8553 10.8775Z" fill="#352304"/><path d="M5.06355 10.8776C5.14413 11.2157 5.25644 11.5313 5.39437 11.8041C5.67148 12.3565 6.0157 12.6959 6.27206 12.8692C6.53331 13.0432 6.74081 13.0853 6.90195 12.9834C7.06429 12.8815 7.09788 12.6574 7.03745 12.3559C6.97824 12.0525 6.84581 11.6998 6.75913 11.289C6.67003 10.8837 6.61144 10.3515 6.61995 9.76251C6.62667 9.47505 6.65597 9.19305 6.7237 8.91473C6.79023 8.63458 6.90132 8.35442 7.05878 7.9943C7.21441 7.63723 7.38898 7.2045 7.48054 6.762C7.57636 6.3195 7.59835 5.88552 7.57882 5.49489C7.55867 5.10243 7.5062 4.7527 7.42683 4.41212C7.34624 4.07458 7.23273 3.75903 7.09601 3.48622C6.8189 2.93384 6.47343 2.59387 6.21831 2.42055C5.95706 2.24661 5.74956 2.20509 5.58722 2.30704C5.42609 2.40895 5.39191 2.63235 5.45292 2.9345C5.51214 3.23786 5.64398 3.59001 5.73003 4.00079C5.81913 4.40606 5.87773 4.93829 5.86921 5.52669C5.86187 5.81415 5.8332 6.09614 5.76546 6.37446C5.69831 6.65462 5.58722 6.93477 5.42976 7.29548C5.27472 7.65255 5.09956 8.08587 5.00738 8.52841C4.91277 8.97091 4.89081 9.40489 4.91034 9.79489C4.93171 10.1873 4.98359 10.5377 5.06355 10.8776Z" fill="#352304"/></svg>
              温泉
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.8673 13.5024C17.808 13.4579 17.7378 13.4344 17.664 13.4344C17.5772 13.4344 17.4949 13.4672 17.432 13.5262C17.3117 13.6391 17.2895 13.8216 17.3795 13.9604C17.8625 14.7049 18.1393 15.3499 18.1393 15.7302C18.1393 16.5253 17.6111 17.2237 16.5697 17.8064C15.4955 18.4069 14.1692 18.7116 12.6278 18.7116C11.0864 18.7116 9.76125 18.4158 8.68751 17.8323C7.65009 17.2695 7.12391 16.5933 7.12391 15.8229C7.12391 15.4219 7.47013 14.7502 8.07337 13.9802C8.17627 13.8487 8.16941 13.6638 8.05683 13.5404C7.99267 13.47 7.90148 13.4299 7.80625 13.4299C7.74048 13.4299 7.67632 13.4489 7.62104 13.485C7.18686 13.7682 6.83379 14.0769 6.57151 14.4027C6.16518 14.9068 5.95898 15.4689 5.95898 16.0726C5.95898 16.6407 6.13007 17.1727 6.46781 17.6551C6.79788 18.1265 7.29662 18.561 7.9503 18.947C9.16365 19.6657 10.6502 20.0003 12.6278 20.0003C14.6054 20.0003 16.081 19.6568 17.3093 18.9191C18.6328 18.122 19.3038 17.1331 19.3038 15.9799C19.3038 15.0509 18.8204 14.2177 17.8673 13.5028V13.5024Z" fill="#352304"/><path d="M12.8706 6.92595C12.8202 6.89762 12.7633 6.88306 12.7056 6.88306C12.6067 6.88306 12.5127 6.92635 12.4482 7.00161C11.7424 7.82463 11.3845 8.71198 11.3845 9.63898C11.3845 10.3528 11.5919 11.1661 12.0015 12.0558C12.3925 12.9153 12.591 13.6719 12.591 14.304C12.591 14.6981 12.4203 15.4143 12.1104 16.3206C12.0576 16.4748 12.1217 16.6455 12.263 16.7265C12.3142 16.756 12.3723 16.7714 12.4316 16.7714C12.5309 16.7714 12.6249 16.7281 12.6895 16.6528C13.4069 15.814 13.7555 14.8805 13.7555 13.7998C13.7555 13.0472 13.5659 12.246 13.1914 11.4181C12.8158 10.5984 12.6253 9.85384 12.6253 9.20482C12.6253 8.81799 12.7686 8.15076 13.0288 7.32653C13.0772 7.17318 13.0107 7.00485 12.8702 6.92635L12.8706 6.92595Z" fill="#352304"/><path d="M9.91053 7.42344C9.86131 7.39673 9.80522 7.38257 9.74953 7.38257C9.64825 7.38257 9.55303 7.42748 9.48846 7.50558C8.87997 8.24079 8.57129 9.0286 8.57129 9.84635C8.57129 10.4942 8.75852 11.2306 9.12692 12.0346C9.48201 12.8305 9.65471 13.4957 9.65471 14.0687C9.65471 14.4122 9.51025 15.0357 9.24838 15.8243C9.19673 15.9801 9.2629 16.1505 9.40615 16.2298C9.45618 16.2577 9.51308 16.2723 9.57038 16.2723C9.67246 16.2723 9.76769 16.2269 9.83266 16.148C10.4416 15.4051 10.7506 14.5534 10.7506 13.6155C10.7506 12.9252 10.5791 12.196 10.241 11.4483C9.9061 10.7074 9.73622 10.0349 9.73622 9.44982C9.73622 9.0197 9.92022 8.32738 10.0748 7.822C10.122 7.66743 10.0534 7.49951 9.91134 7.42303L9.91053 7.42344Z" fill="#352304"/><path d="M15.7509 7.42572C15.7017 7.39942 15.646 7.38525 15.5903 7.38525C15.4887 7.38525 15.393 7.43017 15.3285 7.50907C14.726 8.24185 14.4202 9.02562 14.4202 9.83892C14.4202 10.4795 14.6086 11.2215 14.9798 12.0442C15.3273 12.815 15.5036 13.4964 15.5036 14.0689C15.5036 14.4108 15.3579 15.0319 15.094 15.8177C15.0416 15.9735 15.1077 16.1443 15.2514 16.224C15.3014 16.2519 15.3583 16.2665 15.4156 16.2665C15.5177 16.2665 15.6133 16.2211 15.6779 16.1418C16.2844 15.4005 16.5914 14.5504 16.5914 13.6157C16.5914 12.9279 16.42 12.1983 16.0818 11.4481C15.7469 10.7129 15.577 10.0437 15.577 9.45857C15.577 9.02562 15.7606 8.33128 15.9148 7.82468C15.962 7.67011 15.893 7.50219 15.7509 7.42572Z" fill="#352304"/><path d="M15.5371 0H11.082L0 10L0.587509 10.6551L7.81153 4.13207L9.81939 4.69774L12.1363 4.04508L14.4533 4.69774L16.7706 4.04508L18.9371 4.65526L22.379 8.00801L23.0004 7.38488L15.5371 0ZM16.7706 3.13021L14.4533 3.78288L12.1363 3.13021L9.81939 3.78288L8.58505 3.4353L11.4185 0.881282H15.1731L17.668 3.3831L16.7706 3.13021Z" fill="#352304"/></svg>
              露天風呂
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 33 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.85127 11.5775C2.03667 12.0906 2.59631 12.3598 3.11091 12.1847L7.35506 10.7326C7.73278 11.1429 8.24219 11.4364 8.83216 11.5409C8.97943 11.5671 9.51916 11.6629 11.2328 11.9669C12.3676 12.1681 13.2366 12.2387 14.53 12.2387H31.6418V10.061L18.892 9.17423C18.5541 8.36587 17.8281 7.74131 16.9046 7.57754L9.7496 6.30925C8.31236 6.0549 6.94183 7.01918 6.68886 8.4643C6.67846 8.52527 6.67066 8.58625 6.66373 8.64723L2.42825 10.2997C1.92231 10.4974 1.66588 11.0653 1.85127 11.5784V11.5775Z" fill="#352304"/><path d="M5.97021 8.17431C5.97021 6.98159 5.15657 5.92478 3.99751 5.7102C2.69857 5.46969 1.4602 6.37898 1.23077 7.74067C1.09772 8.53015 1.33482 9.29728 1.80902 9.85072L5.97021 8.17431Z" fill="#352304"/><path d="M32.8358 12.8357H0V14.6267H32.8358V12.8357Z" fill="#352304"/><path d="M5.37398 19.3536L6.03075 19.9999C6.21376 19.8198 6.45808 19.7202 6.71726 19.7202C6.97644 19.7202 7.21983 19.8198 7.40284 19.9999L8.05961 19.3536C7.70103 19.0006 7.22355 18.8059 6.71633 18.8059C6.20912 18.8059 5.73163 19.0006 5.37305 19.3536H5.37398Z" fill="#352304"/><path d="M4.1792 18.1212L4.8281 18.8057C5.86891 17.7078 7.5632 17.7078 8.60493 18.8057L9.25383 18.1212C7.85507 16.6458 5.57887 16.6458 4.1792 18.1212Z" fill="#352304"/><path d="M3.28369 16.9923L3.88222 17.612C4.63905 16.8284 5.64562 16.3963 6.71653 16.3963C7.78744 16.3963 8.79401 16.8275 9.55084 17.612L10.1494 16.9923C8.25643 15.0325 5.17662 15.0325 3.28369 16.9923Z" fill="#352304"/><path d="M15.2247 19.3536L15.8085 19.9999C15.9712 19.8198 16.1883 19.7202 16.4187 19.7202C16.6491 19.7202 16.8655 19.8198 17.0281 19.9999L17.6119 19.3536C17.2932 19.0006 16.8688 18.8059 16.4179 18.8059C15.967 18.8059 15.5426 19.0006 15.2239 19.3536H15.2247Z" fill="#352304"/><path d="M14.0298 18.1212L14.6405 18.8057C15.6201 17.7078 17.2147 17.7078 18.1952 18.8057L18.8059 18.1212C17.4894 16.6458 15.3471 16.6458 14.0298 18.1212Z" fill="#352304"/><path d="M12.8357 16.9923L13.4602 17.612C14.25 16.8284 15.3003 16.3963 16.4178 16.3963C17.5353 16.3963 18.5856 16.8275 19.3753 17.612L19.9999 16.9923C18.0246 15.0325 14.8109 15.0325 12.8357 16.9923Z" fill="#352304"/><path d="M25.0755 19.3536L25.6593 19.9999C25.822 19.8198 26.0392 19.7202 26.2696 19.7202C26.4999 19.7202 26.7163 19.8198 26.879 19.9999L27.4628 19.3536C27.144 19.0006 26.7196 18.8059 26.2687 18.8059C25.8179 18.8059 25.3934 19.0006 25.0747 19.3536H25.0755Z" fill="#352304"/><path d="M23.8806 18.1212L24.4913 18.8057C25.4709 17.7078 27.0656 17.7078 28.046 18.8057L28.6567 18.1212C27.3403 16.6458 25.198 16.6458 23.8806 18.1212Z" fill="#352304"/><path d="M22.6865 16.9923L23.3111 17.612C24.1008 16.8284 25.1511 16.3963 26.2686 16.3963C27.3861 16.3963 28.4364 16.8275 29.2262 17.612L29.8507 16.9923C27.8755 15.0325 24.6618 15.0325 22.6865 16.9923Z" fill="#352304"/><path d="M12.4112 3.21329C12.9953 3.67294 13.021 3.96055 12.9629 4.20279C12.8571 4.63847 12.3731 4.7352 12.3188 4.74461L12.4122 5.20769L12.4989 5.67162C12.9533 5.60229 13.7794 5.25819 13.9861 4.40308C14.231 3.39475 13.3811 2.72539 13.102 2.50541C12.7352 2.21609 12.6208 1.92335 12.7304 1.55614C12.88 1.05797 13.5926 0.927864 13.5965 0.927009L13.4116 0C13.3554 0.00855965 12.0416 0.232822 11.7186 1.31134C11.5032 2.02864 11.7433 2.68687 12.4112 3.21244V3.21329Z" fill="#352304"/><path d="M16.1957 3.21329C16.7067 3.67294 16.7292 3.96055 16.6784 4.20279C16.5858 4.63847 16.1632 4.7352 16.1148 4.74461L16.1965 5.20769L16.2724 5.67162C16.67 5.60229 17.3928 5.25819 17.5737 4.40308C17.788 3.39475 17.0443 2.72539 16.8001 2.50541C16.4791 2.21609 16.3791 1.92335 16.4749 1.55614C16.6058 1.05797 17.2294 0.927864 17.2327 0.927009L17.071 0C17.0218 0.00855965 15.8722 0.232822 15.5896 1.31134C15.4012 2.02949 15.6113 2.68687 16.1957 3.21244V3.21329Z" fill="#352304"/><path d="M19.7777 3.21329C20.2887 3.67294 20.3112 3.96055 20.2604 4.20279C20.1679 4.63847 19.7452 4.7352 19.6968 4.74461L19.7785 5.20769L19.8544 5.67162C20.2521 5.60229 20.9748 5.25819 21.1557 4.40308C21.37 3.39475 20.6264 2.72539 20.3821 2.50541C20.0611 2.21609 19.9611 1.92335 20.057 1.55614C20.1879 1.05797 20.8114 0.927864 20.8148 0.927009L20.653 0C20.6039 0.00855965 19.4542 0.232822 19.1716 1.31134C18.9832 2.02864 19.1933 2.68687 19.7777 3.21244V3.21329Z" fill="#352304"/></svg>
              岩盤浴
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.094 15.8892C18.003 15.8892 17.1152 14.9749 17.1152 13.8511C17.1152 12.7273 18.003 11.813 19.094 11.813C20.1851 11.813 21.0728 12.7273 21.0728 13.8511C21.0728 14.9749 20.1851 15.8892 19.094 15.8892Z" fill="#352304"/><path d="M11.0586 4.07622C9.96755 4.07622 9.07983 3.1619 9.07983 2.03811C9.07983 0.914324 9.96755 0 11.0586 0C12.1497 0 13.0374 0.914324 13.0374 2.03811C13.0374 3.1619 12.1497 4.07622 11.0586 4.07622Z" fill="#352304"/><path d="M0 19.5332V16.9502H13.5648C13.5648 16.9502 16.3929 19.5307 16.3954 19.5332H0Z" fill="#352304"/><path d="M20.6746 16.9502H22.3951V17.4971L20.6746 16.9502Z" fill="#352304"/><path d="M22.1483 20.0001C22.1011 20.0001 22.0539 19.9959 22.007 19.9881L17.3001 19.1747C17.1395 19.1469 16.9906 19.0741 16.8692 18.964L16.7348 18.841L13.9042 16.258L0.000488281 16.2597V13.3775L2.81294 13.1855L7.60501 5.28407C7.97705 4.66856 8.64324 4.28662 9.34373 4.28662C9.72424 4.28662 10.0943 4.39883 10.4134 4.61079C11.0534 5.03554 11.2636 5.84388 11.375 6.50053L11.7781 9.42928L13.7024 12.8144C13.9792 13.3014 13.8199 13.9298 13.3469 14.2149C13.1948 14.3068 13.0213 14.3554 12.8462 14.3554C12.5448 14.3554 12.2631 14.2178 12.0739 13.9776L9.45026 10.6561C9.42282 10.6216 9.39982 10.5826 9.38166 10.5406L9.31912 10.3968L8.08075 12.4449H9.92438L11.5086 14.4506C11.8366 14.8666 12.324 15.1051 12.8458 15.1051C13.1504 15.1051 13.4506 15.0212 13.7145 14.862C14.1108 14.6231 14.3932 14.2386 14.5099 13.7798C14.6091 13.3891 14.5776 12.9852 14.4231 12.6219C14.802 12.8472 15.2773 13.3322 15.3169 13.3792L18.2451 16.9625L22.3997 18.2837C22.8488 18.4266 23.101 18.9187 22.9626 19.3813C22.8516 19.7516 22.5243 20.0001 22.1487 20.0001H22.1483Z" fill="#352304"/></svg>
              マッサージルーム
            </span>
            <span class="facility-feature">
              <svg class="facility-feature__icon" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14.7089" cy="17.9572" r="2.04289" fill="#352304"/><path d="M28.6616 5.8377C20.8732 -1.94624 8.22125 -1.94556 0.433442 5.8377C-0.144481 6.41557 -0.144481 7.35093 0.433442 7.92942C1.01125 8.50598 1.94661 8.50666 2.52448 7.92942C5.8412 4.61213 10.1875 2.95923 14.5475 2.95735C18.9075 2.95866 23.2539 4.61344 26.5712 7.92942C27.1484 8.50598 28.0845 8.50598 28.6617 7.92942C29.2395 7.35155 29.2395 6.41557 28.6616 5.8377Z" fill="#352304"/><path d="M5.66238 11.0656C5.08389 11.6436 5.08389 12.5782 5.66238 13.1567C6.23894 13.734 7.17555 13.734 7.75285 13.1567C9.62868 11.2815 12.0818 10.3481 14.5484 10.3468C17.0157 10.3481 19.4681 11.2815 21.344 13.1567C21.9219 13.734 22.8578 13.734 23.4351 13.1567C24.0123 12.5795 24.0123 11.6429 23.4351 11.0656C18.5296 6.16398 10.5673 6.16466 5.66238 11.0656Z" fill="#352304"/></svg>
              フリー Wi-Fi
            </span>
          </div>
        </div>
      <div class="facility-detail__body">

        <!-- Gallery -->
        <div class="facility-gallery">
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/722e8b15c208e08b6a69756a9c83aefe22a2f79e.webp'); ?>" alt="高原館 施設2" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/2287-3136.webp'); ?>" alt="高原館 温泉" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/2287-3140.webp'); ?>" alt="高原館 露天風呂" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/2287-3144.webp'); ?>" alt="高原館 岩盤浴" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/2287-3147.webp'); ?>" alt="高原館 マッサージルーム" class="facility-gallery__image">
          </div>
          <div class="facility-gallery__item">
            <img src="<?php echo yasuragi_asset('images/kogenkan/2287-3150.webp'); ?>" alt="高原館 施設1" class="facility-gallery__image">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Rooms Section - 5 room types for Kogenkan -->
  <section class="rooms">
    <div class="container">
      <div class="rooms-content__intro">
        <h2 class="rooms-content__title">高原館の客室</h2>
        <p class="rooms-content__desc">すべての客室に、お手洗いと洗面、デスク、<br class="pc-only">ドライヤーがついています。フリーWi-Fi。</p>
      </div>
    </div>
    <div class="room-cards">
      <!-- Room 1: シングル・スタンダード -->
      <article class="room-card">
          <div class="room-card__header">
            <h3 class="room-card__title">シングル・スタンダード<br class="sp-only">（1名様用・トイレ付き）</h3>
            <span class="room-card__subtitle">Single Standard Room</span>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/kogenkan/single-standard.webp'); ?>" alt="シングル・スタンダード">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">１階のシンプルなシングルルーム。シングルベットとベランダ。お部屋の広さ：14㎡。</p>
        </article>

        <!-- Room 2: シングル・デラックス -->
        <article class="room-card room-card--alt-bg">
          <div class="room-card__header">
            <h3 class="room-card__title">シングル・デラックス<br class="sp-only">（1名様用・トイレ付き）</h3>
            <span class="room-card__subtitle">Single Deluxe Room</span>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/kogenkan/single-deluxe.webp'); ?>" alt="シングル・デラックス">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">２階の日当たりのいいお部屋です。ダブルベット、バルコニーがついています。お部屋の広さ：14㎡。</p>
        </article>

        <!-- Room 3: ツイン・スタンダード -->
        <article class="room-card">
          <div class="room-card__header">
            <h3 class="room-card__title">ツイン・スタンダード<br class="sp-only">(2名様用・トイレ付き)</h3>
            <span class="room-card__subtitle">Twin Standard Room</span>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/kogenkan/twin-standard.webp'); ?>" alt="ツイン・スタンダード">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">２階のコンパクトな２人用の部屋。シングルベット×２、バルコニー付き。お部屋の広さ：14㎡。</p>
        </article>

        <!-- Room 4: ツイン・デラックス -->
        <article class="room-card room-card--alt-bg">
          <div class="room-card__header">
            <h3 class="room-card__title">ツイン・デラックス<br class="sp-only">（2名様用・トイレ付き）</h3>
            <span class="room-card__subtitle">Twin Deluxe Room</span>
          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/kogenkan/twin-deluxe.webp'); ?>" alt="ツイン・デラックス">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">２階の日当たりのいい、ゆったりした２人用のお部屋です。セミダブルベット×２、マッサージチェア、バス、トイレ、バルコニー付き。お部屋の広さ：20㎡。</p>
        </article>

        <!-- Room 5: 森の離れ（愛犬同伴可能） -->
        <article class="room-card room-card--featured">
          <div class="room-card__header">
            <h3 class="room-card__title">森の離れ（2名様用・<br class="sp-only">愛犬同伴・トイレ付き）</h3>
            <span class="room-card__subtitle">Forest Annex</span>

          </div>
          <div class="room-card__image-single">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-left.svg'); ?>" alt="" class="room-card__nav room-card__nav--left">
            <img src="<?php echo yasuragi_asset('images/kogenkan/forest-annex.webp'); ?>" alt="森の離れ">
            <img src="<?php echo yasuragi_asset('images/kogenkan/room-decoration-right.svg'); ?>" alt="" class="room-card__nav room-card__nav--right">
          </div>
          <p class="room-card__description">愛犬と一緒に泊まれる、離れのお部屋です。お部屋の広さ:16m²、シングルベット×2、デスク、ダイニングテーブル・チェア、洗面、トイレ、玄関にワンちゃんの足洗い場。</p>
        </article>
    </div>
  </section>

  <!-- Plans Section - 2 plans for Kogenkan -->
  <section class="plans-section">
    <div class="plans-section__inner">
      <div class="plans-section__line">
        <svg width="177" height="1" viewBox="0 0 177 1" fill="none">
          <line x1="0" y1="0.5" x2="177" y2="0.5" stroke="#352304"/>
        </svg>
      </div>
      <div class="plans-section__heading">
        <h2 class="plans-section__title">対応プラン</h2>
        <p class="plans-section__subtitle">高原館は、まず整えてみたい方のための場所です。</p>
      </div>
      <div class="plans-section__list">
        <a href="<?php echo esc_url(home_url('/plans/kogenkan-2nights/')); ?>" class="plans-section__item">
          高原館2泊プラン
        </a>
        <a href="<?php echo esc_url(home_url('/plans/kogenkan-3nights/')); ?>" class="plans-section__item">
          高原館3泊プラン(おすすめ)
        </a>
      </div>
      <a href="<?php echo esc_url(home_url('/plans/')); ?>" class="plans-section__more">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M11.9999 23.5896C18.4002 23.5896 23.5887 18.4012 23.5887 12.0009C23.5887 5.60057 18.4002 0.412109 11.9999 0.412109C5.5996 0.412109 0.411133 5.60057 0.411133 12.0009C0.411133 18.4012 5.5996 23.5896 11.9999 23.5896Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M17.8231 9.96875L11.9999 15.7919L6.17676 9.96875" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="pc-only">もっと見る</span><span class="sp-only">もっと詳しく見る</span>
      </a>
    </div>
  </section>

  <!-- Schedule Section -->
  <section class="daily-schedule">
    <h2 class="daily-schedule__title">高原館の一日の流れ</h2>
    <div class="daily-schedule__content">
      <div class="daily-schedule__list">
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">6時30分</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">朝の呼吸法・ストレッチ</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">7時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">朝の散歩</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">7時45分</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">朝のドリンク</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">9時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">施術(滞在に含まれる)</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">10時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">朝食(断食の方はスムージー)</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">日中</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">自由時間(散歩や観光、温泉三昧)</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">17時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">夕方の体操（セルフケア）</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">18時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">夕食（断食の方はお味噌汁）</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">19時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">安眠ヨガや生活習慣講座</span>
        </div>
        <div class="daily-schedule__item">
          <span class="daily-schedule__time">22時</span>
          <span class="daily-schedule__divider"></span>
          <span class="daily-schedule__activity">消灯</span>
        </div>
      </div>
      <div class="daily-schedule__link-wrap">
        <a href="<?php echo esc_url(home_url('/schedule/')); ?>" class="daily-schedule__link">３泊のスケジュールを見る→</a>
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
        <p class="cta-section__download-subtitle">３館のプランの特徴と違いが<br class="sp-only">ひと目でわかる</p>
        <a href="<?php echo yasuragi_asset('assets/download.pdf'); ?>" target="_blank" download class="cta-section__download-link">
          <img src="<?php echo yasuragi_asset('images/icons/icon-document.svg'); ?>" alt="" class="cta-section__icon">
          <span>資料ダウンロードはこちら</span>
        </a>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
