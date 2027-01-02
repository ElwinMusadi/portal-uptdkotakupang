<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/**
 * The final PINTU logo (B1 Ruang) and the developer's credit (D-104).
 */
class BrandAssetsTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * The tab icons of a portal page in the order browsers read them: the SVG,
     * which turns white in a dark browser, last, because the last of equally
     * fitting icons wins.
     *
     * @var list<string>
     */
    private const array TAB_ICONS = ['favicon-16.png', 'favicon-32.png', 'ikon-192.png', 'favicon.svg'];

    #[DataProviderExternal(PortalPagesTest::class, 'pages')]
    public function test_gives_every_portal_page_the_icons_of_the_final_logo(string $uri, string $view): void
    {
        $this->assertPortalIcons($this->get($uri)->assertOk()->getContent());
    }

    public function test_gives_the_404_page_the_icons_the_logo_and_the_credit_from_the_site_root(): void
    {
        $html = $this->get('/tidak/ada')->assertNotFound()->getContent();

        $this->assertPortalIcons($html);
        $this->assertStringContainsString('<img class="nav__logo" src="/assets/img/pintu-b1/ringkas-putih.svg"', $html);
        $this->assertStringContainsString('<img class="footer__dev-logo" src="/assets/img/elwinlabs/wordmark-latar-terang.svg"', $html);
    }

    #[DataProviderExternal(PortalPagesTest::class, 'pagesWithHeader')]
    public function test_shows_the_compact_logo_in_the_header_and_the_footer_of_every_page(string $uri, string $view): void
    {
        $html = $this->get($uri)->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<a class="nav__brand" href="\/?index\.html" aria-label="PINTU, beranda">\s*<img class="nav__logo" src="\/?assets\/img\/pintu-b1\/ringkas-putih\.svg" alt="" width="388" height="100">\s*<\/a>/', $html);
        $this->assertMatchesRegularExpression('/<img class="footer__logo" src="\/?assets\/img\/pintu-b1\/ringkas-utama\.svg" alt="PINTU, Portal Informasi dan Pelayanan UPTD Pendapatan Daerah Wilayah Kota Kupang" width="388" height="100">/', $html);
    }

    #[DataProviderExternal(PortalPagesTest::class, 'pagesWithHeader')]
    public function test_credits_the_developer_once_below_the_footer_links_with_a_link_to_its_site(string $uri, string $view): void
    {
        $footer = str($this->get($uri)->assertOk()->getContent())->between('<footer class="footer">', '</footer>')->value();
        $credit = str($footer)->after('<div class="footer__bottom">')->after('</div>')->value();

        $this->assertMatchesRegularExpression('/<p class="footer__dev" lang="en">Development by <a href="https:\/\/elwinlabs\.dev" target="_blank" rel="noopener"><img class="footer__dev-logo" src="\/?assets\/img\/elwinlabs\/wordmark-latar-terang\.svg" alt="ELWINLABS" width="95" height="10"><\/a><\/p>/', $credit);
        $this->assertSame(1, substr_count($footer, 'elwinlabs.dev'));
    }

    /**
     * Every image a view, script, stylesheet or the manifest names exists, so
     * none still points to a logo that was replaced.
     */
    public function test_names_only_images_that_exist(): void
    {
        $files = [
            ...File::allFiles(resource_path('views')),
            ...File::allFiles(resource_path('js')),
            ...File::allFiles(app_path('Actions')),
            ...File::files(public_path('assets/css')),
            ...File::files(public_path('assets/js')),
            new \SplFileInfo(public_path('absen.webmanifest')),
        ];
        $missing = [];
        $found = 0;

        foreach ($files as $file) {
            preg_match_all('/assets\/img\/[\w.\/-]+\.(?:svg|png|webp|jpe?g|ico)/', File::get($file->getPathname()), $matches);
            $found += count($matches[0]);

            foreach ($matches[0] as $image) {
                if (! is_file(public_path($image))) {
                    $missing[] = $file->getFilename().': '.$image;
                }
            }
        }

        $this->assertSame([], $missing);
        $this->assertGreaterThan(100, $found);
    }

    /**
     * The guidelines give the compact logo (388:100) at least 112 px on a screen.
     */
    #[TestWith(['.nav__logo'])]
    #[TestWith(['.footer__logo'])]
    #[TestWith(['.auth__logo'])]
    public function test_keeps_the_compact_logo_wider_than_its_minimum(string $selector): void
    {
        $css = File::get(public_path('assets/css/components.css')).File::get(public_path('assets/css/pages.css'));

        $this->assertSame(1, preg_match('/^'.preg_quote($selector, '/').' \{[^}]*\bheight: (\d+)px/m', $css, $height));
        $this->assertGreaterThanOrEqual(112, (int) $height[1] * 3.88);
    }

    #[TestWith(['favicon-16.png', 16])]
    #[TestWith(['favicon-32.png', 32])]
    #[TestWith(['apple-touch-icon.png', 180])]
    #[TestWith(['ikon-192.png', 192])]
    #[TestWith(['ikon-512.png', 512])]
    public function test_draws_each_icon_at_the_size_it_is_declared_with(string $file, int $size): void
    {
        $this->assertSame([$size, $size], array_slice(getimagesize(public_path("assets/img/pintu-b1/{$file}")), 0, 2));
    }

    /**
     * Browsers and search engines ask for /favicon.ico on their own; until
     * D-104 the file was empty.
     */
    public function test_serves_a_favicon_with_the_four_small_sizes(): void
    {
        $icon = File::get(public_path('favicon.ico'));
        ['type' => $type, 'count' => $count] = unpack('vreserved/vtype/vcount', $icon);
        $sizes = array_map(fn (int $i): int => ord($icon[6 + 16 * $i]), range(0, $count - 1));

        $this->assertSame(1, $type);
        $this->assertSame([16, 24, 32, 48], $sizes);
    }

    public function test_installs_the_attendance_app_with_the_icons_of_the_final_logo(): void
    {
        $manifest = File::json(public_path('absen.webmanifest'));

        $this->assertSame([
            ['src' => '/assets/img/pintu-b1/ikon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
            ['src' => '/assets/img/pintu-b1/ikon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
            ['src' => '/assets/img/pintu-b1/ikon-aplikasi.svg', 'sizes' => 'any', 'type' => 'image/svg+xml'],
        ], $manifest['icons']);
    }

    public function test_documents_the_final_logo_in_the_design_system(): void
    {
        $html = $this->get('/design-system')->assertOk()->getContent();

        foreach (['lengkap-utama', 'ringkas-utama', 'ringkas-putih', 'ringkas-hitam', 'vertikal-utama', 'simbol-utama', 'simbol-putih', 'wordmark-utama'] as $file) {
            $this->assertStringContainsString("{$file}.svg", $html);
            $this->assertFileExists(public_path("assets/img/pintu-b1/{$file}.svg"));
        }

        $this->assertStringContainsString('#2561F5', $html);
        $this->assertStringContainsString('#131D30', $html);
        $this->assertStringNotContainsString('Logo cadangan', $html);
    }

    private function assertPortalIcons(string $html): void
    {
        preg_match_all('/<link rel="icon" href="\/?assets\/img\/pintu-b1\/([\w.-]+)"/', $html, $icons);

        $this->assertSame(self::TAB_ICONS, $icons[1]);
        $this->assertSame(count(self::TAB_ICONS), preg_match_all('/<link\s+rel="icon"/', $html));
        $this->assertSame(1, preg_match_all('/<link rel="apple-touch-icon" href="\/?assets\/img\/pintu-b1\/apple-touch-icon\.png"/', $html));
    }
}
