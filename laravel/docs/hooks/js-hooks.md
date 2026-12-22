# JavaScript hooks

Editor and frontend `hooks` calls (`elementor.hooks`, `elementorFrontend.hooks`, ...).

52 unique names, 74 call sites. Generated file, do not edit.

## elementor/editor

| Hook | Methods | Object | Location |
|---|---|---|---|
| `elementor/editor/template-library/template/action-button` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/components/template-library/views/library-layout.js:107<br>modules/ai/assets/js/editor/layout-module.js:18 |
| `elementor/editor/template-library/template/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/components/template-library/views/template/base.js:68<br>modules/ai/assets/js/editor/layout-module.js:16 |
| `elementor/editor/template-library/template/classes` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/components/template-library/views/template/base.js:19<br>modules/floating-buttons/assets/js/floating-bars/editor/module.js:24 |
| `elementor/editor/template-library/template/promotion-link-search-params` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/components/template-library/views/library-layout.js:117<br>modules/floating-buttons/assets/js/floating-buttons/editor/module.js:45<br>modules/link-in-bio/assets/js/editor/module.js:3 |

## elementor/frontend

| Hook | Methods | Object | Location |
|---|---|---|---|
| `elementor/frontend/documents-manager/init-classes` | doAction | elementorFrontend.hooks | assets/dev/js/frontend/documents-manager.js:35 |

## elementor/social_icons

| Hook | Methods | Object | Location |
|---|---|---|---|
| `elementor/social_icons/network_name` | applyFilters | elementor.hooks | assets/dev/js/editor/utils/helpers.js:435 |

## elementor/widgets

| Hook | Methods | Object | Location |
|---|---|---|---|
| `elementor/widgets/refreshed` | doAction | elementor.hooks | assets/dev/js/editor/editor-base.js:1180 |

## other

| Hook | Methods | Object | Location |
|---|---|---|---|
| `component/modal/close` | addFilter, applyFilters | elementor.hooks | modules/floating-buttons/assets/js/floating-buttons/editor/module.js:34<br>modules/web-cli/assets/js/modules/component-modal-base.js:43 |
| `controls/base/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/controls/base.js:13<br>core/kits/assets/js/manager.js:38<br>modules/ai/assets/js/editor/module.js:47<br>+1 more |
| `editor/style/styleText` | applyFilters | elementor.hooks | assets/dev/js/editor/utils/controls-css-parser.js:368 |
| `element/model` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/collections/elements.js:23 |
| `element/view` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:111<br>modules/promotions/assets/js/editor/module.js:9 |
| `elements/${ elType }/contextMenuGroups` | addFilter | elementor.hooks | modules/kit-elements-defaults/assets/js/editor/module.js:21 |
| `elements/${ elementType }/contextMenuGroups` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:64 |
| `elements/${ type }/behaviors` | applyFilters | elementor.hooks | modules/atomic-widgets/assets/js/editor/create-atomic-element-base-view.js:311 |
| `elements/${ type }/contextMenuGroups` | addFilter | elementor.hooks | modules/notes/assets/js/modules/context-menu/notes-context-menu.js:10 |
| `elements/base-section-container/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/views/base-sections-container.js:26 |
| `elements/base/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:73<br>modules/floating-buttons/assets/js/floating-buttons/editor/module.js:24 |
| `elements/column/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/column.js:29 |
| `elements/container/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/container.js:116 |
| `elements/container/contextMenuGroups` | addFilter | elementor.hooks | modules/ai/assets/js/editor/layout-module.js:14 |
| `elements/context-menu/groups` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:234 |
| `elements/edit-buttons` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:328 |
| `elements/edit-buttons/${ elementType }` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/base.js:341 |
| `elements/section/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/section.js:67 |
| `elements/widget/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/elements/views/widget.js:36 |
| `elements/widget/controls/common` | applyFilters | elementor.hooks | assets/dev/js/editor/editor-base.js:314 |
| `elements/widget/controls/common-optimized/default` | applyFilters | elementor.hooks | assets/dev/js/editor/editor-base.js:310 |
| `elements/widget/controls/common/default` | applyFilters | elementor.hooks | assets/dev/js/editor/editor-base.js:299 |
| `frontend/element_handler_ready/${ options.elementName }` | doAction | elementorFrontend.hooks | assets/dev/js/frontend/elements-handlers-manager.js:101 |
| `frontend/element_ready/${ elementName }` | addAction | elementorFrontend.hooks | assets/dev/js/frontend/elements-handlers-manager.js:58 |
| `frontend/element_ready/${ elementType }` | doAction | elementorFrontend.hooks | assets/dev/js/frontend/elements-handlers-manager.js:161 |
| `frontend/element_ready/${ widgetType }` | doAction | elementorFrontend.hooks | assets/dev/js/frontend/elements-handlers-manager.js:165 |
| `frontend/element_ready/global` | addAction, doAction | elementorFrontend.hooks | assets/dev/js/frontend/elements-handlers-manager.js:37<br>assets/dev/js/frontend/elements-handlers-manager.js:159<br>modules/ai/assets/js/editor/utils/screenshot.js:94 |
| `frontend/handlers/menu_anchor/scroll_top_distance` | applyFilters | elementorFrontend.hooks | assets/dev/js/frontend/utils/anchors.js:68 |
| `navigator/element/show-children` | applyFilters | elementor.hooks | assets/dev/js/editor/regions/navigator/element.js:120 |
| `navigator/layout/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/regions/navigator/layout.js:23<br>modules/ai/assets/js/editor/module.js:48 |
| `panel/${ tabConfig.group }/tab/before-destroy` | doAction | elementor.hooks | core/kits/assets/js/panel-content.js:23 |
| `panel/${ tabConfig.group }/tab/before-show` | doAction | elementor.hooks | core/kits/assets/js/panel-content.js:17 |
| `panel/category/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/regions/panel/pages/elements/views/category.js:44<br>modules/favorites/assets/js/editor/types/widgets/widgets.js:8 |
| `panel/element/behaviors` | applyFilters | elementor.hooks | assets/dev/js/editor/regions/panel/pages/elements/views/element.js:46 |
| `panel/element/contextMenuGroups` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/regions/panel/pages/elements/views/element.js:35<br>modules/favorites/assets/js/editor/types/widgets/widgets.js:9 |
| `panel/elements/regionViews` | addFilter, applyFilters | .hooks, elementor.hooks | assets/dev/js/editor/regions/panel/pages/elements/elements.js:70<br>packages/packages/core/editor-elements-panel/src/inject-tab.ts:26<br>packages/packages/core/editor-elements-panel-notice/src/init.tsx:15 |
| `panel/global/tab/before-destroy` | addAction | elementor.hooks | modules/styleguide/assets/js/styleguide.js:19 |
| `panel/global/tab/before-show` | addAction | elementor.hooks | modules/styleguide/assets/js/styleguide.js:18 |
| `panel/header/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/regions/panel/header.js:21<br>core/kits/assets/js/component.js:23 |
| `panel/open_editor/${ elementType }` | doAction | elementor.hooks | assets/dev/js/editor/regions/panel/pages/editor/commands/open.js:17 |
| `panel/open_editor/${ elementType }/${ widgetType }` | doAction | elementor.hooks | assets/dev/js/editor/regions/panel/pages/editor/commands/open.js:20 |
| `panel/open_editor/container` | addAction | elementor.hooks | assets/dev/js/frontend/handlers/container/grid-container.js:195 |
| `panel/widgets/${ widgetType }/controls/wp_widget/loaded` | doAction | elementor.hooks | assets/dev/js/editor/controls/wp_widget.js:55 |
| `templates/source/is-remote` | applyFilters | elementor.hooks | assets/dev/js/editor/components/template-library/behaviors/insert-template.js:36<br>assets/dev/js/editor/components/template-library/views/parts/templates.js:273<br>modules/ai/assets/js/editor/integration/library/apply-template-for-ai-behavior.js:85 |
| `views/add-section/behaviors` | addFilter, applyFilters | elementor.hooks | assets/dev/js/editor/views/add-section/base.js:78<br>modules/ai/assets/js/editor/layout-module.js:12 |
