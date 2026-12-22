# WordPress hooks Elementor listens to

The host (our bridge) has to fire these, or the callbacks never run. "dynamic" and "elementor_*" names are left out here.

236 unique names, 463 call sites. Generated file, do not edit.

## other

| Hook | Type | Registered at |
|---|---|---|
| `_wp_put_post_revision` | action | modules/history/revisions-manager.php:392 |
| `activated_plugin` | action | core/files/manager.php:260<br>modules/agents/module.php:185<br>modules/markdown-render/module.php:61<br>+1 more |
| `add_menu_classes` | filter | app/app.php:344<br>core/admin/editor-one-menu/elementor-one-menu-manager.php:49<br>modules/promotions/module.php:73 |
| `add_option_aioseo_options` | action | modules/agents/module.php:165 |
| `add_option_rank_math_modules` | action | modules/agents/module.php:163 |
| `add_option_wpseo` | action | modules/agents/module.php:161 |
| `add_option_{$feature_option_key}` | action | core/experiments/manager.php:113 |
| `add_option_{$option_name}` | action | includes/settings/settings.php:468 |
| `add_option_{$option}` | action | modules/agents/module.php:157 |
| `added_option` | action | modules/atomic-widgets/styles/cache-validity/cache-validity-item.php:47 |
| `added_post_meta` | action | modules/atomic-widgets/utils/custom-attributes-trust.php:18<br>modules/promotions/conversion-banner.php:54 |
| `admin_action_activate` | action | core/admin/admin-notices.php:859 |
| `admin_action_elementor` | action | core/editor/editor.php:597 |
| `admin_action_elementor_edit_website_redirect` | action | core/admin/admin.php:1054 |
| `admin_action_elementor_new_post` | action | core/admin/admin.php:1052 |
| `admin_action_elementor_site_settings_redirect` | action | core/admin/admin.php:1053 |
| `admin_action_install-plugin` | action | core/admin/admin-notices.php:858 |
| `admin_bar_menu` | action | core/debug/inspector.php:28<br>includes/maintenance-mode.php:343<br>modules/floating-buttons/module.php:204<br>+1 more |
| `admin_body_class` | filter | core/admin/admin.php:1045<br>modules/apps/module.php:34<br>modules/editor-one/components/sidebar-navigation-handler.php:32 |
| `admin_enqueue_scripts` | action | app/modules/import-export/module.php:476<br>app/modules/import-export-customization/module.php:493<br>core/admin/admin.php:960<br>+18 more |
| `admin_footer` | action | core/admin/feedback.php:56<br>core/common/app.php:49<br>includes/template-library/sources/local.php:1815<br>+1 more |
| `admin_footer-{$hooks[ static::PAGE_ID ]}` | action | modules/element-manager/module.php:65 |
| `admin_footer_text` | filter | core/admin/admin.php:1046 |
| `admin_head` | action | core/admin/admin.php:959<br>core/admin/admin.php:972<br>core/admin/admin.php:1013<br>+6 more |
| `admin_init` | action | app/app.php:347<br>app/modules/import-export/module.php:464<br>app/modules/onboarding/module.php:554<br>+14 more |
| `admin_menu` | action | app/modules/onboarding/module.php:546<br>core/admin/editor-one-menu/elementor-one-menu-manager.php:37<br>core/admin/editor-one-menu/elementor-one-menu-manager.php:39<br>+9 more |
| `admin_notices` | action | core/admin/admin-notices.php:857<br>core/base/db-upgrades-manager.php:228<br>core/base/db-upgrades-manager.php:256<br>+3 more |
| `admin_post_elementor_do_pro_install` | action | modules/pro-install/module.php:27 |
| `admin_post_elementor_revert_kit` | action | app/modules/import-export/module.php:474 |
| `admin_post_elementor_rollback` | action | includes/settings/tools.php:210 |
| `admin_post_elementor_set_admin_notice_viewed` | action | includes/user.php:70 |
| `admin_post_elementor_site_clear_cache` | action | includes/settings/tools.php:206 |
| `admin_print_footer_scripts-index.php` | action | modules/promotions/pointers/birthday.php:19<br>modules/promotions/pointers/promotional-pointer.php:19 |
| `admin_print_scripts-edit.php` | action | includes/compatibility.php:233 |
| `admin_print_scripts-toplevel_page_elementor` | action | core/admin/editor-one-menu/elementor-one-menu-manager.php:54 |
| `admin_print_scripts-{$hooks[ $page_id ]}` | action | modules/agents/module.php:260 |
| `admin_print_scripts-{$hooks[ static::PAGE_ID ]}` | action | modules/element-manager/module.php:64 |
| `admin_title` | filter | includes/template-library/sources/local.php:1812 |
| `all_admin_notices` | action | includes/template-library/sources/local.php:1813 |
| `allowed_options` | filter | core/experiments/manager.php:1050 |
| `allowed_redirect_hosts` | filter | modules/promotions/module.php:120 |
| `autoptimize_filter_noptimize` | filter | includes/compatibility.php:149 |
| `before_delete_post` | action | core/kits/manager.php:484<br>modules/agents/module.php:181<br>modules/usage/module.php:605 |
| `body_class` | filter | includes/frontend.php:222<br>includes/maintenance-mode.php:148<br>modules/mcp/site-flag.php:28 |
| `bulk_actions-edit-elementor_library` | filter | includes/template-library/sources/local.php:1829 |
| `bulk_actions-edit-product` | filter | modules/ai/module.php:1520 |
| `cli_init` | action | modules/wp-cli/module.php:54 |
| `cron_schedules` | filter | core/base/background-process/wp-background-process.php:70 |
| `current_screen` | action | core/admin/admin.php:1056<br>core/admin/admin.php:1057<br>core/admin/admin.php:1058<br>+6 more |
| `deactivated_plugin` | action | core/files/manager.php:261<br>modules/agents/module.php:186<br>modules/markdown-render/module.php:62<br>+1 more |
| `delete_attachment` | action | includes/managers/image.php:216 |
| `delete_option__elementor_pro_license_v2_data` | action | modules/atomic-widgets/styles/atomic-widget-styles.php:43 |
| `deleted_option` | action | modules/atomic-widgets/styles/cache-validity/cache-validity-item.php:49 |
| `deleted_post` | action | core/files/manager.php:218<br>modules/atomic-widgets/styles/atomic-widget-styles.php:31<br>modules/default-styles/atomic-default-styles.php:31<br>+3 more |
| `deleted_post_{self::CPT}` | action | modules/landing-pages/module.php:489 |
| `deprecated_file_trigger_error` | filter | modules/safe-mode/module.php:454 |
| `display_post_states` | filter | core/admin/admin.php:1040<br>includes/template-library/sources/local.php:1817 |
| `duplicate_post_excludelist_filter` | filter | includes/compatibility.php:285 |
| `duplicate_post_post_copy` | action | includes/compatibility.php:297 |
| `edit_form_after_title` | action | core/admin/admin.php:1037<br>modules/history/revisions-manager.php:398 |
| `edit_post_content` | filter | modules/history/revisions-manager.php:397 |
| `edit_user_profile_update` | action | modules/ai/preferences.php:29 |
| `enqueue_block_editor_assets` | action | modules/ai/module.php:126<br>modules/gutenberg/module.php:151<br>modules/wc-product-editor/module.php:16 |
| `extra_plugin_headers` | filter | modules/compatibility-tag/base-module.php:124 |
| `get_footer` | action | modules/image-loading-optimization/module.php:57 |
| `get_header` | action | modules/image-loading-optimization/module.php:54 |
| `get_post_metadata` | filter | modules/mcp/preview/public-preview-handler.php:126 |
| `get_the_excerpt` | filter | includes/frontend.php:173<br>includes/frontend.php:174 |
| `gettext` | filter | includes/rollback.php:170 |
| `handle_bulk_actions-edit-elementor_library` | filter | includes/template-library/sources/local.php:1830 |
| `heartbeat_received` | filter | includes/heartbeat.php:119<br>modules/components/component-lock-manager.php:26 |
| `heartbeat_settings` | filter | app/app.php:104<br>core/editor/editor.php:153 |
| `http_api_curl` | action | modules/mcp/media/remote-image-fetcher.php:256 |
| `http_request_timeout` | filter | core/utils/import-export/wp-import.php:213 |
| `https_ssl_verify` | filter | includes/tracker.php:150 |
| `image_downsize` | filter | includes/libraries/bfi-thumb/bfi-thumb.php:775 |
| `image_resize_dimensions` | filter | includes/libraries/bfi-thumb/bfi-thumb.php:730 |
| `image_sideload_extensions` | filter | modules/ai/module.php:1314 |
| `import_post_meta_key` | filter | core/utils/import-export/wp-import.php:210 |
| `in_admin_header` | action | modules/admin-top-bar/module.php:134<br>modules/editor-one/components/sidebar-navigation-handler.php:31<br>modules/editor-one/components/top-bar-handler.php:26<br>+1 more |
| `in_plugin_update_message-{$this->get_plugin_name()}` | action | modules/compatibility-tag/base-module.php:128 |
| `in_plugin_update_message-{ELEMENTOR_PLUGIN_BASE}` | action | core/admin/admin.php:1060 |
| `init` | action | core/admin/editor-one-menu/elementor-one-menu-manager.php:36<br>includes/compatibility.php:35<br>includes/plugin.php:829<br>+7 more |
| `load-{$hooks[ static::PAGE_ID ]}` | action | core/common/modules/connect/admin.php:119 |
| `load_script_textdomain_relative_path` | filter | core/utils/assets-translation-loader.php:45 |
| `manage_posts_extra_tablenav` | action | includes/template-library/sources/local.php:1836 |
| `manage_{Landing_Pages_Module::CPT}_posts_columns` | action | modules/landing-pages/module.php:494 |
| `manage_{Landing_Pages_Module::CPT}_posts_custom_column` | action | modules/landing-pages/module.php:502 |
| `manage_{self::CPT}_posts_columns` | action | includes/template-library/sources/local.php:1825 |
| `manage_{self::CPT}_posts_custom_column` | action | includes/template-library/sources/local.php:1826 |
| `manage_{static::CPT_FLOATING_BUTTONS}_posts_columns` | action | modules/floating-buttons/module.php:184 |
| `manage_{static::CPT_FLOATING_BUTTONS}_posts_custom_column` | action | modules/floating-buttons/module.php:197 |
| `mcp_adapter_default_server_config` | filter | modules/mcp/utils/pro-features-server-instructions.php:16 |
| `mcp_adapter_init` | action | modules/mcp/module.php:179 |
| `oembed_result` | filter | includes/widgets/audio.php:276 |
| `page_row_actions` | filter | core/documents-manager.php:88 |
| `parse_query` | action | includes/template-library/sources/local.php:1819 |
| `parse_request` | action | modules/agents/components/readability/markdown-endpoint.php:75<br>modules/mcp/preview/public-preview-handler.php:29 |
| `personal_options` | action | modules/ai/preferences.php:21 |
| `personal_options_update` | action | modules/ai/preferences.php:25 |
| `pll_copy_post_metas` | filter | includes/compatibility.php:254 |
| `plugin_action_links_{$plugin_file}` | filter | modules/safe-mode/module.php:520 |
| `plugin_action_links_{ELEMENTOR_PLUGIN_BASE}` | filter | core/admin/admin.php:1042 |
| `plugin_row_meta` | filter | core/admin/admin.php:1043<br>modules/safe-mode/mu-plugin/elementor-safe-mode.php:115 |
| `plugins_loaded` | action | docs/data/base/v2/house-full-example/elementor-rest-api-example.php:9<br>examples/example-plugin/example-plugin.php:27 |
| `post_row_actions` | filter | core/documents-manager.php:87<br>includes/template-library/sources/local.php:1814 |
| `post_type_link` | filter | modules/landing-pages/module.php:444 |
| `posts_results` | filter | modules/mcp/preview/public-preview-handler.php:127 |
| `posts_search` | filter | modules/wp-rest/classes/post-query.php:142 |
| `pre_determine_locale` | filter | core/utils/force-locale.php:76 |
| `pre_get_posts` | action | modules/landing-pages/module.php:450 |
| `pre_handle_404` | filter | modules/landing-pages/module.php:455 |
| `pre_http_request` | filter | modules/mcp/media/remote-image-fetcher.php:257 |
| `pre_option_active_plugins` | filter | modules/safe-mode/mu-plugin/elementor-safe-mode.php:69 |
| `pre_option_elementor_experiment-floating-buttons` | filter | includes/compatibility.php:49 |
| `pre_option_elementor_experiment-link-in-bio` | filter | includes/compatibility.php:50 |
| `pre_option_permalink_structure` | filter | core/base/document.php:1040 |
| `pre_option_stylesheet` | filter | modules/safe-mode/mu-plugin/elementor-safe-mode.php:73 |
| `pre_option_template` | filter | modules/safe-mode/mu-plugin/elementor-safe-mode.php:77 |
| `pre_post_update` | action | core/utils/document/document-mutator.php:306 |
| `pre_redirect_guess_404_permalink` | filter | modules/landing-pages/module.php:358 |
| `pre_set_site_transient_update_plugins` | filter | core/admin/canary-deployment.php:190<br>includes/beta-testers.php:128 |
| `pre_update_option_elementor_safe_mode` | filter | modules/safe-mode/module.php:523 |
| `replace_editor` | filter | core/editor/editor.php:604 |
| `rest_api_init` | action | app/modules/import-export-customization/data/controller.php:22<br>core/common/modules/connect/module.php:89<br>core/common/modules/events-manager/rest-api/events-proxy-rest-api.php:27<br>+28 more |
| `rest_authentication_errors` | filter | core/common/modules/events-manager/rest-api/events-proxy-rest-api.php:28 |
| `rest_post_dispatch` | filter | modules/agents/components/discovery/link-headers.php:84 |
| `rest_pre_dispatch` | filter | includes/template-library/sources/local.php:1946 |
| `rest_pre_serve_request` | filter | core/common/modules/events-manager/rest-api/events-proxy-rest-api.php:29 |
| `rest_prepare_application_password` | filter | modules/ai/site-planner-connect/module.php:17 |
| `restrict_manage_posts` | action | includes/template-library/sources/local.php:1822 |
| `robots_txt` | filter | modules/agents/robots-txt-handler.php:85 |
| `sanitize_option_{self::OPTION}` | filter | modules/agents/agent-ready-settings.php:68 |
| `save_post` | action | core/admin/admin.php:1038<br>includes/template-library/sources/local.php:1816<br>modules/agents/module.php:178<br>+1 more |
| `script_loader_tag` | filter | includes/preview.php:124<br>modules/editor-one/classes/top-bar-locale-assets.php:15 |
| `send_headers` | action | modules/agents/components/discovery/link-headers.php:83 |
| `show_admin_bar` | filter | core/editor/editor.php:123<br>includes/preview.php:112 |
| `shutdown` | action | core/base/background-process/wp-background-process.php:86<br>core/base/db-upgrades-manager.php:251 |
| `switch_blog` | action | modules/agents/module.php:192<br>modules/agents/module.php:193 |
| `switch_theme` | action | core/files/manager.php:262<br>modules/agents/module.php:184<br>modules/markdown-render/module.php:63 |
| `template_include` | filter | modules/cloud-library/render-mode-preview.php:27<br>modules/page-templates/module.php:419<br>modules/safe-mode/module.php:456 |
| `template_redirect` | action | app/modules/kit-library/module.php:119<br>core/editor/editor.php:598<br>includes/frontend.php:165<br>+12 more |
| `terms_clauses` | filter | modules/wp-rest/classes/term-query.php:128 |
| `the_content` | filter | includes/frontend.php:324<br>includes/frontend.php:1536<br>includes/preview.php:119<br>+1 more |
| `the_preview` | filter | modules/mcp/preview/public-preview-handler.php:128 |
| `theme_{$post_type}_templates` | filter | modules/page-templates/module.php:122 |
| `transition_post_status` | action | core/utils/document/document-mutator.php:307<br>modules/usage/module.php:604 |
| `trashed_post` | action | modules/agents/module.php:179 |
| `untrashed_post` | action | modules/agents/module.php:180 |
| `update_option__elementor_pro_license_v2_data` | action | modules/atomic-widgets/styles/atomic-widget-styles.php:36 |
| `update_option_aioseo_options` | action | modules/agents/module.php:166 |
| `update_option_blogdescription` | action | core/kits/manager.php:492<br>modules/agents/components/discovery/openapi-spec.php:64 |
| `update_option_blogname` | action | core/kits/manager.php:488<br>modules/agents/components/discovery/openapi-spec.php:63 |
| `update_option_elementor_allow_tracking` | action | includes/tracker.php:51 |
| `update_option_elementor_element_cache_ttl` | action | core/files/manager.php:265 |
| `update_option_elementor_font_display` | action | includes/settings/settings.php:472 |
| `update_option_elementor_maintenance_mode_mode` | action | includes/maintenance-mode.php:330 |
| `update_option_home` | action | core/files/manager.php:222<br>modules/agents/components/discovery/openapi-spec.php:65 |
| `update_option_permalink_structure` | action | modules/agents/components/discovery/openapi-spec.php:62 |
| `update_option_rank_math_modules` | action | modules/agents/module.php:164 |
| `update_option_siteurl` | action | core/files/manager.php:226<br>modules/agents/components/discovery/openapi-spec.php:66 |
| `update_option_wpseo` | action | modules/agents/module.php:162 |
| `update_option_{$feature_option_key}` | action | core/experiments/manager.php:114 |
| `update_option_{$option_name}` | action | includes/settings/settings.php:469 |
| `update_option_{$option}` | action | modules/agents/module.php:158 |
| `update_option_{Kits_Manager::OPTION_ACTIVE}` | action | modules/design-system-sync/module.php:43 |
| `update_post_metadata` | filter | core/utils/document/document-mutator.php:308<br>modules/page-templates/module.php:423 |
| `updated_option` | action | modules/atomic-widgets/styles/cache-validity/cache-validity-item.php:48 |
| `updated_post_meta` | action | modules/atomic-widgets/utils/custom-attributes-trust.php:19<br>modules/promotions/conversion-banner.php:55 |
| `upgrader_process_complete` | action | core/files/manager.php:263 |
| `upload_mimes` | filter | core/files/uploads-manager.php:771 |
| `user_has_cap` | filter | core/documents-manager.php:89 |
| `views_edit-{self::CPT}` | filter | includes/template-library/sources/local.php:1833 |
| `woocommerce_coming_soon_exclude` | filter | modules/mcp/preview/woocommerce-preview-fixtures.php:38 |
| `woocommerce_create_pages` | filter | app/modules/import-export/module.php:486<br>app/modules/import-export-customization/module.php:501 |
| `woocommerce_persistent_cart_enabled` | filter | modules/mcp/preview/woocommerce-preview-fixtures.php:78 |
| `woocommerce_product_tabs` | filter | includes/compatibility.php:158 |
| `woocommerce_set_cookie_enabled` | filter | modules/mcp/preview/woocommerce-preview-fixtures.php:77 |
| `wp_abilities_api_categories_init` | action | modules/agents/components/webmcp/webmcp-browser-tools.php:76<br>modules/mcp/module.php:182 |
| `wp_abilities_api_init` | action | modules/agents/components/webmcp/webmcp-browser-tools.php:78<br>modules/mcp/module.php:185 |
| `wp_ajax_elementor-ai-get-product-images` | action | modules/ai/module.php:121 |
| `wp_ajax_elementor-ai-set-product-images` | action | modules/ai/module.php:122 |
| `wp_ajax_elementor_ajax` | action | core/common/modules/ajax/module.php:82 |
| `wp_ajax_elementor_clear_cache` | action | includes/settings/tools.php:205 |
| `wp_ajax_elementor_deactivate_feedback` | action | core/admin/feedback.php:30 |
| `wp_ajax_elementor_element_manager_get_admin_app_data` | action | modules/element-manager/ajax.php:25 |
| `wp_ajax_elementor_element_manager_get_widgets_usage` | action | modules/element-manager/ajax.php:27 |
| `wp_ajax_elementor_element_manager_save_disabled_elements` | action | modules/element-manager/ajax.php:26 |
| `wp_ajax_elementor_get_images_details` | action | includes/managers/image.php:213 |
| `wp_ajax_elementor_js_log` | action | core/logger/manager.php:297 |
| `wp_ajax_elementor_library_direct_actions` | action | includes/template-library/manager.php:77 |
| `wp_ajax_elementor_recreate_kit` | action | includes/settings/tools.php:208 |
| `wp_ajax_elementor_replace_url` | action | includes/settings/tools.php:207 |
| `wp_ajax_elementor_reset_library` | action | includes/api.php:373 |
| `wp_ajax_elementor_send_clicks` | action | modules/floating-buttons/module.php:104 |
| `wp_ajax_elementor_set_admin_notice_viewed` | action | includes/user.php:69 |
| `wp_ajax_elementor_system_info_download_file` | action | modules/system-info/module.php:128 |
| `wp_ajax_nopriv_elementor_send_clicks` | action | modules/floating-buttons/module.php:105 |
| `wp_ajax_nopriv_{$this->identifier}` | action | core/base/background-process/wp-async-request.php:68 |
| `wp_ajax_{$this->identifier}` | action | core/base/background-process/wp-async-request.php:67 |
| `wp_ajax_{self::AJAX_ACTION}` | action | modules/promotions/conversion-banner.php:38 |
| `wp_ajax_{self::NEEDS_UPDATE_OPTION}_upgrade` | action | includes/managers/icons.php:610 |
| `wp_check_filetype_and_ext` | filter | core/files/uploads-manager.php:774 |
| `wp_content_img_tag` | filter | modules/image-loading-optimization/module.php:50 |
| `wp_creating_autosave` | action | modules/history/revisions-manager.php:393 |
| `wp_dashboard_setup` | action | core/admin/admin.php:1049 |
| `wp_enqueue_media` | action | modules/ai/module.php:115 |
| `wp_enqueue_scripts` | action | core/common/app.php:41<br>core/common/app.php:46<br>core/editor/editor.php:149<br>+12 more |
| `wp_footer` | action | core/common/app.php:50<br>core/editor/editor.php:139<br>core/editor/editor.php:140<br>+9 more |
| `wp_get_attachment_link` | filter | includes/widgets/image-gallery.php:494<br>includes/widgets/wordpress.php:285 |
| `wp_handle_sideload_prefilter` | filter | core/files/uploads-manager.php:773<br>modules/ai/module.php:1313 |
| `wp_handle_upload_prefilter` | filter | core/files/uploads-manager.php:772 |
| `wp_head` | action | core/editor/editor.php:132<br>core/editor/editor.php:133<br>core/editor/editor.php:134<br>+8 more |
| `wp_image_editors` | filter | includes/libraries/bfi-thumb/bfi-thumb.php:101 |
| `wp_import_post_meta` | filter | includes/compatibility.php:41 |
| `wp_lazy_loading_enabled` | filter | modules/image-loading-optimization/module.php:45 |
| `wp_link_query` | filter | core/editor/editor.php:602 |
| `wp_link_query_args` | filter | core/editor/editor.php:601 |
| `wp_php_error_args` | filter | app/modules/import-export/processes/import.php:185<br>app/modules/import-export-customization/processes/import.php:199 |
| `wp_prepare_attachment_for_js` | filter | core/files/file-types/svg.php:244 |
| `wp_print_footer_scripts` | action | app/modules/onboarding/module.php:547<br>modules/mcp/preview/woocommerce-preview-fixtures.php:80 |
| `wp_privacy_personal_data_erasers` | filter | core/common/modules/event-tracker/personal-data.php:81 |
| `wp_refresh_nonces` | filter | includes/heartbeat.php:120 |
| `wp_restore_post_revision` | action | modules/history/revisions-manager.php:388 |
| `wp_save_post_revision_check_for_changes` | filter | modules/history/revisions-manager.php:58<br>modules/mcp/abilities/utils/document-revision-snapshots.php:98 |
| `wp_save_post_revision_post_has_changed` | filter | core/base/document.php:2120 |
| `wp_should_output_buffer_template_for_enhancement` | filter | includes/frontend.php:177 |
| `wp_sitemaps_post_types` | filter | includes/template-library/sources/local.php:1844 |
| `wp_trash_post` | action | core/kits/manager.php:480 |
| `wp_update_attachment_metadata` | filter | core/files/file-types/svg.php:243 |
| `wpmu_new_blog` | action | includes/maintenance.php:104 |
| `wpseo_accessible_post_types` | filter | includes/compatibility.php:139 |
| `wpseo_sitemap_exclude_post_type` | filter | includes/compatibility.php:140 |
| `wpseo_sitemaps_supported_post_types` | filter | includes/compatibility.php:138 |
| `wxr_export_skip_postmeta` | filter | core/files/manager.php:220 |
| `wxr_importer.pre_process.post_meta` | filter | includes/compatibility.php:42 |
