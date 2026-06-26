# SyncTasks Design System

## ⚠️ READ THIS BEFORE ANY UI CHANGE
Before modifying any UI element, check this file. Do not guess. Do not improvise.

---

## Fonts
- **Primary font**: Figtree (via `@tailwindcss/forms` + font-sans class)
- Usage:
  - Headings: `font-bold text-gray-800`
  - Body: `text-gray-700`
  - Labels/muted: `text-gray-500` or `text-gray-400`
  - Code/mono: `font-mono`

---

## Color Palette
- **Primary**: `indigo-600` (buttons, links, accents)
- **Primary hover**: `indigo-700`
- **Primary light**: `indigo-100` (badge backgrounds)
- **Primary text**: `indigo-700` (badge text)
- **Secondary/Purple accent**: `purple-600` (use sparingly for variety only)
- **Background page**: `bg-gray-100` or `bg-white` (keep it simple, NOT gradient)
- **Background card**: `bg-white`
- **Text heading**: `text-gray-800`
- **Text body**: `text-gray-700`
- **Text muted**: `text-gray-500`
- **Text subtle**: `text-gray-400`
- **Border**: `border-gray-100` (cards), `border-gray-200` (inputs)
- **Success**: `emerald-500` / `emerald-100` bg / `emerald-700` text
- **Warning**: `amber-500` / `amber-100` bg / `amber-700` text
- **Danger**: `red-500` / `red-100` bg / `red-700` text

---

## Buttons

### Primary Button
```html
class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200"
```

### Secondary/Outline Button
```html
class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-4 py-2.5 rounded-xl transition-colors duration-200"
```
Or outline variant:
```html
class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold px-4 py-2.5 rounded-xl transition-colors duration-200"
```

### Danger Button
```html
class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200"
```

### Icon Button (small)
```html
class="text-gray-400 hover:text-gray-600 transition-colors"
```

### Rules
- **Always** `rounded-xl` for buttons (NOT `rounded-lg`, NOT `rounded-full`)
- **Always** `px-4 py-2.5` minimum for normal buttons
- Hover: change from `shadow-sm` to `shadow-md` (that's it)
- **Never** use gradients on buttons (gradient is for hero sections only)
- **Never** use `rounded-full` on buttons (that's for badges only)
- **Never** use `scale` animations on buttons

---

## Cards

### Base Card
```html
class="bg-white rounded-xl border border-gray-100 shadow-sm"
```

### Card with Header
```html
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <!-- header content -->
    </div>
    <div class="p-6">
        <!-- body content -->
    </div>
</div>
```

### Card Hover State (optional)
```html
class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-200"
```

### Rules
- **Always** `rounded-xl` (NOT `rounded-2xl`, NOT `rounded-lg`)
- **Always** `shadow-sm` (NOT `shadow-md`, `shadow-xl`, `shadow-2xl`)
- **Always** `border border-gray-100`
- **Never** use dramatic shadow changes on hover (only shadow-sm → shadow-md)
- **Never** use scale animations on cards
- **Never** use `rounded-2xl` unless it's a major hero/welcome section

---

## Inputs & Forms

### Input Base
```html
class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
```

### Input Focus State
```html
class="... focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
```

### Label
```html
class="block text-sm font-semibold text-gray-700 mb-1"
```

### Error Message
```html
class="text-red-500 text-xs mt-1"
```

### Textarea
Same as input.

### Checkbox
```html
class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
```

### File Input
```html
class="block w-full text-sm text-gray-500 border border-gray-300 rounded-lg p-2
    file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
    file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700
    hover:file:bg-indigo-100"
```

---

## Badges & Status Pills

### Status Badges
```html
<!-- Selesai (done) -->
class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full font-semibold"

<!-- Proses (in progress) -->
class="bg-amber-100 text-amber-700 text-xs px-3 py-1 rounded-full font-semibold"

<!-- Belum (not started) -->
class="bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full font-semibold"

<!-- Menunggu ACC -->
class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-semibold"
```

### Role Badges
```html
<!-- Ketua (leader) -->
class="bg-indigo-100 text-indigo-700 text-xs px-2.5 py-1 rounded-lg font-semibold"

<!-- Anggota (member) -->
class="bg-purple-100 text-purple-700 text-xs px-2.5 py-1 rounded-lg font-semibold"
```

### Count Badge
```html
class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-full"
```

### Rules
- **Always** `rounded-full` for status pills (the pill shape)
- **Always** `rounded-lg` for role badges (the tag shape)
- Status colors: emerald (success), amber (warning), red (danger), blue (info)
- Role colors: indigo (ketua), purple (anggota)

---

## Progress Bars

### Base Progress Bar
```html
<div class="bg-gray-200 rounded-full h-2 w-full">
    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" style="width: {{ $percentage }}%;"></div>
</div>
```

### With Label
```html
<div>
    <div class="flex justify-between text-xs text-gray-500 mb-1">
        <span>Progress</span>
        <span class="font-semibold text-indigo-600">{{ $percentage }}%</span>
    </div>
    <div class="bg-gray-200 rounded-full h-2">
        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%;"></div>
    </div>
</div>
```

### Rules
- **Never** use gradients on progress bars (use solid `bg-indigo-600`)
- Height: `h-2` (small) or `h-2.5` (slightly larger)
- Background: `bg-gray-200`

---

## Spacing System

### Page Container
```html
<div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
```

### Section Gap
- Use `space-y-6` for vertical spacing between sections

### Card Inner Padding
- Main cards: `p-6`
- Smaller cards: `p-5`
- Compact lists: `p-4`

### Form Layout
- Field gap: `mb-4` (standard), `mb-6` (last field before buttons)
- Button group: `flex gap-3 border-t pt-5`

---

## Alerts & Notifications

### Success Alert
```html
class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl text-sm"
```

### Error Alert
```html
class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm"
```

### Warning Alert
```html
class="bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 rounded-xl text-sm"
```

### Rules
- **Always** `rounded-xl` for alerts
- Use subtle backgrounds (50/100 shade), not solid colors
- Include appropriate border

---

## Navigation

### Navbar
```html
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- nav content -->
    </div>
</nav>
```

### Nav Link Active
```html
class="border-b-2 border-indigo-500 text-sm font-semibold text-indigo-600"
```

### Nav Link Inactive
```html
class="border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300"
```

### Logo
- Use gradient logo on navigation only (branding)
- Keep it simple: icon + text, no elaborate decorations
- Icon: `w-9 h-9 rounded-xl`, gradient bg, white icon

---

## Avatar/Initials

### Small Avatar
```html
class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center"
```
Text: `text-white text-xs font-bold`

### Medium Avatar
```html
class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center"
```
Text: `text-white text-sm font-bold`

---

## ❌ Anti-patterns — NEVER do these

1. **No `rounded-full` on buttons** — that's for badges only
2. **No `rounded-2xl` on regular cards** — use `rounded-xl`
3. **No `shadow-xl` or `shadow-2xl`** — use `shadow-sm` or at most `shadow-md`
4. **No gradients on buttons** — gradient is for hero/welcome sections only
5. **No glow or neon effects** — keep it muted and professional
6. **No `backdrop-blur`** outside of the login page overlay
7. **No `scale` animations on cards** — it's jarring
8. **No dramatic shadow changes on hover** — shadow-sm → shadow-md is enough
9. **No font sizes above `text-2xl`** for regular content
10. **No random padding values** — always use Tailwind scale (p-4, p-6, p-8)
11. **No mixing indigo and blue** — pick one (indigo), use purple sparingly
12. **No animation on every element** — only on buttons (hover) and cards (hover, optional)
13. **No elaborate decorative elements** — keep UI clean
14. **No inline styles** for grid or colors — use Tailwind classes

---

## ✅ Consistency Rules

1. Every new page/component must reference this file
2. When in doubt: simpler is better
3. Human-designed feel: not every element needs decoration
4. Spacing should feel breathable (py-8 for pages, p-6 for cards)
5. If a pattern doesn't exist in this file, create it here first before implementing
6. The login/register pages have elaborate styling (floating shapes, animations) — that's intentional for the landing/auth experience. Interior app pages should be simpler.
7. Test your changes: if it looks "AI-generated" or "flashy", strip away half the decorations

---

## File-Specific Notes

### Login/Register Pages
- These ARE allowed to have gradients, floating shapes, animations
- This is intentional for the auth/landing experience
- Interior pages (dashboard, groups, tasks) should be simpler

### Dashboard Welcome Banner
- This IS allowed to use gradient (it's a hero section)
- But keep shadows restrained: `shadow-lg` max

### Archived Show Page
- Keep it simpler than active pages (it's archival data)
- No need for elaborate styling

---

## Quick Reference: Common Patterns

### Form Card Layout
```html
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-1">Title</h3>
    <p class="text-sm text-gray-400 mb-6">Description</p>
    <!-- form fields -->
    <div class="flex gap-3 border-t pt-5">
        <button class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">Submit</button>
        <a class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2.5 rounded-xl transition-colors duration-200">Cancel</a>
    </div>
</div>
```

### Two-Column Layout (Group Detail)
```html
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <!-- Left column (1/3 width) -->
    <div class="space-y-5">
        <!-- cards here -->
    </div>
    <!-- Right column (2/3 width) -->
    <div class="lg:col-span-2">
        <!-- main content here -->
    </div>
</div>
```

### Grid of Cards
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <!-- cards here -->
</div>
```
