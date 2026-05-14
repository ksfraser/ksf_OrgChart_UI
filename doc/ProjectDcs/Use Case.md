# OrgChart_UI - Use Cases

**Document ID:** UC-ORGCHARTUI-001  
**Module:** ksf_OrgChart_UI  
**Version:** 1.0.0  

---

## 1. Use Case Overview

### UC-001: View Organization Chart

**Description:** User views the organizational structure.

**Primary Flow:**
1. User navigates to Organization Chart page
2. System checks SA_ORGCHART permission
3. System calls get_org_chart()
4. System displays positions table
5. User views organizational structure

**Preconditions:** User has SA_ORGCHART permission.

### UC-002: Find Position Holder

**Description:** User identifies who holds a specific position.

**Primary Flow:**
1. User views organization chart
2. User locates desired position
3. System displays employee name or vacant indicator

**Preconditions:** None (view-only).

## 2. Actors

| Actor | Role |
|-------|------|
| Employee | View organizational structure |
| HR Admin | Manage org chart entries |