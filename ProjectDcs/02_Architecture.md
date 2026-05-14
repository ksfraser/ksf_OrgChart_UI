# Org Chart UI Module - Architecture

## Document Information

| Field | Value |
|-------|-------|
| Document Title | Technical Architecture Specification |
| Module | ksf_OrgChart_UI |
| Version | 1.0.0 |
| Author | KSF Development Team |
| Last Updated | May 2026 |

---

## 1. Architecture Overview

### 1.1 Module Structure

```
ksf_OrgChart_UI/
├── src/Ksfraser/OrgChartUI/
│   ├── OrgChartWidget.php       # Main org chart widget
│   ├── EmployeeCard.php         # Employee profile card
│   └── HierarchyNavigator.php    # Navigation controls
└── templates/                    # UI templates
```

---

## 2. Core Classes

### 2.1 OrgChartWidget

```php
namespace Ksfraser\OrgChartUI;

class OrgChartWidget {
    
    public function render(int $rootEmployeeId, array $options = []): string;
    public function renderTeam(int $managerId): string;
    public function search(string $query): array;
}
```

### 2.2 EmployeeCard

```php
namespace Ksfraser\OrgChartUI;

class EmployeeCard {
    
    public function render(int $employeeId): string;
    public function renderMini(int $employeeId): string;
}
```

---

## 3. Revision History

| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0.0 | May 2026 | KSF Development Team | Initial specification |