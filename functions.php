<?php
/**
 * Yasuragi no Sato Theme Functions
 */

// テーマサポート
function yasuragi_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // ナビゲーションメニュー
    register_nav_menus(array(
        'primary'   => 'メインメニュー',
        'footer'    => 'フッターメニュー',
        'sp-menu'   => 'SPメニュー',
    ));
}
add_action('after_setup_theme', 'yasuragi_setup');

// Google Fonts設定（ページ別）
function yasuragi_get_google_fonts() {
    $slug = yasuragi_get_page_slug();
    $base_fonts = 'Inter:wght@400;700&family=Italiana&family=Shippori+Mincho+B1:wght@400;500;600';

    // ページ別の追加フォント
    $extra = '';
    switch ($slug) {
        case 'front-page':
        case 'facility':
        case 'honkan':
        case 'kogenkan':
        case 'yojyokan':
            $extra = '&family=Abhaya+Libre:wght@400&family=Zen+Old+Mincho:wght@400;700';
            break;
        case 'plans':
            $extra = '&family=Abhaya+Libre:wght@400;500;600&family=Noto+Sans+JP:wght@400;500;700&family=Zen+Old+Mincho:wght@400;500;600;700';
            break;
        case 'column':
        case 'repeater':
            $extra = '&family=Noto+Sans+JP:wght@400;500;600';
            break;
        case 'voice-comment':
            $extra = ';700&family=Zen+Old+Mincho';
            break;
        default:
            break;
    }

    // Shippori Minchoに;700を追加するページ
    if (in_array($slug, array('blog', 'repeater', 'voice-comment'))) {
        $base_fonts = 'Inter:wght@400;700&family=Italiana&family=Shippori+Mincho+B1:wght@400;500;600;700';
    }

    return 'https://fonts.googleapis.com/css2?family=' . $base_fonts . $extra . '&display=swap';
}

// 現在のページスラッグを取得
function yasuragi_get_page_slug() {
    if (is_front_page()) return 'front-page';
    if (is_home() || is_category() || is_tag() || is_single()) return 'blog';
    if (is_page()) {
        $slug = get_post_field('post_name', get_the_ID());
        return $slug;
    }
    if (is_search()) return 'search';
    if (is_404()) return '404';
    return '';
}

// CSS/JS読み込み
function yasuragi_enqueue_assets() {
    $theme_uri = get_template_directory_uri();
    $slug = yasuragi_get_page_slug();

    // Google Fonts
    wp_enqueue_style('google-fonts', yasuragi_get_google_fonts(), array(), null);

    // 共通CSS
    wp_enqueue_style('yasuragi-common', $theme_uri . '/css/common.css', array(), '1.0');

    // ページ別CSS
    $page_css_map = array(
        'front-page'    => 'top.css',
        'about'         => 'about.css',
        'blog'          => 'blog.css',
        'column'        => 'column.css',
        'facility'      => 'facility.css',
        'faq'           => 'faq.css',
        'firsttime'     => 'firsttime.css',
        'honkan'        => 'honkan.css',
        'kogenkan'      => 'kogenkan.css',
        'news'          => 'news.css',
        'plans'         => 'plans.css',
        'program'       => 'program.css',
        'repeater'      => 'repeater.css',
        'schedule'      => 'schedule.css',
        'voice'         => 'voice.css',
        'voice-comment' => 'voice-comment.css',
        'voice-journal' => 'voice-journal.css',
        'voice-video'   => 'voice-video.css',
        'yojyokan'      => 'yojyokan.css',
    );

    // ブログ記事詳細ページ
    if (is_single()) {
        wp_enqueue_style('yasuragi-blog', $theme_uri . '/css/blog.css', array(), '1.0');
        wp_enqueue_style('yasuragi-article', $theme_uri . '/css/article.css', array(), '1.0');
    } elseif (is_category() || is_tag()) {
        wp_enqueue_style('yasuragi-blog', $theme_uri . '/css/blog.css', array(), '1.0');
    } elseif (isset($page_css_map[$slug])) {
        wp_enqueue_style('yasuragi-page', $theme_uri . '/css/' . $page_css_map[$slug], array(), '1.0');
    }

    // 共通JS
    wp_enqueue_script('yasuragi-main', $theme_uri . '/js/main.js', array(), '1.0', true);

    // ページ別JS
    if ($slug === 'facility') {
        wp_enqueue_script('yasuragi-facility', $theme_uri . '/js/facility.js', array(), '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'yasuragi_enqueue_assets');

// カスタム投稿タイプ（お客様の声）- 必要になったら有効化
// function yasuragi_register_post_types() {
//     register_post_type('voice', array(
//         'labels' => array(
//             'name'          => 'お客様の声',
//             'singular_name' => 'お客様の声',
//         ),
//         'public'        => true,
//         'has_archive'   => false,
//         'menu_icon'     => 'dashicons-format-quote',
//         'supports'      => array('title', 'editor', 'thumbnail', 'excerpt'),
//         'rewrite'       => array('slug' => 'voice-post'),
//     ));
// }
// add_action('init', 'yasuragi_register_post_types');

// ウィジェット
function yasuragi_widgets_init() {
    register_sidebar(array(
        'name'          => 'サイドバー',
        'id'            => 'sidebar-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'yasuragi_widgets_init');

// 抜粋文字数
function yasuragi_excerpt_length($length) {
    return 80;
}
add_filter('excerpt_length', 'yasuragi_excerpt_length');

// 抜粋の末尾
function yasuragi_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'yasuragi_excerpt_more');

// テーマURIヘルパー
function yasuragi_asset($path) {
    return get_template_directory_uri() . '/' . ltrim($path, '/');
}

// テーマ有効化時に固定ページを自動作成
function yasuragi_create_pages() {
    $pages = array(
        'about'         => 'やすらぎの里について',
        'firsttime'     => 'はじめての方へ',
        'repeater'      => 'リピーターの方へ',
        'plans'         => 'プラン紹介',
        'program'       => 'プログラム一覧',
        'schedule'      => '一日の過ごし方',
        'facility'      => '施設紹介',
        'honkan'        => '本館',
        'yojyokan'      => '養生館',
        'kogenkan'      => '高原館',
        'faq'           => 'よくある質問',
        'column'        => 'コラム',
        'blog'          => 'ブログ',
        'news'          => 'お知らせ',
        'voice'         => 'お客様の声',
        'voice-comment' => 'お客様の声 - コメント',
        'voice-journal' => 'お客様の声 - 体験記',
        'voice-video'   => 'お客様の声 - 動画',
    );

    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ));
        }
    }
}
add_action('after_switch_theme', 'yasuragi_create_pages');

// インポート画像のURL修正（パス不一致・リサイズ版不在を自動修正）
function yasuragi_fix_image_urls($content) {
    $upload_dir = wp_upload_dir();
    $baseurl = $upload_dir['baseurl'];
    $basedir = $upload_dir['basedir'];

    return preg_replace_callback(
        '#(https?://[^\s"\']+/wp-content/uploads/)([^\s"\']+)\.(jpg|jpeg|png|gif|webp)#i',
        function ($matches) use ($basedir, $baseurl) {
            $uploads_path = $matches[1];
            $filename = $matches[2];
            $ext = $matches[3];
            $full_url = $matches[0];

            // URLからローカルパスに変換
            $local_path = str_replace($baseurl, $basedir, $uploads_path) . $filename . '.' . $ext;

            // そのまま存在すればOK
            if (file_exists($local_path)) {
                return $full_url;
            }

            // リサイズ版を除去してみる（-700x649 等）
            $filename_no_size = preg_replace('/-\d+x\d+$/', '', $filename);
            $local_path_no_size = str_replace($baseurl, $basedir, $uploads_path) . $filename_no_size . '.' . $ext;
            if (file_exists($local_path_no_size)) {
                return $uploads_path . $filename_no_size . '.' . $ext;
            }

            // uploadsサブフォルダ内を検索
            $search_name = basename($filename_no_size) . '.' . $ext;
            $found = glob($basedir . '/*/*/' . $search_name);
            if ($found && count($found) > 0) {
                return str_replace($basedir, $baseurl, $found[0]);
            }

            return $full_url;
        },
        $content
    );
}
add_filter('the_content', 'yasuragi_fix_image_urls');
