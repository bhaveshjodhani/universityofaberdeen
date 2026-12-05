import { __ } from '@wordpress/i18n';
import MediaPicker from './MediaPicker';

export default function RepeaterRow( {
	section,
	index,
	total,
	isCollapsed,
	isDragging,
	onToggleCollapse,
	onChange,
	onMoveUp,
	onMoveDown,
	onRemove,
	onDragStart,
	onDragOver,
	onDrop,
	onDragEnd,
} ) {
	return (
		<div
			className={ `uoa-row-card${ isDragging ? ' is-dragging' : '' }` }
			draggable
			onDragStart={ ( event ) => onDragStart( event, index ) }
			onDragOver={ ( event ) => onDragOver( event, index ) }
			onDrop={ ( event ) => onDrop( event, index ) }
			onDragEnd={ onDragEnd }
		>
			<div className={ `uoa-row-card__header${ isCollapsed ? ' is-collapsed' : '' }` }>
				<div className="uoa-row-card__left">
					<span
						className="uoa-drag-handle"
						title={ __( 'Drag to reorder', 'universityofaberdeen' ) }
						aria-hidden="true"
					>
						&#8942;&#8942;
					</span>
					<span className="uoa-row-index">{ index + 1 }</span>
					<span className="uoa-row-title-preview">
						{ section.title ? section.title : __( 'Untitled Content Section', 'universityofaberdeen' ) }
					</span>
				</div>

				<div className="uoa-row-card__controls">
					<button
						type="button"
						className="uoa-btn uoa-btn--ghost uoa-btn--sm"
						onClick={ () => onMoveUp( index ) }
						disabled={ index === 0 }
						aria-label={ __( 'Move section up', 'universityofaberdeen' ) }
					>
						&uarr;
					</button>
					<button
						type="button"
						className="uoa-btn uoa-btn--ghost uoa-btn--sm"
						onClick={ () => onMoveDown( index ) }
						disabled={ index === total - 1 }
						aria-label={ __( 'Move section down', 'universityofaberdeen' ) }
					>
						&darr;
					</button>
					<button
						type="button"
						className="uoa-btn uoa-btn--ghost uoa-btn--sm"
						onClick={ () => onToggleCollapse( section.uid ) }
						aria-expanded={ ! isCollapsed }
					>
						{ isCollapsed ? __( 'Expand', 'universityofaberdeen' ) : __( 'Collapse', 'universityofaberdeen' ) }
					</button>
					<button
						type="button"
						className="uoa-btn uoa-btn--danger uoa-btn--sm"
						onClick={ () => onRemove( index ) }
					>
						{ __( 'Remove', 'universityofaberdeen' ) }
					</button>
				</div>
			</div>

			{ ! isCollapsed && (
				<div className="uoa-row-card__body">
					<div className="uoa-row-fields">
						<div>
							<label
								className="uoa-field-label"
								htmlFor={ `uoa-section-title-${ section.uid }` }
							>
								<span>{ __( 'Section Title', 'universityofaberdeen' ) }</span>
							</label>
							<input
								id={ `uoa-section-title-${ section.uid }` }
								type="text"
								className="uoa-input"
								value={ section.title }
								placeholder={ __( 'e.g. Core Curriculum & Modules', 'universityofaberdeen' ) }
								onChange={ ( event ) =>
									onChange( index, { title: event.target.value } )
								}
							/>
						</div>

						<div>
							<label
								className="uoa-field-label"
								htmlFor={ `uoa-section-desc-${ section.uid }` }
							>
								<span>{ __( 'Description', 'universityofaberdeen' ) }</span>
							</label>
							<textarea
								id={ `uoa-section-desc-${ section.uid }` }
								className="uoa-textarea"
								value={ section.description }
								placeholder={ __( 'Enter key learning outcomes, structure, or module highlights...', 'universityofaberdeen' ) }
								onChange={ ( event ) =>
									onChange( index, { description: event.target.value } )
								}
							/>
						</div>
					</div>

					<MediaPicker
						imageId={ section.image }
						imageUrl={ section.imageUrl }
						onSelect={ ( imageId, imageUrl ) =>
							onChange( index, { image: imageId, imageUrl } )
						}
						onRemove={ () =>
							onChange( index, { image: 0, imageUrl: '' } )
						}
					/>
				</div>
			) }
		</div>
	);
}
