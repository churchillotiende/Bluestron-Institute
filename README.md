# Cynet Registration Manager Plugin

A comprehensive WordPress plugin for managing user registrations with email verification and admin notifications.

## Features

### Core Functionality
- ✅ Beautiful modal registration form with smooth animations
- ✅ Store registration data in WordPress database
- ✅ Send email notifications to admin (info@cyneteastafrica.com)
- ✅ Send confirmation emails to users
- ✅ Email verification system with verification links
- ✅ Form validation (client-side and server-side)
- ✅ Password hashing for security
- ✅ IP address and user agent tracking
- ✅ Terms & Conditions acceptance

### Admin Dashboard
- 📊 Statistics dashboard (Total, Active, Pending, Today)
- 📋 View all registrations with pagination
- 🔍 Search and filter registrations
- 👁️ View individual registration details
- ✏️ Update registration status
- 🗑️ Delete registrations
- 📥 Export registrations to CSV
- ⚙️ Settings page for customization

### Email Features
- 📧 Beautiful HTML email templates
- 📧 Admin notification emails with all registration details
- 📧 User confirmation emails with verification links
- 📧 Success emails after verification
- 📧 Customizable email subjects and messages
- 📧 Brand gradient colors in emails

## Installation

### Option 1: Upload via WordPress Admin
1. Download the plugin ZIP file
2. Go to WordPress Admin → Plugins → Add New
3. Click "Upload Plugin"
4. Choose the ZIP file and click "Install Now"
5. Click "Activate Plugin"

### Option 2: Manual Installation
1. Extract the ZIP file
2. Upload the `cynet-registration-plugin` folder to `/wp-content/plugins/`
3. Go to WordPress Admin → Plugins
4. Activate "Cynet Registration Manager"

## Usage

### Display Registration Form

#### Method 1: Using Shortcode (Recommended)
Add this shortcode to any page or post:

```
[cynet_registration]
```

Optional parameters:
```
[cynet_registration title="Join Us" subtitle="Create your account today"]
```

#### Method 2: Using Button Trigger
Display a button that opens the modal:

```
[cynet_registration_button text="Sign Up Now"]
```

With custom class:
```
[cynet_registration_button text="Get Started" class="my-custom-class"]
```

#### Method 3: Custom Button in Theme
Add this button anywhere in your theme:

```html
<button onclick="openCynetModal()">Register</button>
```

### Admin Management

1. **View Registrations**: Go to WordPress Admin → Registrations
2. **View Statistics**: Dashboard shows key metrics
3. **Search**: Use the search box to find specific registrations
4. **Filter**: Filter by status (Pending, Active)
5. **Export**: Click "Export CSV" to download all data
6. **Settings**: Go to Registrations → Settings

### Settings Configuration

Navigate to **Registrations → Settings** to customize:

- **Admin Email Address**: Email to receive notifications (default: info@cyneteastafrica.com)
- **Email Subject**: Customize admin notification subject
- **Send Admin Email**: Toggle admin notifications
- **Send User Email**: Toggle user confirmation emails
- **Require Email Verification**: Enable/disable verification requirement
- **Success Message**: Customize message shown after registration

## Database Schema

The plugin creates a table `wp_cynet_registrations` with the following fields:

- `id` - Unique registration ID
- `first_name` - User's first name
- `last_name` - User's last name
- `email` - User's email address (indexed)
- `phone` - User's phone number
- `password_hash` - Hashed password
- `terms_accepted` - Terms acceptance flag
- `ip_address` - User's IP address
- `user_agent` - Browser user agent
- `status` - Registration status (pending/active/inactive)
- `email_verified` - Email verification flag
- `verification_token` - Email verification token
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp

## Email Verification Flow

1. User submits registration form
2. Data is stored in database with status "pending"
3. Verification email is sent to user
4. User clicks verification link
5. Email is marked as verified
6. Status is changed to "active"
7. Confirmation email is sent

## Security Features

- ✅ Nonce verification for all AJAX requests
- ✅ Data sanitization and validation
- ✅ Password hashing with PHP's password_hash()
- ✅ SQL injection prevention with prepared statements
- ✅ XSS prevention with proper escaping
- ✅ Capability checks for admin functions
- ✅ Secure verification token generation

## Customization

### Styling
The plugin uses CSS classes prefixed with `cynet-`. You can override these in your theme:

```css
/* Customize button */
.cynet-reg-trigger-btn {
    background: your-gradient;
    padding: 20px 50px;
}

/* Customize modal */
.cynet-modal-container {
    max-width: 600px;
}
```

### JavaScript Hooks
Access the modal programmatically:

```javascript
// Open modal
openCynetModal();

// Close modal
closeCynetModal();
```

### PHP Filters
Customize email content (coming in future versions):

```php
add_filter('cynet_admin_email_content', 'custom_admin_email');
add_filter('cynet_user_email_content', 'custom_user_email');
```

## Troubleshooting

### Emails not sending
1. Check your WordPress email configuration
2. Install an SMTP plugin (e.g., WP Mail SMTP)
3. Verify spam folders
4. Check Settings → Email Address is correct

### Form not appearing
1. Ensure shortcode is added correctly
2. Check for JavaScript errors in browser console
3. Verify plugin is activated
4. Clear cache if using caching plugin

### Database errors
1. Check file permissions
2. Verify database user has CREATE TABLE permission
3. Try deactivating and reactivating plugin

## Support

For support or customization requests:
- Email: info@cyneteastafrica.com
- Website: https://cyneteastafrica.com

## Changelog

### Version 1.0.0
- Initial release
- Registration form with modal
- Database storage
- Email notifications
- Admin dashboard
- Email verification
- CSV export
- Settings page

## License

GPL v2 or later

## Credits

Developed by Cynet East Africa
