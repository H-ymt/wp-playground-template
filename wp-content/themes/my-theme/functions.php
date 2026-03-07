<?php

declare(strict_types=1);

function my_theme_enqueue_assets(): void
{
  $theme_uri = get_template_directory_uri();
  $theme_dir = get_template_directory();

  $css_file = $theme_dir . "/dist/main.css";
  if (file_exists($css_file)) {
    wp_enqueue_style(
      "my-theme-style",
      $theme_uri . "/dist/main.css",
      [],
      (string) filemtime($css_file),
    );
  }
}
add_action("wp_enqueue_scripts", "my_theme_enqueue_assets");
