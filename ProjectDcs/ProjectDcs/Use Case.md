# ksf_OrgChart_UI - Use Case Specification

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | UCD-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |

---

## 1. Use Case Overview

### 1.1 Actor Definitions

| Actor | Description |
|-------|-------------|
| **Employee** | Views organization structure |
| **Manager** | Views team hierarchy |
| **HR Admin** | Manages organization data |

### 1.2 Use Case Summary

| UC ID | Use Case | Actor | Priority |
|-------|----------|-------|----------|
| UC-001 | View Org Chart | Employee | High |
| UC-002 | Find Employee | Any | Medium |

---

## 2. Use Case Details

### 2.1 UC-001: View Organization Chart

**Primary Actor**: Employee  
**Priority**: High

#### Description
View the complete organization chart.

#### Pre-Conditions
- User is authenticated
- User has SA_ORGCHART permission

#### Basic Flow
```
1. User navigates to Organization Chart page
2. System checks permission
3. System fetches all org_chart records
4. For each position:
   a. Display title
   b. If employee_id exists, display employee name
   c. If no employee, display "-"
   d. Display status
5. Display formatted table
```

#### Post-Conditions
- All positions displayed
- Employee names resolved
- Table properly formatted

---

### 2.2 UC-002: Find Employee

**Primary Actor**: Employee  
**Priority**: Medium

#### Description
Find an employee's position in the org chart.

#### Basic Flow
```
1. User views organization chart
2. User scans Employee column
3. User identifies target employee
4. User views associated title
```

#### Post-Conditions
- Employee found in chart
- Position/title identified

---

## 3. Requirements Traceability

| Use Case | Requirements | Test Cases |
|----------|--------------|------------|
| UC-001 | FR-001, FR-002 | TC-001, TC-002 |
| UC-002 | FR-001 | TC-001 |

---

**Document Owner**: KS Fraser Development Team  
**Review Status**: Pending