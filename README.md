# Brighthouse

Machine Maintenance Log at Brighthouse is how a Lisbon plant opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Brighthouse](docs/screenshots/dashboard.svg)

Machine Maintenance Log is the manufacturing desk Brighthouse runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brighthouse
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0156`
- Three roles: owner, lead, and floor
- Sample rows that name Brighthouse and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 256 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brighthouse uses Machine Maintenance Log to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0156`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brighthouse only.

## Books

### Machine Maintenance Log

Table `b0156_record`.

- **Asset** (`asset_code`, string)
- **Fault** (`fault_title`, string)
- **Reported** (`reported_on`, date)
- **Batch** (`batch_code`, string)
- **Released** (`released`, bool)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Machine Maintenance Log record 1 · Elena Rossi Brighthouse · Brighthouse · 3004.00
- Machine Maintenance Log record 2 · Jonas Berg Brighthouse · Brighthouse · 3028.00
- Machine Maintenance Log record 3 · Ines Rossi Brighthouse · Brighthouse · 3052.00
- Machine Maintenance Log record 4 · Hugo Berg Brighthouse · Brighthouse · 3076.00

### Accounts · Machine Maintenance Log

Table `b0156_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Machine Maintenance Log party 1 · Greta Rossi Brighthouse · Brighthouse · 3015.00
- Machine Maintenance Log party 2 · Luca Berg Brighthouse · Brighthouse · 3039.00
- Machine Maintenance Log party 3 · Freya Rossi Brighthouse · Brighthouse · 3063.00
- Machine Maintenance Log party 4 · Mateo Berg Brighthouse · Brighthouse · 3087.00

### Money · Brighthouse

Table `b0156_cash`.

- **Money record** (`money_title`, string)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Machine Maintenance Log cash 1 · Clara Rossi Brighthouse · Brighthouse · 3026.00
- Machine Maintenance Log cash 2 · Soren Berg Brighthouse · Brighthouse · 3050.00
- Machine Maintenance Log cash 3 · Petra Rossi Brighthouse · Brighthouse · 3074.00
- Machine Maintenance Log cash 4 · Nolan Berg Brighthouse · Brighthouse · 3098.00

### Crew · Lisbon

Table `b0156_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Machine Maintenance Log crew 1 · Elena Rossi Brighthouse · Brighthouse · 3037.00
- Machine Maintenance Log crew 2 · Jonas Berg Brighthouse · Brighthouse · 3061.00
- Machine Maintenance Log crew 3 · Ines Rossi Brighthouse · Brighthouse · 3085.00
- Machine Maintenance Log crew 4 · Hugo Berg Brighthouse · Brighthouse · 3109.00

### Suppliers · Machine Maintenance Log

Table `b0156_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Machine Maintenance Log supply 1 · Greta Rossi Brighthouse · Brighthouse · 3048.00
- Machine Maintenance Log supply 2 · Luca Berg Brighthouse · Brighthouse · 3072.00
- Machine Maintenance Log supply 3 · Freya Rossi Brighthouse · Brighthouse · 3096.00
- Machine Maintenance Log supply 4 · Mateo Berg Brighthouse · Brighthouse · 3120.00

### Diary · Brighthouse

Table `b0156_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Machine Maintenance Log diary 1 · Clara Rossi Brighthouse · Brighthouse · 3059.00
- Machine Maintenance Log diary 2 · Soren Berg Brighthouse · Brighthouse · 3083.00
- Machine Maintenance Log diary 3 · Petra Rossi Brighthouse · Brighthouse · 3107.00
- Machine Maintenance Log diary 4 · Nolan Berg Brighthouse · Brighthouse · 3131.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brighthouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Brighthouse | manager@machine-maintenance-log.test | password | Money, crew, and suppliers |
| Jonas Berg Brighthouse | staff@machine-maintenance-log.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Machine Maintenance Log**. The first sample already there is “Machine Maintenance Log record 1 · Elena Rossi Brighthouse · Brighthouse”.
3. The lead checks **Money · Brighthouse** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Machine Maintenance Log**.
5. The day closes with a line on **Diary · Brighthouse**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brighthouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brighthouse uses it for the desk assistant: draft a reply, summarize **Diary · Brighthouse**, or turn a manufacturing note into a customer message in the language of Portugal.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Brighthouse uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `BRIG-0156`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Machine Maintenance Log stay readable in the local script. A post, a knowledge article, or a record title from **Machine Maintenance Log** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brighthouse in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

