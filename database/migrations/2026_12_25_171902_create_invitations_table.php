<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users_admin', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('whatsapp'); // Nomor WA Admin untuk menerima OTP Fonnte
            $table->timestamps();
        });

        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // Link unik: domain.com/login/budi-siti
            $table->string('couple_name'); // Format: "Pria & Wanita"
            $table->string('password_encrypted'); // Disimpan agar admin bisa melihat via OTP
            $table->string('design_template')->default('template-1');
            $table->date('expires_at');
            
            // Data Pengantin
            $table->string('groom_full_name')->nullable();
            $table->string('groom_nickname')->nullable();
            $table->string('bride_full_name')->nullable();
            $table->string('bride_nickname')->nullable();
            
            // Toggle & Keterangan Orang Tua
            $table->boolean('show_parents')->default(false);
            $table->string('groom_child_order')->nullable();
            $table->string('groom_father')->nullable();
            $table->string('groom_mother')->nullable();
            $table->string('bride_child_order')->nullable();
            $table->string('bride_father')->nullable();
            $table->string('bride_mother')->nullable();
            
            // Toggle & Galeri
            $table->boolean('show_gallery')->default(false);
            $table->json('gallery_images')->nullable();
            
            // Toggle & Lokasi Google Maps
            $table->boolean('show_maps')->default(true);
            $table->text('maps_embed_code')->nullable(); // Kode titik lokasi / iframe / lat,lng
            
            // Toggle Komentar
            $table->boolean('show_comments')->default(true);
            
            // Toggle & Gift (Bank / E-Wallet JSON array)
            $table->boolean('show_gifts')->default(false);
            $table->json('gifts_data')->nullable();
            
            $table->timestamps();
        });

        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            $table->string('code', 6);
            $table->string('action_type'); // reveal_password, edit_customer, delete_customer
            $table->unsignedBigInteger('target_id')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
            $table->string('name'); // Bisa inisial / anonim
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('comments');
        Schema::dropIfExists('otps');
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('users_admin');
    }
};