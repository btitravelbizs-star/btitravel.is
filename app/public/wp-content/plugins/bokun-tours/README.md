# Bokun Tours Sync — WordPress Plugin

A custom WordPress plugin that automatically syncs tour products from the **Bokun API** and displays them on your website with shortcodes. Designed for **Back to Iceland Travel** to match your existing design.

---

## Features

- **Auto-sync** tours from Bokun every 15 minutes (configurable)
- **Real-time webhook** support — instant updates when tours are added/edited/deleted in Bokun
- **Custom shortcodes** for flexible tour display
- **Tour cards** matching your mockup design (photo, title, rating, price, duration, Book Now button)
- **Featured tour** hero card shortcode
- **Category filtering** — show tours by category
- **Admin dashboard** with sync status, tour list, and settings
- **HMAC authentication** — secure API calls to Bokun

---

## Installation

1. **Upload** the `bokun-tours` folder to `/wp-content/plugins/`
2. **Activate** the plugin in WordPress → Plugins
3. Go to **Bokun Tours** in the WordPress admin sidebar
4. Enter your API credentials and settings (see below)
5. Click **"Sync Now"** to pull your tours

---

## Configuration

### Step 1: Get your Bokun API Keys

1. Log into your Bokun account at https://extranet.bokun.io
2. Go to **Settings → Connections → Developer API**
3. Create a new API key (or use existing)
4. Copy the **Access Key** and **Secret Key**

### Step 2: Get your Booking Channel UUID

1. In Bokun, go to **Sales Tools → Booking Channels**
2. Click on your website's booking channel
3. Copy the **UUID** from the URL or settings

### Step 3: Plugin Settings

In WordPress admin → **Bokun Tours**, fill in:

| Setting                | Description                                          |
|------------------------|------------------------------------------------------|
| API Access Key         | Your Bokun access key                                |
| API Secret Key         | Your Bokun secret key                                |
| API Base URL           | `https://api.bokun.io` (default)                     |
| Booking Channel UUID   | UUID for "Book Now" links                            |
| Language               | API response language (EN, IS, DE, FR, ES)           |
| Currency               | Price currency (ISK, EUR, USD, GBP)                  |
| Auto-Sync Interval     | Minutes between syncs (default: 15)                  |

---

## Shortcodes

### Show all tours
```
[bokun_tours]
```

### Filter by category
```
[bokun_tours category="Private Tours"]
[bokun_tours category="Airport Transfer"]
[bokun_tours category="Northern Lights"]
[bokun_tours category="Mini Bus Day Tours"]
```

### Control columns and limit
```
[bokun_tours columns="3" limit="6"]
[bokun_tours columns="4" limit="8"]
```

### Show featured tours only
```
[bokun_tours featured="yes" limit="4"]
```

### Show specific tours by Bokun ID
```
[bokun_tours ids="12345,67890,11111"]
```

### Featured hero card (large format)
```
[bokun_featured_tour id="12345"]
[bokun_featured_tour]  <!-- shows first featured tour -->
```

### Single tour card
```
[bokun_tour id="12345"]
```

### Full options
```
[bokun_tours
    category="Private Tours"
    columns="4"
    limit="8"
    orderby="price_from"
    order="ASC"
    show_rating="yes"
    show_price="yes"
    show_duration="yes"
    show_season="yes"
    show_location="yes"
    button_text="Book Now"
]
```

---

## How Auto-Sync Works

### Cron-based Sync (default)
The plugin uses WordPress cron to automatically fetch tours from the Bokun API at your configured interval. This handles:
- **New tours** → added to your database
- **Updated tours** → data is refreshed
- **Deleted tours** → marked as inactive (hidden from display)

### Webhook Sync (instant, optional)
For real-time updates, configure a webhook in Bokun:

1. In Bokun, go to **Settings → Webhooks** (or App settings)
2. Add a new webhook URL:
   ```
   https://yoursite.com/wp-json/bokun-tours/v1/webhook
   ```
3. Select events: `experiences/create`, `experiences/update`, `experiences/delete`

Now when you add, edit, or delete a tour in Bokun, your website updates within seconds.

---

## Matching Your Design

The plugin renders tour cards that match your mockup:

- **Dark gradient overlay** on photos with white title text
- **Green category badges** (top-left on photo)
- **Star ratings** with Tripadvisor-style green stars
- **Location pin**, season/calendar, and duration icons
- **Price + "Book Now →" button** in the footer
- **Hover effects** with subtle lift and image zoom

### Customizing Colors

Edit `bokun-tours-style.css` and change the CSS variables:

```css
:root {
    --bti-green: #2d6a4f;       /* Primary green */
    --bti-green-dark: #1b4332;  /* Darker green */
    --bti-gold: #f4a522;        /* Star color */
    --bti-dark: #1a1a1a;        /* Text color */
    --bti-radius: 12px;         /* Card corner radius */
}
```

---

## Page Examples

### Home Page
```html
<!-- Bestseller Private Tours -->
<h2>Our Bestsellers Private Tours</h2>
[bokun_tours category="Private Tours" limit="4" columns="4"]

<!-- Signature Minibus Day Tours -->
<h2>Signature Minibus Day Tours</h2>
[bokun_tours category="Mini Bus Day Tours" limit="4" columns="4"]

<!-- Private Airport Transfer -->
<h2>Private Airport Transfer</h2>
[bokun_tours category="Airport Transfer" limit="4" columns="4"]
```

### Private Tours Page
```html
<!-- Featured tour hero -->
[bokun_featured_tour id="YOUR_FEATURED_TOUR_ID"]

<!-- All private tours grid -->
[bokun_tours category="Private Tours" columns="4" limit="12"]
```

### Northern Lights Page
```html
[bokun_tours category="Northern Lights" columns="3"]
```

---

## Managing Tours in WordPress Admin

The admin page (Bokun Tours) shows:
- **Sync status** — last sync time, errors, tour count
- **Sync Now** button for manual refresh
- **Test Connection** to verify API credentials
- **Tour list** with photos, categories, prices, ratings

### Marking Featured Tours
Currently, featured status is managed via the database. To mark a tour as featured, you can:

1. Use a database tool (phpMyAdmin) to set `is_featured = 1` for specific tours
2. Or add a small code snippet to manage it via the admin

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Connection failed" | Check API keys are correct, verify API Base URL |
| No tours showing | Click "Sync Now", check for errors in sync status |
| Tours not updating | Verify cron is running (`WP-Cron`), or set up a real cron job |
| Wrong prices | Check Currency setting matches your Bokun booking channel |
| Missing photos | Ensure your Bokun products have photos uploaded |

### Setting up a Real Cron Job
WordPress cron only runs when someone visits your site. For more reliable syncing:

1. Disable WP-Cron in `wp-config.php`:
   ```php
   define('DISABLE_WP_CRON', true);
   ```

2. Add a system cron job (every 15 minutes):
   ```bash
   */15 * * * * wget -q -O - https://yoursite.com/wp-cron.php?doing_wp_cron > /dev/null 2>&1
   ```

---

## File Structure

```
bokun-tours/
├── bokun-tours.php          # Main plugin file (API, sync, admin, shortcodes)
├── bokun-tours-style.css    # Frontend card styles
└── README.md                # This file
```

---

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Bokun account with API access (requires API app at $199/month)
- Valid API Access Key and Secret Key
