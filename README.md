# Solar & Electrical Equipment E-Commerce Store (WordPress & WooCommerce)

Custom WooCommerce storefront and child theme (`storefront-solar-child`) built for solar and electrical equipment sizing and sales.

## Features Implemented
- **Custom WooCommerce PHP Hooks (`functions.php`):**
  - Dynamic **Trade Grade Certified** product badges via `woocommerce_before_shop_loop_item_title`.
  - Automated **5% Bulk Equipment Discount** for orders with 2+ units via `woocommerce_cart_calculate_fees`.
  - Custom checkout metadata fields and order meta persistence.
- **Interactive JavaScript Solar Load Estimator (`solar-calculator.js`):**
  - Calculates total appliance wattage, inverter kVA sizing (with power factor and safety headroom), and recommends matching inverter/battery kits via `[solar_calculator]` shortcode.
- **Responsive Mobile-First Styling (`style.css`).**
