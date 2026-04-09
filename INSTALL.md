# Quick Installation Guide

## Step 1: Upload Plugin

### Via WordPress Admin (Recommended)
1. Go to your WordPress admin panel
2. Navigate to **Plugins → Add New**
3. Click **Upload Plugin** button at the top
4. Click **Choose File** and select `cynet-registration-plugin.zip`
5. Click **Install Now**
6. Click **Activate Plugin**

### Via FTP/File Manager
1. Extract the ZIP file on your computer
2. Upload the `cynet-registration-plugin` folder to `/wp-content/plugins/`
3. Go to WordPress Admin → Plugins
4. Find "Cynet Registration Manager" and click **Activate**

## Step 2: Configure Settings

1. Go to **Registrations → Settings**
2. Verify the admin email is set to: `info@cyneteastafrica.com`
3. Customize other settings as needed
4. Click **Save Changes**

## Step 3: Add Form to Your Site

Choose one of these methods:

### Method A: Add to Page/Post
1. Edit any page or post
2. Add this shortcode: `[cynet_registration]`
3. Save and preview

### Method B: Add Button Anywhere
Add this shortcode where you want a button: `[cynet_registration_button text="Register Now"]`

### Method C: Add to Theme Template
Add this code to your theme file:
```php
<?php echo do_shortcode('[cynet_registration]'); ?>
```

Or add a custom button:
```html
<button onclick="openCynetModal()">Sign Up</button>
```

## Step 4: Test the Form

1. Visit the page with the registration form
2. Click the registration button
3. Fill out and submit the form
4. Check your email at info@cyneteastafrica.com
5. Check the user's email for verification

## Step 5: Manage Registrations

1. Go to **Registrations** in WordPress admin
2. View all registrations
3. Click on any registration to see details
4. Export to CSV if needed

## Common Issues & Solutions

### Problem: Emails not arriving
**Solution:** 
- Install "WP Mail SMTP" plugin
- Configure SMTP settings
- Check spam folder

### Problem: Form not showing
**Solution:**
- Clear your browser cache
- Check if shortcode is correct
- Verify plugin is activated

### Problem: Database error on activation
**Solution:**
- Check database permissions
- Deactivate and reactivate plugin
- Contact hosting support

## Need Help?

Email: info@cyneteastafrica.com
