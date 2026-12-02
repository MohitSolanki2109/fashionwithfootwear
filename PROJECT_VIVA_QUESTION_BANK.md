# Project Viva Question Bank — Fashion with Footwear

This question bank is a quick-revision companion to the project report. Answers are intentionally short: expand them with a code or screen example during the viva. It covers the implemented project and the common concepts used to build and explain it.

## 1. Project and Requirements


1. **What is the project title?** — Fashion with Footwear: an online footwear e-commerce website.

2. **What type of application is it?** — A web-based, database-driven shopping application.

3. **What problem does it solve?** — It digitizes product browsing, ordering, stock tracking, and store administration.

4. **Who are the system's main users?** — Customers and administrators.

5. **What is the main objective?** — To let customers shop for footwear online and let admins manage the store.

6. **What is the project scope?** — Storefront, accounts, products, categories, cart, wishlist, checkout, orders, and administration.

7. **What is a functional requirement?** — A feature or action the system must provide, such as adding a product to a cart.

8. **What is a non-functional requirement?** — A quality constraint, such as usability, responsiveness, or security.

9. **What is SDLC?** — Software Development Life Cycle; the process for planning, designing, building, testing, and maintaining software.

10. **What is STLC?** — Software Testing Life Cycle; the structured process for planning and performing software tests.

11. **What is feasibility study?** — An assessment of whether a project is practical technically, operationally, and economically.

12. **What does the customer do in the project?** — Browse and filter footwear, manage a cart or wishlist, check out, and view orders.

13. **What does the admin do?** — Manage products and categories, review orders, and update order and payment statuses.

14. **What is the project limitation?** — It is an academic local-server system; production deployment needs additional operational hardening and live payment setup.

15. **Name possible future features.** — Reviews, coupons, delivery tracking, reports, and analytics.



## 2. Technology and Web Concepts



16. **What is PHP?** — A server-side scripting language used here for application logic and page generation.

17. **What is MySQL?** — A relational database management system used to persist application data.

18. **What is HTML?** — The markup language that structures web page content.

19. **What is CSS?** — The stylesheet language that controls page presentation.

20. **What is Bootstrap?** — A frontend framework used for responsive layout and ready-made UI components.

21. **What is JavaScript used for?** — Browser-side interactions and dynamic interface behavior.

22. **What is XAMPP?** — A local development stack that commonly bundles Apache, MariaDB/MySQL, PHP, and Perl.

23. **What is a client?** — The browser or device that sends requests and displays responses.

24. **What is a server?** — The system that processes requests and returns pages or data.

25. **What is HTTP?** — Hypertext Transfer Protocol, used for communication between browsers and web servers.

26. **What is a request?** — A message sent by a client asking the server to perform an action or return a resource.

27. **What is a response?** — The server's reply to a client request.

28. **What is GET used for?** — Reading or requesting data, often with query parameters in the URL.

29. **What is POST used for?** — Submitting form data or requesting a change on the server.

30. **What is a session?** — Server-side state associated with a visitor, commonly used to remember authentication.

31. **What is a cookie?** — A small value stored by the browser and sent with later requests to the same site.

32. **What is responsive design?** — A layout approach that adapts to different screen sizes and devices.

33. **What is MVC?** — Model–View–Controller, a pattern that separates data, presentation, and request handling; this project uses PHP page/module organization rather 
than a full MVC framework.

34. **What is CRUD?** — Create, Read, Update, and Delete: the common operations used to manage records.



## 3. PHP and Security



35. **What is PDO?** — PHP Data Objects, a PHP interface for connecting to and querying databases.

36. **Why use PDO here?** — It provides prepared statements, parameter binding, and exception-based database errors.

37. **What is a prepared statement?** — A query template whose values are supplied separately from the SQL text.

38. **What is SQL injection?** — An attack where untrusted input changes the meaning of a database query.

39. **How do prepared statements help?** — They keep input values separate from SQL syntax.

40. **What is input validation?** — Checking that submitted data meets expected rules before processing it.

41. **What is output escaping?** — Encoding data before displaying it so it is treated as text, not executable markup.

42. **Which PHP function is used for HTML escaping in the project?** — `htmlspecialchars()`.

43. **What is password hashing?** — One-way transformation of a password into a stored verifier rather than storing the original password.

44. **Which PHP functions are suitable for password storage and checking?** — `password_hash()` and `password_verify()`.

45. **What is authentication?** — Checking who a user is, usually by validating login credentials.

46. **What is authorization?** — Checking what an authenticated user is allowed to do.

47. **How are protected pages guarded?** — Shared helpers such as `requireLogin()` and `requireAdmin()` check the session and role.

48. **Why regenerate a session ID after login?** — To reduce session-fixation risk by issuing a fresh identifier.

49. **What is session fixation?** — An attack that tries to make a victim use a session identifier known to the attacker.

50. **What does `session_regenerate_id(true)` do?** — Replaces the active session ID and deletes the old session record.

51. **What does `declare(strict_types=1)` do in these PHP files?** — Enables stricter scalar type checking for calls made from that file.

52. **What does `require_once` do?** — Includes a file once and avoids loading it repeatedly in the same request.

53. **What does `header('Location: ...')` do?** — Sends an HTTP redirect response when called before output is sent.

54. **Why call `exit` after redirecting?** — To stop the current script from continuing after the redirect response is issued.

55. **What is a file upload validation concern?** — Verify the upload succeeded and check file type, size, and safe storage path before accepting it.

56. **What is HTTPS?** — HTTP protected by TLS encryption in transit.

57. **What does the `HttpOnly` cookie option do?** — It prevents browser JavaScript from reading that cookie.

58. **What does `SameSite=Lax` help with?** — It limits some cross-site cookie sending, which can reduce certain cross-site request risks.

59. **What is CSRF?** — Cross-Site Request Forgery: tricking a logged-in browser into submitting an unwanted request.



## 4. Database and SQL



60. **What is a relational database?** — A database that organizes data into related tables.

61. **What is a table?** — A structured collection of records with defined columns.

62. **What is a row?** — One record in a table.

63. **What is a column?** — A named attribute stored for each record in a table.

64. **What is a primary key?** — A column or column set that uniquely identifies each row.

65. **What is a foreign key?** — A constraint linking a column to a key in another table.

66. **What is a unique key?** — A constraint that prevents duplicate values in the indexed column or columns.

67. **What is an index?** — A data structure that can speed up searches and joins on selected columns.

68. **What is normalization?** — Organizing relational data to reduce unnecessary duplication and update anomalies.

69. **Name the main project tables.** — `users`, `categories`, `products`, `product_images`, `cart_items`, `wishlist`, `orders`, and `order_items`.

70. **What does the `users` table store?** — Account credentials and profile or shipping information.

71. **What does the `categories` table store?** — Category names, slugs, descriptions, images, and optional parent-category links.

72. **What does the `products` table store?** — Product details, price, stock, sizes, image, category, and visibility flags.

73. **Why have a separate `product_images` table?** — To associate multiple ordered images with one product.

74. **What does the `cart_items` table store?** — Which products and quantities belong in a user's cart.

75. **What does the `wishlist` table store?** — User-to-product saved-item relationships.

76. **What does the `orders` table store?** — Order-level customer, total, shipping, payment, and status information.

77. **What does the `order_items` table store?** — The products, sizes, quantities, and purchase-time prices belonging to an order.

78. **Why separate `orders` and `order_items`?** — One order can contain many line items, so the tables represent a one-to-many relationship.

79. **What is a one-to-many relationship here?** — One order can be linked to many order-item records.

80. **What is a self-referencing relationship here?** — A category's `parent_id` can refer to another row in `categories`.

81. **What does `ON DELETE CASCADE` mean?** — Deleting the referenced parent automatically deletes dependent child records.

82. **What does `ON DELETE SET NULL` mean?** — Deleting the referenced parent clears the dependent foreign-key value.

83. **What is `DECIMAL(10,2)` used for?** — Fixed-precision values such as product prices and order totals.

84. **What does `AUTO_INCREMENT` do?** — Automatically generates a new numeric key value when a row is inserted.

85. **What does `COALESCE()` do in SQL?** — Returns the first non-NULL expression, often used to provide a default value.

86. **What does `JOIN` do?** — Combines related rows from multiple tables using a matching condition.

87. **What does `WHERE` do?** — Filters rows according to a condition.

88. **What does `ORDER BY` do?** — Sorts returned rows by one or more expressions.

89. **What is a database migration or schema upgrade?** — A controlled change to a database structure as the application evolves.

90. **What does an idempotent schema initializer mean?** — It can run repeatedly without creating duplicate schema objects or seed rows.

91. **What is an ER diagram?** — An Entity–Relationship diagram showing entities, attributes, and relationships.

92. **What is a DFD?** — A Data Flow Diagram showing how data moves through processes and stores.



## 5. Storefront, Cart, and Checkout



93. **What does the home page show?** — Store navigation and selected footwear such as featured products.

94. **What does the product listing page do?** — Displays products and supports browsing, searching, filtering, or sorting.

95. **What does the product details page show?** — A selected product's information, images, price, sizes, and stock availability.

96. **What is a product slug?** — A readable URL identifier derived from a product name and made unique.

97. **What is the purpose of `is_active`?** — It controls whether a product is available to the storefront.

98. **What is the purpose of `is_featured`?** — It marks products for featured placement in the storefront.

99. **What is the difference between cart and wishlist?** — The cart holds intended purchases; the wishlist saves products for later consideration.

100. **Why does a cart row include a user ID?** — So each authenticated customer has separate cart contents.

101. **What should happen if a requested quantity exceeds stock?** — The system should reject or correct the quantity and report availability.

102. **How is the checkout total calculated?** — Subtotal of item price times quantity, plus the selected shipping fee.

103. **What is a subtotal?** — The sum of line-item amounts before shipping or other extra charges.

104. **What is an order total?** — The final amount charged or payable for an order.

105. **What shipping information is collected?** — Recipient name, phone number, and delivery address fields.

106. **Why save shipping details on an order?** — To preserve the address used for that order even if the profile later changes.

107. **Why save item price on `order_items`?** — To retain the purchase-time price if the catalog price changes later.

108. **What does COD stand for?** — Cash on Delivery.

109. **What happens to the cart after a successful order placement?** — The current user's cart rows are cleared.

110. **What is a race condition in stock handling?** — Two simultaneous checkouts competing for the same available stock.

111. **How does the stock update help prevent overselling?** — The update subtracts quantity only when `stock >= required_quantity`, then checks that one row changed.



## 6. Orders, Stock, and Administration



112. **What are the order statuses in the project?** — Pending, processing, completed, and cancelled.

113. **What are the payment statuses in the project?** — Pending, paid, failed, and refunded.

114. **What is the difference between order status and payment status?** — Order status describes fulfillment; payment status describes the money state.

115. **When is stock deducted?** — During successful order creation, inside the checkout transaction.

116. **When is stock restored?** — When an eligible order is cancelled, using its saved order-item quantities.

117. **Why must cancellation avoid restoring stock twice?** — Repeated restoration would inflate inventory; the code rejects already-cancelled orders.

118. **What does `FOR UPDATE` do in the cancellation helper?** — It locks the selected order row until the transaction ends.

119. **What is an admin dashboard?** — A management page that summarizes store records such as product and order counts.

120. **How are admin pages protected?** — They check the authenticated session role before showing management actions.

121. **What is role-based access control?** — Granting or denying actions based on a user's role, such as customer or admin.

122. **What is soft hiding of a product?** — Marking it inactive so it is not shown in the storefront while retaining its record.



## 7. Transactions, Payments, and Project Code



123. **What is a database transaction?** — A group of database operations treated as one unit.

124. **What does ACID stand for?** — Atomicity, Consistency, Isolation, and Durability.

125. **What does `beginTransaction()` do?** — Starts a PDO transaction.

126. **What does `commit()` do?** — Permanently saves the transaction's changes.

127. **What does `rollBack()` do?** — Reverses uncommitted changes in the transaction.

128. **Why use a transaction during checkout?** — To keep order, item, stock, and cart changes consistent if a step fails.

129. **What does COD mean for payment processing?** — Payment is collected on delivery, so online gateway verification is not required at placement.

130. **What is Razorpay in this project?** — An online payment gateway integrated in test mode.

131. **What is a payment gateway?** — A service that processes online payment requests between a merchant and a payment method.

132. **What is Razorpay test mode?** — A simulated gateway environment for development and demonstration, not a live charge.

133. **Why store a gateway order ID?** — To associate the external gateway checkout with the local order.

134. **What is a payment signature?** — A cryptographic value used to verify that gateway callback data is authentic.

135. **Which algorithm does this project use to verify the Razorpay signature?** — HMAC-SHA256.

136. **What does HMAC stand for?** — Hash-based Message Authentication Code.

137. **What does `hash_equals()` do?** — Compares two strings in a timing-safe manner.

138. **Why is payment initially marked pending?** — It should become paid only after the gateway response has been verified.

139. **What does this PHP expression do?** — `$total = $price * $quantity;` multiplies unit price by quantity to produce a line total.

140. **What does this SQL condition do?** — `WHERE stock >= :required_quantity` prevents subtracting more units than are available.

141. **What does this PDO code do?** — `$stmt = $pdo->prepare($sql); $stmt->execute($params);` prepares a query and supplies its bound values.

142. **What does this code do?** — `if ($updateStockStmt->rowCount() !== 1) { throw new RuntimeException(...); }` treats a failed stock deduction as an error.

143. **What does this code do?** — `if (!isAdmin()) { redirect('login.php'); }` sends users without the admin role away from a protected page.

144. **What does this code do?** — `htmlspecialchars($name, ENT_QUOTES, 'UTF-8')` escapes text before inserting it into HTML.

145. **What does `json_encode()` do in the Razorpay checkout page?** — Safely serializes PHP values into JavaScript-compatible JSON values.

146. **What does `lastInsertId()` return?** — The identifier generated by the last insert on the current database connection.

147. **What does `hash_hmac('sha256', $message, $secret)` return?** — A keyed SHA-256 message authentication code.

148. **Why use environment variables for Razorpay keys?** — To configure credentials outside the source code and deployment package.

149. **What is a throwable or exception used for?** — To signal an error that can be caught and handled, such as rolling back a transaction.

150. **What should the application do if a checkout step fails?** — Roll back the transaction and show a useful error without saving a partial order.



## 8. Testing and Presentation



151. **What is unit testing?** — Testing a small function or component independently.

152. **What is integration testing?** — Testing whether connected modules work together correctly.

153. **What is system testing?** — Testing the complete application against its requirements.

154. **What is user acceptance testing?** — Confirming that the system meets user or stakeholder needs.

155. **What is a test case?** — A documented input, action, and expected result used to verify behavior.

156. **Name a checkout test case.** — Submit a valid cart with sufficient stock and confirm that an order and order items are saved.

157. **Name a stock test case.** — Request more units than available and confirm that checkout is rejected without reducing stock.

158. **Name an authorization test case.** — Open an admin page as a customer and confirm access is denied or redirected.

159. **Name a payment test case.** — Verify a valid test signature is accepted and an invalid signature does not mark the order paid.
    
160. **Name a cancellation test case.** — Cancel an eligible order once and verify stock returns exactly once.

161. **What is debugging?** — Finding and correcting the cause of a software defect.

162. **What is validation testing?** — Checking that the finished system satisfies its stated requirements.

163. **What should you explain first in a project demo?** — The project goal and the customer-to-order workflow.

164. **Which customer flow should you demonstrate?** — Browse a product, add it to cart, check out, place an order, and view order history.

165. **Which admin flow should you demonstrate?** — Log in, manage a product or category, view an order, and update its status.



## Fast Full-Form Revision



| Term | Full form |
|---|---|
| PHP | PHP: Hypertext Preprocessor |
| SQL | Structured Query Language |
| HTML | HyperText Markup Language |
| CSS | Cascading Style Sheets |
| JS | JavaScript |
| PDO | PHP Data Objects |
| CRUD | Create, Read, Update, Delete |
| SDLC | Software Development Life Cycle |
| STLC | Software Testing Life Cycle |
| ER | Entity–Relationship |
| DFD | Data Flow Diagram |
| HTTP | Hypertext Transfer Protocol |
| HTTPS | Hypertext Transfer Protocol Secure |
| URL | Uniform Resource Locator |
| UI | User Interface |
| UX | User Experience |
| API | Application Programming Interface |
| JSON | JavaScript Object Notation |
| ACID | Atomicity, Consistency, Isolation, Durability |
| HMAC | Hash-based Message Authentication Code |
| SHA | Secure Hash Algorithm |
| TLS | Transport Layer Security |
| XAMPP | Cross-platform, Apache, MariaDB/MySQL, PHP, Perl |
| COD | Cash on Delivery |

## 30-Second Project Summary

Fashion with Footwear is a PHP and MySQL e-commerce website for footwear. Customers can browse and filter products, manage a cart and wishlist, check out, select a payment method, and view their orders. Admins manage products, categories, and order statuses. PDO prepared statements handle database queries, PHP sessions manage login state, and checkout uses a transaction to keep order records and stock changes consistent. Razorpay is available in test mode, with signature verification before an online payment is marked paid.
