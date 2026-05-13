# ksf_OrgChart_UI - Business Requirements

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | BRD-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |
| **Status** | Draft |

---

## 1. Project Overview

### 1.1 Project Name
**ksf_OrgChart_UI** - Organization Chart User Interface Adapter

### 1.2 Project Type
FrontAccounting UI Adapter Module

### 1.3 Core Functionality Summary
The ksf_OrgChart_UI module provides a user interface for viewing organizational hierarchies within FrontAccounting. It displays the company structure showing job titles, reporting relationships, and employee assignments.

### 1.4 Target Users
- **Employees**: View organizational structure
- **Managers**: Understand team hierarchy
- **HR Administrators**: Maintain organization data

---

## 2. Problem Statement

### 2.1 Business Problem
Organizations need to visualize their structure:
- Who's who in the company
- Reporting relationships
- Team compositions
- Position responsibilities

### 2.2 Current Solution Gaps

| Gap | Impact |
|-----|--------|
| No visual hierarchy | Difficulty understanding structure |
| Scattered employee data | Manual lookup required |
| No position context | Unclear job titles and roles |

### 2.3 Opportunity
The ksf_OrgChart_UI provides:
- Centralized view of organization
- Employee-position mapping
- Reporting chain visibility
- Status indicators for positions

---

## 3. Project Scope

### 3.1 In-Scope Features

#### Core Display
1. **Organization Chart View**
   - Display all positions/roles
   - Show employee assignments
   - Indicate position status
   - Hierarchical organization

2. **Position Information**
   - Job title display
   - Department association
   - Employee name (if assigned)
   - Status (active/vacant)

3. **Navigation**
   - Tabular view of chart data
   - Sorting by title, status
   - Employee name lookup

### 3.2 Out-of-Scope Features
- Interactive org chart (visual)
- Drag-and-drop reorganization
- Export to image/PDF
- Multi-company support

### 3.3 Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    ksf_OrgChart_UI Module                    │
├─────────────────────────────────────────────────────────────┤
│  pages/orgchart.php - Main display                          │
│                                                              │
│  FA_OrgChart - Business logic (via orgchart_db.inc)        │
│  - get_org_chart()                                          │
│  - get_employee_name()                                      │
└─────────────────────────────────────────────────────────────┘
```

---

## 4. Module Features

### 4.1 Display Features

#### F-001: Org Chart Table
| Attribute | Value |
|-----------|-------|
| **Feature ID** | F-001 |
| **Priority** | High |
| **Complexity** | Low |

**Specification**:
- Display table with columns: Title, Employee, Status
- Fetch all chart positions via `get_org_chart()`
- Resolve employee IDs to names via `get_employee_name()`
- Display dash for vacant positions

#### F-002: Position Display
| Attribute | Value |
|-----------|-------|
| **Feature ID** | F-002 |
| **Priority** | High |

**Fields Displayed**:
| Field | Source | Format |
|-------|--------|--------|
| Title | org_chart.title | String |
| Employee | employee_id | Employee name or "-" |
| Status | org_chart.status | String (active/vacant) |

---

## 5. Integration Dependencies

### 5.1 System Dependencies

| Component | Type | Required |
|-----------|------|----------|
| FrontAccounting Core | Platform | Yes |
| FA_OrgChart Module | Business Logic | Yes |
| FA_Employees | Employee Data | Yes |
| Session Management | Authentication | Yes |

### 5.2 Database Tables

| Table | Purpose |
|-------|---------|
| org_chart | Position/job title data |
| employees | Employee records |

---

## 6. Success Criteria

### 6.1 Functional Criteria
- [ ] Org chart table displays correctly
- [ ] Employee names resolved
- [ ] Status indicators shown
- [ ] Permission check passes

### 6.2 Technical Criteria
- [ ] FA security integration
- [ ] Table rendering correct
- [ ] Error handling appropriate

---

**Document Owner**: KS Fraser Development Team  
**Approval Status**: Pending Review