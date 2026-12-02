# Footwear Shopping Website — SDLC/STLC Project Workbook

## Project beginning

We decided to build the system on **“Footwear Shopping Website”**. The main idea was to let customers browse footwear and place orders online. The admin would manage products, categories, customers, and orders.

We followed the SDLC order: requirements, analysis, problem definition, design, coding, testing, and final documentation. The first project meeting was held when we submitted and received approval for the synopsis on 4 July 2026. The final review and completion meeting was held on 21 September 2026.

---

## Phase 1 — Requirement Gathering

### 15 June 2026 — Initial requirements

We discussed the basic idea of the website. We decided to make two sections: customer and admin.

The customer section would include product browsing, categories, search, product details, registration, login, cart, wishlist, checkout, payment, profile, and order history. The admin section would include login, dashboard, product management, category management, order management, and stock control.

### 17 June 2026 — Customer and admin requirements

We listed the main actions for customers. They should be able to register, log in, view products, add items to the cart, change quantities, use the wishlist, and place orders.

We also decided that admins should be able to add, edit, delete, activate, and feature products. Products would contain their name, price, description, image, category, and stock. Orders would include payment and order status.

### 19 June 2026 — Quality requirements

We decided that the website should be simple and responsive. It should work on the local XAMPP server. Login and admin pages would be protected using sessions. We also planned to use secure database queries and basic form validation.

---

## Phase 2 — Analysis

### 22 June 2026 — System requirement analysis

We divided the website into different modules: customer, product, category, cart, wishlist, checkout, payment, order, profile, and admin.

The customer flow would be: login, browse products, add an item to the cart, checkout, place an order, and view the order later. The admin flow would be: login, manage products and categories, view orders, and update their status.

### 24 June 2026 — Technical and tools analysis

We selected PHP for the backend and MySQL for the database. We selected HTML, CSS, Bootstrap, and JavaScript for the frontend. We used XAMPP to run the project locally.

We also planned to use PDO and prepared statements. PHP sessions would be used for login. Razorpay test mode and other local payment options would be used for the payment demonstration.

### 26 June 2026 — Database and feasibility analysis

We identified the main tables as users, categories, products, wishlist, cart, orders, and order_items. These tables would store user details, products, shopping activity, and orders.

We checked that the project could be developed with the available tools and local server. The planned features were suitable for an academic footwear shopping project.

### 28 June 2026 — Problem definition

Many local footwear shops still manage products, stock, customers, and orders manually. This can cause mistakes and delays. Customers also cannot easily view products or place orders from home.

Our problem was to create a website that makes footwear shopping and store management easier. The website would help customers shop online and help the admin manage the store from one panel.

### 30 June 2026 — Scope and module division

The customer side would include the home page, products, categories, search, filters, cart, wishlist, checkout, payment, profile, and order history.

The admin side would include admin login, dashboard, products, categories, orders, status updates, and stock restoration after cancellation.

For coding, we divided the work into five sections: admin foundation, product and category management, storefront, cart/checkout/payment, and user accounts with final integration.

### 2 July 2026 — Synopsis preparation

We prepared the synopsis with the project idea, problem definition, objectives, scope, technologies, modules, and expected workflow. We checked that both the customer and admin sides were included.

### 4 July 2026 — Synopsis submission and approval

We submitted the synopsis on **4 July 2026**. The project was approved, and we were guided to continue with the planned modules and maintain the SDLC order in the workbook.

---

## Phase 3 — Design

### 6 July 2026 — System and database design

After approval, we designed the system flow and database structure. We planned separate customer and admin access. We also planned the relationships between users, products, categories, carts, wishlists, orders, and order items.

### 7 July 2026 — ER diagram planning

We planned the ER diagram from the database tables. We listed the entities as users, categories, products, cart, wishlist, orders, and order_items. We also noted the relationships between customers, products, categories, and orders. The ER diagram was planned before coding so that the database structure would be clear.

### 8 July 2026 — DFD planning

We planned the DFD to show how information would move through the system. The main processes were login, product browsing, cart and wishlist, checkout, payment, order management, and admin management. We planned to prepare the context diagram first and then the lower-level customer and admin flows.

### 9 July 2026 — Final design review

We completed the review of the ER diagram and DFD after the planning stage. The database entities and relationships were finalized, and the main data flows for login, browsing, cart, checkout, payment, and admin management were approved for implementation.

### 10 July 2026 — Page and navigation design

We finalized the common header, footer, navigation, product cards, product detail pages, checkout form, profile pages, and admin pages. We used Bootstrap so that the pages could work on different screen sizes and remain user-friendly.

### 11 July 2026 — Workflow and security design

We defined the rules for login, checkout, stock validation, and order status. Customers would not be able to proceed with an empty cart or insufficient stock. Admin pages would require admin login. We also finalized the validation, prepared statements, and image-upload checks needed for a secure system.

---

## Phase 4 — Coding and Implementation

### 14 July 2026 — Project foundation

We connected PHP with MySQL and prepared the common files. We added the shared header, footer, helper functions, and project assets.

### 16 July 2026 — Login and profile module

We created customer registration, login, logout, profile, and edit-profile features. We used sessions to protect customer pages. We also added profile image upload.

### 18 July 2026 — Product and category module

We created category management with parent and child categories. We added product management with images, prices, descriptions, stock, active status, and featured status.

We also connected the product and category data to the customer pages.

### 21 July 2026 — Storefront module

We completed the homepage, product listing, category page, and product detail page. We added featured products, new arrivals, search, filtering, and price sorting.

### 23 July 2026 — Cart and wishlist module

We added cart functions for adding products, changing quantities, removing items, and calculating the total. We also added wishlist add and remove functions.

We checked that each user could see only their own cart and wishlist items.

### 25 July 2026 — Checkout and orders

We created the checkout form with shipping details and payment selection. The system checks the cart and stock before creating an order.

We connected the orders and order_items tables. Stock is reduced after a valid order is placed.

### 28 July 2026 — Payment flow

We added COD, bank transfer, demo card, and Razorpay test payment options. We connected payment results with the order and payment status.

### 30 July 2026 — Admin panel foundation

We created admin login and access protection. We added the dashboard with product, category, order, and customer counts.

We also connected the admin product and category pages with the customer storefront.

### 1 August 2026 — Admin order management

We added the admin order list, search, order-status updates, and payment-status updates. Admin can search using order or customer details.

We also added stock restoration when an eligible order is cancelled.

### 4 August 2026 — Integration and corrections

We connected all the modules. We corrected navigation links, session checks, database references, image paths, and redirects.

We tested the complete flow from browsing a product to placing an order. We also checked the admin flow separately.

---

## Phase 5 — Testing (STLC)

### 6 August 2026 — Module testing

We tested registration, login, logout, admin access, categories, products, cart, wishlist, profile updates, and image uploads.

We also tested empty fields, invalid product IDs, empty carts, and unavailable stock.

### 8 August 2026 — Customer and admin flow testing

We tested the customer flow from login to order history. We checked browsing, filtering, cart, wishlist, checkout, payment selection, and order placement.

We also tested admin login, dashboard, product management, category management, order search, status updates, and cancellation.

### 11 August 2026 — Stock, payment, and security testing

We checked stock deduction after an order and stock restoration after cancellation. We tested the payment options and Razorpay test flow.

We also checked session protection, required fields, prepared queries, and unauthorized page access.

### 13 August 2026 — Responsive testing

We checked the website at different screen sizes. We corrected problems with spacing, navigation, product cards, forms, and status messages.

---

## Phase 6 — Finalization and Documentation

### 18 August 2026 — Project review discussion

By this stage, the main project modules were complete and connected. The customer side, admin side, database integration, payment flow, order processing, stock handling, and testing were reviewed together to confirm the overall status of the project.

### 21 September 2026 — Final documentation, review, and project completion meeting

In the final meeting, we reviewed the completed project, workbook, report, project files, screenshots, ER diagram, and DFD. We confirmed that the documentation matches the implemented footwear e-commerce system and that the customer and admin modules, database integration, payment flow, order processing, stock handling, and testing records were included.

The remaining documentation details and supporting screenshots were finalized. The project was checked for consistency, and the workbook was completed for final submission and presentation.

### Project completion status

The project has been completed and finalized. The system, database, diagrams, screenshots, testing details, and documentation are aligned with the completed implementation and ready for final submission and presentation.

Future improvements may include live payments, discount coupons, product ratings, delivery tracking, invoice reports, and advanced analytics.

---

## Final project summary

The project is a footwear e-commerce website made with PHP, MySQL, HTML, CSS, Bootstrap, JavaScript, XAMPP, and Razorpay test integration.

Customers can browse products, use the cart and wishlist, checkout, place orders, and view order history. Admins can manage products, categories, customers, and orders.

The project work was finalized in the final meeting on 21 September 2026. The system, database, diagrams, screenshots, testing details, and documentation are aligned with the completed implementation and ready for final submission and presentation.
