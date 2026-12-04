<?php

namespace App\Console\Commands;

use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Services\ShowcaseCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class RefreshKlikwebContent extends Command
{
    protected $signature = 'klikweb:refresh-content {--apply : Apply the previewed portfolio and hero changes} {--restore= : Restore a backup filename produced by this command}';

    protected $description = 'Preview/apply the KlikWeb showcase and hero content, with a local rollback snapshot';

    public function handle(ShowcaseCatalog $catalog): int
    {
        try {
            $folder = storage_path('app/klikweb-backups');
            if ($filename = $this->option('restore')) {
                if (! preg_match('/^content-[0-9a-f-]+\.json$/D', $filename)) {
                    throw new RuntimeException('Gunakan nama file backup yang dihasilkan command ini.');
                }
                $backup = json_decode(File::get($folder.'/'.$filename), true, 32, JSON_THROW_ON_ERROR);
                if (($backup['version'] ?? null) !== 1 || ! is_array($backup['changes'] ?? null)) {
                    throw new RuntimeException('Format backup tidak sesuai.');
                }
                DB::transaction(function () use ($backup) {
                    foreach ($backup['changes'] as $c) {
                        $model = $c['kind'] === 'portfolio' ? Portfolio::class : SiteSetting::class;
                        $current = $model::where($c['identity'])->first();
                        $actual = $current ? array_intersect_key($current->attributesToArray(), $c['after']) : null;
                        if ($actual != $c['after']) {
                            throw new RuntimeException('Data berubah sejak pembaruan. Restore dibatalkan agar edit admin tidak tertimpa.');
                        }
                    }
                    foreach (array_reverse($backup['changes']) as $c) {
                        $model = $c['kind'] === 'portfolio' ? Portfolio::class : SiteSetting::class;
                        $record = $model::where($c['identity'])->first();
                        $c['before'] === null ? $record->delete() : $record->fill($c['before'])->save();
                    }
                });
                $this->info('Konten dikembalikan. Backup tetap tersedia.');

                return self::SUCCESS;
            }
            $changes = $catalog->plan();
            foreach ([
                'hero_title' => 'Website yang sesuai dengan usaha Anda.',
                'hero_description' => 'Mulai dari draft yang Anda susun sendiri, atau bangun bersama tim KlikWeb untuk kebutuhan yang lebih khusus.',
            ] as $key => $value) {
                $existing = SiteSetting::where('key', $key)->first();
                $after = ['key' => $key, 'value' => $value, 'group' => $existing?->group ?? 'hero'];
                $changes[] = ['kind' => 'setting', 'identity' => ['key' => $key], 'before' => $existing ? array_intersect_key($existing->attributesToArray(), $after) : null, 'after' => $after];
            }
            $changes = array_values(array_filter($changes, fn ($c) => $c['before'] != $c['after']));
            foreach ($changes as $c) {
                $this->line(($c['before'] === null ? 'Tambah: ' : 'Perbarui: ').($c['after']['title'] ?? $c['after']['key']));
            }
            if (! $this->option('apply')) {
                $this->info('Preview saja. Jalankan dengan --apply untuk menerapkan dan menyimpan backup.');

                return self::SUCCESS;
            }
            if (empty($changes)) {
                $this->info('Konten sudah sesuai; tidak ada perubahan.');

                return self::SUCCESS;
            }
            File::ensureDirectoryExists($folder, 0700);
            $filename = 'content-'.bin2hex(random_bytes(12)).'.json';
            File::put($folder.'/'.$filename, json_encode(['version' => 1, 'changes' => $changes], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            DB::transaction(function () use ($changes) {
                foreach ($changes as $c) {
                    $model = $c['kind'] === 'portfolio' ? Portfolio::class : SiteSetting::class;
                    $model::updateOrCreate($c['identity'], $c['after']);
                }
            });
            $this->info('Konten diperbarui. Backup: '.$filename);
            $this->line('Rollback: php artisan klikweb:refresh-content --restore='.$filename);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e instanceof RuntimeException ? $e->getMessage() : 'Pembaruan gagal. Periksa akses database dan folder backup.');

            return self::FAILURE;
        }
    }
}
