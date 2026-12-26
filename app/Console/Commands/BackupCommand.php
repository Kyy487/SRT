<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupCommand extends Command
{
    protected $signature = 'srt:backup {--keep= : Jumlah arsip yang disimpan}';

    protected $description = 'Backup database dan berkas privat ke arsip zip.';

    public function handle(): int
    {
        $keep = (int) ($this->option('keep') ?: config('srt.backup.keep', 7));
        $directory = storage_path('app/private/backups');

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            $this->error('Tidak dapat membuat direktori backup.');

            return self::FAILURE;
        }

        $timestamp = now()->format('Ymd-His');
        $archivePath = $directory.DIRECTORY_SEPARATOR."backup-{$timestamp}.zip";
        $dumpPath = $directory.DIRECTORY_SEPARATOR."dump-{$timestamp}.sql";

        if (! $this->dump($dumpPath)) {
            return self::FAILURE;
        }

        $zip = new ZipArchive;
        if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error('Gagal membuka arsip zip.');

            return self::FAILURE;
        }

        $zip->addFile($dumpPath, basename($dumpPath));

        $private = storage_path('app/private');
        if (is_dir($private)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($private, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $relative = ltrim(str_replace('\\', '/', str_replace($private, '', $file->getPathname())), '/');
                if ($relative === 'backups' || str_starts_with($relative, 'backups/')) {
                    continue;
                }

                $zip->addFile($file->getPathname(), 'private/'.$relative);
            }
        }

        $zip->close();
        @unlink($dumpPath);

        $this->prune($directory, $keep);

        $this->info('Backup dibuat: '.$archivePath);

        return self::SUCCESS;
    }

    private function dump(string $path): bool
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $config = $connection->getConfig();

        if ($driver === 'sqlite') {
            $database = $config['database'] ?? null;

            if (! $database || $database === ':memory:' || ! is_file($database)) {
                $this->error('Database sqlite tidak dapat dibackup.');

                return false;
            }

            if (! copy($database, $path)) {
                $this->error('Gagal menyalin database sqlite.');

                return false;
            }

            return true;
        }

        if ($driver !== 'mysql') {
            $this->error("Driver database {$driver} belum didukung untuk backup.");

            return false;
        }

        $arguments = [
            config('srt.backup.mysqldump', 'mysqldump'),
            '--host='.($config['host'] ?? '127.0.0.1'),
            '--port='.($config['port'] ?? '3306'),
            '--user='.($config['username'] ?? 'root'),
            '--single-transaction',
            '--skip-lock-tables',
            '--no-tablespaces',
            $config['database'],
        ];

        $handle = fopen($path, 'wb');
        if ($handle === false) {
            $this->error('Gagal menulis file dump.');

            return false;
        }

        $process = new Process($arguments, null, [
            'MYSQL_PWD' => (string) ($config['password'] ?? ''),
        ]);

        $process->setTimeout(300);
        $process->run(function ($type, $buffer) use ($handle) {
            if ($type === Process::OUT) {
                fwrite($handle, $buffer);
            }
        });

        fclose($handle);

        if (! $process->isSuccessful()) {
            @unlink($path);
            $this->error('mysqldump gagal: '.trim($process->getErrorOutput()));

            return false;
        }

        return true;
    }

    private function prune(string $directory, int $keep): void
    {
        $keep = max(1, $keep);

        $archives = glob($directory.DIRECTORY_SEPARATOR.'backup-*.zip') ?: [];
        usort($archives, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        foreach (array_slice($archives, $keep) as $old) {
            @unlink($old);
        }
    }
}
