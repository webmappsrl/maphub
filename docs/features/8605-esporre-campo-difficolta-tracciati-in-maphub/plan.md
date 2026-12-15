> Ticket: oc:8605
> Stato: approvato il 2026-12-15

# Piano — Esporre campo difficoltà tracciati in Maphub

Tutto il lavoro è nel repo maphub, branch `feature/oc-8605-esporre-campo-difficolta-tracciati-in-maphub`.
`wm-package` non si tocca. I commit indicati sotto sono istruzioni testuali: durante l'esecuzione
non si committa niente, il primo commit lo fa il dev.

## Task 1 — Preparare il DB locale e confermare i valori della procedura

> ⚠️ L'implementazione ha deviato da questo task: [notes.md](notes.md#task-1--preparare-il-db-locale-e-confermare-i-valori-della-procedura)

Serve a [R2](overview.md#r2) e [R5](overview.md#r5): i valori della procedura vanno letti sul DB, non
copiati da Forestas.

1. Avviare Docker e i container del progetto.
2. Con l'ok del dev, `php artisan migrate`: applica le tre migration delle tabelle, già in git, che
   sul DB locale non sono ancora applicate.
3. In sola lettura, da `tinker`: l'identifier dell'attività MTB in `taxonomy_activities` (atteso:
   `mountain-bike`) e che le tracce dell'App «Vivi Lama» abbiano quell'attività.
4. Verificare che l'icona `txn-mtb` sia in `icons.json` di maphub (`GlobalFileHelper`).

Se un valore è diverso da quello scritto nella procedura dell'overview, la differenza va in
`notes.md`, sezione «Modifiche ai requisiti».

## Task 2 — Stub Nova della Resource `TaxonomyTerm`

> ⚠️ L'implementazione ha deviato da questo task: [notes.md](notes.md#task-2--stub-nova-della-resource-taxonomyterm)

Realizza [R1](overview.md#r1).

File nuovo `app/Nova/TaxonomyTerm.php`, sullo stesso modello degli altri stub
(`app/Nova/TaxonomyActivity.php`):

```php
<?php

namespace App\Nova;

use Wm\WmPackage\Nova\TaxonomyTerm as WmTaxonomyTerm;

class TaxonomyTerm extends WmTaxonomyTerm {}
```

## Task 3 — Voce di menu nella sezione `Taxonomies`

Realizza [R1](overview.md#r1).

In `app/Providers/NovaServiceProvider.php`: `use App\Nova\TaxonomyTerm;` e
`MenuItem::resource(TaxonomyTerm::class)` in coda alla sezione `Taxonomies`, dopo `TaxonomyWhere`.
Nessun `canSee`: la visibilità la decide `TaxonomyTermPolicy` del package, come per le altre voci
della sezione.

## Task 4 — Test del menu

> ⚠️ L'implementazione ha deviato da questo task: [notes.md](notes.md#task-4--test-del-menu)

Realizza la verifica di [R1](overview.md#r1).

File nuovo `tests/Feature/Nova/TaxonomyTermMenuTest.php`, sullo stesso modello di
`UgcMenuVisibilityTest.php`: Pest con `DatabaseTransactions` (mai `RefreshDatabase`, i test girano
sul DB di sviluppo), `Nova::resolveMainMenu()` con un utente `Administrator`.

- `lists TaxonomyTerm in the Taxonomies section`: la sezione `Taxonomies` contiene la voce della
  Resource `App\Nova\TaxonomyTerm`.

Il test non verifica la policy, che è del package: ripeterla qui accoppierebbe il test alle classi
interne di wm-package.

## Task 5 — Verifica a mano in locale, seguendo la procedura

> ⚠️ L'implementazione ha deviato da questo task: [notes.md](notes.md#task-5--verifica-a-mano-in-locale-seguendo-la-procedura)

Realizza la verifica di [R2](overview.md#r2), [R4](overview.md#r4) e [R5](overview.md#r5).

1. Con un `Administrator`, eseguire i tre passi di «Configurazione da Nova» dell'overview, così come
   sono scritti: è anche la prova che la procedura funziona.
2. Aprire una EcTrack di Vivi Lama: nel tab `Activities` c'è il campo della difficoltà MTB, a scelta
   singola, con TC, MC, BC, OC, EC. Togliere `mountain-bike` dalle attività nel form: il campo si
   nasconde.
3. Assegnare «MC», salvare, aspettare i job di Horizon, e controllare `properties.taxonomies` nel
   dettaglio API della traccia e i `LABELS` nel `config.json` dell'App.
4. Riportare la traccia com'era.

## Task 6 — Formattazione, test e analisi statica

> ⚠️ L'implementazione ha deviato da questo task: [notes.md](notes.md#task-6--formattazione-test-e-analisi-statica)

`composer format`, `vendor/bin/pest`, `vendor/bin/phpstan analyse`.

## Commit (testuali)

- `feat(oc:8605): voce TaxonomyTerm nel menu Nova`
- `docs(oc:8605): overview, piano e note`
