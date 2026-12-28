/**
 * The SSLCommerz plugin sends shoppers to the payment page with a POST form,
 * which that page rejects (405 Method Not Allowed). Visit it normally instead.
 */
document.addEventListener( 'submit', ( event ) => {
	const form = event.target;

	if ( form.id !== 'sslcommerz_payment_form' ) {
		return;
	}

	event.preventDefault();
	// The attribute, because a field named "action" would hide form.action.
	window.location.assign( form.getAttribute( 'action' ) );
} );
