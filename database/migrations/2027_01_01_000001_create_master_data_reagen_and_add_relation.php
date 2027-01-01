<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('master_data_reagen')) {
            Schema::create('master_data_reagen', function (Blueprint $table) {
                $table->uuid('guid')->primary();
                $table->string('noCatalog')->unique();
                $table->string('nameReagen');
                $table->string('merk')->nullable();
                $table->string('packSize')->nullable();
                $table->text('hazardOptions')->nullable();
                $table->string('msds')->nullable();
                $table->string('signal_word')->nullable();
                $table->enum('reagent_form', ['liquid', 'solid', 'crystal'])->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('reagens', 'master_data_reagen_guid')) {
            Schema::table('reagens', function (Blueprint $table) {
                $table->uuid('master_data_reagen_guid')->nullable()->after('guid');
            });
        }

        $masterGuidByCatalog = [];
        $reagens = DB::table('reagens')->get();

        foreach ($reagens as $reagen) {
            $noCatalog = trim((string) $reagen->noCatalog);
            if ($noCatalog === '') {
                continue;
            }

            if (!isset($masterGuidByCatalog[$noCatalog])) {
                $guid = (string) Str::uuid();

                $masterGuidByCatalog[$noCatalog] = $guid;

                DB::table('master_data_reagen')->insertOrIgnore([
                    'guid' => $guid,
                    'noCatalog' => $noCatalog,
                    'nameReagen' => $reagen->nameReagen ?? $noCatalog,
                    'merk' => $reagen->merk ?? null,
                    'packSize' => $reagen->packSize ?? null,
                    'hazardOptions' => $reagen->hazardOptions ?? null,
                    'msds' => $reagen->msds ?? null,
                    'signal_word' => isset($reagen->signal_word) ? $reagen->signal_word : null,
                    'reagent_form' => isset($reagen->reagent_form) ? $reagen->reagent_form : null,
                    'is_active' => isset($reagen->is_active) ? (bool) $reagen->is_active : true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $existing = DB::table('master_data_reagen')->where('noCatalog', $noCatalog)->first();
                if ($existing) {
                    $masterGuidByCatalog[$noCatalog] = $existing->guid;
                }
            }

            DB::table('reagens')
                ->where('guid', $reagen->guid)
                ->update(['master_data_reagen_guid' => $masterGuidByCatalog[$noCatalog]]);
        }

        if (Schema::hasColumn('reagens', 'master_data_reagen_guid')) {
            try {
                Schema::table('reagens', function (Blueprint $table) {
                    $table->foreign('master_data_reagen_guid')
                        ->references('guid')
                        ->on('master_data_reagen')
                        ->nullOnDelete();
                });
            } catch (Throwable $exception) {
                // Continue for databases whose FK state was already created manually.
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reagens', 'master_data_reagen_guid')) {
            try {
                Schema::table('reagens', function (Blueprint $table) {
                    $table->dropForeign(['master_data_reagen_guid']);
                });
            } catch (Throwable $exception) {
            }

            Schema::table('reagens', function (Blueprint $table) {
                $table->dropColumn('master_data_reagen_guid');
            });
        }

        Schema::dropIfExists('master_data_reagen');
    }
};
