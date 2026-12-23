---
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
---

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show dbcb4ebe806c:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Specificare il template del contratto Rating

`stories/0081-rating-contract-template-binding.story.md` · done · 2026-11-04

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Scopo**

Il contratto Rating resta compatibile con le relazioni ricorsive Eloquent e dichiara il tipo
modello che realizza le relazioni. In questo uso l'interfaccia base è parametrizzata sul
contratto generale `Model`.

**Acceptance criteria**

- [x] `RatingContract` lega esplicitamente `HasRecursiveRelationshipsContract` a `Model`.
- [x] La firma resta compatibile con i modelli concreti dei moduli consumer.
- [x] PHPStan globale termina exit 0; nessun suppression è introdotto.

**Causa radice e correzione**

PHPStan segnalava `missingType.generics`: `RatingContract` estendeva […]

## ratingMorphs su figlio STI: alias e FQCN del padre, lettura e scrittura su entrambe le forme

`stories/0085-rating-morphs-sti-parent-fqcn.story.md` · done · 2026-09-29

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Perché**

Segnalazione utente 2026-09-29 su `/indennitaresponsabilita/admin/scheda-dips/9240/compila`:
il form si apriva con i voti vuoti su una scheda gia' valutata.

Misura sul record 9240 (tenant `local/ptvx`, morph map con alias `indennita_responsabilita`):

| forma `model_type` | righe | valori |
|---|---|---|
| `indennita_responsabilita` (alias) | 10, create alle 10:36:18 | tutte `NULL` |
| `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita` (FQCN del padre) | 10, dal 2026-09-25 | 34=3, 35=2, ..., 52=53 |

Tre difetti nel trait, uno sopra l'altro: […]

## PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed

`stories/0086-rating-phpstan-l10-swarm-level-audit-module-errors.story.md` · done · 2026-10-06

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

**Comando eseguito**

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

**Errori trovati e fixati (10 totali)**

**1. BetTableAction.php:21: `trans()` cast to string**
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string` […]

## PHPStan Level 10 audit swarm (2026-10-06): Rating module: 10 errors fixed

`stories/0087-rating-phpstan-l10-swarm.story.md` · done · 2026-10-06

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Audit PHPStan Level 10 su Rating modulo in parallelo con 6+ moduli. Scopo: sistemare le segnalazioni reali focalizzandosi sul **funzionale** (cosa dovrebbe fare il codice), non sull'errore stesso. Fix randomico in parallelo via swarm + subagents + BMAD.

**Comando eseguito**

```bash
cd /var/www/_bases/base_ptvx_fila5/laravel && ./vendor/bin/phpstan analyse Modules/Rating --no-progress
```

**Errori trovati e fixati (10 totali)**

**1. BetTableAction.php:21: `trans()` cast to string**
- **Causa**: `tooltip()` si aspetta `string|Htmlable|Closure|null`, ma `trans()` ritorna `array|string` […]

## Story: ripristino API RatingData/HasRatingsTrait dopo il sync laraxot/dev (2026-09-24)

`stories/0097-ratingdata-api-restore-after-laraxot-sync.story.md` · done · 2026-09-26

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Perché**

54 errori PHPStan (Rating + IndennitaResponsabilita) con una sola causa: il sync da
`laraxot/dev` (remote stale) aveva riportato Rating a una versione precedente alla
consolidazione `rating-statics-to-ratingdata-consolidation` e a 5.240.

Perso dal sync, ripristinato dal parent HEAD:

- `RatingData::ratingValuePath/ratingXlsValuePath/ratingFieldName/formFieldLabel/getXlsFields/criteriaToXlsFields`
- `HasRatingsTrait::getRatingsByIdAttribute()` (`ratings_by_id`), `clearEvaluation()`, `clearRatingsFormData()`, […]

## RatingData::getXlsFieldsGroupedByType riusabile

`stories/0103-xls-fields-grouped-by-type.story.md` · done · 2026-11-25

Chosen: **`RatingData::getXlsFieldsGroupedByType`**.

**Consequences**

- Good, because IR thin
- Bad, because misuse su liste tipizzate = colonne doppie (documentato)

**Confirmation**

Pest IR CompilaParity + PHPStan RatingData

Pest: RatingDataGetXlsFieldsGroupedByTypeTest **2 passed**
PHPStan: RatingData — **[OK]**
Sprint: `Rating/0103-xls-fields-grouped-by-type` → done

## XLS rating: label Compila senza prefisso tipo (type e' colonna di riga)

`stories/0104-xls-labels-no-type-prefix.story.md` · done · 2026-11-25

**Contesto**

Utente: colonne `polizia - Importo annuale attribuito` e
`dip - Livello di autonomia...` sbagliate — bastava la colonna `type` (e label pulite).

**Fonte errore**

`RatingData::criteriaToXlsFieldsByType` prefissava quando `groupBy(type)->count() > 1`,
per distinguere omonimi. Modello mentale errato: type = dimensione **riga**, non nome colonna.

**Fix**

1. `criteriaToXlsFieldsByType` → label Compila senza prefisso (delega a `criteriaToXlsFields`).
2. IR `getXlsFields` include `type` nell'anagrafica.
3. ADR Rating 0003 + IR 0001 aggiornati; Pest ByType allineato.

**Gate**

- PHPStan RatingData + IR Resource
- Pest: skip host 10.100.200.15; test unit ByType riscritto
- Tinker: nessuna label con ` - ` type prefix; `type` in fields


## RatingData::getXlsFieldsGroupedByType riusabile

`stories/0110-xls-fields-grouped-by-type.story.md` · done · 2026-11-25

Chosen: **`RatingData::getXlsFieldsGroupedByType`**.

**Consequences**

- Good, because IR thin
- Bad, because misuse su liste tipizzate = colonne doppie (documentato)

**Confirmation**

Pest IR CompilaParity + PHPStan RatingData

Pest: RatingDataGetXlsFieldsGroupedByTypeTest **2 passed**
PHPStan: RatingData — **[OK]**
Sprint: `Rating/0103-xls-fields-grouped-by-type` → done

## XLS rating: label Compila senza prefisso tipo (type e' colonna di riga)

`stories/0111-xls-labels-no-type-prefix.story.md` · done · 2026-11-25

**Contesto**

Utente: colonne `polizia - Importo annuale attribuito` e
`dip - Livello di autonomia...` sbagliate — bastava la colonna `type` (e label pulite).

**Fonte errore**

`RatingData::criteriaToXlsFieldsByType` prefissava quando `groupBy(type)->count() > 1`,
per distinguere omonimi. Modello mentale errato: type = dimensione **riga**, non nome colonna.

**Fix**

1. `criteriaToXlsFieldsByType` → label Compila senza prefisso (delega a `criteriaToXlsFields`).
2. IR `getXlsFields` include `type` nell'anagrafica.
3. ADR Rating 0003 + IR 0001 aggiornati; Pest ByType allineato.

**Gate**

- PHPStan RatingData + IR Resource
- Pest: skip host 10.100.200.15; test unit ByType riscritto
- Tinker: nessuna label con ` - ` type prefix; `type` in fields


## STORY — governance ADR e contratti (harness laravelday)

`stories/0114-harness-adr-contracts-governance.story.md` · done · 2026-11-26

**Obiettivo**

Adottare il pattern workshop laravelday **a livello di package owner**: almeno un ADR substantive
(Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma) e contratti locali, senza un secondo
workflow agente. Xot resta owner delle regole trasversali.

**Stato**

- [x] ADR substantive owner: rating_morph opzioni/voti
- [x] Indice `docs/adr/README.md` aggiornato con link relativi
- [x] Gate `PackagesHaveContractsAndAdrTest` verde (substantive ADR + sezioni minime)

**Criteri di accettazione**

- ≥1 ADR del package con tutte le sezioni substantive.
- Nessun nome file con date; docs solo nelle cartelle `docs/` esistenti.
- Nessun commit richiesto da questa story.

