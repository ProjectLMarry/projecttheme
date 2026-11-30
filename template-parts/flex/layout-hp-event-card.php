<?php
$cards = get_sub_field('cards') ?: [];
?>
<?php if (!empty($cards)): ?>
  <div class="hp-event-cards">
    <?php foreach ($cards as $card):
      $image = (int) ($card['image'] ?? 0);
      $category = trim($card['category'] ?? '');
      $title = trim($card['title'] ?? '');
      $date_time = trim($card['date_time'] ?? '');
      $level = trim($card['level'] ?? '');
      $price = trim($card['price'] ?? '');
      $is_teaser = !$category && !$date_time && !$level && !$price;
    ?>
      <article class="hp-event-card">
        <div class="hp-event-card__image">
          <?php if ($image): ?>
            <?php
            echo wp_get_attachment_image($image, 'medium_large', false, [
              'class' => 'hp-event-card__image-content',
              'loading' => 'lazy',
              'decoding' => 'async',
            ]);
            ?>
          <?php endif; ?>
        </div>
        <div class="hp-event-card__content<?php echo $is_teaser ? ' hp-event-card__content--teaser' : ''; ?>">
          <?php if ($category): ?>
            <p class="hp-event-card__category"><?php echo esc_html($category); ?>:</p>
          <?php endif; ?>

          <?php if ($title): ?>
            <h3 class="hp-event-card__title<?php echo $is_teaser ? ' hp-event-card__title--teaser' : ''; ?>">
              <?php echo esc_html($title); ?>
            </h3>
          <?php endif; ?>

          <?php if ($date_time): ?>
            <p class="hp-event-card__date"><?php echo esc_html($date_time); ?></p>
          <?php endif; ?>

          <?php if ($level || $price): ?>
            <div class="hp-event-card__details">
              <?php if ($level): ?><span><?php echo esc_html($level); ?></span><?php endif; ?>
              <?php if ($price): ?><span><?php echo esc_html($price); ?></span><?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
