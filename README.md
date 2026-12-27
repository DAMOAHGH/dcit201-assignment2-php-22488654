# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Damoah Ebenezer
**Student ID:** 22488654
**Repository:** https://github.com/DAMOAHGH/dcit201-assignment2-php-22488654

Needs PHP 8.1 or newer (enums and readonly properties). Every file starts with `declare(strict_types=1);`.

## Question 1: Encapsulation (Student Academic Record)

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Student: Kwaku Ofori (10567890)

Valid scores
DCIT 201 = 91                              added
DCIT 203 = 78.5                            added
UGRC 110 = 66                              added
MATH 121 = 52                              added
STAT 111 = 41                              added

Invalid scores
DCIT 205 = 101.5 (above 100)               REJECTED
DCIT 205 = -0.5 (below 0)                  REJECTED
DCIT 201 = 60 (already added)              REJECTED
DCIT-205 (wrong format)                    REJECTED
Dcit 205 (not capitals)                    REJECTED
DCIT 20 (only 2 digits)                    REJECTED

Summary
Courses recorded: 5
Average: 65.70
Score for DCIT 203: 78.5
Score for CSCD 999: NULL
DCIT 201   grade A
DCIT 203   grade B+
UGRC 110   grade C+
MATH 121   grade D
STAT 111   grade F
CSCD 999   grade N/A
Average with no scores: 0.00

Cases that must fail
Empty name: Name must not be empty
ID with a letter: Student ID must be exactly 8 digits
ID with 9 digits: Student ID must be exactly 8 digits
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

**private vs readonly.** They control different things. `private` decides *who can access* a property: only code inside the class. `readonly` decides *whether the value can change*: it can be set once, in the constructor, and then never again, by anyone (even the class's own methods). A property can be one, the other, or both.

**Why `$studentId` is public readonly.** Anyone may need to read a student's ID, so reading is allowed (public). But the ID must never change once the record exists, so `readonly` stops every attempt to change it. The output shows PHP refusing with "Cannot modify readonly property".

**Why `$scores` is private.** Scores must only enter through `addScore()`, which checks the course code, the 0 to 100 range and duplicates. If `$scores` were public, any code could write straight into the array and bypass all of those checks, for example giving a course a score of 500. Private means the only way in is the checked method (the output shows "Cannot access private property").

## Question 2: Inheritance (Campus Shop Products)

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Summaries
  Palm Oil 1L (FD-310) - GHS 38.00 - Expires: 2027-05-20
  Bread Loaf (FD-311) - GHS 9.50 - Expires: 2026-12-24
  Bluetooth Speaker (EL-310) - GHS 240.00 - 6 months warranty
  Infinix Hot 40 (PH-310) - GHS 2100.00 - 12 months warranty - 256 GB storage

Expiry check on 2026-12-27
  FD-310 expired? no
  FD-311 expired? yes
  Palm oil on its own expiry date (2027-05-20) expired? no

Discount
  Before: Infinix Hot 40 (PH-310) - GHS 2100.00 - 12 months warranty - 256 GB storage
  After 20% off: Infinix Hot 40 (PH-310) - GHS 1680.00 - 12 months warranty - 256 GB storage
  0% off leaves the speaker at GHS 240.00
  Discount of -5%: Discount must be between 0 and 100

Is a SmartPhone a Product?
  $phone instanceof SmartPhone: true
  $phone instanceof ElectronicItem: true
  $phone instanceof Product: true
  $phone instanceof FoodItem: false
  get_parent_class($phone): ElectronicItem
  get_parent_class(ElectronicItem::class): Product

A bad date must fail
  Expected a date like 2027-01-31, got: December 2027
```

### In your README

**Why `SmartPhone` can use `$this->name` but not `$this->sku`.** `$name` is declared `protected` in `Product`, so `Product` and every class that extends it (directly or through `ElectronicItem`) can use it. `$sku` is `private`, which means only code written inside `Product` itself can use it. A subclass has to call the public `getSku()` method instead. When I tried `echo $this->sku;` inside `SmartPhone`, PHP could not find the property:

```
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 27
```

**Overriding `getSku()` in `FoodItem`.** I temporarily added my own `getSku()` to `FoodItem`, and PHP refused to run the program:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 35
```

`getSku()` is marked `final` in `Product`. A `final` method cannot be overridden, so no subclass can change how the stock code is returned. That keeps the SKU consistent for every product. I removed the test method afterwards.

## Question 3: Polymorphism (Checkout Payment Methods)

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Checkout for GHS 200
  Amount GHS 200.00 | Mobile Money (Telecel 0201234567) | Fee GHS 2.00 | Total GHS 202.00
  Amount GHS 200.00 | Card ending 9876 | Fee GHS 5.00 | Total GHS 205.00
  Amount GHS 200.00 | Cash | Fee GHS 0.00 | Total GHS 200.00
  Amount GHS 200.00 | Bank Transfer (Ecobank) | Fee GHS 3.50 | Total GHS 203.50
Total fees: GHS 10.50

Network enum
  MTN => MTN
  Telecel => Telecel
  AirtelTigo => AirtelTigo
  Network::from("MTN") gives MTN

Cases that must fail
  9 digits: Invalid mobile money number: 024123456
  Does not start with 0: Invalid mobile money number: 1241234567
  Letters: Invalid mobile money number: 02412345ab
  Amount 0: Amount must be more than 0
```

### In your README

**How `checkout()` gives a different result for each object.** The function is written against the `PaymentMethod` interface, so it only ever calls `getFee()` and `getName()` on whatever object it receives. It never asks which class it is. At run time PHP calls the version of those methods that belongs to the actual object: `MobileMoney` returns 1% of the amount, `CardPayment` 2.5%, `CashPayment` nothing and `BankTransfer` a flat GHS 3.50. The code of `checkout()` stays the same, but the answers differ.

**Adding a gift voucher.** I would only need to write one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the `PaymentMethod` interface or any of the four existing classes, and I could put a voucher into the same array and call `checkout()` on it straight away.

## Question 4: Abstraction (Report Exporters)

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
CSV export (extension: csv)
id,name,lab,score
10567890,"Kwaku Ofori","Lab 2",17.5
10567891,"Amina Seidu","Lab 2",19
10567892,"Boateng, Yaw","Lab 2",14
10567893,"Nana ""Bee"" Owusu","Lab 2",12.5
4 records. Generated on 2026-12-27

Markdown export (extension: md)
# DCIT 201 Lab 2 Scores

| id | name | lab | score |
| --- | --- | --- | --- |
| 10567890 | Kwaku Ofori | Lab 2 | 17.5 |
| 10567891 | Amina Seidu | Lab 2 | 19 |
| 10567892 | Boateng, Yaw | Lab 2 | 14 |
| 10567893 | Nana "Bee" Owusu | Lab 2 | 12.5 |

*4 records. Generated on 2026-12-27*

Saving
  output/lab2_scores.csv
  output/lab2_scores.md

Cases that must fail
  new ReportExporter: Cannot instantiate abstract class ReportExporter
  No rows: Nothing to export: the rows are empty
  Unsafe file name: File name may only use letters, digits, - and _
```

### In your README

**Why `export()` is final while `formatHeader()` and `formatRow()` are abstract.** The recipe for an export is the same for every format: header, then one line for each row, then the footer. Making `export()` `final` fixes that recipe in one place, so no exporter can change the order or skip a step. What differs between CSV and Markdown is only how a header and a row *look*, so those two are `abstract`: the parent says "every exporter must supply these" and each subclass fills them in its own way.

**Interface vs abstract class vs trait.**

- The **interface** `Exportable` is a promise about what an exporter can do (`export()` and `getFileExtension()`). It has no code. `saveReport()` depends only on it, so it works with any exporter.
- The **abstract class** `ReportExporter` is a partly finished class. It keeps the shared data (title, date), the shared footer and the fixed `export()` steps, and leaves the format-specific parts to its subclasses. It cannot be instantiated, as the output shows.
- The **trait** `Timestampable` is a reusable piece of code. It gives `stamp()` to any class that uses it, without any parent and child relationship. It is not a type and cannot be created on its own.

## Use of AI tools

NO AI tool wwas used