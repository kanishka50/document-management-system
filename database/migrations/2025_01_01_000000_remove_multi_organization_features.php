<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveMultiOrganizationFeatures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Remove parent_id and subscription columns from users table
        if (Schema::hasColumn('users', 'parent_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        if (Schema::hasColumn('users', 'subscription')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('subscription');
            });
        }

        if (Schema::hasColumn('users', 'subscription_expire_date')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('subscription_expire_date');
            });
        }

        // Remove parent_id from documents table
        if (Schema::hasColumn('documents', 'parent_id')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from settings table
        if (Schema::hasColumn('settings', 'parent_id')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from categories table
        if (Schema::hasColumn('categories', 'parent_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from sub_categories table if it exists
        if (Schema::hasTable('sub_categories') && Schema::hasColumn('sub_categories', 'parent_id')) {
            Schema::table('sub_categories', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from tags table if it exists
        if (Schema::hasTable('tags') && Schema::hasColumn('tags', 'parent_id')) {
            Schema::table('tags', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from contacts table
        if (Schema::hasColumn('contacts', 'parent_id')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from notice_boards table
        if (Schema::hasColumn('notice_boards', 'parent_id')) {
            Schema::table('notice_boards', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from notifications table
        if (Schema::hasColumn('notifications', 'parent_id')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from reminders table
        if (Schema::hasColumn('reminders', 'parent_id')) {
            Schema::table('reminders', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from share_documents table
        if (Schema::hasColumn('share_documents', 'parent_id')) {
            Schema::table('share_documents', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Remove parent_id from roles table
        if (Schema::hasColumn('roles', 'parent_id')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->dropColumn('parent_id');
            });
        }

        // Drop subscription-related tables
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('package_transactions');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('coupon_histories');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // This migration is not reversible as it removes data structure
        // If you need to rollback, restore from backup
    }
}