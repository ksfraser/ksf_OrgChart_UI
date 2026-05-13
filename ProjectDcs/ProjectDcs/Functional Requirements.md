# ksf_OrgChart_UI - Functional Requirements

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | FRD-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |

---

## 1. Functional Requirements

### 1.1 FR-001: Display Organization Chart
| Requirement ID | FR-001 |
|----------------|--------|
| **Priority** | High |

**Description**: Display organization chart as HTML table.

**Specification**:
- Fetch all records from org_chart table
- Display columns: Title, Employee, Status
- Resolve employee_id to employee name
- Show "-" for vacant positions

**Data Fields**:
| Field | Source | Format |
|-------|--------|--------|
| Title | org_chart.title | String |
| Employee | employee_id | Name or "-" |
| Status | status | active/vacant |

---

### 1.2 FR-002: Permission Check
| Requirement ID | FR-002 |
|----------------|--------|
| **Priority** | High |

**Description**: Verify user has permission to view org chart.

**Security**:
```php
$page_security = 'SA_ORGCHART';
```

---

## 2. Non-Functional Requirements

### 2.1 Performance
- Page load: < 1 second
- Query execution: < 200ms

### 2.2 Accessibility
- Semantic HTML table
- Proper column headers
- Keyboard navigable

---

**Document Owner**: KS Fraser Development Team  
**Review Status**: Pending