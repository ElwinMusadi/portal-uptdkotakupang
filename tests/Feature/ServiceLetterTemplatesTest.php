<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;
use ZipArchive;

/**
 * The receipt example and the letter templates on the Layanan page (D-102).
 */
class ServiceLetterTemplatesTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * The templates as their versioned file names, without extension.
     *
     * @var list<string>
     */
    private const array TEMPLATES = ['surat-pernyataan-stnk-hilang-rusak-v1', 'surat-kuasa-v1', 'surat-pelepasan-hak-perusahaan-v1'];

    public function test_the_layanan_page_offers_the_receipt_example_and_every_template_after_the_services(): void
    {
        $html = $this->get('/layanan')->assertOk()->getContent();

        $this->assertSame(1, preg_match('#<section class="section section--flush-top" id="contoh-surat">(.*?)</section>#s', $html, $section));
        $this->assertLessThan(strpos($html, 'id="contoh-surat"'), strpos($html, 'data-layanan-daftar'));
        $this->assertLessThan(strpos($html, 'id="alur"'), strpos($html, 'id="contoh-surat"'));
        $this->assertStringContainsString('data-open-dialog="dlg-contoh-kuitansi"', $section[1]);
        foreach (self::TEMPLATES as $template) {
            $this->assertStringContainsString("href=\"assets/unduhan/{$template}.docx\"", $section[1]);
            $this->assertStringContainsString("href=\"assets/unduhan/{$template}.pdf\"", $section[1]);
        }
        $this->assertStringContainsString('<a class="btn btn--ghost btn--sm" href="#contoh-surat">', $html);
    }

    public function test_the_receipt_example_names_the_buyer_and_the_seller_and_marks_the_stamp_as_an_illustration(): void
    {
        $html = $this->get('/layanan')->assertOk()->getContent();

        $this->assertSame(1, preg_match('#<dialog class="dialog dialog--kuitansi" id="dlg-contoh-kuitansi" aria-labelledby="dlg-kuitansi-judul">(.*?)</dialog>#s', $html, $dialog));
        $this->assertSame(1, preg_match('#<dt>Telah diterima dari</dt>\s*<dd><span class="tulisan">Elwin Bessiesura</span>#', $dialog[1]));
        $this->assertSame(1, preg_match('#<p class="kuitansi__nama"><span class="tulisan">Helwin Edon</span>#', $dialog[1]));
        $this->assertStringContainsString('<span class="tulisan kuitansi__huruf">Dua Ratus Juta Rupiah</span>', $dialog[1]);
        $this->assertStringContainsString('aria-label="Ilustrasi meterai tempel Rp10.000, bukan meterai asli"', $dialog[1]);
        $this->assertStringContainsString('>CONTOH</text>', $dialog[1]);
        $this->assertStringContainsString('hanya ilustrasi, bukan meterai asli', $dialog[1]);
        $this->assertSame(7, substr_count($dialog[1], '<b class="penanda" aria-hidden="true">'));
        $this->assertSame(7, preg_match_all('#<li><b aria-hidden="true">\d</b>#', $dialog[1]));
    }

    public function test_main_js_links_the_same_templates_and_the_receipt_example_from_the_requirements(): void
    {
        $script = (string) file_get_contents(public_path('assets/js/main.js'));
        $page = (string) file_get_contents(resource_path('views/portal/layanan.blade.php'));

        preg_match_all('#berkas: "assets/unduhan/([a-z0-9-]+)"#', $script, $inScript);
        preg_match_all('#href="assets/unduhan/([a-z0-9-]+)\.docx"#', $page, $inPage);
        $this->assertSame(self::TEMPLATES, $inPage[1]);
        $this->assertEqualsCanonicalizing(self::TEMPLATES, $inScript[1]);
        $this->assertStringContainsString('data-open-dialog="dlg-contoh-kuitansi">Lihat contoh kuitansi</button>', $script);
        $this->assertStringContainsString('${lampiranBerkas(p.dokumen)}</td>', $script);
        $this->assertStringContainsString('${esc(catatan)}${lampiranCatatan(catatan)}</span>', $script);
        // Buttons added later, such as the ones in the service cards, open their dialog too
        $this->assertStringContainsString('e.target.closest("[data-open-dialog]")', $script);
    }

    public function test_every_template_is_a_word_file_and_a_pdf_without_the_authors_account_name(): void
    {
        foreach (self::TEMPLATES as $template) {
            // public/assets is cached for a year on the main domain (D-093): a changed file needs a new name
            $this->assertMatchesRegularExpression('/-v\d+$/', $template);

            $pdf = public_path("assets/unduhan/{$template}.pdf");
            $this->assertFileExists($pdf);
            $this->assertStringStartsWith('%PDF-', (string) file_get_contents($pdf, false, null, 0, 8));

            $zip = new ZipArchive;
            $this->assertTrue($zip->open(public_path("assets/unduhan/{$template}.docx")), $template);
            $document = (string) $zip->getFromName('word/document.xml');
            $core = (string) $zip->getFromName('docProps/core.xml');
            $zip->close();

            $this->assertStringContainsString('Meterai', $document, $template);
            $this->assertStringContainsString('<cp:lastModifiedBy>PINTU</cp:lastModifiedBy>', $core, $template);
            $this->assertStringContainsString('<dc:creator>PINTU UPTD Pendapatan Daerah Wilayah Kota Kupang</dc:creator>', $core, $template);
        }
    }
}
