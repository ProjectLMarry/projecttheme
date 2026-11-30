<?php
$cards = get_sub_field('cards') ?: [];
?>
<?php if (!empty($cards)): ?>
  <div class="kp-sports__grid">
    <?php foreach ($cards as $card):
      $image = (int) ($card['image'] ?? 0);
      $title = trim($card['title'] ?? '');
      $date_time = trim($card['date_time'] ?? '');
      $level = trim($card['level'] ?? '');

      if (!$image && !$title && !$date_time && !$level) {
        continue;
      }
    ?>
      <article class="kp-sports__card">
        <div class="kp-sports__content">
          <?php if ($title): ?>
            <h3 class="kp-sports__title"><?php echo esc_html($title); ?></h3>
          <?php endif; ?>
          <?php if ($date_time): ?>
            <p class="kp-sports__date"><?php echo esc_html($date_time); ?></p>
          <?php endif; ?>
          <?php if ($level): ?>
            <p class="kp-sports__level"><?php echo esc_html($level); ?></p>
          <?php endif; ?>
        </div>
        <?php if ($image): ?>
          <?php
          echo wp_get_attachment_image($image, 'medium_large', false, [
            'class' => 'kp-sports__image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php else: ?>
          <div class="kp-sports__image-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
