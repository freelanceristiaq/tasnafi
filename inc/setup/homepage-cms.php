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
        'reviews_enabled'=>1,
        'section_visibility'=>array(
            'hero'=>1,'ticker'=>1,'story'=>1,'categories'=>1,'promise'=>1,
            'favorites'=>1,'confidence'=>1,'marquee'=>1,'reviews'=>1,'social'=>1,'newsletter'=>1,
        ),
        'section_order'=>array('hero','ticker','story','categories','promise','favorites','confidence','marquee','reviews','social','newsletter'),
        'reviews_source'=>'both',
        'testimonials'=>array(
            array('name'=>'A happy parent','location'=>'Verified customer','quote'=>'Beautiful quality and thoughtful details. We love our little finds from TASNAFI.','rating'=>5,'product'=>'','image'=>0),
            array('name'=>'A TASNAFI family','location'=>'Verified customer','quote'=>'A lovely shopping experience, with products that feel special and practical.','rating'=>5,'product'=>'','image'=>0),
            array('name'=>'A happy customer','location'=>'Verified customer','quote'=>'The little details made all the difference. We will definitely shop again.','rating'=>5,'product'=>'','image'=>0),
        ),
        'social_eyebrow'=>'LITTLE MOMENTS, SHARED',
        'social_title'=>'Follow along.',
        'social_handle'=>'@YOURHANDLE',
        'social_url'=>'',
        'social_images'=>array(),
        'social_links'=>array(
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
        'newsletter_eyebrow'=>'A LITTLE NOTE FROM US',
        'newsletter_title'=>"Good things for\nlittle people.",
        'newsletter_text'=>'Stay close for new arrivals, thoughtful finds and special offers.',
        'newsletter_button'=>'Stay in touch',
        'newsletter_url'=>'#tasnafi-footer-newsletter',
        'header_announcement_enabled'=>1,
        'header_announcement_text'=>'Free shipping on orders over $75',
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

function tasnafi_cms_options() {
    $saved=get_option('tasnafi_cms_options',array());
    return wp_parse_args(is_array($saved)?$saved:array(),tasnafi_cms_defaults());
}
function tasnafi_cms_sanitize($input) {
    $d=tasnafi_cms_defaults(); $out=array();
    foreach($d as $key=>$default) {
        if($key==='categories' || $key==='steps' || $key==='testimonials') continue;
        if($key==='section_visibility') {
            $out[$key]=array();
            foreach(array_keys($default) as $section) $out[$key][$section]=empty($input[$key][$section])?0:1;
            continue;
        }
        if($key==='section_order') {
            $allowed=array_keys($d['section_visibility']);
            $submitted=(array)($input[$key]??array());
            $positions=array();
            foreach($allowed as $section) $positions[$section]=max(1,absint($submitted[$section]??(array_search($section,$allowed,true)+1)));
            asort($positions,SORT_NUMERIC);
            $out[$key]=array_keys($positions);
            continue;
        }
        if($key==='social_links') {
            $allowed=array('facebook','instagram','tiktok','youtube','pinterest','x','linkedin','snapchat','whatsapp','telegram');
            $out[$key]=array();
            foreach($allowed as $network) {
                $row=(array)($input[$key][$network]??array());
                $out[$key][$network]=array(
                    'enabled'=>empty($row['enabled'])?0:1,
                    'url'=>esc_url_raw(trim((string)($row['url']??'')))
                );
            }
            continue;
        }
        if($key==='social_images') { $out[$key]=array_values(array_filter(array_map('absint',(array)($input[$key]??array())))); continue; }
        if($key==='footer_payment_methods') {
            $allowed=array('gpay','paypal','visa','mastercard','amex');
            $out[$key]=array_values(array_intersect($allowed,(array)($input[$key]??array()))); continue;
        }
        if($key==='hero_image_id' || $key==='favorites_limit' || $key==='reviews_limit') { $out[$key]=absint($input[$key]??$default); continue; }
        if(in_array($key,array('reviews_enabled','header_announcement_enabled'),true)) { $out[$key]=empty($input[$key])?0:1; continue; }
        if($key==='header_announcement_text') { $out[$key]=sanitize_text_field($input[$key]??$default); continue; }
        if($key==='reviews_source') { $v=sanitize_key($input[$key]??$default); $out[$key]=in_array($v,array('manual','woocommerce','both'),true)?$v:'both'; continue; }
        if(in_array($key,array('hero_primary_url','hero_secondary_url','promise_url','marquee_url','social_url','newsletter_url'),true)) {
            $v=sanitize_text_field($input[$key]??$default);
            $out[$key]=(strpos($v,'#')===0)?$v:esc_url_raw($v); continue;
        }
        if(in_array($key,array('hero_description','ticker','story_text','promise_text','steps_title','marquee_text','newsletter_title','newsletter_text','footer_description'),true)) {
            $out[$key]=sanitize_textarea_field($input[$key]??$default); continue;
        }
        $out[$key]=sanitize_text_field($input[$key]??$default);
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
    $out['testimonials']=array();
    for($i=0;$i<3;$i++) {
        $r=$input['testimonials'][$i]??array();
        $out['testimonials'][]=array('name'=>sanitize_text_field($r['name']??''),'location'=>sanitize_text_field($r['location']??''),'quote'=>sanitize_textarea_field($r['quote']??''),'rating'=>max(1,min(5,absint($r['rating']??5))),'product'=>sanitize_text_field($r['product']??''),'image'=>absint($r['image']??0));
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
    echo '<img alt="" id="'.esc_attr($preview).'" src="'.esc_url($url).'" style="display:'.($url?'block':'none').';max-width:220px;max-height:120px;object-fit:cover;margin-bottom:8px">';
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
      <h2>Homepage section visibility &amp; order</h2>
      <p class="description">Enable or hide each homepage section and choose its display position. The header and footer are not affected.</p>
      <?php
      $section_labels=array(
        'hero'=>'Hero section','ticker'=>'Announcement ticker','story'=>'Brand story intro',
        'categories'=>'Shop by category','promise'=>'TASNAFI promise','favorites'=>'Little favorites',
        'confidence'=>'Shopping confidence steps','marquee'=>'Marquee banner','reviews'=>'Customer reviews',
        'social'=>'Social / Follow along','newsletter'=>'Newsletter callout'
      );
      $section_order=(array)($o['section_order']??array_keys($section_labels));
      $section_visibility=(array)($o['section_visibility']??array());
      ?>
      <table class="widefat striped" style="max-width:1000px;margin:12px 0 28px">
        <thead><tr><th>Section</th><th>Show / Hide</th><th>Display order</th></tr></thead><tbody>
        <?php foreach($section_labels as $section_key=>$section_label):
          $position=array_search($section_key,$section_order,true); if($position===false) $position=count($section_order);
        ?>
        <tr>
          <td><strong><?php echo esc_html($section_label); ?></strong></td>
          <td><label><input type="checkbox" name="<?php echo esc_attr($base); ?>[section_visibility][<?php echo esc_attr($section_key); ?>]" value="1" <?php checked(!isset($section_visibility[$section_key]) || !empty($section_visibility[$section_key])); ?>> Show this section</label></td>
          <td><select name="<?php echo esc_attr($base); ?>[section_order][<?php echo esc_attr($section_key); ?>]">
            <?php for($n=1;$n<=count($section_labels);$n++): ?><option value="<?php echo esc_attr($n); ?>" <?php selected($position+1,$n); ?>><?php echo esc_html($n); ?></option><?php endfor; ?>
          </select></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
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
      <tr><th>Show review section</th><td><label><input type="checkbox" name="tasnafi_cms_options[reviews_enabled]" value="1" <?php checked(!empty($o['reviews_enabled'])); ?>> Enable customer reviews section</label></td></tr>
      <tr><th>Review content source</th><td><select name="tasnafi_cms_options[reviews_source]"><?php foreach(array('both'=>'Manual testimonials + WooCommerce reviews','manual'=>'Manual testimonials only','woocommerce'=>'Approved WooCommerce reviews only') as $v=>$label): ?><option value="<?php echo esc_attr($v); ?>" <?php selected($o['reviews_source'],$v); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></td></tr>
      </table>
      <h3>Manual testimonials (up to 3)</h3><p class="description">Publish genuine customer feedback only and obtain permission before using names or photos.</p>
      <?php foreach($o['testimonials'] as $i=>$testimonial): ?><h4>Testimonial <?php echo esc_html($i+1); ?></h4><table class="form-table">
        <?php foreach(array('name'=>'Customer name','location'=>'Customer label / location','quote'=>'Customer review','product'=>'Product name (optional)','rating'=>'Star rating (1–5)') as $k=>$label): ?><tr><th><?php echo esc_html($label); ?></th><td><?php if($k==='quote'): ?><textarea class="large-text" rows="3" name="<?php echo esc_attr($base); ?>[testimonials][<?php echo esc_attr($i); ?>][quote]"><?php echo esc_textarea($testimonial[$k]); ?></textarea><?php else: ?><input class="regular-text" type="<?php echo $k==='rating'?'number':'text'; ?>" <?php echo $k==='rating'?'min="1" max="5"':''; ?> name="<?php echo esc_attr($base); ?>[testimonials][<?php echo esc_attr($i); ?>][<?php echo esc_attr($k); ?>]" value="<?php echo esc_attr($testimonial[$k]); ?>"><?php endif; ?></td></tr><?php endforeach; ?>
        <?php tasnafi_cms_image('Customer photo (optional)', 'testimonials]['.$i.'][image', $testimonial['image']); ?>
      </table><?php endforeach; ?>
      <h2>10. Social section</h2><table class="form-table">
      <?php foreach(array('social_eyebrow'=>'Eyebrow','social_title'=>'Heading','social_handle'=>'Social handle','social_url'=>'Social profile URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k]); ?>
      </table>
      <h3>Social media profile icons</h3>
      <p class="description">Enable each network and add its full profile URL. Enabled icons appear in the website footer.</p>
      <table class="form-table">
      <?php foreach(array('facebook'=>'Facebook','instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube','pinterest'=>'Pinterest','x'=>'X / Twitter','linkedin'=>'LinkedIn','snapchat'=>'Snapchat','whatsapp'=>'WhatsApp','telegram'=>'Telegram') as $network=>$label): $social_link=$o['social_links'][$network]??array('enabled'=>0,'url'=>''); ?>
        <tr><th><?php echo esc_html($label); ?></th><td>
          <label><input type="checkbox" name="<?php echo esc_attr($base); ?>[social_links][<?php echo esc_attr($network); ?>][enabled]" value="1" <?php checked(!empty($social_link['enabled'])); ?>> Show icon</label>
          <input class="regular-text" type="url" style="margin-left:12px" placeholder="https://..." name="<?php echo esc_attr($base); ?>[social_links][<?php echo esc_attr($network); ?>][url]" value="<?php echo esc_attr($social_link['url']??''); ?>">
        </td></tr>
      <?php endforeach; ?>
      </table>
      <h3>Social gallery images</h3><table class="form-table">
      <?php for($i=0;$i<6;$i++): $social_id=absint($o['social_images'][$i]??0); ?>
        <?php tasnafi_cms_image('Social image '.($i+1),'social_images]['.$i,$social_id); ?>
      <?php endfor; ?></table>
      <h2>11. Newsletter callout</h2><table class="form-table">
      <?php foreach(array('newsletter_eyebrow'=>'Eyebrow','newsletter_title'=>'Heading','newsletter_text'=>'Description','newsletter_button'=>'Button label','newsletter_url'=>'Button URL') as $k=>$label) tasnafi_cms_text($label,$k,$o[$k],in_array($k,array('newsletter_title','newsletter_text'),true)?'textarea':'text'); ?>
      </table>
      <h2>12. Header and footer</h2><table class="form-table">
      <tr><th>Top announcement bar</th><td><label><input type="checkbox" name="<?php echo esc_attr($base); ?>[header_announcement_enabled]" value="1" <?php checked(!empty($o['header_announcement_enabled'])); ?>> Show announcement bar</label></td></tr>
      <?php tasnafi_cms_text('Announcement message','header_announcement_text',$o['header_announcement_text']); ?>
      <?php tasnafi_cms_text('Header Shop button label','header_shop_label',$o['header_shop_label']); tasnafi_cms_text('Footer tagline','footer_tagline',$o['footer_tagline']); tasnafi_cms_text('Footer description','footer_description',$o['footer_description'],'textarea'); ?>
      <tr><th>Payment icons to show</th><td><?php foreach(array('gpay'=>'Google Pay','paypal'=>'PayPal','visa'=>'Visa','mastercard'=>'Mastercard','amex'=>'Amex') as $key=>$label): ?><label style="display:inline-block;margin:0 16px 8px 0"><input type="checkbox" name="<?php echo esc_attr($base); ?>[footer_payment_methods][]" value="<?php echo esc_attr($key); ?>" <?php checked(in_array($key,$o['footer_payment_methods'],true)); ?>> <?php echo esc_html($label); ?></label><?php endforeach; ?></td></tr>
      </table>
      <?php submit_button('Save Homepage Content'); ?>
      </form>
    </div>
    <?php
}
