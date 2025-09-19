<?php
/* Template Name: Compare Homes */

get_header();
?>

<div style="display:flex; justify-content:center; padding:100px;">
    <div class="compare-homes" style="max-width:900px; width:100%; text-align:center;">

        <h1 style="margin-bottom:40px;">Compare Homes</h1>

        <form method="get" style="margin-bottom:50px;">
            <p style="font-weight:bold; margin-bottom:20px;">Select homes to compare:</p>

            <?php
            $homes = get_posts([
                'post_type' => 'facility',
                'posts_per_page' => -1,
            ]);
            foreach ($homes as $home) {
                $checked = (isset($_GET['homes']) && in_array($home->ID, $_GET['homes'])) ? 'checked' : '';
                echo '<label style="display:inline-block; margin:10px 15px; padding:10px 20px; border:1px solid #ccc; border-radius:8px; cursor:pointer; background:#f9f9f9;">';
                echo '<input type="checkbox" name="homes[]" value="' . esc_attr($home->ID) . '" ' . $checked . ' style="margin-right:10px;">';
                echo esc_html($home->post_title);
                echo '</label>';
            }
            ?>

            <div style="margin-top:30px;">
                <input type="submit" value="Compare" style="padding:12px 30px; font-size:16px; border:none; border-radius:8px; background-color:#0073aa; color:#fff; cursor:pointer;">
            </div>
        </form>

        <?php
        if (!empty($_GET['homes'])) {
            $selected_homes = array_map('intval', $_GET['homes']);

            echo '<table border="1" cellpadding="10" style="width:100%; margin-top:20px; border-collapse:collapse; text-align:left;">';
            echo '<tr><th></th>';

            foreach ($selected_homes as $home_id) {
                echo '<th style="background:#f0f0f0;">' . get_the_title($home_id) . '</th>';
            }
            echo '</tr>';

            // Fields to display
            $fields = [
                'address' => 'Address',
                'price_min' => 'Price',
                'rooms' => 'Number of Rooms',
                'nurse_ratio' => 'Nurse-to-Resident Ratio',
                'care_24_7' => '24/7 Care',
                'multilingual_staff' => 'Languages',
                'services' => 'Services', // Taxonomy
            ];

            foreach ($fields as $key => $label) {
                echo '<tr><td><strong>' . $label . '</strong></td>';
                foreach ($selected_homes as $home_id) {

                    // Services taxonomy
                    if ($key === 'services') {
                        $terms = wp_get_post_terms($home_id, 'services');
                        if (!is_wp_error($terms) && !empty($terms)) {
                            $term_names = wp_list_pluck($terms, 'name');
                            $value = implode(', ', $term_names);
                        } else {
                            $value = '-';
                        }
                    } else {
                        $value = get_field($key, $home_id); // ACF field

                        // Handle arrays (like multilingual_staff)
                        if (is_array($value)) {
                            $value = implode(', ', $value);
                        }

                        // Handle true/false (like care_24_7)
                        if ($key === 'care_24_7') {
                            $value = $value ? 'Yes' : 'No';
                        }

                        // Handle price formatting
                        if ($key === 'price_min' || $key === 'price_max') {
                            $min = get_field('price_min', $home_id);
                            $max = get_field('price_max', $home_id);
                            if ($min && $max) {
                                $value = '$' . number_format($min) . ' – $' . number_format($max);
                            } elseif ($min) {
                                $value = '$' . number_format($min);
                            } elseif ($max) {
                                $value = '$' . number_format($max);
                            } else {
                                $value = '-';
                            }
                        }
                    }

                    echo '<td>' . ($value ? $value : '-') . '</td>';
                }
                echo '</tr>';
            }

            echo '</table>';
        }
        ?>
    </div>
</div>

<?php
get_footer();
?>
