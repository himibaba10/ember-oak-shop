/** The parts of a Store API product that we read. */
export interface StorePrices {
	price: string;
	currency_minor_unit: number;
	currency_prefix: string;
	currency_suffix: string;
}

export interface StoreProduct {
	id: number;
	name: string;
	short_description: string;
	images: { src: string; alt: string }[];
	prices: StorePrices;
	is_in_stock: boolean;
	on_sale: boolean;
	low_stock_remaining: number | null;
	tags: { slug: string }[];
}

/** A product category, as the Store API returns it. */
export interface StoreCategory {
	id: number;
	name: string;
	count: number;
}
