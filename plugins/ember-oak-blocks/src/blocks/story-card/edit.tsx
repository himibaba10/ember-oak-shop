import {
	BlockControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	MediaUploadCheck,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import type { BlockEditProps } from '@wordpress/blocks';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

export type Attributes = {
	mediaId?: number;
	mediaSide: 'left' | 'right';
};

type Media = {
	alt_text: string;
	source_url: string;
	media_details?: { sizes?: { large?: { source_url: string } } };
};

// The part of WordPress's own "core" data store that we use.
type CoreSelect = {
	getEntityRecord: ( kind: string, name: string, id: number ) => unknown;
};

const ALLOWED_BLOCKS = [ 'core/paragraph', 'core/heading', 'core/buttons' ];

export default function Edit( {
	attributes: { mediaId, mediaSide },
	setAttributes,
}: BlockEditProps< Attributes > ) {
	// We save only the ID, so look the picture up to show it here.
	const media = useSelect(
		( select ) =>
			mediaId
				? ( (
						select( 'core' ) as unknown as CoreSelect
					 ).getEntityRecord( 'postType', 'attachment', mediaId ) as
						Media | undefined )
				: undefined,
		[ mediaId ]
	);
	const url =
		media?.media_details?.sizes?.large?.source_url ?? media?.source_url;

	const onSelect = ( picked: { id?: number } ) =>
		setAttributes( { mediaId: picked.id } );

	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'eo-story-card__content' },
		{
			allowedBlocks: ALLOWED_BLOCKS,
			// What a new card starts with.
			template: [
				[
					'core/paragraph',
					{
						className: 'is-style-eyebrow',
						placeholder: __( 'Label', 'ember-oak' ),
					},
				],
				[
					'core/heading',
					{ placeholder: __( 'Heading', 'ember-oak' ) },
				],
				[
					'core/paragraph',
					{ placeholder: __( 'Tell the story…', 'ember-oak' ) },
				],
				[
					'core/buttons',
					{},
					[
						[
							'core/button',
							{ placeholder: __( 'Button text', 'ember-oak' ) },
						],
					],
				],
			],
		}
	);

	const blockProps = useBlockProps( {
		className: mediaSide === 'right' ? 'is-media-right' : undefined,
	} );

	return (
		<>
			<BlockControls group="block">
				<ToolbarGroup>
					<ToolbarButton
						icon="align-pull-left"
						label={ __( 'Photo left', 'ember-oak' ) }
						isPressed={ mediaSide === 'left' }
						onClick={ () => setAttributes( { mediaSide: 'left' } ) }
					/>
					<ToolbarButton
						icon="align-pull-right"
						label={ __( 'Photo right', 'ember-oak' ) }
						isPressed={ mediaSide === 'right' }
						onClick={ () =>
							setAttributes( { mediaSide: 'right' } )
						}
					/>
				</ToolbarGroup>
			</BlockControls>
			{ mediaId && (
				<BlockControls group="other">
					<MediaUploadCheck>
						<MediaReplaceFlow
							mediaId={ mediaId }
							mediaURL={ url }
							allowedTypes={ [ 'image' ] }
							accept="image/*"
							onSelect={ onSelect }
						/>
					</MediaUploadCheck>
					<ToolbarGroup>
						<ToolbarButton
							onClick={ () =>
								setAttributes( { mediaId: undefined } )
							}
						>
							{ __( 'Remove photo', 'ember-oak' ) }
						</ToolbarButton>
					</ToolbarGroup>
				</BlockControls>
			) }
			<div { ...blockProps }>
				{ mediaId ? (
					url && (
						<img
							className="eo-story-card__photo"
							src={ url }
							alt={ media?.alt_text ?? '' }
						/>
					)
				) : (
					<MediaUploadCheck>
						<MediaPlaceholder
							className="eo-story-card__picker"
							labels={ {
								title: __( 'Story photo', 'ember-oak' ),
							} }
							allowedTypes={ [ 'image' ] }
							accept="image/*"
							onSelect={ onSelect }
						/>
					</MediaUploadCheck>
				) }
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
