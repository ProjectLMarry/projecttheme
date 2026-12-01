<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'program_content_october':
      get_template_part('template-parts/flex/layout', 'program-content-october'); break;

    case 'about_section':
      get_template_part('template-parts/flex/layout', 'about-section'); break;

    case 'header_homepage':
      get_template_part('template-parts/flex/layout', 'header-homepage'); break;

    case 'trenn_linie':
      get_template_part('template-parts/flex/layout', 'trenn-linie'); break;

    case 'hp_event_card':
      get_template_part('template-parts/flex/layout', 'hp-event-card'); break;

    case 'hp_footer':
      get_template_part('template-parts/flex/layout', 'hp-footer'); break;

    case 'kp_sports':
      get_template_part('template-parts/flex/layout', 'kp-sports'); break;

    case 'kursplan_header':
      get_template_part('template-parts/flex/layout', 'kursplan-header'); break;

    case 'an_header':
      get_template_part('template-parts/flex/layout', 'an-header'); break;

    case 'an_video':
      get_template_part('template-parts/flex/layout', 'an-video'); break;

    case 'an_infos':
      get_template_part('template-parts/flex/layout', 'an-infos'); break;

    case 'bu_header':
      get_template_part('template-parts/flex/layout', 'bu-header'); break;

    case 'bu_info':
      get_template_part('template-parts/flex/layout', 'bu-info'); break;

    case 'team':
      get_template_part('template-parts/flex/layout', 'team'); break;

    case 'kon_map':
      get_template_part('template-parts/flex/layout', 'kon-map'); break;

    case 'kon_info':
      get_template_part('template-parts/flex/layout', 'kon-info'); break;

    case 'kp_dates':
      get_template_part('template-parts/flex/layout', 'kp-dates'); break;

    case 'kp_breaker':
      get_template_part('template-parts/flex/layout', 'kp-breaker'); break;

    case 'kp_xtra':
      get_template_part('template-parts/flex/layout', 'kp-xtra'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;