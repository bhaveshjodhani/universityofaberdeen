import { createRoot, render, useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import RepeaterRow from './components/RepeaterRow';
import './admin.scss';

function createEmptySection() {
	return {
		uid: `sec-${ Date.now() }-${ Math.random().toString( 36 ).slice( 2, 7 ) }`,
		title: '',
		description: '',
		image: 0,
		imageUrl: '',
	};
}

function ProgramMetaEditor( { initialData, hiddenInput } ) {
	const [ academicYear, setAcademicYear ] = useState( initialData.academic_year || '' );
	const [ duration, setDuration ] = useState( initialData.duration || '' );
	const [ sections, setSections ] = useState( () => {
		const raw = Array.isArray( initialData.content_sections ) ? initialData.content_sections : [];
		return raw.map( ( item, index ) => ( {
			uid: item.uid || `sec-init-${ index }`,
			title: item.title || '',
			description: item.description || '',
			image: Number( item.image ) || 0,
			imageUrl: item.imageUrl || '',
		} ) );
	} );
	const [ collapsedIds, setCollapsedIds ] = useState( {} );
	const [ dragIndex, setDragIndex ] = useState( null );

	useEffect( () => {
		if ( ! hiddenInput ) {
			return;
		}
		const payload = {
			academic_year: academicYear.trim(),
			duration: duration.trim(),
			content_sections: sections.map( ( item ) => ( {
				title: item.title,
				description: item.description,
				image: Number( item.image ) || 0,
			} ) ),
		};
		hiddenInput.value = JSON.stringify( payload );
	}, [ academicYear, duration, sections, hiddenInput ] );

	const handleAddSection = () => {
		setSections( ( prev ) => [ ...prev, createEmptySection() ] );
	};

	const handleUpdateSection = ( index, patch ) => {
		setSections( ( prev ) =>
			prev.map( ( item, idx ) => ( idx === index ? { ...item, ...patch } : item ) )
		);
	};

	const handleRemoveSection = ( index ) => {
		setSections( ( prev ) => prev.filter( ( _, idx ) => idx !== index ) );
	};

	const reorderSections = ( fromIndex, toIndex ) => {
		if (
			fromIndex === toIndex ||
			fromIndex < 0 ||
			toIndex < 0 ||
			fromIndex >= sections.length ||
			toIndex >= sections.length
		) {
			return;
		}
		setSections( ( prev ) => {
			const next = [ ...prev ];
			const [ moved ] = next.splice( fromIndex, 1 );
			next.splice( toIndex, 0, moved );
			return next;
		} );
	};

	const handleToggleCollapse = ( uid ) => {
		setCollapsedIds( ( prev ) => ( {
			...prev,
			[ uid ]: ! prev[ uid ],
		} ) );
	};

	const handleCollapseAll = ( shouldCollapse ) => {
		if ( ! shouldCollapse ) {
			setCollapsedIds( {} );
			return;
		}
		const map = {};
		sections.forEach( ( item ) => {
			map[ item.uid ] = true;
		} );
		setCollapsedIds( map );
	};

	const handleDragStart = ( event, index ) => {
		setDragIndex( index );
		if ( event.dataTransfer ) {
			event.dataTransfer.effectAllowed = 'move';
		}
	};

	const handleDragOver = ( event ) => {
		event.preventDefault();
	};

	const handleDrop = ( event, dropIndex ) => {
		event.preventDefault();
		if ( dragIndex !== null ) {
			reorderSections( dragIndex, dropIndex );
		}
		setDragIndex( null );
	};

	const handleDragEnd = () => {
		setDragIndex( null );
	};

	const yearMissing = academicYear.trim() === '';
	const durationMissing = duration.trim() === '';

	return (
		<div className="uoa-admin-panel">
			<div className="uoa-admin-header">
				<div>
					<h3 className="uoa-admin-header__title">
						{ __( 'Programme Metadata & Structured Sections', 'universityofaberdeen' ) }
					</h3>
					<p className="uoa-admin-header__subtitle">
						{ __( 'Configure key programme facts and modular curriculum sections shown on cards and detail pages.', 'universityofaberdeen' ) }
					</p>
				</div>
				<span className="uoa-admin-badge">
					{ `${ sections.length } ${ sections.length === 1 ? __( 'Section', 'universityofaberdeen' ) : __( 'Sections', 'universityofaberdeen' ) }` }
				</span>
			</div>

			<div className="uoa-meta-grid">
				<div className="uoa-field-card">
					<label className="uoa-field-label" htmlFor="uoa-academic-year">
						<span>{ __( 'Academic Year', 'universityofaberdeen' ) }</span>
						<span className="uoa-field-hint">{ __( 'e.g. 2025-26', 'universityofaberdeen' ) }</span>
					</label>
					<input
						id="uoa-academic-year"
						type="text"
						className="uoa-input"
						value={ academicYear }
						placeholder="2025-26"
						onChange={ ( event ) => setAcademicYear( event.target.value ) }
					/>
					{ yearMissing && (
						<p className="uoa-field-error">
							{ __( 'Recommended: enter an academic intake year.', 'universityofaberdeen' ) }
						</p>
					) }
				</div>

				<div className="uoa-field-card">
					<label className="uoa-field-label" htmlFor="uoa-duration">
						<span>{ __( 'Duration', 'universityofaberdeen' ) }</span>
						<span className="uoa-field-hint">{ __( 'e.g. 3 Years', 'universityofaberdeen' ) }</span>
					</label>
					<input
						id="uoa-duration"
						type="text"
						className="uoa-input"
						value={ duration }
						placeholder="3 Years"
						onChange={ ( event ) => setDuration( event.target.value ) }
					/>
					{ durationMissing && (
						<p className="uoa-field-error">
							{ __( 'Recommended: enter the programme duration.', 'universityofaberdeen' ) }
						</p>
					) }
				</div>
			</div>

			<div className="uoa-repeater-bar">
				<h4 className="uoa-repeater-bar__title">
					{ __( 'Content Sections (Repeater)', 'universityofaberdeen' ) }
				</h4>
				<div className="uoa-repeater-bar__actions">
					{ sections.length > 0 && (
						<>
							<button
								type="button"
								className="uoa-btn uoa-btn--ghost uoa-btn--sm"
								onClick={ () => handleCollapseAll( true ) }
							>
								{ __( 'Collapse All', 'universityofaberdeen' ) }
							</button>
							<button
								type="button"
								className="uoa-btn uoa-btn--ghost uoa-btn--sm"
								onClick={ () => handleCollapseAll( false ) }
							>
								{ __( 'Expand All', 'universityofaberdeen' ) }
							</button>
						</>
					) }
					<button
						type="button"
						className="uoa-btn uoa-btn--gold"
						onClick={ handleAddSection }
					>
						+ { __( 'Add Section', 'universityofaberdeen' ) }
					</button>
				</div>
			</div>

			{ sections.length === 0 ? (
				<div className="uoa-repeater-empty">
					<p>{ __( 'No content sections added yet. Click "+ Add Section" to build structured programme content.', 'universityofaberdeen' ) }</p>
				</div>
			) : (
				<div className="uoa-repeater-list">
					{ sections.map( ( section, index ) => (
						<RepeaterRow
							key={ section.uid }
							section={ section }
							index={ index }
							total={ sections.length }
							isCollapsed={ Boolean( collapsedIds[ section.uid ] ) }
							isDragging={ dragIndex === index }
							onToggleCollapse={ handleToggleCollapse }
							onChange={ handleUpdateSection }
							onMoveUp={ ( idx ) => reorderSections( idx, idx - 1 ) }
							onMoveDown={ ( idx ) => reorderSections( idx, idx + 1 ) }
							onRemove={ handleRemoveSection }
							onDragStart={ handleDragStart }
							onDragOver={ handleDragOver }
							onDrop={ handleDrop }
							onDragEnd={ handleDragEnd }
						/>
					) ) }
				</div>
			) }
		</div>
	);
}

document.addEventListener( 'DOMContentLoaded', () => {
	const rootEl = document.getElementById( 'uoa-program-meta-root' );
	const hiddenInput = document.getElementById( 'uoa-program-meta-payload' );

	if ( ! rootEl ) {
		return;
	}

	let initialData = {};
	try {
		initialData = JSON.parse( rootEl.getAttribute( 'data-initial' ) || '{}' );
	} catch ( err ) {
		initialData = {};
	}

	if ( typeof createRoot === 'function' ) {
		const root = createRoot( rootEl );
		root.render( <ProgramMetaEditor initialData={ initialData } hiddenInput={ hiddenInput } /> );
	} else {
		render( <ProgramMetaEditor initialData={ initialData } hiddenInput={ hiddenInput } />, rootEl );
	}
} );
