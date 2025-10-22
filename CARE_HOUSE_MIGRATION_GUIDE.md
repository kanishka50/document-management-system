# Care House Migration Guide

## Overview
This project has been successfully converted from a multi-organization document management system to a single care house system with simplified roles.

## Changes Made

### 1. Database Structure
- **Migration Created**: `database/migrations/2025_01_01_000000_remove_multi_organization_features.php`
- **Removed**: `parent_id` columns from all tables
- **Removed**: `subscription` and `subscription_expire_date` from users table
- **Dropped**: subscription-related tables (subscriptions, package_transactions, coupons, coupon_histories)

### 2. User Roles Simplified
**Old Roles**: Super Admin, Owner, Manager, Employee, Client
**New Roles**: Admin, Employee, Client

#### Admin (Care House Administrator)
- Full system access
- User management
- All document management features
- System settings
- Default login: `admin@carehouse.com` / `password123`

#### Employee (Staff Members)
- Full document management for work
- Can create, edit, share documents
- Category and tag management
- Contact management
- Reminders and notifications
- Default login: `staff@carehouse.com` / `password123`

#### Client (Patients/Residents)
- View-only access to assigned documents
- Can download their documents
- Basic account settings
- Can add comments on their documents
- Default login: `patient@carehouse.com` / `password123`

### 3. Removed Features
- ✅ Multi-organization support
- ✅ Subscription management
- ✅ Payment gateways (Stripe, PayPal, Paystack, Flutterwave)
- ✅ Coupon system
- ✅ Organization registration
- ✅ Pricing packages

### 4. Preserved Features
- ✅ Document management (create, edit, delete, share)
- ✅ Document categories and tags
- ✅ Document history and versioning
- ✅ Document sharing with users
- ✅ Comments on documents
- ✅ Reminders and notifications
- ✅ Contact management
- ✅ User management (simplified)
- ✅ Email notifications
- ✅ File upload/download
- ✅ Search and filtering
- ✅ 2FA authentication

## Installation Steps

### 1. Run Database Migration
```bash
php artisan migrate
```

### 2. Seed New Role Structure
```bash
php artisan db:seed --class=CareHouseRoleSeeder
```

### 3. Update Composer Dependencies
```bash
composer update
```

### 4. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## Testing Core Features

### Document Management Test
1. Login as Admin: `admin@carehouse.com` / `password123`
2. Create a new document category
3. Create a new document
4. Upload a file to the document
5. Share the document with an employee
6. Add a comment to the document
7. Create a reminder for the document

### User Management Test
1. Login as Admin
2. Create a new employee user
3. Create a new client user
4. Test role permissions

### Client Access Test
1. Login as Client: `patient@carehouse.com` / `password123`
2. Verify can only see assigned documents
3. Verify cannot create/edit documents
4. Verify can add comments

## File Changes Summary

### Modified Files
- `app/Models/User.php` - Removed subscription logic
- `app/Helper/helper.php` - Updated parentId() function, removed subscription functions
- `routes/web.php` - Removed subscription/payment routes
- `composer.json` - Removed payment gateway dependencies
- All controllers - Removed parent_id filtering

### Removed Files
- `app/Models/Subscription.php`
- `app/Models/PackageTransaction.php`
- `app/Models/Coupon.php`
- `app/Models/CouponHistory.php`
- `app/Http/Controllers/SubscriptionController.php`
- `app/Http/Controllers/PaymentController.php`
- `app/Http/Controllers/CouponController.php`

### New Files
- `database/migrations/2025_01_01_000000_remove_multi_organization_features.php`
- `database/seeders/CareHouseRoleSeeder.php`

## Configuration Updates

### Environment Settings
Update `.env` file:
```env
APP_NAME="Care House Management System"
```

### Settings to Disable
- Landing page registration
- Pricing features
- Payment settings

## Important Notes

1. **Backup**: Ensure you have a complete database backup before running migrations
2. **Testing**: Test all core features after migration
3. **User Access**: All existing users will need role reassignment
4. **Documents**: All existing documents remain accessible
5. **Settings**: Review system settings for care house specific configuration

## Support & Maintenance

The system now focuses on:
- Patient/resident document management
- Staff collaboration
- Care plan tracking
- Medical record management
- Family access to care information

All subscription and payment-related features have been completely removed, creating a clean, single-organization care house management system.