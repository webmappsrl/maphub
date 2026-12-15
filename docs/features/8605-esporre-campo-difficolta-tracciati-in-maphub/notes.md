> Ticket: oc:8605
> Overview approvata il 2026-12-15 · impronta `4b0ea1319544cfcd0dafa2cb7f717d2e83c657fe`

# Notes — Esporre campo difficoltà tracciati in Maphub

## Modifiche ai requisiti

### 2026-12-15 — La procedura di [R2](overview.md#r2) usa i nomi che si vedono in Nova
- **Requisito:** [R2](overview.md#r2)
- **Effetto:** modificato
- **Decide:** dev, dopo la review del 2026-12-15 (`wm-review-ticket`)
- **Testo nuovo:**
  > Seguendo la procedura di [Configurazione da Nova](overview.md#configurazione-da-nova), scritta con le
  > etichette che Nova mostra in italiano, un `Administrator` crea dalla voce di
  > [R1](overview.md#r1) («Termini di classificazione») la tassonomia `mtb-difficulty` e i suoi
  > cinque termini, con il nome in `it` e in `en`, senza passare dal codice.
- **Cosa cambia:** solo come si legge la procedura «Configurazione da Nova»; i valori da inserire restano quelli dell'overview approvata.
  - I campi si chiamano con l'etichetta italiana che Nova mostra (`wm-package/resources/lang/it.json`): voce di menu «Termini di classificazione» (riga 605), «Identificatore» (609), «Nome» (118), «Icona» (93), «Ordinamento» (611), «Scelta singola» (613), «Proprietà» (157), Multiselect dell'App «Tassonomie EC Track» (633).
  - Il nome dei termini si compila in `it` e in `en` con la stessa sigla, così non dipende da `APP_FALLBACK_LOCALE` dell'ambiente: in `config/app.php` il default è `en`, in locale vale `it`, e un termine compilato solo in `it` mostra «TC» anche in `en` e `de` (provato con tinker sul termine id 2).
- **Perché:** la procedura la segue Rubens su dev, con Nova in italiano.

## Divergenze dal piano, task per task

### Task 1 — Preparare il DB locale e confermare i valori della procedura

2026-12-15. Le migration in sospeso sul DB locale erano nove, non tre: con l'ok del dev le ha
applicate tutte `php artisan migrate`, così lo schema locale coincide con dev e prod.
`mountain-bike` è confermato: è l'attività di tutte le 28 tracce dell'App «Vivi Lama» (id 2).
L'icona `txn-mtb` **non è stata verificata**: in locale il container MinIO non è attivo e
`GlobalFileHelper` non legge `icons.json` (`UnableToCheckFileExistence`). La procedura dice già
«se presente fra le icone»: chi configura lo vede nel campo `Icon`.

### Task 5 — Verifica a mano in locale, seguendo la procedura

2026-12-15. Eseguiti in Nova, in locale, i passi 1 e 2 di «Configurazione da Nova»: la tassonomia
`mtb-difficulty` (id 1) e i cinque termini risultano sul DB con i valori della procedura
([R2](overview.md#r2) verificato; la voce di menu di [R1](overview.md#r1) è visibile). Il passo 3 non
si completa: il salvataggio dell'App «Vivi Lama» fallisce con «Unable to check existence for:
maphub/json/icons.json», perché in locale non esiste il container `minio-maphub` (`local.compose.yml`
non lo prevede). Il dev ha deciso di fermarsi: [R4](overview.md#r4) e [R5](overview.md#r5) li verifica
Rubens su dev.
- **Scartato:** avviare MinIO in locale da `develop.compose.yml`; nasce vuoto, senza bucket né
  `icons.json`, e prepararlo è estraneo al ticket.

Osservazioni sulla procedura, da riportare nell'overview alla chiusura:
- in Nova le etichette dei campi sono nella lingua dell'utente («Identificatore», «Nome»,
  «Ordinamento», «Scelta singola», «Proprietà»; il Multiselect è «Tassonomie EC Track»), mentre la
  procedura usa i nomi inglesi;
- la procedura non dice in quali lingue compilare il nome dei termini: in locale è stato compilato
  solo `[it]`;
- l'icona si sceglie da una lista che senza MinIO non si carica.

Le prime due sono diventate una voce di «Modifiche ai requisiti»; la terza resta un limite
dell'ambiente locale, non della procedura.

### Task 6 — Formattazione, test e analisi statica

2026-12-15. Nessuno dei due comandi del piano è stato eseguito così com'è scritto:
- `vendor/bin/pest` senza argomenti esegue solo la testsuite `Unit` (`phpunit.xml`), quindi i test
  sono stati lanciati per percorso: `vendor/bin/pest tests/Feature/Nova` → 17 passed;
- `vendor/bin/phpstan analyse` in parallelo fallisce sulla cache in locale; con `--debug` → `[OK]
  No errors`, exit 0.

`pint` sui tre file: PASS.

### Task 4 — Test del menu

2026-12-15, dopo la review (`wm-review-ticket`), con l'ok del dev. **Il test controlla anche la visibilità della voce.** `TaxonomyTermMenuTest` chiama
  `authorizedToSee()` per `Administrator` ed `Editor`: `Nova::resolveMainMenu()` non filtra per
  `canSee`, quindi prima il test sarebbe passato anche con la voce nascosta. Prove: con il codice
  2 passed; con la voce tolta dal provider 2 failed; con la voce e `->canSee(fn () => false)` 2
  failed (provider poi ripristinato, `git diff --stat` +2 righe come prima).

### Task 2 — Stub Nova della Resource `TaxonomyTerm`

2026-12-15, dopo la review (`wm-review-ticket`), con l'ok del dev. **Lo stub ridefinisce `ecTrackResource()` ed `ecPoiResource()`**, come
  `forestas/app/Nova/TaxonomyTerm.php`: maphub registra solo `app/Nova`, e le liste della detail
  view di un termine puntavano alle Resource del package. Prova con tinker: i due metodi
  restituiscono `App\Nova\EcTrack` e `App\Nova\EcPoi`.

## Bug trovati

Nessuno.

## Decisioni

### 2026-12-15 — `R3` non esiste più
- **Decide:** dev, con la riduzione del ticket (voce sotto).
- **Perché:** `R3` era la migration dati che creava `mtb-difficulty`; è caduta prima
  dell'approvazione dell'overview, e il numero non si riusa per non confondere i rimandi.

### 2026-12-15 — Il ticket si riduce alla voce di menu
- **Decide:** dev, dopo lo scrum del 15/12 («abilitare solo questa rotta», Giuseppe).
- **Perché:** il modello, le tabelle, la Resource e il campo nel form esistono già; la Resource
  `TaxonomyTerm` permette di impostare da Nova ogni attributo della tassonomia, compresi
  `single_choice` e `properties`.
- **Scartato:** una migration dati che creasse `mtb-difficulty` e i suoi termini, con `DB::table`,
  `insertOrIgnore` e `down()` vuoto. Garantiva valori identici su ogni ambiente, ma è lavoro che il
  ticket non chiede; il rischio di un valore sbagliato a mano è coperto dalla procedura
  nell'overview e dalla verifica su dev.

### 2026-12-15 — Nessuna review dell'overview prima del piano
- **Decide:** dev.
- **Perché:** il codice è uno stub, una voce di menu e un test.
- **Scartato:** far correggere l'overview a un reviewer prima di approvare il piano. Resta
  facoltativa la review formale (`wm-review-ticket`) sul diff, a fine lavoro.

## Follow-up

- `tests/Feature/WebAccessBlockedForGuestTest.php`: due o tre test falliscono con `JWTException`
  anche senza le modifiche di questo ticket (provato con `git stash`). Debito preesistente.
- `phpunit.xml` dichiara solo la testsuite `Unit`: `vendor/bin/pest` senza argomenti non esegue i
  test di `tests/Feature/`, che vanno lanciati per percorso.
- In locale PHPStan con i processi paralleli fallisce sulla cache (`Unable to create file
  .../nette.configurator/...`); con `--debug`, cioè in un processo solo, termina con exit 0.

- **Verifica di [R4](overview.md#r4) e [R5](overview.md#r5) su dev**, da parte di Rubens,
  seguendo «Configurazione da Nova»: senza il suo esito i due requisiti restano senza `Verifica`
  alla chiusura.
- In CI nessun test di `tests/Feature/` gira: `.github/workflows/run-tests.yml:59` lancia
  `php artisan test`, che legge solo la testsuite `Unit`. Debito preesistente, da ticket a parte.
- Ticket frontend separato: mostrare la difficoltà nell'app di Vivi Lama e usarla come filtro.
- Conferma del Comune sul livello unico per traccia, invece di salita e discesa separate.
