# Wyszukiwarka Szkół

Aplikacja konsolowa do wyszukiwania szkół na podstawie nazwy, wykorzystująca algorytm Levenshteina do znalezienia najlepszego dopasowania.

## Wymagania

* Docker
* Docker Compose

## Instalacja i Uruchomienie

1. Uruchom kontenery:
    ```bash
    docker compose up -d
    ```
2. Zainstaluj zależności:
    ```bash
    docker compose exec app composer install
    ```

## Użycie

### Dostęp do konsoli
Wejście do kontenera:
```bash
docker compose exec app bash
```

### Wyszukiwanie szkoły
Komenda przyjmuje jako argument nazwę szkoły (lub jej fragment).

```bash
docker compose exec app bin/console app:find-school "WYSZUKIWANA_NAZWA_SZKOŁY"
```

Przykład:
```bash
docker compose exec app bin/console app:find-school "liceum ogólnokształcące"
```

## Testy
Projekt posiada testy jednostkowe weryfikujące logikę wyszukiwania (dopasowania dokładne, literówki, brak dopasowania).

Uruchomienie testów:
```bash
docker compose exec app bin/phpunit
```

## Architektura i Algorytm
Projekt podąża za strukturą DDD (Domain-Driven Design):
* **Application**: Logika aplikacji (`MatchSchool`).
* **Domain**: Logika biznesowa i modele (`School`, `SchoolFinder`).
* **Infrastructure**: Warstwa dostępu do danych (repozytoria, obsługa plików).
* **UI**: Interfejs użytkownika (komendy konsoli).

**Algorytm wyszukiwania:**
* Normalizacja wejścia (małe litery).
* Dokładne dopasowanie zwracane natychmiast.
* Sprawdzenie czy fraza zawiera się w nazwie (dystans 1).
* Obliczenie odległości Levenshteina dla pozostałych przypadków.
* Wynik jest zwracany jeśli dystans jest mniejszy lub równy skonfigurowanemu limitowi (domyślnie 2).

Dane źródłowe znajdują się w pliku `data/schools.txt`.

## Rozwój
* Dodanie możliwości wyszukiwania po innych kryteriach (np. miasto, typ szkoły).
* Zwracanie listy najbliższych X wyników.
* Użycie bazy danych (PostgreSQL) z wyszukiwaniem full-text.
* Integracja z ElasticSearch dla lepszej wydajności przy dużej ilości danych.
