# Project Viva & Submission Version

## 1. Project Title
Fashion with Footwear - Online E-Commerce Website

## 2. Project Type
Web-based e-commerce application for footwear shopping

## 3. Brief Overview
This project is an online footwear store developed using PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript. It allows users to browse products, add items to cart, save items to wishlist, place orders, and track their order history. The system also includes an admin panel for product and order management.

## 4. Problem Statement
Many local footwear stores still manage customer orders and stock data manually. This leads to delays, errors in billing, poor stock tracking, and difficulty in maintaining useful customer order records. This project solves these problems by digitizing the complete shopping and admin management flow.

## 5. Objectives
- To create a user-friendly online footwear shopping website
- To allow customer registration and login
- To provide product browsing and filtering
- To manage cart and wishlist functionality
- To support checkout and order placement
- To provide an admin panel for product and order administration
- To maintain stock updates properly after purchase or cancellation
- To support secure session control and database-driven operations

## 6. Scope of the Project
The project includes both customer-side and admin-side modules.

### Customer side
- Home page
- Product listing
- Product details
- Category wise browsing
- Search and filter
- Cart and wishlist
- Checkout and payment
- Profile management
- Order history

### Admin side
- Admin login
- Dashboard
- Product management
- Category management
- Order management
- Status updates
- Stock restoration after cancellation

## 7. Technologies Used
- PHP
- MySQL
- HTML
- CSS
- Bootstrap
- JavaScript
- XAMPP
- Razorpay test payment integration

## 8. Module Description

### 8.1 User Module
Users can register, login, and manage their profile. This module also maintains personal order history and user authentication.

### 8.2 Product Module
This module displays products with name, price, image, description, category, stock, and status. Admin can add, update, activate, deactivate, and feature products.

### 8.3 Category Module
Products are organized using categories and subcategories. This helps users browse products by type and reduces complexity.

### 8.4 Cart and Wishlist Module
Users can add products to their cart or wishlist, update quantity, remove items, and continue shopping.

### 8.5 Checkout and Payment Module
Customers can place orders by entering shipping details and selecting payment method. Payment process includes COD, bank transfer, demo card, and Razorpay integration.

### 8.6 Order Management Module
Orders are tracked with payment and shipping status. Admin can update status and stock is managed according to order activity.

### 8.7 Admin Dashboard Module
Admin can view product, category, order, and customer counts in real time from a dashboard.

## 9. Database Design Overview
The project uses database tables such as:
- users
- categories
- products
- wishlist
- cart
- orders
- order_items

These tables store customer information, product inventory, shopping activity, and order records.

## 10. Project Workflow
1. User opens the website and browses products.
2. User adds products to cart or wishlist.
3. User logs in and proceeds to checkout.
4. User selects payment and shipping details.
5. Order is stored in the database.
6. Admin receives the order and updates its status.
7. Stock is adjusted and order history is available to the user.

## 11. Key Features Completed
- Responsive e-commerce website
- Admin login and dashboard
- Product management
- Category management
- Order management with status updates
- Customer registration and profile update
- Wishlist and cart flow
- Payment flow support
- Stock management logic

## 12. Why This Project is Useful
This project is useful because it simulates a real-world online shopping system. It demonstrates both frontend and backend skills and shows how an e-commerce business handles products, customers, orders, and store management.

## 13. Challenges Faced
- Managing session-based authentication
- Handling stock logic during order creation and cancellation
- Maintaining category hierarchy correctly
- Implementing payment and order processing in a realistic flow
- Ensuring clean database relations between users, products, and orders

## 14. Future Improvements
- Real payment gateway integration with live API keys
- Discount coupons and promotional codes
- Product reviews and rating system
- Delivery tracking system
- Invoice generation and report export
- Advanced analytics dashboard

## 15. Viva Preparation Notes
This project is expected to be discussed in terms of functionality, technology, workflow, database structure, admin features, and future scope.

## 16. Frequently Asked Viva Questions and Sample Answers

### Q1. What is this project about?
Answer: This is an online footwear e-commerce website where customers can browse and buy shoes, and admin can manage the product catalog and orders.

### Q2. Why did you choose PHP for this project?
Answer: PHP is suitable for building server-side web applications and integrates well with MySQL. It is simple and effective for academic and small-scale e-commerce applications.

### Q3. What database are you using?
Answer: MySQL is used to store users, products, categories, orders, and order details.

### Q4. What is the role of the admin panel?
Answer: The admin can manage products, categories, and orders. Admin can also update order status and payment status.

### Q5. How do you manage user login?
Answer: User login is managed using PHP sessions. On successful login, a session is created and user-specific pages are protected.

### Q6. How do you protect admin pages?
Answer: Admin pages are protected by checking session variables and redirecting unauthorized users to the login page.

### Q7. How is stock managed?
Answer: Each order reduces stock based on quantity, and when an order is cancelled, stock is restored back to the product table.

### Q8. What is the purpose of wishlist?
Answer: Wishlist allows users to save products they are interested in for later purchase without immediately adding them to cart.

### Q9. What is the difference between cart and wishlist?
Answer: Cart is for products meant to be purchased now, while wishlist stores products for future consideration.

### Q10. How do you handle product filtering?
Answer: Product filtering is based on category, price range, and other query parameters passed through the product listing page.

### Q11. What is the role of categories?
Answer: Categories help organize products into relevant groups such as formal shoes, sports shoes, or sneakers.

### Q12. How do you handle order status?
Answer: Order status can be pending, processing, completed, or cancelled, and admin updates it from the admin order page.

### Q13. Why is payment status important?
Answer: Payment status tells whether the order has been paid, failed, refunded, or is still pending. This helps with order management and customer communication.

### Q14. What is PDO and why is it used?
Answer: PDO is a PHP database access extension used to execute queries securely with prepared statements and parameter binding.

### Q15. Why use prepared statements?
Answer: Prepared statements prevent SQL injection and make queries more secure and reliable.

### Q16. How do you upload product or category images?
Answer: Images are uploaded to the project upload directory and their file path is stored in the database.

### Q17. What is your payment integration method?
Answer: The project supports Razorpay test mode and also includes fallback payment options like COD, bank transfer, and demo card payment for local testing.

### Q18. What are the advantages of this project?
Answer: It is easy to understand, functional, realistic, and includes both customer and admin modules in one complete system.

### Q19. What are the limitations of your project?
Answer: It is a basic academic project and does not include advanced features like live delivery tracking, recommendation engine, multi-vendor support, or production-grade payment setup.

### Q20. What would you improve in future versions?
Answer: I would add live payment integration, order tracking, admin reports, discount coupons, and better analytics.

## 17. Short 2-Minute Viva Script
This project is an e-commerce website for footwear and it demonstrates a complete shopping flow. The user can browse products, filter support, view details, add items to cart and wishlist, and complete checkout. The backend uses PHP and MySQL to manage all data securely. The admin panel allows management of categories, products, and orders. Orders are updated according to status and stock is adjusted automatically. It is a practical project because it covers both customer interaction and business management requirements.

## 18. Final Submission Statement
The project is complete and demonstrates a functional online shopping system with admin management and order tracking. It is suitable for academic submission and provides a solid foundation for further extension in a real-world e-commerce application.
