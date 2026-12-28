import { describe, expect, it } from 'vitest';
import { getDeliveryProgress } from './progress';

// Amounts are in cents: 6000 is $60.
describe( 'getDeliveryProgress', () => {
	it( 'says how much is left below the target', () => {
		expect( getDeliveryProgress( 4200, 6000 ) ).toEqual( {
			remaining: 1800,
			percent: 70,
			isFree: false,
		} );
	} );

	it( 'stops at 0 left and 100 percent above the target', () => {
		expect( getDeliveryProgress( 8400, 6000 ) ).toEqual( {
			remaining: 0,
			percent: 100,
			isFree: true,
		} );
	} );

	it( 'does not round up to 100 percent one cent short', () => {
		expect( getDeliveryProgress( 5999, 6000 ) ).toEqual( {
			remaining: 1,
			percent: 99,
			isFree: false,
		} );
	} );

	it( 'returns nothing when there is no free delivery rule', () => {
		expect( getDeliveryProgress( 4200, 0 ) ).toBeNull();
	} );
} );
