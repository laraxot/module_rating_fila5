---
title: "Suite di test di Rating verde"
type: story
module: Rating
status: done
created: 2026-11-19
updated: 2026-11-19
issues: [254]
related: [../testing-and-coverage.md]
---

# Suite di test di Rating verde

Da 16 test falliti su 183 a 0 (178 passati, 5 saltati per ambiente).

## Difetti veri corretti

- `RatingMorphFactory` scriveva la colonna `name`, che `rating_morph` non ha: ogni `create()` falliva.
- `RatingMorphsTable` dichiarava `rating`, `ratingable_type`, `ratingable_id`, colonne inesistenti: ordinare o
  cercare nell'elenco del pannello dava errore SQL. Ora titolo della voce (`rating.title`) e `percentage`.
- `HasRatingsTrait` ricavava il modello Rating dal backtrace (`Rating::getClassName()`), che fallisce quando il
  chiamante non sta in un namespace `Models\`. Ora `ratingClass()` lo ricava da `$this` (stesso risultato per i
  modelli veri, mai un'eccezione).
- Xot `HasXotTable::getDefaultTableSortColumn()` catturava solo `\Exception`: un `\Error` di PHP rompeva la tabella.

## Test riallineati al codice attuale

- form e infolist ora sono metodi d'istanza; il form della pivot non è più vuoto; `order_column` non è più una
  colonna visibile; le azioni dell'elenco stanno nella classe Table della risorsa; `syncRatingsWhere` usa
  `syncWithoutDetaching`; il nome della tabella è `rating_morph`; il relation manager ha un record proprietario.
