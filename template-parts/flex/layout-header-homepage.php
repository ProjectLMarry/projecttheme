<?php
/**
 * Header Homepage.
 * ACF fields: background_image, kicker, title.
 */
$image_id = get_sub_field('background_image');
$kicker = get_sub_field('kicker');
$title = get_sub_field('title');

$hero_style = '';
if ($image_id) {
  $hero_url = wp_get_attachment_image_url($image_id, 'full');
  if ($hero_url) {
    $hero_style = ' style="background-image:url(' . esc_url($hero_url) . ')"';
  }
}
?>
<div class="header-homepage">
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
