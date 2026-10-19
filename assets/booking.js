(function () {
  "use strict";
  const instances = new WeakMap();
  let hookRegistered = false;

  class HotelBooking {
    constructor(root) {
      this.root = root;
      this.config = JSON.parse(root.dataset.shbConfig);
      this.text = this.config.text;
      this.form = root.querySelector(".shb-form");
      this.status = root.querySelector("[data-shb-status]");
      this.calendar = null;
      this.dates = [];
      this.active = null;
      this.abort = new AbortController();
      this.listen(root, "click", (event) => this.click(event));
      this.listen(root, "input", (event) => {
        if (event.target.matches("[data-shb-count]")) {
          this.syncGuests();
          this.message("");
        }
      });
      this.listen(this.form, "submit", (event) => this.book(event));
      this.listen(document, "pointerdown", (event) => {
        if (!root.contains(event.target)) this.close(false);
      });
      this.listen(document, "focusin", (event) => {
        if (!root.contains(event.target)) this.close(false);
      });
      this.listen(root, "keydown", (event) => {
        if (event.key === "Escape" && this.active) {
          event.preventDefault();
          event.stopPropagation();
          this.close(true);
        }
        if (event.key === "Enter" && event.target.matches("[data-shb-count]")) {
          event.preventDefault();
          this.finishGuests();
        }
      });
      this.listen(window, "resize", () => this.resize());
      this.listen(window, "scroll", () => this.position(), { capture: true, passive: true });
      this.syncGuests();
    }

    listen(target, type, callback, options = {}) {
      target.addEventListener(type, callback, { ...options, signal: this.abort.signal });
    }

    click(event) {
      const button = event.target.closest("button");
      if (!button || !this.root.contains(button)) return;
      if (button.dataset.shbTrigger) {
        this.active === button.dataset.shbTrigger ? this.close(true) : this.open(button.dataset.shbTrigger);
      } else if (button.hasAttribute("data-shb-close")) {
        this.close(true);
      } else if (button.hasAttribute("data-shb-clear")) {
        if (this.calendar) this.calendar.clear();
        this.dates = [];
        this.syncDates();
        this.message("");
      } else if (button.dataset.shbDone === "dates") {
        if (this.validDates()) { this.message(""); this.close(true); }
      } else if (button.dataset.shbDone === "guests") {
        this.finishGuests();
      } else if (button.hasAttribute("data-shb-step")) {
        const input = this.root.querySelector(`[data-shb-count="${button.dataset.shbField}"]`);
        const current = Number.isFinite(input.valueAsNumber) ? input.valueAsNumber : Number(input.min);
        input.value = Math.min(Number(input.max), Math.max(Number(input.min), Math.trunc(current) + Number(button.dataset.shbStep)));
        this.syncGuests();
        this.message("");
      }
    }

    open(name) {
      this.close(false);
      this.active = name;
      this.root.classList.add("shb-is-open");
      const panel = this.root.querySelector(`[data-shb-panel="${name}"]`);
      panel.hidden = false;
      this.root.querySelector(`[data-shb-trigger="${name}"]`).setAttribute("aria-expanded", "true");
      if (name === "dates" && !this.calendar) {
        if (typeof window.SHBFlatpickr !== "function") {
          this.message(this.text.error_calendar);
          this.close(true);
          return;
        }
        this.calendar = window.SHBFlatpickr(this.root.querySelector("[data-shb-calendar]"), {
          mode: "range",
          inline: true,
          showMonths: window.innerWidth >= 700 ? 2 : 1,
          minDate: "today",
          dateFormat: "Y-m-d",
          disableMobile: true,
          monthSelectorType: "static",
          onChange: (dates) => {
            this.dates = dates.slice();
            this.syncDates();
            this.message("");
            this.position();
          }
        });
      }
      this.resize();
      requestAnimationFrame(() => {
        if (this.active !== name) return;
        const target = name === "dates"
          ? panel.querySelector(".flatpickr-day.selected, .flatpickr-day.today:not(.flatpickr-disabled), .flatpickr-day:not(.flatpickr-disabled):not(.prevMonthDay):not(.nextMonthDay)")
          : panel.querySelector("[data-shb-count]");
        if (target) target.focus({ preventScroll: true });
      });
    }

    close(restoreFocus) {
      if (!this.active) return;
      const name = this.active;
      this.root.querySelector(`[data-shb-panel="${name}"]`).hidden = true;
      const trigger = this.root.querySelector(`[data-shb-trigger="${name}"]`);
      trigger.setAttribute("aria-expanded", "false");
      this.root.classList.remove("shb-is-open");
      this.active = null;
      if (restoreFocus) trigger.focus({ preventScroll: true });
    }

    resize() {
      if (this.calendar) {
        const months = window.innerWidth >= 700 ? 2 : 1;
        if (this.calendar.config.showMonths !== months) this.calendar.set("showMonths", months);
      }
      this.position();
    }

    position() {
      if (!this.active || !this.root.isConnected) return;
      const panel = this.root.querySelector(`[data-shb-panel="${this.active}"]`);
      const bar = this.root.querySelector(".shb-bar").getBoundingClientRect();
      const trigger = this.root.querySelector(`[data-shb-trigger="${this.active}"]`).getBoundingClientRect();
      const rootRect = this.root.getBoundingClientRect();
      const gap = 8;
      const above = Math.max(0, bar.top - 16 - gap);
      const below = Math.max(0, window.innerHeight - bar.bottom - 16 - gap);
      panel.style.maxHeight = "none";
      const height = panel.getBoundingClientRect().height;
      let up = this.config.position === "above" || (this.config.position !== "below" && (above >= height || above > below));
      if ((up ? above : below) < 140 && (up ? below : above) > (up ? above : below)) up = !up;
      panel.style.maxHeight = Math.max(120, up ? above : below) + "px";
      const actualHeight = panel.getBoundingClientRect().height;
      const width = panel.getBoundingClientRect().width;
      const left = Math.max(16, Math.min(trigger.left, window.innerWidth - width - 16));
      panel.style.left = left - rootRect.left + "px";
      panel.style.top = (up ? bar.top - actualHeight - gap : bar.bottom + gap) - rootRect.top + "px";
    }

    readCounts() {
      const counts = {};
      for (const input of this.root.querySelectorAll("[data-shb-count]")) {
        if (!input.checkValidity() || !Number.isInteger(input.valueAsNumber)) return null;
        counts[input.dataset.shbCount] = input.valueAsNumber;
      }
      return counts;
    }

    syncGuests() {
      for (const button of this.root.querySelectorAll("[data-shb-step]")) {
        const input = this.root.querySelector(`[data-shb-count="${button.dataset.shbField}"]`);
        button.disabled = Number(button.dataset.shbStep) < 0 ? input.valueAsNumber <= Number(input.min) : input.valueAsNumber >= Number(input.max);
      }
      const counts = this.readCounts();
      if (!counts) return;
      const guests = counts.adults + counts.children;
      this.root.querySelector('[data-shb-summary="guests"]').textContent =
        `${guests} ${guests === 1 ? this.text.guest_one : this.text.guest_many}, ${counts.rooms} ${counts.rooms === 1 ? this.text.room_one : this.text.room_many}`;
    }

    finishGuests() {
      if (!this.readCounts()) {
        this.message(this.text.error_guests);
        const invalid = this.root.querySelector("[data-shb-count]:invalid");
        if (invalid) invalid.reportValidity();
        return;
      }
      this.syncGuests();
      this.message("");
      this.close(true);
    }

    validDates() {
      return this.dates.length === 2 && this.dates[1].getTime() > this.dates[0].getTime();
    }

    apiDate(date) {
      return `${String(date.getMonth() + 1).padStart(2, "0")}/${String(date.getDate()).padStart(2, "0")}/${date.getFullYear()}`;
    }

    syncDates() {
      const valid = this.validDates();
      this.root.querySelector('[data-shb-done="dates"]').disabled = !valid;
      this.root.querySelector('[data-shb-value="datein"]').value = valid ? this.apiDate(this.dates[0]) : "";
      this.root.querySelector('[data-shb-value="dateout"]').value = valid ? this.apiDate(this.dates[1]) : "";
      const format = new Intl.DateTimeFormat(document.documentElement.lang || "en", { month: "short", day: "numeric", year: "numeric" });
      this.root.querySelector('[data-shb-summary="dates"]').textContent = valid
        ? `${format.format(this.dates[0])} – ${format.format(this.dates[1])}`
        : this.text.dates_placeholder;
    }

    message(text) {
      this.status.textContent = text;
      this.status.hidden = !text;
    }

    book(event) {
      event.preventDefault();
      if (!this.validDates()) {
        this.open("dates");
        this.message(this.dates.length === 2 ? this.text.error_order : this.text.error_dates);
        return;
      }
      const counts = this.readCounts();
      if (!counts) {
        this.open("guests");
        this.message(this.text.error_guests);
        return;
      }
      const url = new URL(this.config.endpoint, window.location.href);
      if (!/^https?:$/.test(url.protocol)) return;
      const values = {
        adults: counts.adults,
        children: counts.children,
        datein: this.apiDate(this.dates[0]),
        dateout: this.apiDate(this.dates[1]),
        domain: "www.revelstokemountainresort.com",
        languageid: "1",
        rooms: counts.rooms
      };
      for (const [key, value] of Object.entries(values)) url.searchParams.set(key, String(value));
      url.hash = "/guestsandrooms";
      // Cancelable event supports integrations without making a reservation.
      const booking = new CustomEvent("shb:book", { bubbles: true, cancelable: true, detail: { url: url.href } });
      if (this.root.dispatchEvent(booking)) window.location.assign(url.href);
    }

    destroy() {
      this.abort.abort();
      if (this.calendar) this.calendar.destroy();
      instances.delete(this.root);
    }
  }

  function init(scope) {
    const roots = scope.matches && scope.matches("[data-shb-root]") ? [scope] : scope.querySelectorAll("[data-shb-root]");
    for (const root of roots) {
      if (!instances.has(root)) instances.set(root, new HotelBooking(root));
    }
  }

  function registerHook() {
    if (hookRegistered || !window.elementorFrontend || !window.elementorFrontend.hooks) return;
    hookRegistered = true;
    window.elementorFrontend.hooks.addAction("frontend/element_ready/simple-hotel-booking.default", ($scope) => init($scope[0]));
  }

  if (window.jQuery) window.jQuery(window).on("elementor/frontend/init", registerHook);
  registerHook();
  function boot() {
    init(document);
    new MutationObserver((changes) => {
      for (const change of changes) {
        for (const node of change.removedNodes) {
          if (node.nodeType !== 1) continue;
          const roots = node.matches("[data-shb-root]") ? [node] : node.querySelectorAll("[data-shb-root]");
          for (const root of roots) if (!root.isConnected && instances.has(root)) instances.get(root).destroy();
        }
        for (const node of change.addedNodes) if (node.nodeType === 1) init(node);
      }
    }).observe(document.body, { childList: true, subtree: true });
  }
  document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", boot, { once: true }) : boot();
})();
