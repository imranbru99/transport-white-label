# Marrowline

Transport White Label is the operating desk Marrowline uses in Casablanca for transport work: customers, stock, money, and the people on the fleet.

![Dashboard of Marrowline](docs/screenshots/dashboard.svg)

Transport White Label is the transport desk Marrowline runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowline
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0489`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowline and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 589 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowline uses Transport White Label to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0489`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowline only.

## Books

### Transport White Label

Table `b0489_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Transport White Label record 1 · Amara Adebayo Marrowline · Marrowline · 4531.00
- Transport White Label record 2 · Chika Abebe Marrowline · Marrowline · 4555.00
- Transport White Label record 3 · Kwame Adebayo Marrowline · Marrowline · 4579.00
- Transport White Label record 4 · Amina Abebe Marrowline · Marrowline · 4603.00

### Accounts · Transport White Label

Table `b0489_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Transport White Label party 1 · Jelani Adebayo Marrowline · Marrowline · 4542.00
- Transport White Label party 2 · Zuri Abebe Marrowline · Marrowline · 4566.00
- Transport White Label party 3 · Kofi Adebayo Marrowline · Marrowline · 4590.00
- Transport White Label party 4 · Ayo Abebe Marrowline · Marrowline · 4614.00

### Money · Marrowline

Table `b0489_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Transport White Label cash 1 · Imani Adebayo Marrowline · Marrowline · 4553.00
- Transport White Label cash 2 · Thabo Abebe Marrowline · Marrowline · 4577.00
- Transport White Label cash 3 · Nia Adebayo Marrowline · Marrowline · 4601.00
- Transport White Label cash 4 · Sefu Abebe Marrowline · Marrowline · 4625.00

### Crew · Casablanca

Table `b0489_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Transport White Label crew 1 · Amara Adebayo Marrowline · Marrowline · 4564.00
- Transport White Label crew 2 · Chika Abebe Marrowline · Marrowline · 4588.00
- Transport White Label crew 3 · Kwame Adebayo Marrowline · Marrowline · 4612.00
- Transport White Label crew 4 · Amina Abebe Marrowline · Marrowline · 4636.00

### Suppliers · Transport White Label

Table `b0489_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Transport White Label supply 1 · Jelani Adebayo Marrowline · Marrowline · 4575.00
- Transport White Label supply 2 · Zuri Abebe Marrowline · Marrowline · 4599.00
- Transport White Label supply 3 · Kofi Adebayo Marrowline · Marrowline · 4623.00
- Transport White Label supply 4 · Ayo Abebe Marrowline · Marrowline · 4647.00

### Diary · Marrowline

Table `b0489_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Transport White Label diary 1 · Imani Adebayo Marrowline · Marrowline · 4586.00
- Transport White Label diary 2 · Thabo Abebe Marrowline · Marrowline · 4610.00
- Transport White Label diary 3 · Nia Adebayo Marrowline · Marrowline · 4634.00
- Transport White Label diary 4 · Sefu Abebe Marrowline · Marrowline · 4658.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowline Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Marrowline | manager@transport-white-label.test | password | Money, crew, and suppliers |
| Chika Abebe Marrowline | staff@transport-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport White Label**. The first sample already there is “Transport White Label record 1 · Amara Adebayo Marrowline · Marrowline”.
3. The lead checks **Money · Marrowline** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Transport White Label**.
5. The day closes with a line on **Diary · Marrowline**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowline uses it for the desk assistant: draft a reply, summarize **Diary · Marrowline**, or turn a transport note into a customer message in the language of Morocco.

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

Marrowline uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `MARR-0489`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport White Label stay readable in the local script. A post, a knowledge article, or a record title from **Transport White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowline in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

