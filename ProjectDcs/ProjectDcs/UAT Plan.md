# ksf_OrgChart_UI - UAT Plan

## Document Information

| Field | Value |
|-------|-------|
| **Document ID** | UAT-ORGCHART-001 |
| **Module** | ksf_OrgChart_UI |
| **Project** | Organization Chart UI |
| **Version** | 1.0.0 |
| **Author** | KS Fraser Development Team |
| **Created** | 2024-01-15 |

---

## 1. UAT Scenarios

### 1.1 Scenario OCU-01: View Organization Chart

**Scenario ID**: OCU-01  
**Priority**: Critical

#### Scenario
User views the organization chart.

#### Pre-Conditions
- User logged in with SA_ORGCHART permission
- Test positions exist in org_chart table

#### Test Steps
1. Navigate to Organization Chart page
2. View displayed table
3. Verify title column populated
4. Verify employee names resolved
5. Verify status column populated

#### Expected Results
- Table displays all positions
- Employee names shown where assigned
- Vacant positions show "-"

#### Pass Criteria
- [ ] All positions displayed
- [ ] Data accurate
- [ ] Table formatted correctly

---

## 2. Test Data

| Title | Employee | Status |
|-------|----------|--------|
| CEO | John Smith | active |
| CTO | Jane Doe | active |
| Developer | - | vacant |

---

## 3. Success Criteria

| Criterion | Target |
|-----------|--------|
| Scenario passes | 100% |
| Critical defects | 0 |

---

## 4. Sign-Off

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Business Owner | | | |
| QA Lead | | | |

---

**Document Owner**: KS Fraser Development Team  
**Status**: Ready for UAT