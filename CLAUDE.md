# CLAUDE.md - Gold Cart Plugin Reference

## Project Overview
Building a WordPress/WooCommerce plugin that creates a premium membership system based on completed account information. Users become "Gold Cart" members automatically when they have all required fields filled in their account (first name, last name, email, and phone number).

## Plugin Information
- **Plugin Name**: Gold Cart
- **Plugin Slug**: gold-cart
- **Text Domain**: gold-cart
- **Namespace Prefix**: `indgc_` for functions/classes/constants
- **CSS Prefix**: `indgc-` for CSS classes
- **Compatibility**: WordPress 5.0+, WooCommerce 3.0+, PHP 7.4+

## Directory Structure
```
/gold-cart/
├── /features/
│   ├── /premium-products/
│   ├── /account-fields/
│   ├── /member-status/
│   ├── /member-messages/
│   └── /account-indicator/
├── /sass/
├── /css/ (compiled from sass)
├── /admin/
├── /js/
│   └── app.js
├── includes.php
└── gold-cart.php
```

## Feature Directory Structure Pattern
```
/features/{$feature-name}/
├── functions/          # PHP functions (single responsibility per file)
├── js/                # JavaScript files
│   ├── index.js       # Feature JS implementation with init() function
│   └── {$function}.js # JS Functions (single responsibility per file)
├── sass/              # Sass files (compile to ./css)
├── css/               # Compiled CSS
├── templates/         # PHP template functions using ob_start()/ob_get_clean()
├── documentation.md   # Feature documentation
├── includes.php       # Array-based file includes with loop
└── index.php          # Empty file with "//silence will fall" comment
```

## Coding Standards

### PHP
- Use functional programming approach (no classes unless necessary)
- Single responsibility per file
- File naming: `indgc_{function_purpose}.php`
- Function naming: `indgc_{function_name}()`
- Always check nonces and capabilities for admin actions
- Use WordPress coding standards
- Escape output: `esc_html()`, `esc_attr()`, `esc_url()`, etc.
- Sanitize input: `sanitize_text_field()`, `absint()`, etc.

### JavaScript
- Use ES6 modules with export/import
- Each feature has an `index.js` with `init()` function
- Single responsibility per file
- File naming: camelCase for JS files
- Use `const` and `let`, avoid `var`

### CSS/SASS
- Use SCSS for styling
- BEM methodology for class naming with `indgc-` prefix
- Mobile-first approach
- Compile to `/css/` directory

## Database Schema

### User Meta
- `_indgc_is_premium_member` - (string) 'yes' or 'no'
- `billing_phone` - (string) WooCommerce standard field

### Product Meta
- `_indgc_premium_only` - (string) 'yes' or 'no'

### Options Table
- `indgc_message_premium_dashboard` - Premium member dashboard message
- `indgc_message_non_premium_dashboard` - Non-premium dashboard message
- `indgc_message_premium_product_logged_in` - Message for logged-in non-premium users
- `indgc_message_premium_product_logged_out` - Message for logged-out users
- `indgc_message_new_premium_welcome` - Welcome message for new premium members
- `indgc_message_lost_premium_status` - Message when premium status is lost

## Features Implementation Details

### Feature 1: Premium Products (`/features/premium-products/`)
**Purpose**: Mark products as premium-only and control access

**Key Functions**:
- `indgc_add_product_meta_box()` - Add meta box to product edit screen
- `indgc_save_premium_product_meta()` - Save premium status
- `indgc_add_products_list_column()` - Add column to products list
- `indgc_add_quick_edit_field()` - Quick edit functionality
- `indgc_add_bulk_actions()` - Bulk actions for marking products
- `indgc_filter_premium_products()` - Hide premium products from queries
- `indgc_handle_direct_access()` - Handle direct URL access
- `indgc_filter_related_products()` - Filter related products

**Hooks Used**:
- `add_meta_boxes` - Add product meta box
- `save_post_product` - Save product meta
- `manage_product_posts_columns` - Add list column
- `pre_get_posts` - Filter product queries
- `template_redirect` - Handle direct access
- `woocommerce_related_products` - Filter related products

### Feature 2: Account Fields (`/features/account-fields/`)
**Purpose**: Add phone field to account form with validation

**Key Functions**:
- `indgc_add_phone_to_account_form()` - Add phone field to account form
- `indgc_validate_phone_field()` - Validate US phone format
- `indgc_normalize_phone_number()` - Normalize to 10 digits
- `indgc_save_phone_field()` - Save phone to user meta

**Hooks Used**:
- `woocommerce_edit_account_form` - Add field to form
- `woocommerce_save_account_details_errors` - Validate input
- `woocommerce_save_account_details` - Save field

**Validation Rules**:
- US phone: exactly 10 digits
- Strip all non-numeric characters
- Store normalized format

### Feature 3: Member Status (`/features/member-status/`)
**Purpose**: Manage Gold Cart member status

**Key Functions**:
- `indgc_update_premium_status()` - Update status on account save
- `indgc_is_premium_member($user_id = null)` - Check if user is Gold Cart member
- `indgc_check_premium_requirements($user_id)` - Validate all requirements
- `indgc_add_user_column()` - Add status column to users list
- `indgc_add_user_profile_field()` - Admin override checkbox
- `indgc_clean_cart_on_status_loss()` - Remove premium products from cart

**Premium Requirements**:
- First name: at least 1 character
- Last name: at least 1 character
- Email: valid format
- Phone: 10 digits (US format)

**Hooks Used**:
- `woocommerce_save_account_details` - Trigger status update
- `manage_users_columns` - Add user column
- `edit_user_profile` - Add profile field
- `init` or `wp_loaded` - Clean cart

### Feature 4: Member Messages (`/features/member-messages/`)
**Purpose**: Admin-configurable messages for all scenarios

**Key Functions**:
- `indgc_register_settings()` - Register all message settings
- `indgc_get_default_messages()` - Return default message array
- `indgc_get_message($type, $placeholders = [])` - Get formatted message
- `indgc_display_status_change_notice()` - Show status change messages
- `indgc_render_messages_page()` - Admin page template

**Message Types**:
1. Premium dashboard message
2. Non-premium dashboard message
3. Premium product access (logged in)
4. Premium product access (logged out)
5. New premium welcome
6. Lost premium status

**Default Messages**:
```php
[
    'premium_dashboard' => 'Congratulations! You are a Gold Cart Member.',
    'non_premium_dashboard' => 'Become a Gold Cart Member by completing your account details.',
    'premium_product_logged_in' => 'This product is available to Gold Cart Members only. Complete your account details to become a Gold Cart Member.',
    'premium_product_logged_out' => 'Please log in and become a Gold Cart Member to access this product.',
    'new_premium_welcome' => 'Welcome to Gold Cart Membership! You now have access to exclusive products.',
    'lost_premium_status' => 'Your Gold Cart Membership has been suspended. Please complete all account details to restore access.'
]
```

### Feature 5: Account Indicator (`/features/account-indicator/`)
**Purpose**: Display Gold Cart status on account dashboard

**Key Functions**:
- `indgc_display_premium_status()` - Show status indicator
- `indgc_premium_status_template()` - Status display template

**Hooks Used**:
- `woocommerce_account_dashboard` - Display on dashboard

## Admin Panel

### Menu Structure
- **Top Level**: "Gold Cart"
  - **Submenu**: "Messages" - Configure all messages
  - **Submenu**: "Settings" - General settings and data cleanup

### Admin Functions (`/admin/`)
- `indgc_admin_menu()` - Register admin menus
- `indgc_settings_page()` - Main settings page
- `indgc_handle_data_cleanup()` - Data cleanup with confirmation

### Data Cleanup
- Triggered by button in admin panel
- Requires confirmation dialog
- Removes all plugin meta and options
- Does NOT run on deactivation (data persists)

## JavaScript Architecture

### Main App (`/js/app.js`)
```javascript
import premiumProducts from '../features/premium-products/js/index.js';
import accountFields from '../features/account-fields/js/index.js';
import memberStatus from '../features/member-status/js/index.js';
import memberMessages from '../features/member-messages/js/index.js';
import accountIndicator from '../features/account-indicator/js/index.js';

document.addEventListener('DOMContentLoaded', () => {
    premiumProducts.init();
    accountFields.init();
    memberStatus.init();
    memberMessages.init();
    accountIndicator.init();
});
```

### Feature JS Pattern
Each feature's `index.js` exports an object with `init()` method:
```javascript
export default {
    init() {
        // Initialize feature
    }
};
```

## Master Includes Pattern

### Root includes.php
```php
<?php
// Features
$features = [
    'premium-products',
    'account-fields',
    'member-status',
    'member-messages',
    'account-indicator'
];

foreach ($features as $feature) {
    $feature_includes = __DIR__ . '/features/' . $feature . '/includes.php';
    if (file_exists($feature_includes)) {
        require_once $feature_includes;
    }
}

// Admin files
if (is_admin()) {
    require_once __DIR__ . '/admin/indgc_admin_menu.php';
    // ... other admin files
}
```

### Feature includes.php Pattern
```php
<?php
$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = [
    'function_name_1',
    'function_name_2'
];

foreach ($functions as $function) {
    require_once $base_dir . 'functions/indgc_' . $function . '.php';
}

// Templates
$templates = ['template_1', 'template_2'];
foreach ($templates as $template) {
    require_once $base_dir . 'templates/indgc_' . $template . '.php';
}
```

## Important Implementation Notes

### Premium Product Visibility
- Premium products are COMPLETELY HIDDEN from non-premium users
- This includes: shop pages, archives, search results, related products
- Direct URL access shows configured message based on login status
- Even admins cannot see/purchase premium products on frontend if not premium

### Status Management
- Status is cached in user meta for performance
- Lazy initialization for existing users (calculated on first check)
- Updated immediately when account details are saved
- Admin can manually override status in user profile

### Cart Behavior
- Premium products removed from cart on NEXT cart load after losing status
- Shows notice about removed items
- Applies to all users including admins

### No AJAX
- All updates happen on page reload
- No real-time status checking
- Form submissions use standard POST

### Data Persistence
- All data persists on plugin deactivation
- Manual cleanup available in admin panel
- Cleanup requires confirmation

## Security Checklist
- [ ] All admin actions use nonces
- [ ] All admin functions check capabilities
- [ ] User input sanitized with appropriate functions
- [ ] Output escaped with appropriate functions
- [ ] Direct file access prevented with index.php files
- [ ] SQL queries use WordPress prepared statements

## Testing Scenarios
1. **Product Management**
   - Mark single product as premium
   - Quick edit premium status
   - Bulk mark/unmark products
   - Verify column displays correctly

2. **User Flow**
   - Complete account with all fields → becomes Gold Cart member
   - Remove any field → loses Gold Cart status
   - Phone validation (US format)
   - Premium product access/visibility

3. **Admin Override**
   - Manually set user as Gold Cart member
   - User remains Gold Cart even with incomplete fields
   - Manually remove Gold Cart status

4. **Messages**
   - All six message types display correctly
   - Admin can customize each message
   - Default messages work if not configured

5. **Cart Behavior**
   - Premium products removed when status lost
   - Notice displays about removed items
   - Cart updates on next page load

## Common Pitfalls to Avoid
1. Don't forget to normalize phone numbers before saving
2. Remember to check admin capabilities before allowing overrides
3. Always use lazy loading for existing users' Gold Cart status
4. Don't show premium products to non-Gold Cart admins on frontend
5. Ensure all includes.php files follow the array loop pattern
6. Keep single responsibility - one function per file
7. Templates must use ob_start()/ob_get_clean() pattern
8. Don't run cleanup on deactivation - only via admin button

## Support Functions Needed
These utility functions should be available globally:
- `indgc_is_premium_member($user_id = null)` - Check Gold Cart status
- `indgc_get_message($type, $placeholders = [])` - Get configured message
- `indgc_normalize_phone_number($phone)` - Normalize phone format