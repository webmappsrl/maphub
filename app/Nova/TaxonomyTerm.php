<?php

namespace App\Nova;

use Wm\WmPackage\Nova\TaxonomyTerm as WmTaxonomyTerm;

class TaxonomyTerm extends WmTaxonomyTerm
{
    /**
     * Le liste dei contenuti nella detail view di un termine puntano alle Resource di maphub:
     * Nova registra solo `app/Nova`, non le Resource del package (oc:8605, come in Forestas).
     */
    protected function ecTrackResource(): string
    {
        return EcTrack::class;
    }

    protected function ecPoiResource(): string
    {
        return EcPoi::class;
    }
}
