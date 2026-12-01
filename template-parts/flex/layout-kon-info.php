<?php
$title = get_sub_field('title');
$instagram_prefix = get_sub_field('instagram_prefix');
$instagram_label = get_sub_field('instagram_label');
$instagram_url = get_sub_field('instagram_url');
$email_prefix = get_sub_field('email_prefix');
$email = sanitize_email(get_sub_field('email'));
?>
<div class="kon-info">
  <?php if ($title): ?>
    <h2 class="kon-info__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>
  <?php if ($instagram_prefix || $instagram_label || $email_prefix || $email): ?>
    <p class="kon-info__contact">
      <?php if ($instagram_prefix): ?>
        <span><?php echo esc_html($instagram_prefix); ?></span>
      <?php endif; ?>
      <?php if ($instagram_label): ?>
        <?php if ($instagram_url): ?>
          <a href="<?php echo esc_url($instagram_url); ?>"><?php echo esc_html($instagram_label); ?></a>
        <?php else: ?>
          <span><?php echo esc_html($instagram_label); ?></span>
        <?php endif; ?>
        <span aria-hidden="true">-</span>
      <?php endif; ?>
      <?php if ($email_prefix): ?>
        <span><?php echo esc_html($email_prefix); ?></span>
      <?php endif; ?>
      <?php if ($email): ?>
        <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
      <?php endif; ?>
    </p>
  <?php endif; ?>
</div>
