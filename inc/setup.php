<?php
/**
 * One-time and versioned content install. Pages are created from /content/*.html.
 * A page is only overwritten on later theme versions if nobody edited it since the last install.
 */
if (!defined('ABSPATH')) exit;

function aicc_install() {
    $dir = get_template_directory() . (aicc_is_feeder() ? '/content/feeder/' : '/content/');
    $ids = [];
    foreach (aicc_pages() as $slug => $p) {
        $file = $dir . $slug . '.html';
        $content = file_exists($file) ? file_get_contents($file) : '';
        $existing = get_page_by_path($slug === 'home' ? 'home' : $slug);
        // A page that moved (e.g. /patient-scheduling/ to /solutions/patient-scheduling/): re-home the old page so
        // its edits and ID are kept. aicc_moved_redirects() sends the old URL to the new one.
        if (!$existing && !empty($p['moved_from']) && !empty($ids[$p['parent'] ?? ''])) {
            $old = get_page_by_path($p['moved_from']);
            if ($old && (int) $old->post_parent === 0) {
                wp_update_post(['ID' => $old->ID, 'post_parent' => $ids[$p['parent']], 'post_name' => basename($slug)]);
                $existing = get_post($old->ID);
            }
        }
        if ($existing) {
            $id = $existing->ID;
            $last = get_post_meta($id, '_aicc_hash', true);
            $now = md5($existing->post_content);
            if (!$last && $existing->post_status !== 'publish') {
                wp_update_post(['ID' => $id, 'post_content' => $content, 'post_title' => $p['title'], 'post_status' => 'publish']);
                update_post_meta($id, '_aicc_hash', md5($content));
            } elseif ($last && $last === $now && md5($content) !== $now) {
                wp_update_post(['ID' => $id, 'post_content' => $content, 'post_title' => $p['title']]);
                update_post_meta($id, '_aicc_hash', md5($content));
            }
        } else {
            // Nested pages ('news/{slug}') go under their parent, which the manifest lists first.
            $parent = !empty($p['parent']) ? ($ids[$p['parent']] ?? 0) : 0;
            if (!empty($p['parent']) && !$parent) continue;
            $args = [
                'post_type' => 'page', 'post_status' => 'publish', 'post_name' => basename($slug), 'post_parent' => $parent,
                'post_title' => $p['title'], 'post_content' => $content, 'menu_order' => $p['order'] ?? 0,
                'comment_status' => 'closed', 'ping_status' => 'closed',
            ];
            if (!empty($p['date'])) {
                $d = $p['date'] . (strlen($p['date']) === 10 ? ' 09:00:00' : '');
                if (strtotime($d) > current_time('timestamp')) $d = current_time('mysql');
                $args['post_date'] = $d; $args['post_date_gmt'] = get_gmt_from_date($d);
            }
            $id = wp_insert_post($args);
            update_post_meta($id, '_aicc_hash', md5($content));
        }
        if (!$id || is_wp_error($id)) continue;
        $ids[$slug] = $id;
        foreach (['seo_title' => 'aicc_title', 'desc' => 'aicc_desc', 'h1' => 'aicc_h1', 'label' => 'aicc_label', 'answer' => 'aicc_answer'] as $k => $meta) {
            if (empty($p[$k])) continue;
            $cur = get_post_meta($id, $meta, true); $src = get_post_meta($id, '_src_' . $meta, true);
            // Update when empty, or when the stored value still matches what the theme last installed (not hand-edited).
            if (!$cur || $src === $cur || ($src === '' && $cur !== $p[$k])) {
                update_post_meta($id, $meta, $p[$k]); update_post_meta($id, '_src_' . $meta, $p[$k]);
            }
        }
        if (!empty($p['noindex'])) update_post_meta($id, 'aicc_noindex', 1);
    }

    if (!empty($ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['home']);
    }
    // On the feeder /blog/ is a plain page (its own articles), never the WordPress posts index.
    if (aicc_is_feeder()) update_option('page_for_posts', 0);
    elseif (!empty($ids['blog'])) update_option('page_for_posts', $ids['blog']);
    if (!aicc_is_feeder()) aicc_install_posts();
    if (!empty($ids['privacy-policy'])) update_option('wp_page_for_privacy_policy', $ids['privacy-policy']);

    update_option('blogname', AICC_NAME);
    update_option('blogdescription', aicc_is_feeder() ? 'Guides to AI care coordinators for primary care practices' : 'The AI care coordinator operating system for primary care practices');
    if (!get_option('aicc_installed_ver')) {
        update_option('permalink_structure', '/%postname%/');
        update_option('default_comment_status', 'closed');
        update_option('default_ping_status', 'closed');
        update_option('blog_public', 1);
        update_option('timezone_string', 'America/New_York');
        // Remove WordPress starter content.
        $hello = get_page_by_path('hello-world', OBJECT, 'post');
        if ($hello) wp_trash_post($hello->ID);
        $sample = get_page_by_path('sample-page');
        if ($sample) wp_trash_post($sample->ID);
        $cat = get_category(1);
        if ($cat && $cat->slug === 'uncategorized') wp_update_term(1, 'category', ['name' => 'Guides', 'slug' => 'guide']);
    }
    flush_rewrite_rules();
    update_option('aicc_installed_ver', AICC_VER);
}

/** Blog posts from inc/posts.php and content/blog/{slug}.html, same no-overwrite-if-edited rule as pages. */
function aicc_install_posts() {
    $cat = get_category(1);
    if ($cat && in_array($cat->slug, ['uncategorized', 'guide'], true)) wp_update_term(1, 'category', ['name' => 'Blog', 'slug' => 'blog']);
    update_option('default_category', 1);
    if (!function_exists('aicc_posts')) return;
    $dir = get_template_directory() . '/content/blog/';
    foreach (aicc_posts() as $slug => $p) {
        $file = $dir . $slug . '.html';
        if (!file_exists($file)) continue;
        $content = file_get_contents($file);
        $existing = get_page_by_path($slug, OBJECT, 'post');
        if ($existing) {
            $id = $existing->ID;
            if ($existing->post_status === 'future') {
                // Never leave a blog post scheduled: publish it now.
                $now = current_time('mysql');
                wp_update_post(['ID' => $id, 'post_status' => 'publish', 'post_date' => $now, 'post_date_gmt' => get_gmt_from_date($now)]);
            }
            $last = get_post_meta($id, '_aicc_hash', true);
            if ($last && $last === md5($existing->post_content) && md5($content) !== $last) {
                wp_update_post(['ID' => $id, 'post_content' => $content, 'post_title' => $p['title']]);
                update_post_meta($id, '_aicc_hash', md5($content));
            }
        } else {
            $date = $p['date'] ?? current_time('mysql');
            if (strtotime($date) > current_time('timestamp')) $date = current_time('mysql');
            $id = wp_insert_post([
                'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p['title'],
                'post_content' => $content, 'post_date' => $date, 'post_date_gmt' => get_gmt_from_date($date),
                'post_category' => [1], 'comment_status' => 'closed', 'ping_status' => 'closed',
            ]);
            if (!$id || is_wp_error($id)) continue;
            update_post_meta($id, '_aicc_hash', md5($content));
        }
        foreach (['seo_title' => 'aicc_title', 'desc' => 'aicc_desc', 'h1' => 'aicc_h1', 'label' => 'aicc_label', 'answer' => 'aicc_answer'] as $k => $meta) {
            if (empty($p[$k])) continue;
            $cur = get_post_meta($id, $meta, true); $src = get_post_meta($id, '_src_' . $meta, true);
            if (!$cur || $src === $cur) { update_post_meta($id, $meta, $p[$k]); update_post_meta($id, '_src_' . $meta, $p[$k]); }
        }
    }
}

/** Old URL path => new manifest key, for every page that moved. */
function aicc_moved_pages() {
    $out = [];
    foreach (aicc_pages() as $slug => $p) if (!empty($p['moved_from'])) $out[$p['moved_from']] = $slug;
    return $out;
}

// 301 the old top-level URLs (and anything under them) to their new home. Runs before WordPress guesses a page.
add_action('template_redirect', function () {
    if (aicc_is_feeder() || !is_404()) return;
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $moved = aicc_moved_pages();
    if (!isset($moved[$path])) return;
    $qs = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    wp_safe_redirect(home_url('/' . $moved[$path] . '/') . ($qs !== '' ? '?' . $qs : ''), 301);
    exit;
}, 1);

add_action('after_switch_theme', 'aicc_install');
add_action('wp_loaded', function () {
    if (get_option('aicc_installed_ver') !== AICC_VER) aicc_install();
});
