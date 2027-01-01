<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reagens')) {
            return;
        }

        if (!Schema::hasColumn('reagens', 'guid')) {
            Schema::table('reagens', function (Blueprint $table) {
                $table->uuid('guid')->nullable()->after('master_data_reagen_guid');
            });
        }

        DB::statement('UPDATE reagens SET guid = UUID() WHERE guid IS NULL');

        $referencingForeignKeys = DB::select(
            "SELECT kcu.TABLE_NAME, kcu.COLUMN_NAME, kcu.CONSTRAINT_NAME,
                    rc.UPDATE_RULE, rc.DELETE_RULE
             FROM information_schema.KEY_COLUMN_USAGE kcu
             JOIN information_schema.REFERENTIAL_CONSTRAINTS rc
               ON rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
              AND rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
             WHERE kcu.REFERENCED_TABLE_SCHEMA = ?
               AND kcu.REFERENCED_TABLE_NAME = 'reagens'
               AND kcu.REFERENCED_COLUMN_NAME = 'guid'",
            [DB::getDatabaseName()] 
        );

        foreach ($referencingForeignKeys as $foreignKey) {
            DB::statement(
                'ALTER TABLE `' . str_replace('`', '', $foreignKey->TABLE_NAME)
                . '` DROP FOREIGN KEY `' . str_replace('`', '', $foreignKey->CONSTRAINT_NAME) . '`'
            );
        }

        $primaryColumns = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'reagens')
            ->where('INDEX_NAME', 'PRIMARY')
            ->pluck('COLUMN_NAME')
            ->toArray();

        if (!in_array('guid', $primaryColumns, true)) {
            if (!empty($primaryColumns)) {
                DB::statement('ALTER TABLE reagens DROP PRIMARY KEY');
            }

            DB::statement('ALTER TABLE reagens MODIFY guid CHAR(36) NOT NULL');
            DB::statement('ALTER TABLE reagens ADD PRIMARY KEY (guid)');
        }

        foreach ($referencingForeignKeys as $foreignKey) {
            $updateRule = $foreignKey->UPDATE_RULE === 'CASCADE' ? ' ON UPDATE CASCADE' : '';
            $deleteRule = $foreignKey->DELETE_RULE === 'CASCADE' ? ' ON DELETE CASCADE' : '';

            DB::statement(
                'ALTER TABLE `' . str_replace('`', '', $foreignKey->TABLE_NAME)
                . '` ADD CONSTRAINT `' . str_replace('`', '', $foreignKey->CONSTRAINT_NAME)
                . '` FOREIGN KEY (`' . str_replace('`', '', $foreignKey->COLUMN_NAME)
                . '`) REFERENCES `reagens` (`guid`)'
                . $updateRule . $deleteRule
            );
        }

        $indexes = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'reagens')
            ->get()
            ->groupBy('INDEX_NAME');

        $hasOrgCatalogUnique = false;
        foreach ($indexes as $name => $columns) {
            $names = $columns->pluck('COLUMN_NAME')->sort()->values()->all();
            if ($names === ['noCatalog', 'organization_guid']) {
                $hasOrgCatalogUnique = true;
                break;
            }
        }

        if (!$hasOrgCatalogUnique) {
            Schema::table('reagens', function (Blueprint $table) {
                $table->unique(['organization_guid', 'noCatalog'], 'reagens_org_catalog_unique');
            });
        }
    }

    public function down(): void
    {
        try {
            Schema::table('reagens', function (Blueprint $table) {
                $table->dropUnique('reagens_org_catalog_unique');
            });
        } catch (Throwable $exception) {
        }
    }
};
