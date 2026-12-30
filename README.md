# OPAC Accessibility Toolbar — SLiMS 9.8 Plugin

A theme-neutral, zero-dependency accessibility toolbar for **SLiMS 9.8 OPAC** that works across any OPAC template (`raindrop`, `default`, etc.) without modifying SLiMS core.

---

## Features

- **Theme-Neutral Design:** High-contrast slate/white floating button and popover panel isolated under `#slims-a11y-root` (never clashes with theme colors and remains readable when visual aids are enabled).
- **Text Size Scaling:** `90%`, `100%`, `110%`, `125%`, `140%`.
- **Visual Modes:** **High Contrast** (true dark background + white/amber text) and **Grayscale** (safely scoped so `position: fixed` elements never break).
- **Reading & Focus Aids:** **Readable Spacing** (wider line/letter/word spacing), **Highlight Links**, **Reading Guide** (horizontal cursor ruler), and **Large Cursor**.
- **Pause Animations:** Stops CSS animations/transitions and pauses auto-playing background `<video>` elements.
- **Keyboard & Print Friendly:** Open/close with `Alt+U` / `Esc`, persists preferences in `localStorage`, one-click **Reset All**, and automatically hidden in `@media print`.
- **Self-Contained 14-Language Support:** Bundled translation dictionaries in `lang/` for all SLiMS locales.

---

## Installation

1. Copy the `opac_accessibility/` folder into your SLiMS `plugins/` directory:
   ```text
   <slims-root>/plugins/opac_accessibility/
   ```
2. Log in to **SLiMS Admin** → **System** → **Plugins**.
3. Enable **OPAC Accessibility Toolbar**.
4. Optionally configure corner position (**Bottom Left** / **Bottom Right**) under **Admin → System → Accessibility**.

---

## File Structure

```text
opac_accessibility/
├── opac_accessibility.plugin.php   # Plugin entry point, Admin menu & OPAC hook
├── config.php                      # Settings storage in SLiMS `setting` table
├── admin.php                       # Admin -> System -> Accessibility settings UI
├── widget.php                      # Theme-neutral OPAC floating toolbar & aids
├── lang.php                        # Locale detection & a11yt() translation helper
├── lang/                           # 13 non-English SLiMS locale dictionaries
└── README.md
```

---

## Requirements

- **SLiMS 9.8** (PHP 8.1+ recommended)
