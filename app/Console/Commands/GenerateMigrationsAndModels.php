<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateMigrationsAndModels extends Command
{
    protected $signature = 'generate:from-sql {path}';
    protected $description = 'Generate Laravel migrations and models from SQL file';

    public function handle()
    {
        $sqlFile = $this->argument('path');

        if (!File::exists($sqlFile)) {
            $this->error("File {$sqlFile} tidak ditemukan.");
            return;
        }

        $sql = File::get($sqlFile);

        preg_match_all('/CREATE TABLE `(.*?)` \((.*?)\);/s', $sql, $matches, PREG_SET_ORDER);

        foreach ($matches as $table) {
            $tableName = $table[1];
            $columns = $table[2];

            // === Generate Migration ===
            $migrationName = "create_{$tableName}_table";
            $migrationFile = database_path("migrations/".date('Y_m_d_His')."_{$migrationName}.php");

            $migrationContent = "<?php\n\nuse Illuminate\\Database\\Migrations\\Migration;\nuse Illuminate\\Database\\Schema\\Blueprint;\nuse Illuminate\\Support\\Facades\\Schema;\n\nreturn new class extends Migration {\n    public function up(): void {\n        Schema::create('{$tableName}', function (Blueprint \$table) {\n";

            foreach (explode(",\n", $columns) as $columnDef) {
                if (preg_match('/`(\w+)` (.*?)($|,)/', trim($columnDef), $colMatch)) {
                    $colName = $colMatch[1];
                    $colType = strtolower($colMatch[2]);

                    if ($colName === 'id') {
                        $migrationContent .= "            \$table->id();\n";
                    } elseif (str_contains($colType, 'varchar')) {
                        $migrationContent .= "            \$table->string('{$colName}')->nullable();\n";
                    } elseif (str_contains($colType, 'bigint')) {
                        $migrationContent .= "            \$table->bigInteger('{$colName}')->nullable();\n";
                    } elseif (str_contains($colType, 'int')) {
                        $migrationContent .= "            \$table->integer('{$colName}')->nullable();\n";
                    } elseif (str_contains($colType, 'timestamp')) {
                        $migrationContent .= "            \$table->timestamp('{$colName}')->nullable();\n";
                    } elseif (str_contains($colType, 'text') || str_contains($colType, 'mediumtext')) {
                        $migrationContent .= "            \$table->text('{$colName}')->nullable();\n";
                    } elseif (str_contains($colType, 'enum')) {
                        preg_match("/enum\((.*)\)/i", $colType, $enumMatch);
                        $enumValues = str_replace("'", "", $enumMatch[1] ?? '');
                        $migrationContent .= "            \$table->enum('{$colName}', [{$enumValues}])->nullable();\n";
                    } else {
                        $migrationContent .= "            \$table->string('{$colName}')->nullable();\n";
                    }
                }
            }

            $migrationContent .= "        });\n    }\n\n    public function down(): void {\n        Schema::dropIfExists('{$tableName}');\n    }\n};";

            File::put($migrationFile, $migrationContent);
            $this->info("Migration untuk tabel {$tableName} berhasil dibuat.");

            // === Generate Model ===
            $modelName = \Illuminate\Support\Str::studly(\Illuminate\Support\Str::singular($tableName));
            $modelFile = app_path("Models/{$modelName}.php");

            $fillable = [];
            foreach (explode(",\n", $columns) as $columnDef) {
                if (preg_match('/`(\w+)`/', trim($columnDef), $colMatch)) {
                    $colName = $colMatch[1];
                    if ($colName !== 'id' && $colName !== 'created_at' && $colName !== 'updated_at') {
                        $fillable[] = "'$colName'";
                    }
                }
            }

            $modelContent = "<?php\n\nnamespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Factories\\HasFactory;\nuse Illuminate\\Database\\Eloquent\\Model;\n\nclass {$modelName} extends Model\n{\n    use HasFactory;\n\n    protected \$fillable = [\n        ".implode(",\n        ", $fillable)."\n    ];\n}\n";

            File::put($modelFile, $modelContent);
            $this->info("Model {$modelName} berhasil dibuat.");
        }
    }
}
