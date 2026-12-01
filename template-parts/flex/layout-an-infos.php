<?php
$title = get_sub_field('title');
$competition_heading = get_sub_field('competition_heading');
$competition_details = get_sub_field('competition_details');
$classes_heading = get_sub_field('classes_heading');
$classes_details = get_sub_field('classes_details');
?>
<div class="an-infos">
  <?php if ($title): ?>
    <h2 class="an-infos__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <div class="an-infos__grid">
    <?php if ($competition_heading || $competition_details): ?>
      <div class="an-infos__item">
        <?php if ($competition_heading): ?>
          <h3 class="an-infos__heading"><?php echo esc_html($competition_heading); ?></h3>
        <?php endif; ?>
        <?php if ($competition_details): ?>
          <p class="an-infos__details"><?php echo nl2br(esc_html($competition_details)); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($classes_heading || $classes_details): ?>
      <div class="an-infos__item an-infos__item--right">
        <?php if ($classes_heading): ?>
          <h3 class="an-infos__heading"><?php echo esc_html($classes_heading); ?></h3>
        <?php endif; ?>
        <?php if ($classes_details): ?>
          <p class="an-infos__details"><?php echo nl2br(esc_html($classes_details)); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
