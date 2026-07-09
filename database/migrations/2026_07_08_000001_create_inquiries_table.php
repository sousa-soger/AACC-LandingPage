<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Stores submissions from the landing page contact/booking form.
| View them with a DB client, or quickly via tinker:
|   php artisan tinker --execute="App\Models\Inquiry::latest()->get()"
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 20);
            $table->string('service', 100);      // one of the options from config/site.php
            $table->text('message')->nullable(); // optional notes from the customer
            $table->timestamps();                // created_at tells you when it came in
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
