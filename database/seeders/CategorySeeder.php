<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Makan', 'expense', 'utensils', '#2F80ED'],
            ['Ngopi', 'expense', 'coffee', '#F47230'],
            ['Kos', 'expense', 'bed-double', '#00B894'],
            ['Transport', 'expense', 'bike', '#F2A600'],
            ['Belanja', 'expense', 'shopping-bag', '#EE7FAC'],
            ['Kuliah', 'expense', 'graduation-cap', '#008A17'],
            ['Hiburan', 'expense', 'gamepad-2', '#6A4CE2'],
            ['Lainnya', 'expense', 'package', '#7A8BA8'],
            ['Uang Saku', 'income', 'banknote', '#2F80ED'],
            ['Gaji Part-time', 'income', 'briefcase', '#00B894'],
            ['Freelance', 'income', 'laptop', '#6A4CE2'],
            ['Pemasukan Lain', 'income', 'coins', '#7A8BA8'],
        ];

        foreach ($categories as $position => [$name, $type, $icon, $color]) {
            Category::firstOrCreate(compact('name', 'type'), compact('icon', 'color') + ['position' => $position + 1]);
        }
    }
}
