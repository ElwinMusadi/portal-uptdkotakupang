"""Template surat persyaratan layanan (D-102) sebagai .docx dan .pdf, dibuat lewat Microsoft Word.

Pemakaian (Windows dengan Microsoft Word dan pywin32):
    py scripts/buat-template-surat.py <folder keluaran>

Hasilnya surat-pernyataan-stnk-hilang-rusak-v1, surat-kuasa-v1, dan surat-pelepasan-hak-perusahaan-v1
(.docx dan .pdf), lalu disalin ke public/assets/unduhan. Domain utama menyimpan public/assets setahun
(D-093), jadi isi yang berubah perlu nama baru: naikkan -v1 menjadi -v2 di sini, di
resources/views/portal/layanan.blade.php, dan di TEMPLATE_SURAT pada public/assets/js/main.js.
Nama akun Office di "terakhir diubah oleh" berkas Word diganti PINTU (bersihkan()).
"""
import os
import sys

import win32com.client as win32

KELUAR = os.path.abspath(sys.argv[1])
CM = 28.3465
LEBAR = 16.5  # lebar teks A4 dengan margin kiri 2,5 cm dan kanan 2 cm
KOTAK = "\u25a1"  # kotak centang kosong, ada di Arial

# Konstanta Word
RATA_KIRI, RATA_TENGAH, RATA_KANAN, RATA_PENUH = 0, 1, 2, 3
TAB_KIRI, TAB_KANAN, TITIK = 0, 2, 1
GARIS_PUTUS = 7  # wdLineStyleDashSmallGap
SISI = (-1, -2, -3, -4)  # atas, kiri, bawah, kanan


class Surat:
    def __init__(self, word, judul_berkas):
        self.word = word
        self.doc = word.Documents.Add()
        self.pertama = True
        d = self.doc
        ps = d.PageSetup
        ps.PaperSize = 7  # A4
        ps.TopMargin, ps.BottomMargin = 1.8 * CM, 1.6 * CM
        ps.LeftMargin, ps.RightMargin = 2.5 * CM, 2.0 * CM
        normal = d.Styles(-1)
        normal.Font.Name = "Arial"
        normal.Font.Size = 11
        normal.ParagraphFormat.SpaceBefore = 0
        normal.ParagraphFormat.SpaceAfter = 0
        normal.ParagraphFormat.LineSpacingRule = 5  # kelipatan
        normal.ParagraphFormat.LineSpacing = 12 * 1.08
        d.BuiltInDocumentProperties("Title").Value = judul_berkas
        d.BuiltInDocumentProperties("Subject").Value = "Template persyaratan layanan SAMSAT Kota Kupang"
        d.BuiltInDocumentProperties("Author").Value = "PINTU UPTD Pendapatan Daerah Wilayah Kota Kupang"
        d.BuiltInDocumentProperties("Company").Value = ""

    def paragraf(self, teks="", tebal=False, ukuran=11, rata=RATA_KIRI, sebelum=0, sesudah=0, tab=(), kiri=0.0,
                 gantung=0.0, miring=False, garis_bawah=False, tebal_sebagian=(), tetap_bersama=False, abu=False):
        d = self.doc
        if not self.pertama:
            d.Content.InsertParagraphAfter()
        self.pertama = False
        p = d.Paragraphs(d.Paragraphs.Count)
        mulai = p.Range.Start
        p.Range.InsertBefore(teks)
        p = d.Paragraphs(d.Paragraphs.Count)
        for sisi in SISI:
            p.Borders(sisi).LineStyle = 0
        r = p.Range
        r.Font.Bold = tebal
        r.Font.Italic = miring
        r.Font.Size = ukuran
        r.Font.Underline = 1 if garis_bawah else 0
        r.Font.Color = 0x555555 if abu else 0
        f = p.Format
        f.Alignment = rata
        f.SpaceBefore = sebelum
        f.SpaceAfter = sesudah
        f.LeftIndent = kiri * CM
        f.FirstLineIndent = -gantung * CM
        f.KeepWithNext = tetap_bersama
        p.TabStops.ClearAll()
        for posisi, jenis, pengisi in tab:
            p.TabStops.Add(posisi * CM, jenis, pengisi)
        for bagian in tebal_sebagian:
            i = teks.find(bagian)
            if i >= 0:
                d.Range(mulai + i, mulai + i + len(bagian)).Font.Bold = True
        return p

    def isian(self, label, baris=1, kolom=4.6, kiri=0.0):
        """Label, titik dua, lalu garis titik sampai tepi kanan; baris lanjutan sejajar."""
        tab = ((kolom, TAB_KIRI, 0), (LEBAR, TAB_KANAN, TITIK))
        self.paragraf(f"{label}\t: \t", tab=tab, kiri=kiri, sebelum=2)
        for _ in range(baris - 1):
            self.paragraf("\t  \t", tab=tab, kiri=kiri, sebelum=2)

    def garis(self, awalan="", sebelum=3, kiri=0.0):
        self.paragraf(f"{awalan}\t", tab=((LEBAR, TAB_KANAN, TITIK),), kiri=kiri, sebelum=sebelum)

    def butir(self, nomor, teks):
        self.paragraf(f"{nomor}\t{teks}", rata=RATA_PENUH, kiri=0.7, gantung=0.7, tab=((0.7, TAB_KIRI, 0),), sebelum=2)

    def tanggal(self):
        self.paragraf("Kupang, \t 20\t", rata=RATA_KIRI, sebelum=10, kiri=9.0,
                      tab=((14.7, TAB_KANAN, TITIK), (LEBAR, TAB_KANAN, TITIK)), tetap_bersama=True)

    def tanda_tangan(self, kolom):
        """Tabel dua kolom tanpa garis. Setiap kolom: (judul, bermeterai, nama, catatan) atau None."""
        d = self.doc
        self.paragraf("", tetap_bersama=True)
        r = d.Paragraphs(d.Paragraphs.Count).Range
        tabel = d.Tables.Add(r, 1, 2)
        tabel.Borders.Enable = False
        tabel.Rows.AllowBreakAcrossPages = False
        for i, isi in enumerate(kolom, start=1):
            sel = tabel.Cell(1, i)
            sel.Width = LEBAR / 2 * CM
            if isi is None:
                continue
            judul, bermeterai, nama, catatan = isi
            tengah = ["[[METERAI]]"] if bermeterai else ["", ""]
            sel.Range.Text = "\r".join([judul, *tengah, nama, *catatan])
            pars = sel.Range.Paragraphs
            for j in range(1, pars.Count + 1):
                pp = pars(j)
                pp.Format.Alignment = RATA_TENGAH
                pp.Format.SpaceBefore = 0
                pp.Format.SpaceAfter = 0
                pp.Range.Font.Size = 11
                pp.Range.Font.Italic = False
                pp.Range.Font.Color = 0
            k = 1 + len(tengah) + 1  # paragraf nama
            pars(k).Format.SpaceBefore = 6 if bermeterai else 35
            for j in range(k + 1, pars.Count + 1):
                pars(j).Format.SpaceBefore = 2
                pars(j).Range.Font.Size = 9
                pars(j).Range.Font.Italic = True
                pars(j).Range.Font.Color = 0x555555
            if bermeterai:
                tempat = pars(2).Range
                tempat.ParagraphFormat.SpaceBefore = 6
                kecil = d.Tables.Add(tempat, 1, 1)
                kecil.Rows.Alignment = 1  # tengah
                kecil.Columns(1).Width = 3.0 * CM
                kecil.Rows(1).HeightRule = 2  # tepat
                kecil.Rows(1).Height = 1.9 * CM
                kotak = kecil.Cell(1, 1)
                kotak.VerticalAlignment = 1  # tengah
                kotak.Range.Text = "Meterai\vRp10.000"
                kotak.Range.ParagraphFormat.Alignment = RATA_TENGAH
                kotak.Range.ParagraphFormat.SpaceBefore = 0
                kotak.Range.Font.Size = 8.5
                kotak.Range.Font.Italic = False
                kotak.Range.Font.Color = 0x777777
                for sisi in SISI:
                    garis = kecil.Borders(sisi)
                    garis.LineStyle = GARIS_PUTUS
                    garis.LineWidth = 4  # 0,5 pt
                    garis.Color = 0x888888
        # Paragraf sesudah tabel
        self.pertama = False

    def simpan(self, nama):
        d = self.doc
        docx = os.path.join(KELUAR, f"{nama}.docx")
        pdf = os.path.join(KELUAR, f"{nama}.pdf")
        d.SaveAs2(docx, 16)
        # Keluaran, format PDF, tidak dibuka, cetak, seluruh dokumen, dari, sampai, isi, properti dokumen,
        # IRM, tanpa penanda, tag struktur (aksesibel), huruf tak tersedia jadi gambar, bukan PDF/A
        d.ExportAsFixedFormat(pdf, 17, False, 0, 0, 1, 1, 0, True, True, 0, True, True, False)
        d.Close(0)
        bersihkan(docx)


def bersihkan(docx):
    """Ganti lastModifiedBy (nama akun Office komputer ini) dan buang rsid yang tak perlu."""
    import re
    import shutil
    import zipfile
    sementara = docx + ".tmp"
    with zipfile.ZipFile(docx) as masuk, zipfile.ZipFile(sementara, "w", zipfile.ZIP_DEFLATED) as keluar:
        for item in masuk.infolist():
            isi = masuk.read(item.filename)
            if item.filename == "docProps/core.xml":
                isi = re.sub(rb"<cp:lastModifiedBy>[^<]*</cp:lastModifiedBy>", b"<cp:lastModifiedBy>PINTU</cp:lastModifiedBy>", isi)
            keluar.writestr(item, isi)
    shutil.move(sementara, docx)


def pernyataan(word):
    s = Surat(word, "Surat Pernyataan STNK Hilang atau Rusak")
    s.paragraf("SURAT PERNYATAAN", tebal=True, ukuran=14, rata=RATA_TENGAH, garis_bawah=True)
    s.paragraf("STNK HILANG / RUSAK", tebal=True, ukuran=12, rata=RATA_TENGAH, sebelum=2, sesudah=14)
    s.paragraf("Saya yang bertanda tangan di bawah ini:")
    for label, baris in [("Nama", 1), ("NIK", 1), ("Tempat, tanggal lahir", 1), ("Pekerjaan", 1), ("Alamat", 2), ("Nomor HP", 1)]:
        s.isian(label, baris)
    s.paragraf("dengan ini menyatakan dengan sebenarnya bahwa Surat Tanda Nomor Kendaraan (STNK) kendaraan bermotor dengan keterangan:",
               rata=RATA_PENUH, sebelum=10)
    for label in ["Nomor polisi", "Merek / tipe", "Jenis / model", "Tahun pembuatan", "Warna", "Nomor rangka", "Nomor mesin", "Atas nama"]:
        s.isian(label)
    s.paragraf(f"telah   {KOTAK} hilang   {KOTAK} rusak *)   pada tanggal \t di \t", sebelum=10,
               tab=((10.2, TAB_KANAN, TITIK), (LEBAR, TAB_KANAN, TITIK)))
    s.garis("dengan kejadian singkat: ", sebelum=4)
    s.garis("", sebelum=4)
    s.paragraf("Bersama ini saya menyatakan bahwa:", sebelum=10)
    s.butir("1.", "STNK tersebut tidak sedang dijaminkan, disita, atau tersangkut perkara apa pun;")
    s.butir("2.", "kendaraan tersebut benar milik saya atau berada dalam penguasaan saya secara sah;")
    s.butir("3.", "apabila STNK yang hilang ditemukan kembali, saya akan menyerahkannya kepada Kantor Bersama SAMSAT;")
    s.butir("4.", "apabila di kemudian hari pernyataan ini tidak benar, saya bersedia bertanggung jawab sesuai ketentuan hukum yang berlaku dan tidak melibatkan petugas SAMSAT.")
    s.paragraf("Demikian surat pernyataan ini saya buat dengan sebenarnya, dalam keadaan sadar dan tanpa paksaan dari pihak mana pun, "
               "untuk dipergunakan sebagai persyaratan penerbitan STNK pengganti (duplikat) di UPTD Pendapatan Daerah Wilayah Kota Kupang.",
               rata=RATA_PENUH, sebelum=10)
    s.tanggal()
    s.tanda_tangan([None, ("Yang membuat pernyataan,", True, "(" + "." * 44 + ")", ["nama jelas"])])
    s.paragraf("*) Centang salah satu.", ukuran=9, miring=True, abu=True, sebelum=10)
    s.simpan("surat-pernyataan-stnk-hilang-rusak-v1")


def kuasa(word):
    s = Surat(word, "Surat Kuasa")
    s.paragraf("SURAT KUASA", tebal=True, ukuran=14, rata=RATA_TENGAH, garis_bawah=True, sesudah=14)
    s.paragraf("Yang bertanda tangan di bawah ini:")
    for label, baris in [("Nama", 1), ("NIK", 1), ("Alamat", 2), ("Nomor HP", 1)]:
        s.isian(label, baris)
    s.paragraf("selanjutnya disebut PEMBERI KUASA, dengan ini memberi kuasa kepada:", tebal_sebagian=("PEMBERI KUASA",), sebelum=8)
    for label, baris in [("Nama", 1), ("NIK", 1), ("Alamat", 2), ("Nomor HP", 1)]:
        s.isian(label, baris)
    s.paragraf("selanjutnya disebut PENERIMA KUASA.", tebal_sebagian=("PENERIMA KUASA",), sebelum=8)
    s.paragraf("Untuk dan atas nama Pemberi Kuasa mengurus *):", sebelum=10)
    pilihan = ((0.7, TAB_KIRI, 0), (8.6, TAB_KIRI, 0))
    s.paragraf(f"\t{KOTAK}  Pajak tahunan / pengesahan STNK\t{KOTAK}  Duplikat STNK hilang / rusak", tab=pilihan, sebelum=3)
    s.paragraf(f"\t{KOTAK}  Perpanjangan STNK 5 tahun\t{KOTAK}  Mutasi keluar", tab=pilihan, sebelum=3)
    s.paragraf(f"\t{KOTAK}  Balik nama (BBNKB II)\t{KOTAK}  Lainnya: \t", tab=pilihan + ((LEBAR, TAB_KANAN, TITIK),), sebelum=3)
    s.paragraf("di UPTD Pendapatan Daerah Wilayah Kota Kupang (Kantor Bersama SAMSAT Kota Kupang) atas kendaraan bermotor:",
               rata=RATA_PENUH, sebelum=8)
    for label in ["Nomor polisi", "Merek / tipe", "Tahun pembuatan", "Warna", "Nomor rangka", "Nomor mesin", "Atas nama (STNK)"]:
        s.isian(label)
    s.paragraf("Untuk keperluan tersebut, Penerima Kuasa berhak menyerahkan dan menandatangani berkas, membayar pajak dan biaya yang sah, "
               "serta menerima STNK, notis pajak, dan dokumen lain yang berkaitan dengan pengurusan di atas.", rata=RATA_PENUH, sebelum=10)
    s.paragraf("Demikian surat kuasa ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.", rata=RATA_PENUH, sebelum=6)
    s.tanggal()
    titik = "(" + "." * 44 + ")"
    s.tanda_tangan([("Penerima Kuasa,", False, titik, ["nama jelas"]), ("Pemberi Kuasa,", True, titik, ["nama jelas"])])
    s.paragraf("*) Centang yang sesuai. Lampirkan fotokopi KTP pemberi dan penerima kuasa.", ukuran=9, miring=True, abu=True, sebelum=10)
    s.simpan("surat-kuasa-v1")


def pelepasan(word):
    s = Surat(word, "Surat Pelepasan Hak Kendaraan dari Perusahaan")
    kop = s.paragraf("KOP SURAT PERUSAHAAN\vnama perusahaan, alamat, dan nomor telepon", rata=RATA_TENGAH, ukuran=9, abu=True, sesudah=10)
    for sisi in SISI:
        b = kop.Borders(sisi)
        b.LineStyle = GARIS_PUTUS
        b.LineWidth = 4
        b.Color = 0x888888
    kop.Borders.DistanceFromTop = 5
    kop.Borders.DistanceFromBottom = 5
    s.paragraf("SURAT PELEPASAN HAK", tebal=True, ukuran=14, rata=RATA_TENGAH, garis_bawah=True)
    s.paragraf("Nomor: \t", rata=RATA_KIRI, kiri=5.2, tab=((11.3, TAB_KANAN, TITIK),), sebelum=2, sesudah=8)
    s.paragraf("Yang bertanda tangan di bawah ini:")
    for label in ["Nama", "Jabatan"]:
        s.isian(label)
    s.paragraf("bertindak untuk dan atas nama:", sebelum=6)
    for label, baris in [("Nama perusahaan", 1), ("Alamat", 1)]:
        s.isian(label, baris)
    s.paragraf("selanjutnya disebut PIHAK PERTAMA, dengan ini melepaskan hak kepemilikan atas kendaraan bermotor:",
               tebal_sebagian=("PIHAK PERTAMA",), rata=RATA_PENUH, sebelum=6)
    for label in ["Nomor polisi", "Merek / tipe", "Tahun pembuatan", "Warna", "Nomor rangka", "Nomor mesin", "Nomor BPKB", "Atas nama (BPKB)"]:
        s.isian(label)
    s.paragraf("kepada:", sebelum=6)
    for label, baris in [("Nama", 1), ("NIK", 1), ("Alamat", 1)]:
        s.isian(label, baris)
    s.paragraf("selanjutnya disebut PIHAK KEDUA,", tebal_sebagian=("PIHAK KEDUA",), sebelum=6)
    s.paragraf(f"karena   {KOTAK} jual beli   {KOTAK} hibah   {KOTAK} lainnya *)   pada tanggal \t", sebelum=3,
               tab=((LEBAR, TAB_KANAN, TITIK),))
    s.paragraf("Sejak tanggal tersebut, kendaraan beserta hak dan kewajiban yang melekat padanya, termasuk pajak kendaraan, menjadi "
               "tanggung jawab Pihak Kedua. Pihak Pertama menjamin kendaraan tersebut tidak sedang dijaminkan, disita, atau tersangkut "
               "perkara apa pun.", rata=RATA_PENUH, sebelum=8)
    s.paragraf("Surat pelepasan hak ini dibuat untuk dipergunakan sebagai persyaratan balik nama (BBNKB II) di UPTD Pendapatan Daerah "
               "Wilayah Kota Kupang.", rata=RATA_PENUH, sebelum=6)
    s.tanggal()
    titik = "(" + "." * 44 + ")"
    s.tanda_tangan([("Pihak Kedua,", False, titik, ["nama jelas"]),
                    ("Pihak Pertama,", True, titik, ["nama jelas dan jabatan,", "tanda tangan dan cap basah perusahaan"])])
    s.paragraf("*) Centang yang sesuai.", ukuran=9, miring=True, abu=True, sebelum=10)
    s.simpan("surat-pelepasan-hak-perusahaan-v1")


def main():
    os.makedirs(KELUAR, exist_ok=True)
    word = win32.DispatchEx("Word.Application")
    word.Visible = False
    word.DisplayAlerts = 0
    try:
        pernyataan(word)
        kuasa(word)
        pelepasan(word)
    finally:
        for d in list(word.Documents):
            d.Close(0)
        word.Quit()
    print("selesai")


main()
