import type { RichTextData } from '@wordpress/rich-text';

/** A string while typing; a RichTextData object once read from saved HTML. */
export type RichTextValue = string | RichTextData;

export interface Note {
	text: string;
}

/**
 * Mirrors the attributes in product-highlight/block.json.
 * A `type`, not an `interface`: WordPress requires Record<string, unknown>.
 */
export type ProductHighlightAttributes = {
	productId?: number;
	mediaId?: number;
	mediaUrl?: string;
	mediaAlt: string;
	mediaWidth?: number;
	mediaHeight?: number;
	eyebrow: string;
	description: string;
	notes: Note[];
	buttonText: string;
	align: string;
};

/** The static version's attributes, read from its saved HTML. */
export type LegacyAttributes = {
	productId?: number;
	mediaId?: number;
	mediaUrl?: string;
	mediaAlt: string;
	mediaWidth?: number;
	mediaHeight?: number;
	eyebrow?: RichTextValue;
	title?: RichTextValue;
	description?: RichTextValue;
	notes: { text: RichTextValue }[];
	price?: RichTextValue;
	buttonText?: RichTextValue;
	buttonUrl: string;
	align: string;
};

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
}

/** The parts of a media library item that we read. */
export interface MediaSize {
	url: string;
	width?: number;
	height?: number;
}

export interface MediaItem extends MediaSize {
	id: number;
	alt?: string;
	sizes?: { large?: MediaSize; full?: MediaSize };
}

/** A product category, as the Store API returns it. */
export interface StoreCategory {
	id: number;
	name: string;
	count: number;
}
