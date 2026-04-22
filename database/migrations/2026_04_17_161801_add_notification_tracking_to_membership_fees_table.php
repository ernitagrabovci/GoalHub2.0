<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_fees', function (Blueprint $table) {
            // Tracks when the first notification was sent (day after due_date — grace starts)
            $table->timestamp('notified_grace_at')->nullable()->after('document_path');
            // Tracks when the second notification was sent (after grace period exceeded — overdue)
            $table->timestamp('notified_overdue_at')->nullable()->after('notified_grace_at');
        });
    }

    public function down(): void
    {
        Schema::table('membership_fees', function (Blueprint $table) {
            $table->dropColumn(['notified_grace_at', 'notified_overdue_at']);
        });
    }
};
