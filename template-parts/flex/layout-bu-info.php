<?php
$title = get_sub_field('title');
$description = get_sub_field('description');
$instagram_label = get_sub_field('instagram_label');
$instagram_url = get_sub_field('instagram_url');
$left_figure = (int) get_sub_field('left_figure');
$right_figure = (int) get_sub_field('right_figure');
?>
<div class="bu-info">
  <?php if ($left_figure): ?>
    <?php echo wp_get_attachment_image($left_figure, 'large', false, ['class' => 'bu-info__figure bu-info__figure--left', 'alt' => '', 'loading' => 'lazy']); ?>
  <?php endif; ?>

  <?php if ($right_figure): ?>
    <?php echo wp_get_attachment_image($right_figure, 'large', false, ['class' => 'bu-info__figure bu-info__figure--right', 'alt' => '', 'loading' => 'lazy']); ?>
  <?php endif; ?>

  <div class="bu-info__content">
    <?php if ($title): ?>
      <h2 class="bu-info__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>
    <?php if ($description): ?>
      <p class="bu-info__description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>
    <?php if ($instagram_label): ?>
      <?php if ($instagram_url): ?>
        <a class="bu-info__instagram" href="<?php echo esc_url($instagram_url); ?>"><?php echo esc_html($instagram_label); ?></a>
      <?php else: ?>
        <p class="bu-info__instagram"><?php echo esc_html($instagram_label); ?></p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
