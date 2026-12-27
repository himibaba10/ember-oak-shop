import { RichText, useBlockProps } from '@wordpress/block-editor';
import type { BlockDeprecation, BlockSaveProps } from '@wordpress/blocks';
import type {
	LegacyAttributes,
	ProductHighlightAttributes,
	RichTextValue,
} from '../../types';

const text = ( value?: RichTextValue ) => value?.toString() ?? '';

const v1: BlockDeprecation<
	ProductHighlightAttributes,
	Record< string, unknown >
> = {
	attributes: {
		productId: { type: 'number' },
		mediaId: { type: 'number' },
		mediaUrl: {
			type: 'string',
			source: 'attribute',
			selector: 'img',
			attribute: 'src',
		},
		mediaAlt: {
			type: 'string',
			source: 'attribute',
			selector: 'img',
			attribute: 'alt',
			default: '',
		},
		mediaWidth: { type: 'number' },
		mediaHeight: { type: 'number' },
		eyebrow: {
			type: 'rich-text',
			source: 'rich-text',
			selector: '.eo-highlight__eyebrow',
		},
		title: {
			type: 'rich-text',
			source: 'rich-text',
			selector: '.eo-highlight__title',
		},
		description: {
			type: 'rich-text',
			source: 'rich-text',
			selector: '.eo-highlight__text',
		},
		notes: {
			type: 'array',
			source: 'query',
			selector: '.eo-highlight__notes li',
			query: { text: { type: 'rich-text', source: 'rich-text' } },
			default: [],
		},
		price: {
			type: 'rich-text',
			source: 'rich-text',
			selector: '.eo-highlight__price',
		},
		buttonText: {
			type: 'rich-text',
			source: 'rich-text',
			selector: '.eo-highlight__button',
		},
		buttonUrl: {
			type: 'string',
			source: 'attribute',
			selector: '.eo-highlight__button',
			attribute: 'href',
			default: '#',
		},
		align: { type: 'string', default: 'wide' },
	},
	supports: { html: false, align: [ 'wide', 'full' ] },
	save: ( props: BlockSaveProps< Record< string, unknown > > ) => {
		const attributes = props.attributes as LegacyAttributes;
		const {
			mediaId,
			mediaUrl,
			mediaAlt,
			mediaWidth,
			mediaHeight,
			eyebrow,
			title,
			description,
			notes,
			price,
			buttonText,
			buttonUrl,
		} = attributes;

		const filledNotes = notes.filter(
			( note ) => ! RichText.isEmpty( note.text )
		);

		return (
			<div { ...useBlockProps.save( { className: 'eo-highlight' } ) }>
				{ mediaUrl && (
					<div className="eo-highlight__media">
						<img
							src={ mediaUrl }
							alt={ mediaAlt }
							width={ mediaWidth }
							height={ mediaHeight }
							// WordPress uses this class to add responsive image sizes.
							className={
								mediaId ? `wp-image-${ mediaId }` : undefined
							}
							loading="lazy"
						/>
					</div>
				) }

				<div className="eo-highlight__body">
					{ ! RichText.isEmpty( eyebrow ) && (
						<RichText.Content
							tagName="p"
							className="eo-highlight__eyebrow"
							value={ eyebrow }
						/>
					) }
					{ ! RichText.isEmpty( title ) && (
						<RichText.Content
							tagName="h2"
							className="eo-highlight__title"
							value={ title }
						/>
					) }
					{ ! RichText.isEmpty( description ) && (
						<RichText.Content
							tagName="p"
							className="eo-highlight__text"
							value={ description }
						/>
					) }
					{ filledNotes.length > 0 && (
						<ul className="eo-highlight__notes">
							{ filledNotes.map( ( note, index ) => (
								<RichText.Content
									key={ index }
									tagName="li"
									value={ note.text }
								/>
							) ) }
						</ul>
					) }
					<div className="eo-highlight__buy">
						{ ! RichText.isEmpty( price ) && (
							<RichText.Content
								tagName="span"
								className="eo-highlight__price"
								value={ price }
							/>
						) }
						{ ! RichText.isEmpty( buttonText ) && (
							<RichText.Content
								tagName="a"
								className="eo-highlight__button wp-element-button"
								href={ buttonUrl }
								value={ buttonText }
							/>
						) }
					</div>
				</div>
			</div>
		);
	},
	migrate: (
		attributes: Record< string, unknown >
	): ProductHighlightAttributes => {
		const old = attributes as LegacyAttributes;

		return {
			productId: old.productId,
			mediaId: old.mediaId,
			mediaUrl: old.mediaUrl,
			mediaAlt: old.mediaAlt,
			mediaWidth: old.mediaWidth,
			mediaHeight: old.mediaHeight,
			eyebrow: text( old.eyebrow ),
			description: text( old.description ),
			notes: old.notes.map( ( note ) => ( { text: text( note.text ) } ) ),
			buttonText: text( old.buttonText ),
			align: old.align,
		};
	},
};

const deprecated = [ v1 ];

export default deprecated;
