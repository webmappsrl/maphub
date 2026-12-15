> Ticket: oc:8605
> Stato: approvata il 2026-12-15

# Esporre campo difficoltà tracciati in Maphub

## Cosa cambia

In Nova compare la voce della Resource `TaxonomyTerm` nella sezione `Taxonomies` del menu. Da lì un
`Administrator` crea a mano la tassonomia `mtb-difficulty` con i livelli della scala
cicloescursionistica del CAI (TC, MC, BC, OC, EC), seguendo la procedura scritta più sotto, e la
accende sull'App che la vuole. Chi modifica una EcTrack di quell'App sceglie poi un livello nel form,
e il valore arriva all'API della traccia e al `config.json`.

Il codice è solo la voce di menu: modello, tabelle, Resource e campo nel form esistono già nel
package e nelle migration di maphub.

## Perché

Il Comune di Lama Mocogno (app «Vivi Lama») chiede di classificare le tracce per difficoltà, sia per
chi le percorre sia per responsabilità legale: una difficoltà indicata male espone il Comune a
denunce. Il cliente propone la scala IMBA a 5 livelli o, in alternativa, la CAI.

Allo scrum del 14/12 e a quello del 15/12 Giuseppe ha indicato che il ticket è piccolo: le tassonomie
generiche (`TaxonomyTerm`) fatte per Forestas sono già nel package, e in maphub va solo abilitata la
voce di menu; le difficoltà di Forestas in maphub non ci sono e si aggiungono a mano.

Si sceglie la CAI cicloescursionistica perché il ticket la accetta, è la scala di riferimento in
Italia, ed è quella che il package usa già per Forestas.

Si salva **un livello solo per traccia**, deciso sul tratto più difficile. Il ticket non lo dice in
modo esplicito: lo si deduce dal fatto che la prima scelta del Comune, la scala IMBA, assegna un solo
simbolo a ogni traccia. La notazione CAI completa ha due sigle, salita e discesa (`MC/BC`).
**La scelta va confermata con il Comune.**

## Punto di partenza

- Il package fornisce il modello `TaxonomyTerm` (`wm-package/src/Models/TaxonomyTerm.php`) e la
  Resource Nova `TaxonomyTerm` (`wm-package/src/Nova/TaxonomyTerm.php`): una riga senza «Taxonomy» è
  una tassonomia, una riga con «Taxonomy» è un suo termine. Il form espone `Identifier`, `Name`
  tradotto, `Icon`, `Sort order`, `Single choice` e `Properties` in JSON.
- Le tre migration delle tabelle (`taxonomy_terms`, `taxonomy_termables`, `app_taxonomy_term`) sono
  in `database/migrations/` dal commit `da470de` (oc:8910); il deploy le applica
  (`scripts/deploy_dev.sh`, `scripts/deploy_prod.sh`). Sul DB locale oggi non sono applicate.
- In `app/Nova/` non c'è lo stub di `TaxonomyTerm`, e la sezione `Taxonomies` del menu
  (`app/Providers/NovaServiceProvider.php:84`) elenca solo `TaxonomyPoiType`, `TaxonomyActivity`,
  `TaxonomyTheme` e `TaxonomyWhere`.
- La Resource `EcTrack` del package crea già un campo `Choice` per ogni tassonomia accesa sull'App
  (`taxonomySectionFields()`, `wm-package/src/Nova/EcTrack.php:80`): a scelta singola se la
  tassonomia ha `single_choice`, nel tab indicato da `properties.tab`, e visibile solo con le attività
  indicate da `properties.depends_on` (`wm-package/src/Nova/Concerns/BuildsTaxonomyFields.php`).
- In maphub non esiste nessuna tassonomia di difficoltà; le 28 tracce di «Vivi Lama» sono tutte
  `mountain-bike` e nessuna ha una difficoltà.

## Requisiti

- <a id="r1"></a>**R1** — In Nova la Resource `TaxonomyTerm` ha la sua voce nella sezione
  `Taxonomies` del menu. Secondo la policy del package (`TaxonomyTermPolicy`), ogni utente di Nova
  vede tassonomie e termini, e solo un `Administrator` li crea, modifica e cancella: come per le
  altre tassonomie della sezione.
- <a id="r2"></a>**R2** — Seguendo la procedura di [Configurazione da Nova](#configurazione-da-nova),
  un `Administrator` crea dalla voce di [R1](#r1) la tassonomia `mtb-difficulty` e i suoi cinque
  termini, senza passare dal codice.
- <a id="r4"></a>**R4** — Accesa la tassonomia su un'App e assegnato un livello a una EcTrack, il
  livello compare in `properties.taxonomies` del dettaglio API della traccia e nei `LABELS` del
  `config.json` dell'App.
- <a id="r5"></a>**R5** — Con la tassonomia configurata come nella procedura, nel form della Resource
  `EcTrack` il campo della difficoltà MTB accetta un livello solo, sta nel tab `Activities` e compare
  solo quando fra le attività della traccia c'è `mountain-bike`.

## Configurazione da Nova

Da fare su ogni ambiente, con un utente `Administrator`, dopo il deploy. Su dev la fa chi testa, su
prod un admin. I valori vanno inseriti esattamente così: il ticket frontend separato userà gli
identifier per mostrare la difficoltà e per il filtro.

1. **Tassonomia** — dalla voce `TaxonomyTerm`, nuova riga senza «Taxonomy»:
   - `Identifier`: `mtb-difficulty`
   - `Name`: it «Difficoltà mountain bike», en «Mountain bike difficulty»
   - `Icon`: `txn-mtb`, se presente fra le icone
   - `Single choice`: acceso
   - `Properties`:
     ```json
     {"tab": "Activities", "depends_on": {"legacy": "activities", "terms": ["mountain-bike"]}}
     ```
2. **Termini** — cinque righe con «Taxonomy» = `mtb-difficulty`:

   | `Identifier` | `Name` | `Sort order` |
   |---|---|---|
   | `mtb-difficulty-TC` | TC | 0 |
   | `mtb-difficulty-MC` | MC | 1 |
   | `mtb-difficulty-BC` | BC | 2 |
   | `mtb-difficulty-OC` | OC | 3 |
   | `mtb-difficulty-EC` | EC | 4 |

3. **Accensione** — sull'App che la vuole (per Vivi Lama, l'App «Vivi Lama»), aggiungere
   `mtb-difficulty` nel Multiselect «EC Track taxonomies» lasciando le tassonomie già presenti.

## Rischi

- **Un valore inserito male nella procedura.** Un `depends_on` con `mtb` al posto di `mountain-bike`
  nasconde il campo su tutte le tracce senza nessun errore; un identifier diverso fra dev e prod
  rompe il ticket frontend. Mitigazione: valori esatti nella procedura, e verifica di chi testa su
  dev prima di ripeterla su prod.
- **L'identifier dell'attività MTB va confermato.** `mountain-bike` è il dato letto sul DB locale il
  14/12; il piano lo ricontrolla prima di chiudere la procedura.
- **Livello unico non confermato dal Comune.** Se il Comune volesse salita e discesa separate, si
  aggiungono due tassonomie nuove senza toccare `mtb-difficulty`; la conferma la chiede chi risponde
  al cliente.
- **La difficoltà non diventa un filtro da sola.** Arriva all'API e al `config.json`, ma i filtri
  dell'app sono scritti a mano nel frontend: la resa in app va nel ticket frontend separato.

## Out of scope

- Assegnare la difficoltà alle 28 tracce di «Vivi Lama»: la compila il Comune da Nova.
- Mostrare la difficoltà nell'app e usarla come filtro: ticket frontend separato.
- Salita e discesa separate, finché il Comune non le chiede.
- Le scale di difficoltà delle altre attività (escursionismo e simili).

## Moduli toccati

Tutto nel repo maphub; nessuna modifica a `wm-package`.

- `app/Nova/TaxonomyTerm.php` (nuovo stub della Resource del package)
- `app/Providers/NovaServiceProvider.php` (voce di menu)
- `tests/Feature/Nova/TaxonomyTermMenuTest.php` (test del menu)
