# OrgChart_UI - Architecture

**Document ID:** ARCH-ORGCHARTUI-001  
**Module:** ksf_OrgChart_UI  
**Version:** 1.0.0  

---

## 1. Module Overview

OrgChart_UI follows FrontAccounting page-based UI pattern with simple table rendering for organizational structure display.

## 2. Component Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    Pages (UI Layer)                          │
├─────────────────────────────────────────────────────────────┤
│ - orgchart.php                                               │
│   └─ Displays org chart table                                │
└─────────────────────────────────────────────────────────────┘
                              │
                              │ includes
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                   Includes (Backend)                        │
├─────────────────────────────────────────────────────────────┤
│ - orgchart_db.inc (from FA_OrgChart module)                  │
│   └─ get_org_chart()                                        │
└─────────────────────────────────────────────────────────────┘
```

## 3. Directory Structure

```
ksf_OrgChart_UI/
├── pages/
│   └── orgchart.php
└── doc/ProjectDcs/
```

## 4. Display Columns

| Column | Description |
|--------|-------------|
| Title | Position/job title |
| Employee | Assigned employee name or "-" |
| Status | Position status (active/vacant) |

## 5. Technology Stack

| Component | Technology |
|-----------|------------|
| Language | PHP |
| UI | FrontAccounting UI helpers |
| Permissions | SA_ORGCHART |