# Hotel Booking Bar for Elementor

A WordPress plugin that adds a **Hotel Booking Bar** widget to Elementor. It includes separate date and guest panels, updating summaries, and an external booking redirect.

## Install

1. Download **simple-hotel-booking.zip** from the [v1.0.0 release](https://github.com/MustafaMM/simple-hotel-booking/releases/tag/v1.0.0).
2. In WordPress, open **Plugins → Add New → Upload Plugin**, upload the ZIP, and activate it.
3. In Elementor, search for **Hotel Booking Bar** and drag it onto the page.

Requires WordPress 6.0+, PHP 7.4+, and Elementor 3.20+. Elementor Pro is not required.

If the WordPress uploader cannot create its uploads directory, extract the plugin folder into `wp-content/plugins/` using File Manager or SFTP, then activate it in WordPress.

## Edit the widget

- **Content:** booking URL, default counts, panel placement, labels, button text, summary wording, and validation messages.
- **Style:** typography, colors, hover states, padding, gaps, borders, corner radii, and shadows for the bar, triggers, Book Now, panels, counters, and calendar.

The range calendar displays two months on desktop and one on small screens. Guest counts have plus/minus controls and support direct entry. Escape, Close, Done, or an outside click closes the panels. Keep the parent Elementor container's overflow visible so panels can extend beyond the bar.

## Booking behavior

The default endpoint is `https://reservations.suttonplace.com/113137`. Book Now validates the selection, then opens that endpoint in the same tab with:

| Parameter | Value |
| --- | --- |
| `adults` | Selected adults; default 2 |
| `children` | Selected children; default 0 |
| `rooms` | Selected rooms; default 1 |
| `datein` | Check-in, formatted `MM/DD/YYYY` |
| `dateout` | Check-out, formatted `MM/DD/YYYY` |
| `domain` | Fixed: `www.revelstokemountainresort.com` |
| `languageid` | Fixed: `1` |

The destination ends in `#/guestsandrooms`. This hands the booking search to the provider; the widget does not confirm a reservation or submit payment. It does not store booking data in WordPress or local storage.

## Source and packaging

The plugin entry point is `simple-hotel-booking.php`; the widget class is in `widgets/booking-widget.php`, and frontend assets are in `assets/`.

To create an installable plugin ZIP from this checkout, run:

```sh
python tools/package.py
```

The output is `dist/simple-hotel-booking.zip`, with one top-level `simple-hotel-booking/` folder. Packaging includes the plugin, runtime assets, licenses, and WordPress readme; development files and Git metadata are excluded.

The **Releases** download is the prepared WordPress installation package.

## Validation

Local checks covered PHP syntax, rendered widget controls, calendar selection, guest counters and validation, URL parameters, date handling across daylight saving time, independent widget instances, editor-style re-rendering, existing calendar globals, and viewport widths of 320, 375, 768, and 1440 pixels. Installation and widget operation were subsequently confirmed by the user in WordPress. The booking provider's interpretation of the final URL still requires an end-to-end check.

## License

Plugin: [GPL-2.0-or-later](LICENSE.txt). Bundled Flatpickr 4.6.13: [MIT](assets/vendor/LICENSE-flatpickr.md). The library is bundled locally, its CSS is scoped to the widget, and its wrapper preserves existing Flatpickr globals.
