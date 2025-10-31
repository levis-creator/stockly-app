# 🏢 Company Seed Data Summary

## Overview
Successfully created **10 companies** with their respective admin users, roles, and regular users. Each company has its own isolated data and user management system.

## 📊 Statistics
- **Total Companies**: 10
- **Total Admin Users**: 10 (1 per company)
- **Total Regular Users**: 25 (managers, cashiers, inventory staff)
- **Total Users**: 35
- **Total Branches**: 15 (across all companies)

---

## 🏢 Companies & Users

### 1. **TechCorp Solutions**
- **Location**: Nairobi, Kenya
- **Branches**: Head Office (Nairobi CBD), Westlands Branch
- **Admin**: `admin@techcorp.com` / `TechAdmin123!`
- **Users**:
  - `manager@techcorp.com` / `Manager123!` (Manager)
  - `cashier@techcorp.com` / `Cashier123!` (Cashier)
  - `inventory@techcorp.com` / `Inventory123!` (Inventory Staff)

### 2. **RetailMax Ltd**
- **Location**: Mombasa, Kenya
- **Branches**: Main Store (Mombasa CBD), Nyali Branch
- **Admin**: `admin@retailmax.com` / `RetailAdmin123!`
- **Users**:
  - `manager@retailmax.com` / `Manager123!` (Manager)
  - `cashier@retailmax.com` / `Cashier123!` (Cashier)

### 3. **Fashion Forward**
- **Location**: Kisumu, Kenya
- **Branches**: Downtown Store (Kisumu CBD)
- **Admin**: `admin@fashionforward.com` / `FashionAdmin123!`
- **Users**:
  - `manager@fashionforward.com` / `Manager123!` (Manager)
  - `cashier@fashionforward.com` / `Cashier123!` (Cashier)

### 4. **ElectroWorld**
- **Location**: Nakuru, Kenya
- **Branches**: Central Store (Nakuru CBD), Rongai Branch
- **Admin**: `admin@electroworld.com` / `ElectroAdmin123!`
- **Users**:
  - `manager@electroworld.com` / `Manager123!` (Manager)
  - `cashier@electroworld.com` / `Cashier123!` (Cashier)
  - `inventory@electroworld.com` / `Inventory123!` (Inventory Staff)

### 5. **FoodMart Chain**
- **Location**: Eldoret, Kenya
- **Branches**: Main Branch (Eldoret CBD), Langas Branch
- **Admin**: `admin@foodmart.com` / `FoodAdmin123!`
- **Users**:
  - `manager@foodmart.com` / `Manager123!` (Manager)
  - `cashier@foodmart.com` / `Cashier123!` (Cashier)

### 6. **SportsZone**
- **Location**: Thika, Kenya
- **Branches**: Main Store (Thika CBD)
- **Admin**: `admin@sportszone.com` / `SportsAdmin123!`
- **Users**:
  - `manager@sportszone.com` / `Manager123!` (Manager)
  - `cashier@sportszone.com` / `Cashier123!` (Cashier)

### 7. **BookHaven**
- **Location**: Meru, Kenya
- **Branches**: Central Store (Meru CBD)
- **Admin**: `admin@bookhaven.com` / `BookAdmin123!`
- **Users**:
  - `manager@bookhaven.com` / `Manager123!` (Manager)
  - `cashier@bookhaven.com` / `Cashier123!` (Cashier)

### 8. **HomeDecor Plus**
- **Location**: Kakamega, Kenya
- **Branches**: Main Store (Kakamega CBD), Mumias Branch
- **Admin**: `admin@homedecor.com` / `DecorAdmin123!`
- **Users**:
  - `manager@homedecor.com` / `Manager123!` (Manager)
  - `cashier@homedecor.com` / `Cashier123!` (Cashier)
  - `inventory@homedecor.com` / `Inventory123!` (Inventory Staff)

### 9. **AutoParts Central**
- **Location**: Machakos, Kenya
- **Branches**: Main Store (Machakos CBD)
- **Admin**: `admin@autoparts.com` / `AutoAdmin123!`
- **Users**:
  - `manager@autoparts.com` / `Manager123!` (Manager)
  - `cashier@autoparts.com` / `Cashier123!` (Cashier)

### 10. **PharmaCare**
- **Location**: Nyeri, Kenya
- **Branches**: Main Pharmacy (Nyeri CBD), Othaya Branch
- **Admin**: `admin@pharmacare.com` / `PharmaAdmin123!`
- **Users**:
  - `manager@pharmacare.com` / `Manager123!` (Manager)
  - `cashier@pharmacare.com` / `Cashier123!` (Cashier)
  - `inventory@pharmacare.com` / `Inventory123!` (Inventory Staff)

---

## 🔐 Role & Permission Structure

### **Company Admin Role**
- **Scope**: Company-specific
- **Permissions**: All permissions for their company
- **Access**: Full administrative access within their company
- **Users**: 1 per company (admin@company.com)

### **Manager Role**
- **Scope**: Company-specific
- **Permissions**: 
  - Sales management (create, edit, view, refund)
  - Product management (create, edit, view, manage prices)
  - Stock management (adjust, transfer, view)
  - Reports (sales, stock, financial)
  - User management
  - Company data access

### **Cashier Role**
- **Scope**: Company-specific
- **Permissions**:
  - Sales (create, view)
  - Products (view)
  - Stock (view)
  - Branch data access

### **Inventory Staff Role**
- **Scope**: Company-specific
- **Permissions**:
  - Product management (create, edit, view, manage prices)
  - Stock management (adjust, transfer, view, view movements)
  - Supply management (create, edit, view)
  - Branch data access

---

## 🌐 System Admin Users

### **Super Admin**
- **Email**: `admin@example.com`
- **Password**: `SuperSecure123`
- **Company**: System
- **Access**: Full system access across all companies

### **Support Admin**
- **Email**: `support@stockly.com`
- **Password**: `Support123!`
- **Company**: System
- **Access**: Support access to help companies

---

## 🎯 Key Features

✅ **Multi-Tenancy**: Each company has isolated data
✅ **Role-Based Access**: Different permission levels per role
✅ **Company-Specific Roles**: Roles are scoped to individual companies
✅ **Branch Management**: Multiple branches per company
✅ **Admin Users**: Each company has its own admin
✅ **Diverse User Types**: Managers, cashiers, inventory staff
✅ **Geographic Distribution**: Companies across different Kenyan cities

---

## 🚀 Usage

1. **Company Admins** can manage their company's users, products, and settings
2. **Managers** can handle sales, inventory, and reports
3. **Cashiers** can process sales and view basic information
4. **Inventory Staff** can manage products and stock
5. **Super Admin** has access to all companies
6. **Support Admin** can help companies with issues

Each company operates independently with their own data, users, and permissions while being managed through the centralized Stockly system.
