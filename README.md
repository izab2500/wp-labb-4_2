# Laboration 4.2 - Skapa WordPress-tema

## Beskrivning

IRONFORM är en dynamisk webbplats byggd med WordPress som innehållshanterare. Webbplatsen bygger vidare på designen från moment 4.1 och använder ett egenutvecklat WordPress-tema.

Temat är fristående och egenutvecklat, inte ett childtema. Webbplatsens utseende hanteras genom temats PHP- och CSS-filer, medan innehållet hanteras via WordPress blockredigerare.

Administratörer och redaktörer ska kunna uppdatera webbplatsens innehåll utan kunskaper i HTML eller CSS.

## Tekniker

- WordPress
- PHP
- HTML
- CSS
- JavaScript
- Git och GitHub

## Temats struktur

Temat innehåller bland annat följande filer och mappar:

```text
laboration_4_2/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── icons/
│   ├── images/
│   └── js/
│       └── main.js
├── footer.php
├── functions.php
├── header.php
├── home.php
├── page.php
├── page-contact-template.php
├── single.php
└── style.css
```

### Mallar

Temat innehåller olika mallar för webbplatsens innehåll:

- `page.php` – standardmall för undersidor.
- `page-contact-template.php` – särskild mall för kontaktsidan.
- `home.php` – visar nyhetsarkivet.
- `single.php` – visar enskilda nyhetsinlägg.

WordPress blockredigerare används för att hantera sidornas innehåll. Temat ansvarar för presentationen och layouten.

## Funktionalitet

### Användarroller

Webbplatsen har två typer av användare:

- **Administratör:** Har fullständig behörighet att administrera webbplatsen.
- **Redaktör:** Kan hantera webbplatsens innehåll, bland annat sidor och nyhetsinlägg, men har inte behörighet att administrera användare, teman, tillägg eller WordPress-installationens inställningar.


### Innehållshantering

Webbplatsens sidor använder WordPress blockredigerare. Rubriker, texter, knappar, bilder och andra innehållsdelar kan uppdateras visuellt utan att användaren behöver skriva HTML eller CSS.

### Nyheter

Nyheter hanteras som vanliga WordPress-inlägg. Varje inlägg kan innehålla:

- Rubrik
- Innehåll
- Utdrag (excerpt)
- Utvald bild

Nyhetsarkivet visar sammanfattningar av inläggen och länkar vidare till respektive fullständigt inlägg.

### Kontaktformulär

Kontaktformuläret är implementerat med pluginet Forminator. Besökare kan skicka förfrågningar via kontaktsidan.

### Widgets

Temat innehåller ett widgetområde i sidfoten. Det gör det möjligt att administrera och visa widgetinnehåll via WordPress administrationsgränssnitt.

### SEO

Yoast SEO är installerat för att möjliggöra administration av webbplatsens sökmotoroptimering.

### Besöksstatistik

Koko Analytics är installerat för att samla in och visa statistik om webbplatsens besökare.

## Installerade tillägg

- **Forminator** – kontaktformulär.
- **Yoast SEO** – sökmotoroptimering.
- **Koko Analytics** – besöksstatistik.

## Responsiv design

Webbplatsen är responsiv och anpassad för både större skärmar och mobila enheter.

## Installation

1. Installera WordPress på en webbserver eller lokal utvecklingsmiljö.
2. Kopiera temamappen `laboration_4_2` till `wp-content/themes/`.
3. Aktivera temat under **Utseende → Teman** i WordPress administrationsgränssnitt.


## Versionshantering

Projektets källkod för det egenutvecklade temat versionshanteras med Git och GitHub. Regelbundna commits används för att dokumentera utvecklingen och ändringar i temat.

## Publicerad webbplats

(IRONFORM)[https://studenter.miun.se/~ziba2500/writeable/ironform/]