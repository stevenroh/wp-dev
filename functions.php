<?php 
/**
 * Adds `menu_order` as an allowed `orderby` value on [xxx] for post type endpoints.
 *
 * @param array $query_params REST collection query params.
 * @return array Updated REST collection query params.
 */
function add_rest_collection_params($query_params) {
    $query_params['orderby']['enum'][] = 'menu_order';
    return $query_params;
}
add_filter('rest_xxx_collection_params', 'add_rest_collection_params');

/**
 * Increases the REST collection `per_page` upper limit for post type [xxx]
 *
 * @param array $params Endpoint collection parameters.
 * @return array Updated endpoint collection parameters.
 */
function set_collection_per_page($params)
{
	if (isset($params['per_page'])) {
		$params['per_page']['maximum'] = 999;
	}

	return $params;
}
add_filter('rest_xxx_collection_params', 'set_collection_per_page', 10, 1);
