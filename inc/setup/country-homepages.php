<?php
if (!defined('ABSPATH')) { exit; }

/** TASNAFI country landing pages. Markets are content-localized only; WooCommerce pricing/currency remains controlled by the active currency setup. */
function tasnafi_country_defaults() {
    return array(
        'us'=>array('enabled'=>1,'name'=>'United States','code'=>'US','currency'=>'USD','shipping'=>'Shipping across the United States.','hero_eyebrow'=>'MADE FOR LITTLE MOMENTS IN THE USA','hero_description'=>'Thoughtful baby and kids essentials, delivered to your door across the United States.','primary_label'=>'Shop US collection','shipping_note'=>'US delivery information','favorites_category'=>'tasnafi-baby-kids','seo_title'=>'TASNAFI USA | Baby & Kids Essentials'),
        'uk'=>array('enabled'=>1,'name'=>'United Kingdom','code'=>'UK','currency'=>'GBP','shipping'=>'Thoughtful essentials delivered across the United Kingdom.','hero_eyebrow'=>'A LITTLE LOVE FOR LITTLE ONES IN THE UK','hero_description'=>'Discover thoughtful baby and kids essentials for everyday life, delivered across the United Kingdom.','primary_label'=>'Shop UK collection','shipping_note'=>'UK delivery information','favorites_category'=>'tasnafi-baby-kids','seo_title'=>'TASNAFI UK | Baby & Kids Essentials'),
        'ca'=>array('enabled'=>1,'name'=>'Canada','code'=>'CA','currency'=>'CAD','shipping'=>'Shipping to families across Canada.','hero_eyebrow'=>'LITTLE MOMENTS, BIG LOVE IN CANADA','hero_description'=>'Explore carefully selected baby and kids essentials, with delivery across Canada.','primary_label'=>'Shop Canada collection','shipping_note'=>'Canada delivery information','favorites_category'=>'tasnafi-baby-kids','seo_title'=>'TASNAFI Canada | Baby & Kids Essentials'),
        'au'=>array('enabled'=>1,'name'=>'Australia','code'=>'AU','currency'=>'AUD','shipping'=>'Thoughtful baby essentials delivered across Australia.','hero_eyebrow'=>'MADE FOR LITTLE MOMENTS IN AUSTRALIA','hero_description'=>'Find thoughtful baby and kids essentials for little lives and everyday adventures across Australia.','primary_label'=>'Shop Australia collection','shipping_note'=>'Australia delivery information','favorites_category'=>'tasnafi-baby-kids','seo_title'=>'TASNAFI Australia | Baby & Kids Essentials'),
    );
}
function tasnafi_country_options() {
    $saved=get_option('tasnafi_country_homepages',array());
    return wp_parse_args(is_array($saved)?$saved:array(),tasnafi_country_defaults());
}
function tasnafi_country_current() {
    $slug=get_query_var('tasnafi_country');
    return in_array($slug,array('us','uk','ca','au'),true)?$slug:'';
}

/**
 * Detect visitor market from IP using WooCommerce geolocation.
 * Only the four configured storefront markets are redirected; all other
 * countries continue to the global homepage. Detection is remembered in a
 * short-lived cookie so visitors are not repeatedly redirected.
 */
function tasnafi_country_detect_from_ip() {
    if (!class_exists('WC_Geolocation')) { return ''; }
    // $fallback = false: never route visitors by the web server's own IP when their country is unknown.
    $geo = WC_Geolocation::geolocate_ip('', (bool) apply_filters('tasnafi_country_geolocation_fallback', false), false);
    if (!is_array($geo) || empty($geo['country'])) { return ''; }
    $country = strtoupper(sanitize_text_field($geo['country']));
    $map = array('US'=>'us', 'GB'=>'uk', 'CA'=>'ca', 'AU'=>'au');
    return isset($map[$country]) ? $map[$country] : '';
}

/** Search-engine crawlers are never redirected by IP, so the global homepage stays indexable. */
function tasnafi_country_is_crawler() {
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';
    return $ua !== '' && (bool) preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|mediapartners/i', $ua);
}

function tasnafi_country_auto_redirect() {
    if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST) || (defined('DOING_CRON') && DOING_CRON)) { return; }
    if (is_user_logged_in() && current_user_can('manage_options')) { return; }
    if (tasnafi_country_is_crawler()) { return; }
    if (!isset($_SERVER['REQUEST_URI'])) { return; }
    $path = trim((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH), '/');
    // Auto-detect only on the global root homepage, never override an explicit market URL.
    if ($path !== '' || !is_front_page() || !empty($_COOKIE['tasnafi_market_checked'])) { return; }
    $market = tasnafi_country_detect_from_ip();
    $options = tasnafi_country_options();
    if (!$market || empty($options[$market]['enabled'])) {
        setcookie('tasnafi_market_checked', '1', time() + DAY_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true);
        return;
    }
    setcookie('tasnafi_market_checked', '1', time() + (30 * DAY_IN_SECONDS), COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true);
    wp_safe_redirect(home_url('/' . $market . '/'), 302, 'TASNAFI IP Market Detection');
    exit;
}
add_action('template_redirect', 'tasnafi_country_auto_redirect', 1);
function tasnafi_country_register_routes() {
    add_rewrite_tag('%tasnafi_country%','(us|uk|ca|au)');
    add_rewrite_rule('^(us|uk|ca|au)/?$','index.php?tasnafi_country=$matches[1]','top');
}
add_action('init','tasnafi_country_register_routes');
add_filter('query_vars',function($vars){$vars[]='tasnafi_country';return $vars;});

/** Ensure custom country routes receive the same homepage body class used by homepage-reference.css. */
function tasnafi_country_home_body_classes($classes) {
    if (tasnafi_country_current()) {
        if (!in_array('home', $classes, true)) { $classes[] = 'home'; }
        if (!in_array('tasnafi-country-home', $classes, true)) { $classes[] = 'tasnafi-country-home'; }
        $classes[] = 'tasnafi-market-' . sanitize_html_class(tasnafi_country_current());
    }
    return $classes;
}
add_filter('body_class', 'tasnafi_country_home_body_classes', 20);
add_filter('template_include',function($template){
    $country=tasnafi_country_current();
    if($country){$options=tasnafi_country_options();if(empty($options[$country]['enabled']))return get_404_template();return get_template_directory().'/front-page.php';}
    return $template;
},99);
add_action('after_switch_theme',function(){tasnafi_country_register_routes();flush_rewrite_rules();});
add_action('admin_menu',function(){add_theme_page('TASNAFI Country Homepages','Country Homepages','edit_theme_options','tasnafi-country-homepages','tasnafi_country_admin');});
add_action('admin_init',function(){register_setting('tasnafi_country_group','tasnafi_country_homepages','tasnafi_country_sanitize');});
function tasnafi_country_sanitize($input){
    $defaults=tasnafi_country_defaults();$out=array();
    foreach($defaults as $code=>$d){$r=is_array($input[$code]??null)?$input[$code]:array();$out[$code]=array(
      'enabled'=>empty($r['enabled'])?0:1,'name'=>sanitize_text_field($r['name']??$d['name']),'code'=>$d['code'],
      'currency'=>$d['currency'],'shipping'=>sanitize_textarea_field($r['shipping']??$d['shipping']),
      'hero_eyebrow'=>sanitize_text_field($r['hero_eyebrow']??$d['hero_eyebrow']),
      'hero_description'=>sanitize_textarea_field($r['hero_description']??$d['hero_description']),
      'primary_label'=>sanitize_text_field($r['primary_label']??$d['primary_label']),
      'shipping_note'=>sanitize_text_field($r['shipping_note']??$d['shipping_note']),
      'favorites_category'=>sanitize_title($r['favorites_category']??$d['favorites_category']),
      'seo_title'=>sanitize_text_field($r['seo_title']??$d['seo_title']),
    );}
    return $out;
}
function tasnafi_country_admin(){if(!current_user_can('edit_theme_options'))return;$o=tasnafi_country_options();$base='tasnafi_country_homepages';?>
<div class="wrap"><h1>TASNAFI Country Homepages</h1>
<p>Manage localized homepage content for the United States, United Kingdom, Canada and Australia. Each market uses the same approved homepage design with its own text and product category selection.</p>
<p><strong>Important:</strong> Currency codes are market labels only. Actual product prices and currency conversion remain controlled by WooCommerce and any active multi-currency plugin.</p>
<form method="post" action="options.php"><?php settings_fields('tasnafi_country_group'); ?>
<?php foreach(array('us'=>'United States ( /us/ )','uk'=>'United Kingdom ( /uk/ )','ca'=>'Canada ( /ca/ )','au'=>'Australia ( /au/ )') as $code=>$title):$r=$o[$code];?>
<div style="background:#fff;border:1px solid #dcdcde;padding:18px 22px;margin:22px 0;max-width:1000px"><h2><?php echo esc_html($title); ?></h2>
<table class="form-table"><tr><th>Enable homepage</th><td><label><input type="checkbox" name="<?php echo esc_attr($base); ?>[<?php echo esc_attr($code); ?>][enabled]" value="1" <?php checked($r['enabled']); ?>> Enable this market URL</label></td></tr>
<?php $fields=array('name'=>'Market display name','hero_eyebrow'=>'Hero eyebrow','hero_description'=>'Hero description','primary_label'=>'Primary button label','shipping'=>'Shipping message','shipping_note'=>'Shipping information label','favorites_category'=>'WooCommerce product category slug','seo_title'=>'SEO title');foreach($fields as $key=>$label):?><tr><th><label><?php echo esc_html($label); ?></label></th><td><?php if(in_array($key,array('hero_description','shipping'),true)):?><textarea class="large-text" rows="2" name="<?php echo esc_attr($base.'['.$code.']['.$key.']'); ?>"><?php echo esc_textarea($r[$key]); ?></textarea><?php else:?><input class="regular-text" name="<?php echo esc_attr($base.'['.$code.']['.$key.']'); ?>" value="<?php echo esc_attr($r[$key]); ?>"><?php endif;?></td></tr><?php endforeach;?>
<tr><th>Market / currency code</th><td><strong><?php echo esc_html($r['code'].' / '.$r['currency']); ?></strong> (fixed identifier)</td></tr></table>
<p><a href="<?php echo esc_url(home_url('/'.$code.'/')); ?>" target="_blank" rel="noopener">Preview <?php echo esc_html(strtoupper($code)); ?> homepage ↗</a></p></div><?php endforeach;?>
<?php submit_button('Save Country Homepage Settings'); ?></form></div><?php }
