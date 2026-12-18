<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class StateDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $statesFile = database_path(
            'data/india_states_lgd.csv'
        );

        $districtsFile = database_path(
            'data/india_districts_lgd.csv'
        );

        if (!File::exists($statesFile)) {
            throw new RuntimeException(
                'States CSV file not found: ' . $statesFile
            );
        }

        if (!File::exists($districtsFile)) {
            throw new RuntimeException(
                'Districts CSV file not found: ' . $districtsFile
            );
        }

        DB::transaction(function () use (
            $statesFile,
            $districtsFile
        ) {
            $this->importStates($statesFile);
            $this->importDistricts($districtsFile);
        });
    }

    private function importStates(string $filePath): void
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new RuntimeException(
                'Unable to open states CSV file.'
            );
        }

        /*
         * Skip CSV header:
         * lgd_code,name,type
         */
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $lgdCode = isset($row[0])
                ? (int) trim($row[0])
                : 0;

            $name = isset($row[1])
                ? trim($row[1])
                : '';

            if ($lgdCode <= 0 || $name === '') {
                continue;
            }

            DB::table('states')->updateOrInsert(
                [
                    'lgd_code' => $lgdCode,
                ],
                [
                    'name' => $name,
                    'status' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        fclose($handle);
    }

    private function importDistricts(string $filePath): void
    {
        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new RuntimeException(
                'Unable to open districts CSV file.'
            );
        }

        /*
         * Skip CSV header:
         * state_lgd_code,lgd_code,name
         */
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $stateLgdCode = isset($row[0])
                ? (int) trim($row[0])
                : 0;

            $districtLgdCode = isset($row[1])
                ? (int) trim($row[1])
                : 0;

            $districtName = isset($row[2])
                ? trim($row[2])
                : '';

            if (
                $stateLgdCode <= 0 ||
                $districtLgdCode <= 0 ||
                $districtName === ''
            ) {
                continue;
            }

            $stateId = DB::table('states')
                ->where('lgd_code', $stateLgdCode)
                ->value('id');

            if (!$stateId) {
                continue;
            }

            DB::table('districts')->updateOrInsert(
                [
                    'lgd_code' => $districtLgdCode,
                ],
                [
                    'state_id' => $stateId,
                    'name' => $districtName,
                    'status' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        fclose($handle);
    }
}