<?php
$image_id = (int) get_sub_field('background_image');
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';
$title = get_sub_field('title');
$hero_style = $image_url ? ' style="background-image:url(' . esc_url($image_url) . ')"' : '';
?>
<div class="bu-header__hero"<?php echo $hero_style; ?>>
  <?php if ($title): ?>
    <h1 class="bu-header__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>
</div>
