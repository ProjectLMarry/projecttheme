<?php
$title = get_sub_field('title');
$period = get_sub_field('period');
?>
<?php if ($title || $period): ?>
  <?php if ($title): ?>
    <h1 class="kursplan-header__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>
  <?php if ($period): ?>
    <p class="kursplan-header__period"><?php echo esc_html($period); ?></p>
  <?php endif; ?>
<?php endif; ?>
