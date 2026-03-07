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

/**
 * Livereload for development.
 *
 * Polls a REST API endpoint for file timestamp changes and reloads the page.
 */
function my_theme_get_file_timestamps(): array
{
  $theme_dir = get_template_directory();
  $files = glob($theme_dir . "/*.php") ?: [];
  $css_file = $theme_dir . "/dist/main.css";
  if (file_exists($css_file)) {
    $files[] = $css_file;
  }

  $timestamps = [];
  foreach ($files as $file) {
    clearstatcache(true, $file);
    $timestamps[basename($file)] = (int) filemtime($file);
  }

  return $timestamps;
}

function my_theme_register_livereload_endpoint(): void
{
  register_rest_route("my-theme/v1", "/timestamps", [
    "methods" => "GET",
    "callback" => function (): WP_REST_Response {
      return new WP_REST_Response(my_theme_get_file_timestamps());
    },
    "permission_callback" => "__return_true",
  ]);
}
add_action("rest_api_init", "my_theme_register_livereload_endpoint");

function my_theme_livereload(): void
{
  if (wp_get_environment_type() !== "development") {
    return;
  }

  $timestamps = my_theme_get_file_timestamps();
  $json = wp_json_encode($timestamps);
  $endpoint = esc_url(rest_url("my-theme/v1/timestamps"));
  ?>
  <script>
  (function() {
    var last = <?php echo $json; ?>;
    setInterval(function() {
      var xhr = new XMLHttpRequest();
      xhr.open('GET', '<?php echo $endpoint; ?>');
      xhr.onload = function() {
        if (xhr.status === 200) {
          var current = JSON.parse(xhr.responseText);
          if (JSON.stringify(current) !== JSON.stringify(last)) {
            window.location.reload();
          }
        }
      };
      xhr.send();
    }, 1000);
  })();
  </script>
  <?php
}
add_action("wp_footer", "my_theme_livereload");
