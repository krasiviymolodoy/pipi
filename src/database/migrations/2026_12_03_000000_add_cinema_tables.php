<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Флаг админа у пользователя
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false);
            });
        }

        // 2. Цена билета у сеанса
        if (! Schema::hasColumn('movie_sessions', 'price')) {
            Schema::table('movie_sessions', function (Blueprint $table) {
                $table->unsignedInteger('price')->default(350);
            });
        }

        // 3. Билеты
        if (! Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('session_id')->constrained('movie_sessions')->cascadeOnDelete();
                $table->unsignedSmallInteger('seat_row')->default(1);
                $table->unsignedSmallInteger('seat_col')->default(1);
                $table->unsignedInteger('price')->default(350);
                $table->string('payment', 16)->default('card');
                $table->string('status', 16)->default('active');
                $table->timestamps();

                $table->index(['session_id', 'status']);
            });
        } else {
            Schema::table('tickets', function (Blueprint $table) {
                if (! Schema::hasColumn('tickets', 'seat_row')) $table->unsignedSmallInteger('seat_row')->default(1);
                if (! Schema::hasColumn('tickets', 'seat_col')) $table->unsignedSmallInteger('seat_col')->default(1);
                if (! Schema::hasColumn('tickets', 'price'))    $table->unsignedInteger('price')->default(350);
                if (! Schema::hasColumn('tickets', 'payment'))  $table->string('payment', 16)->default('card');
                if (! Schema::hasColumn('tickets', 'status'))   $table->string('status', 16)->default('active');
            });
        }

        // 4. Схема зала: в halls.stat_chair должен лежать {"rows":..,"cols":..}
        if (Schema::hasTable('halls') && Schema::hasColumn('halls', 'stat_chair')) {
            $halls = DB::table('halls')->get();

            foreach ($halls as $hall) {
                $schema = json_decode((string) $hall->stat_chair, true);

                $ok = is_array($schema) && isset($schema['rows'], $schema['cols']);
                if ($ok) {
                    continue;
                }

                DB::table('halls')->where('id', $hall->id)->update([
                    'stat_chair' => json_encode(['rows' => 8, 'cols' => 12]),
                ]);
            }
        }

        // 5. Первого пользователя делаем админом, чтобы было кому зайти в админку
        $firstUser = DB::table('users')->orderBy('id')->first();
        if ($firstUser) {
            DB::table('users')->where('id', $firstUser->id)->update(['is_admin' => true]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');

        if (Schema::hasColumn('movie_sessions', 'price')) {
            Schema::table('movie_sessions', fn (Blueprint $t) => $t->dropColumn('price'));
        }

        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
        }
    }
};