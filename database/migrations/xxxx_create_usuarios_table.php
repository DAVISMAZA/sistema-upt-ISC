public function up(): void
{
    Schema::create('usuarios', function (Blueprint $table) {
        $table->id(); // [cite: 61]
        $table->string('nombre'); // [cite: 62]
        $table->string('email')->unique(); // [cite: 63]
        $table->timestamps(); // [cite: 64]
    });
}
