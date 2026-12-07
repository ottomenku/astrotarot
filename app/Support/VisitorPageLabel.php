<?php

namespace App\Support;

class VisitorPageLabel
{
    public static function name(string $path): string
    {
        $onlyPath = parse_url($path, PHP_URL_PATH);
        $path = is_string($onlyPath) && $onlyPath !== '' ? $onlyPath : $path;
        $path = '/'.ltrim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        $exact = [
            '/' => 'home',
            '/howto' => 'howto',
            '/blog' => 'blog',
            '/my-readings' => 'history',
            '/account' => 'account',
            '/account/astro' => 'astro',
            '/account/introduction' => 'introduction',
            '/login' => 'login',
            '/register/legal' => 'register',
            '/aszf' => 'terms',
            '/adatkezeles' => 'privacy',
            '/kapcsolat' => 'contact',
            '/credits' => 'credits',
            '/promo' => 'promo',
        ];

        if (isset($exact[$path])) {
            return __('admin.visitors.pages.'.$exact[$path]);
        }

        foreach ([
            '/blog/' => 'blog',
            '/my-readings/' => 'history',
            '/share/' => 'share',
            '/account/readings' => 'history',
            '/account/' => 'account',
        ] as $prefix => $key) {
            if (str_starts_with($path, $prefix)) {
                return __('admin.visitors.pages.'.$key);
            }
        }

        return $path;
    }
}
