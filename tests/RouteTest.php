<?php
/**
 * A request's route, however it was typed.
 *
 * @package SugarCommerce\Rest
 */

declare( strict_types=1 );

namespace SugarCommerce\Rest\Tests;

use SugarCommerce\Rest\Route;
use SugarCommerce\Rest\Tests\Support\TestCase;
use WP_REST_Request;

final class RouteTest extends TestCase {

	public function test_every_spelling_wordpress_answers_is_one_route(): void {
		foreach ( [ '/acme/v1/orders', '/acme/v1/ORDERS', '/Acme/V1/orders/', "/acme/v1/orders\n" ] as $typed ) {
			$this->assertSame( '/acme/v1/orders', Route::of( new WP_REST_Request( 'GET', $typed ) ), $typed );
		}

		$this->assertSame( '/acme/v1/orders/12', Route::of( new WP_REST_Request( 'GET', '/acme/v1/orders/12' ) ) );
	}
}
