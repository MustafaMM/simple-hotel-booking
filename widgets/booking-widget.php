<?php
namespace SHB;

use Elementor\Controls_Manager as C;
use Elementor\Group_Control_Typography as Typography;
use Elementor\Group_Control_Border as Border;
use Elementor\Group_Control_Box_Shadow as Shadow;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Booking_Widget extends \Elementor\Widget_Base {
	public function get_name() { return 'simple-hotel-booking'; }
	public function get_title() { return esc_html__( 'Hotel Booking Bar', 'simple-hotel-booking' ); }
	public function get_icon() { return 'eicon-calendar'; }
	public function get_categories() { return array( 'general' ); }
	public function get_keywords() { return array( 'hotel', 'booking', 'dates', 'guests', 'reservation' ); }
	public function get_script_depends() { return array( 'shb-booking' ); }
	public function get_style_depends() { return array( 'shb-booking' ); }
	protected function is_dynamic_content(): bool { return true; }

	private function text_defaults() {
		return array(
			'dates_label' => array( 'Dates label', 'Dates' ),
			'dates_placeholder' => array( 'Empty dates text', 'Choose your dates' ),
			'guests_label' => array( 'Guests label', 'Guests & rooms' ),
			'book_text' => array( 'Book button', 'Book Now' ),
			'date_title' => array( 'Date panel title', 'Choose your dates' ),
			'date_help' => array( 'Calendar instructions', 'Select check-in, then check-out.' ),
			'guest_title' => array( 'Guest panel title', 'Guests & rooms' ),
			'adults_label' => array( 'Adults label', 'Adults' ),
			'children_label' => array( 'Children label', 'Children' ),
			'rooms_label' => array( 'Rooms label', 'Rooms' ),
			'done_text' => array( 'Done button', 'Done' ),
			'clear_text' => array( 'Clear dates button', 'Clear' ),
			'close_text' => array( 'Close button accessible label', 'Close' ),
			'guest_one' => array( 'Guest singular', 'Guest' ),
			'guest_many' => array( 'Guest plural', 'Guests' ),
			'room_one' => array( 'Room singular', 'Room' ),
			'room_many' => array( 'Room plural', 'Rooms' ),
			'error_dates' => array( 'Missing dates message', 'Please choose your check-in and check-out dates.' ),
			'error_order' => array( 'Invalid dates message', 'Check-out must be after check-in.' ),
			'error_guests' => array( 'Invalid guests message', 'Please check the guest and room counts.' ),
			'error_calendar' => array( 'Calendar loading message', 'The booking calendar could not load. Please reload the page.' ),
		);
	}

	private function color( $id, $label, $variable ) {
		$this->add_control( $id, array(
			'label' => $label, 'type' => C::COLOR,
			'selectors' => array( '{{WRAPPER}} .shb' => '--shb-' . $variable . ': {{VALUE}};' ),
		) );
	}

	private function typography( $name, $label, $selector ) {
		$this->add_group_control( Typography::get_type(), array(
			'name' => $name, 'label' => $label, 'selector' => '{{WRAPPER}} ' . $selector,
		) );
	}

	private function dimensions( $id, $label, $selector, $property ) {
		$this->add_responsive_control( $id, array(
			'label' => $label, 'type' => C::DIMENSIONS, 'size_units' => array( 'px', 'em', '%' ),
			'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
	}

	protected function register_controls() {
		$this->start_controls_section( 'booking_settings', array( 'label' => 'Booking settings' ) );
		$this->add_control( 'endpoint', array(
			'label' => 'Booking URL', 'type' => C::TEXT, 'label_block' => true,
			'default' => 'https://reservations.suttonplace.com/113137',
			'description' => 'The domain and languageid parameters are fixed to Revelstoke and 1.',
		) );
		foreach ( array( 'adults' => array( 2, 1 ), 'children' => array( 0, 0 ), 'rooms' => array( 1, 1 ) ) as $key => $values ) {
			$this->add_control( 'default_' . $key, array( 'label' => 'Default ' . $key, 'type' => C::NUMBER, 'min' => $values[1], 'max' => 99, 'step' => 1, 'default' => $values[0] ) );
		}
		$this->add_control( 'panel_position', array( 'label' => 'Panel position', 'type' => C::SELECT,
			'default' => 'auto', 'options' => array( 'auto' => 'Auto (prefer above)', 'above' => 'Above', 'below' => 'Below' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'labels', array( 'label' => 'Text & labels' ) );
		foreach ( $this->text_defaults() as $key => $entry ) {
			if ( strpos( $key, 'error_' ) === 0 || in_array( $key, array( 'guest_one', 'guest_many', 'room_one', 'room_many', 'close_text' ), true ) ) { continue; }
			$this->add_control( $key, array( 'label' => $entry[0], 'type' => C::TEXT, 'default' => $entry[1], 'label_block' => true ) );
		}
		$this->end_controls_section();
		$this->start_controls_section( 'wording', array( 'label' => 'Summary wording & messages' ) );
		foreach ( $this->text_defaults() as $key => $entry ) {
			if ( strpos( $key, 'error_' ) !== 0 && ! in_array( $key, array( 'guest_one', 'guest_many', 'room_one', 'room_many', 'close_text' ), true ) ) { continue; }
			$this->add_control( $key, array( 'label' => $entry[0], 'type' => C::TEXT, 'default' => $entry[1], 'label_block' => true ) );
		}
		$this->end_controls_section();

		$this->start_controls_section( 'bar_style', array( 'label' => 'Booking bar', 'tab' => C::TAB_STYLE ) );
		$this->typography( 'base_type', 'Base typography', '.shb' );
		$this->color( 'bar_bg', 'Background', 'bar-bg' );
		$this->dimensions( 'bar_padding', 'Padding', '.shb-bar', 'padding' );
		$this->dimensions( 'bar_radius', 'Corner radius', '.shb-bar', 'border-radius' );
		$this->add_responsive_control( 'bar_gap', array( 'label' => 'Gap', 'type' => C::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 80 ) ), 'selectors' => array( '{{WRAPPER}} .shb-bar' => 'gap: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_group_control( Border::get_type(), array( 'name' => 'bar_border', 'selector' => '{{WRAPPER}} .shb-bar' ) );
		$this->add_group_control( Shadow::get_type(), array( 'name' => 'bar_shadow', 'selector' => '{{WRAPPER}} .shb-bar' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'trigger_style', array( 'label' => 'Dates & guests buttons', 'tab' => C::TAB_STYLE ) );
		$this->typography( 'label_type', 'Small label typography', '.shb-label' );
		$this->typography( 'summary_type', 'Selected value typography', '.shb-summary' );
		foreach ( array( 'trigger-bg' => 'Background', 'trigger-hover' => 'Hover / open background', 'label-color' => 'Small label color', 'summary-color' => 'Selected value color', 'icon-color' => 'Icon color', 'focus-color' => 'Keyboard focus color' ) as $variable => $label ) {
			$this->color( str_replace( '-', '_', $variable ), $label, $variable );
		}
		$this->dimensions( 'trigger_padding', 'Padding', '.shb-trigger', 'padding' );
		$this->dimensions( 'trigger_radius', 'Corner radius', '.shb-trigger', 'border-radius' );
		$this->add_group_control( Border::get_type(), array( 'name' => 'trigger_border', 'selector' => '{{WRAPPER}} .shb-trigger' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'book_style', array( 'label' => 'Book Now button', 'tab' => C::TAB_STYLE ) );
		$this->typography( 'book_type', 'Typography', '.shb-book' );
		foreach ( array( 'book-bg' => 'Background', 'book-color' => 'Text color', 'book-hover-bg' => 'Hover background', 'book-hover-color' => 'Hover text color' ) as $variable => $label ) {
			$this->color( str_replace( '-', '_', $variable ), $label, $variable );
		}
		$this->dimensions( 'book_padding', 'Padding', '.shb-book', 'padding' );
		$this->dimensions( 'book_radius', 'Corner radius', '.shb-book', 'border-radius' );
		$this->add_group_control( Border::get_type(), array( 'name' => 'book_border', 'selector' => '{{WRAPPER}} .shb-book' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'panel_style', array( 'label' => 'Panels & counters', 'tab' => C::TAB_STYLE ) );
		$this->typography( 'panel_type', 'Panel typography', '.shb-panel' );
		$this->typography( 'panel_title_type', 'Panel title typography', '.shb-panel-title' );
		foreach ( array( 'panel-bg' => 'Panel background', 'panel-color' => 'Panel text', 'muted-color' => 'Instructions / muted text', 'line-color' => 'Dividers / input borders', 'counter-bg' => 'Counter background', 'counter-color' => 'Counter text', 'action-bg' => 'Done button background', 'action-color' => 'Done button text', 'action-hover' => 'Done button hover', 'error-color' => 'Error messages' ) as $variable => $label ) {
			$this->color( str_replace( '-', '_', $variable ), $label, $variable );
		}
		$this->dimensions( 'panel_padding', 'Padding', '.shb-panel', 'padding' );
		$this->dimensions( 'panel_radius', 'Corner radius', '.shb-panel', 'border-radius' );
		$this->add_group_control( Border::get_type(), array( 'name' => 'panel_border', 'selector' => '{{WRAPPER}} .shb-panel' ) );
		$this->add_group_control( Shadow::get_type(), array( 'name' => 'panel_shadow', 'selector' => '{{WRAPPER}} .shb-panel' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'calendar_style', array( 'label' => 'Calendar', 'tab' => C::TAB_STYLE ) );
		$this->typography( 'calendar_type', 'Calendar typography', '.shb-calendar-host' );
		foreach ( array( 'calendar-color' => 'Date text', 'calendar-muted' => 'Weekdays / unavailable dates', 'calendar-hover' => 'Date hover background', 'selected-bg' => 'Selected date background', 'selected-color' => 'Selected date text', 'range-bg' => 'Between dates background', 'range-color' => 'Between dates text' ) as $variable => $label ) {
			$this->color( str_replace( '-', '_', $variable ), $label, $variable );
		}
		$this->end_controls_section();
	}

	private function icon( $kind ) {
		$paths = array(
			'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
			'guests' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
			'close' => '<path d="m6 6 12 12M6 18 18 6"/>',
		);
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $paths[$kind] . '</svg>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$t = array();
		foreach ( $this->text_defaults() as $key => $entry ) { $t[$key] = isset( $s[$key] ) ? $s[$key] : $entry[1]; }
		$counts = array(
			'adults' => min( 99, max( 1, (int) ( $s['default_adults'] ?? 2 ) ) ),
			'children' => min( 99, max( 0, (int) ( $s['default_children'] ?? 0 ) ) ),
			'rooms' => min( 99, max( 1, (int) ( $s['default_rooms'] ?? 1 ) ) ),
		);
		$endpoint = esc_url_raw( $s['endpoint'] ?? 'https://reservations.suttonplace.com/113137', array( 'https', 'http' ) );
		if ( ! $endpoint ) { $endpoint = 'https://reservations.suttonplace.com/113137'; }
		$config = array( 'endpoint' => $endpoint, 'position' => $s['panel_position'] ?? 'auto', 'text' => $t );
		$id = wp_unique_id( 'shb-' . $this->get_id() . '-' );
		$total = $counts['adults'] + $counts['children'];
		$summary = $total . ' ' . ( $total === 1 ? $t['guest_one'] : $t['guest_many'] ) . ', ' . $counts['rooms'] . ' ' . ( $counts['rooms'] === 1 ? $t['room_one'] : $t['room_many'] );
		?>
		<div class="shb" data-shb-root data-shb-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<form class="shb-form" action="<?php echo esc_url( $endpoint ); ?>" method="get" novalidate>
				<div class="shb-bar">
					<?php foreach ( array( 'dates' => 'calendar', 'guests' => 'guests' ) as $panel => $icon ) : ?>
					<button class="shb-trigger" type="button" data-shb-trigger="<?php echo esc_attr( $panel ); ?>" aria-expanded="false" aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $id . '-' . $panel ); ?>">
						<span class="shb-label"><?php echo $this->icon( $icon ); /* Static SVG. */ ?><span><?php echo esc_html( $t[$panel . '_label'] ); ?></span></span>
						<span class="shb-summary" data-shb-summary="<?php echo esc_attr( $panel ); ?>"><?php echo esc_html( $panel === 'dates' ? $t['dates_placeholder'] : $summary ); ?></span>
					</button>
					<?php endforeach; ?>
					<button class="shb-book" type="submit"><?php echo esc_html( $t['book_text'] ); ?></button>
				</div>
				<section class="shb-panel shb-dates-panel" id="<?php echo esc_attr( $id . '-dates' ); ?>" data-shb-panel="dates" role="dialog" aria-modal="false" aria-labelledby="<?php echo esc_attr( $id . '-date-title' ); ?>" hidden>
					<div class="shb-panel-header"><h3 class="shb-panel-title" id="<?php echo esc_attr( $id . '-date-title' ); ?>"><?php echo esc_html( $t['date_title'] ); ?></h3><button class="shb-close" type="button" data-shb-close aria-label="<?php echo esc_attr( $t['close_text'] ); ?>"><?php echo $this->icon( 'close' ); ?></button></div>
					<p class="shb-help"><?php echo esc_html( $t['date_help'] ); ?></p>
					<div class="shb-calendar-host"><input type="text" class="shb-calendar-input" data-shb-calendar aria-label="<?php echo esc_attr( $t['date_title'] ); ?>" tabindex="-1" readonly></div>
					<div class="shb-panel-footer"><button class="shb-clear" type="button" data-shb-clear><?php echo esc_html( $t['clear_text'] ); ?></button><button class="shb-action" type="button" data-shb-done="dates" disabled><?php echo esc_html( $t['done_text'] ); ?></button></div>
				</section>
				<section class="shb-panel shb-guests-panel" id="<?php echo esc_attr( $id . '-guests' ); ?>" data-shb-panel="guests" role="dialog" aria-modal="false" aria-labelledby="<?php echo esc_attr( $id . '-guest-title' ); ?>" hidden>
					<div class="shb-panel-header"><h3 class="shb-panel-title" id="<?php echo esc_attr( $id . '-guest-title' ); ?>"><?php echo esc_html( $t['guest_title'] ); ?></h3><button class="shb-close" type="button" data-shb-close aria-label="<?php echo esc_attr( $t['close_text'] ); ?>"><?php echo $this->icon( 'close' ); ?></button></div>
					<?php foreach ( $counts as $key => $value ) : ?>
					<div class="shb-counter-row">
						<label for="<?php echo esc_attr( $id . '-' . $key ); ?>"><?php echo esc_html( $t[$key . '_label'] ); ?></label>
						<div class="shb-counter">
							<button type="button" class="shb-step" data-shb-step="-1" data-shb-field="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Decrease %s', 'simple-hotel-booking' ), $t[$key . '_label'] ) ); ?>">−</button>
							<input id="<?php echo esc_attr( $id . '-' . $key ); ?>" name="<?php echo esc_attr( $key ); ?>" data-shb-count="<?php echo esc_attr( $key ); ?>" type="number" min="<?php echo $key === 'children' ? '0' : '1'; ?>" max="99" step="1" value="<?php echo esc_attr( $value ); ?>" required inputmode="numeric">
							<button type="button" class="shb-step" data-shb-step="1" data-shb-field="<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Increase %s', 'simple-hotel-booking' ), $t[$key . '_label'] ) ); ?>">+</button>
						</div>
					</div>
					<?php endforeach; ?>
					<div class="shb-panel-footer shb-end"><button class="shb-action" type="button" data-shb-done="guests"><?php echo esc_html( $t['done_text'] ); ?></button></div>
				</section>
				<input type="hidden" name="datein" data-shb-value="datein"><input type="hidden" name="dateout" data-shb-value="dateout">
				<input type="hidden" name="domain" value="www.revelstokemountainresort.com"><input type="hidden" name="languageid" value="1">
				<p class="shb-status" role="status" aria-live="polite" data-shb-status hidden></p>
				<noscript><?php echo esc_html__( 'Please enable JavaScript to use the booking calendar.', 'simple-hotel-booking' ); ?></noscript>
			</form>
		</div>
		<?php
	}
}
