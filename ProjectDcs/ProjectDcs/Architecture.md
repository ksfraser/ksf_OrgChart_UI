# ksf_OrgChart_UI - Architecture

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | ARCH-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |

---

## 1. Technical Architecture Overview

### 1.1 Architecture Pattern
Simple UI Adapter pattern - renders organization chart data from FA_OrgChart business logic module.

### 1.2 Module Structure

```
┌──────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                        │
│  ┌────────────────────────────────────────────────────────┐  │
│  │  pages/orgchart.php                                    │  │
│  │  - Main page controller                                │  │
│  │  - Table rendering                                     │  │
│  │  - Employee name lookup                               │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌──────────────────────────────────────────────────────────────┐
│                    DATA ACCESS LAYER                        │
│  ┌────────────────────────────────────────────────────────┐  │
│  │  FA_OrgChart (orgchart_db.inc)                         │  │
│  │  - get_org_chart()                                    │  │
│  │  - get_employee_name()                                │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌──────────────────────────────────────────────────────────────┐
│                    DATA LAYER                               │
│  ┌────────────────────────────────────────────────────────┐  │
│  │  FrontAccounting Database                              │  │
│  │  - org_chart table                                    │  │
│  │  - employees table                                    │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────┘
```

---

## 2. Page Flow

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   User     │     │ orgchart.  │     │ FA_OrgChart │     │  Database   │
│   Browser  │────▶│    php     │────▶│  functions  │────▶│   (MySQL)   │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
     │                    │                    │                    │
     │  GET /orgchart     │                    │                    │
     │                    │  get_org_chart()   │                    │
     │                    │                    │  SELECT *          │
     │                    │                    │                    │
     │                    │  For each position: │                    │
     │                    │  get_employee_name()│                    │
     │                    │                    │                    │
     │  HTML Table        │                    │                    │
     │  Rendered          │                    │                    │
     └────────────────────┴────────────────────┴────────────────────┘
```

---

## 3. File Structure

### 3.1 Module Directory Structure

```
ksf_OrgChart_UI/
├── ProjectDcs/
│   ├── ProjectDcs/
│   │   ├── Business Requirements.md
│   │   ├── Architecture.md
│   │   ├── Functional Requirements.md
│   │   ├── Use Case.md
│   │   ├── Test Plan.md
│   │   └── UAT Plan.md
│   ├── BABOK/
│   ├── UML/
│   └── RTM/
├── includes/
├── pages/
│   └── orgchart.php
├── tests/
└── composer.json
```

### 3.2 Page Code Structure

```php
<?php
// Security check
$page_security = 'SA_ORGCHART';

// Include dependencies
include_once($path_to_root . "/includes/session.inc");
include_once($path_to_root . "/includes/ui.inc");
include_once($path_to_root . "/modules/FA_OrgChart/includes/orgchart_db.inc");

// Render page
page(_("Organization Chart"), false, false, "", "");

// Fetch data
$chart = get_org_chart();

// Render table
start_table(TABLESTYLE);
table_header([_('Title'), _('Employee'), _('Status')]);
while ($p = db_fetch($chart)) {
    alt_table_row($p);
    label_cell($p['title']);
    label_cell($p['employee_id'] ? get_employee_name($p['employee_id']) : '-');
    label_cell($p['status']);
}
end_table(1);

end_page(true);
```

---

## 4. Database Schema

### 4.1 Org Chart Table

```sql
CREATE TABLE IF NOT EXISTS 0_org_chart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    employee_id INT,
    department_id INT,
    reports_to INT,
    status ENUM('active', 'vacant', 'deleted') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_reports_to (reports_to),
    INDEX idx_employee (employee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4.2 Entity Relationship

```
┌──────────────────┐       ┌──────────────────┐
│    org_chart     │       │    employees     │
├──────────────────┤       ├──────────────────┤
│ id (PK)          │       │ id (PK)          │
│ title            │       │ name             │
│ employee_id (FK) │◀──────│ department_id    │
│ reports_to (FK)  │       └──────────────────┘
│ status           │
└──────────────────┘
```

---

## 5. Security

### 5.1 Permission Requirements

| Permission | Code | Description |
|-----------|------|-------------|
| View Org Chart | `SA_ORGCHART` | Access to org chart page |

---

**Document Owner**: KS Fraser Development Team  
**Review Status**: Pending