# Replacement and Additional Documentation Content

Use the following content to replace the short **Objective** and **System Analysis** text and expand the **Testing** section in the existing report. Keep the existing title, acknowledgement, diagrams, screenshots, data dictionary and conclusion. Insert a page break before each numbered major section. The test cases below are proposed cases with expected outcomes; retain “Pass” only for the twelve cases already recorded as executed, and fill the actual result of each new case after it is run.

## Objective

### Main Objective

The main objective of Fashion with Footwear is to develop a web-based footwear shopping and store-management system that makes product discovery and order handling more organised. Customers can use a browser to browse footwear, inspect product information, select a size where sizes are available, maintain a cart and wishlist, enter delivery details, and place an order. Store staff can use the administrative area to maintain categories and products, monitor orders, and update order and payment statuses. The system combines these tasks with a MySQL database so the information entered in one part of the application can be used consistently by the other parts.

### Specific Objectives

1. **Make the catalogue available online.** Present active footwear products with names, photographs, descriptions, prices, categories, stock information and available sizes. This lets a customer review the catalogue without first visiting the physical store.

2. **Organise products for easier discovery.** Arrange footwear in categories and, where required, parent and child categories. Provide search, category selection, price filtering and sorting so customers can narrow a large catalogue to items relevant to them.

3. **Provide customer accounts.** Allow a new customer to register and an existing customer to sign in using a username or email and password. Store password hashes rather than plain-text passwords, and use authenticated sessions to make account-specific pages available only to the signed-in user.

4. **Support product inspection.** Show a dedicated product view with available details and images. Where a product has selectable sizes, allow the shopper to choose a size before adding the item to the cart, so the selected variant is carried into the order record.

5. **Make shopping activity convenient.** Let signed-in customers add products to a cart, update quantities, remove items and review their payable amount. Provide a wishlist for saving products for later consideration without treating them as an immediate purchase.

6. **Validate orders before acceptance.** Require a non-empty cart, complete recipient and address details, a supported delivery option, a supported payment option and sufficient available stock before an order is created. Recheck inventory during order processing so an order does not rely only on an earlier catalogue view.

7. **Record useful order information.** Save the customer, order total, shipping fee and method, payment method and status, shipping details, estimated delivery date and item-level quantities, sizes and prices. Keeping the item price in the order preserves the amount used at purchase time if a catalogue price changes later.

8. **Handle inventory with order activity.** Deduct product stock when an order is placed, prevent quantities above available inventory and restore stock when an eligible order is cancelled. Use a database transaction for related order changes so partial writes can be rolled back if processing fails.

9. **Offer a clear payment workflow.** Support the project's configured checkout choices and Razorpay test-mode flow. Keep online payment pending until the return values and signature are verified by the server; record a successful verification as paid and an invalid verification as failed.

10. **Give administrators practical controls.** Protect the administration pages by role and provide interfaces to add, edit, activate, deactivate, feature and remove products, manage categories, inspect orders, and update order or payment status. The goal is to manage routine store data through the application rather than direct database editing.

11. **Keep customer account activity separate.** Show customers their own profile, saved items, cart and order history. Restrict order viewing and cancellation to the order owner, and allow administrators to perform the additional management tasks required by the store.

12. **Provide a maintainable academic implementation.** Use PHP for server-side application logic, MySQL for persistent records, PDO prepared statements for database operations, and HTML, CSS, Bootstrap and JavaScript for the interface. Keep shared initialization and helper logic in reusable project files so common operations are handled consistently.

13. **Make the interface approachable.** Arrange customer and administrative pages around familiar tasks, provide feedback after form submissions and show validation errors in understandable language. A user should be able to complete the normal shopping path without needing technical knowledge.

14. **Support local demonstration and further development.** Run the system in a local XAMPP environment with project images and a MySQL database. Keep the code and data structure understandable enough to add future functions such as live payment credentials, delivery tracking, reviews, offers and reports.

### Objective Boundaries

The objectives describe what the current project is designed to provide. Razorpay is configured for test-mode demonstration, so the report should not describe it as a production payment service. The project does not currently provide courier-company tracking, a recommendation engine, customer product reviews, coupon management or multi-vendor selling. These are possible future extensions rather than completed functions.

## System Analysis

### Problem Definition

Traditional footwear shopping often depends on customers visiting a store or contacting staff to learn which products, sizes and prices are available. This limits when and where customers can shop, and makes it harder to compare items at their own pace. For the shop, maintaining product details, photographs, stock counts and order records across paper notes or separate files can take time and make it difficult to keep information consistent.

The project addresses these needs by providing an online catalogue and a shared database-backed workflow for customer and store activities. In particular, it is designed to reduce the following problems:

1. **Limited access to product information:** Customers may not be able to browse the footwear range outside shop hours or without travelling to the store. The website presents active products and categories through a browser.
2. **Difficulty finding relevant products:** A large or changing product range can be difficult to review manually. Search, category browsing, price filtering and sorting help customers narrow down the available products.
3. **Unclear product and size availability:** Customers need product details, images, prices and available size choices before deciding what to buy. The catalogue and product pages bring these details together, while stock checks help prevent an order for quantities no longer available.
4. **Manual cart and price calculation:** Keeping track of selected footwear, sizes, quantities and totals by hand can cause confusion. The cart records selected items and recalculates amounts before checkout.
5. **Scattered customer and order records:** When customer details and orders are maintained separately, staff may spend time locating the correct record or repeating data entry. The application associates customer accounts with their carts, wishlists and order history.
6. **Order details being incomplete or inconsistent:** Orders require recipient, contact, address, delivery and payment information. Checkout validation checks required fields and supported choices before creating an order record.
7. **Inventory errors during sales and cancellation:** Manual stock updates can be missed, especially when an order is cancelled. The system checks stock during checkout, deducts the ordered quantity when an order is placed and restores it when an eligible order is cancelled.
8. **Limited visibility into order progress:** Customers may otherwise need to contact the store to confirm what they ordered or whether payment and fulfilment statuses changed. The order history displays recorded order details and separate order and payment statuses.
9. **Difficulty managing catalogue updates:** Updating products, categories, prices, images and availability directly in records can be error-prone for non-technical store staff. The admin area provides forms to manage these records through the application.
10. **Risk of unauthorized changes or data exposure:** Public visitors should not be able to use customer account functions or change store records. Authentication and role checks separate customer operations from protected administrative pages, while customer order queries are scoped to the signed-in account.
11. **Uncertainty about online payment confirmation:** A browser returning from a payment page is not sufficient evidence that a transaction was confirmed. The Razorpay flow verifies the payment signature on the server before marking the payment as paid.
12. **Lack of a consistent record for later review:** Product, cart and order data stored in related database tables can be retrieved for customer history and administration, helping the store review previous transactions and current catalogue details.

These points describe the operational problems the project is intended to address. The application supports online browsing and order recording, but it does not itself deliver products, guarantee the physical accuracy of stock entered by an administrator, settle cash-on-delivery payments, or provide courier tracking. Those activities still require store procedures or future system extensions.

### 1. Purpose and System Context

System analysis identifies the users, information, processes and constraints that the application must address. Fashion with Footwear is a database-driven web application with two principal user roles: customers and administrators. Customers use the public storefront and account pages to discover products and manage shopping activity. Administrators use a protected section to maintain the catalogue and process store orders. PHP pages receive browser requests, validate submitted values, communicate with MySQL and return an updated page or redirect. Product photographs and other uploaded images are stored as files, while their paths and associated product data are recorded in the database.

The system is intended for a small footwear retailer or an academic demonstration of a retail workflow. Its central record is the product catalogue. A customer selects catalogue items and variants, stores intended purchases in a cart, submits delivery details and creates an order. The administrator then reviews that order and updates its progress. The database connects users, products, categories, carts, wishlists and orders so that the application can retrieve information according to the signed-in user and the requested operation.

### 2. Existing System and Its Limitations

In a manual or minimally digital store, product information may be kept in notebooks or separate spreadsheets. A customer usually has to contact or visit the store to learn which styles and sizes are available. Staff may answer the same availability questions repeatedly, compare stock records by hand, and write orders in more than one place. These steps take time and can lead to missed updates, duplicate records, incorrect quantities or difficulty finding a customer's earlier purchase.

Manual records also make it harder to present a consistent catalogue outside store hours. Product descriptions and photographs may be scattered across different channels, and a change to price or availability may not be reflected everywhere. Order progress can require follow-up calls because there is no shared order record that both the store and customer can consult. These limitations do not mean that every physical store experiences the same problems; they describe the types of operational difficulty this project is designed to reduce.

### 3. Proposed System

The proposed system stores catalogue and transaction information in a relational database and exposes the main activities through a browser interface. A visitor can explore publicly available products and categories. A customer can register or sign in to use account-based facilities such as the cart, wishlist, checkout, profile and order history. During checkout, the application validates recipient information and delivery selections, checks stock, calculates the order amount and creates an order with its line items. The resulting record can be viewed by the customer and managed by an administrator.

The administration area provides a controlled interface for maintaining products and categories and handling orders. Product information includes price, stock, visibility and featured state; uploaded photographs are associated with product records. Order and payment states are stored separately so that delivery progress is not confused with whether payment has been confirmed. For online payment, the application depends on the server-side Razorpay verification flow rather than treating a browser return alone as proof of payment.

### 4. Stakeholders and User Roles

**Visitor:** A visitor is a person who has not signed in. The visitor can view public pages and browse products that are active and visible. Account-specific operations require authentication.

**Customer:** A customer has a registered account. The customer can sign in, update profile information, save products to a wishlist, add products and sizes to a cart, update cart quantities, submit a checkout and view the account's order history. Customer operations should be scoped to that customer's own records.

**Administrator:** An administrator signs in with an administrative role. The administrator can use the administrative dashboard, manage catalogue data, organize categories, review orders and update permitted order and payment statuses. Administrative pages are protected by a role check.

**Store operator or owner:** This stakeholder uses the information maintained by the application to prepare orders, monitor available stock and keep the product catalogue current. In this project, these responsibilities are represented by the administrator role.

### 5. Functional Requirements

1. The system shall display active products and relevant category information to visitors.
2. The system shall allow customers to create accounts using a username, email and password and reject duplicate usernames or email addresses.
3. The system shall authenticate registered users and maintain their identity through a server-side session.
4. The system shall permit customers to search and filter the catalogue using the supported product criteria.
5. The system shall show product details and available size choices where the product defines sizes.
6. The system shall allow a signed-in customer to add, update and remove cart items and save or remove wishlist items.
7. The system shall require a non-empty cart and valid shipping information before creating an order.
8. The system shall validate the selected shipping and payment options against supported values.
9. The system shall check product availability and requested quantity before order placement and update stock consistently with the order transaction.
10. The system shall store an order header and its associated item details, including quantity, selected size and purchase price.
11. The system shall allow customers to view only their own order records and cancel only orders that meet the application's cancellation rules.
12. The system shall allow administrators to create and maintain products and categories through protected pages.
13. The system shall allow administrators to review orders and apply supported status changes.
14. The system shall represent payment status independently from order fulfilment status and verify Razorpay signatures before confirming online payment.
15. The system shall report validation failures or operation outcomes with feedback suitable for the user.

### 6. Non-Functional Requirements

**Usability:** Navigation and forms should use understandable labels and familiar shopping patterns. Validation feedback should identify what the user needs to correct.

**Security:** Passwords are stored as hashes. Database operations use PDO and prepared statements in the application. Customer and administrator pages check authentication and role. Session cookies use HTTP-only and SameSite settings, and authenticated sessions are regenerated after login. The project applies idle and maximum session lifetimes. Upload handling restricts file extensions, though a production deployment should add further file-content and size validation.

**Data integrity:** Relational keys connect dependent records. Order creation and stock changes should succeed or fail together using a transaction. Prices and totals are stored in decimal columns to represent currency values more appropriately than floating-point columns in the database.

**Performance:** The application targets a small academic or small-store dataset and a standard local PHP/MySQL setup. Catalogue and order queries should remain responsive for this scale. Large catalogues or heavy concurrent traffic may require query tuning, pagination, image optimization and a production hosting setup.

**Compatibility:** The application is designed to run in a modern web browser and a PHP/MySQL environment such as XAMPP. The project uses responsive interface resources, but final appearance can still vary with browser, screen size and local configuration.

**Maintainability:** Shared initialization, schema and helper functions reduce duplication. Table relationships and named fields make the stored data easier to understand. New functions still require corresponding database changes, input validation and regression testing.

**Availability and recovery:** In the local project setup, availability depends on the computer and local server being running. Regular database backups and production hosting are needed for dependable public use; the project does not itself provide a complete backup service.

### 7. Inputs, Processing and Outputs

**Inputs** include account details, search and filter values, selected product and size, cart quantities, profile fields, shipping name and address, delivery method, payment method, order notes and administrator product, category or status changes. Image files are another input for profile or catalogue image upload.

**Processing** includes input validation, account lookup, password verification, category and product retrieval, cart calculations, shipping-fee selection, inventory checks, order creation, payment-signature verification, stock adjustment and order status updates. The server should recalculate important values such as stock and the order amount from trusted database values rather than trusting a total supplied by the browser.

**Outputs** include catalogue and product pages, cart summaries, validation messages, order confirmations, customer order history, administrative product and category lists, order status and payment status. Persistent outputs are written to the relevant MySQL tables; uploaded images are stored in the project's uploads directory and referenced by their stored paths.

### 8. Main Process Analysis

**Account process:** A customer submits registration details. The application checks that required values are present, validates the email format and checks for an existing username or email. On success, it hashes the password and stores the account. During login, it locates the account and verifies the submitted password against the stored hash before starting an authenticated session.

**Catalogue process:** A page request supplies optional search, category, price or sorting criteria. The application retrieves matching active catalogue records and displays product information. A product detail request identifies the selected product and provides its description, images, availability and size options.

**Cart process:** An authenticated customer selects a product, a supported size where applicable, and a quantity. The application records the cart item under the customer's account. When the cart is viewed or updated, the page recalculates line and basket amounts using product records. The cart is a preparation stage; its presence does not itself create an order or guarantee that stock remains available until checkout.

**Checkout process:** The customer supplies recipient and address information and selects a delivery and payment method. The application validates required address fields and contact-number format, confirms that the chosen options are supported and checks the current quantity against stock. If the checks pass, the application uses a database transaction to create the order and line items and adjust related records. If an error occurs during the transaction, it can roll back incomplete writes. The application then reports the result and makes the order available in the customer's order history.

**Payment process:** For cash on delivery, payment remains outstanding until handled outside the online gateway flow. For Razorpay test mode, the application creates or associates a gateway order and records the local order. A successful browser response is submitted to the server, which checks the local order belongs to the signed-in customer and verifies the signature using the configured secret. A valid signature updates the payment status to paid; a missing or invalid signature leaves payment unconfirmed or records failure.

**Cancellation process:** A customer requests cancellation for an order in an allowed state. The application checks ownership, current order status and cancellation eligibility, then restores the quantities for the order items and marks the order cancelled. If a paid order is cancelled through an allowed administrative action, its payment status can be changed to refunded. Repeated cancellation should be rejected to avoid restoring stock twice.

**Administration process:** An administrator signs in and opens a protected page. Product operations validate supplied fields and associate image paths, category and stock with the product. Category operations maintain the grouping structure. Order operations retrieve order and item details and update permitted statuses. Changes are stored in MySQL so subsequent customer and administration pages show the current values.

### 9. Data Requirements and Relationships

The database uses related tables to avoid storing every activity in one large record. The `users` table stores account identity, role and profile-related information. `categories` organizes the catalogue and can represent parent-child relationships. `products` stores the main catalogue details, including category, name, price, stock and visibility. `product_images` supports a product image gallery. `cart_items` records a customer's selected product, size and quantity; `wishlist` records saved product references. `orders` stores the order-level information, while `order_items` stores each purchased product, size, quantity and price at the time of the order.

One user may have multiple cart items, wishlist entries and orders. One order may contain multiple order items. A product may appear in many carts, wishlists and order items over time. A category may have many products and may have child categories. Foreign-key relationships maintain references between these records. The exact fields and constraints are documented in the report's data dictionary and should be kept consistent with the current database schema.

### 10. Constraints, Assumptions and Dependencies

The local system depends on a working PHP runtime, a MySQL-compatible server, correct database credentials, the project files and a browser. Online payment test flow additionally depends on valid Razorpay test credentials and network access to the gateway. If the gateway is not configured, online payment verification cannot complete successfully.

The project assumes that an administrator maintains correct catalogue prices, stock quantities, categories and product visibility. It assumes customer-provided delivery details are meaningful; the current application can validate presence and basic format but does not independently verify a postal address. The system is intended as a single-store project with a limited scale. Live payment settlement, courier integration, tax invoices and production-grade operational monitoring are outside the current implementation.

### 11. Feasibility Study

#### 11.1 Technical Feasibility

The project is technically feasible because its core stack is commonly available and runs on a standard computer. PHP handles the server-side pages and business rules, MySQL stores structured application data, and XAMPP can provide a local Apache and database environment for development and demonstration. HTML, CSS, Bootstrap and JavaScript provide the browser interface. PDO provides the database-access layer, while local image files support product and profile visuals.

The system does not require specialized equipment. A laptop or desktop with a modern browser, a PHP-compatible server, MySQL or MariaDB, sufficient memory and disk space for the database and image collection is adequate for the expected academic workload. The project uses a modular set of PHP files and reusable includes, so common database and session behavior can be maintained without introducing a complex deployment platform.

The main technical dependencies are correct PHP and database configuration, a schema compatible with the application, writable upload storage, and valid gateway test credentials if Razorpay is demonstrated. A public deployment would need additional setup for HTTPS, production credentials, access control, secure file handling, backups and monitoring. Therefore, the current implementation is feasible for local demonstration and small-scale evaluation; a production service would require operational hardening.

#### 11.2 Economic Feasibility

The project is economically feasible for an academic prototype because PHP, MySQL/MariaDB, Bootstrap and XAMPP are available without per-seat licensing costs for this use. Development can be performed with an ordinary computer and a code editor. The project does not require a paid cloud platform, specialist hardware or a large development team to demonstrate its core workflows.

Costs may arise if the system is later published for public use. These can include domain registration, hosting, payment gateway transaction charges, email or notification services, backup storage and ongoing maintenance. Those costs are deployment choices and are not necessary for local project evaluation. The current project therefore has a low initial cost while leaving room for a business to assess operating expenses before a real launch.

#### 11.3 Operational Feasibility

The project is operationally feasible because its primary actions correspond to familiar shopping tasks. Customers browse products, add items to a cart, submit delivery details and review previous orders. Administrators use forms and lists to maintain the catalogue and process orders. The interface reduces the need for users to understand database operations or edit records directly.

Adopting the system would require the store operator to enter accurate product names, images, prices and stock and to review order status regularly. Staff would also need a clear routine for fulfilment, cash-on-delivery collection, refunds and customer support, since the software records these activities but does not physically deliver products or settle cash. For a small store or demonstration environment, these responsibilities are manageable.

#### 11.4 Schedule Feasibility

The project is feasible within an academic development schedule because it can be divided into manageable stages: requirements and workflow analysis, schema planning, storefront development, account and shopping functions, administration functions, payment flow, interface refinement, and validation/documentation. Each stage builds on the database and functions completed in earlier stages. The local development environment allows the application to be demonstrated without waiting for a separate hosting deployment.

Schedule risk is highest when database structure, payment behavior or scope changes late in development. Keeping a clear list of implemented and future features, using a stable schema, and validating each user flow as it is built helps control this risk. Features such as courier tracking and product reviews can remain future enhancements so they do not prevent completion of the core ordering workflow.

#### 11.5 Legal, Privacy and Security Considerations

The application handles account identifiers, contact details and delivery addresses, so access to this information should be limited to the account owner and authorized administrators. Password hashing, session protection, role checks and prepared database statements reduce common risks in the implemented academic system. Images and product descriptions should be uploaded or used only when the project owner has the right to use them.

Before any real public deployment, the operator would need to assess applicable privacy, consumer-protection, payment and record-retention obligations for the deployment location. The local project is a prototype and does not by itself provide a complete legal or compliance program. Gateway secrets must remain server-side and must not be committed to a public repository.

#### 11.6 Feasibility Conclusion

The proposed system is technically, economically, operationally and schedule feasible for its stated purpose: an academic footwear e-commerce application and small-scale demonstration. It uses accessible tools, ordinary computer hardware and workflows that can be understood by customers and store administrators. Its suitability for a live commercial operation depends on additional deployment, security, privacy, payment and support arrangements.

### 12. System Analysis Conclusion

The analysis shows that the project addresses a defined set of catalogue, shopping, inventory and order-management needs through a browser-based application backed by MySQL. Its customer and administrator roles separate day-to-day shopping from store maintenance. Its data model links accounts, products, carts, wishlists and orders, while validation and transaction-based processing help maintain consistent order data. The analysis also establishes the system's limits: it is intended for local or small-scale demonstration, uses test-mode payment support and does not include external delivery tracking or several advanced retail services. These findings provide the basis for the system design diagrams and the implementation described in the remaining report.

## Testing and Validation

### Testing Approach

Testing checks whether an individual operation accepts valid information, rejects invalid or incomplete information and leaves related application data in a consistent state. The existing report lists twelve positive or expected-success cases and marks them “Pass.” Those results are retained as the report's existing record. The additional cases below extend coverage with negative inputs, boundary conditions, authorization checks and error handling. They are specified as test cases with expected outcomes; record their actual result only after executing them in the running project.

Testing can be carried out using separate customer and administrator accounts and a controlled database containing active products, inactive products, products with different sizes, and products with both low and sufficient stock. Before destructive cases such as cancellation or product deletion, record the initial order and stock values so the final state can be compared. Payment tests require a configured Razorpay test account for gateway responses; an invalid or missing signature can be submitted as a negative verification case. Test data should be restored between runs where a case changes persistent records.

The following status terms are used: **Pass** means the observed output matched the expected result; **Fail** means it did not; **Not Run** means no observed result has been recorded. The initial report's 12 cases are labelled “Pass” because that is what the supplied PDF states. The new cases are labelled “Not Run” until executed.

### Existing Positive Test Cases (from submitted report)

| No. | Test case | Input / action | Expected result | Reported result |
|---:|---|---|---|---|
| 1 | User registration | Submit a new username, valid email and matching password confirmation. | Account is created and stored; password is saved as a hash. | Pass |
| 2 | Login with correct credentials | Sign in using a registered username or email and correct password. | Authentication succeeds and the customer reaches an allowed page. | Pass |
| 3 | Login with incorrect password | Submit a registered account with a wrong password. | Access is denied and an error message is shown. | Pass |
| 4 | Add product to cart | Add an available product to the cart. | Item appears with the selected quantity and current price. | Pass |
| 5 | Update cart quantity | Increase or decrease a cart item's quantity. | The cart reflects the updated quantity and recalculated amount. | Pass |
| 6 | Empty cart checkout | Attempt checkout without cart items. | Checkout is blocked and the customer is returned to the cart with feedback. | Pass |
| 7 | Stock validation | Request more units than the available stock. | The purchase is blocked and a stock warning is shown. | Pass |
| 8 | Order placement | Submit valid delivery details and a supported payment method. | Order and associated order items are stored successfully. | Pass |
| 9 | Admin product update | Add or edit a product with valid values. | Updated catalogue data is saved and appears in the product list. | Pass |
| 10 | Order status update | Admin changes an order to a supported status. | The selected status is saved and displayed correctly. | Pass |
| 11 | Order cancellation | Cancel an eligible order. | Order is marked cancelled and the ordered stock is restored once. | Pass |
| 12 | Payment flow | Complete the configured Razorpay test-mode payment. | A valid verified transaction updates the payment status. | Pass |

### Additional Positive Test Cases

| No. | Test case | Input / action | Expected result | Actual result |
|---:|---|---|---|---|
| 13 | Register with unused account details | Submit a unique username, unused valid email and matching password. | Account is created; the stored password is not readable as the original value. | Not Run |
| 14 | Sign in with username | Use a valid username and its password. | The account is authenticated and the expected page is displayed. | Not Run |
| 15 | Sign in with email | Use a valid email and its password. | The same registered account is authenticated. | Not Run |
| 16 | Category browsing | Open a category that has active products. | The page lists products belonging to that category and its supported descendants. | Not Run |
| 17 | Search for an existing product | Enter a word contained in an active product name. | Matching products are displayed. | Not Run |
| 18 | Filter and sort catalogue | Apply a valid category or price range and select a supported sort order. | Results meet the selected filter and appear in the requested order. | Not Run |
| 19 | Open product details | Select an active catalogue item. | Product name, description, price, images and available size choices are shown. | Not Run |
| 20 | Add product with selected size | Select a supported size and add the product to the cart. | Cart line retains the selected size and requested quantity. | Not Run |
| 21 | Add two sizes of the same product | Add the same product using two valid sizes. | Cart shows distinct lines for the two size variants. | Not Run |
| 22 | Save item to wishlist | Signed-in customer saves an active product. | Product appears in that customer's wishlist. | Not Run |
| 23 | Remove item from wishlist | Remove a saved wishlist entry. | The entry is removed without deleting the product from the catalogue. | Not Run |
| 24 | Checkout with standard delivery | Place an eligible order using standard delivery. | Delivery option and applicable fee are stored and included in the total. | Not Run |
| 25 | Checkout with express delivery | Place an eligible order using express delivery. | Express option, fee and estimated date are reflected in the order. | Not Run |
| 26 | Checkout with store pickup | Place an eligible order using pickup. | Pickup is stored and no delivery fee is applied. | Not Run |
| 27 | Free standard delivery threshold | Build a cart meeting the configured free-delivery threshold and choose standard delivery. | Standard delivery fee is set to zero and the displayed order total is recalculated. | Not Run |
| 28 | Save address during checkout | Submit valid shipping details with the save-address option enabled. | Order receives the submitted address and the account address is updated where supported. | Not Run |
| 29 | View own order history | Sign in as the customer who placed an order and open order history. | Only that customer's orders and related details are displayed. | Not Run |
| 30 | Customer cancels eligible pending order | Request cancellation for an owned pending order. | Order is cancelled and each line's stock is restored exactly once. | Not Run |
| 31 | Admin creates product with image | Submit valid product information and a supported image. | Product and image reference are saved and the product is visible according to its status. | Not Run |
| 32 | Admin creates product gallery | Submit a product with multiple supported gallery images. | Image records are associated with the product and appear in its gallery. | Not Run |
| 33 | Admin creates category | Submit a valid category name and description. | Category is stored and becomes available in relevant category lists. | Not Run |
| 34 | Admin creates child category | Select a valid parent and add a child category. | Parent-child relation is stored and category navigation remains organized. | Not Run |
| 35 | Admin deactivates product | Change an active product to inactive. | Product is no longer offered in the public active catalogue while its record remains manageable. | Not Run |
| 36 | Admin changes order payment status | Apply a supported payment-status update to an order. | Payment status changes without incorrectly overwriting the fulfilment status. | Not Run |
| 37 | Logout | Use the logout action after signing in. | Session is destroyed and protected pages require authentication again. | Not Run |
| 38 | Profile update | Submit valid profile information for the signed-in customer. | The new profile data is stored and shown on the profile page. | Not Run |

### Negative and Boundary Test Cases

| No. | Test case | Input / action | Expected result | Actual result |
|---:|---|---|---|---|
| 39 | Registration with required field missing | Submit registration with username, email or password blank. | Registration is rejected and a required-field message is displayed. | Not Run |
| 40 | Registration with malformed email | Submit an email that is not in a valid email format. | Account is not created and an email validation error is displayed. | Not Run |
| 41 | Registration with mismatched passwords | Enter different password and confirmation values. | Registration is rejected and the mismatch is reported. | Not Run |
| 42 | Registration with existing username | Submit an already-used username with another email. | Duplicate account is rejected and existing data remains unchanged. | Not Run |
| 43 | Registration with existing email | Submit an already-used email with a different username. | Duplicate account is rejected and no second user is created. | Not Run |
| 44 | Login with unknown account | Submit a username/email that does not exist. | Authentication fails with a generic invalid-credentials message. | Not Run |
| 45 | Login with blank credentials | Submit the login form with username/email or password omitted. | Authentication is not granted and a completion message is shown. | Not Run |
| 46 | Direct access to customer-only page | Open cart, checkout or account order page without a valid session. | The request is redirected to login or otherwise denied. | Not Run |
| 47 | Customer opens admin page | Sign in as a customer and request an administrative URL directly. | Access is denied or redirected; no administrative data or controls are exposed. | Not Run |
| 48 | Visitor attempts cart mutation | Submit a cart update without an authenticated customer session. | The mutation is rejected and no cart record is created or changed. | Not Run |
| 49 | Invalid product identifier | Open product details with a non-numeric or nonexistent product ID. | A not-found or safe redirect response is shown; no unrelated record is exposed. | Not Run |
| 50 | Invalid category identifier | Request a category using an invalid or nonexistent ID. | No unrelated products are returned and the page handles the invalid selection safely. | Not Run |
| 51 | Search with special characters | Search using quotes, SQL punctuation or script-like text. | Input is handled as search text; the query does not fail or execute as SQL or markup. | Not Run |
| 52 | Price range with minimum above maximum | Submit a valid numeric minimum greater than the maximum. | The filter is rejected, normalized or returns no misleading results; the page remains usable. | Not Run |
| 53 | Add inactive product to cart | Attempt to add a deactivated product through a direct request. | The item is not accepted for purchase. | Not Run |
| 54 | Add out-of-stock product | Attempt to add a product whose stock is zero. | The application blocks the purchase or prevents checkout with a clear availability message. | Not Run |
| 55 | Add unsupported size | Submit a size not offered for the selected product. | The invalid variant is rejected and is not stored as a valid cart line. | Not Run |
| 56 | Set cart quantity to zero | Submit zero as the quantity for an existing line. | The application rejects the invalid quantity or removes the line only if that is the documented UI action. | Not Run |
| 57 | Set cart quantity to negative value | Submit a negative quantity by editing the request. | Negative quantity is rejected and totals and stock remain unchanged. | Not Run |
| 58 | Set cart quantity above stock | Set quantity to greater than current inventory. | Update or checkout is blocked and inventory is unchanged. | Not Run |
| 59 | Stock changes after item enters cart | Add an item, reduce its stock through another action, then submit checkout. | Checkout rechecks current stock and rejects the order if quantity is no longer available. | Not Run |
| 60 | Checkout with empty required address | Leave recipient, address line, city, state, postal code or country blank. | Order is not created and a validation message identifies incomplete shipping details. | Not Run |
| 61 | Checkout with malformed contact number | Enter letters or too few digits in the shipping phone field. | Order is not created and contact-number validation is displayed. | Not Run |
| 62 | Checkout with unsupported delivery method | Submit an altered delivery-method value. | Unsupported choice is rejected or replaced safely; order is not charged an arbitrary fee. | Not Run |
| 63 | Checkout with unsupported payment method | Submit a payment-method value not offered by the application. | Unsupported method is rejected and no order is created with that value. | Not Run |
| 64 | Submit altered browser total | Change a displayed total before submitting checkout. | Server-calculated product and shipping values determine the saved total; client value is not trusted. | Not Run |
| 65 | Simulate database error during order creation | Cause a controlled failure after order processing begins. | Transaction rolls back partial order or stock changes; data remains consistent. | Not Run |
| 66 | Customer views another customer's order | Change the requested order identifier to an order owned by a different account. | Access is denied and the other customer's details are not displayed. | Not Run |
| 67 | Customer cancels another customer's order | Submit a cancellation request for an order owned by another account. | Cancellation is rejected; order status and inventory remain unchanged. | Not Run |
| 68 | Customer cancels completed order | Request cancellation after the order is completed. | Cancellation is rejected according to the customer cancellation rules. | Not Run |
| 69 | Cancel the same order twice | Submit a second cancellation after the first succeeded. | Second request is rejected and stock is not restored a second time. | Not Run |
| 70 | Cancel paid order without approval | Customer attempts to cancel a paid order when approval is required. | Request is rejected or routed to support according to the configured rule; status is unchanged. | Not Run |
| 71 | Razorpay callback omits a required value | Submit verification without payment ID, gateway order ID or signature. | Payment is not marked paid and the flow reports payment failure. | Not Run |
| 72 | Razorpay invalid signature | Submit a payment response with a deliberately incorrect signature. | Signature verification fails and payment is not marked paid. | Not Run |
| 73 | Razorpay order belongs to another customer | Submit a valid-looking callback against an order ID not owned by the signed-in user. | Verification is rejected; the other customer's order remains unchanged. | Not Run |
| 74 | Razorpay payment not configured | Attempt online payment with missing test credentials. | Payment cannot be verified and is not recorded as paid; the application returns a safe failure message. | Not Run |
| 75 | Admin product with missing name | Submit a product without its required name. | Product is rejected with validation feedback and no incomplete record is created. | Not Run |
| 76 | Admin product with negative price or stock | Submit negative price or stock values by editing the request. | Invalid values are rejected or safely normalized according to the application rules; invalid inventory is not stored. | Not Run |
| 77 | Admin uploads unsupported file extension | Upload a file such as an executable renamed as a product image. | Upload is rejected and no executable file is made available through uploads. | Not Run |
| 78 | Admin uploads failed or oversized image | Simulate a failed upload or exceed configured upload limits. | Product save reports the image error; no invalid file path is recorded as a successful image. | Not Run |
| 79 | Admin uses nonexistent category ID | Submit a product referencing a category that does not exist. | Invalid relation is rejected and no product with a broken category reference is saved. | Not Run |
| 80 | Customer changes profile picture to unsupported file | Upload an unsupported profile image type. | Upload is rejected and the prior profile image remains intact. | Not Run |
| 81 | Repeated form submission | Refresh or resubmit after creating an order. | The application avoids unintended duplicate order creation where its flow supports this protection; otherwise document the observed behavior. | Not Run |
| 82 | Session expires after inactivity | Leave an authenticated session idle beyond the configured timeout and request a protected page. | Session is invalidated and login is required again. | Not Run |
| 83 | Malicious markup in text field | Submit HTML/script markup in a name, note or search field. | Displayed text is safely escaped and does not execute in the browser. | Not Run |
| 84 | Invalid order status from altered request | Submit an order status outside the supported values. | Update is rejected and the stored order status remains valid. | Not Run |

### Test Execution Record

The supplied report records all twelve original test cases as passed. The additional cases in this expanded matrix have an initial status of **Not Run** because the PDF does not contain execution evidence for them. After running a case, replace “Not Run” with Pass or Fail and note the test date, test account or product used, and any defect found. If a test reveals behavior that differs from the expected result, record that observation rather than claiming success.

### Testing Summary

The expanded test plan contains positive functional tests and negative or boundary tests across registration, authentication, access control, catalogue browsing, variant selection, cart operations, checkout validation, stock handling, order ownership, cancellation, payment verification, administration, uploads and session expiry. Together these cases examine both the normal customer journey and the conditions under which the system should refuse an operation. A successful test outcome should be supported by the actual application response and, for data-changing actions, by checking that the relevant database records and stock values are correct.

## Suggested Pagination and Page Count

With A4 paper, a readable 11- or 12-point font, standard margins, 1.15 to 1.5 line spacing and the existing diagram and screenshot pages preserved, use page breaks to target the following approximate layout:

- Objective: 1 to 1.5 pages.
- System Analysis (purpose through constraints): about 4 pages.
- Feasibility Study: about 1 page; begin it on a new page and keep its subsections together as practical.
- Existing plus additional positive test cases: about 2 pages.
- Negative and boundary test cases: about 3 pages.
- Testing approach, execution record and summary: about 1 page.

The current PDF is 23 pages. The expanded objectives, analysis, feasibility and roughly 72 additional test rows are expected to add approximately 10 to 11 pages, for an overall report of about 33 to 34 pages. Actual pagination depends on the word processor, table font and image sizing; adjust table font modestly or row spacing if a table crosses a page awkwardly. Repeat the table header on subsequent pages if the editor supports it, and update the table of contents and all page numbers only after the final layout is stable.
