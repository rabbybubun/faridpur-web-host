# Faridpur FastyCloud WHMCS Suite & Lagom-Style Theme Manager

**Faridpur FastyCloud** is a modern, high-performance, mobile-responsive WHMCS client template custom-crafted for **Faridpur Web Host** ([faridpurwebhost.com](https://www.faridpurwebhost.com/)), inspired by the visual elegance and conversion-optimized layout of **FastyCloud** ([fastycloud.com](https://www.fastycloud.com/)), bundled with a **Lagom-Style WHMCS Admin Theme Manager** ([lagom.rsstudio.net](https://lagom.rsstudio.net/)) to configure colors, hero content, WhatsApp live support, product IDs, payment badges, and custom code directly from the WHMCS Admin area without touching PHP/TPL files.

---

## 🌟 Key Features

### 1. Client Area Template (`templates/faridpur-fastycloud/`)
- **100% WHMCS 8.x Standard Compliant**: Built strictly with Smarty 3 templating and official `theme.yaml` inheritance from `twenty-one`.
- **Self-Contained Includes**: Includes complete standalone implementations of `includes/head.tpl`, `includes/navbar.tpl`, `includes/sidebar.tpl`, `includes/page-message.tpl`, `includes/verifyemail.tpl`, `includes/alert.tpl`, and `includes/captcha.tpl`.
- **Fully Protected Internal Pages**: Cart, client area, services, domains, support tickets, and invoices all render inside the standard WHMCS layout (`#main-body` + `$primarySidebar` + `.primary-content`) so panels, tables, and buttons never collapse or break.
- **FastyCloud Aesthetic**:
  - Deep royal navy & electric blue gradients (`#1b5eaf` to `#0c3366`) with crisp white card elevation.
  - Floating high-impact **Domain Search** with instant TLD pricing badges (.COM, .NET, .ORG, .XYZ, .COM.BD) and 1-click extension autofill.
  - 4-grid Core Services showcase with hover elevation.
  - Interactive Pricing Switcher (**Monthly** vs **Annually** with "Save 20%" discount badge).
  - Vertical 3-tier pricing cards + Horizontal rack-style server deals.
  - "Why Choose Us" feature cards, ultra-low latency cloud showcase, and global data center nodes.
  - Verified customer testimonials & interactive FAQ accordion.
- **100% Mobile Responsive**: Fluid flexbox & grid design with custom breakpoints (320px to 1400px+) and smooth offcanvas navigation drawer.

### 2. Lagom-Style Admin Theme Manager (`modules/addons/faridpur_theme_manager/`)
- **Interactive Admin Dashboard**: Accessible via **Addons** > **Faridpur Theme Manager** in WHMCS Admin.
- **6 Comprehensive Setting Tabs**:
  1. **Styles & Colors**: Pick from 4 one-click color schemes (FastyCloud Deep Blue, Electric Cyan/Indigo, Faridpur Vibrant Blue, Slate Modern Dark) or define custom Primary & Secondary hex colors.
  2. **Hero & Homepage**: Edit hero badge, headline, subheadline, domain placeholder, and network speed badges directly from the admin panel.
  3. **WhatsApp & Live Support**: Set your WhatsApp phone number, pre-filled greeting message, toggle the floating widget on/off, and set custom Facebook/portal URLs.
  4. **Pricing & Product IDs**: Set WHMCS product IDs (`pid`) for Starter Cloud, Pro Cloud, Business Cloud, VPS, and Reseller so purchase buttons automatically link to your actual order forms.
  5. **Payments & Footer**: Toggle display for bKash, Nagad, Rocket, Visa, MasterCard, and PayPal badges, and customize company description and copyright line.
  6. **Custom CSS / JS**: Inject custom CSS overrides, Google Analytics, Facebook Pixel, or live chat snippets directly from WHMCS Admin.

---

## 📁 Package Structure

```
whmcs-root/
├── templates/
│   └── faridpur-fastycloud/         # Client Area Template
│       ├── theme.yaml               # WHMCS theme descriptor
│       ├── header.tpl               # Topbar, navbar, cart badge, main-body opening
│       ├── footer.tpl               # 4-col footer, payment badges, WhatsApp button
│       ├── homepage.tpl             # FastyCloud hero, domain search, pricing, FAQs
│       ├── clientareahome.tpl       # Modern client dashboard
│       ├── login.tpl                # User login page
│       ├── user-password-reset.tpl  # Password reset page
│       ├── contact.tpl              # Contact form & location details
│       ├── preview.html             # Standalone browser demo
│       ├── css/ (style.css, responsive.css, custom.css)
│       ├── js/ (theme.js)
│       ├── img/ (logos, TLD badges, payment SVGs)
│       └── includes/
│           ├── head.tpl             # Core assets & theme settings injector
│           ├── navbar.tpl           # Recursive menu renderer
│           ├── sidebar.tpl          # Panel sidebar renderer
│           ├── page-message.tpl     # System alerts renderer
│           ├── verifyemail.tpl      # Verification banner
│           ├── alert.tpl            # Form notifications
│           └── captcha.tpl          # Captcha helper
└── modules/
    └── addons/
        └── faridpur_theme_manager/  # Lagom-Style Admin Addon
            ├── faridpur_theme_manager.php  # Module schema & Admin UI
            └── hooks.php                   # Smarty $themeSettings hook
```

---

## 🚀 Installation & Deployment Guide

### Option A: Upload Full Suite (Recommended - Fastest)
1. In your workspace, locate `faridpur-fastycloud-full-suite.zip`.
2. Connect to your server via **cPanel File Manager** or **FTP**.
3. Upload `faridpur-fastycloud-full-suite.zip` directly into your **WHMCS Root Directory** (where `configuration.php` lives, typically `/home/username/public_html/` or `/home/username/public_html/billing/`).
4. Right-click the zip file in cPanel and click **Extract**. It will automatically extract into `templates/` and `modules/addons/`.

### Option B: Upload Individual Packages
1. Upload `faridpur-fastycloud.zip` to `whmcs/templates/` and extract it.
2. Upload `faridpur_theme_manager.zip` to `whmcs/modules/addons/` and extract it.

---

## ⚙️ Activation in WHMCS Admin

### Step 1: Activate the Theme
1. Log in to your **WHMCS Admin Area**.
2. Navigate to **System Settings** (wrench icon top-right) > **General Settings**.
3. Under the **General** tab, find the **Template** dropdown.
4. Select **Faridpur FastyCloud**.
5. Click **Save Changes**.

### Step 2: Activate the Theme Manager Addon (Lagom-Style Options)
1. In WHMCS Admin, go to **System Settings** > **Addon Modules**.
2. Locate **Faridpur Theme Manager (Lagom Style)**.
3. Click the **Activate** button.
4. After activation, click **Configure**:
   - In **Access Control**, check **Full Administrator** (and any other staff roles you wish to grant access).
   - Click **Save Changes**.

### Step 3: Configure Your Brand Options
1. In the top admin navigation menu, click **Addons** > **Faridpur Theme Manager**.
2. You can now configure:
   - **Styles**: Select your favorite preset palette or input custom brand colors.
   - **Hero & Content**: Customize your headline, subheadline, and domain search placeholder.
   - **WhatsApp Support**: Update your WhatsApp number and pre-filled message.
   - **Product IDs**: Enter your exact WHMCS product IDs (`pid`) so the buy buttons order your packages.
   - **Payment Badges**: Toggle bKash, Nagad, Rocket, Visa, Mastercard, PayPal on/off.
   - **Custom Code**: Add custom CSS or tracking scripts.
3. Click **Save Settings**.

### Step 4: Clear Template Cache
1. In WHMCS Admin, go to **System Settings** > **System Cleanup** (or **Utilities** > **System** > **System Cleanup**).
2. Click **Empty Template Cache**.
3. Visit your client area homepage to see your fully functional, FastyCloud-styled Faridpur Web Host portal!

---

## 🛠️ Why Was the Previous Upload "Broken"?
1. **Missing Includes in Child Themes**: In WHMCS Smarty 3, `{include file="$template/includes/head.tpl"}` searches strictly inside the active theme directory (`templates/faridpur-fastycloud/includes/`). If these files do not exist locally in the child theme folder, Smarty halts with an include error rather than falling back to the parent theme.
2. **Missing WHMCS Internal Grid Structure**: Internal pages (`clientarea.php`, `cart.php`, `supporttickets.php`, `viewinvoice.php`) require `#main-body` with `$primarySidebar` and `.primary-content` containers. Without them, internal elements lost their grid alignment and collapsed.

Both issues are 100% resolved in this version with self-contained include templates and robust layout containers.
