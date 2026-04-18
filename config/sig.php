<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SIG-CEEAC — Configuration principale
    |--------------------------------------------------------------------------
    */

    'version' => '1.0.0',

    // ── Spatial ─────────────────────────────────────────────────────────────
    'spatial' => [
        'default_srid'       => (int)  env('SPATIAL_SRID', 4326),
        'default_projection' => env('SPATIAL_PROJECTION', 'EPSG:4326'),
        'ceeac_bbox'         => [
            'min_lon' => 8.0,
            'min_lat' => -12.0,
            'max_lon' => 36.0,
            'max_lat' => 12.0,
        ],
        'default_center'     => ['lat' => 0.0, 'lng' => 18.0],
        'default_zoom'       => 4,
    ],

    // ── GeoServer ────────────────────────────────────────────────────────────
    // IMPORTANT : GEOSERVER_PASSWORD est obligatoire en production (.env).
    // Ne pas définir de valeur par défaut pour éviter les accès avec le mot de
    // passe d'usine GeoServer ('geoserver') en cas de variable manquante.
    //
    // public_url : URL publique exposée aux navigateurs (peut différer de url
    // si GeoServer est derrière un reverse-proxy ou sur un port non-standard).
    // Si non défini, public_url prend la valeur de url.
    'geoserver' => [
        'url'        => env('GEOSERVER_URL',        'http://localhost:8080/geoserver'),
        'public_url' => env('GEOSERVER_PUBLIC_URL', env('GEOSERVER_URL', 'http://localhost:8080/geoserver')),
        'user'       => env('GEOSERVER_USER',       'admin'),
        'password'   => env('GEOSERVER_PASSWORD'),
        'workspace'  => env('GEOSERVER_WORKSPACE',  'ceeac'),
        'datastore'  => env('GEOSERVER_DATASTORE',  'sig_ceeac_ds'),
        'timeout'    => (int) env('GEOSERVER_TIMEOUT',    30),
        'verify_ssl' => env('GEOSERVER_VERIFY_SSL', false),
    ],

    // ── Upload limits ────────────────────────────────────────────────────────
    'upload' => [
        'max_size_kb'       => (int) env('UPLOAD_MAX_SIZE', 51200),   // 50 MB
        'allowed_types'     => explode(',', env(
            'ALLOWED_DOCUMENT_TYPES',
            'pdf,doc,docx,xls,xlsx,csv,zip,kml,kmz,geojson,shp,gpkg'
        )),
        'storage_disk'      => 'local',
        'storage_prefix'    => 'sig_uploads',
    ],

    // ── Workflow statuses ────────────────────────────────────────────────────
    'workflow' => [
        'statuses' => [
            'draft'        => ['label' => 'Brouillon',      'color' => 'secondary', 'icon' => 'bi-pencil'],
            'submitted'    => ['label' => 'Soumis',         'color' => 'primary',   'icon' => 'bi-send'],
            'under_review' => ['label' => 'En révision',    'color' => 'warning',   'icon' => 'bi-eye'],
            'validated'    => ['label' => 'Validé',         'color' => 'success',   'icon' => 'bi-check-circle'],
            'rejected'     => ['label' => 'Rejeté',         'color' => 'danger',    'icon' => 'bi-x-circle'],
            'published'    => ['label' => 'Publié',         'color' => 'info',      'icon' => 'bi-globe'],
            'archived'     => ['label' => 'Archivé',        'color' => 'dark',      'icon' => 'bi-archive'],
        ],
        'transitions' => [
            'draft'        => ['submitted'],
            'submitted'    => ['under_review', 'rejected', 'draft'],
            'under_review' => ['validated', 'rejected'],
            'validated'    => ['published', 'archived'],
            'rejected'     => ['draft'],
            'published'    => ['archived'],
            'archived'     => ['published'],
        ],
    ],

    // ── CEEAC Member States ──────────────────────────────────────────────────
    'member_states' => [
        'AO' => 'Angola',
        'BI' => 'Burundi',
        'CM' => 'Cameroun',
        'CF' => 'Centrafrique',
        'CG' => 'Congo',
        'CD' => 'RD Congo',
        'GA' => 'Gabon',
        'GQ' => 'Guinée Équatoriale',
        'RW' => 'Rwanda',
        'ST' => 'São Tomé-et-Príncipe',
        'TD' => 'Tchad',
    ],

    // ── Pagination ───────────────────────────────────────────────────────────
    'pagination' => [
        'default_per_page' => 25,
        'max_per_page'     => 100,
    ],

    // ── Cache TTLs (seconds) ─────────────────────────────────────────────────
    'cache' => [
        'countries_ttl'    => 86400,   // 24h
        'layers_ttl'       => 3600,    // 1h
        'permissions_ttl'  => 3600,
        'dashboard_kpi_ttl'=> 300,     // 5 min
    ],

    // ── Notifications ─────────────────────────────────────────────────────────
    'notifications' => [
        // Activer l'envoi d'e-mails lors des transitions de workflow
        'mail_enabled' => env('NOTIFICATIONS_MAIL_ENABLED', true),
    ],

];
