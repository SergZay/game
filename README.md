# WordPress Themes

## Structure

```
themes/
├── generatepress/      # Parent theme (v3.x)
├── theme-alpha/        # Child theme — light, specialists
└── theme-beta/         # Child theme — dark, threat analysis
```

---

## GeneratePress

Parent theme. Both child themes depend on it — do not remove.

---

## Theme Alpha

Child theme with a light aurora palette (purple tones).

**Design**
- Fonts: DM Serif Display (headings) + DM Sans (body)
- Colors: pastel purple, accent `#8b5cf6`
- Header: logo center, nav left (desktop grid layout)
- Footer: copyright left, nav right

**ACF — Specialists repeater** (`specialists`)

| Field | Type |
|---|---|
| Спеціаліст | text |
| Напрямок терапії | select (7 options) |
| Формат | radio (Онлайн / Офлайн / Змішаний) |
| Ціна | number |
| Опис ситуації | textarea |
| Результат | textarea |
| Фото | image |

Field group defined in `acf-json/group_specialists.json`, shown on all Pages.

---

## Theme Beta

Child theme with a dark terminal aesthetic.

**Design**
- Fonts: Space Grotesk (headings) + JetBrains Mono (body)
- Colors: near-black background, accent `#00d4a0`
- Header: two-row — `>_ /path` command bar on top, nav left + logo right below
- Footer: brand + tagline left, vertical nav right

**ACF — Threats repeater** (`threats`)

| Field | Type |
|---|---|
| Тип загрози | select (8 options: Ransomware, Фішинг, DDoS, SQL-ін'єкція, Zero-day, Insider, Supply chain, APT) |
| Сектор клієнта | text |
| Інструменти | text (comma-separated → rendered as tags) |
| Час реагування | text |
| Опис атаки | textarea |
| Результат | textarea |
| Схема | image |

Field group defined in `acf-json/group_threats.json`, shown on all Pages.
Incidents rendered as a numbered log (`#001`, `#002`...) with two-column body layout.

---

## ACF JSON

Both child themes use ACF local JSON — field groups are stored in `acf-json/` inside each theme directory and sync automatically when the theme is active.
