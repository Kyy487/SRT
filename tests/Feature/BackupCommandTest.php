<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;

class BackupCommandTest extends TestCase
{
    public function test_backup_command_creates_archive_and_prunes_old_backups(): void
    {
        $originalStoragePath = $this->app->storagePath();
        $originalConnection = DB::getDefaultConnection();
        $storagePath = base_path('storage/framework/testing/backup-'.uniqid());

        File::ensureDirectoryExists($storagePath.'/app/private');
        File::put($storagePath.'/app/private/secret.txt', 'private data');
        File::ensureDirectoryExists($storagePath.'/app/private/backups');

        $databasePath = $storagePath.'/database.sqlite';
        File::put($databasePath, 'sqlite placeholder');

        $oldArchive = $storagePath.'/app/private/backups/backup-20200101-000000.zip';
        File::put($oldArchive, 'old backup');
        touch($oldArchive, now()->subDay()->timestamp);

        config(['database.connections.backup_sqlite' => [
            'driver' => 'sqlite',
            'database' => $databasePath,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);

        $this->app->useStoragePath($storagePath);
        DB::setDefaultConnection('backup_sqlite');

        try {
            $this->artisan('srt:backup', ['--keep' => 1])->assertExitCode(0);

            $archives = glob($storagePath.'/app/private/backups/backup-*.zip') ?: [];

            $this->assertCount(1, $archives);
            $this->assertNotSame($oldArchive, $archives[0]);

            $zip = new ZipArchive;
            $this->assertTrue($zip->open($archives[0]) === true);

            $names = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $names[] = $zip->statIndex($i)['name'];
            }
            $zip->close();

            $this->assertContains('private/secret.txt', $names);
            $this->assertTrue(collect($names)->contains(
                fn (string $name) => str_starts_with($name, 'dump-') && str_ends_with($name, '.sql')
            ));
        } finally {
            DB::purge('backup_sqlite');
            DB::setDefaultConnection($originalConnection);
            $this->app->useStoragePath($originalStoragePath);
            File::deleteDirectory($storagePath);
        }
    }
}
