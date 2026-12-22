# PHP filters fired by Elementor

Extension points your Laravel code can hook into. `{...}` marks a runtime part of the name.

292 unique names, 330 call sites. Generated file, do not edit.

## dynamic

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `{$filter_name}` | `$promotion_data` |  | core/utils/promotions/filtered-promotions-manager.php:32 |
| `{$hook}` | `$args` |  | modules/dev-tools/deprecation.php:366 |
| `{$replacement_hook}` | `$templates` |  | core/breakpoints/manager.php:535 |
| `{$this->identifier}_cron_interval` | `5` |  | core/base/background-process/wp-background-process.php:468<br>core/base/background-process/wp-background-process.php:471<br>core/base/background-task.php:309 |
| `{$this->identifier}_default_time_limit` | `20` |  | core/base/background-process/wp-background-process.php:439 |
| `{$this->identifier}_memory_exceeded` | `$return` |  | core/base/background-process/wp-background-process.php:406 |
| `{$this->identifier}_queue_lock_time` | `$lock_duration` |  | core/base/background-process/wp-background-process.php:284 |
| `{$this->identifier}_time_exceeded` | `$return` |  | core/base/background-process/wp-background-process.php:446 |

## elementor

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/allowed_html_wrapper_tags` | `self::ALLOWED_HTML_WRAPPER_TAGS` | Allowed HTML wrapper tags. | includes/utils.php:939 |
| `elementor/environment` | `'production'` |  | modules/editor-one/components/top-bar-handler.php:67 |

## elementor/admin

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin/create_new_post/allowed_protected_meta_keys` | `[ '_elementor_source', Floating_Buttons_Module::FLOATING_ELEMENTS_TYPE_META_KEY, ]` |  | core/admin/admin.php:856 |
| `elementor/admin/create_new_post/meta` | `$meta` |  | core/admin/admin.php:732 |
| `elementor/admin/dashboard_overview_widget/footer_actions` | `$additions_actions` | Dashboard widget footer actions. | core/admin/admin.php:673 |
| `elementor/admin/homescreen_promotion_tier` | `$tier` |  | modules/home/transformations/base/transformations-abstract.php:42 |
| `elementor/admin/localize_settings` | `$settings` | Localize settings. | core/admin/admin.php:1108 |
| `elementor/admin/show_beta_tester` | `$display_beta_tester` | Filter to allow override the display of the beta tester. | includes/settings/tools.php:483 |

## elementor/admin-top-bar

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin-top-bar/is-active` | `Admin::is_elementor_admin_page( $current_screen ), $current_screen` |  | modules/admin-top-bar/module.php:114 |

## elementor/admin_menu

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin_menu/custom_promotion` | `[ 'upgrade_text' => $upgrade_text ]` |  | modules/promotions/admin-menu-items/go-pro-promotion-item.php:39 |

## elementor/agents

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/agents/agent_skills` | `$document, $home` |  | modules/agents/components/discovery/well-known/agent-skills.php:80 |
| `elementor/agents/agent_skills/entries` | `$skills, self::ABILITY_CATEGORY` |  | modules/agents/components/discovery/well-known/agent-skills.php:110 |
| `elementor/agents/api_catalog` | `$catalog, $linkset, $home` |  | modules/agents/components/discovery/well-known/api-catalog.php:116 |
| `elementor/agents/ard_catalog/entries` | `$built_in_entries, $home` | Filter the ARD catalog entries before serialisation. Each entry's type must match the media type its url actually serves. | modules/agents/components/discovery/well-known/ard-catalog.php:97 |
| `elementor/agents/ard_catalog/is_applicable` | `true` | Gates the ARD catalog, e.g. when another plugin publishes its own. | modules/agents/components/discovery/well-known/ard-catalog.php:78 |
| `elementor/agents/ard_manifest` | `$manifest, $home` | Filter the ARD manifest before serialisation. | modules/agents/components/discovery/well-known/ard-manifest.php:65 |
| `elementor/agents/auth_md_content` | `$markdown, $home` | Filter the Auth.md content before serving. | modules/agents/components/discovery/well-known/auth-md.php:106 |
| `elementor/agents/features` | `$this->features` |  | modules/agents/classes/feature-registry.php:28 |
| `elementor/agents/link_headers/emit_mcp_card` | `false` | Fires when the MCP server card is available. | modules/agents/components/discovery/link-headers.php:185<br>modules/agents/components/discovery/well-known/auth-md.php:110<br>modules/agents/components/discovery/well-known/mcp-server-card.php:34<br>+1 more |
| `elementor/agents/llms_full/posts_per_type` | `self::LLMS_FULL_POSTS_PER_TYPE, $post_type` |  | modules/agents/content-generator.php:448 |
| `elementor/agents/llms_txt/cache_max_age` | `self::DEFAULT_CACHE_MAX_AGE` | Filters how long (in seconds) clients and shared caches may reuse the served llms files without revalidating. | modules/agents/module.php:1235 |
| `elementor/agents/llms_txt/cache_ttl` | `self::DEFAULT_TTL` | Filters how long the generated llms files are cached in the database. | modules/agents/llms-cache.php:107 |
| `elementor/agents/llms_txt/post_types` | `$post_types` | Filters the post types that can be included in llms.txt. | modules/agents/content-generator.php:380 |
| `elementor/agents/llms_txt/seo_plugin_owner` | `$owner` |  | modules/agents/classes/seo-llms-txt-detector.php:28 |
| `elementor/agents/markdown/coverage` | `'all', $post` | Filter the extraction coverage mode. | modules/agents/components/readability/content-extractor.php:152 |
| `elementor/agents/markdown/enable_rendered_fallback` | `false` |  | modules/agents/components/readability/extractors/rendered-extractor.php:33 |
| `elementor/agents/markdown/extractors` | `$defaults` | Filter the list of content extractors. | modules/agents/components/readability/content-extractor.php:63 |
| `elementor/agents/mcp_server/is_active` | `false` | Gates the skills index on the MCP server being active. The MCP component sets this via filter when it initialises. | modules/agents/components/discovery/well-known/agent-skills.php:50<br>modules/agents/components/discovery/well-known/api-catalog.php:47<br>modules/agents/components/discovery/well-known/api-catalog.php:79<br>+2 more |
| `elementor/agents/oauth/scopes` | `[]` | Empty by default — no OAuth scopes are defined until the OAuth module (Phase 1.1) registers real ones. | modules/agents/components/discovery/well-known/agent-skills.php:120<br>modules/agents/components/discovery/well-known/oauth-authorization-server.php:93<br>modules/agents/components/discovery/well-known/oauth-protected-resource.php:92 |
| `elementor/agents/oauth_authorization_server` | `$document, $home` |  | modules/agents/components/discovery/well-known/oauth-authorization-server.php:83 |
| `elementor/agents/oauth_authorization_server/authorization_endpoint` | `rest_url( 'elementor/agents/oauth/authorize' )` |  | modules/agents/components/discovery/well-known/oauth-authorization-server.php:57 |
| `elementor/agents/oauth_authorization_server/is_applicable` | `false` |  | modules/agents/components/discovery/well-known/auth-md.php:169<br>modules/agents/components/discovery/well-known/oauth-authorization-server.php:40 |
| `elementor/agents/oauth_authorization_server/token_endpoint` | `rest_url( 'elementor/agents/oauth/token' )` |  | modules/agents/components/discovery/well-known/auth-md.php:175<br>modules/agents/components/discovery/well-known/oauth-authorization-server.php:49 |
| `elementor/agents/oauth_protected_resource` | `$document, $home` | Filter the OAuth protected resource metadata. | modules/agents/components/discovery/well-known/oauth-protected-resource.php:80 |
| `elementor/agents/scanner/api_url` | `self::DEFAULT_API_URL` | Filters the scan service endpoint used by the Agent Ready scanner. | modules/agents/classes/scanner-client.php:82 |
| `elementor/agents/scanner/site_url` | `home_url( '/' )` | Filters the site URL sent to the scan service. | modules/agents/classes/scanner-client.php:91 |
| `elementor/agents/scanner/timeout` | `self::DEFAULT_TIMEOUT` | Filters how long (in seconds) to wait for the scan service to finish a scan. | modules/agents/classes/scanner-client.php:100 |
| `elementor/agents/webmcp/business_info` | `$info` | Filters the business details returned by the WebMCP business information tool. SEO and business plugins can use it to provide or correct the data. | modules/agents/components/webmcp/tools/query-business-info.php:110 |
| `elementor/agents/webmcp/is_applicable` | `false` |  | modules/agents/components/discovery/well-known/webmcp-manifest.php:45 |
| `elementor/agents/webmcp/is_cron_disabled` | `defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON` | Filters whether WP-Cron is assumed not to run on this site. Sites that set DISABLE_WP_CRON but trigger wp-cron.php from a system cron can return false. | modules/agents/components/webmcp/business-info-extractor.php:118 |
| `elementor/agents/webmcp/is_tool_relevant` | `true, $ability_name` | Filters whether a built-in WebMCP tool is relevant for this site right now. Irrelevant tools are not exposed to agents and are reported as irrelevant to the admin. Only Elementor's own tools are exposed, so this filter can hide tools but not add them. | modules/agents/components/webmcp/webmcp-browser-tools.php:294 |
| `elementor/agents/webmcp/site_structure` | `$structure` | Filters the site structure returned by the WebMCP site structure tool. Use it to add utility links such as terms or contact pages. | modules/agents/components/webmcp/tools/get-site-structure.php:79 |
| `elementor/agents/webmcp_manifest` | `$manifest, $home` | Filter the WebMCP manifest. The WebMCP module appends its tool descriptors here. | modules/agents/components/discovery/well-known/webmcp-manifest.php:65 |
| `elementor/agents/well_known/cache_max_age` | `self::CACHE_TTL` |  | modules/agents/components/discovery/well-known/abstract-well-known-endpoint.php:219 |

## elementor/announcements

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/announcements/raw_announcements` | `$raw_announcements` |  | modules/announcements/module.php:98 |
| `elementor/announcements/trigger_object` | `false, $trigger` |  | modules/announcements/classes/utils.php:22 |

## elementor/api

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/api/get_templates/body_args` | `$body_args` | API: Template body args. | core/common/modules/connect/apps/library.php:50 |

## elementor/atomic

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/atomic/dynamic_tags/select_control_groups` | `$groups, $control, $tag` |  | modules/atomic-widgets/dynamic-tags/dynamic-tags-editor-config.php:272 |
| `elementor/atomic/dynamic_tags/select_control_options` | `$options, $control, $tag` |  | modules/atomic-widgets/dynamic-tags/dynamic-tags-editor-config.php:202<br>modules/atomic-widgets/dynamic-tags/dynamic-tags-editor-config.php:255 |
| `elementor/atomic/form/email_action_count` | `1` |  | modules/atomic-widgets/elements/atomic-form/atomic-form.php:634 |

## elementor/atomic-widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/atomic-widgets/controls` | `$this->define_atomic_controls(), $this` |  | modules/atomic-widgets/elements/base/has-atomic-base.php:220 |
| `elementor/atomic-widgets/font-awesome-7/editor-config` | `$config` | Filters the Font Awesome 7 icon library editor config. | modules/atomic-widgets/props-resolver/font-awesome-7-icon-resolver.php:60 |
| `elementor/atomic-widgets/font-awesome-7/filter-items` | `$items` | Filters the icon library filter items. | modules/atomic-widgets/props-resolver/font-awesome-7-icon-resolver.php:130 |
| `elementor/atomic-widgets/font-awesome-7/json-base-path` | `self::JSON_BASE_PATH, $file_name` |  | modules/atomic-widgets/props-resolver/font-awesome-7-icon-resolver.php:168<br>modules/atomic-widgets/props-resolver/icon-catalog.php:94<br>modules/atomic-widgets/props-resolver/icon-catalog.php:119 |
| `elementor/atomic-widgets/font-awesome-7/json-base-url` | `$default_url, $resolved_file_name` |  | modules/atomic-widgets/props-resolver/font-awesome-7-icon-resolver.php:192 |
| `elementor/atomic-widgets/font-awesome-7/json-files` | `self::ALLOWED_JSON_FILES` |  | modules/atomic-widgets/props-resolver/font-awesome-7-icon-resolver.php:147 |
| `elementor/atomic-widgets/icon/custom-libraries` | `[], $options` |  | modules/atomic-widgets/props-resolver/icon-libraries.php:10 |
| `elementor/atomic-widgets/icon/is-renderable` | `false, $library, $value` |  | modules/atomic-widgets/props-resolver/icon-libraries.php:28 |
| `elementor/atomic-widgets/icon/library-values` | `$default, $library` |  | modules/atomic-widgets/props-resolver/icon-libraries.php:22 |
| `elementor/atomic-widgets/icon/svg-html` | `'', $icon` | Filters inline SVG markup for an icon library value not handled by Core, including Font Awesome values that Core's bundled catalog cannot resolve. | modules/atomic-widgets/props-resolver/transformers/icon-transformer.php:75 |
| `elementor/atomic-widgets/icons/search-index-path` | `$path` | Filters the absolute path to the icon search index JSON file. | modules/atomic-widgets/props-resolver/icon-catalog.php:113 |
| `elementor/atomic-widgets/icons/version-path` | `$path` | Filters the absolute path to the icon version JSON file. | modules/atomic-widgets/props-resolver/icon-catalog.php:138 |
| `elementor/atomic-widgets/import_warnings` | `self::$warnings, $replacements` |  | modules/atomic-widgets/utils/atomic-prop-remap.php:52 |
| `elementor/atomic-widgets/interactions/schema` | `static::get_interactions_schema()` |  | modules/interactions/schema/interactions-schema.php:13 |
| `elementor/atomic-widgets/llm-json-schema` | `$schema` |  | modules/mcp/abilities/utils/widget-context-helper.php:258 |
| `elementor/atomic-widgets/props-schema` | `$schema` |  | modules/atomic-widgets/elements/base/has-atomic-base.php:477 |
| `elementor/atomic-widgets/settings/transformers/classes` | `$value, $context` |  | modules/atomic-widgets/props-resolver/transformers/settings/classes-transformer.php:18 |
| `elementor/atomic-widgets/styles/schema` | `static::get_style_schema()` |  | modules/atomic-widgets/styles/style-schema.php:37 |
| `elementor/atomic-widgets/styles/transitions/allowed-properties` | `$core_properties` |  | modules/atomic-widgets/props-resolver/transformers/styles/transition-transformer.php:18 |

## elementor/atomic_widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/atomic_widgets/editor_data/element_styles` | `self::remove_custom_css_from_styles( $styles ), $styles` |  | modules/atomic-widgets/styles/atomic-widget-styles.php:130 |

## elementor/checklist

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/checklist/steps` | `$this->step_instances` |  | modules/checklist/steps-manager.php:183 |

## elementor/common

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/common/localize_settings` | `$config` | Localize common settings. | core/common/app.php:305 |

## elementor/connect

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/connect/additional-connect-info` | `$additional_info, $old_kit_library` | Additional connect info. | app/modules/kit-library/connect/kit-library.php:68<br>core/common/modules/connect/apps/base-app.php:418 |

## elementor/controls

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/controls/animations/additional_animations` | `$additional_animations` | Entrance animations. | includes/controls/animation.php:76 |
| `elementor/controls/exit-animations/additional_animations` | `$additional_animations` | Exit animations. | includes/controls/exit-animation.php:58 |
| `elementor/controls/hover_animations/additional_animations` | `$additional_animations` | Hover animations. | includes/controls/hover-animation.php:73 |

## elementor/core

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/core/admin/homescreen` | `$assets_data` |  | modules/home/api.php:17 |
| `elementor/core/admin/notices` | `[]` | Admin notices. | core/admin/admin-notices.php:53 |
| `elementor/core/admin/notifications` | `$notifications` |  | modules/notifications/api.php:41 |
| `elementor/core/files/generate_css/batch_size` | `100` |  | core/files/manager.php:352 |

## elementor/css-file

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/css-file/dynamic/should_enqueue` | `true, $post_id` |  | core/dynamic-tags/manager.php:533 |

## elementor/divider

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/divider/styles/additional_styles` | `$additional_styles` | Additional Styles. | includes/widgets/divider.php:131 |

## elementor/document

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/document/config` | `$additional_config, $this->get_main_id()` | Additional document configuration. | core/base/document.php:776 |
| `elementor/document/element/replace_id` | `$element_data` |  | core/base/document.php:1691<br>core/utils/document/document-mutator.php:397<br>includes/template-library/sources/base.php:280 |
| `elementor/document/load/data` | `$data, $this` | Filters document elements data after loading. | core/base/document.php:1127<br>includes/frontend.php:1161 |
| `elementor/document/panel_category_keep_promotion` | `false, $index, $promotion` |  | core/base/document.php:238 |
| `elementor/document/related_posts` | `[], $pid` |  | modules/global-classes/atomic-global-styles.php:113 |
| `elementor/document/save/data` | `$data, $this` | Document save data. | core/base/document.php:836 |
| `elementor/document/urls/all_post_type` | `$url, $this` | Document "display all post type" URL. | core/base/document.php:529 |
| `elementor/document/urls/edit` | `$url, $this` | Document edit url. | core/base/document.php:1023 |
| `elementor/document/urls/exit_to_dashboard` | `$url, $this` | Document "exit to dashboard" URL. | core/base/document.php:498 |
| `elementor/document/urls/main_dashboard` | `$url, $this` | Document "Main Dashboard" URL. | core/base/document.php:552 |
| `elementor/document/urls/preview` | `$url, $this` | Document preview URL. | core/base/document.php:1059 |
| `elementor/document/urls/wp_preview` | `$url, $this` | Document "WordPress preview" URL. | core/base/document.php:476 |
| `elementor/document/wrapper_attributes` | `$attributes, $this` |  | core/base/document.php:440 |

## elementor/documents

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/documents/ajax_save/conflict` | `null, $document, $request` | Documents ajax save conflict. | core/documents-manager.php:540 |
| `elementor/documents/ajax_save/return_data` | `$return_data, $document` | Returned documents ajax saved data. | core/documents-manager.php:605 |
| `elementor/documents/get/post_id` | `$post_id` | Retrieve document post ID. | core/documents-manager.php:195 |

## elementor/editor

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/editor/ajax_actions` | `[ 'elementor', // Templates 'elementor_get_templates', 'elementor_save_template', 'elementor_get_template', 'elementor_delete_template', 'elementor_import_template', 'elementor_library_direct_actions', ]` |  | core/editor/editor.php:259 |
| `elementor/editor/localize_settings` | `$client_env` | Localize editor settings. | core/editor/loader/editor-scripts-settings.php:176 |
| `elementor/editor/panel/get_pro_details` | `[ 'link' => 'https://go.elementor.com/pro-widgets/', 'message' => __( 'Get more with Elementor Pro', 'elementor' ), 'button_text' => __( 'Upgrade Now', 'elementor' ), 'show_banner' => ! $has_pro, ]` |  | includes/editor-templates/panel-elements.php:30 |
| `elementor/editor/templates` | `$templates` |  | core/editor/loader/editor-loader.php:232 |
| `elementor/editor/use_document_isolation_policy` | `true` | Filters whether Elementor sends the Document-Isolation-Policy header on the editor screen and preview iframe. | core/editor/editor.php:645 |
| `elementor/editor/user/restrictions` | `$restrictions` | Editor user restrictions. | core/role-manager/role-manager.php:283 |
| `elementor/editor/v1/{$hook_suffix}` | `$value` |  | core/editor/loader/editor-loader.php:262 |
| `elementor/editor/v2/{$hook_suffix}` | `$value` |  | core/editor/loader/editor-loader.php:264 |
| `elementor/editor/{$hook_suffix}` | `$value` |  | core/editor/loader/editor-loader.php:261 |

## elementor/editor-one

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/editor-one/admin-edit-post-types` | `[]` |  | modules/editor-one/classes/menu-data-provider.php:252 |
| `elementor/editor-one/menu/custom_code_url` | `$default_url` |  | modules/editor-one/classes/menu-config.php:117 |
| `elementor/editor-one/menu/elementor_post_types` | `$default_values` |  | modules/editor-one/classes/menu-config.php:140 |
| `elementor/editor-one/menu/excluded_flyout_menu_level3_slugs` | `$default_slugs` |  | modules/editor-one/classes/menu-config.php:48 |
| `elementor/editor-one/menu/excluded_level3_slugs` | `$default_slugs` |  | modules/editor-one/classes/menu-config.php:40 |
| `elementor/editor-one/menu/excluded_level4_slugs` | `$default_slugs` |  | modules/editor-one/classes/menu-config.php:29 |
| `elementor/editor-one/menu/legacy_pro_mapping` | `$default_mapping` |  | modules/editor-one/classes/menu-config.php:90 |
| `elementor/editor-one/menu/legacy_slug_mapping` | `$default_mapping` |  | modules/editor-one/classes/menu-config.php:57 |
| `elementor/editor-one/menu/position_mapping` | `$default_mapping` |  | modules/editor-one/classes/menu-config.php:105 |
| `elementor/editor-one/menu/theme_builder_url` | `$url` |  | modules/editor-one/classes/menu-data-provider.php:187 |
| `elementor/editor-one/sidebar/config` | `$config` | Filters the Editor One sidebar configuration passed to the sidebar app. | modules/editor-one/components/sidebar-navigation-handler.php:115 |

## elementor/element

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/element/get_child_type` | `$child_type, $element_data, $this` | Element child type. | includes/base/element-base.php:1633 |
| `elementor/element/is_dynamic_content` | `false, $raw_data, $this` |  | includes/base/element-base.php:603 |
| `elementor/element/should_render_shortcode` | `false` |  | includes/base/element-base.php:587 |

## elementor/element_cache

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/element_cache/unique_id` | `''` |  | includes/base/element-base.php:485 |

## elementor/element_manager

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/element_manager/admin_app_data/additional_data` | `[]` |  | modules/element-manager/ajax.php:100 |

## elementor/events

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/events/ga4/api_secret` | `(string) ELEMENTOR_EDITOR_EVENTS_GA4_API_SECRET` |  | core/common/modules/events-manager/module.php:149 |
| `elementor/events/ga4/measurement_id` | `(string) ELEMENTOR_EDITOR_EVENTS_GA4_MEASUREMENT_ID` |  | core/common/modules/events-manager/module.php:153 |

## elementor/export

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/export/kit/export-result` | `[ 'manifest' => $export['manifest'], 'file' => base64_encode( $file ), ], $source, $export, $settings, $file, $file_size` |  | app/modules/import-export/module.php:796<br>app/modules/import-export-customization/data/routes/export.php:59 |

## elementor/extended_allowed_html_tags

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/extended_allowed_html_tags/{$tag}` | `self::EXTENDED_ALLOWED_HTML_TAGS[ $tag ]` |  | includes/utils.php:1028 |

## elementor/files

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/files/allow-file-type/{$file_extension}` | `$is_allowed` | Elementor File Type Allowed | core/files/uploads-manager.php:716 |
| `elementor/files/allow_unfiltered_upload` | `$enabled` | Allow Unfiltered Files Upload. | core/files/uploads-manager.php:192 |
| `elementor/files/base_dir` | `$dir` | Elementor files base directory. | core/files/base.php:77 |
| `elementor/files/base_url` | `$url` | Elementor files base URL. | core/files/base.php:116 |
| `elementor/files/css/property` | `$value, $css_property, $matches, $control` |  | core/files/css/base.php:381 |
| `elementor/files/css/selectors` | `$control, $value ?? [], $this` |  | core/files/css/base.php:359 |
| `elementor/files/file_name` | `$file_name, $this` | Elementor File Name | core/files/base.php:147 |
| `elementor/files/svg/allowed_attributes` | `$allowed_attributes` | Allowed attributes in SVG file. | core/utils/svg/svg-sanitizer.php:497 |
| `elementor/files/svg/allowed_elements` | `$allowed_elements` | Allowed elements in SVG file. | core/utils/svg/svg-sanitizer.php:591 |
| `elementor/files/temp-dir` | `$temp_dir` | Temp File Path | core/files/uploads-manager.php:409 |
| `elementor/files/temp-file-path` | `$temp_filename` | Temp File Path | core/files/uploads-manager.php:377 |
| `elementor/files/zip/extraction-directory` | `''` | Zip Extraction Directory | core/files/file-types/zip.php:90 |

## elementor/finder

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/finder/categories` | `$categories_data` | Finder categories. | core/common/modules/finder/module.php:126 |

## elementor/fonts

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/fonts/additional_fonts` | `$additional_fonts` | Additional fonts. | includes/fonts.php:122 |
| `elementor/fonts/groups` | `$font_groups` | Font groups. | includes/fonts.php:90 |

## elementor/frontend

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/frontend/admin_bar/settings` | `$settings` | Admin bar settings in the frontend. | modules/admin-bar/module.php:102 |
| `elementor/frontend/assets_url` | `$assets_url` | Frontend assets URL | includes/frontend.php:1419 |
| `elementor/frontend/builder_content/before_enqueue_css_file` | `$css_file` | Builder Content - Before Enqueue CSS File | includes/frontend.php:1197 |
| `elementor/frontend/builder_content/before_print_css` | `$with_css` | Builder Content - With CSS | includes/frontend.php:1217 |
| `elementor/frontend/builder_content_data` | `$data, $post_id` | Frontend builder content data. | includes/frontend.php:1173<br>includes/template-library/sources/local.php:739<br>modules/components/transformers/component-instance-transformer.php:59 |
| `elementor/frontend/google_font_subsets` | `$subsets` | Google font subsets. | includes/frontend.php:992 |
| `elementor/frontend/print_google_fonts` | `$print_google_fonts` | Print frontend google fonts. | includes/frontend.php:1042 |
| `elementor/frontend/the_content` | `$content` | Frontend content. | includes/frontend.php:1238<br>modules/components/transformers/component-instance-transformer.php:73 |
| `elementor/frontend/{$element_type}/should_render` | `$should_render, $this` | Should the element be rendered for frontend | includes/base/element-base.php:539 |

## elementor/generator_tag

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/generator_tag/capabilities` | `''` |  | modules/generator-tag/module.php:76 |
| `elementor/generator_tag/settings` | `[]` |  | modules/generator-tag/module.php:72 |

## elementor/global_classes

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/global_classes/extract_class_ids_from_post` | `$used_class_ids, $post_id` |  | modules/global-classes/global-classes-relations.php:290 |
| `elementor/global_classes/import/transform_snapshot` | `$snapshot, $import_mode, $result, $data` |  | modules/global-classes/utils/template-library-global-classes.php:48 |

## elementor/globals

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/globals/colors/items` | `$result` |  | core/editor/data/globals/endpoints/colors.php:41 |
| `elementor/globals/typography/items` | `$result` |  | core/editor/data/globals/endpoints/typography.php:60 |

## elementor/heartbeat

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/heartbeat/mutation_marker` | `null, $post_id` |  | includes/heartbeat.php:58 |

## elementor/icons_manager

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/icons_manager/additional_tabs` | `$additional_tabs` | Additional icon manager tabs. | includes/managers/icons.php:201 |
| `elementor/icons_manager/migration_allowed` | `$migration_allowed` | Is icon migration allowed. | includes/managers/icons.php:446 |
| `elementor/icons_manager/native` | `$initial_tabs` | Initial icon manager tabs. | includes/managers/icons.php:175 |

## elementor/image-loading-optimization

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/image-loading-optimization/min_priority_img_pixels` | `$this->min_priority_img_pixels` | Filter the minimum pixel threshold used to determine if an image should have fetchpriority="high" applied. | modules/image-loading-optimization/module.php:300 |

## elementor/image_size

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/image_size/get_attachment_image_html` | `$html, $settings, $image_size_key, $image_key` | Get Attachment Image HTML | includes/controls/groups/image-size.php:143 |

## elementor/import

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/import/get_default_settings_conflicts` | `[], $this->manifest['templates']` |  | app/modules/import-export/processes/import.php:688<br>app/modules/import-export-customization/processes/import.php:816 |
| `elementor/import/kit/result` | `[ 'file_url' => $file_url ]` |  | app/modules/import-export/module.php:649<br>app/modules/import-export-customization/data/routes/upload.php:56 |
| `elementor/import/kit/result/{$source}` | `[ 'kit_id' => $kit_id, 'source' => $source, ]` |  | app/modules/import-export/module.php:651<br>app/modules/import-export-customization/data/routes/upload.php:58 |
| `elementor/import/kit_thumbnail` | `'', $this->kit_id, $this->settings_referrer` |  | app/modules/import-export/processes/import.php:450<br>app/modules/import-export-customization/processes/import.php:464 |
| `elementor/import/stage_1/result` | `$result` |  | app/modules/import-export/module.php:702 |

## elementor/import-export

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/import-export/wp-cli/manifest_data` | `$manifest_data` | Import Export Manifest Data | app/modules/import-export/wp-cli.php:179<br>app/modules/import-export-customization/wp-cli.php:179 |

## elementor/import-export-customization

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/import-export-customization/elementor-content/post-types/customization` | `$elementor_post_types, $customization` |  | app/modules/import-export-customization/runners/export/elementor-content.php:44<br>app/modules/import-export-customization/runners/import/elementor-content.php:65 |
| `elementor/import-export-customization/export/elementor-content/query-args/customization` | `$query_args, $post_type, $customization` |  | app/modules/import-export-customization/runners/export/elementor-content.php:92 |
| `elementor/import-export-customization/export/site-settings/customization` | `null, $data, $customization, $this` |  | app/modules/import-export-customization/runners/export/site-settings.php:159 |
| `elementor/import-export-customization/export/taxonomies/customization` | `null, $data, $customization, $this` |  | app/modules/import-export-customization/runners/export/taxonomies.php:29 |
| `elementor/import-export-customization/export/templates/customization` | `null, $data, $customization, $this` |  | app/modules/import-export-customization/runners/export/templates.php:36 |
| `elementor/import-export-customization/export/templates_data` | `$export_data, $data, $customization` |  | app/modules/import-export-customization/runners/export/templates.php:101 |
| `elementor/import-export-customization/export/wp-content/query-args/customization` | `$exporter_args, $post_type, $customization` |  | app/modules/import-export-customization/runners/export/wp-content.php:95 |
| `elementor/import-export-customization/import/elementor-content/customization` | `null, $data, [], $customization ?? [], $this` |  | app/modules/import-export-customization/runners/import/elementor-content.php:107 |
| `elementor/import-export-customization/import/site-settings/customization` | `null, $data, $imported_data, $customization, $this` |  | app/modules/import-export-customization/runners/import/site-settings.php:105 |
| `elementor/import-export-customization/import/taxonomies/customization` | `null, $data, $imported_data, $customization, $this` |  | app/modules/import-export-customization/runners/import/taxonomies.php:59 |
| `elementor/import-export-customization/import/templates/customization` | `null, $data, $imported_data, $customization, $this` |  | app/modules/import-export-customization/runners/import/templates.php:39 |
| `elementor/import-export-customization/import/templates_result` | `$result, $data, $customization, $this` |  | app/modules/import-export-customization/runners/import/templates.php:66 |
| `elementor/import-export-customization/import/wp-content/query-args/customization` | `$args, $post_type, $customization` |  | app/modules/import-export-customization/runners/import/wp-content.php:78 |
| `elementor/import-export-customization/wp-content/post-types/customization` | `$post_types, $data, $customization` |  | app/modules/import-export-customization/runners/export/wp-content.php:32<br>app/modules/import-export-customization/runners/import/wp-content.php:106 |

## elementor/kit

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/kit/meta_to_preserve_on_kit_import` | `[]` |  | core/kits/manager.php:164 |

## elementor/kit-library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/kit-library/get-kits-data/args` | `$args` | Filters arguments for the request to the Kits API. | app/modules/kit-library/data/repository.php:210 |

## elementor/library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/library/full-data` | `$full_library_data` | Filter the full library data. | includes/template-library/manager.php:249 |

## elementor/maintenance_mode

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/maintenance_mode/is_login_page` | `$is_login_page` | Is login page | includes/maintenance-mode.php:123 |

## elementor/markdown

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/markdown/document_output` | `$output, $document` |  | modules/markdown-render/markdown-renderer.php:36 |
| `elementor/markdown/element_output` | `$markdown, $element, $element_data` |  | modules/markdown-render/markdown-renderer.php:122 |
| `elementor/markdown/should_serve` | `true, $post` | Allows external handlers (e.g. the Agents module) to serve the markdown response themselves and short-circuit this method. | modules/markdown-render/module.php:113 |

## elementor/mask_shapes

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/mask_shapes/additional_shapes` | `$additional_mask_shapes` | Additional mask shapes. | includes/widgets/common-base.php:272 |

## elementor/mcp

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/mcp/gated_ability_ids` | `self::GATED_IDS` |  | modules/mcp/utils/mcp-v4-gate.php:66 |
| `elementor/mcp/media/max_upload_bytes` | `$bytes` |  | modules/mcp/media/media-upload-config.php:67 |
| `elementor/mcp/pre_execute_guard` | `null, $input` |  | modules/mcp/abilities/abstract-ability.php:43 |
| `elementor/mcp/preview/query_vars` | `$query_vars, $post` | Filters the main query of a public preview request. | modules/mcp/preview/public-preview-handler.php:122 |

## elementor/modules

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/modules/editor-one/is_pro_module_enabled` | `false` |  | core/admin/editor-one-menu/elementor-one-menu-manager.php:58 |

## elementor/notifications

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/notifications/condition/{$condition['type']}` | `$result, $condition` | Filters the notification condition, whether to check the group or not. | modules/notifications/api.php:131 |

## elementor/onboarding

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/onboarding/account_screen_assets` | `is_array( $assets ) ? $assets : []` |  | app/modules/onboarding/account-screen-assets.php:56 |
| `elementor/onboarding/flow_assets` | `is_array( $assets ) ? $assets : []` |  | app/modules/onboarding/onboarding-flow-assets.php:58 |
| `elementor/onboarding/flow_config` | `$config` |  | app/modules/onboarding/onboarding-flow-assets.php:45 |
| `elementor/onboarding/is_elementor_pro_installed` | `$is_pro_installed` |  | app/modules/onboarding-new/module.php:301 |
| `elementor/onboarding/is_elementor_theme_active` | `$is_active` |  | app/modules/onboarding-new/module.php:310 |
| `elementor/onboarding/is_hello_theme_active` | `$is_active` |  | app/modules/onboarding-new/module.php:308 |
| `elementor/onboarding/site-name` | `$data['siteName']` | Onboarding Site Name | app/modules/onboarding/module.php:249 |
| `elementor/onboarding/steps` | `$steps` |  | app/modules/onboarding-new/module.php:296 |

## elementor/pro_setup_promotion

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/pro_setup_promotion/editor_assets` | `$assets` |  | modules/pro-setup-promotion/editor-assets.php:24 |
| `elementor/pro_setup_promotion/setup_state` | `$state` | Filter the resolved setup step before capability enforcement. Must not expose install/activate/connect to users who lack the required caps. | modules/pro-setup-promotion/setup-state.php:37<br>modules/pro-setup-promotion/setup-state.php:143 |

## elementor/remote

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/remote/library/data` | `$library_data` | Filters the library data to allow 3rd party extending the response data. | includes/api.php:238 |
| `elementor/remote/library/templates/request/body` | `[]` | Filters the body of the request to get library templates data. | includes/api.php:207 |
| `elementor/remote/library/templates/request/url` | `self::$api_library_info_url` | Filters the URL to get library templates data. | includes/api.php:219 |

## elementor/render_mode

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/render_mode/module` | `'page-templates'` |  | modules/page-templates/templates/canvas.php:39 |

## elementor/settings

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/settings/controls/checkbox_list_cpt/post_type_objects` | `$post_types_objects` | Filters the list of post type objects used by Elementor. | includes/settings/controls.php:199 |
| `elementor/settings/rollback` | `null, $version` | Filter to allow override the rollback process. Should return an instance of 'Rollback' class. | includes/settings/tools.php:168 |
| `elementor/settings/rollback/versions` | `[]` |  | includes/settings/tools.php:228 |
| `elementor/settings/tools/rollback/is_valid_rollback_version` | `$is_valid_rollback_version, $lowercase_version` | Is rollback version is valid. | includes/settings/tools.php:265 |
| `elementor/settings/{$settings_name}/success_response_data` | `$success_response_data, $id, $data` | Settings success response data. | core/settings/base/manager.php:152 |

## elementor/shapes

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/shapes/additional_shapes` | `$additional_shapes` | Additional shapes. | includes/shapes.php:265 |

## elementor/system-info

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/system-info/usage/settings` | `$usage` |  | modules/usage/module.php:572 |

## elementor/template

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/template/viewport_tag` | `$meta_tag, $context` | Viewport meta tag. | includes/utils.php:609 |

## elementor/template-library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/template-library/create_new_dialog_types` | `$types, $document_types` | Create new template library dialog types. | includes/admin-templates/new-template.php:43 |
| `elementor/template-library/get_template` | `$data` | Get template library template. | includes/template-library/sources/local.php:693 |
| `elementor/template-library/get_template_label_by_type` | `$template_label, $template_type` | Template label by template type. | includes/template-library/sources/local.php:1678 |
| `elementor/template-library/is_allowed_to_read_template` | `$can_read_template, $args` |  | includes/template-library/sources/local.php:2057 |

## elementor/template_library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/template_library/export/build_snapshots` | `$existing_snapshots, $content, $template_id, $context_data` |  | includes/template-library/sources/base.php:558 |
| `elementor/template_library/get_data/extract_snapshots` | `[], $decoded_data, $data` |  | includes/template-library/sources/cloud.php:85 |
| `elementor/template_library/import/process_content` | `[ 'content' => $content ], $import_mode, $data, null` |  | includes/template-library/manager.php:727<br>includes/template-library/sources/base.php:484 |
| `elementor/template_library/import_images/new_attachment` | `$post_id` |  | includes/template-library/classes/class-import-images.php:188<br>includes/template-library/classes/class-import-images.php:257 |
| `elementor/template_library/is_template_supports_export` | `$export_support, $template_id` | Is template library supports export. | includes/template-library/sources/local.php:1173 |
| `elementor/template_library/sources/local/export/elements` | `$template_data['content']` |  | includes/template-library/sources/local.php:1626 |
| `elementor/template_library/sources/local/is_valid_template_type` | `$is_valid_template_type, $cpt` |  | includes/template-library/sources/local.php:581 |
| `elementor/template_library/sources/local/register_category_args` | `$args` | Register template library category args. | includes/template-library/sources/local.php:350 |
| `elementor/template_library/sources/local/register_post_type_args` | `$args` | Register template library post type args. | includes/template-library/sources/local.php:282 |
| `elementor/template_library/sources/local/register_taxonomy_args` | `$args` | Register template library taxonomy args. | includes/template-library/sources/local.php:306 |
| `elementor/template_library/sources/local/register_taxonomy_cpts` | `$cpts_to_associate` | Custom post types to associate. | includes/template-library/sources/local.php:319 |
| `elementor/template_library/sources/{$this->get_id()}/import/elements` | `$content` |  | includes/template-library/sources/base.php:479 |

## elementor/tools

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/tools/replace-urls` | `0, $from, $to` |  | includes/utils.php:281 |

## elementor/tracker

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/tracker/admin_description_text` | `$tracker_description_text` | Tracker admin description text. | core/admin/admin-notices.php:228 |
| `elementor/tracker/last_send_interval` | `$last_send_interval` | Tracker last send interval. | includes/tracker.php:131 |
| `elementor/tracker/last_send_time` | `$last_send_time` | Tracker last send time. | includes/tracker.php:310 |
| `elementor/tracker/send_override` | `$override` | Tracker override send. | includes/tracker.php:117 |
| `elementor/tracker/send_tracking_data_params` | `$params` | Tracker send tracking data params. | includes/tracker.php:612 |

## elementor/typography

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/typography/font_variable_ranges` | `[]` |  | includes/controls/groups/typography.php:355 |
| `elementor/typography/font_variables` | `[]` |  | includes/controls/groups/typography.php:348 |

## elementor/usage

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/usage/elements/element_title` | `$widget_title, $element_type` |  | modules/usage/module.php:130 |

## elementor/utils

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/utils/elementor_related_paths` | `[ ELEMENTOR_PATH ]` | Elementor related paths. | includes/utils.php:1052 |
| `elementor/utils/find_element_recursive/inner_elements` | `$element['elements'] ?? [], $element` |  | includes/utils.php:868 |
| `elementor/utils/get_placeholder_image_src` | `$placeholder_image` | Get placeholder image source. | includes/utils.php:390 |
| `elementor/utils/is_post_support` | `$is_supported, $post_id, $post_type` | Is post support. | includes/utils.php:336 |
| `elementor/utils/is_post_type_support` | `$is_supported, $post_id, $post_type` | Is post type support. | includes/utils.php:323 |

## elementor/variables

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/variables/css_entry_additional` | `'', $variable, $id` |  | modules/variables/classes/css-renderer.php:69 |

## elementor/widget

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/widget/common/register_css_attributes_control` | `true, $this` |  | includes/widgets/common-base.php:1376 |
| `elementor/widget/render_content` | `$widget_content, $this, [ 'mode' => Widget_Content_Render_Mode::NORMAL ]` | Render widget content. | includes/base/widget-base.php:663<br>includes/base/widget-base.php:733 |

## elementor/widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/widgets/black_list` | `$black_list` | Elementor widgets black list. | includes/managers/widgets.php:187 |
| `elementor/widgets/is_widget_enabled` | `true, $widget_instance` | Should widget be registered. | includes/managers/widgets.php:273 |
| `elementor/widgets/read_more/default_link_text` | `$default_link_text` | Read More widgets link text. | includes/widgets/read-more.php:106 |
| `elementor/widgets/wordpress/widget_args` | `$default_widget_args, $this` | WordPress widget args. | includes/widgets/wordpress.php:281 |

## elementor/{$element_type}

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/{$element_type}/print_template` | `$template_content, $this` | Template content. | includes/base/controls-stack.php:2124 |

## other

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `excerpt_length` | `55` |  | modules/ai/connect/ai.php:238 |
| `https_local_ssl_verify` | `false` | This filter is documented in wp-includes/class-wp-http-streams.php | core/base/background-process/wp-async-request.php:141<br>modules/agents/components/webmcp/business-info-extractor.php:143 |
| `image_size_names_choose` | `$image_sizes` | This filter is documented in wp-admin/includes/media.php | includes/controls/groups/image-size.php:196<br>modules/atomic-widgets/utils/image/image-sizes.php:65 |
| `import_allow_create_users` | `self::DEFAULT_ALLOW_CREATE_USERS` |  | core/utils/import-export/wp-import.php:367 |
| `import_attachment_size_limit` | `self::DEFAULT_IMPORT_ATTACHMENT_SIZE_LIMIT` |  | core/utils/import-export/wp-import.php:1152 |
| `import_post_meta_key` | `$meta['key'], $post_id, $post` |  | core/utils/import-export/wp-import.php:868 |
| `import_term_meta_key` | `$meta['key'], $term_id, $term` | Filters the meta key for an imported piece of term meta. | core/utils/import-export/wp-import.php:561 |
| `oembed_result` | `$iframe_html, $video_url, $frame_attributes` | This filter is documented in wp-includes/class-oembed.php | includes/embed.php:256 |
| `the_content` | `$post->post_content` |  | modules/agents/components/readability/extractors/classic-extractor.php:40<br>modules/agents/components/readability/extractors/rendered-extractor.php:120 |
| `the_content_export` | `$post->post_content` | Filters the post content used for WXR exports. | core/utils/import-export/wp-exporter.php:484 |
| `the_content_more_link` | `$more_link, $more_link_text` | The content "more" link. | includes/frontend.php:1602 |
| `the_excerpt_export` | `$post->post_excerpt` | Filters the post excerpt used for WXR exports. | core/utils/import-export/wp-exporter.php:493 |
| `the_title_rss` | `$post->post_title` |  | core/utils/import-export/wp-exporter.php:475 |
| `widget_text` | `$content, $this->get_settings()` | This filter is documented in wp-includes/widgets/class-wp-widget-text.php | includes/base/widget-base.php:452 |
| `widget_update_callback` | `$instance, $settings['wp'], [], $widget` | This filter is documented in wp-includes/class-wp-widget.php | includes/widgets/wordpress.php:228 |
| `wp_check_post_lock_window` | `self::DEFAULT_POST_LOCK_WINDOW` |  | modules/mcp/utils/editor-sync-state.php:131 |
| `wp_import_post_comments` | `$post['comments'], $post_id, $post` |  | core/utils/import-export/wp-import.php:804 |
| `wp_import_post_data_processed` | `$postdata, $post` |  | core/utils/import-export/wp-import.php:694 |
| `wp_import_post_data_raw` | `$post` |  | core/utils/import-export/wp-import.php:632 |
| `wp_import_post_meta` | `$post['postmeta'], $post_id, $post` |  | core/utils/import-export/wp-import.php:863 |
| `wp_import_post_terms` | `$post['terms'], $post_id, $post` |  | core/utils/import-export/wp-import.php:758 |
| `wp_import_posts` | `$this->posts` |  | core/utils/import-export/wp-import.php:629 |
| `wp_import_term_meta` | `$term['termmeta'], $term_id, $term` | Filters the metadata attached to an imported term. | core/utils/import-export/wp-import.php:547 |
| `wp_import_terms` | `$this->terms` |  | core/utils/import-export/wp-import.php:441 |
| `wxr_export_skip_commentmeta` | `false, $meta->meta_key, $meta` | Filters whether to selectively skip comment meta used for WXR exports. | core/utils/import-export/wp-exporter.php:583 |
| `wxr_export_skip_postmeta` | `false, $meta->meta_key, $meta` | Filters whether to selectively skip post meta used for WXR exports. | core/utils/import-export/wp-exporter.php:538 |
| `wxr_export_skip_termmeta` | `false, $meta->meta_key, $meta` | Filters whether to selectively skip term meta used for WXR exports. | core/utils/import-export/wp-exporter.php:318 |
