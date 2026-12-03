# Kindredloft

Busan is where Kindredloft put Spa Treatment Tracker. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Kindredloft](docs/screenshots/dashboard.svg)

Spa Treatment Tracker is the salon and wellness desk Kindredloft runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredloft
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0726`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredloft and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 826 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredloft uses Spa Treatment Tracker to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0726`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredloft only.

## Books

### Spa Treatment Tracker

Table `b0726_record`.

- **Service** (`service_name`, string)
- **Practitioner** (`stylist_name`, string)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Spa Treatment Tracker record 1 · Hana Suzuki Kindredloft · Kindredloft · 4234.00
- Spa Treatment Tracker record 2 · Kenji Sato Kindredloft · Kindredloft · 4258.00
- Spa Treatment Tracker record 3 · Mei Suzuki Kindredloft · Kindredloft · 4282.00
- Spa Treatment Tracker record 4 · Sora Sato Kindredloft · Kindredloft · 4306.00

### Accounts · Spa Treatment Tracker

Table `b0726_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Spa Treatment Tracker party 1 · Minh Suzuki Kindredloft · Kindredloft · 4245.00
- Spa Treatment Tracker party 2 · Aya Sato Kindredloft · Kindredloft · 4269.00
- Spa Treatment Tracker party 3 · Wei Suzuki Kindredloft · Kindredloft · 4293.00
- Spa Treatment Tracker party 4 · Haruto Sato Kindredloft · Kindredloft · 4317.00

### Money · Kindredloft

Table `b0726_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Spa Treatment Tracker cash 1 · Linh Suzuki Kindredloft · Kindredloft · 4256.00
- Spa Treatment Tracker cash 2 · Jiwoo Sato Kindredloft · Kindredloft · 4280.00
- Spa Treatment Tracker cash 3 · An Suzuki Kindredloft · Kindredloft · 4304.00
- Spa Treatment Tracker cash 4 · Riku Sato Kindredloft · Kindredloft · 4328.00

### Crew · Busan

Table `b0726_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Spa Treatment Tracker crew 1 · Hana Suzuki Kindredloft · Kindredloft · 4267.00
- Spa Treatment Tracker crew 2 · Kenji Sato Kindredloft · Kindredloft · 4291.00
- Spa Treatment Tracker crew 3 · Mei Suzuki Kindredloft · Kindredloft · 4315.00
- Spa Treatment Tracker crew 4 · Sora Sato Kindredloft · Kindredloft · 4339.00

### Suppliers · Spa Treatment Tracker

Table `b0726_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Spa Treatment Tracker supply 1 · Minh Suzuki Kindredloft · Kindredloft · 4278.00
- Spa Treatment Tracker supply 2 · Aya Sato Kindredloft · Kindredloft · 4302.00
- Spa Treatment Tracker supply 3 · Wei Suzuki Kindredloft · Kindredloft · 4326.00
- Spa Treatment Tracker supply 4 · Haruto Sato Kindredloft · Kindredloft · 4350.00

### Diary · Kindredloft

Table `b0726_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Spa Treatment Tracker diary 1 · Linh Suzuki Kindredloft · Kindredloft · 4289.00
- Spa Treatment Tracker diary 2 · Jiwoo Sato Kindredloft · Kindredloft · 4313.00
- Spa Treatment Tracker diary 3 · An Suzuki Kindredloft · Kindredloft · 4337.00
- Spa Treatment Tracker diary 4 · Riku Sato Kindredloft · Kindredloft · 4361.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredloft Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Kindredloft | manager@spa-treatment-tracker.test | password | Money, crew, and suppliers |
| Kenji Sato Kindredloft | staff@spa-treatment-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Spa Treatment Tracker**. The first sample already there is “Spa Treatment Tracker record 1 · Hana Suzuki Kindredloft · Kindredloft”.
3. The lead checks **Money · Kindredloft** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Spa Treatment Tracker**.
5. The day closes with a line on **Diary · Kindredloft**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredloft uses it for the desk assistant: draft a reply, summarize **Diary · Kindredloft**, or turn a salon and wellness note into a customer message in the language of South Korea.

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

Kindredloft uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `KIND-0726`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Spa Treatment Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Spa Treatment Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredloft in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

