<?php
// 1. Enqueue Parent & Child Styles + Custom Solar Calculator JS
add_action( 'wp_enqueue_scripts', 'solar_child_enqueue_assets' );
function solar_child_enqueue_assets() {
    wp_enqueue_style( 'storefront-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'solar-child-style', get_stylesheet_uri(), array( 'storefront-style' ), '1.0.0' );
    wp_enqueue_script( 'solar-calculator-js', get_stylesheet_directory_uri() . '/solar-calculator.js', array(), '1.0.0', true );
}

// 2. Display "Trade Grade Certified" Badge on Shop Product Cards
add_action( 'woocommerce_before_shop_loop_item_title', 'solar_add_trade_badge', 15 );
function solar_add_trade_badge() {
    echo '<span class="trade-badge">Trade Grade Certified</span>';
}

// 3. Apply Automatic 5% Bulk Discount for 2+ Units in Cart
add_action( 'woocommerce_cart_calculate_fees', 'solar_bulk_order_discount' );
function solar_bulk_order_discount( $cart ) {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }

    if ( $cart->get_cart_contents_count() >= 2 ) {
        $discount = $cart->get_subtotal() * 0.05;
        $cart->add_fee( 'Bulk Equipment Discount (5%)', -$discount );
    }
}

// 4. Add Custom "Installation State" Dropdown Field to Checkout
add_filter( 'woocommerce_checkout_fields', 'solar_custom_checkout_field' );
function solar_custom_checkout_field( $fields ) {
    $fields['billing']['billing_install_state'] = array(
        'type'     => 'select',
        'label'    => 'Installation / Delivery State',
        'required' => true,
        'options'  => array(
            ''      => 'Select State',
            'Osun'  => 'Osun State',
            'Lagos' => 'Lagos State',
            'Oyo'   => 'Oyo State',
            'Abuja' => 'FCT Abuja',
            'Other' => 'Other Nigerian State',
        ),
        'priority' => 65,
    );
    return $fields;
}

// 5. Save Custom Checkout Field to Order Metadata
add_action( 'woocommerce_checkout_update_order_meta', 'solar_save_custom_checkout_field' );
function solar_save_custom_checkout_field( $order_id ) {
    if ( ! empty( $_POST['billing_install_state'] ) ) {
        update_post_meta( $order_id, '_installation_state', sanitize_text_field( $_POST['billing_install_state'] ) );
    }
}

// 6. Shortcode [solar_calculator] to Embed JS Load Estimator on Any Page
add_shortcode( 'solar_calculator', 'solar_render_calculator_shortcode' );
function solar_render_calculator_shortcode() {
    ob_start(); ?>
    <div class="solar-calc-box" id="solar-load-calculator">
        <h3>Solar &amp; Inverter Load Estimator</h3>
        <p>Enter appliance quantities to estimate total wattage and recommended inverter size:</p>

        <div class="solar-calc-row">
            <label for="qty-fan">Standing / Ceiling Fans (75W each)</label>
            <input type="number" id="qty-fan" min="0" value="2">
        </div>
        <div class="solar-calc-row">
            <label for="qty-tv">LED TV &amp; Decoder (120W each)</label>
            <input type="number" id="qty-tv" min="0" value="1">
        </div>
        <div class="solar-calc-row">
            <label for="qty-fridge">Inverter Refrigerator (180W each)</label>
            <input type="number" id="qty-fridge" min="0" value="1">
        </div>
        <div class="solar-calc-row">
            <label for="qty-bulb">LED Bulbs (15W each)</label>
            <input type="number" id="qty-bulb" min="0" value="6">
        </div>

        <button type="button" id="calc-solar-btn" class="button alt">Calculate Recommended System</button>

        <div class="solar-calc-result" id="solar-calc-output" style="display:none;"></div>
    </div>
    <?php
    return ob_get_clean();
}
