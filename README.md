# Crownmill

Crownmill keeps Approval Hotel on one screen so a hospitality team in Doha can see jobs, stock, and cash together.

![Dashboard of Crownmill](docs/screenshots/dashboard.svg)

Approval Hotel is the hospitality desk Crownmill runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownmill
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0579`
- Three roles: owner, lead, and floor
- Sample rows that name Crownmill and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 679 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownmill uses Approval Hotel to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0579`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownmill only.

## Books

### Approval Hotel

Table `b0579_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Approval Hotel record 1 · Omar Aziz Crownmill · Crownmill · 1441.00
- Approval Hotel record 2 · Layla Hassan Crownmill · Crownmill · 1465.00
- Approval Hotel record 3 · Hassan Aziz Crownmill · Crownmill · 1489.00
- Approval Hotel record 4 · Yara Hassan Crownmill · Crownmill · 1513.00

### Accounts · Approval Hotel

Table `b0579_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Priority** (`priority_band`, select)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Approval Hotel party 1 · Karim Aziz Crownmill · Crownmill · 1452.00
- Approval Hotel party 2 · Hiba Hassan Crownmill · Crownmill · 1476.00
- Approval Hotel party 3 · Samir Aziz Crownmill · Crownmill · 1500.00
- Approval Hotel party 4 · Dina Hassan Crownmill · Crownmill · 1524.00

### Money · Crownmill

Table `b0579_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Approval Hotel cash 1 · Rashid Aziz Crownmill · Crownmill · 1463.00
- Approval Hotel cash 2 · Salma Hassan Crownmill · Crownmill · 1487.00
- Approval Hotel cash 3 · Farid Aziz Crownmill · Crownmill · 1511.00
- Approval Hotel cash 4 · Amira Hassan Crownmill · Crownmill · 1535.00

### Crew · Doha

Table `b0579_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)

Sample rows already loaded:

- Approval Hotel crew 1 · Omar Aziz Crownmill · Crownmill · 1474.00
- Approval Hotel crew 2 · Layla Hassan Crownmill · Crownmill · 1498.00
- Approval Hotel crew 3 · Hassan Aziz Crownmill · Crownmill · 1522.00
- Approval Hotel crew 4 · Yara Hassan Crownmill · Crownmill · 1546.00

### Suppliers · Approval Hotel

Table `b0579_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Approval Hotel supply 1 · Karim Aziz Crownmill · Crownmill · 1485.00
- Approval Hotel supply 2 · Hiba Hassan Crownmill · Crownmill · 1509.00
- Approval Hotel supply 3 · Samir Aziz Crownmill · Crownmill · 1533.00
- Approval Hotel supply 4 · Dina Hassan Crownmill · Crownmill · 1557.00

### Diary · Crownmill

Table `b0579_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Approval Hotel diary 1 · Rashid Aziz Crownmill · Crownmill · 1496.00
- Approval Hotel diary 2 · Salma Hassan Crownmill · Crownmill · 1520.00
- Approval Hotel diary 3 · Farid Aziz Crownmill · Crownmill · 1544.00
- Approval Hotel diary 4 · Amira Hassan Crownmill · Crownmill · 1568.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownmill Owner | admin@example.com | password | Every book, settings, and users |
| Omar Aziz Crownmill | manager@approval-hotel.test | password | Money, crew, and suppliers |
| Layla Hassan Crownmill | staff@approval-hotel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Hotel**. The first sample already there is “Approval Hotel record 1 · Omar Aziz Crownmill · Crownmill”.
3. The lead checks **Money · Crownmill** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Approval Hotel**.
5. The day closes with a line on **Diary · Crownmill**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownmill uses it for the desk assistant: draft a reply, summarize **Diary · Crownmill**, or turn a hospitality note into a customer message in the language of Qatar.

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

Crownmill uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `CROW-0579`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Hotel stay readable in the local script. A post, a knowledge article, or a record title from **Approval Hotel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownmill in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

