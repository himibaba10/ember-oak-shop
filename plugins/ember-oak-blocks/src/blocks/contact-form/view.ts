import {
	getContext,
	getElement,
	store,
	withSyncEvent,
} from '@wordpress/interactivity';

type Field = 'name' | 'email' | 'message';

// Printed by render.php for each form.
interface Context {
	url: string;
	isSending: boolean;
	isSent: boolean;
	isInvalid: boolean;
	isFailed: boolean;
	isLimited: boolean;
	errors: Record< Field, string >;
	invalid: Record< Field, boolean >;
}

// What the endpoint answers.
interface Reply {
	saved?: boolean;
	data?: { errors?: Partial< Record< Field, string > > };
}

const FIELDS: Field[] = [ 'name', 'email', 'message' ];

// Focus once the page has redrawn and the element is no longer hidden.
const focusSoon = ( form: HTMLElement, selector: string ) =>
	setTimeout(
		() => form.querySelector< HTMLElement >( selector )?.focus(),
		50
	);

store( 'ember-oak/contact', {
	actions: {
		// withSyncEvent: preventDefault() must run the moment the form is sent.
		send: withSyncEvent( function* ( event: SubmitEvent ) {
			event.preventDefault();

			const context = getContext< Context >();
			const form = event.target as HTMLFormElement;

			if ( context.isSending ) {
				return; // Ignore double clicks.
			}
			context.isSending = true;
			context.isInvalid = false;
			context.isFailed = false;
			context.isLimited = false;
			// Errors from the last try may no longer be true.
			FIELDS.forEach( ( field ) => {
				context.errors[ field ] = '';
				context.invalid[ field ] = false;
			} );

			try {
				const response = ( yield fetch( context.url, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(
						Object.fromEntries( new FormData( form ) )
					),
				} ) ) as Response;
				const reply = ( yield response.json() ) as Reply;
				const errors = reply.data?.errors;

				// Show the errors in this reply, if any.
				FIELDS.forEach( ( field ) => {
					context.errors[ field ] = errors?.[ field ] ?? '';
					context.invalid[ field ] = Boolean( errors?.[ field ] );
				} );

				if ( response.ok && reply.saved ) {
					form.reset();
					context.isSent = true;
					focusSoon( form, '.eo-contact-form__sent' );
				} else if ( errors ) {
					context.isInvalid = true;
					focusSoon( form, '[aria-invalid="true"]' );
				} else if ( response.status === 429 ) {
					context.isLimited = true;
				} else {
					context.isFailed = true;
				}
			} catch {
				// No connection, or a reply we could not read. What they typed stays.
				context.isFailed = true;
			}

			context.isSending = false;
		} ),
		reset() {
			const context = getContext< Context >();
			const form = getElement().ref?.closest( 'form' );

			context.isSent = false;

			if ( form ) {
				focusSoon( form, 'input' );
			}
		},
	},
	callbacks: {
		// We show our own messages. Without JavaScript the browser's still work.
		init() {
			( getElement().ref as HTMLFormElement ).noValidate = true;
		},
	},
} );
