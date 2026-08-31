<?php

declare(strict_types=1);

class BotDetector
{
    private string $userAgent;
    private string $ip;

    public function __construct()
    {
        $this->userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $this->ip = $this->getClientIp();
    }

    public function detect(): array
    {
        $ua = strtolower($this->userAgent);

        /*
         * ---------------------------------------------------------
         * 1. Empty / obviously abnormal request
         * ---------------------------------------------------------
         */

        if ($this->userAgent === '') {
            return $this->result(
                'BOT',
                100,
                'missing_user_agent'
            );
        }

        /*
         * ---------------------------------------------------------
         * 2. Known search/ad/social crawlers
         * ---------------------------------------------------------
         */

        $crawler = $this->detectKnownCrawler($ua);

        if ($crawler !== null) {
            return $crawler;
        }

        /*
         * ---------------------------------------------------------
         * 3. Obvious bot keywords
         * ---------------------------------------------------------
         */

        $botPatterns = [
            'bot',
            'crawler',
            'spider',
            'slurp',
            'scraper',
            'curl',
            'wget',
            'python-requests',
            'python-urllib',
            'httpclient',
            'go-http-client',
            'java/',
            'libwww',
            'headless',
            'phantomjs',
            'selenium',
            'playwright',
            'puppeteer',
            'scrapy',
            'axios',
        ];

        foreach ($botPatterns as $pattern) {
            if (str_contains($ua, $pattern)) {
                return $this->result(
                    'BOT',
                    95,
                    'bot_user_agent'
                );
            }
        }

        /*
         * ---------------------------------------------------------
         * 4. Browser-header analysis
         * ---------------------------------------------------------
         */

        $score = 0;
        $reasons = [];

        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
        $secFetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';
        $secFetchMode = $_SERVER['HTTP_SEC_FETCH_MODE'] ?? '';
        $secFetchDest = $_SERVER['HTTP_SEC_FETCH_DEST'] ?? '';

        /*
         * Real browsers normally send Accept.
         */
        if ($accept === '') {
            $score += 15;
            $reasons[] = 'missing_accept';
        }

        /*
         * Real browsers commonly send language information.
         */
        if ($acceptLanguage === '') {
            $score += 10;
            $reasons[] = 'missing_accept_language';
        }

        /*
         * Modern browsers often send Sec-Fetch headers.
         * Do NOT treat their absence as proof of a bot.
         */
        if (
            $secFetchSite === '' &&
            $secFetchMode === '' &&
            $secFetchDest === ''
        ) {
            $score += 5;
            $reasons[] = 'missing_sec_fetch_headers';
        }

        /*
         * ---------------------------------------------------------
         * 5. Headless/browser automation indicators
         * ---------------------------------------------------------
         */

        if (
            str_contains($ua, 'headlesschrome') ||
            str_contains($ua, 'phantomjs') ||
            str_contains($ua, 'selenium')
        ) {
            $score += 80;
            $reasons[] = 'automation_browser';
        }

        /*
         * ---------------------------------------------------------
         * 6. Decide preliminary classification
         * ---------------------------------------------------------
         */

        if ($score >= 70) {
            return $this->result(
                'BOT',
                min($score, 100),
                implode(',', $reasons)
            );
        }

        if ($score >= 25) {
            return $this->result(
                'SUSPICIOUS',
                $score,
                implode(',', $reasons)
            );
        }

        /*
         * At this stage we only know that the request
         * looks reasonably browser-like.
         *
         * We do NOT claim that it is definitely human.
         */
        return $this->result(
            'REAL_BROWSER_UNVERIFIED',
            max(0, 100 - $score),
            empty($reasons)
                ? 'normal_browser_request'
                : implode(',', $reasons)
        );
    }

    private function detectKnownCrawler(string $ua): ?array
    {
        /*
         * Google
         */
        if (
            str_contains($ua, 'googlebot') ||
            str_contains($ua, 'google-inspectiontool')
        ) {
            return $this->result(
                'SEARCH_CRAWLER',
                100,
                'google_crawler'
            );
        }

        /*
         * Google Ads
         */
        if (
            str_contains($ua, 'adsbot-google') ||
            str_contains($ua, 'mediapartners-google')
        ) {
            return $this->result(
                'AD_CRAWLER',
                100,
                'google_ads_crawler'
            );
        }

        /*
         * Bing
         */
        if (
            str_contains($ua, 'bingbot') ||
            str_contains($ua, 'adidxbot')
        ) {
            return $this->result(
                'SEARCH_CRAWLER',
                100,
                'bing_crawler'
            );
        }

        /*
         * Facebook / Meta
         */
        if (
            str_contains($ua, 'facebookexternalhit') ||
            str_contains($ua, 'facebot')
        ) {
            return $this->result(
                'SOCIAL_CRAWLER',
                100,
                'meta_crawler'
            );
        }

        /*
         * Twitter/X
         */
        if (str_contains($ua, 'twitterbot')) {
            return $this->result(
                'SOCIAL_CRAWLER',
                100,
                'twitter_crawler'
            );
        }

        /*
         * LinkedIn
         */
        if (str_contains($ua, 'linkedinbot')) {
            return $this->result(
                'SOCIAL_CRAWLER',
                100,
                'linkedin_crawler'
            );
        }

        return null;
    }

    private function result(
        string $type,
        int $confidence,
        string $reason
    ): array {
        return [
            'type' => $type,
            'confidence' => $confidence,
            'reason' => $reason,
            'ip' => $this->ip,
            'user_agent' => $this->userAgent,
            'timestamp' => time(),
        ];
    }

    private function getClientIp(): string
    {
        /*
         * IMPORTANT:
         *
         * Do not blindly trust X-Forwarded-For unless
         * your server/proxy is configured to trust it.
         */

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}