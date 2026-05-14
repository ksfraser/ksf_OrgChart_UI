# OrgChart_UI - Functional Requirements

**Document ID:** FR-ORGCHARTUI-001  
**Module:** ksf_OrgChart_UI  
**Version:** 1.0.0  

---

## 1. Functional Requirements

### 1.1 Chart Display

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-001 | System SHALL display table of all positions | MUST |
| FR-002 | System SHALL show position title | MUST |
| FR-003 | System SHALL show assigned employee name | MUST |
| FR-004 | System SHALL show "-" when no employee assigned | MUST |
| FR-005 | System SHALL show position status | MUST |

### 1.2 Data Integration

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-010 | System SHALL call get_org_chart() function | MUST |
| FR-011 | System SHALL resolve employee IDs to names | MUST |
| FR-012 | System SHALL display employee names correctly | MUST |

### 1.3 Access Control

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-020 | System SHALL require SA_ORGCHART permission | MUST |
| FR-021 | Unauthorized users SHALL be denied access | MUST |

## 2. Expected Output

| Title | Employee | Status |
|-------|----------|--------|
| CEO | John Smith | active |
| CTO | - | vacant |
| Development Manager | Jane Doe | active |