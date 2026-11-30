<?php
$category = get_sub_field('category');
$title = get_sub_field('title');
$description = get_sub_field('description');
$level = get_sub_field('level');
$image = (int) (get_sub_field('image') ?: 0);
$frequency = get_sub_field('frequency');
?>
<div class="kp-xtra__inner">
  <article class="kp-xtra__card">
    <div class="kp-xtra__content">
      <?php if ($category): ?>
        <p class="kp-xtra__category"><?php echo esc_html($category); ?></p>
      <?php endif; ?>
      <?php if ($title): ?>
        <h2 class="kp-xtra__title"><?php echo esc_html($title); ?></h2>
      <?php endif; ?>
      <?php if ($description): ?>
        <p class="kp-xtra__description"><?php echo esc_html($description); ?></p>
      <?php endif; ?>
      <?php if ($level): ?>
        <p class="kp-xtra__level"><?php echo esc_html($level); ?></p>
      <?php endif; ?>
    </div>
    <?php if ($image): ?>
      <?php
      echo wp_get_attachment_image($image, 'medium_large', false, [
        'class' => 'kp-xtra__image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else: ?>
      <div class="kp-xtra__image-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
  </article>
  <?php if ($frequency): ?>
    <p class="kp-xtra__frequency"><?php echo esc_html($frequency); ?></p>
  <?php endif; ?>
</div>
