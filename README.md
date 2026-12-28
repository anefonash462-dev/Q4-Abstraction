# DCIT 201 Assignment 2: OOP Principles in PHP

- Name: Anefo Nash
- Student ID: 22480962
- Repository: https://github.com/Anefo-Nash/dcit201-assignment1-php-22480962 

## Question 1: Encapsulation

Run: `cd q1-encapsulation && php index.php`

### Output

```
Record: 12345678, Ama Mensah
Average with no scores: 0

-- Valid scores --
DCIT 201 = 85: added
DCIT 203 = 77.5: added
MATH 223 = 64: added

-- Invalid scores --
DCIT 205 = 101: rejected
DCIT 207 = -1: rejected
DCIT 201 = 90: rejected
dcit201 = 70: rejected

-- Results --
Score for DCIT 201: 85
Courses: 3
Average: 75.5
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for DCIT 999: N/A

-- Name --
New name: Ama K. Mensah

-- Errors --
Empty name: Name cannot be empty.
Short ID: Student ID must be exactly 8 digits.
Outside access: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls who can access a property: only code inside the class can read or write it.
`readonly` controls how often it can be written: it is set once and cannot be changed afterwards.

`$studentId` is public because other code needs to read it, and readonly because an ID must never change.
`$scores` is private because every new score has to pass the checks in `addScore()`. It cannot be
readonly, because scores are added after the record is created.

## Question 2: Inheritance

Run: `cd q2-inheritance && php index.php`

### Output

```
-- Summaries --
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, 128 GB

-- Expiry on 2026-12-28 --
FD-001: not expired
FD-002: expired

-- 10% off the phone --
Galaxy A15 (PH-001) - GHS 1,620.00, warranty 24 months, 128 GB
New price: 1,620.00

-- Type checks --
SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

-- Errors --
Discount must be from 0 to 100.
Invalid date: 2026-02-30
Cannot access protected property SmartPhone::$name
```

### In my README

`$name` is `protected`, so the class that declares it and all its subclasses can use it, including
`SmartPhone`, two levels down. `$sku` is `private`, so only code written inside `Product` can use it.
The object still has a SKU, and `SmartPhone` reads it through the public `getSku()` method.

Overriding `getSku()` in `FoodItem` gives this error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 27
```

`getSku()` is declared `final` in `Product`, so no subclass may replace it. PHP rejects this while
declaring the class, before any object is created, so `try/catch` cannot handle it.

## Question 3: Polymorphism

Run: `cd q3-polymorphism && php index.php`

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

-- Invalid mobile money numbers --
024123456: Phone number must be 10 digits starting with 0.
1241234567: Phone number must be 10 digits starting with 0.
02412345ab: Phone number must be 10 digits starting with 0.
```

### In my README

`checkout()` only knows that it has a `PaymentMethod`, so it can call `getName()` and `getFee()`.
At run time PHP uses the methods of the actual object's class, so each object gives its own name and
fee while `checkout()` stays the same.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, with its
own `getName()` and `getFee()`, then create it where it is needed (for example in `index.php`).
`checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

Run: `cd q4-abstraction && php index.php`

### Output

````
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,"Owusu, Yaw",64
3 records. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Owusu, Yaw | 64 |

3 records. Generated on 2026-12-28

Saved to output/lab-scores.md

-- Errors --
Cannot instantiate abstract class ReportExporter
There are no rows to export.
````

### In my README

`export()` is `final` so every exporter follows the same steps in the same order: header, rows, footer.
`formatHeader()` and `formatRow()` are `abstract` because CSV and Markdown format them differently,
so each subclass must write its own.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and cannot be created itself.
- The **trait** `Timestampable` supplies a reusable method, `stamp()`, that any class could use
  without inheriting from `ReportExporter`.

## AI use

<State For Questions 1 to 4: Claude wrote a first version of the code and this explanation.>