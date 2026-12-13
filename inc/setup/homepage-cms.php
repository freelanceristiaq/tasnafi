<?php
if (!defined('ABSPATH')) { exit; }

/**
 * TASNAFI Homepage CMS
 * WordPress-native settings; no page builder or external service required.
 */
function tasnafi_cms_defaults() {
    return array(
        'hero_eyebrow'=>'A LITTLE LOVE FOR EVERY LITTLE ONE.',
        'hero_title_one'=>'Little moments.',
        'hero_title_two'=>'Big',
        'hero_love'=>'love.',
        'hero_description'=>'Discover thoughtful essentials for the little people who mean everything.',
        'hero_primary_label'=>'Shop the collection',
        'hero_primary_url'=>'',
        'hero_secondary_label'=>'Watch our story',
        'hero_secondary_url'=>'/our-story/',
        'hero_image_id'=>0,
        'hero_alt'=>'TASNAFI baby and kids collection',
        'hero_benefits'=>array(
            array('title'=>'Thoughtful finds','copy'=>'Selected with care'),
            array('title'=>'Little details','copy'=>'Made for everyday life'),
            array('title'=>'Worldwide shipping','copy'=>'USA, UK, Canada, Australia'),
        ),
        'ticker'=>"Tracked delivery worldwide\nThoughtfully selected\nMade for little moments\nEasy help when you need it\nSecure checkout",
        'story_eyebrow'=>'THE TASNAFI WAY',
        'story_title'=>'For the little things that mean everything.',
        'story_text'=>'From first cuddles to everyday adventures, thoughtful pieces for every little milestone.',
        'category_heading'=>'Shop by category',
        'category_link_label'=>'View all categories',
        'categories'=>array(
            array('slug'=>'newborn-essentials','title'=>'Newborn essentials','copy'=>'Soft starts for the first days.','image'=>0,'url'=>'','tone'=>'peach'),
            array('slug'=>'baby-clothing','title'=>'Baby clothing','copy'=>'Cozy pieces for every day.','image'=>0,'url'=>'','tone'=>'blue'),
            array('slug'=>'toys-play','title'=>'Toys & play','copy'=>'Little hands, big curiosity.','image'=>0,'url'=>'','tone'=>'butter'),
            array('slug'=>'nursery-bedding','title'=>'Nursery & more','copy'=>'Calm corners for sleepy moments.','image'=>0,'url'=>'','tone'=>'sage'),
        ),
        'promise_eyebrow'=>'THE TASNAFI PROMISE',
        'promise_title'=>'A thoughtful start for every little one.',
        'promise_text'=>'Practical, thoughtfully designed essentials for every stage of early childhood.',
        'promise_button'=>'Learn more',
        'promise_url'=>'/our-story/',
        'favorites_eyebrow'=>'A FEW THINGS TO LOVE',
        'favorites_title'=>'Little favorites',
        'favorites_link'=>'Shop all products',
        'favorites_category'=>'tasnafi-baby-kids',
        'favorites_limit'=>8,
        'steps_eyebrow'=>'SHOP WITH CONFIDENCE',
        'steps_title'=>"From our door\nto yours.",
        'steps'=>array(
            array('title'=>'Choose with care','copy'=>'Find thoughtful pieces made for little lives and everyday moments.'),
            array('title'=>'We prepare your order','copy'=>'We carefully prepare your selected essentials for their journey.'),
            array('title'=>'Track to your door','copy'=>'Follow your delivery with the tracking details provided for your order.'),
            array('title'=>'Here to help','copy'=>'Need a hand? Get in touch with our team and we’ll be happy to help.'),
        ),
        'marquee'=>'Little Moments, Endless Love',
        'marquee_text'=>'Thoughtfully chosen essentials for the little moments and big memories.',
        'marquee_button'=>'Our story',
        'marquee_url'=>'/our-story/',
        'reviews_eyebrow'=>'LOVED BY PARENTS',
        'reviews_title'=>'Little words, big smiles.',
        'reviews_limit'=>3,
        'social_eyebrow'=>'LITTLE MOMENTS, SHARED',
        'social_title'=>'Follow along.',
        'social_handle'=>'@YOURHANDLE',
        'social_url'=>'',
        'social_cta_label'=>'Follow us on Instagram',
        'social_cta_url'=>'',
        'social_items'=>array(),
        'social_networks'=>array(
            'facebook'=>array('enabled'=>0,'url'=>''),
            'instagram'=>array('enabled'=>0,'url'=>''),
            'tiktok'=>array('enabled'=>0,'url'=>''),
            'youtube'=>array('enabled'=>0,'url'=>''),
            'pinterest'=>array('enabled'=>0,'url'=>''),
            'x'=>array('enabled'=>0,'url'=>''),
            'linkedin'=>array('enabled'=>0,'url'=>''),
            'snapchat'=>array('enabled'=>0,'url'=>''),
            'whatsapp'=>array('enabled'=>0,'url'=>''),
            'telegram'=>array('enabled'=>0,'url'=>''),
        ),
        'social_images'=>array(),
        'newsletter_eyebrow'=>'A LITTLE NOTE FROM US',
        'newsletter_title'=>"Good things for\nlittle people.",
        'newsletter_text'=>'Stay close for new arrivals, thoughtful finds and special offers.',
        'newsletter_button'=>'Stay in touch',
        'newsletter_url'=>'#tasnafi-footer-newsletter',
        'header_shop_label'=>'Shop now',
        'footer_tagline'=>'Little Moments, Endless Love.',
        'footer_description'=>'Thoughtfully chosen essentials for the little moments and big memories.',
        'footer_payment_methods'=>array('gpay','paypal','visa','mastercard','amex'),
    );
}

/** Resolve an editable CMS URL, supporting internal paths, anchors and full external URLs. */
function tasnafi_cms_url($url, $fallback = '') {
    $url = trim((string) $url);
    if ($url === '') return $fallback;
    if (strpos($url, '#') === 0) return $url;
    if (wp_parse_url($url, PHP_URL_SCHEME)) return esc_url($url);
    return esc_url(home_url('/' . ltrim($url, '/')));
}


/** Render a small, accessible inline social brand mark. */
function tasnafi_social_icon_svg($platform) {
    $marks=array(
        'facebook'=>'<text x="12" y="20" text-anchor="middle" font-size="21" font-weight="700" fill="currentColor">f</text>',
        'instagram'=>'<rect x="4" y="4" width="16" height="16" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.8" r="1.2" fill="currentColor"/>',
        'tiktok'=>'<path d="M14 3v11.2a4.2 4.2 0 1 1-3-4V7.1c-3.6-.4-6.5 2.4-6.5 6a6.2 6.2 0 1 0 12.4 0V8.3c1.2 1 2.7 1.6 4.1 1.7V6.5C17.9 6.2 15.1 5 14 3Z" fill="currentColor"/>',
        'youtube'=>'<rect x="2.5" y="5" width="19" height="14" rx="4" fill="currentColor"/><path d="m10 9 5.5 3-5.5 3V9Z" fill="#fff"/>',
        'pinterest'=>'<text x="12" y="20" text-anchor="middle" font-size="20" font-weight="700" fill="currentColor">P</text>',
        'x'=>'<path d="M4 3h4.8l4.1 5.6L17.8 3H21l-6.7 7.6L21.5 21h-4.8l-4.6-6.2L6.6 21H3.4l7.1-8.1L4 3Zm4.1 2 9.6 14h1.7L9.8 5H8.1Z" fill="currentColor"/>',
        'linkedin'=>'<text x="12" y="18" text-anchor="middle" font-size="14" font-weight="700" fill="currentColor">in</text>',
        'snapchat'=>'<path d="M12 3c-3.1 0-4.8 2.3-4.8 5.2 0 1 .1 2.1-.1 3.1-.2 1-1.1 1.7-2.2 2.1-.6.2-.7.9-.1 1.2.6.3 1.4.4 2 .5.4.1.6.4.5.8-.1.5-.6.9-1.2 1.1-.5.2-.5.8.1 1 1.1.4 2.2.3 3.1.9.8.5 1.4 1.1 2.7 1.1s1.9-.6 2.7-1.1c.9-.6 2-.5 3.1-.9.6-.2.6-.8.1-1-.6-.2-1.1-.6-1.2-1.1-.1-.4.1-.7.5-.8.6-.1 1.4-.2 2-.5.6-.3.5-1-.1-1.2-1.1-.4-2-1.1-2.2-2.1-.2-1-.1-2.1-.1-3.1C16.8 5.3 15.1 3 12 3Z" fill="currentColor"/>',
        'whatsapp'=>'<path d="M12 3a9 9 0 0 0-7.7 13.7L3 21l4.5-1.2A9 9 0 1 0 12 3Zm0 2a7 7 0 0 1 0 14c-1.2 0-2.4-.3-3.4-.9l-.4-.2-2.1.6.6-2-.3-.4A7 7 0 0 1 12 5Zm-3 3.4c-.3 0-.6.1-.8.4-.3.3-.8.8-.8 1.8s.8 2 1 2.2c.1.2 1.6 2.5 3.9 3.4 1.9.7 2.3.5 2.7.5.4-.1 1.3-.5 1.5-1 .2-.5.2-.9.1-1-.1-.1-.3-.2-.7-.4l-1.4-.7c-.2-.1-.4-.1-.6.2l-.7.8c-.2.2-.3.2-.6.1-.3-.1-1.1-.4-2-1.2-.7-.6-1.2-1.4-1.3-1.7-.1-.3 0-.4.1-.6l.5-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.7-1.6c-.2-.4-.4-.4-.6-.4H9Z" fill="currentColor"/>',
        'telegram'=>'<path d="m21.5 4.2-3.2 15c-.2 1.1-.8 1.4-1.7.9l-4.7-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.8 8.8-8c.4-.3-.1-.5-.6-.2L6.2 13.2l-4.6-1.4c-1-.3-1-1 .2-1.5L20 3.5c.9-.3 1.7.2 1.5.7Z" fill="currentColor"/>'
    );
    if(!isset($marks[$platform])) return '';
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">'.$marks[$platform].'</svg>';
}

function tasnafi_cms_options() {
    $saved=get_option('tasnafi_cms_options',array());
    return wp_parse_args(is_array($saved)?$saved:array(),tasnafi_cms_defaults());
}
function tasnafi_cms_sanitize($input) {
    $d=tasnafi_cms_defaults(); $out=array();
    foreach($d as $key=>$default) {
        if($key==='categories' || $key==='steps' || $key==='social_networks') continue;
        if($key==='social_items') {
            $items=array();
            for($i=0;$i<8;$i++) {
                $r=is_array($input[$key][$i]??null)?$input[$key][$i]:array();
                $image=absint($r['image']??0); if(!$image) continue;
                $items[]=array('image'=>$image,'link'=>esc_url_raw($r['link']??''),'alt'=>sanitize_text_field($r['alt']??''),'order'=>absint($r['order']??($i+1)));
            }
            usort($items,function($a,$b){return $a['order']<=>$b['order'];});
            $out[$key]=$items; continue;
        }
        if($key==='social_images') { $out[$key]=array_values(array_filter(array_map('absint',(array)($input[$key]??array())))); continue; }
        if($key==='footer_payment_methods') {
            $allowed=array('gpay','paypal','visa','mastercard','amex');
            $out[$key]=array_values(array_intersect($allowed,(array)($input[$key]??array()))); continue;
        }
        if($key==='hero_image_id' || $key==='favorites_limit' || $key==='reviews_limit') { $out[$key]=absint($input[$key]??$default); continue; }
        if(in_array($key,array('hero_primary_url','hero_secondary_url','promise_url','marquee_url','social_url','social_cta_url','newsletter_url'),true)) {
            $v=sanitize_text_field($input[$key]??$default);
            $out[$key]=(strpos($v,'#')===0)?$v:esc_url_raw($v); continue;
        }
        if(in_array($key,array('hero_description','ticker','story_text','promise_text','steps_title','marquee_text','newsletter_title','newsletter_text','footer_description'),true)) {
            $out[$key]=sanitize_textarea_field($input[$key]??$default); continue;
        }
        $out[$key]=sanitize_text_field($input[$key]??$default);
    }
    $out['social_networks']=array();
    $social_platforms=array('facebook','instagram','tiktok','youtube','pinterest','x','linkedin','snapchat','whatsapp','telegram');
    foreach($social_platforms as $platform) {
        $row=(isset($input['social_networks'][$platform]) && is_array($input['social_networks'][$platform])) ? $input['social_networks'][$platform] : array();
        $url=trim((string)($row['url']??''));
        $out['social_networks'][$platform]=array(
            'enabled'=>!empty($row['enabled'])?1:0,
            'url'=>$url ? esc_url_raw($url) : ''
        );
    }
    $out['hero_benefits']=array();
    for($i=0;$i<3;$i++) {
        $r=$input['hero_benefits'][$i]??array();
        $out['hero_benefits'][]=array('title'=>sanitize_text_field($r['title']??''),'copy'=>sanitize_text_field($r['copy']??''));
    }
    $out['categories']=array();
    for($i=0;$i<4;$i++) {
        $r=$input['categories'][$i]??array(); $tone=sanitize_key($r['tone']??'peach');
        if(!in_array($tone,array('peach','blue','butter','sage'),true)) $tone='peach';
        $out['categories'][]=array(
            'slug'=>sanitize_title($r['slug']??''),'title'=>sanitize_text_field($r['title']??''),
            'copy'=>sanitize_text_field($r['copy']??''),'image'=>absint($r['image']??0),
            'url'=>esc_url_raw($r['url']??''),'tone'=>$tone
        );
    }
    $out['steps']=array();
    for($i=0;$i<4;$i++) {
        $r=$input['steps'][$i]??array();
        $out['steps'][]=array('title'=>sanitize_text_field($r['title']??''),'copy'=>sanitize_text_field($r['copy']??''));
    }
    return $out;
}
function tasnafi_cms_menu() {
    add_theme_page('TASNAFI Homepage CMS','TASNAFI Homepage','edit_theme_options','tasnafi-homepage-cms','tasnafi_cms_render');
}
add_action('admin_menu','tasnafi_cms_menu');
function tasnafi_cms_register() {
    register_setting('tasnafi_cms_group','tasnafi_cms_options','tasnafi_cms_sanitize');
}
add_action('admin_init','tasnafi_cms_register');
function tasnafi_cms_admin_assets($hook) {
    if($hook!=='appearance_page_tasnafi-homepage-cms') return;
    wp_enqueue_media();
    $script = <<<'JS'
jQuery(function($){
  $(document).on('click','.tasnafi-cms-pick',function(e){
    e.preventDefault();
    var b=$(this),id=b.data('id'),preview=b.data('preview');
    var frame=wp.media({title:'Select image',button:{text:'Use image'},multiple:false,library:{type:'image'}});
    frame.on('select',function(){
      var a=frame.state().get('selection').first().toJSON();
      $('#'+id).val(a.id); $('#'+preview).attr('src',a.url).show();
    });
    frame.open();
  });
  $(document).on('click','.tasnafi-cms-clear',function(e){
    e.preventDefault(); var b=$(this);
    $('#'+b.data('id')).val('0'); $('#'+b.data('preview')).attr('src','').hide();
  });
});
JS;
    wp_add_inline_script('jquery', $script);
}
add_action('admin_enqueue_scripts','tasnafi_cms_admin_assets');
function tasnafi_cms_text($label,$key,$value,$type='text') {
    echo '<tr><th scope="row"><label for="tasnafi-cms-'.esc_attr($key).'">'.esc_html($label).'</label></th><td>';
    if($type==='textarea') echo '<textarea class="large-text" rows="3" id="tasnafi-cms-'.esc_attr($key).'" name="tasnafi_cms_options['.esc_attr($key).']">'.esc_textarea($value).'</textarea>';
    else echo '<input class="regular-text" type="'.esc_attr($type).'" id="tasnafi-cms-'.esc_attr($key).'" name="tasnafi_cms_options['.esc_attr($key).']" value="'.esc_attr($value).'">';
    echo '</td></tr>';
}
function tasnafi_cms_image($label,$key,$value) {
    $id='tasnafi-cms-'.sanitize_html_class(str_replace(array('][','[',']'),' - ',$key)); $preview=$id.'-preview'; $url=$value?wp_get_attachment_image_url($value,'medium'):'';
    echo '<tr><th scope="row">'.esc_html($label).'</th><td><input type="hidden" id="'.esc_attr($id).'" name="tasnafi_cms_options['.esc_attr($key).']" value="'.esc_attr($value).'">';
    echo '<img id="'.esc_attr($preview).'" src="'.esc_url($url).'" style="display:'.($url?'block':'none').';max-width:220px;max-height:120px;object-fit:cover;margin-bottom:8px">';
    echo '<button class="button tasnafi-cms-pick" data-id="'.esc_attr($id).'" data-preview="'.esc_attr($preview).'">Choose image</button> ';
    echo '<button class="button tasnafi-cms-clear" data-id="'.esc_attr($id).'" data-preview="'.esc_attr($preview).'">Remove</button></td></tr>';
}
function tasnafi_cms_render() {
    if(!current_user_can('edit_theme_options')) return;
    $o=tasnafi_cms_options(); $base='tasnafi_cms_options';
    ?>
    <div class="wrap">
      <h1>TASNAFI Homepage CMS</h1>
      <p>Update the homepage content and imagery here. The storefront layout and design are preserved.</p>
      <form method="post" action="options.php">
      <?php settings_fields('tasnafi_cms_group'); ?>
      <h2>1. Hero section</h2><table class="form-table">
      <?php
      foreach(array('hero_eyebrow'=>'Eyebrow','hero_title_one'=>'Heading line 1','hero_title_two'=>'Heading line 2','hero_love'=>'Highlighted word','hero_description'=>'Description','hero_primary_label'=>'Primary button label','hero_primary_url'=>'Primary button URL','hero_secondary_label'=>'Secondary button label','hero_secondary_url'=>'Secondary button URL','hero_alt'=>'Image alt text') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],$k==='hero_description'?'textarea':'text');
      tasnafi_cms_image('Hero image','hero_image_id',$o['hero_image_id']);
      ?>
      </table>
      <h3>Hero benefit points</h3><table class="form-table">
      <?php foreach($o['hero_benefits'] as $i=>$benefit): ?>
        <tr><th>Benefit <?php echo esc_html($i+1); ?> title</th><td><input class="regular-text" name="<?php echo esc_attr($base); ?>[hero_benefits][<?php echo esc_attr($i); ?>][title]" value="<?php echo esc_attr($benefit['title']); ?>"></td></tr>
        <tr><th>Benefit <?php echo esc_html($i+1); ?> description</th><td><input class="regular-text" name="<?php echo esc_attr($base); ?>[hero_benefits][<?php echo esc_attr($i); ?>][copy]" value="<?php echo esc_attr($benefit['copy']); ?>"></td></tr>
      <?php endforeach; ?></table>
      <h2>2. Announcement ticker</h2><table class="form-table"><?php tasnafi_cms_text('Messages (one per line)','ticker',$o['ticker'],'textarea'); ?></table>
      <h2>3. Brand story</h2><table class="form-table">
      <?php foreach(array('story_eyebrow'=>'Eyebrow','story_title'=>'Heading','story_text'=>'Description') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],$k==='story_text'?'textarea':'text'); ?>
      </table>
      <h2>4. Shop by category</h2>
      <?php foreach($o['categories'] as $i=>$cat): ?><h3>Category <?php echo esc_html($i+1); ?></h3><table class="form-table">
        <?php foreach(array('title'=>'Title','copy'=>'Description','slug'=>'WooCommerce category slug','url'=>'Custom URL (optional)','tone'=>'Card tone: peach / blue / butter / sage') as $k=>$label): ?>
        <tr><th><label><?php echo esc_html($label); ?></label></th><td><input class="regular-text" name="<?php echo esc_attr($base); ?>[categories][<?php echo esc_attr($i); ?>][<?php echo esc_attr($k); ?>]" value="<?php echo esc_attr($cat[$k]??''); ?>"></td></tr>
        <?php endforeach; ?>
        <?php tasnafi_cms_image('Category image', "categories][$i][image", $cat['image']); ?>
      </table><?php endforeach; ?>
      <h2>5. TASNAFI promise</h2><table class="form-table">
      <?php foreach(array('promise_eyebrow'=>'Eyebrow','promise_title'=>'Heading','promise_text'=>'Description','promise_button'=>'Button label','promise_url'=>'Button URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],$k==='promise_text'?'textarea':'text'); ?>
      </table>
      <h2>6. Little favorites (WooCommerce)</h2><table class="form-table">
      <?php tasnafi_cms_text('Section eyebrow','favorites_eyebrow',$o['favorites_eyebrow']); tasnafi_cms_text('Section heading','favorites_title',$o['favorites_title']); tasnafi_cms_text('Shop link label','favorites_link',$o['favorites_link']); tasnafi_cms_text('Product category slug','favorites_category',$o['favorites_category']); tasnafi_cms_text('Products to show (1–24)','favorites_limit',$o['favorites_limit'],'number'); ?>
      </table>
      <h2>7. Shopping confidence steps</h2><table class="form-table">
      <?php tasnafi_cms_text('Eyebrow','steps_eyebrow',$o['steps_eyebrow']); tasnafi_cms_text('Heading (line break allowed)','steps_title',$o['steps_title'],'textarea'); ?>
      <?php foreach($o['steps'] as $i=>$step): ?>
        <tr><th>Step <?php echo esc_html($i+1); ?> title</th><td><input class="regular-text" name="<?php echo esc_attr($base); ?>[steps][<?php echo esc_attr($i); ?>][title]" value="<?php echo esc_attr($step['title']); ?>"></td></tr>
        <tr><th>Step <?php echo esc_html($i+1); ?> description</th><td><input class="large-text" name="<?php echo esc_attr($base); ?>[steps][<?php echo esc_attr($i); ?>][copy]" value="<?php echo esc_attr($step['copy']); ?>"></td></tr>
      <?php endforeach; ?></table>
      <h2>8. Marquee banner</h2><table class="form-table">
      <?php foreach(array('marquee'=>'Running text','marquee_text'=>'Description','marquee_button'=>'Button label','marquee_url'=>'Button URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],$k==='marquee_text'?'textarea':'text'); ?>
      </table>
      <h2>9. Customer reviews</h2><table class="form-table">
      <?php tasnafi_cms_text('Eyebrow','reviews_eyebrow',$o['reviews_eyebrow']); tasnafi_cms_text('Heading','reviews_title',$o['reviews_title']); tasnafi_cms_text('Approved reviews to show','reviews_limit',$o['reviews_limit'],'number'); ?>
      </table>
      <h2>10. Social section</h2><table class="form-table">
      <?php foreach(array('social_eyebrow'=>'Eyebrow','social_title'=>'Heading','social_handle'=>'Social handle','social_url'=>'Main follow link (optional)','social_cta_label'=>'Instagram CTA button label','social_cta_url'=>'Instagram CTA URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k]); ?>
      </table>
      <h3>Social media icons</h3>
      <p class="description">Enable a platform with its checkbox and add its profile URL. Icons without a URL will not appear on the website.</p>
      <table class="form-table"><tbody>
      <?php
      $social_labels=array('facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube','pinterest'=>'Pinterest','x'=>'X (Twitter)','linkedin'=>'LinkedIn','snapchat'=>'Snapchat','whatsapp'=>'WhatsApp','telegram'=>'Telegram');
      foreach($social_labels as $platform=>$label):
        $network=$o['social_networks'][$platform]??array('enabled'=>0,'url'=>'');
      ?>
        <tr>
          <th scope="row"><?php echo esc_html($label); ?></th>
          <td>
            <label><input type="checkbox" name="<?php echo esc_attr($base); ?>[social_networks][<?php echo esc_attr($platform); ?>][enabled]" value="1" <?php checked(!empty($network['enabled'])); ?>> Show icon</label>
            &nbsp;&nbsp;
            <input type="url" class="regular-text" name="<?php echo esc_attr($base); ?>[social_networks][<?php echo esc_attr($platform); ?>][url]" value="<?php echo esc_attr($network['url']??''); ?>" placeholder="https://..." />
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody></table>
      <h3>Social gallery images (up to 8)</h3><p class="description">Choose an image, add an optional destination URL and alt text, and set its display order. Without a destination URL, visitors can preview the image in the lightbox.</p><table class="form-table">
      <?php for($i=0;$i<8;$i++): $item=$o['social_items'][$i]??array(); $social_id=absint($item['image']??($o['social_images'][$i]??0)); ?>
        <?php tasnafi_cms_image('Social image '.($i+1),'social_items]['.$i.'][image',$social_id); ?>
        <tr><th>Image <?php echo esc_html($i+1); ?> link URL</th><td><input type="url" class="large-text" name="<?php echo esc_attr($base); ?>[social_items][<?php echo esc_attr($i); ?>][link]" value="<?php echo esc_attr($item['link']??''); ?>" placeholder="https://... (optional)"></td></tr>
        <tr><th>Image <?php echo esc_html($i+1); ?> alt text</th><td><input class="regular-text" name="<?php echo esc_attr($base); ?>[social_items][<?php echo esc_attr($i); ?>][alt]" value="<?php echo esc_attr($item['alt']??''); ?>"></td></tr>
        <tr><th>Image <?php echo esc_html($i+1); ?> display order</th><td><input type="number" min="1" max="8" name="<?php echo esc_attr($base); ?>[social_items][<?php echo esc_attr($i); ?>][order]" value="<?php echo esc_attr($item['order']??($i+1)); ?>"></td></tr>
      <?php endfor; ?></table>
      <h2>11. Newsletter callout</h2><table class="form-table">
      <?php foreach(array('newsletter_eyebrow'=>'Eyebrow','newsletter_title'=>'Heading','newsletter_text'=>'Description','newsletter_button'=>'Button label','newsletter_url'=>'Button URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],in_array($k,array('newsletter_title','newsletter_text'),true)?'textarea':'text'); ?>
      </table>
      <h2>12. Header and footer</h2><table class="form-table">
      <?php tasnafi_cms_text('Header Shop button label','header_shop_label',$o['header_shop_label']); tasnafi_cms_text('Footer tagline','footer_tagline',$o['footer_tagline']); tasnafi_cms_text('Footer description','footer_description',$o['footer_description'],'textarea'); ?>
      <tr><th>Payment icons to show</th><td><?php foreach(array('gpay'=>'Google Pay','paypal'=>'PayPal','visa'=>'Visa','mastercard'=>'Mastercard','amex'=>'Amex') as $key=>$label): ?><label style="display:inline-block;margin:0 16px 8px 0"><input type="checkbox" name="<?php echo esc_attr($base); ?>[footer_payment_methods][]" value="<?php echo esc_attr($key); ?>" <?php checked(in_array($key,$o['footer_payment_methods'],true)); ?>> <?php echo esc_html($label); ?></label><?php endforeach; ?></td></tr>
      </table>
      <?php submit_button('Save Homepage Content'); ?>
      </form>
    </div>
    <?php
}
