<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItDeclarationItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $deductions = [
            // 80C
            ['section' => '80C', 'name' => '80C - Children Education Expenses', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Employee Provident Fund', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Housing Loan Principal Repayment', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Insurance Premium', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Mutual Funds', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - National Savings Certificate', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Others like Sukanya Samriddhi etc.', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Public Provident Fund', 'max_limit' => 150000],
            ['section' => '80C', 'name' => '80C - Term Deposits', 'max_limit' => 150000],

            // 80CCC
            ['section' => '80CCC', 'name' => '80CCC - Contribution to Certain Pension Funds', 'max_limit' => 150000],

            // 80CCD
            ['section' => '80CCD', 'name' => '80CCD (1) - Contribution to National Pension Scheme', 'max_limit' => 150000],
            ['section' => '80CCD (1B)', 'name' => '80CCD (1B) - Contribution to National Pension Scheme', 'max_limit' => 50000],
            ['section' => '80CCD (2)', 'name' => '80CCD (2) - Employer\'s contribution to National Pension Scheme', 'max_limit' => 150000],

            // 80CCG
            ['section' => '80CCG', 'name' => '80CCG - Rajiv Gandhi Equity Savings Scheme', 'max_limit' => 50000],

            // 80CCH
            ['section' => '80CCH', 'name' => '80CCH - Contributions to the Agniveer Corpus Fund', 'max_limit' => null],

            // 80D
            ['section' => '80D', 'name' => '80D - Medical Insurance Premium for self, spouse & children (Non-Senior Citizen)', 'max_limit' => 25000],
            ['section' => '80D', 'name' => '80D - Medical Insurance Premium for parents (Non Senior Citizen)', 'max_limit' => 25000],
            ['section' => '80D', 'name' => '80D - Medical Insurance Premium for parents (Senior Citizen)', 'max_limit' => 50000],

            // 80DD
            ['section' => '80DD', 'name' => '80DD - Expenditure on Handicapped Dependent', 'max_limit' => 75000],
            ['section' => '80DD', 'name' => '80DD - Expenditure on Handicapped Dependent - Severe Disability', 'max_limit' => 125000],

            // 80DDB
            ['section' => '80DDB', 'name' => '80DDB - Medical treatment of specified disease', 'max_limit' => 40000],
            ['section' => '80DDB', 'name' => '80DDB - Medical treatment of specified disease (Senior Citizen)', 'max_limit' => 100000],
            ['section' => '80DDB', 'name' => '80DDB - Medical treatment of specified disease (Senior Citizen > 80 Yrs.)', 'max_limit' => 100000],

            // 80E
            ['section' => '80E', 'name' => '80E - Repayment of Interest against Educational Loan', 'max_limit' => null],

            // 80EE
            ['section' => '80EE', 'name' => '80EE - Interest on housing loan taken in 2016-17 & 2017-18', 'max_limit' => 50000],

            // 80EEA
            ['section' => '80EEA', 'name' => '80EEA - Interest on housing loan taken during 2019-20 to 2021-22', 'max_limit' => 150000],

            // 80EEB
            ['section' => '80EEB', 'name' => '80EEB - Interest on loan taken for purchase of electric vehicle', 'max_limit' => 150000],

            // 80G
            ['section' => '80G', 'name' => '80G - Specified Donations - 100%', 'max_limit' => null],
            ['section' => '80G', 'name' => '80G - Specified Donations - 50%', 'max_limit' => null],

            // 80GGA
            ['section' => '80GGA', 'name' => '80GGA - Cash donations for Scientific Research', 'max_limit' => 10000],
            ['section' => '80GGA', 'name' => '80GGA - Non Cash donations for Scientific Research', 'max_limit' => null],

            // 80GGC
            ['section' => '80GGC', 'name' => '80GGC - Non Cash contribution given to political parties', 'max_limit' => null],

            // 80TTA
            ['section' => '80TTA', 'name' => '80TTA - Income from Interest on Savings Account', 'max_limit' => 10000],

            // 80TTB
            ['section' => '80TTB', 'name' => '80TTB - Income from Interest on Bank Deposits (Senior Citizens)', 'max_limit' => 50000],

            // 80U
            ['section' => '80U', 'name' => '80U - Person suffering from Physical Disability (more than 40)', 'max_limit' => 75000],
            ['section' => '80U', 'name' => '80U - Person suffering from Severe Physical Disability (more than 80%)', 'max_limit' => 125000],
        ];

        $others = [
            ['section' => 'OTHER', 'name' => 'Income from Previous Employer', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'TDS by Previous Employer', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'Income from Current Employer', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'TDS by Current Employer', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'Income - Other Sources', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'Income - House Property', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'Relief u/s 89', 'max_limit' => null],
            ['section' => 'OTHER', 'name' => 'Actual Rent Paid', 'max_limit' => null],
        ];

        $allItems = array_merge($deductions, $others);

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('it_declaration_items')->truncate();

        foreach ($allItems as $index => $item) {
            DB::table('it_declaration_items')->insert([
                'id' => $index + 1,
                'section' => $item['section'],
                'name' => $item['name'],
                'max_limit' => $item['max_limit'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
