# DCIT 201: Programming I - OOP in PHP

- **Name:** Stacy Loglo Elikem
- **Student ID:** 22456999
- **Repository:** https://github.com/elikemstacy/dcit201-assignment2-php-22456999.git

## How to run each question

Each question is in its own folder and starts from `index.php`. I used PHP 8.4 (it needs PHP 8.1 or newer because of `readonly` and `enum`). Every file starts with `declare(strict_types=1);`.

| Question | Command |
|---|---|
| Q1 Encapsulation | `cd q1-encapsulation` then `php index.php` |
| Q2 Inheritance | `cd q2-inheritance` then `php index.php` |
| Q3 Polymorphism | `cd q3-polymorphism` then `php index.php` |
| Q4 Abstraction | `cd q4-abstraction` then `php index.php` |

---

## Question 1: Encapsulation (Student Academic Record)

### Output

```text
Created: 22456999 - "Efua Adjei"

--- Valid scores ---
Add DCIT 201 = 85.5: true
Add DCIT 203 = 72: true
Add MATH 121 = 58: true
Add UGRC 110 = 47: true
Add STAT 111 = 30: true
Courses: 5

--- Invalid scores (all should be false) ---
Add DCIT 205 = 101 (above 100): false
Add DCIT 205 = -5 (below 0): false
Add DCIT 201 = 90 (duplicate course): false
Add dcit 205 = 60 (small letters): false
Add DCIT205 = 60 (no space): false
Add DCIT 20 = 60 (only 2 digits): false
Courses (still the same): 5

--- Average and grades ---
Average: 58.5
DCIT 201 (85.5): A
DCIT 203 (72): B
MATH 121 (58): D+
UGRC 110 (47): E
STAT 111 (30): F
DCIT 999 (not added): N/A
Average with no scores: 0

--- Every grade boundary ---
Score 100: A
Score 80: A
Score 79: B+
Score 75: B+
Score 74: B
Score 70: B
Score 69: C+
Score 65: C+
Score 64: C
Score 60: C
Score 59: D+
Score 55: D+
Score 54: D
Score 50: D
Score 49: E
Score 45: E
Score 44: F
Score 0: F

--- Things that must fail ---
setName with spaces only: Name must not be empty.
Name is still: "Efua Adjei"
New record with ID 1234567: Student ID must be exactly 8 digits.
New record with ID 123456789: Student ID must be exactly 8 digits.
New record with ID 1234abcd: Student ID must be exactly 8 digits.
Read $efua->scores: Cannot access private property StudentRecord::$scores
Write $efua->scores: Cannot access private property StudentRecord::$scores
Change $efua->studentId: Cannot modify readonly property StudentRecord::$studentId
Student ID is still: 22456999
```

### Private vs readonly

These two keywords answer different questions. `private` is about visibility: only methods inside `StudentRecord` may touch `$scores`. From outside, `$efua->scores` raises "Cannot access private property". Inside the class, I can still reassign it whenever I want.

`readonly` is about assignment: it allows one write, in the constructor, and blocks every later write even from inside the class. Trying `$efua->studentId = '99999999'` raises "Cannot modify readonly property".

I declared `$studentId` as `public readonly` because callers need to read the ID, but an ID must never be overwritten once the record exists. Since `readonly` protects it, making the property public is safe and saves me a getter.

`$scores` is `private` so that all score changes go through `addScore()`, which validates the course code format, the 0–100 range and duplicate courses. With a public array someone could do `$efua->scores['DCIT 201'] = 500;` and bypass those checks. I cannot make `$scores` `readonly` because adding a score changes it over time.

---

## Question 2: Inheritance (Campus Shop Products)

### Output

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 - Expires: 2026-12-01
Wireless Headphones (EL-001) - GHS 350.00 - Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB

--- Expiry check (today is 2026-12-23) ---
Jasmine Rice expired? no
Fresh Milk expired? yes
Rice on its last day (2027-06-30) expired? no

--- Discount on the phone ---
Before: Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB
After 15% off: Galaxy A15 (SP-001) - GHS 2040.00 - Warranty: 24 months - Storage: 128GB
Short name: Galaxy A15 128GB

--- Is a SmartPhone a Product? ---
$phone instanceof SmartPhone: yes
$phone instanceof ElectronicItem: yes
$phone instanceof Product: yes
$phone instanceof FoodItem: no
get_parent_class($phone): ElectronicItem
get_parent_class(ElectronicItem): Product

--- Things that must fail ---
Discount of 150%: Discount must be between 0 and 100.
Expiry 31/12/2026: Expiry date must look like 2026-12-31 (Y-m-d).
Read $phone->name from outside: Cannot access protected property SmartPhone::$name
```

### Class hierarchy

```text
Product
|-- FoodItem
`-- ElectronicItem
    `-- SmartPhone
```

### Why SmartPhone can use `$this->name` but not `$this->sku`

`Product` declares `$name` as `protected` and `$sku` as `private`. Protected members stay visible to child classes, so `SmartPhone` can read `$this->name` inside `getShortName()`. Private members stay locked to the declaring class, so `$this->sku` in `SmartPhone` does not refer to `Product`'s SKU at all — PHP treats it as an undeclared property on the child. I checked this in a temporary script:

```text
Warning: Undefined property: Phone::$sku
Fatal error: Uncaught TypeError: Phone::t(): Return value must be of type string, null returned
```

The right way for a subclass to get the SKU is to call the inherited `getSku()` method.

### Overriding `getSku()` in `FoodItem`

I tried this in a temporary file (not in the submitted code):

```php
class BadFood extends FoodItem {
    public function getSku(): string { return 'FAKE'; }
}
```

Error:

```text
Fatal error: Cannot override final method Product::getSku()
```

**Explanation:** Since `getSku()` is `final` on `Product`, PHP rejects any child class that tries to redefine it. That keeps the SKU coming from a single implementation, which matters because it identifies the product.

**Note:** The brief asks for `getSummary()` to be `final` and also asks the child classes to override it. Those two requirements clash in PHP. I made `getSku()` and `getPrice()` `final` and kept `getSummary()` overridable so `FoodItem`, `ElectronicItem` and `SmartPhone` can add their own details.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output

```text
--- Checkout for GHS 200 ---
Amount: GHS 200.00 | Mobile Money (MTN, 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card (**** 1234) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Mobile money on every network (GHS 100) ---
Amount: GHS 100.00 | Mobile Money (MTN, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00
Amount: GHS 100.00 | Mobile Money (Telecel, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00
Amount: GHS 100.00 | Mobile Money (AirtelTigo, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00

--- Invalid mobile money numbers ---
Phone 12345: Phone number must be 10 digits starting with 0.
Phone 1234567890: Phone number must be 10 digits starting with 0.
Phone 02412345ab: Phone number must be 10 digits starting with 0.
Phone 024123456789: Phone number must be 10 digits starting with 0.

--- Invalid card number ---
Card 1234: Card number must be 13 to 19 digits.
```

### How `checkout()` gives a different result for each object

`checkout()` is written against the `PaymentMethod` interface only. It calls `$method->getFee($amount)` and `$method->getName()`, and PHP dispatches each call to the concrete class of the object handed in. That is why `CardPayment` charges 2.5% and masks the card number, `CashPayment` charges nothing and `BankTransfer` charges 3.50, without a single `if`, `switch` or `instanceof` in `checkout()`.

If a gift voucher is needed later, I would just create `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`. Nothing in `checkout()`, the interface, or the existing four payment classes would have to change.

---

## Question 4: Abstraction (Report Exporters)

### Output

```text
--- CSV ---
student_id,name,lab1,lab2,lab3
22456999,Stacy Loglo Elikem,18,17.5,20
22457000,Yaw Boateng,15,12,16
22457001,"Tetteh, Esi",19,18,17.5
22457002,"Kwame ""KO"" Asante",11,14,13
4 records. Generated on 2026-12-23

--- Markdown ---
# DCIT 201 Lab Scores

| student_id | name | lab1 | lab2 | lab3 |
| --- | --- | --- | --- | --- |
| 22456999 | Stacy Loglo Elikem | 18 | 17.5 | 20 |
| 22457000 | Yaw Boateng | 15 | 12 | 16 |
| 22457001 | Tetteh, Esi | 19 | 18 | 17.5 |
| 22457002 | Kwame "KO" Asante | 11 | 14 | 13 |

4 records. Generated on 2026-12-23

--- Saving the files ---
Saved: output/lab-scores.csv
Saved: output/lab-scores.md

--- Things that must fail ---
new ReportExporter(): Cannot instantiate abstract class ReportExporter
Export with no rows: There are no rows to export.
```

The saved files are in `q4-abstraction/output/`.

### Why `export()` is `final` but `formatHeader()` and `formatRow()` are abstract

The overall flow of a report never changes: print the header, print each row, then print the footer. I locked that flow in `final export()` so subclasses cannot reorder those steps. What does change is how a header and a row are written — comma-separated for CSV, pipe-table cells for Markdown — so those two methods are `abstract` and each exporter must implement them. Because of those abstract methods, `ReportExporter` is incomplete and cannot be instantiated directly.

### Interface vs abstract class vs trait

- **`Exportable` (interface):** sets out the methods an exporter must offer (`export()` and `getFileExtension()`) without supplying any implementation. `saveReport()` type-hints `Exportable`, so it accepts any exporter.
- **`ReportExporter` (abstract class):** holds the shared state (title and date), the common `export()` flow and footer, while leaving format-specific formatting to `CsvExporter` and `MarkdownExporter`.
- **`Timestampable` (trait):** bundles the `stamp()` method for classes to copy in with `use`. This is code reuse rather than inheritance, so even a class outside the `ReportExporter` family can use it.

---

## Use of AI tools

I used Claude to clarify a couple of PHP errors and to double-check the requirements from the brief. I wrote and tested all four programs myself and reviewed every file before handing it in.
