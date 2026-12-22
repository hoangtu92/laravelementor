# WordPress API used by Elementor

What a host has to provide besides hooks. Matched by name against WordPress core; method calls and calls through variables are not counted. Generated file, do not edit.

**418 functions** from 58 core files, **31 classes**, **15 `$wpdb` members**.

## Functions by core file

| Core file | Count | Functions (call sites) |
|---|---|---|
| wp-includes/functions.php | 49 | `wp_json_encode` (109), `wp_die` (45), `wp_send_json_error` (32), `wp_delete_file` (24), `wp_send_json_success` (22), `_doing_it_wrong` (20), `wp_parse_args` (17), `wp_upload_dir` (14), `status_header` (13), `wp_normalize_path` (10), `wp_mkdir_p` (9), `date_i18n` (6), `wp_check_filetype` (4), `wp_get_referer` (3), `maybe_unserialize` (3), `remove_query_arg` (3), `mysql2date` (3), `nocache_headers` (3), `wp_nonce_field` (2), `get_allowed_mime_types` (2), `_deprecated_file` (2), `wp_suspend_cache_invalidation` (2), `size_format` (2), `wp_allowed_protocols` (2), `_deprecated_function` (2), `wp_raise_memory_limit` (2), `wp_list_pluck` (2), `wp_is_uuid` (2), `wp_is_writable` (2), `wp_is_numeric_array` (2), `wp_is_serving_rest_request` (1), `wp_ob_end_flush_all` (1), `wp_send_json` (1), `wp_filter_object_list` (1), `wp_is_stream` (1), `wp_get_mime_types` (1), `is_serialized` (1), `get_status_header_desc` (1), `wp_check_filetype_and_ext` (1), `wp_unique_filename` (1), `wp_get_upload_dir` (1), `wp_get_raw_referer` (1), `wp_upload_bits` (1), `_default_wp_die_handler` (1), `wp_get_nocache_headers` (1), `_deprecated_hook` (1), `wp_parse_list` (1), `wp_generate_uuid4` (1), `wp_get_image_mime` (1) |
| wp-includes/post.php | 37 | `get_post_meta` (80), `get_post_type_object` (20), `delete_post_meta` (19), `wp_get_attachment_url` (18), `get_post_type` (16), `wp_update_post` (15), `clean_post_cache` (14), `post_type_exists` (12), `get_attached_file` (11), `post_type_supports` (10), `wp_delete_post` (9), `wp_insert_post` (9), `get_post_types_by_support` (6), `wp_get_attachment_metadata` (6), `wp_count_posts` (6), `delete_post_meta_by_key` (5), `wp_update_attachment_metadata` (4), `wp_set_post_terms` (3), `get_page_by_path` (3), `add_post_meta` (3), `get_post_mime_type` (3), `is_post_publicly_viewable` (3), `wp_delete_attachment` (2), `get_post_status_object` (2), `set_post_thumbnail` (2), `is_post_type_hierarchical` (2), `wp_get_post_parent_id` (2), `wp_insert_attachment` (2), `add_post_type_support` (2), `delete_post_thumbnail` (1), `is_sticky` (1), `stick_post` (1), `use_block_editor_for_post` (1), `get_extended` (1), `is_post_status_viewable` (1), `wp_get_attachment_caption` (1), `get_post_field` (1) |
| wp-includes/formatting.php | 29 | `esc_html` (222), `esc_attr` (196), `esc_url` (141), `sanitize_text_field` (89), `sanitize_key` (47), `wp_unslash` (34), `trailingslashit` (32), `esc_url_raw` (29), `wp_slash` (27), `wp_strip_all_tags` (27), `untrailingslashit` (16), `sanitize_title` (6), `sanitize_user` (4), `sanitize_email` (4), `wp_specialchars_decode` (3), `wp_check_invalid_utf8` (3), `shortcode_unautop` (2), `sanitize_html_class` (2), `sanitize_textarea_field` (2), `wpautop` (1), `wp_make_link_relative` (1), `wptexturize` (1), `force_balance_tags` (1), `map_deep` (1), `wp_trim_words` (1), `human_time_diff` (1), `wp_sprintf` (1), `wp_basename` (1), `esc_sql` (1) |
| wp-includes/general-template.php | 22 | `get_bloginfo` (60), `checked` (6), `language_attributes` (3), `selected` (3), `wp_get_document_title` (3), `wp_head` (2), `get_the_date` (2), `get_the_modified_date` (2), `wp_login_url` (1), `add_thickbox` (1), `get_the_modified_time` (1), `the_modified_time` (1), `wp_editor` (1), `get_post_time` (1), `get_the_generator` (1), `get_the_archive_description` (1), `get_post_datetime` (1), `bloginfo` (1), `wp_body_open` (1), `get_header` (1), `get_footer` (1), `get_post_timestamp` (1) |
| wp-includes/plugin.php | 19 | `add_action` (633), `apply_filters` (329), `add_filter` (279), `do_action` (190), `remove_filter` (34), `remove_action` (24), `remove_all_actions` (11), `did_action` (10), `remove_all_filters` (4), `has_action` (4), `plugin_dir_path` (3), `has_filter` (2), `plugin_basename` (2), `current_action` (1), `register_activation_hook` (1), `register_uninstall_hook` (1), `current_filter` (1), `do_action_ref_array` (1), `apply_filters_ref_array` (1) |
| wp-includes/pluggable.php | 16 | `wp_create_nonce` (47), `wp_verify_nonce` (21), `wp_safe_redirect` (18), `wp_get_current_user` (18), `check_admin_referer` (13), `check_ajax_referer` (12), `wp_generate_password` (11), `wp_rand` (7), `is_user_logged_in` (6), `get_user_by` (5), `get_userdata` (5), `wp_redirect` (3), `wp_set_current_user` (3), `wp_salt` (2), `wp_validate_redirect` (1), `get_avatar` (1) |
| wp-includes/l10n.php | 13 | `esc_html__` (4187), `__` (770), `esc_attr__` (115), `esc_html_x` (88), `is_rtl` (79), `esc_html_e` (6), `esc_attr_e` (4), `get_user_locale` (3), `_x` (3), `switch_to_locale` (2), `_n` (2), `translate_user_role` (1), `determine_locale` (1) |
| wp-includes/load.php | 13 | `is_wp_error` (305), `absint` (34), `is_admin` (34), `is_multisite` (21), `wp_doing_ajax` (14), `wp_doing_cron` (4), `get_current_blog_id` (4), `is_ssl` (4), `is_network_admin` (2), `wp_convert_hr_to_bytes` (2), `wp_get_server_protocol` (1), `is_login` (1), `wp_get_mu_plugins` (1) |
| wp-includes/http.php | 13 | `wp_parse_url` (39), `wp_remote_retrieve_response_code` (19), `wp_remote_retrieve_body` (15), `wp_remote_get` (11), `wp_safe_remote_get` (9), `wp_http_validate_url` (5), `wp_safe_remote_post` (4), `wp_remote_retrieve_header` (4), `wp_remote_post` (3), `wp_safe_remote_request` (2), `wp_remote_retrieve_response_message` (1), `wp_remote_retrieve_headers` (1), `wp_remote_request` (1) |
| wp-includes/taxonomy.php | 13 | `term_exists` (12), `get_terms` (7), `get_object_taxonomies` (4), `wp_get_object_terms` (4), `get_taxonomy` (4), `wp_insert_term` (4), `wp_delete_term` (4), `taxonomy_exists` (3), `wp_set_object_terms` (3), `wp_defer_term_counting` (2), `register_taxonomy` (2), `_get_term_hierarchy` (1), `add_term_meta` (1) |
| wp-includes/rest-api.php | 12 | `register_rest_route` (50), `rest_url` (19), `rest_ensure_response` (6), `rest_sanitize_boolean` (5), `rest_get_server` (4), `get_rest_url` (3), `rest_do_request` (3), `rest_authorization_required_code` (2), `rest_validate_value_from_schema` (2), `wp_is_rest_endpoint` (1), `rest_validate_json_schema_pattern` (1), `rest_sanitize_value_from_schema` (1) |
| wp-includes/media.php | 12 | `wp_get_attachment_image_src` (10), `wp_get_attachment_image` (5), `get_intermediate_image_sizes` (3), `wp_enqueue_media` (2), `wp_get_attachment_image_url` (2), `image_resize_dimensions` (2), `wp_get_image_editor` (2), `wp_max_upload_size` (2), `wp_image_editor_supports` (1), `wp_get_attachment_image_srcset` (1), `wp_get_additional_image_sizes` (1), `wp_high_priority_element_flag` (1) |
| wp-includes/link-template.php | 11 | `admin_url` (101), `home_url` (41), `set_url_scheme` (5), `site_url` (5), `plugins_url` (3), `get_privacy_policy_url` (2), `get_preview_post_link` (1), `get_edit_post_link` (1), `get_dashboard_url` (1), `get_delete_post_link` (1), `network_home_url` (1) |
| wp-includes/theme.php | 11 | `wp_get_theme` (29), `switch_theme` (8), `get_theme_mod` (2), `set_theme_mod` (2), `is_customize_preview` (2), `current_theme_supports` (2), `get_stylesheet_directory` (1), `get_template_directory_uri` (1), `get_template_directory` (1), `wp_is_block_theme` (1), `is_child_theme` (1) |
| wp-includes/query.php | 10 | `is_singular` (12), `setup_postdata` (9), `get_queried_object_id` (3), `get_query_var` (2), `is_feed` (1), `is_404` (1), `is_home` (1), `set_query_var` (1), `have_posts` (1), `the_post` (1) |
| wp-includes/option.php | 9 | `delete_option` (49), `delete_transient` (28), `get_site_transient` (5), `set_site_transient` (4), `update_site_option` (2), `delete_site_transient` (2), `delete_site_option` (1), `register_setting` (1), `get_site_option` (1) |
| wp-includes/functions.wp-scripts.php | 8 | `wp_enqueue_script` (86), `wp_register_script` (60), `wp_set_script_translations` (34), `wp_localize_script` (24), `wp_add_inline_script` (10), `wp_script_is` (4), `wp_dequeue_script` (4), `wp_scripts` (1) |
| wp-admin/includes/plugin.php | 8 | `add_submenu_page` (7), `remove_submenu_page` (3), `add_menu_page` (3), `is_network_only_plugin` (2), `settings_fields` (2), `get_plugin_data` (1), `remove_menu_page` (1), `is_plugin_active_for_network` (1) |
| wp-includes/revision.php | 8 | `wp_is_post_revision` (6), `wp_is_post_autosave` (5), `wp_delete_post_revision` (4), `wp_get_post_revisions` (4), `wp_revisions_enabled` (3), `wp_get_post_autosave` (2), `wp_save_post_revision` (2), `wp_get_post_revision` (1) |
| wp-includes/functions.wp-styles.php | 6 | `wp_enqueue_style` (58), `wp_register_style` (31), `wp_dequeue_style` (6), `wp_add_inline_style` (5), `wp_styles` (4), `wp_print_styles` (2) |
| wp-includes/kses.php | 6 | `wp_kses_post` (54), `wp_kses` (9), `wp_kses_post_deep` (2), `wp_kses_allowed_html` (2), `wp_filter_post_kses` (1), `wp_kses_bad_protocol` (1) |
| wp-includes/meta.php | 6 | `update_metadata` (16), `get_metadata` (9), `delete_metadata` (5), `register_meta` (5), `metadata_exists` (4), `is_protected_meta` (2) |
| wp-includes/cron.php | 6 | `wp_clear_scheduled_hook` (5), `wp_next_scheduled` (4), `wp_schedule_event` (3), `wp_unschedule_event` (1), `spawn_cron` (1), `wp_schedule_single_event` (1) |
| wp-includes/post-template.php | 5 | `get_the_id` (24), `get_the_title` (15), `post_password_required` (8), `get_the_excerpt` (2), `the_content` (1) |
| wp-includes/user.php | 5 | `get_user_option` (8), `update_user_option` (3), `delete_user_option` (1), `wp_create_user` (1), `wp_insert_user` (1) |
| wp-admin/includes/file.php | 5 | `wp_tempnam` (4), `wp_filesystem` (4), `download_url` (2), `get_home_path` (1), `copy_dir` (1) |
| wp-includes/cache.php | 5 | `wp_cache_flush` (5), `wp_cache_delete` (4), `wp_cache_set` (2), `wp_cache_add_non_persistent_groups` (1), `wp_cache_get` (1) |
| wp-includes/shortcodes.php | 4 | `do_shortcode` (7), `get_shortcode_regex` (1), `strip_shortcodes` (1), `add_shortcode` (1) |
| wp-includes/blocks.php | 4 | `has_blocks` (4), `do_blocks` (2), `parse_blocks` (1), `render_block` (1) |
| wp-admin/includes/template.php | 4 | `submit_button` (2), `add_settings_section` (1), `add_settings_field` (1), `do_settings_fields` (1) |
| wp-includes/nav-menu.php | 4 | `wp_get_nav_menus` (1), `wp_update_nav_menu_item` (1), `wp_get_nav_menu_items` (1), `get_nav_menu_locations` (1) |
| wp-includes/comment.php | 4 | `wp_defer_comment_counting` (2), `wp_filter_comment` (1), `wp_insert_comment` (1), `add_comment_meta` (1) |
| wp-includes/template.php | 4 | `get_page_template` (1), `get_single_template` (1), `get_singular_template` (1), `get_index_template` (1) |
| wp-admin/includes/post.php | 3 | `wp_check_post_lock` (3), `wp_set_post_lock` (2), `wp_create_post_autosave` (1) |
| wp-includes/embed.php | 3 | `_wp_oembed_get_object` (1), `wp_oembed_get` (1), `wp_embed_defaults` (1) |
| wp-includes/abilities-api.php | 3 | `wp_get_abilities` (2), `wp_register_ability` (2), `wp_register_ability_category` (2) |
| wp-includes/post-thumbnail-template.php | 2 | `get_the_post_thumbnail_url` (11), `get_post_thumbnail_id` (3) |
| wp-includes/admin-bar.php | 2 | `show_admin_bar` (2), `is_admin_bar_showing` (2) |
| wp-includes/ms-blogs.php | 2 | `switch_to_blog` (6), `restore_current_blog` (6) |
| wp-includes/rewrite.php | 2 | `flush_rewrite_rules` (2), `url_to_postid` (1) |
| wp-admin/includes/media.php | 2 | `media_handle_sideload` (2), `media_sideload_image` (1) |
| wp-includes/category-template.php | 2 | `wp_dropdown_categories` (1), `get_the_terms` (1) |
| wp-includes/author-template.php | 1 | `get_the_author_meta` (6) |
| wp-includes/media-template.php | 1 | `wp_print_media_templates` (1) |
| wp-includes/script-loader.php | 1 | `wp_print_footer_scripts` (1) |
| wp-admin/includes/dashboard.php | 1 | `wp_add_dashboard_widget` (1) |
| wp-includes/ms-site.php | 1 | `get_sites` (5) |
| wp-admin/includes/user.php | 1 | `get_editable_roles` (2) |
| wp-includes/feed.php | 1 | `get_bloginfo_rss` (5) |
| wp-admin/includes/import.php | 1 | `wp_import_cleanup` (1) |
| wp-includes/deprecated.php | 1 | `wp_slash_strings_only` (3) |
| wp-admin/includes/image.php | 1 | `wp_generate_attachment_metadata` (2) |
| wp-includes/class-pop3.php | 1 | `stripos` (9) |
| wp-includes/capabilities.php | 1 | `is_super_admin` (2) |
| wp-includes/widgets.php | 1 | `dynamic_sidebar` (1) |
| wp-includes/sitemaps.php | 1 | `get_sitemap_url` (1) |
| wp-includes/cache-compat.php | 1 | `wp_cache_flush_runtime` (3) |
| wp-admin/includes/theme.php | 1 | `get_page_templates` (1) |

## Classes

| Class | Uses | Core file |
|---|---|---|
| `WP_Error` | 386 | wp-includes/class-wp-error.php |
| `WP_Http` | 183 | wp-includes/class-wp-http.php |
| `WP_REST_Server` | 86 | wp-includes/rest-api/class-wp-rest-server.php |
| `WP_Query` | 36 | wp-includes/class-wp-query.php |
| `WP_REST_Response` | 33 | wp-includes/rest-api/class-wp-rest-response.php |
| `WP_Post` | 19 | wp-includes/class-wp-post.php |
| `WP_Ajax_Upgrader_Skin` | 6 | wp-admin/includes/class-wp-ajax-upgrader-skin.php |
| `Theme_Upgrader` | 5 | wp-admin/includes/class-theme-upgrader.php |
| `Plugin_Upgrader` | 4 | wp-admin/includes/class-plugin-upgrader.php |
| `_WP_Editors` | 3 | wp-includes/class-wp-editor.php |
| `WP_REST_Request` | 3 | wp-includes/rest-api/class-wp-rest-request.php |
| `WP_Filesystem_Direct` | 3 | wp-admin/includes/class-wp-filesystem-direct.php |
| `Automatic_Upgrader_Skin` | 2 | wp-admin/includes/class-automatic-upgrader-skin.php |
| `WP_User_Query` | 2 | wp-includes/class-wp-user-query.php |
| `WP_Scripts` | 2 | wp-includes/class-wp-scripts.php |
| `WP_Styles` | 2 | wp-includes/class-wp-styles.php |
| `WP_REST_Controller` | 2 | wp-includes/rest-api/endpoints/class-wp-rest-controller.php |
| `WP_HTML_Tag_Processor` | 2 | wp-includes/html-api/class-wp-html-tag-processor.php |
| `WP_Textdomain_Registry` | 1 | wp-includes/class-wp-textdomain-registry.php |
| `WP_Meta_Query` | 1 | wp-includes/class-wp-meta-query.php |
| `WP_Importer` | 1 | wp-admin/includes/class-wp-importer.php |
| `WP_Embed` | 1 | wp-includes/class-wp-embed.php |
| `WP_Image_Editor_Imagick` | 1 | wp-includes/class-wp-image-editor-imagick.php |
| `WP_Image_Editor_GD` | 1 | wp-includes/class-wp-image-editor-gd.php |
| `Plugin_Upgrader_Skin` | 1 | wp-admin/includes/class-plugin-upgrader-skin.php |
| `WP_HTTP_Response` | 1 | wp-includes/class-wp-http-response.php |
| `WP_HTTP_Requests_Response` | 1 | wp-includes/class-wp-http-requests-response.php |
| `WP_Term` | 1 | wp-includes/class-wp-term.php |
| `WP_Ability` | 1 | wp-includes/abilities-api/class-wp-ability.php |
| `WP_HTML_Processor` | 1 | wp-includes/html-api/class-wp-html-processor.php |
| `WP_HTTP_Proxy` | 1 | wp-includes/class-wp-http-proxy.php |

## `$wpdb` members

| Member | Uses |
|---|---|
| `prepare` | 16 |
| `postmeta` | 15 |
| `query` | 12 |
| `get_results` | 9 |
| `get_col` | 8 |
| `posts` | 7 |
| `esc_like` | 5 |
| `get_var` | 5 |
| `options` | 3 |
| `sitemeta` | 3 |
| `update` | 2 |
| `get_row` | 2 |
| `prefix` | 2 |
| `last_error` | 1 |
| `delete` | 1 |
