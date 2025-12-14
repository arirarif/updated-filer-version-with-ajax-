<?php
if (!defined('ABSPATH')) {
    exit;
}

class Wheels_Elementor_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'wheels_widget';
    }

    public function get_title() {
        return __('Tire Filter Widget', 'wheels-elementor-widgets');
    }

    public function get_icon() {
        return 'eicon-circle-o';
    }

    public function get_categories() {
        return ['wheels-category'];
    }

    public function get_keywords() {
        return ['tires', 'wheels', 'filter', 'search'];
    }

    protected function register_controls() {
        // General Settings
        $this->start_controls_section(
            'general_section',
            [
                'label' => __('General Settings', 'wheels-elementor-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => __('Button Text', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Find Tires', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'background_image',
            [
                'label' => __('Background Image', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Filter Fields - Season, Size, Height, Width
        $this->start_controls_section(
            'filter_section',
            [
                'label' => __('Filter Fields', 'wheels-elementor-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Season field name (checkbox)
        $this->add_control(
            'season_field',
            [
                'label' => __('Season Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'season-summer-e9bae7e',
                'description' => __('ACF field name for Season (checkbox)', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'season_label',
            [
                'label' => __('Season Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Season',
            ]
        );

        // Size field name
        $this->add_control(
            'size_field',
            [
                'label' => __('Size Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'customs-search-filter-size-e9bae7e',
                'description' => __('ACF field name for Size', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'size_label',
            [
                'label' => __('Size Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Size',
            ]
        );

        // Height field name
        $this->add_control(
            'height_field',
            [
                'label' => __('Height Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'height-search-filter-profile-e9bae7e',
                'description' => __('ACF field name for Height', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'height_label',
            [
                'label' => __('Height Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Height',
            ]
        );

        // Width field name
        $this->add_control(
            'width_field',
            [
                'label' => __('Width Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'search-filter-width-e9bae7e',
                'description' => __('ACF field name for Width', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'width_label',
            [
                'label' => __('Width Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Width',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Get field names
        $season_field = $settings['season_field'] ?: 'season-summer-e9bae7e';
        $size_field = $settings['size_field'] ?: 'customs-search-filter-size-e9bae7e';
        $height_field = $settings['height_field'] ?: 'height-search-filter-profile-e9bae7e';
        $width_field = $settings['width_field'] ?: 'search-filter-width-e9bae7e';

        // Get values from products (ensure arrays are returned)
        $season_values = $this->get_field_values($season_field) ?? [];
        $size_values = $this->get_field_values($size_field) ?? [];
        $height_values = $this->get_field_values($height_field) ?? [];
        $width_values = $this->get_field_values($width_field) ?? [];

        // Labels
        $season_label = $settings['season_label'] ?: 'Season';
        $size_label = $settings['size_label'] ?: 'Size';
        $height_label = $settings['height_label'] ?: 'Height';
        $width_label = $settings['width_label'] ?: 'Width';
        $button_text = $settings['button_text'] ?: 'Find Tires';
        $bg_image = $settings['background_image']['url'] ?? '';

        // Get shop URL
        $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
        ?>

        <div class="wheels-wrapper" <?php echo $bg_image ? 'style="background-image: url(\'' . esc_url($bg_image) . '\')"' : ''; ?>>
            <div class="search-filter-container">
                <form id="wheels-filter-form" action="<?php echo esc_url($shop_url); ?>" method="GET">

                    <!-- Search Filter Fields Container -->
                    <div class="search-filter-fields-container">
                        <div class="search-filter-fields">

                            <!-- Width -->
                            <div class="search-filter-item">
                                <div class="search-filter-item__title"><?php echo esc_html($width_label); ?></div>
                                <div class="search-filter-item__input-field">
                                    <select name="meta_<?php echo esc_attr($width_field); ?>" id="search-filter-width" class="select searchFormField">
                                        <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                                        <?php if (!empty($width_values)): ?>
                                            <?php foreach ($width_values as $value): ?>
                                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Height -->
                            <div class="search-filter-item">
                                <div class="search-filter-item__title"><?php echo esc_html($height_label); ?></div>
                                <div class="search-filter-item__input-field">
                                    <select name="meta_<?php echo esc_attr($height_field); ?>" id="search-filter-profile" class="select searchFormField">
                                        <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                                        <?php if (!empty($height_values)): ?>
                                            <?php foreach ($height_values as $value): ?>
                                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Size -->
                            <div class="search-filter-item">
                                <div class="search-filter-item__title"><?php echo esc_html($size_label); ?></div>
                                <div class="search-filter-item__input-field">
                                    <select name="meta_<?php echo esc_attr($size_field); ?>" id="search-filter-size" class="select searchFormField">
                                        <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                                        <?php if (!empty($size_values)): ?>
                                            <?php foreach ($size_values as $value): ?>
                                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Season Selector -->
                    <div class="search-filter-season">
                        <?php if (!empty($season_values)): ?>
                            <?php foreach ($season_values as $value): ?>
                                <?php
                                $season_id = 'season-input-' . sanitize_title($value);
                                $icon_class = '';
                                $value_lower = strtolower($value);

                                if (strpos($value_lower, 'summer') !== false || strpos($value_lower, 'sommer') !== false) {
                                    $icon_class = 'search-filter-season__so';
                                } elseif (strpos($value_lower, 'winter') !== false) {
                                    $icon_class = 'search-filter-season__wi';
                                } elseif (strpos($value_lower, 'all') !== false || strpos($value_lower, 'ganz') !== false) {
                                    $icon_class = 'search-filter-season__gan';
                                } else {
                                    $icon_class = 'search-filter-season__so';
                                }
                                ?>
                                <div class="search-filter-season-item">
                                    <input id="<?php echo esc_attr($season_id); ?>"
                                           name="meta_<?php echo esc_attr($season_field); ?>"
                                           value="<?php echo esc_attr($value); ?>"
                                           type="radio"
                                           class="season-marker">
                                    <label class="<?php echo esc_attr($icon_class); ?>" for="<?php echo esc_attr($season_id); ?>"></label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="search-filter-season-item">
                                <input id="season-input-summer" name="meta_<?php echo esc_attr($season_field); ?>" value="summer" type="radio" class="season-marker">
                                <label class="search-filter-season__so" for="season-input-summer"></label>
                            </div>
                            <div class="search-filter-season-item">
                                <input id="season-input-winter" name="meta_<?php echo esc_attr($season_field); ?>" value="winter" type="radio" class="season-marker" checked="checked">
                                <label class="search-filter-season__wi" for="season-input-winter"></label>
                            </div>
                            <div class="search-filter-season-item">
                                <input id="season-input-allseason" name="meta_<?php echo esc_attr($season_field); ?>" value="allseason" type="radio" class="season-marker">
                                <label class="search-filter-season__gan" for="season-input-allseason"></label>
                            </div>
                        <?php endif; ?>
                    </div>

                    <input type="hidden" name="post_type" value="product">

                    <!-- Submit Button -->
                    <div class="search-filter-footer">
                        <button type="submit" class="search-filter-footer__result-button btn-wrapper">
                            <span class="btn-text"><?php echo esc_html($button_text); ?></span>
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <script type="text/javascript">
        (function() {
            // Remove empty parameters before submit
            document.getElementById('wheels-filter-form').addEventListener('submit', function(e) {
                // Handle select dropdowns
                var selects = this.querySelectorAll('select');
                selects.forEach(function(select) {
                    if (!select.value || select.value === '') {
                        select.removeAttribute('name');
                    }
                });

                // Handle radio buttons - remove unchecked ones
                var radios = this.querySelectorAll('input[type="radio"]');
                radios.forEach(function(radio) {
                    if (!radio.checked) {
                        radio.removeAttribute('name');
                    }
                });
            });
        })();
        </script>
        <?php
    }

    /**
     * Get unique field values from WooCommerce products
     */
    private function get_field_values($field_name) {
        global $wpdb;

        if (empty($field_name)) {
            return [];
        }

        $values = [];

        // Get unique values from WooCommerce products
        $results = $wpdb->get_col($wpdb->prepare(
            "SELECT DISTINCT pm.meta_value
             FROM {$wpdb->postmeta} pm
             INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
             WHERE pm.meta_key = %s
             AND pm.meta_value != ''
             AND pm.meta_value IS NOT NULL
             AND p.post_type = 'product'
             AND p.post_status = 'publish'
             ORDER BY pm.meta_value ASC",
            $field_name
        ));

        if (!empty($results) && is_array($results)) {
            foreach ($results as $value) {
                // Skip empty values, zeros, and false values
                if (empty($value) && $value !== '0' && $value !== 0) {
                    continue;
                }

                // Handle serialized arrays (for backward compatibility with checkbox fields)
                if (is_serialized($value)) {
                    $unserialized = maybe_unserialize($value);
                    if (is_array($unserialized)) {
                        foreach ($unserialized as $v) {
                            $v = trim($v);
                            if (!empty($v) && !in_array($v, $values, true)) {
                                $values[] = $v;
                            }
                        }
                    } elseif (!empty($unserialized) && !in_array($unserialized, $values, true)) {
                        $values[] = $unserialized;
                    }
                } else {
                    $value = trim($value);
                    if (!in_array($value, $values, true)) {
                        $values[] = $value;
                    }
                }
            }
        }

        // Sort naturally and re-index array
        if (!empty($values)) {
            sort($values, SORT_NATURAL);
            $values = array_values(array_unique($values));
        }

        return $values;
    }
}
