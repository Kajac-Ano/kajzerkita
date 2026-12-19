# Kajzer i Kita – motywy WordPress (MP2)

Repozytorium zawiera materiały do mini projektu MP2 (CMS lab, CDV) dla marki **Kajzer i Kita**:
- `wp-content/themes/kajzerikita/` – motyw blokowy z laboratorium **L4** (oznaczony tagiem `v0.1.0`),
- `wp-content/themes/kajzerikita-child/` – motyw potomny z laboratorium **L5**, oparty na klasycznym motywie rodzicu **Twenty Twenty-One**.

## Motyw potomny `kajzerikita-child` (L5)

Zakres wykonanych zadań:
- **G1 – szkielet motywu potomnego:** pliki `style.css` i `functions.php`. Arkusz potomka ładowany jest przez `wp_enqueue_style` z zależnością od stylu rodzica (`twenty-twenty-one-style`). Ustawiona zieleń marki (`#1b5e20`) dla linków oraz font `Inter` dla nagłówków.
- **G2 – hierarchia szablonów:** dedykowany szablon `page-o-nas.php` dla strony o slugu `o-nas` (z samym `<article>`, ponieważ Twenty Twenty-One otwiera `<main>` w `header.php`), z wyróżnionym boksem z danymi firmy.
- **G3 – hooki i i18n:** ładowanie tłumaczeń (`load_child_theme_textdomain`), filtr `excerpt_length` skracający zajawki do 25 słów oraz filtr `the_content` dodający notkę *„Masz pytania? Napisz do nas.”* pod pojedynczym wpisem. Wszystkie funkcje mają prefiks `kk_`, a teksty używają domeny `kajzerikita-child`.
- **G4 – własne style bloków:** przez `register_block_style` dodane style `Z cieniem` (`core/button`) oraz `Karta` (`core/group`) z zachowanym kontrastem tekstu.

## Zrzuty ekranu

### Strona „O nas” (G1, G2, G4)
![Strona O nas – G1, G2, G4](zrzuty/o-nas.png)

### Pojedynczy wpis (G3)
![Pojedynczy wpis – G3](zrzuty/wpis.png)

## Jak uruchomić (WordPress Playground)

1. Zainstaluj motyw rodzica **Twenty Twenty-One** (*Appearance → Themes → Add Theme*).
2. Wgraj i aktywuj paczkę `kajzerikita-child.zip` (*Add Theme → Upload Theme*).
3. Utwórz stronę o tytule **O nas** i slugu `o-nas` oraz dodaj bloki **Button** (styl *Z cieniem*) i **Group** (styl *Karta*).
4. Wejdź w dowolny pojedynczy wpis (np. *Hello world!*), żeby zobaczyć notkę pod treścią.

## Użycie AI

- **Narzędzie:** Gemini.
- **Do czego zostało użyte:** pomoc przy szkicu struktury plików motywu potomnego (`style.css`, `functions.php`, `page-o-nas.php`), konsultacja składni hooków WordPressa (`wp_enqueue_style`, `excerpt_length`, `the_content`, `register_block_style`) oraz uporządkowanie opisu w `README.md`.
- **Co poprawiłem ręcznie:** dostosowanie identyfikacji wizualnej i nazw pod projekt *Kajzer i Kita* (prefiks `kk_`, domena `kajzerikita-child`, kolory, dane firmy w szablonie `page-o-nas.php`), konfiguracja repozytorium i paczek `.zip`, testy obu motywów i stylów bloków w WordPress Playground, poprawki w treściach testowych oraz zrobienie zrzutów ekranu i wersjonowanie w Git.