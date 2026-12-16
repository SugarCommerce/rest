<?php
/**
 * The route a request is for.
 *
 * @package     SugarCommerce\Rest
 * @copyright   Copyright (c) 2026, ArrayPress Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace SugarCommerce\Rest;

use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

/**
 * A request's route, in one spelling.
 *
 * WordPress finds a route whatever the case of its letters, and with a
 * line break after it: `/acme/v1/ORDERS` is the orders. get_route() gives
 * back what was typed, so a rule that compares it as it is can be walked
 * past by typing it another way. A rule about a route reads it here.
 *
 * @since 1.0.0
 */
final class Route {

	/**
	 * The route: lower case, from its leading slash, with nothing after it.
	 *
	 * @param WP_REST_Request $request The request.
	 *
	 * @return string Such as `/acme/v1/orders/12`.
	 * @since 1.0.0
	 */
	public static function of( WP_REST_Request $request ): string {
		return strtolower( rtrim( (string) $request->get_route(), "/\n" ) );
	}
}
