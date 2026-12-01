<?php
$video_id = (int) get_sub_field('video');
$video_url = $video_id ? wp_get_attachment_url($video_id) : '';
$poster_id = (int) get_sub_field('poster');
$poster_url = $poster_id ? wp_get_attachment_image_url($poster_id, 'large') : '';
$signup_label = get_sub_field('signup_label');
$signup_handle = get_sub_field('signup_handle');
$signup_url = get_sub_field('signup_url');
$schedule = get_sub_field('schedule');
$location = get_sub_field('location');
?>
<div class="an-video">
  <?php if ($signup_label || $signup_handle || $schedule || $location): ?>
    <div class="an-video__details">
      <?php if ($signup_label || $signup_handle): ?>
        <p class="an-video__signup">
          <?php if ($signup_label): ?>
            <strong><?php echo esc_html($signup_label); ?></strong>
          <?php endif; ?>
          <?php if ($signup_handle && $signup_url): ?>
            <a href="<?php echo esc_url($signup_url); ?>"><?php echo esc_html($signup_handle); ?></a>
          <?php elseif ($signup_handle): ?>
            <span><?php echo esc_html($signup_handle); ?></span>
          <?php endif; ?>
        </p>
      <?php endif; ?>
      <?php if ($schedule): ?>
        <p class="an-video__schedule"><?php echo esc_html($schedule); ?></p>
      <?php endif; ?>
      <?php if ($location): ?>
        <p class="an-video__location"><?php echo esc_html($location); ?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if ($video_url): ?>
    <div class="an-video__media">
      <video
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        aria-hidden="true"
        class="an-video__asset"
        <?php if ($poster_url): ?>poster="<?php echo esc_url($poster_url); ?>"<?php endif; ?>>
        <source src="<?php echo esc_url($video_url); ?>">
      </video>
    </div>
  <?php elseif ($poster_url): ?>
    <div class="an-video__media">
      <img class="an-video__asset" src="<?php echo esc_url($poster_url); ?>" alt="" loading="lazy">
    </div>
  <?php endif; ?>
</div>
