=== Simple Hotel Booking for Elementor ===
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

INSTALL
1. WordPress > Plugins > Add New > Upload Plugin.
2. Upload simple-hotel-booking.zip, install, and activate.
3. Open your page in Elementor and search for "Hotel Booking Bar".
4. Drag the widget onto the page.
5. Change wording in Content and appearance in Style.

Elementor 3.20 or later is required. Elementor Pro is not required.
This is a regular Elementor widget, including in editors that also offer Atomic elements.

CONTENT
- Booking URL (pre-filled with https://reservations.suttonplace.com/113137).
- Default adults, children and rooms: 2, 0, 1.
- Panel position: auto, above or below.
- Dates/guests labels, empty dates prompt, panel titles, calendar instructions,
  Book Now, Done, Clear, guest/room singular and plural, and validation messages.

STYLE
- Booking bar: base typography, background, padding, gap, border, radius, shadow.
- Dates/guests: small-label and summary typography, text/icon colors, backgrounds,
  hover/open background, padding, border, radius and keyboard focus color.
- Book Now: typography, normal/hover colors, padding, border and radius.
- Panels/counters: typography, titles, backgrounds, text, dividers, padding,
  border, radius, shadow and Done button colors.
- Calendar: typography, date/weekday colors, selected date colors, range colors
  and hover background.
Elementor typography controls include font family, size, weight and other standard options.
Spacing and typography use Elementor's responsive controls where supported.

BEHAVIOR
Dates opens an inline range calendar (two months on desktop, one on small screens).
The dates summary updates after a complete range is selected. Done closes the panel.
Guests opens adults, children and rooms, with +/- buttons and editable number inputs.
Selections persist while opening/closing panels, and summaries update immediately.
Only one panel is open at a time. Escape, Close, or clicking outside closes it.
Book Now requires check-out after check-in and valid whole-number guest counts.
Counters are limited to 99 per field as a UI bound; actual occupancy is checked by the booking service.
The mobile layout puts Dates and Guests in one row and Book Now below them.

BOOKING DESTINATION
Book Now navigates to the Booking URL with:
adults, children, datein, dateout, domain, languageid, rooms
Dates are formatted MM/DD/YYYY. The URL ends in #/guestsandrooms.
domain is fixed to www.revelstokemountainresort.com.
languageid is fixed to 1.
No promo field is included because no promo parameter was supplied.
This passes a booking search to the external booking site; it does not confirm a reservation.

LAYOUT NOTE
Keep the containing Elementor container's overflow visible so anchored panels can
extend beyond the booking bar. The widget positions panels to fit the viewport.
Avoid entrance/motion transforms on ancestors if they change the coordinate scale.

ASSETS & PRIVACY
Flatpickr 4.6.13 is included locally. There is no runtime CDN dependency.
Its stylesheet is scoped to this widget; existing Flatpickr globals are preserved.
No booking information is stored in WordPress or local storage by this plugin.
Only clicking Book Now navigates to the external booking service.

THIRD-PARTY LICENSE
Flatpickr: MIT, copyright the Flatpickr contributors.
See assets/vendor/LICENSE-flatpickr.md.
The distribution wraps the library to preserve existing globals and scopes its CSS.

VALIDATION
PHP syntax, widget rendering/controls, calendar interaction, guest counters,
URL parameters, multiple instances, and desktop/mobile layout were checked locally.
A live WordPress/Elementor installation and the booking provider's interpretation
of the URL were not available for end-to-end verification.
