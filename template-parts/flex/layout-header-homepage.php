<?php
/**
 * Header Homepage.
 * ACF fields: logo, background_image, kicker, title, instagram_url.
 */
$logo_id = get_sub_field('logo');
$image_id = get_sub_field('background_image');
$kicker = get_sub_field('kicker');
$title = get_sub_field('title');
$instagram_url = get_sub_field('instagram_url');
$instagram_url = is_array($instagram_url) ? ($instagram_url['url'] ?? '') : $instagram_url;

$logo_markup = '';
if ($logo_id) {
  $logo_markup = wp_get_attachment_image($logo_id, 'medium', false, [
    'class' => 'header-homepage__logo',
    'loading' => 'eager',
  ]);
} else {
  $logo_markup = '<img class="header-homepage__logo" src="' . esc_url(get_template_directory_uri() . '/assets/images/logoM.svg') . '" alt="' . esc_attr(get_bloginfo('name')) . '" loading="eager">';
}

$hero_style = '';
if ($image_id) {
  $hero_url = wp_get_attachment_image_url($image_id, 'full');
  if ($hero_url) {
    $hero_style = ' style="background-image:url(' . esc_url($hero_url) . ')"';
  }
}
?>
<div class="header-homepage">
  <div class="header-homepage__nav">
    <a class="header-homepage__brand" href="<?php echo esc_url(home_url('/')); ?>">
      <?php echo $logo_markup; ?>
    </a>

    <nav class="header-homepage__menu" aria-label="<?php esc_attr_e('Primary navigation', 'textdomaintomodify'); ?>">
      <?php
      wp_nav_menu([
        'theme_location' => 'menu-main',
        'menu_id' => 'header-homepage-menu',
        'menu_class' => 'header-homepage__menu-list',
        'container' => false,
        'fallback_cb' => false,
      ]);
      ?>
    </nav>

    <?php if ($instagram_url): ?>
      <a class="header-homepage__instagram" href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e('Instagram', 'textdomaintomodify'); ?>">
        <span aria-hidden="true"></span>
      </a>
    <?php endif; ?>
  </div>

  <div class="header-homepage__hero"<?php echo $hero_style; ?>>
    <?php if ($kicker || $title): ?>
      <div class="header-homepage__title">
        <?php if ($kicker): ?>
          <span class="header-homepage__kicker"><?php echo esc_html($kicker); ?></span>
        <?php endif; ?>
        <?php if ($title): ?>
          <span class="header-homepage__name"><?php echo esc_html($title); ?></span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
