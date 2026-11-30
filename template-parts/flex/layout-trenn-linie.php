<?php
/**
 * Trenn linie.
 * ACF fields: title.
 */
$title = get_sub_field('title') ?: 'Event';
?>
<div class="trenn-linie">
  <h2 class="trenn-linie__title"><?php echo esc_html($title); ?></h2>
  <div class="trenn-linie__line" aria-hidden="true"></div>
</div>
