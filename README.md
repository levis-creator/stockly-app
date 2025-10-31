Stockly – Multi-Shop Inventory & POS System

Version: 1.0
Backend Framework: Laravel 12
Frontend Client: Flutter
Admin Panel: Filament
Database: PostgreSQL
Architecture: Clean Architecture / DDD

1. Overview

Stockly is a multi-shop inventory, POS, and supply management system designed for scalability, maintainability, and flexibility. It supports:

Multi-tenancy (companies with or without branches)

Inventory tracking and stock management

POS with barcode/QR code scanning

Branch-specific pricing and stock

Tax & discount handling (Kenya VAT)

Role-based authentication for Flutter users

Admin access via Filament panel

Company-level feature toggles

Role-based permission toggles

Product and company image uploads

2. Architecture

Stockly follows Clean Architecture / Domain-Driven Design:

app/
├─ Domain/          → Entities, Repositories, Rules
├─ Application/     → Use Cases & Services
├─ Infrastructure/  → Eloquent Repositories, Storage & External Services
├─ Interfaces/      → HTTP Controllers, Requests, Resources
├─ Providers/       → DomainServiceProvider


Domain Layer: Core entities (Product, Supply, Sale, StockMovement, Company, Branch, User, Admin)

Application Layer: Use cases for CRUD, sales, stock, notifications, feature toggles

Infrastructure Layer: Database, file storage, barcode/QR services

Interfaces Layer: API & Filament controllers

3. Authentication & Authorization
User Type	Guard	Authentication	Authorization
Flutter App Users	sanctum	API tokens	Roles (cashier, manager, etc.) via spatie/permission
Admins (Filament)	filament	Email/password	Super Admin / Admin roles via roles table

Super admin seeded via .env

Users assigned to company + branch (optional)

4. Database Schema
Core Tables
Table	Description
companies	Company info, currency, logo, branch-less support
branches	Branch info (nullable for branch-less companies)
users	Staff for POS (assigned to company/branch)
products	Products with SKU, barcode, tax category, active flag
product_images	Multiple images per product, one main
product_branch_price	Branch-specific pricing
branch_stock	Stock quantities per branch or company-level
supplies	Supplies with quantity, cost, reorder level
supply_categories	Optional categories for supplies
admins	Super/admin users for Filament
roles	Admin roles (super_admin, support_admin)
permissions	Permissions for role-based access
role_permission	Pivot table for role-permission assignments
sales	Sales transactions, total, discount, tax, branch, user
sale_items	Individual products sold
stock_movements	Tracks stock changes
activity_logs	Tracks CRUD actions, sales, and system activities
notifications	Optional notifications for low stock, alerts
company_features	Toggleable features per company (pos, supplies, reports)

Primary keys: UUIDs

Soft deletes for recoverable entities

Branch_id nullable for branch-less companies

5. Features

Multi-shop, multi-branch (branch-less support)

Branch-specific pricing & stock

POS with barcode / QR code

Tax & discount support (Kenya VAT)

Product images & company logos

Supply management & reorder alerts

Audit logs and stock movements

Notifications (low stock, alerts)

Company-level feature toggles (POS, supplies, reports, etc.)

Role-based permission toggles for fine-grained access control

6. Filament Admin Panel

CRUD for Admins, Roles, Permissions, Companies, Branches, Products, Supplies, Sales, Stock Movements, Activity Logs

Integrated feature toggles in CompanyResource

Integrated role permission toggles in RoleResource

File uploads for product images and company logos

Dashboard analytics: sales, stock alerts, low inventory, active branches

7. API Endpoints
Authentication
Method	Endpoint	Description
POST	/api/v1/auth/login	Login user (returns token)
POST	/api/v1/auth/logout	Logout user
Products
Method	Endpoint	Description
GET	/api/v1/products	List products (paginated)
GET	/api/v1/products/{id}	Product details
POST	/api/v1/products	Create product
PUT	/api/v1/products/{id}	Update product
DELETE	/api/v1/products/{id}	Soft delete product
POST	/api/v1/products/{id}/images	Upload product images
Supplies
Method	Endpoint	Description
GET	/api/v1/supplies	List supplies
POST	/api/v1/supplies	Create supply
PUT	/api/v1/supplies/{id}	Update supply
DELETE	/api/v1/supplies/{id}	Soft delete supply
Sales & POS
Method	Endpoint	Description
POST	/api/v1/sales	Create sale
GET	/api/v1/sales	List sales
GET	/api/v1/sales/{id}	Sale details
Company Features
Method	Endpoint	Description
GET	/api/v1/companies/{companyId}/features	List all features for a company
POST	/api/v1/companies/{companyId}/features/{featureKey}/enable	Enable a feature
POST	/api/v1/companies/{companyId}/features/{featureKey}/disable	Disable a feature
8. Role & Permission Management

Role-based permissions with spatie/laravel-permission

Toggle permissions per role in Filament RoleResource

Example permissions: create_sale, edit_product, manage_supplies, view_reports

Middleware to enforce permissions on API & Filament routes

9. Business Logic Integration

Company-level feature toggles + role-based permissions combined:

if (!FeatureService::isFeatureEnabled($companyId, 'pos') || !auth()->user()->can('create_sale')) {
    return response()->json(['message' => 'You do not have permission to create a sale'], 403);
}


Ensures both feature and user role are validated before performing actions

10. Storage & Images

Products: multiple images per product

Companies: one logo per company (logo_url)

Storage: Laravel Storage (local dev, S3/Azure production)

Image processing: resize & optimize with intervention/image

11. Best Practices

UUIDs for PKs

Soft deletes for recoverable data

Clean Architecture / DDD separation

Service classes for reusable business logic (features, permissions, stock)

Multi-tenancy logic (company + branch)

API versioning & pagination for large datasets

Seeders for super admin, default roles, permissions, and features

Audit logs for activity tracking

12. Deployment & Scaling

PostgreSQL for production

Cloud storage for images

Feature flags allow enabling/disabling modules per company

Scalable folder structure and modular architecture

Optional caching for product and stock queries

13. Seeders

Super admin seeded from .env

Default roles: super_admin, manager, cashier

Default permissions assigned per role

Default features seeded for new companies

14. Future Enhancements

Multi-currency support

Integration with mobile payment systems

Advanced reporting & analytics

Real-time notifications

Optional subscription-based feature availability

15. Notes

Backend designed to work with Flutter client for POS and inventory operations

Filament Admin Panel is for super admin / company admin management

All business rules validated via services & middleware for maintainability



## License

Proprietary – All Rights Reserved. No use, copying, modification, or distribution without prior written permission. See the `LICENSE` file for details.