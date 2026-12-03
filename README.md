# Summitgate

In Santiago, Summitgate runs Invoice Professional as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Summitgate](docs/screenshots/dashboard.svg)

Invoice Professional is the professional services desk Summitgate runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitgate
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0610`
- Three roles: owner, lead, and floor
- Sample rows that name Summitgate and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 710 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitgate uses Invoice Professional to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0610`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitgate only.

## Books

### Invoice Professional

Table `b0610_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Tax** (`tax_amount`, decimal)
- **Invoice note** (`invoice_note`, text)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Invoice Professional record 1 · Mateo Cunha Summitgate · Summitgate · 2030.00
- Invoice Professional record 2 · Sofia Duarte Summitgate · Summitgate · 2054.00
- Invoice Professional record 3 · Camila Cunha Summitgate · Summitgate · 2078.00
- Invoice Professional record 4 · Andre Duarte Summitgate · Summitgate · 2102.00

### Accounts · Invoice Professional

Table `b0610_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Invoice Professional party 1 · Lucia Cunha Summitgate · Summitgate · 2041.00
- Invoice Professional party 2 · Diego Duarte Summitgate · Summitgate · 2065.00
- Invoice Professional party 3 · Valentina Cunha Summitgate · Summitgate · 2089.00
- Invoice Professional party 4 · Noah Duarte Summitgate · Summitgate · 2113.00

### Money · Summitgate

Table `b0610_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Invoice Professional cash 1 · Isabella Cunha Summitgate · Summitgate · 2052.00
- Invoice Professional cash 2 · Leo Duarte Summitgate · Summitgate · 2076.00
- Invoice Professional cash 3 · Maya Cunha Summitgate · Summitgate · 2100.00
- Invoice Professional cash 4 · Owen Duarte Summitgate · Summitgate · 2124.00

### Crew · Santiago

Table `b0610_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Invoice Professional crew 1 · Mateo Cunha Summitgate · Summitgate · 2063.00
- Invoice Professional crew 2 · Sofia Duarte Summitgate · Summitgate · 2087.00
- Invoice Professional crew 3 · Camila Cunha Summitgate · Summitgate · 2111.00
- Invoice Professional crew 4 · Andre Duarte Summitgate · Summitgate · 2135.00

### Suppliers · Invoice Professional

Table `b0610_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Invoice Professional supply 1 · Lucia Cunha Summitgate · Summitgate · 2074.00
- Invoice Professional supply 2 · Diego Duarte Summitgate · Summitgate · 2098.00
- Invoice Professional supply 3 · Valentina Cunha Summitgate · Summitgate · 2122.00
- Invoice Professional supply 4 · Noah Duarte Summitgate · Summitgate · 2146.00

### Diary · Summitgate

Table `b0610_diary`.

- **Entry** (`entry_title`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Invoice Professional diary 1 · Isabella Cunha Summitgate · Summitgate · 2085.00
- Invoice Professional diary 2 · Leo Duarte Summitgate · Summitgate · 2109.00
- Invoice Professional diary 3 · Maya Cunha Summitgate · Summitgate · 2133.00
- Invoice Professional diary 4 · Owen Duarte Summitgate · Summitgate · 2157.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitgate Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Summitgate | manager@invoice-professional.test | password | Money, crew, and suppliers |
| Sofia Duarte Summitgate | staff@invoice-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Invoice Professional**. The first sample already there is “Invoice Professional record 1 · Mateo Cunha Summitgate · Summitgate”.
3. The lead checks **Money · Summitgate** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Invoice Professional**.
5. The day closes with a line on **Diary · Summitgate**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitgate uses it for the desk assistant: draft a reply, summarize **Diary · Summitgate**, or turn a professional services note into a customer message in the language of Chile.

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

Summitgate uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `SUMM-0610`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Invoice Professional stay readable in the local script. A post, a knowledge article, or a record title from **Invoice Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitgate in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

