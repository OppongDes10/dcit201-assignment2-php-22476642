# DCIT 201 Assignment 2: OOP in PHP (Model Solution)

**Name:** Oppong Desmond Kwesi
**Student ID:** 22476642
**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22476642

## How to run
PHP 8.1 or later is required. From the main folder:

    cd q1-encapsulation
    php index.php
    cd ../q2-inheritance
    php index.php
    cd ../q3-polymorphism
    php index.php
    cd ../q4-abstraction
    php index.php

## Output

### Question 1
```
Record: Oppong Desmond Kwesi (22476642)
Average with no scores: 0
DCIT 201 (85): added
MATH 223 (76.5): added
STAT 221 (62): added
DCIT 203 (105): rejected
DCIT 201 (90): rejected
dcit201 (70): rejected
Courses: 3
Average: 74.5
DCIT 201 score: 85
DCIT 201 grade: A
MATH 223 grade: B+
STAT 221 grade: C
UGRC 150 grade: N/A
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (SP-001) - GHS 2000.00, 24-month warranty, 128GB storage
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% off: Galaxy A15 (SP-001) - GHS 1800.00, 24-month warranty, 128GB storage
Caught: Discount must be from 0 to 100.
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

### Question 4
```
ID,Name,Lab 1,Lab 2
22476642,Oppong Desmond Kwesi,18,17
10000001,Ama Mensah,16,19
10000002,Kofi Boateng,14,15
Records: 3. Generated on 2026-12-28
Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 22476642 | Oppong Desmond Kwesi | 18 | 17 |
| 10000001 | Ama Mensah | 16 | 19 |
| 10000002 | Kofi Boateng | 14 | 15 |

Records: 3. Generated on 2026-12-28
Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

## Answers

### Question 1
`private` controls who can access a property: only code inside the class. `readonly` means it can be written only once. `$studentId` is public so anyone can read it, and readonly so nobody can change it. `$scores` is private so new scores must pass the checks in `addScore()`. It cannot be readonly because scores are added over time.

### Question 2
`$name` is protected, so SmartPhone can use it. `$sku` is private to Product, so SmartPhone must call `getSku()` instead.

Overriding `getSku()` in FoodItem gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 20
```

`getSku()` is `final`, so no subclass can override it.

### Question 3
`checkout()` calls `getName()` and `getFee()`, and PHP runs the version belonging to the object passed in. To add a gift voucher, write a `GiftVoucher` class that implements `PaymentMethod` and create an object of it. `checkout()` and the existing classes stay the same.

### Question 4
`export()` is final so every report follows the same steps. `formatHeader()` and `formatRow()` are abstract because each format must supply its own. The interface says what an exporter can do, the abstract class holds the shared steps, and the trait provides reusable code (`stamp()`).

