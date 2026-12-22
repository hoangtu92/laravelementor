# PHP actions fired by Elementor

Extension points your Laravel code can hook into. `{...}` marks a runtime part of the name.

165 unique names, 191 call sites. Generated file, do not edit.

## dynamic

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `{$hook}` | `$args` |  | modules/dev-tools/deprecation.php:328 |
| `{$this->cron_hook_identifier}` |  |  | core/base/background-task.php:96 |

## elementor

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/init` |  | Elementor init. | includes/plugin.php:637 |
| `elementor/loaded` |  | Elementor loaded. | includes/plugin.php:606 |

## elementor/admin

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin/after_create_settings/{$page_id}` | `$this` | After create settings. | includes/settings/settings-page.php:434 |
| `elementor/admin/dashboard_overview_widget/after_header` |  | Elementor dashboard widget after the header section. | core/admin/admin.php:477 |
| `elementor/admin/dashboard_overview_widget/after_version` |  | Elementor dashboard widget after the version. Fires after Elementor version display in the dashboard widget. | core/admin/admin.php:520 |
| `elementor/admin/menu/after_register` | `$this, $hooks` |  | core/admin/menu/admin-menu-manager.php:65 |
| `elementor/admin/menu/register` | `$this` |  | core/admin/menu/admin-menu-manager.php:51 |
| `elementor/admin/menu_registered/{$args['menu_slug']}` | `$this` |  | core/admin/menu/base.php:50 |

## elementor/admin-top-bar

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin-top-bar/init` | `$this` |  | modules/admin-top-bar/module.php:108 |

## elementor/admin_top_bar

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/admin_top_bar/before_enqueue_scripts` | `$this` | Before admin top bar enqueue scripts. | modules/admin-top-bar/module.php:52 |

## elementor/agents

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/agents/llms_txt/cache_invalidated` | `0` | Fires when the cached /llms.txt response has been purged so external page-caches and CDNs can revalidate. | modules/agents/module.php:753<br>modules/agents/module.php:1063 |

## elementor/ajax

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/ajax/register_actions` | `$this` | Register ajax actions. | core/common/modules/ajax/module.php:154 |

## elementor/app

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/app/init` | `$this` |  | app/app.php:87 |

## elementor/assets-manager

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/assets-manager/register_scripts` | `$this->script_assets` |  | modules/assets-manager/module.php:81 |
| `elementor/assets-manager/register_styles` | `$this->style_assets` |  | modules/assets-manager/module.php:71 |

## elementor/atomic-widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/atomic-widgets/frontend/loader/scripts/register` | `$this` |  | modules/atomic-widgets/elements/loader/frontend-assets-loader.php:22 |
| `elementor/atomic-widgets/import/id-remap-handlers/register` |  |  | modules/atomic-widgets/utils/atomic-prop-remap.php:121 |
| `elementor/atomic-widgets/map-providers/register` | `$this` |  | modules/atomic-widgets/elements/atomic-map/map-providers-registry.php:56 |
| `elementor/atomic-widgets/settings-resolvers/register` | `$registry` |  | modules/atomic-widgets/module.php:585 |
| `elementor/atomic-widgets/styles/clear` | `[ self::STYLES_KEY ]` |  | modules/atomic-widgets/styles/atomic-widget-base-styles.php:34<br>modules/atomic-widgets/styles/atomic-widget-styles.php:104<br>modules/atomic-widgets/styles/atomic-widget-styles.php:113<br>+11 more |
| `elementor/atomic-widgets/styles/register` | `$this, array_values( $this->post_ids )` |  | modules/atomic-widgets/styles/atomic-styles-manager.php:75 |
| `elementor/atomic-widgets/{$context}/transformers/register` | `$instance->get_transformers_registry(), $instance` |  | modules/atomic-widgets/props-resolver/props-resolver.php:30 |

## elementor/atomic_widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/atomic_widgets/after_render` | `$document` |  | modules/atomic-widgets/ajax/render-element-action.php:45 |
| `elementor/atomic_widgets/before_render` | `$document` |  | modules/atomic-widgets/ajax/render-element-action.php:40 |

## elementor/common

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/common/after_register_scripts` | `$this` |  | core/common/app.php:182 |

## elementor/connect

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/connect/apps/register` | `$this` | Register Elementor apps. | core/common/modules/connect/module.php:118 |

## elementor/controls

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/controls/controls_registered` | `$this` | After controls registered. | includes/managers/controls.php:505 |
| `elementor/controls/register` | `$this` | After controls registered. | includes/managers/controls.php:516 |

## elementor/core

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/core/files/after_generate_css` |  | Elementor Generate CSS files. | core/files/manager.php:394 |
| `elementor/core/files/assets/assets_registered` | `$this` | Elementor files assets registered. | core/files/assets/manager.php:42 |
| `elementor/core/files/clear_cache` |  | Elementor clear files. | core/files/manager.php:163 |

## elementor/css-file

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/css-file/after_enqueue` | `$this` | Enqueue CSS file. | core/files/css/base.php:293 |
| `elementor/css-file/before_enqueue` | `$this` | Enqueue CSS file. | core/files/css/base.php:230 |
| `elementor/css-file/{$name}/enqueue` | `$this` | Enqueue CSS file. | core/files/css/base.php:284 |
| `elementor/css-file/{$name}/parse` | `$this` | Parse CSS file. | core/files/css/base.php:745 |

## elementor/db

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/db/before_save` | `$this->post->post_status, $is_meta_updated` | Before saving data. | core/base/document.php:1431 |

## elementor/default_styles

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/default_styles/update` | `[ 'tag' => $tag ]` |  | modules/default-styles/default-styles-repository.php:93<br>modules/default-styles/default-styles-repository.php:110 |

## elementor/document

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/document/after_migrate` | `$document, $migrated_data` |  | modules/atomic-widgets/prop-type-migrations/migrations-orchestrator.php:405 |
| `elementor/document/after_save` | `$this, $data` | After document save. | core/base/document.php:905 |
| `elementor/document/before_get_config` | `$this` |  | core/base/document.php:749 |
| `elementor/document/before_save` | `$this, $data` | Before document save. | core/base/document.php:856 |
| `elementor/document/save_version` | `$this` | Document version save. | core/base/document.php:1490 |

## elementor/documents

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/documents/register` | `$this` | Register Elementor documents. | core/documents-manager.php:744 |
| `elementor/documents/register_controls` | `$this` | Register document controls. | core/base/document.php:803 |

## elementor/dynamic_tags

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/dynamic_tags/after_render` |  | After dynamic tags rendered. | core/dynamic-tags/manager.php:483 |
| `elementor/dynamic_tags/before_render` |  | Before dynamic tags rendered. | core/dynamic-tags/manager.php:460 |
| `elementor/dynamic_tags/register` | `$this` | Register dynamic tags. | core/dynamic-tags/manager.php:302 |

## elementor/editor

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/editor/after_enqueue_scripts` |  | After editor enqueue scripts. | core/editor/editor.php:428 |
| `elementor/editor/after_enqueue_styles` |  | After editor enqueue styles. | core/editor/editor.php:471 |
| `elementor/editor/after_save` | `$this->post->ID, $editor_data` | After saving data. | core/base/document.php:1451 |
| `elementor/editor/before_enqueue_scripts` |  | Before editor enqueue scripts. | core/editor/editor.php:412 |
| `elementor/editor/before_enqueue_styles` |  | Before editor enqueue styles. | core/editor/editor.php:447 |
| `elementor/editor/footer` |  | Elementor editor footer. | core/editor/editor.php:565 |
| `elementor/editor/init` |  |  | core/editor/editor.php:161 |
| `elementor/editor/templates/panel/category` |  |  | includes/editor-templates/panel-elements.php:62 |
| `elementor/editor/templates/panel/category/content` |  |  | includes/editor-templates/panel-elements.php:72 |
| `elementor/editor/v1/{$hook_suffix}` |  |  | core/editor/loader/editor-loader.php:256 |
| `elementor/editor/v2/{$hook_suffix}` |  |  | core/editor/loader/editor-loader.php:257 |
| `elementor/editor/wp_head` |  | Elementor editor head. | core/editor/editor.php:531 |
| `elementor/editor/{$hook_suffix}` |  |  | core/editor/loader/editor-loader.php:253 |

## elementor/editor-one

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/editor-one/menu/after_register_hidden_submenus` | `$hooks` |  | core/admin/editor-one-menu/elementor-one-menu-manager.php:244 |
| `elementor/editor-one/menu/register` | `$this->menu_data_provider` |  | core/admin/editor-one-menu/elementor-one-menu-manager.php:40 |
| `elementor/editor-one/menu/register_submenus` |  |  | core/admin/editor-one-menu/elementor-one-menu-manager.php:76 |

## elementor/element

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/element/after_add_attributes` | `$this` | After element attribute rendered. | includes/base/element-base.php:924 |
| `elementor/element/after_section_end` | `$this, $section_id, $args` | After section end. | includes/base/controls-stack.php:1703 |
| `elementor/element/after_section_start` | `$this, $section_id, $args` | After section start. | includes/base/controls-stack.php:1617 |
| `elementor/element/before_parse_css` | `$this, $element` | Before element parse CSS. | core/files/css/post.php:304 |
| `elementor/element/before_section_end` | `$this, $section_id, $args` | Before section end. | includes/base/controls-stack.php:1670 |
| `elementor/element/before_section_start` | `$this, $section_id, $args` | Before section start. | includes/base/controls-stack.php:1572 |
| `elementor/element/common/{$section_id}/after_section_end` | `$this, $args` |  | includes/base/controls-stack.php:1720 |
| `elementor/element/common/{$section_id}/after_section_start` | `$this, $args` |  | includes/base/controls-stack.php:1634 |
| `elementor/element/common/{$section_id}/before_section_end` | `$this, $args` |  | includes/base/controls-stack.php:1687 |
| `elementor/element/common/{$section_id}/before_section_start` | `$this, $args` |  | includes/base/controls-stack.php:1589 |
| `elementor/element/parse_css` | `$this, $element` | After element parse CSS. | core/files/css/post.php:319 |
| `elementor/element/{$stack_name}/{$section_id}/after_section_end` | `$this, $args` | After section end. | includes/base/controls-stack.php:1717 |
| `elementor/element/{$stack_name}/{$section_id}/after_section_start` | `$this, $args` | After section start. | includes/base/controls-stack.php:1631 |
| `elementor/element/{$stack_name}/{$section_id}/before_section_end` | `$this, $args` | Before section end. | includes/base/controls-stack.php:1684 |
| `elementor/element/{$stack_name}/{$section_id}/before_section_start` | `$this, $args` | Before section start. | includes/base/controls-stack.php:1586 |

## elementor/element_manager

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/element_manager/save_disabled_elements` |  |  | modules/element-manager/ajax.php:159 |

## elementor/elements

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/elements/categories_registered` | `$this` | When categories are registered. | includes/managers/elements.php:388 |
| `elementor/elements/elements_registered` | `$this` | After elements registered. | includes/managers/elements.php:283 |

## elementor/experiments

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/experiments/default-features-registered` | `$this` |  | core/experiments/manager.php:497 |
| `elementor/experiments/feature-registered` | `$this, $experimental_data` |  | core/experiments/manager.php:117 |
| `elementor/experiments/feature-state-change/{$old_feature_data['name']}` | `$old_state, $new_state` |  | core/experiments/manager.php:821 |

## elementor/finder

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/finder/register` | `$this` | Elementor Finder categories registration. | core/common/modules/finder/categories-manager.php:165 |

## elementor/fonts

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/fonts/print_font_links/{$font_type}` | `$font` | Print font links. | includes/frontend.php:885 |
| `elementor/fonts/register_styles` | `$this->fonts_to_enqueue` | Register font styles. | includes/frontend.php:914 |

## elementor/frontend

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/frontend/after_enqueue_post_styles` |  |  | includes/frontend.php:703 |
| `elementor/frontend/after_enqueue_scripts` |  | After frontend enqueue scripts. | includes/frontend.php:638 |
| `elementor/frontend/after_enqueue_styles` |  | After frontend styles enqueued. | includes/frontend.php:684 |
| `elementor/frontend/after_register_scripts` |  | After frontend register scripts. | includes/frontend.php:467 |
| `elementor/frontend/after_register_styles` |  | After frontend register styles. | includes/frontend.php:591 |
| `elementor/frontend/after_render` | `$this` | After frontend element render. | includes/base/element-base.php:583 |
| `elementor/frontend/before_enqueue_scripts` |  | Before frontend enqueue scripts. | includes/frontend.php:625 |
| `elementor/frontend/before_enqueue_styles` |  | Before frontend styles enqueued. | includes/frontend.php:664 |
| `elementor/frontend/before_get_builder_content` | `$document, $this->_is_excerpt` |  | includes/frontend.php:1175 |
| `elementor/frontend/before_register_scripts` |  | Before frontend register scripts. | includes/frontend.php:358 |
| `elementor/frontend/before_register_styles` |  | Before frontend register styles. | includes/frontend.php:492 |
| `elementor/frontend/before_render` | `$this` | Before frontend element render. | includes/base/element-base.php:500 |
| `elementor/frontend/get_builder_content` | `$document, $this->_is_excerpt, $with_css` |  | includes/frontend.php:1248 |
| `elementor/frontend/render_mode/register` | `$this` |  | core/frontend/render-mode-manager.php:186 |
| `elementor/frontend/{$element_type}/after_render` | `$this` | After frontend element render. | includes/base/element-base.php:572 |
| `elementor/frontend/{$element_type}/before_render` | `$this` | Before frontend element render. | includes/base/element-base.php:513 |

## elementor/global_classes

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/global_classes/cleanup` | `$to_delete, $affected_post_ids` |  | modules/global-classes/global-classes-repository.php:169<br>modules/global-classes/global-classes-repository.php:241 |
| `elementor/global_classes/update` | `$this->get_context_key( 'event' ), [ 'added' => $to_create, 'deleted' => $to_delete, 'modified' => $to_update, 'order' => $order_changed, 'affected_post_ids' => $affected_post_ids, ]` |  | modules/global-classes/global-classes-repository.php:160<br>modules/global-classes/global-classes-repository.php:238<br>modules/global-classes/import-export-utils/import-utils.php:76 |

## elementor/heartbeat

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/heartbeat/unpersisted_signal` | `$post_id, $data['elementor_has_unpersisted']` |  | includes/heartbeat.php:55 |
| `elementor/heartbeat/unsaved_signal` | `$post_id, $data['elementor_has_unsaved']` |  | includes/heartbeat.php:51 |

## elementor/import-export

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/import-export/export-kit` | `$this->export` |  | app/modules/import-export/module.php:430 |
| `elementor/import-export/import-kit` | `$this->import` |  | app/modules/import-export/module.php:374 |
| `elementor/import-export/import-kit/runner/after-run` | `$import` |  | app/modules/import-export/module.php:769 |
| `elementor/import-export/revert-kit` | `$this->revert` |  | app/modules/import-export/module.php:442 |

## elementor/import-export-customization

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/import-export-customization/export-kit` | `$this->export` |  | app/modules/import-export-customization/module.php:453 |
| `elementor/import-export-customization/import-kit` | `$this->import` |  | app/modules/import-export-customization/module.php:393 |
| `elementor/import-export-customization/import-kit/runner/after-run` | `$import` |  | app/modules/import-export-customization/data/routes/import-runner.php:52 |
| `elementor/import-export-customization/revert-kit` | `$this->revert` |  | app/modules/import-export-customization/module.php:476 |
| `elementor/import-export-customization/revert/templates` | `$data` |  | app/modules/import-export-customization/runners/revert/templates.php:47 |

## elementor/kit

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/kit/after_new_kit_created` | `[ 'new_kit_id' => $id, 'previous_kit_id' => $current_kit->get_post()->ID, ]` |  | core/kits/manager.php:155 |
| `elementor/kit/global-colors/register_controls` | `$this` |  | core/kits/documents/tabs/global-colors.php:135 |
| `elementor/kit/global-typography/register_controls` | `$this` |  | core/kits/documents/tabs/global-typography.php:209 |
| `elementor/kit/register_tabs` | `$this` |  | core/kits/documents/kit.php:219 |

## elementor/kit_library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/kit_library/registered` | `$this` |  | app/modules/kit-library/module.php:95 |

## elementor/loggers

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/loggers/register` | `$this` |  | core/logger/manager.php:288 |

## elementor/maintenance_mode

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/maintenance_mode/mode_changed` | `$old_value, $value` |  | includes/maintenance-mode.php:317 |

## elementor/markdown

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/markdown/headers` | `$post_id` | Fires just before markdown-render sends its response headers. Hook here to add extra headers (e.g. canonical Link, Vary, X-Robots-Tag). | modules/markdown-render/module.php:140 |

## elementor/mcp

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/mcp/preview/activated` | `get_post( $claims['post_id'] )` | Fires when a public preview request is accepted, before its main query is set. | modules/mcp/preview/public-preview-handler.php:67 |

## elementor/page_templates

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/page_templates/canvas/after_content` |  | After canvas page template content. | modules/page-templates/templates/canvas.php:50 |
| `elementor/page_templates/canvas/before_content` |  | Before canvas page template content. | modules/page-templates/templates/canvas.php:37 |
| `elementor/page_templates/header-footer/after_content` |  | After Header-Footer page template content. | modules/page-templates/templates/header-footer.php:28 |
| `elementor/page_templates/header-footer/before_content` |  | Before Header-Footer page template content. | modules/page-templates/templates/header-footer.php:17 |

## elementor/post

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/post/render` | `$post_id` |  | includes/frontend.php:690<br>includes/frontend.php:699<br>modules/components/styles/component-styles.php:84 |

## elementor/preview

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/preview/enqueue_scripts` |  | Preview enqueue scripts. | includes/preview.php:338 |
| `elementor/preview/enqueue_styles` |  | Preview enqueue styles. | includes/preview.php:299 |
| `elementor/preview/init` | `$this` | Preview init. | includes/preview.php:139 |

## elementor/role

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/role/restrictions/controls` | `$role_slug, $role_data` | Role restrictions controls. | core/role-manager/role-manager.php:172 |

## elementor/safe_mode

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/safe_mode/init` |  |  | modules/safe-mode/mu-plugin/elementor-safe-mode.php:82 |

## elementor/system_info

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/system_info/get_allowed_reports` |  |  | modules/system-info/module.php:367 |

## elementor/template-library

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/template-library/after_get_source_data` | `$args, $source` |  | includes/template-library/manager.php:517 |
| `elementor/template-library/after_save_template` | `$document->get_main_id(), $template_data` | After template library save. | includes/template-library/sources/cloud.php:427<br>includes/template-library/sources/local.php:549 |
| `elementor/template-library/after_update_template` | `$document->get_main_id(), $template_data` | After template library update. | includes/template-library/sources/cloud.php:428<br>includes/template-library/sources/local.php:561<br>includes/template-library/sources/local.php:638 |
| `elementor/template-library/before_get_source_data` | `$args, $source` |  | includes/template-library/manager.php:513 |
| `elementor/template-library/create_new_dialog_fields` | `$new_template_control_form` | Template library dialog fields. | includes/admin-templates/new-template.php:98 |

## elementor/templates

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/templates/collect_media_url` | `$attachment['url'], $attachment` |  | includes/controls/gallery.php:38<br>includes/controls/media.php:56 |

## elementor/variables

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/variables/register` | `$this->variable_types_registry` |  | modules/variables/module.php:55 |

## elementor/widget

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/widget/before_render_content` | `$this, [ 'mode' => Widget_Content_Render_Mode::NORMAL ]` | Before widget render content. | includes/base/widget-base.php:628<br>includes/base/widget-base.php:714 |
| `elementor/widget/{$widget_name}/skins_init` | `$this` | Widget skin init. | includes/base/widget-base.php:169 |

## elementor/widgets

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor/widgets/register` | `$this` | After widgets registered. | includes/managers/widgets.php:158 |

## elementor_*

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `elementor_rest_api_before_init` |  |  | data/manager.php:238<br>data/v2/manager.php:218 |

## other

| Hook | Arguments | Description | Fired at |
|---|---|---|---|
| `admin_footer-widgets.php` |  | This action is documented in wp-admin/admin-footer.php | includes/managers/wordpress-widgets.php:85 |
| `admin_print_footer_scripts` |  | This action is documented in wp-admin/admin-footer.php | includes/editor-templates/editor-wrapper.php:49 |
| `admin_print_scripts-widgets.php` |  | This action is documented in wp-admin/admin-header.php | includes/managers/wordpress-widgets.php:70 |
| `import_end` |  |  | core/utils/import-export/wp-import.php:319 |
| `import_post_meta` | `$post_id, $key, $value` |  | core/utils/import-export/wp-import.php:891 |
| `import_start` |  |  | core/utils/import-export/wp-import.php:282 |
| `import_term_meta` | `$term_id, $key, $value` | Fires after term meta is imported. | core/utils/import-export/wp-import.php:582 |
| `in_widget_form` | `$instance, null, $widget_data` |  | includes/widgets/wordpress.php:181 |
| `rss2_head` |  | This action is documented in wp-includes/feed-rss2.php | core/utils/import-export/wp-exporter.php:692 |
| `wp` |  |  | modules/agents/components/readability/extractors/rendered-extractor.php:98 |
| `wp_import_insert_comment` | `$inserted_comments[ $key ], $comment, $comment_post_id, $post` |  | core/utils/import-export/wp-import.php:842 |
| `wp_import_insert_post` | `$post_id, $original_post_id, $postdata, $post` |  | core/utils/import-export/wp-import.php:723 |
| `wp_import_insert_term` | `$t, $term, $post_id, $post` |  | core/utils/import-export/wp-import.php:775 |
| `wp_import_insert_term_failed` | `$t, $term, $post_id, $post` |  | core/utils/import-export/wp-import.php:786 |
| `wp_import_post_exists` | `$post` |  | core/utils/import-export/wp-import.php:637 |
| `wp_import_set_post_terms` | `$tt_ids, $ids, $tax, $post_id, $post` |  | core/utils/import-export/wp-import.php:795 |
