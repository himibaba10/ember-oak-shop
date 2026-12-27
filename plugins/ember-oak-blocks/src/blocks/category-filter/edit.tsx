import { useBlockProps } from '@wordpress/block-editor';
import { Spinner } from '@wordpress/components';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';
import useCategories from '../../hooks/use-categories';

export default function Edit() {
	const blockProps = useBlockProps();
	const { categories, failed } = useCategories();

	if ( failed ) {
		return (
			<p { ...blockProps }>
				{ __( 'Could not load the categories.', 'ember-oak' ) }
			</p>
		);
	}

	if ( ! categories ) {
		return (
			<div { ...blockProps }>
				<Spinner />
			</div>
		);
	}

	return (
		<div { ...blockProps }>
			<span className="eo-chip eo-chip--current">
				{ __( 'All', 'ember-oak' ) }
			</span>
			{ categories.map( ( { id, name, count } ) => (
				<span className="eo-chip" key={ id }>
					{ decodeEntities( name ) }
					<span className="eo-chip__count">{ count }</span>
				</span>
			) ) }
		</div>
	);
}
