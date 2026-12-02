# Boldworks

In Amsterdam, Boldworks runs Store Comparison as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Boldworks](docs/screenshots/dashboard.svg)

Store Comparison is the retail desk Boldworks runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldworks
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0066`
- Three roles: owner, lead, and floor
- Sample rows that name Boldworks and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 166 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldworks uses Store Comparison to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0066`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldworks only.

## Books

### Store Comparison

Table `b0066_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Store Comparison record 1 · Elena Rossi Boldworks · Boldworks · 1294.00
- Store Comparison record 2 · Jonas Berg Boldworks · Boldworks · 1318.00
- Store Comparison record 3 · Ines Rossi Boldworks · Boldworks · 1342.00
- Store Comparison record 4 · Hugo Berg Boldworks · Boldworks · 1366.00

### Accounts · Store Comparison

Table `b0066_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Owner** (`owner_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Store Comparison party 1 · Greta Rossi Boldworks · Boldworks · 1305.00
- Store Comparison party 2 · Luca Berg Boldworks · Boldworks · 1329.00
- Store Comparison party 3 · Freya Rossi Boldworks · Boldworks · 1353.00
- Store Comparison party 4 · Mateo Berg Boldworks · Boldworks · 1377.00

### Money · Boldworks

Table `b0066_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Store Comparison cash 1 · Clara Rossi Boldworks · Boldworks · 1316.00
- Store Comparison cash 2 · Soren Berg Boldworks · Boldworks · 1340.00
- Store Comparison cash 3 · Petra Rossi Boldworks · Boldworks · 1364.00
- Store Comparison cash 4 · Nolan Berg Boldworks · Boldworks · 1388.00

### Crew · Amsterdam

Table `b0066_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Store Comparison crew 1 · Elena Rossi Boldworks · Boldworks · 1327.00
- Store Comparison crew 2 · Jonas Berg Boldworks · Boldworks · 1351.00
- Store Comparison crew 3 · Ines Rossi Boldworks · Boldworks · 1375.00
- Store Comparison crew 4 · Hugo Berg Boldworks · Boldworks · 1399.00

### Suppliers · Store Comparison

Table `b0066_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Store Comparison supply 1 · Greta Rossi Boldworks · Boldworks · 1338.00
- Store Comparison supply 2 · Luca Berg Boldworks · Boldworks · 1362.00
- Store Comparison supply 3 · Freya Rossi Boldworks · Boldworks · 1386.00
- Store Comparison supply 4 · Mateo Berg Boldworks · Boldworks · 1410.00

### Diary · Boldworks

Table `b0066_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Store Comparison diary 1 · Clara Rossi Boldworks · Boldworks · 1349.00
- Store Comparison diary 2 · Soren Berg Boldworks · Boldworks · 1373.00
- Store Comparison diary 3 · Petra Rossi Boldworks · Boldworks · 1397.00
- Store Comparison diary 4 · Nolan Berg Boldworks · Boldworks · 1421.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Boldworks | manager@store-comparison.test | password | Money, crew, and suppliers |
| Jonas Berg Boldworks | staff@store-comparison.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Store Comparison**. The first sample already there is “Store Comparison record 1 · Elena Rossi Boldworks · Boldworks”.
3. The lead checks **Money · Boldworks** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Store Comparison**.
5. The day closes with a line on **Diary · Boldworks**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldworks uses it for the desk assistant: draft a reply, summarize **Diary · Boldworks**, or turn a retail note into a customer message in the language of Netherlands.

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

Boldworks uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `BOLD-0066`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Store Comparison stay readable in the local script. A post, a knowledge article, or a record title from **Store Comparison** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldworks in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

