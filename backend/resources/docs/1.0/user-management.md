# Complete User Management & Role System Guide

Comprehensive guide to Stockly's user management, roles, and permission system.

## Overview

Stockly implements a sophisticated multi-level permission system that combines:
1. **Role-Based Access Control (RBAC)** - What users can do
2. **Branch-Level Scoping** - Where users can do it
3. **Feature Toggles** - What features are enabled

This system ensures security, flexibility, and proper data isolation across companies, branches, and users.

## Understanding the Permission Hierarchy

### Three-Layer Security Model

```
Layer 1: Company-Level Features
├── POS (Point of Sale)
├── Supplies Management
└── Reports & Analytics

Layer 2: Role Permissions
├── create_sale, edit_sale, view_sales
├── create_product, edit_product, view_products
├── adjust_stock, transfer_stock, view_stock
└── manage_users, access_admin, etc.

Layer 3: Data Access Level
├── view_all_data (Super Admin only)
├── view_company_data (Company Admin, Manager)
└── view_branch_data (Cashier, Inventory Staff)
```

## System-Level Administrative Roles

### 1. Super Administrator

**Purpose**: System-wide maintenance and administration

**Access Scope**: All companies, all branches, all data

**Key Permissions**:
- Full system configuration access
- Company management (create, edit, disable, delete)
- User management across all companies
- Global feature toggles
- System monitoring and audit logs
- All permissions in the system (100+ permissions)
- Database and system maintenance access

**Use Cases**:
- Setting up new company accounts
- System troubleshooting and maintenance
- Global configuration changes
- User access management across companies
- Monitoring system health and performance
- Managing licenses and subscriptions

**Typical Users**: System administrators, hosting administrators

### 2. Support Administrator

**Purpose**: Customer support and troubleshooting

**Access Scope**: Read-only access to all companies for support purposes

**Key Permissions**:
- View all products, sales, stock, and supplies
- View all reports across all companies
- Access user management for support tasks
- View company and branch configurations
- Diagnostic access for troubleshooting
- No ability to modify settings or data
- Can view audit logs and activity history

**Restricted Actions**:
- Cannot create, edit, or delete data
- Cannot modify company or user settings
- Cannot toggle features
- Cannot manage roles or permissions
- Cannot access financial data for transactions

**Use Cases**:
- Helping users with system issues
- Investigating data discrepancies
- Providing technical support
- Training users on features
- Debugging permission issues

**Typical Users**: Customer support staff, technical support team

### 3. Company Administrator (Company-Level)

**Purpose**: Company-wide administration and management

**Access Scope**: Their entire company, all branches within company

**Key Permissions**:
- **All operational permissions** within their company
- User management (add, edit, remove users)
- Role management (assign, modify, create custom roles)
- Permission management
- Feature toggles (enable/disable POS, Supplies, Reports)
- Branch management (create, edit, delete branches)
- Company settings configuration
- Product tax category management
- All report types and analytics
- Access to documentation
- Can manage their own profile and settings

**Management Capabilities**:
- Create and manage custom roles
- Assign users to branches
- Enable/disable company features
- Configure company-wide settings
- Set up multiple branches
- View all data across all company branches
- Manage product categories

**Protection Rules**:
- Cannot be deleted
- Cannot have permissions reduced
- Cannot be locked out by other admins
- Auto-assigned when company is created

**Use Cases**:
- Company management and setup
- User onboarding and training
- Configuration and customization
- Branch establishment and management
- Overall company operations oversight

**Typical Users**: Business owners, general managers, company administrators

## Company-Level Operational Roles

### 4. Manager Role

**Purpose**: Daily operations management and team leadership

**Access Scope**: Assigned branch(es) or company-wide (based on assignment)

**Complete Permissions List**:

**POS Operations**:
- `create_sale` - Process new sales transactions
- `edit_sale` - Modify existing sales (corrections, updates)
- `delete_sale` - Remove sales records
- `view_sales` - View complete sales history
- `refund_sale` - Process refunds and returns

**Product Management**:
- `create_product` - Add new products to catalog
- `edit_product` - Modify product information
- `delete_product` - Remove products
- `view_products` - Browse and search product catalog
- `manage_product_prices` - Set and update pricing

**Product Tax Categories**:
- `create_product_tax_category` - Create tax categories
- `edit_product_tax_category` - Modify tax rates
- `delete_product_tax_category` - Remove categories
- `view_product_tax_categories` - View all tax settings

**Supply Management**:
- `create_supply` - Record incoming supplies
- `edit_supply` - Modify supply records
- `delete_supply` - Remove supply entries
- `view_supplies` - View supply history

**Stock Operations**:
- `adjust_stock` - Correct inventory levels
- `transfer_stock` - Move inventory between branches
- `view_stock` - Check current stock levels
- `view_stock_movements` - Complete inventory history

**Reports & Analytics**:
- `view_sales_reports` - Sales performance analytics
- `view_stock_reports` - Inventory reports
- `view_financial_reports` - Financial analysis

**User Management**:
- `manage_users` - Add, edit, assign users within scope

**Documentation**:
- `view_documentation` - Access help documentation

**Data Access**:
- `view_company_data` or `view_branch_data` (based on assignment)

**Typical Responsibilities**:
- Oversee daily operations
- Manage staff and schedules
- Handle customer service issues
- Review and approve transactions
- Monitor inventory levels
- Generate and review reports
- Train and supervise staff
- Handle refunds and special transactions

**Use Cases**:
- Store managers
- Operations managers
- Branch managers
- Shift supervisors

### 5. Cashier Role

**Purpose**: Customer-facing transactions and POS operations

**Access Scope**: Assigned branch only

**Complete Permissions List**:

**POS Operations**:
- `create_sale` - Process customer transactions
- `view_sales` - View their sales history

**Data Access**:
- `view_branch_data` - Access only their branch data

**View Permissions**:
- `view_products` - Browse product catalog to find items
- `view_stock` - Check availability of products

**Restricted Actions**:
- Cannot edit or delete sales
- Cannot process refunds (requires manager approval)
- Cannot modify products or inventory
- Cannot access reports (except their own sales)
- Cannot manage users
- Cannot view other branches' data

**Typical Responsibilities**:
- Process customer transactions
- Handle payments (cash, card, mobile money)
- Print receipts
- Answer product questions
- Check product availability
- Provide customer service
- Maintain cash drawer accuracy

**Best Practices for Cashiers**:
1. Always verify product availability before sale
2. Double-check prices before confirming
3. Handle returns and refunds through manager
4. Keep receipts for all transactions
5. Report discrepancies immediately
6. Maintain professional customer service

**Use Cases**:
- Point-of-sale staff
- Customer service representatives
- Sales associates

### 6. Inventory Staff Role

**Purpose**: Inventory and product catalog management

**Access Scope**: Assigned branch only

**Complete Permissions List**:

**Product Management**:
- `create_product` - Add new products
- `edit_product` - Update product information
- `delete_product` - Remove discontinued items
- `view_products` - Browse product catalog
- `manage_product_prices` - Set pricing

**Product Tax Categories**:
- `create_product_tax_category` - Add tax categories
- `edit_product_tax_category` - Update tax rates
- `delete_product_tax_category` - Remove categories
- `view_product_tax_categories` - View tax settings

**Supply Management**:
- `create_supply` - Record incoming supplies
- `edit_supply` - Modify supply records
- `delete_supply` - Remove entries
- `view_supplies` - View receiving history

**Stock Operations**:
- `adjust_stock` - Correct inventory levels
- `transfer_stock` - Move stock between branches
- `view_stock` - Check current quantities
- `view_stock_movements` - Track all movements

**Restricted Actions**:
- Cannot process sales transactions
- Cannot access sales reports or analytics
- Cannot manage users
- Cannot view financial data
- Cannot access other branches

**Typical Responsibilities**:
- Maintain product catalog accuracy
- Receive and record incoming supplies
- Perform physical stock counts
- Adjust inventory discrepancies
- Update product information
- Manage product images and descriptions
- Organize warehouse or storage area
- Transfer stock between locations

**Inventory Tasks**:
1. Receive incoming shipments
2. Verify quantities against purchase orders
3. Enter supply records into system
4. Adjust stock when discrepancies found
5. Transfer inventory to other branches as needed
6. Maintain organized product catalog
7. Update prices and product information

**Use Cases**:
- Warehouse staff
- Stock clerks
- Inventory managers
- Product catalog administrators

## Permission Categories Explained

### POS Category Permissions
Allows users to manage sales transactions:
- `create_sale` - Essential for cashiers and managers
- `edit_sale` - For corrections and adjustments
- `delete_sale` - For voiding transactions
- `view_sales` - Read-only access to sales history
- `refund_sale` - Process refunds and returns

### Product Category Permissions
Controls product catalog management:
- `create_product` - Add items to catalog
- `edit_product` - Update product information
- `delete_product` - Remove items
- `view_products` - Browse catalog (all users)
- `manage_product_prices` - Set pricing and discounts

### Tax Category Permissions
Manage tax settings:
- `create_product_tax_category` - Add tax categories
- `edit_product_tax_category` - Modify tax rates
- `delete_product_tax_category` - Remove categories
- `view_product_tax_categories` - View tax settings

### Supply Category Permissions
Controls incoming inventory:
- `create_supply` - Record supplies received
- `edit_supply` - Modify supply records
- `delete_supply` - Remove incorrect entries
- `view_supplies` - View receiving history

### Stock Category Permissions
Manages inventory levels:
- `adjust_stock` - Correct inventory counts
- `transfer_stock` - Move between branches
- `view_stock` - Check quantities (all users)
- `view_stock_movements` - Complete history

### Reports Category Permissions
Controls analytics access:
- `view_sales_reports` - Sales analytics
- `view_stock_reports` - Inventory reports
- `view_financial_reports` - Financial analysis

### Admin Category Permissions
System administration:
- `access_admin` - Access admin features
- `manage_branches` - Create/edit branches
- `toggle_features` - Enable/disable features
- `manage_role_permissions` - Configure roles
- `view_documentation` - Access help

### Users Category Permissions
- `manage_users` - Add, edit, remove users

### Data Access Permissions
Determines data visibility:
- `view_all_data` - All companies (Super Admin)
- `view_company_data` - All company branches
- `view_branch_data` - Specific branch only

## Adding and Managing Users

### Creating a New User

**Steps** (for Company Admin or Manager with permissions):

1. Navigate to **Users** section in admin panel
2. Click **Add User** button
3. Fill in user details:
   - **Name**: Full legal name
   - **Email**: Valid email address
   - **Phone**: Contact number
   - **Branch**: Assign to specific branch
4. Select appropriate role:
   - Manager, Cashier, or Inventory Staff
5. Set initial password (user will be required to change)
6. Choose data access level
7. Click **Create User**

**Best Practices**:
- Use clear, identifiable names
- Assign users to appropriate branches only
- Start with least privilege, add as needed
- Enable email notifications for account creation

### Assigning Permissions

**For Company Admins**:

1. Go to **Roles & Permissions**
2. Select the role to modify
3. Enable/disable specific permissions
4. Save changes
5. Changes apply immediately

**Permission Assignment**:
- Assign permissions based on job functions
- Follow principle of least privilege
- Review permissions periodically
- Document any custom permissions

### Branch Assignment

**Single Branch User**:
- Assigned to one specific branch
- Can only view/access that branch's data
- Perfect for cashiers and specialized staff

**Multi-Branch User**:
- Assigned to multiple branches
- Can switch between branches
- Managers often need this access

**Company-Wide Access**:
- Can access all branches in company
- Reserved for Company Admins and key managers
- Useful for oversight and reporting

## Role Management Best Practices

### Principle of Least Privilege
- Give users only permissions they need for their job
- Review permissions regularly
- Remove unnecessary permissions
- Create custom roles for specific needs

### Regular Audits
- Review user access quarterly
- Check for users with excessive permissions
- Verify branch assignments are correct
- Monitor for inactive accounts

### User Onboarding
1. Assign appropriate role during setup
2. Provide role-specific training
3. Grant minimal initial permissions
4. Monitor initial usage
5. Adjust permissions as needed

### Security Considerations
- Never share user accounts
- Use strong passwords
- Enable two-factor authentication (if available)
- Regularly review access logs
- Disable inactive accounts promptly
- Train users on security best practices

## Feature Toggle System

Companies can enable/disable features:

### POS Feature Toggle
When enabled:
- Users can create and process sales
- Sales reports become available
- Refund capabilities activated
- Receipt printing enabled

When disabled:
- No sales can be processed
- All POS permissions are blocked
- Useful for inventory-only companies

### Supplies Feature Toggle
When enabled:
- Supply management features available
- Receiving capabilities activated
- Supply reports accessible

When disabled:
- Supply features hidden
- Only stock adjustments possible

### Reports Feature Toggle
When enabled:
- All report types available
- Analytics dashboard active
- Export capabilities enabled

When disabled:
- Reports hidden from view
- Analytics features unavailable
- Users focus on operational tasks

## Troubleshooting Access Issues

### "Permission Denied" Errors

**Common Causes**:
1. User lacks required permission
2. Feature toggle disabled
3. Branch assignment incorrect
4. Role permissions changed

**Solutions**:
1. Check user's role and permissions
2. Verify feature is enabled for company
3. Confirm branch assignment
4. Review permission history

### Cannot Access Branch Data

**Possible Reasons**:
1. User assigned to different branch
2. Company admin needs to update assignment
3. Data access permission level incorrect

**Actions**:
1. Contact company administrator
2. Request branch access update
3. Verify role includes proper data access

### Missing Features

**Check**:
1. Is feature toggle enabled?
2. Does user have permission for feature?
3. Is user's role correct?
4. Has company subscription changed?

**Resolution**:
- Contact company administrator
- Review feature toggle settings
- Verify user permissions
- Check company subscription status

## Documentation Access

All authenticated users with `view_documentation` permission can access this help documentation. This permission is granted to:
- All system administrators
- Company administrators
- Managers
- Any custom role that includes this permission

Access the documentation through the user menu in the admin panel or directly at `/docs`.