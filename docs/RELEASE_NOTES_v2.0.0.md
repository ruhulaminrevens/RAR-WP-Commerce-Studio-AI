# RAR Commerce AI 2.0.0

RAR WP Commerce Studio AI and RAR Inbox AI Assist are now one plugin, **RAR Commerce AI**. The plugin folder is still `rar-wp-commerce-studio-ai`, so it updates in place.

### Added
- **Inbox AI** as a built-in module (`rar-wp-commerce-studio-ai/inbox`) with its full commit history. Tables, settings, API keys, permissions, tokens and the REST namespace `rar-iaa/v1` are unchanged, so the Chrome extension needs no update.
- Inbox AI link in the Commerce Studio sidebar and on the Plugins screen. Staff who may only use Inbox AI still see only that menu.
- The Chrome extension, its documents and tests live in `inbox-ai/`. Each release now also carries the extension ZIP.

### Hand-over from the separate plugin
- While RAR Inbox AI Assist is active it keeps running and the built-in module stays off. A notice offers to deactivate it.
- Deleting the old plugin never erases the shared data, even when its "Delete all data on uninstall" switch is on.

### Changed
- Tested on WordPress 7.2, WooCommerce 11.4.1 and PHP 8.5.
