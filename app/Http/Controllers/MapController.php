<?php

namespace App\Http\Controllers;

use App\Models\LayerCategory;
use App\Models\SigLayer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class MapController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'verified'];
    }

    public function show(Request $request)
    {
        // Couches publiées accessibles à l'utilisateur courant
        $query = SigLayer::with(['category', 'organisation'])
            ->published()
            ->orderBy('name');

        // Filtrer les couches non-publiques pour les non-admins
        if (! $request->user()->hasAnyRole(['super-admin', 'admin', 'validator'])) {
            $query->where(function ($q) {
                $q->where('is_public', true)
                  ->orWhere('owner_id', auth()->id());
            });
        }

        $layers = $query->get();

        // Regrouper par catégorie pour le sélecteur de couches
        $layersByCategory = $layers->groupBy(fn($l) => $l->category?->name ?? 'Sans catégorie');

        // Configuration cartographique
        $mapConfig = [
            'center'    => config('sig.spatial.default_center'),
            'zoom'      => config('sig.spatial.default_zoom'),
            'bbox'      => config('sig.spatial.ceeac_bbox'),
            'geoserver' => config('sig.geoserver.url'),
            'workspace' => config('sig.geoserver.workspace'),
        ];

        // Catégories pour filtres
        $categories = LayerCategory::orderBy('name')->get();

        return view('cartes.show', compact('layers', 'layersByCategory', 'mapConfig', 'categories'));
    }
}
