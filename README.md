# 🛍️ Shop.co Mobile-First WordPress Theme 

A pixel-perfect, mobile-first e-commerce landing page built with **WordPress** and **Advanced Custom Fields (ACF)**. This project transforms a high-fidelity Figma design into a dynamic, manageable CMS experience.

## 🚀 Technical Highlights

* **Mobile-First Architecture:** Developed specifically for the modern mobile web, ensuring a 390px-width optimized experience.
* **Dynamic Star Rating Engine:** Implemented custom PHP logic to calculate star-fill percentages based on numeric ACF input (0–5), ensuring precise visual representation.
* **Type-Safe PHP Development:** Utilized type-casting and robust error handling to manage ACF data types (Strings vs. Floats) in PHP 8.2+.
* **Optimized ACF Integration:** Structured with Local JSON synchronization (`acf-json`) for version-controlled custom field management.

---

## 🛠️ Tech Stack

| Category | Technology |
| :--- | :--- |
| **Core** | WordPress 6.x+, PHP 8.2 |
| **Styling** | Custom CSS3 (Vanilla) |
| **Plugins** | Advanced Custom Fields (ACF), Custom Post Type(CPT) UI, SVG support |
| **Environment** | LocalWP, VS Code |

---

## 📦 Key Features

### 1. Dynamic Hero Section
Fully manageable via the WordPress dashboard. Admins can update headings, subheadings, and CTA buttons without touching a line of code.

### 2. Intelligent Product Grid
* **Automatic Discounts:** Logic calculates and displays percentage-based discount badges.
* **Responsive Alignment:** Uses CSS Grid to maintain perfect vertical rhythm between product titles, ratings, and pricing.
* **Dynamic Star Logic:** PHP-driven "masking" technique to show partial/half stars based on decimal values.

### 3. Brand Logo Bar
A seamless, high-contrast brand bar integrated directly into the hero flow, supporting up to 5 custom brand logos via ACF fields.

---

## 🛠️ Installation & Setup

1.  **Clone the Repository:**
    ```bash
    git clone [https://github.com/your-username/Shop.co.git](https://github.com/your-username/Shop.co.git)
    ```
2.  **Theme Activation:**
    Move the folder into your `/wp-content/themes/` directory and activate it via the WordPress Dashboard.
3.  **ACF Sync:**
    Go to **ACF > Field Groups** and click **Sync Available** to automatically import the pre-configured field groups from the `acf-json` folder.
4.  **Permalinks:**
    Ensure Permalinks are set to `Post Name` for optimal routing.

---

## 📝 Performance & SEO
* **Asset Loading:** Leveraged `wp_enqueue_scripts` for non-blocking CSS delivery.
* **Semantic HTML:** Utilized `<main>`, `<section>`, and `<header>` tags for better accessibility and SEO crawling.
* **Clean Code:** Minimalist `functions.php` focusing on performance and standard WordPress hooks.

---