/**
 * Wheels Elementor Widget - Frontend JS
 * Cascading AJAX filters for tire search
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        var form = $('#wheels-filter-form');

        if (!form.length) {
            return;
        }

        // Get all filter fields
        var $widthField = $('#search-filter-width');
        var $heightField = $('#search-filter-profile');
        var $sizeField = $('#search-filter-size');
        var $seasonContainer = $('.search-filter-season');

        // Track if we're currently updating (to prevent recursive calls)
        var isUpdating = false;

        // Initialize filter change handlers
        function initFilterHandlers() {
            // Width changes - update Height, Size, Season
            $widthField.on('change', function() {
                if (!isUpdating) {
                    updateFilters();
                }
            });

            // Height changes - update Size, Season
            $heightField.on('change', function() {
                if (!isUpdating) {
                    updateFilters();
                }
            });

            // Size changes - update Season
            $sizeField.on('change', function() {
                if (!isUpdating) {
                    updateFilters();
                }
            });

            // Season changes - update other fields
            $seasonContainer.find('input[type="radio"]').on('change', function() {
                if (!isUpdating) {
                    updateFilters();
                }
            });
        }

        // Get current filter values
        function getCurrentFilters() {
            var selectedSeason = $seasonContainer.find('input[type="radio"]:checked').val() || '';

            return {
                width: $widthField.val() || '',
                height: $heightField.val() || '',
                size: $sizeField.val() || '',
                season: selectedSeason,
                width_field: $widthField.data('field-name'),
                height_field: $heightField.data('field-name'),
                size_field: $sizeField.data('field-name'),
                season_field: $seasonContainer.data('field-name')
            };
        }

        // Update filters via AJAX
        function updateFilters() {
            var filters = getCurrentFilters();

            // Only make AJAX call if at least one filter is selected
            if (!filters.width && !filters.height && !filters.size && !filters.season) {
                return;
            }

            isUpdating = true;

            $.ajax({
                url: wheelsAjax.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'wheels_filter_options',
                    nonce: wheelsAjax.nonce,
                    width: filters.width,
                    height: filters.height,
                    size: filters.size,
                    season: filters.season,
                    width_field: filters.width_field,
                    height_field: filters.height_field,
                    size_field: filters.size_field,
                    season_field: filters.season_field
                },
                success: function(response) {
                    if (response.success && response.data) {
                        updateFieldOptions($widthField, response.data.width, filters.width);
                        updateFieldOptions($heightField, response.data.height, filters.height);
                        updateFieldOptions($sizeField, response.data.size, filters.size);
                        updateSeasonOptions(response.data.season, filters.season);
                    }
                    isUpdating = false;
                },
                error: function() {
                    console.error('AJAX error while updating filter options');
                    isUpdating = false;
                }
            });
        }

        // Update select field options
        function updateFieldOptions($field, newOptions, currentValue) {
            if (!$field.length || !Array.isArray(newOptions)) {
                return;
            }

            // Save current value
            var previousValue = currentValue || $field.val();

            // Clear existing options except the first "Select" option
            $field.find('option:not(:first)').remove();

            // Add new options
            if (newOptions.length > 0) {
                $.each(newOptions, function(index, value) {
                    $field.append($('<option>', {
                        value: value,
                        text: value
                    }));
                });

                // Restore previous value if it exists in new options
                if (previousValue && newOptions.indexOf(previousValue) !== -1) {
                    $field.val(previousValue);
                } else {
                    // Reset to default if previous value doesn't exist
                    $field.val('');
                }

                // Enable the field
                $field.prop('disabled', false);
            } else {
                // Disable if no options available
                $field.val('');
                $field.prop('disabled', true);
            }
        }

        // Update season radio options
        function updateSeasonOptions(newSeasons, currentValue) {
            if (!$seasonContainer.length || !Array.isArray(newSeasons)) {
                return;
            }

            var seasonField = $seasonContainer.data('field-name');
            var previousValue = currentValue || $seasonContainer.find('input[type="radio"]:checked').val();

            // If no seasons available, disable all
            if (newSeasons.length === 0) {
                $seasonContainer.find('.search-filter-season-item').hide();
                return;
            }

            // Show/hide season options based on availability
            $seasonContainer.find('.search-filter-season-item').each(function() {
                var $item = $(this);
                var $input = $item.find('input[type="radio"]');
                var seasonValue = $input.val();

                if (newSeasons.indexOf(seasonValue) !== -1) {
                    $item.show();
                    $input.prop('disabled', false);
                } else {
                    $item.hide();
                    $input.prop('disabled', true);
                    // Uncheck if it was checked
                    if ($input.prop('checked')) {
                        $input.prop('checked', false);
                    }
                }
            });

            // Try to restore previous selection
            if (previousValue && newSeasons.indexOf(previousValue) !== -1) {
                $seasonContainer.find('input[value="' + previousValue + '"]').prop('checked', true);
            } else {
                // Select first available season if previous is not available
                if (newSeasons.length > 0) {
                    var firstAvailable = $seasonContainer.find('input[type="radio"]:not(:disabled)').first();
                    if (firstAvailable.length) {
                        firstAvailable.prop('checked', true);
                    }
                }
            }
        }

        // Initialize handlers
        initFilterHandlers();

        // Remove empty parameters before submit
        form.on('submit', function(e) {
            // Handle select dropdowns
            $(this).find('select').each(function() {
                if (!$(this).val() || $(this).val() === '') {
                    $(this).removeAttr('name');
                }
            });

            // Handle radio buttons - remove unchecked ones
            $(this).find('input[type="radio"]').each(function() {
                if (!$(this).prop('checked')) {
                    $(this).removeAttr('name');
                }
            });

            // Handle checkboxes - remove unchecked ones
            $(this).find('input[type="checkbox"]').each(function() {
                if (!$(this).prop('checked')) {
                    $(this).removeAttr('name');
                }
            });
        });
    });

})(jQuery);
