        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;


        return new class extends Migration
        {
            /**
             * Run the migrations.
             */
            public function up(): void
            {
                Schema::create('pelicula_persona', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('pelicula_id')->constrained('peliculas')->cascadeOnDelete();
                    $table->foreignId('persona_id')->constrained('personas')->cascadeOnDelete();
                    $table->timestamps();
                    $table->unique(['pelicula_id', 'persona_id']);
                });
            }

            /**
             * Reverse the migrations.
             */
            public function down(): void
            {
                Schema::dropIfExists('pelicula_persona');
            }
        };
