# ksf_OrgChart_UI - Test Plan

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | TP-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |

---

## 1. Test Scenarios

### 1.1 TC-001: Display Org Chart

**Test Case ID**: TC-001  
**Feature**: FR-001

#### Preconditions
- User authenticated with SA_ORGCHART permission
- Org chart has test data

#### Test Steps
1. Navigate to orgchart.php
2. Verify page loads
3. Verify table headers: Title, Employee, Status
4. Verify data rows displayed
5. Verify employee names shown for assigned positions
6. Verify "-" shown for vacant positions

#### Pass Criteria
- [ ] Page loads without error
- [ ] All columns present
- [ ] Data correctly populated

---

### 1.2 TC-002: Permission Check

**Test Case ID**: TC-002  
**Feature**: FR-002

#### Test Steps
1. Access orgchart.php without permission
2. Verify access denied or redirect
3. Access orgchart.php with permission
4. Verify page loads

#### Pass Criteria
- [ ] Unauthorized access blocked
- [ ] Authorized access granted

---

## 2. Test Data

```sql
INSERT INTO 0_org_chart (title, employee_id, status) VALUES
('CEO', 1, 'active'),
('CTO', 2, 'active'),
('Developer', NULL, 'vacant');
```

---

**Document Owner**: KS Fraser Development Team  
**Review Status**: Pending