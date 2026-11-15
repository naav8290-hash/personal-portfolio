<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class ExportStaticSite extends Command
{
    protected $signature = 'portfolio:export
        {--url= : Absolute site URL used for canonical and social meta tags}
        {--output=dist : Output folder, relative to the project root}';

    protected $description = 'Render the portfolio into a static site ready for Cloudflare Pages.';

    public function handle(Kernel $kernel): int
    {
        $url = rtrim((string) ($this->option('url') ?: config('portfolio.site_url')), '/');

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            $this->error("URL situs tidak valid: {$url}");

            return self::FAILURE;
        }

        $target = base_path((string) $this->option('output'));

        config([
            'app.url' => $url,
            'portfolio.static_export' => true,
        ]);

        \Illuminate\Support\Facades\URL::forceRootUrl($url);
        \Illuminate\Support\Facades\URL::forceScheme(parse_url($url, PHP_URL_SCHEME) ?: 'https');

        File::deleteDirectory($target);
        File::ensureDirectoryExists($target);

        $pages = [
            '/' => 'index.html',
            '/sitemap.xml' => 'sitemap.xml',
            '/robots.txt' => 'robots.txt',
        ];

        foreach ($pages as $path => $file) {
            $response = $this->render($kernel, $url.$path);

            if ($response->getStatusCode() >= 400) {
                $this->error("Gagal merender {$path} (HTTP {$response->getStatusCode()}).");

                return self::FAILURE;
            }

            File::put($target.'/'.$file, (string) $response->getContent());
            $this->line("  rendered  {$file}");
        }

        File::put($target.'/404.html', view('errors.404')->render());
        $this->line('  rendered  404.html');

        File::copyDirectory(public_path('assets'), $target.'/assets');

        if (is_file(public_path('favicon.ico'))) {
            File::copy(public_path('favicon.ico'), $target.'/favicon.ico');
        }

        foreach (['_headers', '_redirects'] as $file) {
            $source = base_path('deploy/'.$file);

            if (is_file($source)) {
                File::copy($source, $target.'/'.$file);
                $this->line("  copied    {$file}");
            }
        }

        $this->newLine();
        $this->info("Situs statis siap di {$target}");
        $this->line('Domain: '.$url);
        $this->line('Ukuran: '.$this->humanSize($target));

        return self::SUCCESS;
    }

    private function render(Kernel $kernel, string $url): Response
    {
        $request = Request::create($url, 'GET');
        $response = $kernel->handle($request);

        return $response instanceof Response ? $response : new Response((string) $response->getContent());
    }

    private function humanSize(string $directory): string
    {
        $bytes = collect(File::allFiles($directory))->sum(fn ($file) => $file->getSize());

        return number_format($bytes / 1048576, 2, ',', '.').' MB';
    }
}
