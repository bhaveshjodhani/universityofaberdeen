<?php
/**
 * Figma Lead Form Popup & Thank You Screen.
 *
 * @package universityofaberdeen
 */

$uoa_modal_programs = get_posts(
	array(
		'post_type'      => 'program',
		'posts_per_page' => 50,
		'post_status'    => 'publish',
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);
?>
<div class="modal-overlay" id="register-interest-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
	<div class="modal-dialog modal-dialog--register">
		<div class="modal-dialog__top">
			<h2 class="modal-dialog__title" id="modal-title"><?php esc_html_e( 'Register your interest', 'universityofaberdeen' ); ?></h2>
			<button class="modal-close" id="modal-close-btn" type="button" aria-label="<?php esc_attr_e( 'Close dialog', 'universityofaberdeen' ); ?>">&times;</button>
		</div>

		<div class="modal-content" id="modal-form-view">
			<form class="modal-form" id="register-form" novalidate>
				<div class="form-group">
					<label for="enquiring-as"><?php esc_html_e( 'I am enquiring as', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
					<div class="select-wrapper">
						<select id="enquiring-as" name="enquiringAs" class="form-control" required>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'universityofaberdeen' ); ?></option>
							<option value="student"><?php esc_html_e( 'Prospective Student', 'universityofaberdeen' ); ?></option>
							<option value="parent"><?php esc_html_e( 'Parent / Guardian', 'universityofaberdeen' ); ?></option>
							<option value="counselor"><?php esc_html_e( 'Education Counselor', 'universityofaberdeen' ); ?></option>
							<option value="other"><?php esc_html_e( 'Other', 'universityofaberdeen' ); ?></option>
						</select>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group">
						<label for="level-interest"><?php esc_html_e( 'Level of interest', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<div class="select-wrapper">
							<select id="level-interest" name="levelInterest" class="form-control" required>
								<option value="" disabled selected><?php esc_html_e( 'Select an option', 'universityofaberdeen' ); ?></option>
								<option value="undergraduate"><?php esc_html_e( 'Undergraduate', 'universityofaberdeen' ); ?></option>
								<option value="postgraduate"><?php esc_html_e( 'Postgraduate', 'universityofaberdeen' ); ?></option>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label for="prog-interest"><?php esc_html_e( 'Programme of interest', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<div class="select-wrapper">
							<select id="prog-interest" name="progInterest" class="form-control" required>
								<option value="" disabled selected><?php esc_html_e( 'Select an option', 'universityofaberdeen' ); ?></option>
								<?php if ( ! empty( $uoa_modal_programs ) ) : ?>
									<?php foreach ( $uoa_modal_programs as $uoa_prog ) : ?>
										<option value="<?php echo esc_attr( $uoa_prog->post_name ); ?>"><?php echo esc_html( $uoa_prog->post_title ); ?></option>
									<?php endforeach; ?>
								<?php else : ?>
									<option value="cs-ai"><?php esc_html_e( 'Computer Science & Artificial Intelligence', 'universityofaberdeen' ); ?></option>
									<option value="business"><?php esc_html_e( 'Global Business Management', 'universityofaberdeen' ); ?></option>
									<option value="biomedical"><?php esc_html_e( 'Biomedical & Life Sciences', 'universityofaberdeen' ); ?></option>
									<option value="finance"><?php esc_html_e( 'International Banking & Finance', 'universityofaberdeen' ); ?></option>
								<?php endif; ?>
							</select>
						</div>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group">
						<label for="first-name"><?php esc_html_e( 'First name', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<input type="text" id="first-name" name="firstName" class="form-control" required>
					</div>
					<div class="form-group">
						<label for="last-name"><?php esc_html_e( 'Last name', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<input type="text" id="last-name" name="lastName" class="form-control" required>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group">
						<label for="country"><?php esc_html_e( 'Country', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<div class="select-wrapper">
							<select id="country" name="country" class="form-control" required>
								<option value="" disabled selected><?php esc_html_e( 'Select an option', 'universityofaberdeen' ); ?></option>
								<option value="india"><?php esc_html_e( 'India', 'universityofaberdeen' ); ?></option>
								<option value="uk"><?php esc_html_e( 'United Kingdom', 'universityofaberdeen' ); ?></option>
								<option value="uae"><?php esc_html_e( 'United Arab Emirates', 'universityofaberdeen' ); ?></option>
								<option value="usa"><?php esc_html_e( 'United States', 'universityofaberdeen' ); ?></option>
								<option value="canada"><?php esc_html_e( 'Canada', 'universityofaberdeen' ); ?></option>
								<option value="other"><?php esc_html_e( 'Other', 'universityofaberdeen' ); ?></option>
							</select>
						</div>
					</div>
					<div class="form-group">
						<label for="city"><?php esc_html_e( 'City', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<div class="select-wrapper">
							<select id="city" name="city" class="form-control" required>
								<option value="" disabled selected><?php esc_html_e( 'Select an option', 'universityofaberdeen' ); ?></option>
								<option value="mumbai"><?php esc_html_e( 'Mumbai', 'universityofaberdeen' ); ?></option>
								<option value="delhi"><?php esc_html_e( 'Delhi NCR', 'universityofaberdeen' ); ?></option>
								<option value="bengaluru"><?php esc_html_e( 'Bengaluru', 'universityofaberdeen' ); ?></option>
								<option value="pune"><?php esc_html_e( 'Pune', 'universityofaberdeen' ); ?></option>
								<option value="hyderabad"><?php esc_html_e( 'Hyderabad', 'universityofaberdeen' ); ?></option>
								<option value="other"><?php esc_html_e( 'Other', 'universityofaberdeen' ); ?></option>
							</select>
						</div>
					</div>
				</div>

				<div class="form-row">
					<div class="form-group">
						<label for="phone-number"><?php esc_html_e( 'Phone number', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<input type="tel" id="phone-number" name="phone" class="form-control" value="+91" placeholder="+91" aria-describedby="phone-number-error" required>
						<span class="form-error" id="phone-number-error" role="alert" hidden><?php esc_html_e( 'Enter a valid phone number with 7 to 15 digits.', 'universityofaberdeen' ); ?></span>
					</div>
					<div class="form-group">
						<label for="email-address"><?php esc_html_e( 'Email', 'universityofaberdeen' ); ?> <span class="required">*</span></label>
						<input type="email" id="email-address" name="email" class="form-control" required>
					</div>
				</div>

				<p class="form-disclaimer">
					<?php esc_html_e( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'universityofaberdeen' ); ?>
					<a href="#privacy"><?php esc_html_e( 'Privacy Policy', 'universityofaberdeen' ); ?></a>
				</p>

				<div class="form-actions">
					<button
						type="submit"
						class="btn btn--gold btn--submit"
						<?php echo function_exists( 'program_track_attr' ) ? program_track_attr( 'button', 'submit-lead-form', 'lead-modal', 'componentButton' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php esc_html_e( 'Submit', 'universityofaberdeen' ); ?>
					</button>
				</div>
			</form>
		</div>

		<div class="modal-success" id="modal-success-view" hidden>
			<div class="success-banner" role="status" aria-live="polite">
				<div class="success-banner__icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="12" r="10" />
						<path d="M8 12l2.5 2.5L16 9" />
					</svg>
				</div>
				<div class="success-banner__content">
					<h3 class="success-banner__title"><?php esc_html_e( 'Thank you for registering your interest', 'universityofaberdeen' ); ?></h3>
					<p class="success-banner__desc"><?php esc_html_e( "We'll send you helpful information and updates about this programme, the application process, and more.", 'universityofaberdeen' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</div>
