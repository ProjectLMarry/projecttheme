<?php
$title = get_sub_field('title');
$address = get_sub_field('address');
$map_image = (int) get_sub_field('map_image');
$other_title = get_sub_field('other_title');
$other_locations = get_sub_field('other_locations');
$left_figure = (int) get_sub_field('left_figure');
$right_figure = (int) get_sub_field('right_figure');
?>
<div class="kon-map">
  <?php if ($left_figure): ?>
    <?php echo wp_get_attachment_image($left_figure, 'medium_large', false, ['class' => 'kon-map__figure kon-map__figure--left', 'alt' => '', 'loading' => 'lazy']); ?>
  <?php endif; ?>
  <?php if ($right_figure): ?>
    <?php echo wp_get_attachment_image($right_figure, 'medium_large', false, ['class' => 'kon-map__figure kon-map__figure--right', 'alt' => '', 'loading' => 'lazy']); ?>
  <?php endif; ?>

  <div class="kon-map__content">
    <?php if ($title): ?>
      <h2 class="kon-map__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($address): ?>
      <p class="kon-map__address"><?php echo nl2br(esc_html($address)); ?></p>
    <?php endif; ?>
    <?php if ($map_image): ?>
      <?php echo wp_get_attachment_image($map_image, 'large', false, ['class' => 'kon-map__image', 'alt' => $title ? sprintf(__('Map showing %s', 'projecttheme'), $title) : __('Studio location map', 'projecttheme'), 'loading' => 'lazy']); ?>
    <?php endif; ?>
    <?php if ($other_title): ?>
      <h3 class="kon-map__other-title"><?php echo esc_html($other_title); ?></h3>
    <?php endif; ?>
    <?php if ($other_locations): ?>
      <p class="kon-map__other-locations"><?php echo nl2br(esc_html($other_locations)); ?></p>
    <?php endif; ?>
  </div>
</div>
