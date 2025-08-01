<?php
namespace OtslrForms\Routes;

use OtslrForms\Routes\OtslrRoutes;

class OtslrImportRoute extends OtslrRoutes {
    protected $routes = [
        'import' => [
            'methods' => 'POST',
            'callback' => 'import',
            'path' => '/import',
        ],
    ];

    private $columns = [];

    public function boot() {
        $this->register_routes();
    }

    public function set_columns($columns) {
        $this->columns = [
            'standard' => $columns[0],
            'product_group' => $columns[1],
            'nominal_size' => $columns[2],
            'item_number' => $columns[3],
            'item_description' => $columns[4],
            'carton_qty' => $columns[5],
            'skid_qty' => $columns[6],
            'order_quantity' => $columns[7],
            'add_to_quote' => $columns[8],
            'remove_from_quote' => $columns[9],
            'sku_specific_dwg' => $columns[10],
            'bim_object' => $columns[11],
            'gauge' => $columns[12],
            'inlet_diameter' => $columns[13],
            'outlet_diameter' => $columns[14],
            'space_below_duct' => $columns[15],
            'angle' => $columns[16],
            'material_type' => $columns[17],
            'fire_stop' => $columns[18],
            'damper' => $columns[19],
            'screen' => $columns[20],
            'equivalent_length' => $columns[21],
            'weight_per_piece' => $columns[22],
            'import_id' => 'import_id'
        ];
    }

    public function import(\WP_REST_Request $request) {
        $file = $request->get_file_params();
    
        if (!$file) {
            return new \WP_Error('missing_file', 'Missing file', ['status' => 400]);
        }
    
        if (!file_exists($file['file']['tmp_name'])) {
            return new \WP_Error('file_not_found', 'Uploaded file not found', ['status' => 400]);
        }
    
        $csv = array_map('str_getcsv', file($file['file']['tmp_name']));
        if (!$csv) {
            return new \WP_Error('invalid_csv', 'Invalid CSV format', ['status' => 400]);
        }
    
        $csv = array_map(function($row) use ($csv) {
            return array_combine($csv[0], $row);
        }, array_slice($csv, 1));
    
        $attributes = [
            'gauge' => 'Gauge',
            'inlet_diameter' => 'Inlet Diameter (In)',
            'space_below_duct' => 'Space Below Duct (In)',
        ];
    
        $product_name = "INLET BOOT";
        $existing_product = get_posts([
            'post_type' => 'product',
            'title' => $product_name,
            'numberposts' => 1
        ]);
    
        if ($existing_product) {
            $parent_product_id = $existing_product[0]->ID;
        } else {
            $parent_product_id = wp_insert_post([
                'post_title' => $product_name,
                'post_type' => 'product',
                'post_status' => 'publish',
                'meta_input' => [
                    '_product_type' => 'variable',
                ],
            ]);
    
            if (is_wp_error($parent_product_id)) {
                return new \WP_Error('product_insert_failed', 'Failed to insert product', ['status' => 500]);
            }
        }
    
        $attribute_data = [];
        foreach ($attributes as $key => $label) {
            $attribute_data[] = [
                'name' => $label,
                'value' => '',
                'is_visible' => 1,
                'is_variation' => 1,
                'is_taxonomy' => 0
            ];
        }
        update_post_meta($parent_product_id, '_product_attributes', $attribute_data);
    
        foreach ($csv as $index => $row) {
            $sku = $row['ITEM #']; // SKU from CSV
            $description = $row['ITEM DESCRIPTION'];
            $gauge = $row['GAUGE'];
            $inlet_diameter = $row['INLET DIA. (In)'];
            $space_below_duct = $row['SPACE BELOW DUCT (In)'];
    
            $existing_variation = get_posts([
                'post_type' => 'product_variation',
                'meta_query' => [
                    [
                        'key' => '_sku',
                        'value' => $sku,
                        'compare' => '='
                    ]
                ],
                'numberposts' => 1
            ]);
    
            if ($existing_variation) {
                continue; 
            }
    
            $variation_id = wp_insert_post([
                'post_title' => $product_name . " - " . $sku,
                'post_type' => 'product_variation',
                'post_status' => 'publish',
                'post_parent' => $parent_product_id,
                'meta_input' => [
                    '_sku' => $sku,
                    '_description' => $description,
                    'attribute_pa_gauge' => $gauge,
                    'attribute_pa_inlet_diameter' => $inlet_diameter,
                    'attribute_pa_space_below_duct' => $space_below_duct
                ]
            ]);
    
            if (is_wp_error($variation_id)) {
                return new \WP_Error('variation_insert_failed', 'Failed to insert variation', ['status' => 500]);
            }
        }
    
        return new \WP_REST_Response(['message' => 'Import successful'], 200);
    }
}