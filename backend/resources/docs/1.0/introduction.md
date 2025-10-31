# Welcome to Stockly Documentation

Welcome to the comprehensive Stockly inventory management system documentation. This guide provides detailed information about all features, roles, permissions, and capabilities of the system.

## About Stockly

Stockly is a powerful, multi-tenant inventory management system designed for businesses of all sizes. It provides comprehensive tools for managing products, inventory, sales, purchases, and analytics across multiple branches and locations.

### System Architecture

Stockly is built with a modern, scalable architecture featuring:
- **Multi-tenant Design**: Each company operates in its own isolated environment
- **Role-Based Access Control**: Granular permissions for different user types
- **Feature Toggles**: Enable/disable features per company
- **Multi-branch Support**: Manage multiple locations seamlessly
- **Real-time Updates**: Live inventory and sales tracking
- **Comprehensive Reporting**: Detailed analytics and insights

### Key Capabilities

- **Product Management**: Complete product catalog with variants, pricing, and categorization
- **Inventory Control**: Real-time stock tracking, adjustments, and transfers
- **Sales Processing**: Point-of-sale (POS) with receipts, refunds, and returns
- **Purchase Management**: Supplier management and purchase orders
- **Analytics Dashboard**: Profit analysis, trends, and performance metrics
- **User Administration**: Role-based access with detailed permissions
- **Multi-branch Operations**: Centralized management across locations

## System Roles Overview

Stockly implements a sophisticated role-based permission system with the following roles:

### System-Level Roles (Admin Panel)

#### 1. Super Administrator
- **Scope**: System-wide access across all companies
- **Purpose**: System maintenance and global administration
- **Capabilities**:
  - Access to all companies and their data
  - System configuration and maintenance
  - User management across all companies
  - Company management (create, edit, disable companies)
  - Global feature toggles and permissions
  - Audit logs and system monitoring
  - All permissions in the system

#### 2. Support Administrator
- **Scope**: Support access to help companies
- **Purpose**: Customer support and troubleshooting
- **Capabilities**:
  - View all company data for support purposes
  - Access to products, sales, stock, and supplies
  - View reports across all companies
  - User management capabilities
  - Diagnostic access for troubleshooting
  - No ability to modify core settings

#### 3. Company Administrator (Company-Level)
- **Scope**: Full control within their company
- **Purpose**: Company-wide administration
- **Capabilities**:
  - All permissions within their company
  - Manage users, roles, and permissions
  - Toggle company features (POS, Supplies, Reports)
  - Access all branches and data
  - Configure company settings
  - Manage product tax categories
  - View all reports and analytics
  - Branch management
  - Cannot be deleted or have reduced permissions

### Company-Level Roles (Regular Users)

#### 4. Manager
- **Scope**: Full operational management within company/branch
- **Purpose**: Daily operations and team management
- **Capabilities**:
  - POS operations (create, edit, view, refund sales)
  - Complete product management
  - Supply management (receiving, recording)
  - Stock management (adjust, transfer, view movements)
  - All report types (sales, stock, financial)
  - User management within their scope
  - Access to documentation
  - View company-wide or branch-specific data (based on assignment)

#### 5. Cashier
- **Scope**: Point-of-sale operations
- **Purpose**: Customer transactions
- **Capabilities**:
  - Create new sales transactions
  - View sales history
  - View product information and prices
  - Check stock availability
  - Print receipts
  - Process transactions at assigned branch
  - View branch-level data only
  - No product editing or inventory management
  - No user management

#### 6. Inventory Staff
- **Scope**: Inventory and product management
- **Purpose**: Stock and catalog management
- **Capabilities**:
  - Full product management (create, edit, delete)
  - Manage product prices and variants
  - Product tax category management
  - Supply management (record receiving)
  - Stock adjustments and transfers
  - View stock movements and history
  - Inventory reports
  - View branch-level data only
  - No sales or user management

## Permission System

The permission system is organized into categories:

### POS Permissions
- `create_sale` - Process new sales
- `edit_sale` - Modify existing sales
- `delete_sale` - Delete sales
- `view_sales` - View sales history
- `refund_sale` - Process refunds

### Product Permissions
- `create_product` - Add new products
- `edit_product` - Modify products
- `delete_product` - Remove products
- `view_products` - Browse product catalog
- `manage_product_prices` - Set pricing rules

### Product Tax Category Permissions
- `create_product_tax_category` - Create tax categories
- `edit_product_tax_category` - Edit tax categories
- `delete_product_tax_category` - Delete tax categories
- `view_product_tax_categories` - View tax rates

### Supply Permissions
- `create_supply` - Record incoming supplies
- `edit_supply` - Modify supply records
- `delete_supply` - Remove supply records
- `view_supplies` - View supply history

### Stock Permissions
- `adjust_stock` - Adjust inventory levels
- `transfer_stock` - Move stock between branches
- `view_stock` - Check current stock
- `view_stock_movements` - View inventory history

### Report Permissions
- `view_sales_reports` - Access sales analytics
- `view_stock_reports` - Stock reports
- `view_financial_reports` - Financial analytics

### Admin Permissions
- `access_admin` - Access admin panel features
- `manage_branches` - Manage branches
- `toggle_features` - Enable/disable company features
- `manage_role_permissions` - Configure roles
- `view_documentation` - Access help documentation

### User Management Permissions
- `manage_users` - Add, edit, assign users

### Data Access Permissions
- `view_all_data` - Access all companies (super admin only)
- `view_company_data` - Access all branches in company
- `view_branch_data` - Access only assigned branch

## Feature Toggles

Companies can enable/disable features:

### Point of Sale (POS)
Enables sales processing capabilities including:
- Creating sales transactions
- Processing payments
- Generating receipts
- Managing returns and refunds
- Real-time sales reporting

### Supplies
Enables supply chain management:
- Recording incoming supplies
- Supplier management
- Purchase tracking
- Supply history

### Reports & Analytics
Enables reporting features:
- Sales analytics
- Inventory reports
- Financial reports
- Profit analysis
- Trend visualization

## Branch Management

### Multi-Branch Architecture
- Each company can have multiple branches
- Users can be assigned to specific branches
- Inventory can be transferred between branches
- Branch-specific reporting available
- Centralized management for admins

### Branch-Level Access
- **Company Admins**: Access all branches
- **Regular Users**: Access assigned branches only
- **Super Admins**: Access all branches across all companies

## Getting Started

New users should:
1. Review their assigned role and permissions
2. Familiarize themselves with their branch assignment
3. Explore the dashboard features
4. Complete basic training (if provided)
5. Read relevant sections of this documentation

## Navigation

Use the sidebar to explore different sections:
- [Getting Started](getting-started) - Basic usage and navigation
- [Product Management](products) - Complete product guide
- [Inventory Management](inventory) - Stock control
- [Sales Processing](sales) - POS operations
- [Analytics & Reports](analytics) - Reporting features
- [User Management](user-management) - Roles and permissions detailed
- [Settings](settings) - System configuration

## Support

For assistance:
- Contact your system administrator
- Reference this documentation
- Check your role-specific permissions
- Review the FAQ sections
- Access the admin panel for system administrators

## System Requirements

- Modern web browser (Chrome, Firefox, Safari, Edge)
- Internet connection for cloud features
- Active user account with appropriate permissions
- Company and branch assignment