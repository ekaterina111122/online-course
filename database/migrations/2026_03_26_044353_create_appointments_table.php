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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            
            // Связь с учеником (пользователь с ролью student)
            $table->foreignId('student_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->comment('Ученик, который записывается');
            
            // Связь с репетитором (пользователь с ролью tutor)
            $table->foreignId('tutor_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->comment('Репетитор, к которому записываются');
            
            // Связь с курсом
            $table->foreignId('course_id')
                ->constrained('courses')
                ->onDelete('cascade')
                ->comment('Курс, на который записываются');
            
            // Связь с доступом к курсу (для проверки активной подписки)
            $table->foreignId('course_access_id')
                ->nullable()
                ->constrained('course_access')
                ->onDelete('set null')
                ->comment('Ссылка на запись о доступе к курсу');
            
            // Временные поля
            $table->timestamp('appointment_date')
                ->comment('Дата и время занятия');
            
            $table->integer('duration_minutes')
                ->default(60)
                ->comment('Длительность занятия в минутах');
            
            // Статус записи
            $table->enum('status', [
                'pending',
                'confirmed',    // Подтверждена
                'completed',    // Завершена
                'cancelled',    // Отменена
            ])->default('pending')->comment('Статус записи');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};