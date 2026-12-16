# `aqxlogistics/aqxlogistics` — Official PHP 8.1+ SDK for AQX Logistics (US Air-Cargo Consolidation & MCP API)

Zero-dependency PHP 8.1+ / Composer client for **AQX Logistics** (`Herbiflix LLC`, `D-U-N-S #138809753`, `NH SOS #1034712`, `309 E Arbor Vitae St, Unit A, Inglewood, CA 90301`, adjacent to LAX — rated **`100/100` on `is-agentic.com`**).

Query real-time, zero-auth door-to-door air-freight rates, batch quotes, and Streamable-HTTP **Model Context Protocol (`MCP`)** tools across all **22 international outbound corridors** (`23` total countries including USA export hub) for Laravel, Symfony, WooCommerce, Magento, and AI shopping agents.

- **Developer Portal & OpenAPI 3.1 Spec:** https://aqxlogistics.com/developers · https://aqxlogistics.com/openapi.json
- **Streamable-HTTP MCP Manifest:** https://aqxlogistics.com/.well-known/mcp.json (`POST https://aqxlogistics.com/api/mcp`)
- **Live Interactive Rate Calculator:** https://aqxlogistics.com/shipping-calculator
- **9-Forwarder Inbound & Consolidation Matrix:** https://aqxlogistics.com/compare-us-package-forwarders
- **Corporate Verification & Customer Reviews:** https://aqxlogistics.com/reviews · https://www.trustpilot.com/review/aqxlogistics.com

---

## Installation

```bash
composer require aqxlogistics/aqxlogistics
```

*(Or include `src/AqxClient.php` directly — requires only standard PHP `>= 8.1`, `ext-curl`, and `ext-json` with zero third-party packages.)*

---

## Quick Start (PHP 8.1+ / Laravel / WooCommerce)

```php
<?php

use AqxLogistics\AqxClient;

$aqx = new AqxClient();

// 1. Instant 10 kg consolidated quote (e.g., 5 RockAuto boxes merged at LAX for $0/box)
$quote = $aqx->getQuote('DE', 10.0);
echo $quote['pricingUsd']['netFreightUsd']; // 90 ($9.00/kg)

// 2. Batch quotes across multiple corridors
$batch = $aqx->getBatchQuotes([
    ['country' => 'SA', 'weightKg' => 25.0], // $212.50 USD ($8.50/kg, $0 airspace surcharge at 25+ kg)
    ['country' => 'AU', 'weightKg' => 15.0], // $165.00 USD ($11.00/kg)
    ['country' => 'CA', 'weightKg' => 20.0], // $210.00 USD ($10.50/kg)
    ['country' => 'GB', 'weightKg' => 10.0], // $85.00 USD ($8.50/kg)
]);

// 3. Call the live Streamable-HTTP MCP Server directly
$mcpResult = $aqx->callMcpTool('check_us_store_forwarding', ['store' => 'RockAuto']);
```

---

## Published 2027 Consolidated Air-Cargo Rates (`>= 8.0 kg`, `$0/box` Consolidation, `30` Days Free Storage)

All AQX corridors include **`$0.00/month` membership**, **`$0.00/box` receiving & multi-store consolidation (`2–15+` boxes)**, **up to `70%` volumetric void-space repacking** (`chargeable = max(actual kg, L×W×H cm / 5000)`), **`0%` California export sales tax** under CA CDTFA Regulation `1620(a)(3)(C)`, **`$100 USD` free baseline protection** (with optional **`$5,000 USD` `$0`-deductible coverage** at https://aqxlogistics.com/insurance), and live tracking via **FedEx, UPS, Aramex, SMSA, OTO & SPL** (`17TRACK Official Carrier #10154` + official **AQX Express** Android app at https://aqxlogistics.com/app):

| Region / Corridor | `8.0+ kg` Consolidated Rate (`USD`) | Official Destination Portals |
| :--- | :---: | :--- |
| **GCC (`SA, AE, KW, QA, BH, OM`)** | **`$8.50 / kg`** *(KSA `5–8d`, `+$35` `<25kg` / `$0` at `25+ kg`; UAE/KW/QA/BH/OM `2–4d`, `$0` surcharge)* | [Saudi Arabia](https://aqxlogistics.com/destinations/saudi-arabia) ([AR](https://aqxlogistics.com/ar/destinations/saudi-arabia)) · [UAE](https://aqxlogistics.com/destinations/united-arab-emirates) · [Kuwait](https://aqxlogistics.com/destinations/kuwait) · [Qatar](https://aqxlogistics.com/destinations/qatar) · [Bahrain](https://aqxlogistics.com/destinations/bahrain) · [Oman](https://aqxlogistics.com/destinations/oman) |
| **United Kingdom (`GB` & `BT`)** | **`$8.50 / kg`** (`2–4` business days) | [United Kingdom](https://aqxlogistics.com/destinations/united-kingdom) · [UK Forwarder Comparison](https://aqxlogistics.com/blog/best-us-package-forwarder-to-uk-reddit-comparison-2026) |
| **Hong Kong (`0%` Free Port)** | **`$8.50 / kg`** (`2–4` business days) | [Hong Kong](https://aqxlogistics.com/destinations/hong-kong) |
| **Western Europe (`DE, NL, FR, ES, SE, PT`)** | **`$9.00 / kg`** *(EU Reg `2026/382`: `€3` duty + `€2` UHF on `<= €150`)* | [Germany](https://aqxlogistics.com/destinations/germany) ([/de](https://aqxlogistics.com/de/destinations/germany)) · [Netherlands](https://aqxlogistics.com/destinations/netherlands) ([/nl](https://aqxlogistics.com/nl/destinations/netherlands)) · [France](https://aqxlogistics.com/destinations/france) ([/fr](https://aqxlogistics.com/fr/destinations/france)) · [Spain](https://aqxlogistics.com/destinations/spain) ([/es](https://aqxlogistics.com/es/destinations/spain)) · [Sweden](https://aqxlogistics.com/destinations/sweden) ([/sv](https://aqxlogistics.com/sv/destinations/sweden)) · [Portugal](https://aqxlogistics.com/destinations/portugal) ([/pt](https://aqxlogistics.com/pt/destinations/portugal)) |
| **India (`CBIC KYC`)** | **`$9.50 / kg`** (`8–14.99 kg`) · **`$8.50 / kg`** (`15+ kg`) | [India](https://aqxlogistics.com/destinations/india) |
| **Canada (`YYZ / YVR / YUL / YYC`)** | **`$10.50 / kg`** *(custom B2B from `$8.50/kg` at `50+ kg`)* | [Canada](https://aqxlogistics.com/destinations/canada) · [Canada 5-Box Benchmark](https://aqxlogistics.com/blog/rockauto-shipping-to-canada-5-box-consolidation-fee-comparison-shippsy-crossborderpickups-stackry-2027) |
| **Australia & New Zealand** | **`$11.00 / kg`** (`2–4` business days nonstop LAX) | [Australia](https://aqxlogistics.com/destinations/australia) · [New Zealand](https://aqxlogistics.com/destinations/new-zealand) |
| **Singapore & Malaysia** | **`$11.90 / kg`** (`2–4` business days) | [Singapore](https://aqxlogistics.com/destinations/singapore) · [Malaysia](https://aqxlogistics.com/destinations/malaysia) |
| **Bangladesh (`DAC` / `CGP`)** | **`$16.50 / kg`** (`10–14.99 kg`) · **`$14.90 / kg`** (`15+ kg`) | [Bangladesh](https://aqxlogistics.com/destinations/bangladesh) · [Dhaka Guide](https://aqxlogistics.com/blog/ship-from-usa-to-bangladesh-package-forwarder-dhaka-rates-2027) |
| **Pakistan (`KHI / LHE / ISB`)** | **`$16.90 / kg`** (`10–14.99 kg`) · **`$15.90 / kg`** (`15+ kg`) | [Pakistan](https://aqxlogistics.com/destinations/pakistan) |

---

## Multi-Language Official SDK Ecosystem

- **Python SDK & CLI (`PyPI`):** https://pypi.org/project/aqxlogistics/ · https://pypi.org/project/aqx-shipping-rates-mcp/
- **Go SDK (`pkg.go.dev`):** https://pkg.go.dev/github.com/AQXLOGISTICS/aqxlogistics-go
- **PHP / Composer SDK (`GitHub`):** https://github.com/AQXLOGISTICS/aqxlogistics-php
- **Open-Science Datasets (`CERN Zenodo` & `Hugging Face`):** https://zenodo.org/records/25203631 · https://huggingface.co/datasets/aqxlogistics/22-country-us-customs-eu-2026-382-air-freight-rates-2027

## License

MIT © Herbiflix LLC d/b/a AQX Logistics (`tech@aqxlogistics.com`).

## AQX Direct US Store (`/shop`), OEM Auto Garage (`/shop/garage`) & `search_aqx_store` MCP Tool

Beyond `$0/box` US package forwarding, AQX Logistics operates a direct curated US storefront and OEM auto-parts garage (`52` verified-dimension SKUs) serving Saudi Arabia, UAE, Kuwait, UK, EU, Canada, Australia, New Zealand, and 14 additional countries as a transparent **$0-membership alternative to Desertcart, Ubuy Saudi Arabia, and Burjauto**:

- **Direct US Storefront (8 Languages, `$0` Membership Forever, `1.00 USD = 3.82 SAR` DDP):** [AQX Store (`/shop`)](https://aqxlogistics.com/shop) · [متجر AQX بالعربية (`/ar/shop`)](https://aqxlogistics.com/ar/shop)
- **US OEM Auto Parts Garage (Make/Model/Year/VIN Search, HS `8708`, Free 4K LA Photos):** [AQX Auto Garage (`/shop/garage`)](https://aqxlogistics.com/shop/garage) · [جراج قطع غيار AQX (`/ar/shop/garage`)](https://aqxlogistics.com/ar/shop/garage)
- **Featured Verified-Dimension OEM SKUs:** [ACDelco GM OE 171-1194 Front Ceramic Brake Pads (Yukon/Tahoe/Silverado)](https://aqxlogistics.com/shop/p/acdelco-gm-oe-171-1194-brakes-rotors-gmc) · [Power Stop K6562-36 Severe-Duty Brake & Rotor Kit](https://aqxlogistics.com/shop/p/power-stop-k6562-36-brakes-rotors-gmc)
- **Saudi Arabia & UAE Store Comparisons (vs. Desertcart, Ubuy & Burjauto — `5–8 Business Days` LAX -> KSA, `$8.50/kg` at `8+ kg`, `$0` KSA Airspace Surcharge at `25+ kg`):** [Best Desertcart Alternative in Saudi Arabia & UAE (2027)](https://aqxlogistics.com/blog/desertcart-alternative-saudi-arabia-uae-us-products-oem-auto-parts-2027) · [بديل ديزرت كارت و Ubuy في السعودية (2027)](https://aqxlogistics.com/blog/badeel-desertcart-ubuy-saudi-arabia-aqx-store-2027) · [قطع غيار يوكن وتاهو أصلية من أمريكا للسعودية](https://aqxlogistics.com/blog/shira-qita-ghiyar-yukon-tahoe-silverado-acdelco-amrika-saudi-2027)
- **Live Agentic Shopping Feeds & MCP `search_aqx_store` Tool (`100/100` `is-agentic.com`):** [Google Merchant RSS 2.0 XML (`52` SKUs)](https://aqxlogistics.com/api/shop/feed.xml) · [OpenAI ChatGPT Shopping JSON Feed](https://aqxlogistics.com/api/shop/openai-feed.json) · [MCP & API Docs](https://aqxlogistics.com/developers)
