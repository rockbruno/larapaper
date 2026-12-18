<?php

$baseUrl = config('services.trmnl.base_url');

return [
    'framework_base_url' => rtrim(env('TRMNL_BLADE_FRAMEWORK_BASE_URL') ?: $baseUrl, '/'),
    'maplibre_js_url' => env('TRMNL_BLADE_MAPLIBRE_JS_URL', $baseUrl.'/js/maplibre-gl/5.24.0/maplibre-gl.js'),
    'maplibre_css_url' => env('TRMNL_BLADE_MAPLIBRE_CSS_URL', $baseUrl.'/js/maplibre-gl/5.24.0/maplibre-gl.css'),
    'highcharts_js_url' => env('TRMNL_BLADE_HIGHCHARTS_JS_URL', $baseUrl.'/js/highcharts/12.3.0/highcharts.js'),
    'chartkick_js_url' => env('TRMNL_BLADE_CHARTKICK_JS_URL', $baseUrl.'/js/chartkick/5.0.1/chartkick.min.js'),
    'highcharts_pattern_fill_url' => env('TRMNL_BLADE_HIGHCHARTS_PATTERN_FILL_URL', $baseUrl.'/js/highcharts/12.3.0/pattern-fill.js'),
];
