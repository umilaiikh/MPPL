<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('homestays', function (Blueprint $t) { $t->index(['district','status']); $t->index('owner_id'); });
        Schema::table('reservations', function (Blueprint $t) { $t->index(['status','check_in','check_out']); $t->index('agent_id'); $t->index('created_by'); });
        Schema::table('payments', function (Blueprint $t) { $t->index(['status','due_date']); });
        Schema::table('users', function (Blueprint $t) { $t->index(['role','district','is_active']); });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) { $t->dropIndex(['role','district','is_active']); });
        Schema::table('payments', function (Blueprint $t) { $t->dropIndex(['status','due_date']); });
        Schema::table('reservations', function (Blueprint $t) { $t->dropIndex(['status','check_in','check_out']); $t->dropIndex(['agent_id']); $t->dropIndex(['created_by']); });
        Schema::table('homestays', function (Blueprint $t) { $t->dropIndex(['district','status']); $t->dropIndex(['owner_id']); });
    }
};
