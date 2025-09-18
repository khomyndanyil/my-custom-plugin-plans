# My Custom Plugin Plans

**Author:** Danyil Khomyn  
**Version:** 1.0  
**Requires PHP:** 7.4  
**Requires WP:** 6.8  
**Tags:** plans, pricing, shortcode, CPT  

## Description

Adds a CPT **Plan** and `[plans]` shortcode to display pricing plans in **Monthly** and **Annual** tabs. Each plan includes title, price or custom label, features, CTA button, and optional "Recommended" badge. HTML output is cached for efficiency.

## Features

- **Architecture:** Clean, modular code; easy to extend.  
- **Admin:** Meta boxes for editing plans; inline toggles for `is_starred` and `is_enabled`.  
- **Efficiency:** HTML cached per tab; cache clears automatically on plan save.  
- **Frontend:** Responsive plan cards, 3-4 per row, showing all plan information.

## Installation

1. Upload the `my-custom-plugin-plans` folder to `/wp-content/plugins/`.  
2. Activate via the WordPress Plugins menu.  
3. Add `[plans]` shortcode to any page or post.

## Shortcode

`[plans]` — Displays Monthly and Annual plan tabs with enabled plans.

## Changelog

### 1.0
- Initial release: CPT, shortcode, admin meta boxes, caching, responsive frontend.
