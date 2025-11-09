<?php
/**
 * Title: Home Banner
 * Slug: veterinary-hospital/home-banner
 * Categories: template
 */
?>
<!-- wp:group {"className":"banner-main-section","style":{"dimensions":{"minHeight":"450px"},"spacing":{"padding":{"top":"0px","bottom":"0rem","left":"0rem","right":"0rem"},"margin":{"top":"0px","bottom":"0"}},"border":{"radius":"0px"}},"backgroundColor":"primary","layout":{"type":"constrained","contentSize":"45%"}} -->
<div class="wp-block-group banner-main-section has-primary-background-color has-background" style="border-radius:0px;min-height:450px;margin-top:0px;margin-bottom:0;padding-top:0px;padding-right:0rem;padding-bottom:0rem;padding-left:0rem"><!-- wp:group {"className":"banner-content","layout":{"type":"constrained"}} -->
<div class="wp-block-group banner-content"><!-- wp:heading {"textAlign":"center","className":"banner-title","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"40px","textTransform":"capitalize"},"spacing":{"padding":{"right":"var:preset|spacing|80","left":"var:preset|spacing|80"}}},"textColor":"background"} -->
<h2 class="wp-block-heading has-text-align-center banner-title has-background-color has-text-color has-link-color" style="padding-right:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--80);font-size:40px;text-transform:capitalize"><?php echo esc_html__('compassionate care for every paw & claw', 'veterinary-hospital'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"15px"},"spacing":{"margin":{"top":"12px","bottom":"25px"}}},"textColor":"background"} -->
<p class="has-text-align-center has-background-color has-text-color has-link-color" style="margin-top:12px;margin-bottom:25px;font-size:15px"><?php echo esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the', 'veterinary-hospital'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:0px;margin-bottom:0px"><!-- wp:button {"backgroundColor":"secondary","textColor":"primary","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"border":{"radius":"28px","width":"1px"},"spacing":{"padding":{"left":"20px","right":"20px","top":"6px","bottom":"6px"}},"typography":{"textTransform":"uppercase"}},"borderColor":"secondary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-secondary-background-color has-text-color has-background has-link-color has-border-color has-secondary-border-color wp-element-button" href="#" style="border-width:1px;border-radius:28px;padding-top:6px;padding-right:20px;padding-bottom:6px;padding-left:20px;text-transform:uppercase"><?php echo esc_html__('appointment', 'veterinary-hospital'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"banner-img-bg","style":{"dimensions":{"minHeight":"430px"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"backgroundColor":"secondary","layout":{"type":"constrained"}} -->
<div class="wp-block-group banner-img-bg has-secondary-background-color has-background" style="min-height:430px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:image {"id":23,"width":"auto","height":"300px","sizeSlug":"full","linkDestination":"none","align":"center","className":"banner-bottom-img"} -->
<figure class="wp-block-image aligncenter size-full is-resized banner-bottom-img"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/banner-dog.png" alt="" class="wp-image-23" style="width:auto;height:300px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->