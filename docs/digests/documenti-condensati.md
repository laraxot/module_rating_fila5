---
title: "Documenti condensati"
type: digest
status: active
qmd: "documenti condensati tetto 100 md"
---

# Documenti condensati

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show dbcb4ebe806c:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## STUB → 0003-rating-host-export-includes-everything-compila-shows

`adr/0003-xls-fields-grouped-by-type.md` · superseded

SSoT: 0003-rating-host-export-includes-everything-compila-shows.md.
`RatingData::getXlsFieldsGroupedByType()` è `@deprecated`: delega a `getXlsFieldsForYear($anno, $ratingClass)`.
Storico: git.

Nota 2026-11-25: label senza prefisso tipo (vedi ADR 0003 host-export / story 0104).


## Rating Module Roadmap

`bmad/roadmap/README.md` · superseded · 2026-10-07

> "Rating and evaluation system for the Laraxot ecosystem with support for reviews, ratings, and feedback."

**🎯 Vision**

Provide a **flexible rating system** that supports:

- ✅ Multi-entity rating
- ✅ Review collection
- ✅ Rating aggregation
- ✅ Feedback management
- ✅ Rating analytics
- ✅ Anti-fraud measures

**📊 Current Status**

**Overall Progress: 75% Complete**

| Category | Status | Progress |
|----------|--------|----------|
| Rating System | ✅ Complete | 100% |
| Reviews | ✅ Complete | 100% |
| Aggregation | ✅ Complete | 100% |
| Analytics | 🔄 In Progress | 60% | […]
