<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Evaluation;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Post;
use App\Models\Question;
use App\Models\User;
use App\Models\Visual;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportExcel extends Command
{
    protected $signature = 'import:excel {file? : Path ke file Excel}';
    protected $description = 'Import semua data dari file Excel Backend.xlsx';

    public function handle()
    {
        $file = $this->argument('file') ?? storage_path('app/Backend.xlsx');

        if (!file_exists($file)) {
            $this->error("File not found: $file");
            return 1;
        }

        $this->info("Loading file: $file");
        $spreadsheet = IOFactory::load($file);

        $this->importLogin($spreadsheet);
        $this->importUsers($spreadsheet);
        $this->importIdCard($spreadsheet);
        $this->importBankSoal($spreadsheet);
        $this->importBerita($spreadsheet);
        $this->importVisual($spreadsheet);
        $this->importEvaluasi($spreadsheet);
        $this->importGaleri($spreadsheet);
        $this->importFormulir($spreadsheet);
        $this->importSertifikat($spreadsheet);
        $this->importJawaban($spreadsheet);
        $this->importTtdDigital($spreadsheet);
        $this->importArsipDatabase($spreadsheet);

        $this->newLine();
        $this->info('Semua data berhasil diimport!');
        return 0;
    }

    protected function getSheetData($spreadsheet, $sheetName)
    {
        if (!$spreadsheet->sheetNameExists($sheetName)) {
            $this->warn("Sheet '$sheetName' tidak ditemukan, dilewati.");
            return null;
        }
        $sheet = $spreadsheet->getSheetByName($sheetName);
        $headers = $sheet->rangeToArray('A1:' . $sheet->getHighestColumn() . '1')[0];
        $rows = [];
        for ($r = 2; $r <= $sheet->getHighestRow(); $r++) {
            $row = [];
            $hasData = false;
            foreach ($headers as $col => $header) {
                if (empty(trim((string)$header))) continue;
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
                $val = $sheet->getCell($colLetter . $r)->getValue();
                $normalized = $this->normalizeHeader($header);
                $row[$normalized] = $val;
                if ($val !== null && $val !== '') {
                    $hasData = true;
                }
            }
            if ($hasData) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    protected function normalizeHeader($header)
    {
        $header = trim((string) $header);
        $header = preg_replace('/[^a-zA-Z0-9_ \/]/', '', $header);
        $header = str_replace(' ', '_', $header);
        $header = str_replace('/', '_', $header);
        $header = strtolower($header);
        return trim($header, '_');
    }

    protected function importLogin($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Login ---');
        $rows = $this->getSheetData($spreadsheet, 'login');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $email = $row['email'] ?? '';
            $username = $row['username'] ?? '';
            $password = $row['password'] ?? '';
            $nama = $row['nama'] ?? '';
            if (empty($email) && empty($username)) continue;

            $identifier = $email ?: "$username@pagarnusa.local";

            User::updateOrCreate(
                ['email' => $identifier],
                [
                    'name' => $nama ?: $username,
                    'password' => bcrypt($password ?: 'pagarnusa123'),
                    'role' => $username === 'admin' ? 'admin' : 'member',
                ]
            );
            $count++;
        }
        $this->info("Import $count data login");
    }

    protected function importUsers($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Users ---');
        $rows = $this->getSheetData($spreadsheet, 'users');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $username = $row['username'] ?? '';
            $nama = $row['nama'] ?? '';
            if (empty($username) || empty($nama)) continue;

            $email = (str_contains($username, '@') ? $username : "$username@pagarnusa.local");

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => bcrypt($row['password'] ?? 'pagarnusa123'),
                    'role' => 'member',
                ]
            );
            $count++;
        }
        $this->info("Import $count data users");
    }

    protected function importIdCard($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import ID Card ---');
        $rows = $this->getSheetData($spreadsheet, 'Id Card');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $nama = $row['nama'] ?? '';
            $email = $row['email'] ?? '';
            if (empty($nama)) continue;

            $ttl = $row['ttl'] ?? $row['tempat_tanggal_lahir'] ?? '';
            $parts = explode(',', $ttl);
            $birthPlace = trim($parts[0] ?? '');
            $birthDate = isset($parts[1]) ? trim($parts[1]) : null;
            if ($birthDate) {
                try {
                    $birthDate = \Carbon\Carbon::parse($birthDate)->toDateString();
                } catch (\Exception $e) {
                    $birthDate = null;
                }
            }

            Member::updateOrCreate(
                ['email' => $email ?: $nama],
                [
                    'member_number' => 'ID-' . strtoupper(uniqid()),
                    'nik' => $email ?: $nama,
                    'name' => $nama,
                    'birth_place' => $birthPlace,
                    'birth_date' => $birthDate,
                    'phone' => $row['whatsapp'] ?? $row['no_whatsapp'] ?? '',
                    'address' => $row['alamat'] ?? '',
                    'position' => ($row['angkatan'] ?? '') . ' - ' . ($row['ujian'] ?? ''),
                    'status' => 'active',
                ]
            );
            $count++;
        }
        $this->info("Import $count data ID card");
    }

    protected function importBankSoal($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Bank Soal ---');
        $rows = $this->getSheetData($spreadsheet, 'bank_soal');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $question = $row['pertanyaan'] ?? '';
            if (empty($question)) continue;

            Question::create([
                'question' => $question,
                'option_a' => $row['opsi_a'] ?? '',
                'option_b' => $row['opsi_b'] ?? '',
                'option_c' => $row['opsi_c'] ?? '',
                'option_d' => $row['opsi_d'] ?? '',
                'correct_index' => (int) ($row['index_jawaban_benar'] ?? 0),
            ]);
            $count++;
        }
        $this->info("Import $count soal");
    }

    protected function importBerita($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Berita ---');
        $rows = $this->getSheetData($spreadsheet, 'Berita');
        if (!$rows) return;

        $admin = User::where('role', 'admin')->first();
        $count = 0;
        foreach ($rows as $row) {
            $title = $row['title'] ?? '';
            if (empty($title)) continue;

            $categoryName = $row['category'] ?? 'Umum';
            $category = Category::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            Post::create([
                'category_id' => $category->id,
                'author_id' => $admin?->id ?? 1,
                'title' => $title,
                'slug' => \Illuminate\Support\Str::slug($title) . '-' . uniqid(),
                'excerpt' => substr(strip_tags($row['content'] ?? ''), 0, 500),
                'body' => $row['content'] ?? '',
                'image' => $row['image'] ?? null,
                'status' => 'published',
                'published_at' => $row['date'] ?? now(),
            ]);
            $count++;
        }
        $this->info("Import $count berita");
    }

    protected function importVisual($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Visual ---');
        $rows = $this->getSheetData($spreadsheet, 'Visual');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            foreach ($row as $key => $value) {
                if (!empty($value) && in_array($key, [
                    'marquee', 'hero1', 'hero2', 'herosub', 'herojudul',
                    'peringati_hari_lahir_ke_40_pagar_nusa_pertegas_komitmen_satu_komando_di_bawah_nu',
                ])) {
                    Visual::create(['key' => $key, 'value' => (string)$value]);
                    $count++;
                }
            }
        }
        $this->info("Import $count visual items");
    }

    protected function importEvaluasi($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Evaluasi ---');
        $rows = $this->getSheetData($spreadsheet, 'evaluasi');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $nama = $row['peserta_nama'] ?? '';
            if (empty($nama)) continue;

            Evaluation::create([
                'peserta_nama' => $nama,
                'peserta_email' => $row['peserta_email'] ?? '',
                'rate_panitia' => $this->parseInt($row['rate_panitia']),
                'feedback_panitia' => $row['feedback_panitia'] ?? '',
                'rate_pos1' => $this->parseInt($row['rate_pos1']),
                'feedback_pos1' => $row['feedback_pemberangkatan'] ?? '',
                'rate_pos2' => $this->parseInt($row['rate_pos2']),
                'feedback_pos2' => $row['feedback_sejarah'] ?? '',
                'rate_pos3' => $this->parseInt($row['rate_pos3']),
                'feedback_pos3' => $row['feedback_senaman'] ?? '',
                'rate_pos4' => $this->parseInt($row['rate_pos4']),
                'feedback_pos4' => $row['feedback_fisik'] ?? '',
                'rate_pos5' => $this->parseInt($row['rate_pos5']),
                'feedback_pos5' => $row['feedback_mental'] ?? '',
            ]);
            $count++;
        }
        $this->info("Import $count evaluasi");
    }

    protected function importGaleri($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Galeri ---');
        $rows = $this->getSheetData($spreadsheet, 'Galeri');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $title = $row['judul'] ?? '';
            if (empty($title)) continue;

            Gallery::updateOrCreate(
                ['title' => $title],
                [
                    'image_url' => $row['link_foto'] ?? '',
                    'description' => $row['keterangan'] ?? '',
                    'category' => $row['kategori'] ?? '',
                ]
            );
            $count++;
        }
        $this->info("Import $count galeri");
    }

    protected function importFormulir($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Formulir Pendaftaran ---');
        $rows = $this->getSheetData($spreadsheet, 'Formulir');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $email = $row['email'] ?? '';
            $nama = $row['nama'] ?? '';
            if (empty($email) || empty($nama)) continue;

            $ttl = $row['ttl'] ?? '';
            $parts = explode(',', $ttl);
            $birthPlace = trim($parts[0] ?? '');
            $birthDate = isset($parts[1]) ? trim($parts[1]) : null;
            if ($birthDate) {
                try {
                    $birthDate = \Carbon\Carbon::parse($birthDate)->toDateString();
                } catch (\Exception $e) {
                    $birthDate = null;
                }
            }

            $angkatan = $row['angkatan'] ?? '';
            $ujian = $row['ujian'] ?? '';

            Member::updateOrCreate(
                ['email' => $email],
                [
                    'member_number' => ($angkatan ?: '') . ($ujian ? '-' . $ujian : '') . '-' . substr(md5($email), 0, 6),
                    'nik' => $email,
                    'name' => $nama,
                    'birth_place' => $birthPlace,
                    'birth_date' => $birthDate,
                    'phone' => $row['whatsapp'] ?? '',
                    'address' => $row['alamat'] ?? '',
                    'batch' => $angkatan,
                    'belt_level' => $ujian,
                    'position' => ($angkatan ?: '') . ($ujian ? ' - ' . $ujian : ''),
                    'status' => 'active',
                ]
            );
            $count++;
        }
        $this->info("Import $count data formulir");
    }

    protected function importSertifikat($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Sertifikat ---');
        $rows = $this->getSheetData($spreadsheet, 'Sertifikat');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $email = $row['email'] ?? '';
            $nama = $row['nama'] ?? '';
            if (empty($nama)) continue;

            $ttl = $row['ttl'] ?? '';
            $parts = explode(',', $ttl);
            $birthPlace = trim($parts[0] ?? '');

            Member::updateOrCreate(
                ['email' => $email ?: $nama],
                [
                    'member_number' => $row['no_anggota'] ?? 'SERTIF-' . substr(md5($nama), 0, 6),
                    'nik' => $row['no'] ?? $email ?: $nama,
                    'name' => $nama,
                    'birth_place' => $birthPlace,
                    'address' => $row['alamat'] ?? '',
                    'position' => $row['ujian'] ?? '',
                    'status' => 'active',
                ]
            );
            $count++;
        }
        $this->info("Import $count data sertifikat");
    }

    protected function importJawaban($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Jawaban ---');
        $rows = $this->getSheetData($spreadsheet, 'jawaban');
        if (!$rows) return;
        $this->info("Ditemukan " . count($rows) . " data jawaban (disimpan tracking saja)");
    }

    protected function importTtdDigital($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import TTD Digital ---');
        $rows = $this->getSheetData($spreadsheet, 'TTD_Digital');
        if (!$rows) return;

        $count = 0;
        foreach ($rows as $row) {
            $nama = $row['nama'] ?? '';
            if (empty($nama)) continue;

            Member::updateOrCreate(
                ['member_number' => $row['id'] ?? 'TTD-' . substr(md5($nama), 0, 6)],
                [
                    'nik' => $row['id'] ?? $nama,
                    'name' => $nama,
                    'position' => $row['jabatan'] ?? '',
                    'status' => 'active',
                ]
            );
            $count++;
        }
        $this->info("Import $count data TTD digital");
    }

    protected function importArsipDatabase($spreadsheet)
    {
        $this->newLine();
        $this->info('--- Import Arsip Database (Foto) ---');
        if (!$spreadsheet->sheetNameExists('Arsip Database')) {
            $this->warn("Sheet 'Arsip Database' tidak ditemukan, dilewati.");
            return;
        }

        $sheet = $spreadsheet->getSheetByName('Arsip Database');
        $rows = $sheet->toArray();
        $count = 0;

        for ($r = 0; $r < count($rows); $r++) {
            $nama = trim((string)($rows[$r][0] ?? ''));
            $photoUrl = trim((string)($rows[$r][5] ?? ''));
            if (empty($nama) || empty($photoUrl)) continue;

            $member = Member::where('name', $nama)->first();
            if ($member && !$member->photo) {
                $member->photo = $photoUrl;
                $member->save();
                $count++;
                $this->line("  Foto: {$nama}");
            }
        }
        $this->info("Import $count foto dari Arsip Database");
    }

    protected function parseInt($val): ?int
    {
        if ($val === null || $val === '') return null;
        return (int) round((float) $val);
    }
}
