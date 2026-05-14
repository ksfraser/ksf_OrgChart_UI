# OrgChart_UI - Test Plan

**Document ID:** TP-ORGCHARTUI-001  
**Module:** ksf_OrgChart_UI  
**Version:** 1.0.0  

---

## 1. Test Scope

- Organization chart display
- Employee name resolution
- Status indicators

## 2. Test Cases

| ID | Test | Test Data | Pass Criteria |
|---------|-----------|-----------|---------------|
| TC-001 | testDisplayOrgChart | positions exist | Table displays |
| TC-002 | testEmployeeNames | assigned positions | Names displayed |
| TC-003 | testVacantPositions | no assignment | "-" displayed |
| TC-004 | testStatusColumn | all statuses | Status shown |
| TC-005 | testNoPermission | no SA_ORGCHART | Access denied |