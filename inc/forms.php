<?php
/**
 * Demo request form: stored as a private post type and emailed to the site admin.
 * Collects practice details only, never patient information.
 */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    register_post_type('aicc_lead', [
        'label' => 'Demo requests', 'public' => false, 'show_ui' => true, 'show_in_menu' => true,
        'menu_icon' => 'dashicons-email-alt', 'supports' => ['title', 'editor'], 'capability_type' => 'post',
        'show_in_rest' => false,
    ]);
});

function aicc_demo_form_html() {
    $sent = isset($_GET['sent']) ? sanitize_key($_GET['sent']) : '';
    ob_start();
    if ($sent === '1') {
        $pre = aicc_booking_prefill();
        echo '<div class="notice">Thanks, we got your request. Pick a time below and the demo is booked.</div>';
        echo '<div class="meetings-iframe-container" data-src="' . esc_url(add_query_arg(array_map('rawurlencode', array_merge(['embed' => 'true'], $pre)), AICC_BOOKING_URL)) . '"></div>';
        echo '<script src="https://static.hsappstatic.net/MeetingsEmbed/ex/MeetingsEmbedCode.js"></script>';
        echo '<p class="note">Can\'t find a time that works? Reply to our email and we\'ll fit you in.</p>';
        return ob_get_clean();
    }
    if ($sent === '0') echo '<div class="notice err">Something was missing. Please check the form and try again.</div>';
    ?>
    <form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="aicc_demo">
      <?php wp_nonce_field('aicc_demo', 'aicc_nonce'); ?>
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="two">
        <div><label for="f-name">Your name</label><input id="f-name" name="name" required autocomplete="name"></div>
        <div><label for="f-role">Role</label>
          <select id="f-role" name="role"><option>Physician / owner</option><option>Practice manager</option><option>Medical director</option><option>Care management lead</option><option>Billing / revenue cycle</option><option>Other</option></select></div>
      </div>
      <div class="two">
        <div><label for="f-email">Work email</label><input id="f-email" type="email" name="email" required autocomplete="email"></div>
        <div><label for="f-phone">Phone</label><input id="f-phone" type="tel" name="phone" autocomplete="tel"></div>
      </div>
      <div class="two">
        <div><label for="f-practice">Practice name</label><input id="f-practice" name="practice" required autocomplete="organization"></div>
        <div><label for="f-state">State</label><input id="f-state" name="state" autocomplete="address-level1"></div>
      </div>
      <div class="two">
        <div><label for="f-panel">Medicare patients</label>
          <select id="f-panel" name="panel"><option>Under 250</option><option>250 to 500</option><option>500 to 1,000</option><option>1,000 to 3,000</option><option>3,000+</option></select></div>
        <div><label for="f-program">Most interested in</label>
          <select id="f-program" name="program"><option>APCM</option><option>CCM</option><option>TCM</option><option>RPM</option><option>Referral follow-up</option><option>Not sure yet</option></select></div>
      </div>
      <div><label for="f-ehr">EHR</label><input id="f-ehr" name="ehr" placeholder="e.g. athenahealth, eClinicalWorks, Epic"></div>
      <button class="btn btn-primary" type="submit">Request a demo <?php echo aicc_icon('arrow'); ?></button>
      <p class="note">Please don't include any patient information in this form.</p>
    </form>
    <?php
    return ob_get_clean();
}

function aicc_handle_demo() {
    $back = wp_get_referer() ?: aicc_url('book-a-demo');
    $back = remove_query_arg('sent', $back);
    if (!isset($_POST['aicc_nonce']) || !wp_verify_nonce($_POST['aicc_nonce'], 'aicc_demo') || !empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('sent', '0', $back)); exit;
    }
    $f = [];
    foreach (['name', 'role', 'email', 'phone', 'practice', 'state', 'panel', 'program', 'ehr'] as $k) {
        $f[$k] = isset($_POST[$k]) ? sanitize_text_field(wp_unslash($_POST[$k])) : '';
    }
    $f['email'] = sanitize_email($f['email']);
    if (!$f['name'] || !is_email($f['email']) || !$f['practice']) {
        wp_safe_redirect(add_query_arg('sent', '0', $back)); exit;
    }
    $body = '';
    foreach ($f as $k => $v) $body .= ucfirst($k) . ': ' . $v . "\n";
    $body .= 'Page: ' . esc_url_raw($back) . "\n";
    wp_insert_post(['post_type' => 'aicc_lead', 'post_status' => 'private', 'post_title' => $f['practice'] . ' — ' . $f['name'], 'post_content' => $body]);
    wp_mail(get_option('admin_email'), 'New demo request: ' . $f['practice'], $body, ['Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>', 'Bcc: gary.g@orvec.ai']);
    aicc_hubspot_submit($f, $back);
    $token = strtolower(wp_generate_password(20, false));
    set_transient('aicc_bk_' . $token, $f, HOUR_IN_SECONDS);
    // Drop the page's own query (utm_* is already in the CRM): the host cache serves utm_ URLs from cache.
    $clean = strtok($back, '?#');
    wp_safe_redirect(add_query_arg(['sent' => '1', 'bk' => $token], $clean) . '#demo'); exit;
}
/**
 * Demo requests also go to the CRM (form submission API, server side, no tracking code on the page),
 * where a workflow makes the deal. After the form, the visitor books straight into the demo calendar.
 */
const AICC_HS_PORTAL = '246976291';
const AICC_HS_DEMO_FORM = '9d8e9ffa-8774-40ae-9708-8eef8bf59a6e';
const AICC_BOOKING_URL = 'https://meetings-na2.hubspot.com/chaim-heber/orvec-health-demo';

function aicc_split_name($name) {
    $parts = preg_split('/\s+/', trim($name), 2);
    return [$parts[0] ?? '', $parts[1] ?? ''];
}

/** First-touch UTM values: from the aicc_utm cookie (set by site.js) or the form page URL. */
function aicc_utm_values($back) {
    $out = [];
    $src = [];
    if (!empty($_COOKIE['aicc_utm'])) parse_str(wp_unslash($_COOKIE['aicc_utm']), $src);
    $q = wp_parse_url($back, PHP_URL_QUERY);
    $page = [];
    if ($q) parse_str($q, $page);
    foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'] as $k) {
        $v = $src[$k] ?? ($page[$k] ?? '');
        if ($v !== '') $out[$k] = sanitize_text_field($v);
    }
    return $out;
}

function aicc_hubspot_submit($f, $back) {
    if (!AICC_HS_DEMO_FORM || aicc_is_feeder()) return;
    [$first, $last] = aicc_split_name($f['name']);
    $details = "Role: {$f['role']}\nMedicare patients: {$f['panel']}\nMost interested in: {$f['program']}\nEHR: {$f['ehr']}\nSite: " . wp_parse_url(home_url(), PHP_URL_HOST);
    $vals = ['firstname' => $first, 'lastname' => $last, 'email' => $f['email'], 'phone' => $f['phone'], 'company' => $f['practice'],
             'jobtitle' => $f['role'], 'state' => $f['state'], 'message' => $details] + aicc_utm_values($back);
    $fields = [];
    foreach ($vals as $k => $v) if ($v !== '') $fields[] = ['objectTypeId' => '0-1', 'name' => $k, 'value' => $v];
    $ctx = ['pageUri' => esc_url_raw($back), 'pageName' => 'Book a demo'];
    if (!empty($_COOKIE['hubspotutk'])) $ctx['hutk'] = sanitize_text_field(wp_unslash($_COOKIE['hubspotutk']));
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? ($_SERVER['REMOTE_ADDR'] ?? '');
    if (filter_var($ip, FILTER_VALIDATE_IP)) $ctx['ipAddress'] = $ip;
    $res = wp_remote_post('https://api.hsforms.com/submissions/v3/integration/submit/' . AICC_HS_PORTAL . '/' . AICC_HS_DEMO_FORM, [
        'timeout' => 8, 'headers' => ['Content-Type' => 'application/json'],
        'body' => wp_json_encode(['fields' => $fields, 'context' => $ctx]),
    ]);
    $code = is_wp_error($res) ? $res->get_error_message() : wp_remote_retrieve_response_code($res);
    if ($code !== 200) {
        wp_mail('gary.g@orvec.ai', 'Demo request did not reach the CRM: ' . $f['practice'], 'Response: ' . $code . "\n" . (is_wp_error($res) ? '' : wp_remote_retrieve_body($res)));
    }
}

/** Name, email and practice for the booking calendar, from the short-lived token in ?bk=. */
function aicc_booking_prefill() {
    $t = isset($_GET['bk']) ? sanitize_key($_GET['bk']) : '';
    $f = $t ? get_transient('aicc_bk_' . $t) : false;
    if (!$f) return [];
    [$first, $last] = aicc_split_name($f['name']);
    return array_filter(['firstName' => $first, 'lastName' => $last, 'email' => $f['email'], 'company' => $f['practice']]);
}

add_action('admin_post_nopriv_aicc_demo', 'aicc_handle_demo');
add_action('admin_post_aicc_demo', 'aicc_handle_demo');

/**
 * Giveaway form (free Claude skill packs): name, work email, practice, role.
 * Stored as a private Demo request post titled "Giveaway: ..." and emailed to the site admin,
 * then the page shows the download link. Packs live in assets/downloads/{pack}.zip.
 */
function aicc_giveaway_form_html($pack) {
    $pack = sanitize_file_name($pack);
    $file = get_template_directory() . '/assets/downloads/' . $pack . '.zip';
    if (!$pack || !file_exists($file)) return '';
    $got = isset($_GET['got']) ? sanitize_key($_GET['got']) : '';
    ob_start();
    if ($got === '1') {
        $url = get_template_directory_uri() . '/assets/downloads/' . $pack . '.zip';
        echo '<div class="notice">Thanks. Your skill pack is ready.</div>';
        echo '<p><a class="btn btn-primary" href="' . esc_url($url) . '" download>Download the skill pack (.zip) ' . aicc_icon('arrow') . '</a></p>';
        return ob_get_clean();
    }
    if ($got === '0') echo '<div class="notice err">Something was missing. Please check the form and try again.</div>';
    ?>
    <form class="form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="aicc_giveaway">
      <input type="hidden" name="pack" value="<?php echo esc_attr($pack); ?>">
      <?php wp_nonce_field('aicc_giveaway', 'aicc_nonce'); ?>
      <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="two">
        <div><label for="g-name">Your name</label><input id="g-name" name="name" required autocomplete="name"></div>
        <div><label for="g-email">Work email</label><input id="g-email" type="email" name="email" required autocomplete="email"></div>
      </div>
      <div class="two">
        <div><label for="g-practice">Practice name</label><input id="g-practice" name="practice" required autocomplete="organization"></div>
        <div><label for="g-role">Role</label>
          <select id="g-role" name="role"><option>Physician / owner</option><option>Practice manager</option><option>Medical director</option><option>Care management lead</option><option>Billing / revenue cycle</option><option>Other</option></select></div>
      </div>
      <button class="btn btn-primary" type="submit">Get the free skill pack <?php echo aicc_icon('arrow'); ?></button>
      <p class="note">Please don't include any patient information in this form.</p>
    </form>
    <?php
    return ob_get_clean();
}

function aicc_handle_giveaway() {
    $back = remove_query_arg('got', wp_get_referer() ?: home_url('/'));
    if (!isset($_POST['aicc_nonce']) || !wp_verify_nonce($_POST['aicc_nonce'], 'aicc_giveaway') || !empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('got', '0', $back)); exit;
    }
    $f = [];
    foreach (['name', 'email', 'practice', 'role', 'pack'] as $k) {
        $f[$k] = isset($_POST[$k]) ? sanitize_text_field(wp_unslash($_POST[$k])) : '';
    }
    $f['email'] = sanitize_email($f['email']);
    if (!$f['name'] || !is_email($f['email']) || !$f['practice']) {
        wp_safe_redirect(add_query_arg('got', '0', $back)); exit;
    }
    $body = '';
    foreach ($f as $k => $v) $body .= ucfirst($k) . ': ' . $v . "\n";
    $body .= 'Page: ' . esc_url_raw($back) . "\n";
    wp_insert_post(['post_type' => 'aicc_lead', 'post_status' => 'private', 'post_title' => 'Giveaway: ' . $f['pack'] . ' — ' . $f['practice'] . ' — ' . $f['name'], 'post_content' => $body]);
    wp_mail(get_option('admin_email'), 'New giveaway download: ' . $f['practice'], $body, ['Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>', 'Bcc: gary.g@orvec.ai']);
    wp_safe_redirect(add_query_arg('got', '1', $back) . '#get'); exit;
}
add_action('admin_post_nopriv_aicc_giveaway', 'aicc_handle_giveaway');
add_action('admin_post_aicc_giveaway', 'aicc_handle_giveaway');
