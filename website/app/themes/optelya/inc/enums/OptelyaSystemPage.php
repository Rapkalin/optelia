<?php

/**
 * Pages shown while WordPress cannot answer: the 500 (template G9) and the
 * maintenance page (G10). The theme writes a fixed copy of each while the
 * site works (inc/system-pages.php); the drop-ins website/app/php-error.php,
 * db-error.php and maintenance.php serve it. They load this file alone:
 * no WordPress function here. PURE, hence tests/Unit/SystemPageTest.php.
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaSystemPage: string
{
    case ServerError = '500';
    case Maintenance = 'maintenance';

    /**
     * Under uploads/: kept across deployments (shared/ on the servers) and
     * served by Apache as is (ErrorDocument in website/.htaccess).
     */
    public const string FOLDER = 'uploads/optelya';

    public function path(string $contentDir): string
    {
        return $contentDir . '/' . self::FOLDER . '/' . $this->value . '.html';
    }

    public function status(): int
    {
        return match ($this) {
            self::ServerError => 500,
            self::Maintenance => 503,
        };
    }

    /** Seconds before a browser or a search engine comes back (WordPress waits 10 min on a maintenance). */
    public function retryAfter(): int
    {
        return match ($this) {
            self::ServerError => 300,
            self::Maintenance => 600,
        };
    }

    /**
     * Shown when the copy is missing (never written, uploads lost). WordPress
     * is not loaded: the text cannot go through __().
     */
    public function fallback(): string
    {
        [$title, $text] = match ($this) {
            self::ServerError => ['Le site rencontre un problème.', 'Réessayez dans quelques minutes.'],
            self::Maintenance => ['Le site est en maintenance.', 'Nous revenons dans quelques minutes. Merci de votre patience.'],
        };

        return '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<meta name="robots" content="noindex"><title>' . $title . '</title></head>'
            . '<body style="margin:0;padding:48px 24px;font-family:system-ui,sans-serif;background:#0F1D2B;color:#FFFFFF">'
            . '<main><h1>' . $title . '</h1><p>' . $text . '</p></main></body></html>';
    }

    public function serve(string $contentDir): void
    {
        if (! headers_sent()) {
            http_response_code($this->status());
            header('Content-Type: text/html; charset=utf-8');
            header('Cache-Control: no-store');
            header('Retry-After: ' . $this->retryAfter());
        }

        $copy = $this->path($contentDir);

        if (is_readable($copy)) {
            readfile($copy);

            return;
        }

        echo $this->fallback();
    }
}
