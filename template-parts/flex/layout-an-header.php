<?php
$title = get_sub_field('title');
?>
<?php if ($title): ?>
  <h1 class="an-header__title"><?php echo esc_html($title); ?></h1>
<?php endif; ?>
