<?php
$text = trim(get_sub_field('text') ?: '');
$link = get_sub_field('link');
$link = is_array($link) ? $link : [];

$url = $link['url'] ?? '';
$target = $link['target'] ?? '_self';
$label = $text ?: ($link['title'] ?? __('See more', 'projecttheme'));
?>
<div class="kp-breaker">
  <?php if ($url): ?>
    <a
      class="kp-breaker__label"
      href="<?php echo esc_url($url); ?>"
      target="<?php echo esc_attr($target); ?>"
      <?php if ($target === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
    ><?php echo esc_html($label); ?></a>
  <?php else: ?>
    <span class="kp-breaker__label"><?php echo esc_html($label); ?></span>
  <?php endif; ?>
  <span class="kp-breaker__line" aria-hidden="true"></span>
</div>
