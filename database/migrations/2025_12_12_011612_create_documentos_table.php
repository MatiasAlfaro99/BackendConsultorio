public function up(): void
    {
        // 1. CREAR LA TABLA DE DOCUMENTOS
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            
            // Datos del Archivo
            $table->string('nombre'); // Nombre legible
            $table->string('ruta_archivo')->unique(); // Ruta donde se guarda en el disco
            $table->string('categoria')->nullable(); // Ej: Reglamentos, Formatos RRHH
            $table->string('tipo_mime'); // Tipo de archivo (application/pdf, etc.)
            
            // Auditoría (Quién lo subió)
            $table->foreignId('subido_por_id')->constrained('users');
            
            $table->timestamps();
        });
    }
