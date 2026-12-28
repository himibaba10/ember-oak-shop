import { describe, expect, it } from 'vitest';
import { formatMoney } from './format';

describe( 'formatMoney', () => {
	it( 'turns cents into a price', () => {
		expect( formatMoney( 1800, 'USD', 2 ) ).toBe( '$18.00' );
	} );

	it( 'returns nothing before the cart has a currency', () => {
		expect( formatMoney( 1800, '', 2 ) ).toBeNull();
	} );
} );
