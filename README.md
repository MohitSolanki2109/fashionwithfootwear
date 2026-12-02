## 1. Title Page

**Project Title:** Fashion with Footwear - E-Commerce Website

**Project Type:** Web Application

**Domain:** Online Shopping / Footwear Store

**Submitted By:** Student / Developer

**Submitted To:** Project Manager / Project Guide

**Technology Used:** PHP, MySQL, HTML, CSS, Bootstrap, JavaScript

## 2. Introduction

Fashion with Footwear is an e-commerce website made for buying footwear online. The website allows customers to browse shoes, search products, filter products by category and price, add items to cart, save products in wishlist, place orders, and track order history.

The project also includes an admin panel. The admin can manage products, view orders, update order status, and check basic order details. This makes the project useful for both customers and store owners.

The main purpose of this project is to provide a simple online footwear shopping system where users can shop easily and admins can manage store data from one place.

## 3. Problem Statement

Many small footwear shops still manage products, orders, and customers manually. This can take more time and may create mistakes in stock, order details, and customer records.

Customers also need an easy way to view products from home, compare items, save favourite products, and place orders without visiting the shop physically.

This project solves these problems by creating a web-based footwear shopping system. It gives customers a simple shopping experience and gives the admin a basic system to manage products and orders.

## 4. Objectives

- To create an online footwear shopping website.
- To allow users to register, login, and manage their profile.
- To display footwear products with category, price, image, and description.
- To provide product search, category filter, price filter, and sorting.
- To allow customers to add products to cart and wishlist.
- To provide checkout with delivery address, shipping method, and payment method.
- To keep customer order history.
- To allow users to cancel eligible orders.
- To provide an admin panel for product and order management.
- To manage stock when orders are placed or cancelled.
- To use a MySQL database for storing users, products, cart, wishlist, and orders.

## 5. Scope

This project covers the main features needed in a basic online footwear store.

The customer side includes home page, product listing, product search, categories, cart, wishlist, checkout, profile, and order history. Customers can create an account, login, shop products, place orders, and track their purchases.

The admin side includes admin login, dashboard, product management, and order management. Admin can add, edit, delete, activate, deactivate, and feature products. Admin can also update order status and payment status.

The project uses Razorpay test mode support for online payment flow. It also supports cash on delivery, bank transfer, and demo card payment for local testing.

This project is suitable for academic submission and can be expanded in the future with more advanced features like real payment keys, delivery tracking, product reviews, discount coupons, and reports.

## 6. Methodology

The project is developed using a simple web development method.

First, the main needs of an online footwear shop were identified. These needs include product display, user account, cart, wishlist, checkout, orders, and admin control.

After that, the database structure was planned. Tables are used for users, categories, products, wishlist, cart items, orders, and order items. The project also contains database setup code, so required tables can be created automatically when the project runs.

Then, the customer pages were developed. These pages help users browse products, search products, add items to cart, save wishlist items, checkout, and view orders.

Next, the admin panel was developed. It helps the admin manage products and orders without directly changing the database.

Finally, basic validation and session handling were added. Passwords are stored using hashing, login sessions are managed, and database queries use PDO prepared statements.

## 7. Tools & Technologies

- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Database Connection:** PDO
- **Local Server:** XAMPP
- **Payment Support:** Razorpay test checkout
- **Icons and UI Support:** Bootstrap Icons
- **Code Editor:** Visual Studio Code or any PHP-supported editor

## 8. Modules

### User Registration and Login Module

This module allows customers to create an account and login. User passwords are stored in hashed form. Logged-in users can access cart, wishlist, checkout, profile, and orders.

### Home Page Module

The home page shows featured products, new arrivals, categories, and store highlights. It gives users a quick view of the footwear store.

### Product Catalogue Module

This module displays all active products. Users can search products, filter by category, filter by price, and sort products. Product details include name, image, category, description, price, and stock.

### Category Module

This module groups footwear products into categories such as sneakers, formal shoes, and sportswear. Users can browse products by category.

### Cart Module

This module allows customers to add products to cart, update quantity, remove products, and view total amount before checkout.

### Wishlist Module

This module allows customers to save favourite products for later. Users can move back to saved products when they want to buy them.

### Checkout Module

This module allows users to place an order by entering shipping details, selecting delivery option, and choosing payment method. It checks stock before placing the order and reduces stock after successful order placement.

### Payment Module

This module supports different payment choices such as cash on delivery, bank transfer, demo card payment, and Razorpay test payment.

### Order History Module

This module allows customers to view their orders, payment status, delivery status, ordered items, shipping details, and total amount. Customers can cancel eligible orders.

### Profile Module

This module allows users to view and update their profile details. It also supports profile picture upload.

### Admin Product Management Module

This module allows the admin to add, edit, delete, activate, deactivate, and feature products. Admin can also upload product images and manage stock.

### Admin Order Management Module

This module allows the admin to view orders, search orders, filter orders, update order status, update payment status, and cancel orders. When an order is cancelled, stock is restored.

### Database Module

This module connects the project with MySQL. It creates the required database tables if they do not already exist. It also adds default categories for initial use.

## 9. Conclusion

Fashion with Footwear is a complete basic e-commerce project for an online footwear store. It provides important features for customers and admin users.

Customers can browse products, search items, use cart and wishlist, place orders, and view order history. Admin can manage products and orders from a separate admin panel.

The project uses PHP and MySQL, which makes it suitable for local development using XAMPP. The system is simple, easy to understand, and useful for academic project submission. In the future, it can be improved with more features like product reviews, discount coupons, advanced reports, and live payment setup.
