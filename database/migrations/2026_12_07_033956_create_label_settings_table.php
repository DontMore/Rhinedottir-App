<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('label_settings', function (Blueprint $table) {
            $table->id();
            $table->string('organization_guid')->nullable(); // NULL = global setting
            $table->string('paper_width')->default('100'); // dalam mm
            $table->string('paper_height')->default('50'); // dalam mm
            $table->string('orientation')->default('landscape'); // landscape atau portrait
            $table->decimal('margin_top', 5, 2)->default(5.0); // mm
            $table->decimal('margin_bottom', 5, 2)->default(5.0); // mm
            $table->decimal('margin_left', 5, 2)->default(5.0); // mm
            $table->decimal('margin_right', 5, 2)->default(5.0); // mm
            $table->integer('labels_per_row')->default(1); // jumlah label per baris (untuk A4)
            $table->integer('labels_per_column')->default(1); // jumlah label per kolom (untuk A4)
            $table->decimal('gap_horizontal', 5, 2)->default(2.0); // jarak antar label horizontal (mm)
            $table->decimal('gap_vertical', 5, 2)->default(2.0); // jarak antar label vertikal (mm)
            $table->boolean('show_border')->default(true); // tampilkan border label
            $table->boolean('show_qr')->default(true); // tampilkan QR code
            $table->boolean('show_logo')->default(true); // tampilkan logo
            $table->string('logo_path')->nullable(); // path logo custom
            $table->integer('qr_size')->default(80); // ukuran QR code dalam pixel
            $table->integer('font_size')->default(10); // ukuran font default
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('label_settings');
    }
};