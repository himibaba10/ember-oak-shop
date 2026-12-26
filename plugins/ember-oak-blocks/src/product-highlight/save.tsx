import type { BlockSaveProps } from '@wordpress/blocks';
import type { ProductHighlightAttributes } from '../types';
import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save( {
	attributes,
}: BlockSaveProps< ProductHighlightAttributes > ) {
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
}
