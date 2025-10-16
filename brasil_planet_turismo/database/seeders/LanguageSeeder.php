<?php
namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, reset all languages to not be default
        Language::query()->update(['is_default' => false]);

        $languages = [
            [
                'code'       => 'pt-BR',
                'name'       => 'Brazil – Portuguese',
                'flag'       => '🇧🇷',
                'locale'     => 'pt_BR',
                'is_active'  => true,
                'is_default' => false,
                'sort_order' => 1,
            ],
            [
                'code'       => 'en-US',
                'name'       => 'United States – English',
                'flag'       => '🇺🇸',
                'locale'     => 'en_US',
                'is_active'  => true,
                'is_default' => true, // Default language
                'sort_order' => 2,
            ],
            [
                'code'       => 'it-IT',
                'name'       => 'Italy – Italian',
                'flag'       => '🇮🇹',
                'locale'     => 'it_IT',
                'is_active'  => true,
                'is_default' => false,
                'sort_order' => 3,
            ],
            [
                'code'       => 'fr-FR',
                'name'       => 'France – French',
                'flag'       => '🇫🇷',
                'locale'     => 'fr_FR',
                'is_active'  => true,
                'is_default' => false,
                'sort_order' => 4,
            ],
            [
                'code'       => 'es-ES',
                'name'       => 'Spain – Spanish',
                'flag'       => '🇪🇸',
                'locale'     => 'es_ES',
                'is_active'  => true,
                'is_default' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(
                ['code' => $language['code']],
                $language
            );
        }
    }
}
