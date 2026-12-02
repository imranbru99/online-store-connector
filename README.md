# Nimbuslane

For retail in Penang, Nimbuslane uses Online Store Connector instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Nimbuslane](docs/screenshots/dashboard.svg)

Online Store Connector is the retail desk Nimbuslane runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbuslane
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0040`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbuslane and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 140 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbuslane uses Online Store Connector to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0040`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbuslane only.

## Books

### Online Store Connector

Table `b0040_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Online Store Connector record 1 · Hana Pham · Nimbuslane · 800.00
- Online Store Connector record 2 · Kenji Tan · Nimbuslane · 824.00
- Online Store Connector record 3 · Mei Pham · Nimbuslane · 848.00
- Online Store Connector record 4 · Sora Tan · Nimbuslane · 872.00

### Accounts · Online Store Connector

Table `b0040_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Online Store Connector party 1 · Minh Pham · Nimbuslane · 811.00
- Online Store Connector party 2 · Aya Tan · Nimbuslane · 835.00
- Online Store Connector party 3 · Wei Pham · Nimbuslane · 859.00
- Online Store Connector party 4 · Haruto Tan · Nimbuslane · 883.00

### Money · Nimbuslane

Table `b0040_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Online Store Connector cash 1 · Linh Pham · Nimbuslane · 822.00
- Online Store Connector cash 2 · Jiwoo Tan · Nimbuslane · 846.00
- Online Store Connector cash 3 · An Pham · Nimbuslane · 870.00
- Online Store Connector cash 4 · Riku Tan · Nimbuslane · 894.00

### Crew · Penang

Table `b0040_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Online Store Connector crew 1 · Hana Pham Nimbuslane · Nimbuslane · 833.00
- Online Store Connector crew 2 · Kenji Tan Nimbuslane · Nimbuslane · 857.00
- Online Store Connector crew 3 · Mei Pham Nimbuslane · Nimbuslane · 881.00
- Online Store Connector crew 4 · Sora Tan Nimbuslane · Nimbuslane · 905.00

### Suppliers · Online Store Connector

Table `b0040_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Online Store Connector supply 1 · Minh Pham Nimbuslane · Nimbuslane · 844.00
- Online Store Connector supply 2 · Aya Tan Nimbuslane · Nimbuslane · 868.00
- Online Store Connector supply 3 · Wei Pham Nimbuslane · Nimbuslane · 892.00
- Online Store Connector supply 4 · Haruto Tan Nimbuslane · Nimbuslane · 916.00

### Diary · Nimbuslane

Table `b0040_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Online Store Connector diary 1 · Linh Pham Nimbuslane · Nimbuslane · 855.00
- Online Store Connector diary 2 · Jiwoo Tan Nimbuslane · Nimbuslane · 879.00
- Online Store Connector diary 3 · An Pham Nimbuslane · Nimbuslane · 903.00
- Online Store Connector diary 4 · Riku Tan Nimbuslane · Nimbuslane · 927.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbuslane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Nimbuslane | manager@online-store-connector.test | password | Money, crew, and suppliers |
| Kenji Tan Nimbuslane | staff@online-store-connector.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Online Store Connector**. The first sample already there is “Online Store Connector record 1 · Hana Pham · Nimbuslane”.
3. The lead checks **Money · Nimbuslane** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Online Store Connector**.
5. The day closes with a line on **Diary · Nimbuslane**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbuslane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbuslane uses it for the desk assistant: draft a reply, summarize **Diary · Nimbuslane**, or turn a retail note into a customer message in the language of Malaysia.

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

Nimbuslane uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `NIMB-0040`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Online Store Connector stay readable in the local script. A post, a knowledge article, or a record title from **Online Store Connector** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbuslane in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

