<?php
$columns = get_sub_field('columns') ?: [];
?>
<?php if (!empty($columns)): ?>
  <div class="kp-dates__grid">
    <?php foreach ($columns as $column):
      $entries = $column['entries'] ?? [];
    ?>
      <div class="kp-dates__column">
        <?php foreach ($entries as $entry):
          $date = trim($entry['date'] ?? '');
          $time = trim($entry['time'] ?? '');

          if (!$date && !$time) {
            continue;
          }
        ?>
          <div class="kp-dates__pill">
            <?php if ($date): ?>
              <p class="kp-dates__date"><?php echo esc_html($date); ?></p>
            <?php endif; ?>
            <?php if ($time): ?>
              <p class="kp-dates__time"><?php echo esc_html($time); ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
