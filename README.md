# Kajzer i Kita – motyw blokowy WordPress (MP2)

Własny motyw blokowy dla lokalnego hotelu i świetlicy dla psów, opieki dochodzącej dla kotów oraz sklepiku z naturalnymi przysmakami **Kajzer i Kita**.

## Struktura motywu (`wp-content/themes/kajzerikita/`)
- `style.css` – nagłówek z metadanymi motywu (wersja `0.1.0`)
- `theme.json` – paleta kolorów, typografia (Inter) oraz globalne style bloków
- `parts/` – części szablonu (`header.html`, `footer.html`)
- `patterns/` – wzorzec blokowy (`hero-cta.php`)
- `templates/` – szablony hierarchii WordPressa
- `styles/` – katalog na warianty stylów

## Hierarchia szablonów (G2)
| Typ widoku | Użyty plik szablonu | Co wyświetla |
| :--- | :--- | :--- |
| Lista wpisów / szablon awaryjny | `templates/index.html` | Pętla wpisów z paginacją i komunikatem braku wyników |
| Pojedyncza strona (np. O nas, Kontakt) | `templates/page.html` | Tytuł `H1` + treść strony |
| Pojedynczy wpis blogowy | `templates/single.html` | Tytuł `H1`, data publikacji + treść wpisu |
| Archiwum (kategorie, tagi, daty) | `templates/archive.html` | Tytuł archiwum + lista wpisów |
| Nieistniejący adres (błąd 404) | `templates/404.html` | Komunikat błędu + blok wyszukiwarki |