import { describe, expect, it } from 'vitest';
import { getQualifyingAmount } from './amount';

// $56.00 of candles with 8% tax, and nothing off.
const totals = {
	total_items: '5600',
	total_items_tax: '448',
	total_discount: '0',
	total_discount_tax: '0',
};

// The same basket with a $10.00 coupon.
const withCoupon = {
	...totals,
	total_discount: '1000',
	total_discount_tax: '80',
};

describe( 'getQualifyingAmount', () => {
	it( 'leaves tax out when prices are shown without it', () => {
		expect( getQualifyingAmount( totals, {} ) ).toBe( 5600 );
	} );

	it( 'counts tax when prices are shown with it', () => {
		expect( getQualifyingAmount( totals, { includesTax: true } ) ).toBe(
			6048
		);
	} );

	it( 'takes off a coupon and its tax', () => {
		expect( getQualifyingAmount( withCoupon, { includesTax: true } ) ).toBe(
			4968
		);
	} );

	it( 'keeps the full amount when discounts are ignored', () => {
		expect(
			getQualifyingAmount( withCoupon, { ignoreDiscounts: true } )
		).toBe( 5600 );
	} );
} );
