# Velvetroom

Inventory Education at Velvetroom is how a Bangkok campus opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Velvetroom](docs/screenshots/dashboard.svg)

Inventory Education is the education desk Velvetroom runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetroom
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0364`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetroom and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 464 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetroom uses Inventory Education to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0364`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetroom only.

## Books

### Inventory Education

Table `b0364_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **Reorder at** (`reorder_at`, int)
- **Expiry** (`expiry_on`, date)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Inventory Education record 1 · Hana Chen Velvetroom · Velvetroom · 2156.00
- Inventory Education record 2 · Kenji Wong Velvetroom · Velvetroom · 2180.00
- Inventory Education record 3 · Mei Chen Velvetroom · Velvetroom · 2204.00
- Inventory Education record 4 · Sora Wong Velvetroom · Velvetroom · 2228.00

### Accounts · Inventory Education

Table `b0364_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Inventory Education party 1 · Minh Chen Velvetroom · Velvetroom · 2167.00
- Inventory Education party 2 · Aya Wong Velvetroom · Velvetroom · 2191.00
- Inventory Education party 3 · Wei Chen Velvetroom · Velvetroom · 2215.00
- Inventory Education party 4 · Haruto Wong Velvetroom · Velvetroom · 2239.00

### Money · Velvetroom

Table `b0364_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Inventory Education cash 1 · Linh Chen Velvetroom · Velvetroom · 2178.00
- Inventory Education cash 2 · Jiwoo Wong Velvetroom · Velvetroom · 2202.00
- Inventory Education cash 3 · An Chen Velvetroom · Velvetroom · 2226.00
- Inventory Education cash 4 · Riku Wong Velvetroom · Velvetroom · 2250.00

### Crew · Bangkok

Table `b0364_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Inventory Education crew 1 · Hana Chen Velvetroom · Velvetroom · 2189.00
- Inventory Education crew 2 · Kenji Wong Velvetroom · Velvetroom · 2213.00
- Inventory Education crew 3 · Mei Chen Velvetroom · Velvetroom · 2237.00
- Inventory Education crew 4 · Sora Wong Velvetroom · Velvetroom · 2261.00

### Suppliers · Inventory Education

Table `b0364_supply`.

- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Inventory Education supply 1 · Minh Chen Velvetroom · Velvetroom · 2200.00
- Inventory Education supply 2 · Aya Wong Velvetroom · Velvetroom · 2224.00
- Inventory Education supply 3 · Wei Chen Velvetroom · Velvetroom · 2248.00
- Inventory Education supply 4 · Haruto Wong Velvetroom · Velvetroom · 2272.00

### Diary · Velvetroom

Table `b0364_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Inventory Education diary 1 · Linh Chen Velvetroom · Velvetroom · 2211.00
- Inventory Education diary 2 · Jiwoo Wong Velvetroom · Velvetroom · 2235.00
- Inventory Education diary 3 · An Chen Velvetroom · Velvetroom · 2259.00
- Inventory Education diary 4 · Riku Wong Velvetroom · Velvetroom · 2283.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Chen Velvetroom | manager@inventory-education.test | password | Money, crew, and suppliers |
| Kenji Wong Velvetroom | staff@inventory-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Inventory Education**. The first sample already there is “Inventory Education record 1 · Hana Chen Velvetroom · Velvetroom”.
3. The lead checks **Money · Velvetroom** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Inventory Education**.
5. The day closes with a line on **Diary · Velvetroom**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetroom uses it for the desk assistant: draft a reply, summarize **Diary · Velvetroom**, or turn a education note into a customer message in the language of Thailand.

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

Velvetroom uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `VELV-0364`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Inventory Education stay readable in the local script. A post, a knowledge article, or a record title from **Inventory Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetroom in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

