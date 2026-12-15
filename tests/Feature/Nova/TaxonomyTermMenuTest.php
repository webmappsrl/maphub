<?php

declare(strict_types=1);

use App\Models\User;
use App\Nova\TaxonomyTerm;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Nova;
use Wm\WmPackage\Services\RolesAndPermissionsService;

uses(DatabaseTransactions::class);

beforeEach(function () {
    RolesAndPermissionsService::seedDatabase();
});

/**
 * La voce della Resource TaxonomyTerm nella sezione Taxonomies del menu, o null se manca.
 *
 * Nova::resolveMainMenu() restituisce le MenuSection grezze di NovaServiceProvider, senza
 * filtrare per canSee (verificato in vendor/laravel/nova/src/Nova.php): la visibilità si
 * controlla a parte con authorizedToSee(). MenuItem::resource() salva '/resources/<uriKey>'
 * nella proprietà pubblica $path (verificato in vendor/laravel/nova/src/Menu/MenuItem.php).
 */
function taxonomyTermMenuItem(Request $request): ?MenuItem
{
    $section = collect(Nova::resolveMainMenu($request))
        ->first(fn ($section) => property_exists($section, 'name') && (string) $section->name === __('Taxonomies'));

    return collect($section->items ?? [])
        ->first(fn ($item) => $item instanceof MenuItem && $item->path === '/resources/'.TaxonomyTerm::uriKey());
}

it('shows TaxonomyTerm in the Taxonomies section to Administrator and Editor', function (string $role) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $request = Request::create('/nova');
    $request->setUserResolver(fn () => $user);

    $item = taxonomyTermMenuItem($request);

    expect($item)->not->toBeNull()
        ->and($item->authorizedToSee($request))->toBeTrue();
})->with(['Administrator', 'Editor']);
