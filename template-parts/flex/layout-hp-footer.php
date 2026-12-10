<?php
$use_options = isset($args['source']) && $args['source'] === 'options';
$brand = $use_options ? (get_field('brand', 'option') ?: 'TSV MATRIX') : get_sub_field('brand');
$address = $use_options ? (get_field('address', 'option') ?: 'Tanz Haus Graz Lagergasse 57 8020 Graz') : get_sub_field('address');
$instagram = $use_options ? get_field('instagram_link', 'option') : get_sub_field('instagram_link');
$imprint = $use_options ? get_field('imprint_link', 'option') : get_sub_field('imprint_link');

$instagram = is_array($instagram) ? $instagram : [];
$imprint = is_array($imprint) ? $imprint : [];

$instagram_url = ($instagram['url'] ?? '') ?: 'https://www.instagram.com/tsvmatrix/';
$instagram_target = $instagram['target'] ?? '_self';
$instagram_label = $instagram['title'] ?? __('Instagram', 'projecttheme');
$imprint_url = $imprint['url'] ?? '';
$imprint_target = $imprint['target'] ?? '_self';
$imprint_label = ($imprint['title'] ?? '') ?: __('Imprint', 'projecttheme');
?>
<?php if ($brand || $address): ?>
  <div class="hp-footer__contact">
    <?php if ($brand): ?>
      <p class="hp-footer__brand"><?php echo esc_html($brand); ?></p>
    <?php endif; ?>
    <?php if ($address): ?>
      <p class="hp-footer__address"><?php echo esc_html($address); ?></p>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div aria-hidden="true"></div>
<?php endif; ?>

<div class="hp-footer__social">
  <a
    class="hp-footer__instagram"
    href="<?php echo esc_url($instagram_url); ?>"
    target="<?php echo esc_attr($instagram_target); ?>"
    aria-label="<?php echo esc_attr($instagram_label ?: __('Instagram', 'projecttheme')); ?>"
    <?php if ($instagram_target === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>
  >
    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
      <rect x="3" y="3" width="18" height="18" rx="5"></rect>
      <circle cx="12" cy="12" r="4"></circle>
      <circle class="hp-footer__instagram-dot" cx="17.5" cy="6.5" r="1"></circle>
    </svg>
  </a>
</div>

<div class="hp-footer__legal">

          <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-footer',
            'menu_id'        => 'menu-footer',
            'menu_class'     => 'footer-menu site-footer__menu',
            'container_class' => 'footer-menu-container',
          )
        );
        ?>
</div>
