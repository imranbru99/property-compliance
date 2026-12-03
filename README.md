# Primetable

Property Compliance is the operating desk Primetable uses in Karachi for real estate work: customers, stock, money, and the people on the portfolio.

![Dashboard of Primetable](docs/screenshots/dashboard.svg)

Property Compliance is the real estate desk Primetable runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primetable
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0417`
- Three roles: owner, lead, and floor
- Sample rows that name Primetable and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 517 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primetable uses Property Compliance to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0417`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primetable only.

## Books

### Property Compliance

Table `b0417_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Price or rent** (`listing_price`, decimal)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Property Compliance record 1 · Amina Sultana Primetable · Primetable · 3163.00
- Property Compliance record 2 · Yusuf Hossain Primetable · Primetable · 3187.00
- Property Compliance record 3 · Noor Sultana Primetable · Primetable · 3211.00
- Property Compliance record 4 · Farid Hossain Primetable · Primetable · 3235.00

### Accounts · Property Compliance

Table `b0417_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Property Compliance party 1 · Hana Sultana Primetable · Primetable · 3174.00
- Property Compliance party 2 · Imran Hossain Primetable · Primetable · 3198.00
- Property Compliance party 3 · Sadia Sultana Primetable · Primetable · 3222.00
- Property Compliance party 4 · Rahim Hossain Primetable · Primetable · 3246.00

### Money · Primetable

Table `b0417_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Property Compliance cash 1 · Lamia Sultana Primetable · Primetable · 3185.00
- Property Compliance cash 2 · Kabir Hossain Primetable · Primetable · 3209.00
- Property Compliance cash 3 · Nusrat Sultana Primetable · Primetable · 3233.00
- Property Compliance cash 4 · Tariq Hossain Primetable · Primetable · 3257.00

### Crew · Karachi

Table `b0417_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Property Compliance crew 1 · Amina Sultana Primetable · Primetable · 3196.00
- Property Compliance crew 2 · Yusuf Hossain Primetable · Primetable · 3220.00
- Property Compliance crew 3 · Noor Sultana Primetable · Primetable · 3244.00
- Property Compliance crew 4 · Farid Hossain Primetable · Primetable · 3268.00

### Suppliers · Property Compliance

Table `b0417_supply`.

- **Currency** (`currency_code`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Property Compliance supply 1 · Hana Sultana Primetable · Primetable · 3207.00
- Property Compliance supply 2 · Imran Hossain Primetable · Primetable · 3231.00
- Property Compliance supply 3 · Sadia Sultana Primetable · Primetable · 3255.00
- Property Compliance supply 4 · Rahim Hossain Primetable · Primetable · 3279.00

### Diary · Primetable

Table `b0417_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Property Compliance diary 1 · Lamia Sultana Primetable · Primetable · 3218.00
- Property Compliance diary 2 · Kabir Hossain Primetable · Primetable · 3242.00
- Property Compliance diary 3 · Nusrat Sultana Primetable · Primetable · 3266.00
- Property Compliance diary 4 · Tariq Hossain Primetable · Primetable · 3290.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primetable Owner | admin@example.com | password | Every book, settings, and users |
| Amina Sultana Primetable | manager@property-compliance.test | password | Money, crew, and suppliers |
| Yusuf Hossain Primetable | staff@property-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Property Compliance**. The first sample already there is “Property Compliance record 1 · Amina Sultana Primetable · Primetable”.
3. The lead checks **Money · Primetable** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Property Compliance**.
5. The day closes with a line on **Diary · Primetable**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primetable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primetable uses it for the desk assistant: draft a reply, summarize **Diary · Primetable**, or turn a real estate note into a customer message in the language of Pakistan.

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

Primetable uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `PRIM-0417`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Property Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Property Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primetable in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

