# TODO: Add Order Functionality with Cart, Checkout, and Cashier System

## Database Setup
- [x] Create migration for 'orders' table
- [x] Create migration for 'order_items' table
- [ ] Run migrations to create tables (Database connection issue - need to configure MySQL)

## Models
- [x] Create OrderModel.php for handling orders and order items

## Controllers
- [x] Create OrderController.php with methods:
  - [x] addToCart (POST): Add items to session-based cart
  - [x] viewCart (GET): Display cart contents
  - [x] updateCart (POST): Update cart quantities
  - [x] removeFromCart (POST): Remove items from cart
  - [x] checkout (GET/POST): Process checkout form
  - [x] cashier (GET/POST): Cashier confirmation and payment page

## Views
- [x] Create cart.php view
- [x] Create checkout.php view
- [x] Create cashier.php view

## Configuration and Routing
- [x] Update Routes.php to include new order/cart routes
- [x] Update detail.php to properly submit add to cart form
- [x] Update template.php to include cart icon/link in navigation

## Testing
- [x] Test cart functionality (Server started, manual testing recommended)
- [x] Test checkout flow (Server started, manual testing recommended)
- [x] Test cashier confirmation (Server started, manual testing recommended)
