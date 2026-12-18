<?php

namespace Database\Seeders;

use App\Models\VendorCategory;
use Illuminate\Database\Seeder;

class VendorCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Land Due Diligence Expert',
            'Legal / Title Advisor',
            'Hotel Project Consultant',
            'Feasibility Consultant',
            'Brand / Operator Consultant',
            'Hospitality Architect',
            'Interior Designer',
            'MEP Consultant',
            'Kitchen Consultant',
            'Structural Consultant',
            'QS / Cost Consultant',
            'Licensing / Approval Consultant',
            'Fire Consultant',
            'Environment / Pollution Consultant',
            'PMC / Owner\'s Representative',
            'Contractor',
            'Furniture / FF&E Vendor',
            'Linen Supplier',
            'Toiletry Supplier',
            'Procurement Consultant',
            'Technology / PMS Vendor',
            'Digital Marketing Agency',
            'Photographer / Videographer',
            'HR / Pre-opening Consultant',
            'Operations Consultant',
        ];

        foreach ($categories as $category) {
            VendorCategory::updateOrCreate(
                ['name' => $category],
                ['status' => true]
            );
        }
    }
}