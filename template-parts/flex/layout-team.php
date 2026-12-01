<?php if (have_rows('members')): ?>
  <div class="team">
    <div class="team__members">
      <?php while (have_rows('members')): the_row(); ?>
        <?php
        $name = get_sub_field('name');
        $role = get_sub_field('role');
        $bio = get_sub_field('bio');
        $image = (int) get_sub_field('image');
        ?>
        <article class="team__member<?php echo $image ? '' : ' team__member--no-image'; ?>">
          <?php if ($image): ?>
            <div class="team__portrait">
              <?php echo wp_get_attachment_image($image, 'medium_large', false, ['class' => 'team__image', 'alt' => $name ?: '', 'loading' => 'lazy']); ?>
            </div>
          <?php endif; ?>
          <div class="team__content">
            <?php if ($name): ?>
              <h2 class="team__name"><?php echo esc_html($name); ?></h2>
            <?php endif; ?>
            <?php if ($role): ?>
              <p class="team__role"><?php echo esc_html($role); ?></p>
            <?php endif; ?>
            <?php if ($bio): ?>
              <p class="team__bio"><?php echo nl2br(esc_html($bio)); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
  </div>
<?php endif; ?>
