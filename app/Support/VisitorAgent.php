<?php

namespace App\Support;

class VisitorAgent
{
    /**
     * @return array{is_bot: bool, bot_name: ?string, browser: ?string, browser_version: ?string, os: ?string, os_version: ?string, user_agent: ?string}
     */
    public function inspect(?string $userAgent): array
    {
        $ua = trim((string) $userAgent);
        $bot = $this->bot($ua);
        [$browser, $browserVersion] = $this->browser($ua);
        [$os, $osVersion] = $this->system($ua);

        return [
            'is_bot' => $bot !== null || $ua === '',
            'bot_name' => $bot,
            'browser' => $browser,
            'browser_version' => $browserVersion,
            'os' => $os,
            'os_version' => $osVersion,
            'user_agent' => $ua === '' ? null : mb_substr($ua, 0, 500),
        ];
    }

    private function bot(string $ua): ?string
    {
        if ($ua === '') {
            return null;
        }

        $known = [
            'googlebot' => 'Googlebot',
            'adsbot-google' => 'Googlebot',
            'bingbot' => 'Bingbot',
            'duckduckbot' => 'DuckDuckBot',
            'baiduspider' => 'Baiduspider',
            'yandexbot' => 'YandexBot',
            'applebot' => 'Applebot',
            'facebookexternalhit' => 'Facebook',
            'facebot' => 'Facebook',
            'twitterbot' => 'Twitterbot',
            'linkedinbot' => 'LinkedInBot',
            'slackbot' => 'Slackbot',
            'telegrambot' => 'TelegramBot',
            'whatsapp' => 'WhatsApp',
            'petalbot' => 'PetalBot',
            'ahrefsbot' => 'AhrefsBot',
            'semrushbot' => 'SemrushBot',
            'dotbot' => 'DotBot',
            'mj12bot' => 'MJ12bot',
            'bytespider' => 'Bytespider',
            'gptbot' => 'GPTBot',
            'chatgpt-user' => 'ChatGPT',
            'claudebot' => 'ClaudeBot',
            'amazonbot' => 'Amazonbot',
            'ccbot' => 'CCBot',
            'headlesschrome' => 'Headless Chrome',
            'python-requests' => 'python',
            'curl/' => 'curl',
            'wget/' => 'Wget',
        ];

        $haystack = strtolower($ua);
        foreach ($known as $needle => $name) {
            if (str_contains($haystack, $needle)) {
                return $name;
            }
        }

        if (preg_match('/\b(?:bot|crawler|spider|slurp)\b/i', $ua) === 1) {
            return 'Bot';
        }

        return null;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function browser(string $ua): array
    {
        $patterns = [
            'Edge' => '/Edg\/(\d+)/',
            'Opera' => '/OPR\/(\d+)/',
            'Samsung Internet' => '/SamsungBrowser\/(\d+)/',
            'Chrome' => '/Chrome\/(\d+)/',
            'Firefox' => '/Firefox\/(\d+)/',
            'Safari' => '/Version\/(\d+).{0,40}Safari/',
        ];

        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $ua, $match) === 1) {
                return [$name, $match[1]];
            }
        }

        return [null, null];
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function system(string $ua): array
    {
        if (preg_match('/Android (\d+(?:\.\d+)?)/', $ua, $match) === 1) {
            return ['Android', $match[1]];
        }

        if (preg_match('/(?:iPhone|iPad|iPod)/', $ua) === 1 && preg_match('/OS (\d+(?:[_\.]\d+)*)/', $ua, $match) === 1) {
            return ['iOS', str_replace('_', '.', $match[1])];
        }

        if (preg_match('/Windows NT (\d+\.\d+)/', $ua, $match) === 1) {
            $version = match ($match[1]) {
                '10.0' => '10/11',
                '6.3' => '8.1',
                '6.2' => '8',
                '6.1' => '7',
                default => $match[1],
            };

            return ['Windows', $version];
        }

        if (preg_match('/Mac OS X (\d+(?:[_\.]\d+)*)/', $ua, $match) === 1) {
            return ['macOS', str_replace('_', '.', $match[1])];
        }

        if (str_contains($ua, 'CrOS')) {
            return ['Chrome OS', null];
        }

        if (str_contains($ua, 'Linux')) {
            return ['Linux', null];
        }

        return [null, null];
    }
}
