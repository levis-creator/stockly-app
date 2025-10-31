# Role Scoping Decision: Company vs Branch

## 🎯 **Decision: Company-Level Roles** ✅

After analyzing the Stockly architecture and business requirements, we have implemented **company-level role scoping** rather than branch-level roles. This is the correct approach for the following reasons:

## 🏗️ **Current Architecture**

```
Company (1) → Branches (many)
     ↓
Users belong to: company_id (required) + branch_id (optional)
     ↓
Roles scoped to: company_id only
```

## ✅ **Why Company-Level Roles Make Sense**

### 1. **Business Logic Alignment**
- **Permissions are company-wide**: "create_sale", "edit_product", "manage_supplies"
- **Cross-branch operations**: Managers often oversee multiple branches
- **User mobility**: Cashiers might work at different locations
- **Company admin access**: Need to manage all branches within the company

### 2. **Simplified Management**
- **One role set per company** instead of per branch
- **Easier maintenance** and role updates
- **Consistent permissions** across all branches
- **Reduced complexity** in role assignment

### 3. **Scalability Benefits**
- **Adding new branches** doesn't require role duplication
- **Easier cross-branch operations** implementation
- **Simpler permission inheritance**
- **Better performance** with fewer role records

### 4. **Real-World Usage Patterns**
- **Multi-branch managers**: Need access to all company branches
- **Flexible staffing**: Users can work across different locations
- **Centralized control**: Company admins manage all operations
- **Consistent experience**: Same permissions regardless of location

## 🔧 **How Branch Restrictions Are Handled**

Instead of branch-level roles, we use **data-level scoping**:

### 1. **User Branch Assignment**
```php
// Users can be assigned to:
- Specific branch (branch_id set)
- All branches (branch_id = null)
```

### 2. **Branch Access Control**
```php
// New methods in User model:
public function canAccessBranch(?string $branchId): bool
public function getAccessibleBranchIds(): array
```

### 3. **Middleware Protection**
```php
// New middleware: CheckBranchAccess
Route::get('/branch/{branch}/sales', [SalesController::class, 'index'])
    ->middleware(['auth', 'branch.access']);
```

### 4. **Data Scoping Examples**
```php
// Sales scoped to user's accessible branches
$sales = Sale::whereIn('branch_id', auth()->user()->getAccessibleBranchIds())->get();

// Products scoped to company (all branches)
$products = Product::where('company_id', auth()->user()->company_id)->get();
```

## 🎨 **User Experience**

### **Role Assignment**
- Users see **company-specific roles** only
- **Branch assignment** is separate from role assignment
- **Flexible permissions** with branch-level data access

### **Permission Matrix**
| Role | Company Access | Branch Access | Data Access |
|------|---------------|---------------|-------------|
| Super Admin | All Companies | All Branches | All Data |
| Company Admin | Own Company | All Branches | Company Data |
| Manager | Own Company | Assigned Branch(s) | Branch Data |
| Cashier | Own Company | Assigned Branch(s) | Branch Data |

## 🚀 **Implementation Benefits**

### **For Developers**
- **Simpler queries**: Company-scoped roles, branch-scoped data
- **Easier testing**: Fewer role combinations to test
- **Better performance**: Fewer role records in database
- **Cleaner code**: Clear separation of concerns

### **For Administrators**
- **Easier management**: One role set per company
- **Flexible assignment**: Users can work across branches
- **Consistent permissions**: Same role = same permissions everywhere
- **Scalable**: Adding branches doesn't complicate role management

### **For Users**
- **Familiar experience**: Same permissions regardless of location
- **Flexible access**: Can work at different branches as needed
- **Clear boundaries**: Know exactly what they can access
- **Consistent interface**: Same UI/UX across all branches

## 🔒 **Security Model**

### **Multi-Level Security**
1. **Company Level**: Role permissions (what you can do)
2. **Branch Level**: Data access (what data you can see)
3. **Feature Level**: Company feature toggles (what features are enabled)

### **Access Control Flow**
```
User Request → Company Role Check → Branch Access Check → Feature Check → Data Access
```

### **Example Scenarios**
```php
// Scenario 1: Manager at Branch A
$user->hasPermission('create_sale'); // ✅ (company role)
$user->canAccessBranch('branch-a'); // ✅ (assigned branch)
$user->canAccessBranch('branch-b'); // ❌ (not assigned)

// Scenario 2: Company Admin
$user->hasPermission('create_sale'); // ✅ (company role)
$user->canAccessBranch('branch-a'); // ✅ (all branches)
$user->canAccessBranch('branch-b'); // ✅ (all branches)

// Scenario 3: Super Admin
$user->hasPermission('create_sale'); // ✅ (all permissions)
$user->canAccessBranch('any-branch'); // ✅ (all branches)
```

## 📊 **Database Impact**

### **Current Structure**
```sql
-- Roles table (company-scoped)
roles: id, company_id, name, display_name, description

-- Users table (company + optional branch)
users: id, company_id, branch_id, name, email, role

-- Role assignments (company-scoped)
model_has_roles: model_id, role_id, model_type
```

### **Benefits**
- **Fewer role records**: One set per company vs per branch
- **Simpler queries**: Company-scoped role lookups
- **Better performance**: Fewer joins and lookups
- **Easier maintenance**: Centralized role management

## 🎯 **Conclusion**

**Company-level role scoping** is the optimal choice for Stockly because:

1. ✅ **Aligns with business logic** (permissions are company-wide)
2. ✅ **Simplifies management** (one role set per company)
3. ✅ **Enables flexibility** (users can work across branches)
4. ✅ **Improves scalability** (easier to add new branches)
5. ✅ **Maintains security** (branch access controlled at data level)

The current implementation provides the perfect balance of **simplicity**, **flexibility**, and **security** for a multi-branch retail management system.
