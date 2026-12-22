<?php
/**
 * Two sites, one theme.
 *
 * orvec.ai is the product site (Orvec Health). aicarecoordinator.com is a neutral guide site (the "feeder")
 * that teaches practices about AI care coordinators and links to Orvec Health. Both WordPress installs run
 * this same theme; which site we are is decided by the install's home URL, so nothing has to be configured.
 *
 * On the feeder:
 *  - pages come from aicc_feeder_pages() and content/feeder/{slug}.html instead of the product manifest,
 *  - header, footer and home page come from feeder/*.php,
 *  - any old product page, blog post or the blog index still in its database redirects (301) to the same
 *    path on orvec.ai, so old links and Search Console history carry over and nothing is duplicated,
 *  - there are no demo forms, prices or "book a demo" buttons; the one outbound call to action is a plain
 *    link to orvec.ai.
 */
if (!defined('ABSPATH')) exit;

define('AICC_PRODUCT_URL', 'https://orvec.ai');
define('AICC_FEEDER_URL', 'https://aicarecoordinator.com');

function aicc_is_feeder() {
    static $is = null;
    if ($is === null) {
        $host = strtolower((string) parse_url(home_url(), PHP_URL_HOST));
        $is = (bool) preg_match('/(^|\.)aicarecoordinator\.com$/', $host);
    }
    return $is;
}

/** Link to a page on the product site, e.g. aicc_product_url('apcm'). */
function aicc_product_url($slug = '') {
    $slug = trim($slug, '/');
    return AICC_PRODUCT_URL . '/' . ($slug === '' || $slug === 'home' ? '' : $slug . '/');
}

/** Link to a page on the feeder site. */
function aicc_feeder_url($slug = '') {
    $slug = trim($slug, '/');
    return AICC_FEEDER_URL . '/' . ($slug === '' || $slug === 'home' ? '' : $slug . '/');
}

/**
 * Feeder page manifest. Same fields as aicc_pages(). Bodies live in content/feeder/{slug}.html.
 * Add a guide: add an entry with 'guide' => true and write content/feeder/{slug}.html.
 */
function aicc_feeder_pages() {
    return [
        'home' => [
            'title' => 'Home',
            'seo_title' => 'AI Care Coordinator: What It Is and How Primary Care Practices Use One',
            'desc' => 'What an AI care coordinator does for a primary care practice, which Medicare programs it supports (APCM, CCM, TCM, RPM), what stays with your clinicians and how to evaluate one.',
            'order' => 0,
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy',
            'h1' => 'Privacy policy',
            'seo_title' => 'Privacy Policy | AI Care Coordinator',
            'desc' => 'How this website handles information.',
            'order' => 200, 'noindex' => true,
        ],
    ];
}

/** Home page FAQ on the feeder (also used for FAQPage schema). */
function aicc_feeder_faqs() {
    return [
        ['What is an AI care coordinator?', '<p>Software that does the routine patient contact a care coordinator does: calling patients, enrolling them in care programs with recorded consent, monthly check-ins, follow-up after discharge and documentation. It works under a practice\'s protocols and hands anything clinical to the practice\'s own staff.</p>'],
        ['Does an AI care coordinator replace nurses or care managers?', '<p>No. It takes on the repetitive outreach that most practices can\'t staff, so nurses and care managers spend their time on the patients who need clinical judgment. Clinical decisions, medication changes and escalations stay with the practice\'s clinicians.</p>'],
        ['Which Medicare programs can it support?', '<p>Mostly Advanced Primary Care Management (APCM, codes G0556, G0557 and G0558), Transitional Care Management (TCM), Remote Patient Monitoring (RPM) follow-up and referral follow-up. For Chronic Care Management (CCM), software time doesn\'t count toward the clinical staff minutes CCM pays for.</p>'],
        ['Can a practice bill APCM when an AI makes the calls?', '<p>APCM is billed by the practitioner responsible for the patient\'s primary care. CMS lets clinical staff and auxiliary personnel provide APCM services under general supervision, and APCM is not time-based, so there are no minutes to count. The practitioner stays responsible and bills. A compliance advisor should review the setup.</p>'],
        ['Is an AI care coordinator HIPAA compliant?', '<p>It has to be. Before any patient data is shared, the vendor should sign a Business Associate Agreement (BAA), and you should ask for its security audit reports, such as SOC 2 Type II.</p>'],
    ];
}

/** Old URLs on the feeder go to the same path on orvec.ai. */
add_action('template_redirect', function () {
    if (!aicc_is_feeder() || is_admin() || is_preview()) return;
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $to = null;
    if (is_home()) {
        $to = AICC_PRODUCT_URL . '/blog/';
    } elseif (is_singular('post')) {
        $to = AICC_PRODUCT_URL . $path;
    } elseif (is_singular('page') && !is_front_page()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        if (!array_key_exists($slug, aicc_feeder_pages())) $to = AICC_PRODUCT_URL . $path;
    } elseif (is_category() || is_author() || is_date()) {
        $to = AICC_PRODUCT_URL . '/blog/';
    }
    if ($to) {
        wp_redirect($to, 301, 'AI Care Coordinator');
        exit;
    }
}, 1);

/** Feeder sitemap: only feeder pages (old product pages and posts redirect, so they stay out). */
add_filter('wp_sitemaps_post_types', function ($types) {
    if (aicc_is_feeder()) unset($types['post']);
    return $types;
});
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return (aicc_is_feeder() && $name === 'taxonomies') ? false : $provider;
}, 20, 2);
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
    if (aicc_is_feeder() && $type === 'page') {
        $slugs = array_keys(array_filter(aicc_feeder_pages(), function ($p) { return empty($p['noindex']); }));
        $args['post_name__in'] = array_values($slugs);
    }
    return $args;
}, 20, 2);

/** Quiet green accent on the feeder so it doesn't look like the product site. */
add_filter('body_class', function ($c) { if (aicc_is_feeder()) $c[] = 'site-feeder'; return $c; });

/** Feeder logo mark (small green rounded square with a plus). */
function aicc_feeder_mark() {
    return '<svg aria-hidden="true" viewBox="0 0 64 64" width="28" height="28"><rect x="4" y="4" width="56" height="56" rx="16" fill="#0E7C6B"/><path d="M32 19v26M19 32h26" stroke="#fff" stroke-width="6" stroke-linecap="round"/></svg>';
}

/**
 * Let WordPress auto-update this theme on both sites when Git Updater sees a new version on GitHub,
 * so a push reaches orvec.ai and aicarecoordinator.com even when nobody calls a deploy webhook.
 */
add_filter('auto_update_theme', function ($update, $item) {
    return (isset($item->theme) && $item->theme === 'ai-care') ? true : $update;
}, 10, 2);
