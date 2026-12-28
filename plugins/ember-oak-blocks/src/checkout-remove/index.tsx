/**
 * The X button in each row of the checkout's order summary.
 */
import { createRoot } from '@wordpress/element';

import './mark-rows';
import './style.scss';
import RemoveButtons from './remove-buttons';

// WooCommerce owns the page, so our component gets its own element to live in.
// It never needs to be on the page: the buttons will be sent into the rows.
createRoot( document.createElement( 'div' ) ).render( <RemoveButtons /> );
