/** Small behaviours for the public site: header shadow, mobile menu, language menu, competition filters, busy buttons. */
(() => {
  const header = document.querySelector("[data-header]");
  const onScroll = () => header && header.toggleAttribute("data-scrolled", window.scrollY > 8);
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  // Mobile menu
  const toggle = document.querySelector("[data-menu-toggle]");
  const menu = document.getElementById("mobile-menu");
  if (toggle && menu) {
    const set = (open) => {
      menu.hidden = !open;
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
      toggle.querySelector("[data-icon-open]").hidden = open;
      toggle.querySelector("[data-icon-close]").hidden = !open;
      document.body.style.overflow = open ? "hidden" : "";
    };
    toggle.addEventListener("click", () => set(menu.hidden));
    document.addEventListener("keydown", (e) => e.key === "Escape" && !menu.hidden && set(false));
  }

  // Language menus: remember the choice so English addresses don't redirect again.
  document.querySelectorAll("[data-lang-menu]").forEach((box) => {
    const btn = box.querySelector("button"), list = box.querySelector("ul");
    const set = (open) => { list.hidden = !open; btn.setAttribute("aria-expanded", String(open)); };
    btn.addEventListener("click", () => set(list.hidden));
    document.addEventListener("mousedown", (e) => !box.contains(e.target) && set(false));
    document.addEventListener("keydown", (e) => e.key === "Escape" && set(false));
    box.querySelectorAll("a[data-lang]").forEach((a) =>
      a.addEventListener("click", () => {
        document.cookie = `eea_lang=${a.dataset.lang}; path=/; max-age=${60 * 60 * 24 * 365}; samesite=lax`;
      }),
    );
  });

  // Competition filters (competitions page)
  const browser = document.querySelector("[data-browser]");
  if (browser) {
    const state = { kind: "all", mode: "all", grade: "all" };
    const cards = [...browser.querySelectorAll("[data-kind]")];
    const count = browser.querySelector("[data-count]"), empty = browser.querySelector("[data-empty]");
    const apply = () => {
      let n = 0;
      cards.forEach((c) => {
        const from = c.dataset.from === "" ? null : +c.dataset.from, to = c.dataset.to === "" ? null : +c.dataset.to;
        const g = state.grade === "all" ? null : +state.grade;
        const ok = (state.kind === "all" || c.dataset.kind === state.kind) &&
          (state.mode === "all" || c.dataset.modes.split(" ").includes(state.mode)) &&
          (g === null || from === null || (g >= from && g <= to));
        c.parentElement.hidden = !ok;
        if (ok) n++;
      });
      count.textContent = count.dataset.template.replace("{n}", n);
      empty.hidden = n > 0;
    };
    browser.querySelectorAll("[data-filter]").forEach((b) =>
      b.addEventListener("click", () => {
        state[b.dataset.filter] = b.dataset.value;
        browser.querySelectorAll(`[data-filter="${b.dataset.filter}"]`).forEach((x) => {
          const on = x === b;
          x.setAttribute("aria-pressed", String(on));
          x.classList.toggle("bg-navy-600", on); x.classList.toggle("text-white", on); x.classList.toggle("ring-navy-600", on);
          x.classList.toggle("bg-white", !on); x.classList.toggle("text-ink", !on); x.classList.toggle("ring-line", !on);
        });
        apply();
      }),
    );
    browser.querySelector("[data-grade]").addEventListener("change", (e) => { state.grade = e.target.value; apply(); });
  }

  // Busy state for submit buttons
  document.querySelectorAll("form").forEach((f) =>
    f.addEventListener("submit", () => {
      const b = f.querySelector("button[type=submit][data-pending]");
      if (b) setTimeout(() => { b.disabled = true; b.textContent = b.dataset.pending; }, 0);
    }),
  );
})();
