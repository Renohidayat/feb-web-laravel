<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Carbon\Carbon;

class StudentsImport implements 
    ToCollection, 
    WithHeadingRow, 
    SkipsEmptyRows
{
    public $imported = 0;
    public $skipped = 0;
    public $errors = [];

    public function collection(Collection $rows)
    {
        // ✅ DEBUG: Log first row to see column names
        if ($rows->isNotEmpty()) {
            $firstRow = $rows->first();
            Log::info('Excel Column Names', [
                'columns' => array_keys($firstRow->toArray()),
                'sample_data' => $firstRow->toArray()
            ]);
        }

        foreach ($rows as $index => $row) {
            try {
                // ✅ Log setiap row untuk debugging
                Log::info("Processing row " . ($index + 2), [
                    'data' => $row->toArray()
                ]);

                // ✅ Validasi NIM dengan berbagai kemungkinan nama kolom
                $nim = $this->getColumnValue($row, ['nim', 'NIM', 'No']);
                
                if (empty($nim)) {
                    $this->skipped++;
                    $this->errors[] = "Baris " . ($index + 2) . ": NIM tidak ditemukan. Kolom tersedia: " . implode(', ', array_keys($row->toArray()));
                    continue;
                }

                // ✅ Validasi Nama
                $nama = $this->getColumnValue($row, ['nama', 'Nama', 'NAMA']);
                
                if (empty($nama)) {
                    $this->skipped++;
                    $this->errors[] = "Baris " . ($index + 2) . ": Nama tidak ditemukan";
                    continue;
                }

                // Skip if NIM already exists
                if (Student::where('nim', $nim)->exists()) {
                    $this->skipped++;
                    $this->errors[] = "Baris " . ($index + 2) . ": NIM {$nim} sudah terdaftar";
                    continue;
                }

                // ✅ Parse tempat dan tanggal lahir TERPISAH
                $tempatLahir = null;
                $tanggalLahir = null;
                
                // Coba ambil dari kolom "Tempat,Tanggal Lahir" yang gabung
                $tempatTanggalLahirRaw = $this->getColumnValue($row, [
                    'tempattanggal_lahir',
                    'tempat_tanggal_lahir', 
                    'Tempat,Tanggal Lahir',
                    'tempattangal_lahir' // typo yang sering terjadi
                ]);
                
                if (!empty($tempatTanggalLahirRaw)) {
                    // Parse format "SUMEDANG, 3 August 2005"
                    $parsed = $this->parseTempatTanggalLahir($tempatTanggalLahirRaw);
                    $tempatLahir = $parsed['tempat'];
                    $tanggalLahir = $parsed['tanggal'];
                } else {
                    // Coba ambil dari kolom terpisah
                    $tempatLahir = $this->getColumnValue($row, ['tempat_lahir', 'Tempat Lahir']);
                    $tanggalLahirRaw = $this->getColumnValue($row, ['tanggal_lahir', 'Tanggal Lahir']);
                    $tanggalLahir = $this->parseTanggal($tanggalLahirRaw);
                }
                
                if (!$tanggalLahir) {
                    $this->skipped++;
                    $this->errors[] = "Baris " . ($index + 2) . ": Tanggal lahir tidak valid. Kolom tersedia: " . implode(', ', array_keys($row->toArray()));
                    continue;
                }

                // Password dari tanggal lahir (format: ddmmyyyy)
                $password = $tanggalLahir->format('dmY');

                // ✅ Create User
                $user = User::create([
                    'name' => $nama,
                    'email' => $nim . '@student.unsap.ac.id',
                    'password' => Hash::make($password),
                    'role' => 'user',
                    'is_active' => true,
                ]);

                // ✅ Get other fields dengan fallback
                $programStudi = $this->getColumnValue($row, ['program_studi', 'Program Studi', 'prodi']) ?? 'S1 Akuntansi';
                $tanggalMasuk = $this->parseTanggal($this->getColumnValue($row, ['tanggal_masuk', 'Tanggal Masuk'])) ?? now();
                $jenisKelamin = $this->getColumnValue($row, ['jenis_kelamin', 'Jenis Kelamin']) ?? 'L';

                // ✅ Create Student dengan tempat_lahir dan tanggal_lahir TERPISAH
                Student::create([
                    'user_id' => $user->id,
                    'nim' => $nim,
                    'nik' => $this->getColumnValue($row, ['nik', 'NIK']),
                    'nama' => $nama,
                    'program_studi' => $programStudi,
                    'tanggal_masuk' => $tanggalMasuk,
                    'status' => $this->getColumnValue($row, ['status', 'Status']) ?? 'AKTIF',
                    'jenis' => $this->getColumnValue($row, ['jenis', 'Jenis']) ?? 'Peserta didik baru',
                    'biaya_masuk' => $this->getColumnValue($row, ['biaya_masuk', 'Biaya Masuk']),
                    'jenis_kelamin' => $jenisKelamin,
                    'tempat_lahir' => $tempatLahir,  // ✅ SIMPAN TERPISAH
                    'tanggal_lahir' => $tanggalLahir, // ✅ SIMPAN TERPISAH
                    'agama' => $this->getColumnValue($row, ['agama', 'Agama']),
                    'alamat' => $this->getColumnValue($row, ['alamat', 'Alamat']),
                    'status_sync' => $this->getColumnValue($row, ['status_sync', 'Status Sync']) ?? 'Belum Sync',
                ]);

                $this->imported++;
                
                Log::info('Student imported', [
                    'nim' => $nim,
                    'nama' => $nama,
                    'tempat_lahir' => $tempatLahir,
                    'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                    'password' => $password,
                    'email' => $nim . '@student.unsap.ac.id'
                ]);

            } catch (\Exception $e) {
                $this->skipped++;
                $this->errors[] = "Baris " . ($index + 2) . ": " . $e->getMessage();
                Log::error('Error importing student', [
                    'row' => $index + 2,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'data' => $row->toArray()
                ]);
            }
        }
    }

    /**
     * ✅ Helper untuk get column value dengan multiple possible names
     */
    private function getColumnValue($row, array $possibleNames)
    {
        foreach ($possibleNames as $name) {
            if (isset($row[$name]) && !empty($row[$name])) {
                return $row[$name];
            }
        }
        return null;
    }

    /**
     * ✅ Parse "Tempat, Tanggal Lahir" format menjadi array terpisah
     * Input: "SUMEDANG, 3 August 2005"
     * Output: ['tempat' => 'SUMEDANG', 'tanggal' => Carbon]
     */
    private function parseTempatTanggalLahir($dateString)
    {
        $result = [
            'tempat' => null,
            'tanggal' => null
        ];

        if (empty($dateString)) {
            return $result;
        }

        try {
            // Split by comma
            if (str_contains($dateString, ',')) {
                $parts = explode(',', $dateString);
                
                if (count($parts) >= 2) {
                    // Ambil tempat (bagian pertama sebelum koma)
                    $result['tempat'] = trim($parts[0]); // "SUMEDANG"
                    
                    // Ambil tanggal (bagian kedua setelah koma)
                    $tanggalString = trim($parts[1]); // "3 August 2005"
                    $result['tanggal'] = $this->parseTanggal($tanggalString);
                    
                    Log::info('Parsed tempat & tanggal lahir', [
                        'input' => $dateString,
                        'tempat' => $result['tempat'],
                        'tanggal' => $result['tanggal'] ? $result['tanggal']->format('Y-m-d') : null
                    ]);
                }
            } else {
                // Jika tidak ada koma, anggap sebagai tanggal saja
                $result['tanggal'] = $this->parseTanggal($dateString);
            }

        } catch (\Exception $e) {
            Log::warning('Failed to parse tempat tanggal lahir', [
                'input' => $dateString,
                'error' => $e->getMessage()
            ]);
        }

        return $result;
    }

    /**
     * Parse tanggal dari berbagai format
     */
    private function parseTanggal($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            // Jika sudah Carbon instance
            if ($date instanceof Carbon) {
                return $date;
            }

            // Jika format Excel date (numeric)
            if (is_numeric($date)) {
                return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date));
            }

            // Parse berbagai format string
            $formats = [
                'd M Y',    // 29 March 2007
                'd F Y',    // 29 March 2007
                'd-M-y',    // 01-Sep-25
                'd/m/Y',    // 01/09/2025
                'Y-m-d',    // 2025-09-01
                'd-m-Y',    // 01-09-2025
                'd/m/y',    // 01/09/25
                'd-m-y',    // 01-09-25
                'j F Y',    // 29 March 2007 (without leading zero)
                'j M Y',    // 3 August 2005
            ];

            foreach ($formats as $format) {
                try {
                    return Carbon::createFromFormat($format, trim($date));
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Last attempt: parse any format
            return Carbon::parse($date);

        } catch (\Exception $e) {
            Log::warning('Failed to parse date', [
                'date' => $date,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get import summary
     */
    public function getSummary(): array
    {
        return [
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'errors' => $this->errors,
            'total' => $this->imported + $this->skipped
        ];
    }
}