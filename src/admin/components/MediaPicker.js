import { __ } from '@wordpress/i18n';

export default function MediaPicker( { imageId, imageUrl, onSelect, onRemove } ) {
	const openMediaLibrary = () => {
		if ( typeof window.wp === 'undefined' || ! window.wp.media ) {
			return;
		}

		const frame = window.wp.media( {
			title: __( 'Select Section Image', 'universityofaberdeen' ),
			button: {
				text: __( 'Use this image', 'universityofaberdeen' ),
			},
			library: {
				type: 'image',
			},
			multiple: false,
		} );

		frame.on( 'select', () => {
			const selection = frame.state().get( 'selection' ).first();
			if ( ! selection ) {
				return;
			}
			const attachment = selection.toJSON();
			const previewUrl =
				attachment.sizes?.medium?.url ||
				attachment.sizes?.thumbnail?.url ||
				attachment.url ||
				'';

			onSelect( Number( attachment.id ) || 0, previewUrl );
		} );

		frame.open();
	};

	return (
		<div className="uoa-media-box">
			<div>
				<div className="uoa-field-label">
					<span>{ __( 'Optional Image', 'universityofaberdeen' ) }</span>
				</div>
				<div className="uoa-media-preview">
					{ imageUrl ? (
						<img src={ imageUrl } alt={ __( 'Section preview', 'universityofaberdeen' ) } />
					) : (
						<span>{ __( 'No image selected', 'universityofaberdeen' ) }</span>
					) }
				</div>
			</div>
			<div className="uoa-media-actions">
				<button
					type="button"
					className="uoa-btn uoa-btn--ghost uoa-btn--sm"
					onClick={ openMediaLibrary }
				>
					{ imageId ? __( 'Replace Image', 'universityofaberdeen' ) : __( 'Choose Image', 'universityofaberdeen' ) }
				</button>
				{ imageId > 0 && (
					<button
						type="button"
						className="uoa-btn uoa-btn--danger uoa-btn--sm"
						onClick={ onRemove }
					>
						{ __( 'Remove', 'universityofaberdeen' ) }
					</button>
				) }
			</div>
		</div>
	);
}
