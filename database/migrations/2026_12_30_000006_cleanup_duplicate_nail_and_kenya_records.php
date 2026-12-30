<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Merge duplicate "Nail" category into "Nails" and delete "Nail"
        if (Schema::hasTable('categories') && Schema::hasTable('services')) {
            $nail = DB::table('categories')->where('name', 'Nail')->first();
            $nails = DB::table('categories')->where('name', 'Nails')->first();

            if ($nail && $nails) {
                DB::table('services')->where('category_id', $nail->id)->update(['category_id' => $nails->id]);
                DB::table('categories')->where('id', $nail->id)->delete();
            } elseif ($nail && !$nails) {
                DB::table('categories')->where('id', $nail->id)->update(['name' => 'Nails', 'slug' => 'nails']);
            }
        }

        // 2. Merge duplicate "Kenya" countries if more than one exists
        if (Schema::hasTable('countries') && Schema::hasTable('cities')) {
            $kenyas = DB::table('countries')->where('name', 'Kenya')->orderBy('id')->get();
            if ($kenyas->count() > 1) {
                $primary = $kenyas->first();
                foreach ($kenyas->slice(1) as $dup) {
                    $dupCities = DB::table('cities')->where('country_id', $dup->id)->get();
                    foreach ($dupCities as $dupCity) {
                        $existingCity = DB::table('cities')
                            ->where('country_id', $primary->id)
                            ->where('name', $dupCity->name)
                            ->first();
                        if ($existingCity) {
                            DB::table('city_service')->where('city_id', $dupCity->id)->delete();
                            DB::table('cities')->where('id', $dupCity->id)->delete();
                        } else {
                            DB::table('cities')->where('id', $dupCity->id)->update(['country_id' => $primary->id]);
                        }
                    }
                    DB::table('countries')->where('id', $dup->id)->delete();
                }
            }
        }

        // 3. Remove imaginary Kenyan sample services if they were seeded
        if (Schema::hasTable('services')) {
            DB::table('services')->whereIn('slug', [
                'bridal-editorial-glam-diva-house-nairobi',
                'volume-lash-extensions-diva-house-nairobi',
                'gel-manicure-pedicure-diva-house-nairobi',
                'silk-press-hydration-spa-diva-house-mombasa',
                'full-body-scrub-glow-diva-house-mombasa',
                'classic-lash-extensions-diva-house-mombasa',
            ])->delete();
        }
    }

    public function down(): void
    {
        // No-op cleanup migration
    }
};
