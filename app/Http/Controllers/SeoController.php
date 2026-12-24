<?php

namespace App\Http\Controllers;

class SeoController extends Controller
{
    /**
     * Standalone "SEO article formatter" page.
     *
     * Like the QR generator, everything happens in the browser: the article is
     * cleaned, analysed and exported client-side (public/js/seo.js), so nothing
     * the user types ever reaches the server. The page is deliberately unlisted
     * and marked noindex — it is a personal tool, not portfolio content.
     */
    public function index()
    {
        return view('seo.index');
    }
}
