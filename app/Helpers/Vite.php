<?php

namespace App\Helpers;

class Vite
{
    public static function assets($assets): string
    {
        $assets = (array) $assets;
        
        if (file_exists(public_path('hot'))) {
            // Development mode - load from Vite dev server
            $url = rtrim(file_get_contents(public_path('hot')));
            $tags = '<script type="module" src="' . $url . '/@vite/client"></script>';
            foreach ($assets as $asset) {
                if (str_ends_with($asset, '.css')) {
                    $tags .= "\n" . '<link rel="stylesheet" href="' . $url . '/' . $asset . '">';
                } else {
                    $tags .= "\n" . '<script type="module" src="' . $url . '/' . $asset . '"></script>';
                }
            }
            return $tags;
        }

        // Production mode - load from manifest
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $tags = '';
            foreach ($assets as $asset) {
                if (isset($manifest[$asset])) {
                    $file = $manifest[$asset]['file'];
                    if (str_ends_with($file, '.css')) {
                        $tags .= '<link rel="stylesheet" href="/build/' . $file . '">';
                    } else {
                        $tags .= '<script type="module" src="/build/' . $file . '"></script>';
                    }
                    if (isset($manifest[$asset]['css'])) {
                        foreach ($manifest[$asset]['css'] as $css) {
                            $tags .= "\n" . '<link rel="stylesheet" href="/build/' . $css . '">';
                        }
                    }
                }
            }
            return $tags;
        }

        return '<!-- Vite assets not found. Run npm run dev or npm run build -->';
    }
}
