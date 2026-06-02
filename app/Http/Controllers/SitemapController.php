<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::where('is_active', true)->get();
        $locales = ['pt', 'en', 'es'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($locales as $locale) {
            $xml .= '<url><loc>' . url("/{$locale}") . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
            $xml .= '<url><loc>' . url("/{$locale}/produtos") . '</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>';
            $xml .= '<url><loc>' . url("/{$locale}/faq") . '</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
            $xml .= '<url><loc>' . url("/{$locale}/tutoriais") . '</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';

            foreach ($products as $product) {
                $xml .= '<url><loc>' . url("/{$locale}/produtos/{$product->slug}") . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
            }
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
