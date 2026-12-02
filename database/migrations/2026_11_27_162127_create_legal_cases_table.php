<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('slug')->unique()->comment('URL-код кейса');
            $table->string('category')->comment('Рубрика, например «Судебная практика · Лизинг»');
            $table->text('title')->comment('Заголовок (H1)');
            $table->text('subtitle')->nullable()->comment('Подзаголовок');
            $table->text('excerpt')->comment('Лид-аннотация');
            $table->string('case_number')->nullable()->comment('Номер дела, например А40-169730/2025');
            $table->string('court')->nullable()->comment('Суд или орган');
            $table->date('decision_date')->nullable()->comment('Дата решения');
            $table->decimal('result_amount', 15, 2)->nullable()->comment('Итоговая сумма результата');
            $table->json('content')->comment('Основной текст: массив блоков {title, title_type, text}');
            $table->json('results')->nullable()->comment('Цифры блока «Итог»: массив {value, label}');
            $table->text('cta_title')->nullable()->comment('Вопрос CTA-блока');
            $table->text('cta_text')->nullable()->comment('Текст CTA-блока');
            $table->text('disclaimer')->nullable()->comment('Дисклеймер');
            $table->boolean('is_published')->default(false)->comment('Опубликован ли кейс');
            $table->unsignedInteger('sort_order')->default(0)->comment('Порядок сортировки');

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
