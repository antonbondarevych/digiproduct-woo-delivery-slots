# Digiproduct WooCommerce Delivery Slots

**Version:** 1.0.0  
**Author:** Anton Bond  
**Requires at least:** WordPress 5.0  
**Tested up to:** WordPress 6.5  
**Requires PHP:** 7.4+  
**Requires Plugins:** WooCommerce

## Description

**Digiproduct WooCommerce Delivery Slots** is a WooCommerce extension that adds the ability to set **individual delivery slots for each branch**.  
This allows store owners to manage delivery and pickup schedules with greater flexibility, depending on the specific branch or delivery method.

## Features

- Individual delivery slots per branch.
- Support for multiple delivery methods per branch.
- Schedule management through WooCommerce admin panel.
- Slot reservation system with automatic release via cron jobs.
- Holiday management with a built-in calendar.
- Dynamic delivery slot data output in JSON for frontend usage.
- Integration with WooCommerce cart.

## Requirements

- WordPress 5.0 or higher
- WooCommerce 5.0 or higher
- PHP 7.4 or higher

## Installation

1. Download the plugin archive or clone the repository.
2. Upload the plugin folder to `/wp-content/plugins/`.
3. Activate the plugin from the **Plugins** menu in WordPress.
4. Make sure WooCommerce is active.
5. Go to **WooCommerce → Delivery Slots** to configure settings.

## Configuration

After activation, the following admin pages will be available:

- **General Options** – general plugin settings.
- **Branches Manager** – manage branches.
- **Delivery Manager** – configure available delivery slots.
- **Holidays Calendar** – manage holiday dates.

## Developer Notes

The plugin can be extended using WordPress/WooCommerce hooks or by utilizing its classes:

- `DWDS_Installer` – database setup on plugin activation.
- `DWDS_Databases_Handler` – database table operations.
- `DWDS_Slots_Reservation` – slot reservation logic.
- `DWDS_Cron_Worker` – scheduled slot cleanup tasks.

## Roadmap

Planned features for future releases:

- Import/Export schedule functionality.
- Google Calendar integration.
- Additional filtering and display options for slots.

## License

This plugin is licensed under the GPL v2 or later.
