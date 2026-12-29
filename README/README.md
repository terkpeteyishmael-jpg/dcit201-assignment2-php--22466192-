NAME: TERKPETEY ISHMAEL TEYE

STUDENT ID: 22466192

&#x20; 



HOW TO RUN EACH QUESTION



QUESTION 1



cd q1-encapsulation

php index.php



QUESTION 2



cd q2-inheritance

php index.php



QUESTION 3



cd q3-polymorphism

php index.php



QUESTION 4



cd q4-abstraction

php index.php





LINK TO PUBLIC REPOSITORY



https://github.com/terkpeteyishmael-jpg/dcit201-assignment2-php--22466192-.git





COPY OF EACH QUESTIONS OUTPUT





QUESTION 1



===== STUDENT ACADEMIC RECORD =====



Student ID: 22466192

Student Name: John Mensah



===== ADDING SCORES =====

DCIT 201: bool(true)

DCIT 202: bool(true)

DCIT 203: bool(true)

DCIT 204: bool(true)



===== TESTING INVALID SCORES =====

Score above 100: bool(false)

Duplicate course: bool(false)

Bad course code: bool(false)



===== COURSE GRADES =====

DCIT 201 - Score: 85 - Grade: A

DCIT 202 - Score: 76 - Grade: B+

DCIT 203 - Score: 62 - Grade: C

DCIT 204 - Score: 48 - Grade: E



===== ACADEMIC SUMMARY =====

Number of Courses: 4

Average Score: 67.75



===== TESTING EMPTY NAME =====

Error: Name cannot be empty.



===== TESTING PRIVATE PROPERTY =====

Error: Cannot access private scores property.



===== TESTING READONLY PROPERTY =====

Error: Cannot modify readonly student ID.



===== END OF REPORT =====





QUESTION 2



===== CAMPUS SHOP PRODUCTS =====



===== PRODUCT SUMMARIES =====

Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-06-15

Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2027-08-20

Samsung TV (EL-001) - GHS 2,500.00 - Warranty: 24 months

Samsung Galaxy S25 (SP-001) - GHS 8,500.00 - Warranty: 24 months - Storage: 256GB



===== FOOD EXPIRY CHECK =====

Jasmine Rice expired: bool(true)

Milk Powder expired: bool(false)



===== SMARTPHONE DISCOUNT =====

Original Price: GHS 8,500.00

Price after 10% discount: GHS 7,650.00

Updated Summary:

Samsung Galaxy S25 (SP-001) - GHS 7,650.00 - Warranty: 24 months - Storage: 256GB



===== INHERITANCE TEST =====

Is SmartPhone an instance of Product? bool(true)

Is SmartPhone an instance of ElectronicItem? bool(true)

Parent class of SmartPhone: ElectronicItem



===== END OF REPORT =====





QUESTION 3



===== ONLINE CHECKOUT =====



Payment Method: MTN Mobile Money (0241234567)

Amount: GHS 200.00

Fee: GHS 2.00

Total: GHS 202.00

\-------------------------

Payment Method: Card ending in 5678

Amount: GHS 200.00

Fee: GHS 5.00

Total: GHS 205.00

\-------------------------

Payment Method: Cash Payment

Amount: GHS 200.00

Fee: GHS 0.00

Total: GHS 200.00

\-------------------------

Payment Method: Bank Transfer (GCB Bank)

Amount: GHS 200.00

Fee: GHS 3.50

Total: GHS 203.50

\-------------------------



Total Fees: GHS 10.50



===== INVALID MOBILE MONEY TEST =====

Error: Phone number must be 10 digits starting with 0.



===== END OF REPORT =====





QUESTION 4



===== CSV REPORT =====



Student ID,Name,Score

22466192,John,85

22466193,Mary,76

22466194,Peter,92

Total Records: 3

Generated on 2026-12-29



===== MARKDOWN REPORT =====



\# Student Scores Report



| Student ID | Name | Score |

| --- | --- | --- |

| 22466192 | John | 85 |

| 22466193 | Mary | 76 |

| 22466194 | Peter | 92 |

Total Records: 3

Generated on 2026-12-29



===== SAVING REPORTS =====









README ANSWERS FOR EACH QUESTION



Question 1: Encapsulation – Student Academic Record



&#x20;1. Difference between private and readonly



The `private` access modifier prevents a property from being accessed directly outside the class in which it is declared. It protects the data from unauthorized access.



The `readonly` modifier allows a property to be initialized only once. After it has been assigned a value, it cannot be changed.







2\. Why is $studentId public and readonly?



The `$studentId` property is public so that other parts of the program can read the student's ID directly. It is readonly because the ID must remain unchanged after the student record is created.





3\. Why is $scores private?



The `$scores` property is private to protect students' academic records. Other parts of the program cannot modify scores directly. Scores must be added through the `addScore()` method, which validates the course code, score range and duplicate courses before accepting a score.



Conclusion



Encapsulation protects important student information and ensures that data is accessed and modified through controlled methods.













Question 2: Inheritance – Campus Shop Products







1\. Why can SmartPhone access $this->name but not $this->sku?



The `$name` property is protected in the Product class. Protected properties can be accessed inside the class and its subclasses.



The `$sku` property is private. Private properties can only be accessed directly inside the class where they are declared.



Therefore, SmartPhone can access `$this->name` through inheritance but cannot directly access `$this->sku`.



The SKU can still be obtained using the public `getSku()` method inherited from Product.







2\. What happens when trying to override getSku() in FoodItem?



The `getSku()` method in Product is declared as final.



If I try to override it inside FoodItem, PHP produces this error:



```text

Fatal error: Cannot override final method Product::getSku()

```



This happens because a final method cannot be overridden by a child class.



The final keyword prevents subclasses from changing the implementation of that method











Question 3: Polymorphism – Checkout Payment Methods







1\. How does checkout() give different results for each object without changing its code?



The checkout() function accepts an object that implements the PaymentMethod interface.



Each payment class provides its own implementation of the `getName()` and `getFee()` methods.



For example:



\- MobileMoney calculates a fee of 1%.

\- CardPayment calculates a fee of 2.5%.

\- CashPayment returns no fee.

\- BankTransfer charges a fixed fee of GHS 3.50.



The checkout() function calls the same methods for every payment object. Each object responds according to its own implementation.



This is polymorphism because different objects can be treated through the same interface while behaving differently.



2\. How would I add a new payment type such as a gift voucher?



I would create a new class called GiftVoucher that implements the PaymentMethod interface.



The class would provide its own `getName()` and `getFee()` methods.



For example, a gift voucher could have no transaction fee.



I would not need to change the existing checkout() function because it already accepts any object that implements PaymentMethod.











Question 4: Abstraction – Report Exporters







1\. Why is export() final while formatHeader() and formatRow() are abstract?



The `export()` method is final because the main export process should remain the same for all report exporters.



It controls the steps of generating the header, processing each row and generating the footer.



The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting.



For example, CsvExporter separates values using commas, while MarkdownExporter formats the data as a Markdown table.



Making these methods abstract forces each subclass to provide its own implementation.







2\. Difference between an interface, an abstract class and a trait



Interface



The Exportable interface defines methods that implementing classes must provide. In this program, it requires `export()` and `getFileExtension()`.



Abstract Class



The ReportExporter abstract class provides shared functionality for the exporters. It contains the title, date, timestamp functionality and the common export process.



It also defines abstract methods that subclasses must implement.



Trait



The Timestampable trait provides reusable functionality through the `stamp()` method. It allows the ReportExporter class to generate a timestamp without needing to inherit from another class.





3\. How the three concepts work together



The Exportable interface establishes the required methods.



The ReportExporter abstract class provides the common report-generation process.



The Timestampable trait provides reusable timestamp functionality.



CsvExporter and MarkdownExporter extend ReportExporter and implement their own formatting methods.







