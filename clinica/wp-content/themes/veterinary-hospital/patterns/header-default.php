<?php
/**
 * Title: Header Default
 * Slug: veterinary-hospital/header-default
 * Categories: header
 */
?>
<!-- wp:group {"className":"main-header-section","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"backgroundColor":"primary","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group main-header-section has-primary-background-color has-background" style="padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:group {"className":"header-bottom-box","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"top":"10px","bottom":"10px"}},"border":{"bottom":{"color":"var:preset|color|secondary","width":"1px"},"top":[],"right":[],"left":[]}},"layout":{"type":"default"}} -->
<div class="wp-block-group header-bottom-box" style="border-bottom-color:var(--wp--preset--color--secondary);border-bottom-width:1px;margin-top:0px;margin-bottom:0px;padding-top:10px;padding-bottom:10px"><!-- wp:columns {"verticalAlignment":"center","className":"header-inner-section","style":{"border":{"radius":"6px"},"spacing":{"padding":{"top":"0px","bottom":"0px","right":"0px","left":"0px"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center header-inner-section" style="border-radius:6px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:column {"verticalAlignment":"center","width":"20%","className":"header-logo"} -->
<div class="wp-block-column is-vertically-aligned-center header-logo" style="flex-basis:20%"><!-- wp:site-title {"textAlign":"left","className":"header-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"textTransform":"capitalize","fontSize":"22px","fontStyle":"normal","fontWeight":"600","lineHeight":"1.2"},"border":{"radius":"100px"}},"textColor":"background"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"75%","className":"header-menu-box"} -->
<div class="wp-block-column is-vertically-aligned-center header-menu-box" style="flex-basis:75%"><!-- wp:navigation {"textColor":"background","overlayBackgroundColor":"secondary","overlayTextColor":"primary","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"className":"top-menus","style":{"typography":{"lineHeight":"1.2","textTransform":"capitalize","fontSize":"15px","fontStyle":"normal","fontWeight":"500"},"spacing":{"blockGap":"50px"}},"fontFamily":"poppins","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Home","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"About","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Services","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Pages","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Blog","url":"#","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"Contact","url":"#","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"5%","className":"header-info-btn"} -->
<div class="wp-block-column is-vertically-aligned-center header-info-btn" style="flex-basis:5%"><!-- wp:image {"lightbox":{"enabled":false},"id":133,"width":"20px","height":"auto","aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"custom","align":"right","style":{"spacing":{"margin":{"right":"0px","left":"0px"}}}} -->
<figure class="wp-block-image alignright size-full is-resized" style="margin-right:0px;margin-left:0px"><a href="#"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/info-toggle.png" alt="" class="wp-image-133" style="aspect-ratio:1;object-fit:cover;width:20px;height:auto"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"header-info","style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"right":"20px","left":"20px","top":"50px","bottom":"30px"}}},"backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group header-info has-primary-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:50px;padding-right:20px;padding-bottom:30px;padding-left:20px"><!-- wp:image {"lightbox":{"enabled":false},"id":163,"width":"auto","height":"30px","sizeSlug":"full","linkDestination":"custom","align":"right","className":"info-close-btn"} -->
<figure class="wp-block-image alignright size-full is-resized info-close-btn"><a href="#"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/info-close.png" alt="" class="wp-image-163" style="width:auto;height:30px"/></a></figure>
<!-- /wp:image -->

<!-- wp:site-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background"} /-->

<!-- wp:paragraph {"className":"header-text","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"15px"}},"textColor":"background"} -->
<p class="header-text has-background-color has-text-color has-link-color" style="font-size:15px"><?php echo esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.', 'veterinary-hospital'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"header-phone-box","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns header-phone-box"><!-- wp:column {"width":"10%","className":"header-phone-icon"} -->
<div class="wp-block-column header-phone-icon" style="flex-basis:10%"><!-- wp:image {"id":142,"width":"auto","height":"20px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/phone.png" alt="" class="wp-image-142" style="width:auto;height:20px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"90%","className":"header-phone-info"} -->
<div class="wp-block-column header-phone-info" style="flex-basis:90%"><!-- wp:paragraph {"className":"header-phone-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","lineHeight":"1.3"}},"textColor":"background"} -->
<p class="header-phone-title has-background-color has-text-color has-link-color" style="font-style:normal;font-weight:500;line-height:1.3;text-transform:capitalize"><?php echo esc_html__('call us', 'veterinary-hospital'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"header-phone-num","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"background"} -->
<p class="header-phone-num has-background-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;font-size:16px;font-style:normal;font-weight:500"><a href="tel:+911234567890"><?php echo esc_html__('+911234567890', 'veterinary-hospital'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"header-mail-box","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns header-mail-box"><!-- wp:column {"width":"10%","className":"header-mail-icon"} -->
<div class="wp-block-column header-mail-icon" style="flex-basis:10%"><!-- wp:image {"id":154,"width":"auto","height":"20px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/mail.png" alt="" class="wp-image-154" style="width:auto;height:20px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"90%","className":"header-mail-info"} -->
<div class="wp-block-column header-mail-info" style="flex-basis:90%"><!-- wp:paragraph {"className":"header-mail-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","lineHeight":"1.3"}},"textColor":"background"} -->
<p class="header-mail-title has-background-color has-text-color has-link-color" style="font-style:normal;font-weight:500;line-height:1.3;text-transform:capitalize"><?php echo esc_html__('email', 'veterinary-hospital'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"header-mail-link","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"background"} -->
<p class="header-mail-link has-background-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;font-size:16px;font-style:normal;font-weight:500"><a href="mailto:support@example.com"><?php echo esc_html__('support@example.com', 'veterinary-hospital'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"header-location-box","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns header-location-box"><!-- wp:column {"width":"10%","className":"header-location-icon"} -->
<div class="wp-block-column header-location-icon" style="flex-basis:10%"><!-- wp:image {"id":156,"width":"auto","height":"20px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/location.png" alt="" class="wp-image-156" style="width:auto;height:20px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"90%","className":"header-location-info"} -->
<div class="wp-block-column header-location-info" style="flex-basis:90%"><!-- wp:paragraph {"className":"header-location-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"500","lineHeight":"1.3"}},"textColor":"background"} -->
<p class="header-location-title has-background-color has-text-color has-link-color" style="font-style:normal;font-weight:500;line-height:1.3;text-transform:capitalize"><?php echo esc_html__('location', 'veterinary-hospital'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"header-location-link","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"textColor":"background"} -->
<p class="header-location-link has-background-color has-text-color has-link-color" style="margin-top:0px;margin-bottom:0px;font-size:16px;font-style:normal;font-weight:500"><a href="#"><?php echo esc_html__('55,dummy street, lane, US', 'veterinary-hospital'); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:social-links {"iconColor":"primary","iconColorValue":"#1C3153","openInNewTab":true,"className":"is-style-logos-only header-social-icons","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only header-social-icons"><!-- wp:social-link {"url":"www.facebook.com","service":"facebook"} /-->

<!-- wp:social-link {"url":"www.youtube.com","service":"youtube"} /-->

<!-- wp:social-link {"url":"www.instagram.com","service":"instagram"} /-->

<!-- wp:social-link {"url":"www.x.com","service":"x"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->