mini-shop/
├── admin/                      # Admin dashboard (manage users/products/orders)
│   ├── index.php               # Dashboard (stats & quick links)
│   ├── login.php               # Admin login
│   ├── logout.php
│   ├── partials/
│   │   ├── header.php          # <head>, topbar, Bootstrap CSS
│   │   ├── sidebar.php         # Admin menu
│   │   └── footer.php          # Bootstrap JS
│   ├── users/
│   │   ├── list.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── delete.php
│   ├── products/
│   │   ├── list.php
│   │   ├── create.php          # image upload to /storage/uploads/products
│   │   ├── edit.php
│   │   └── delete.php
│   └── orders/
│       ├── list.php
│       ├── view.php            # view items, buyer details
│       └── update_status.php
│
├── public/                     # Front-facing site (User)
│   ├── index.php               # Home + product grid
│   ├── product.php             # Product details
│   ├── cart.php                # Add/remove/update cart (session)
│   ├── favorites.php           # User’s wish/favorite list
│   ├── checkout.php            # Demo checkout (no real payment)
│   ├── order-success.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── profile.php
│   └── assets/
│       ├── css/
│       │   ├── bootstrap.min.css
│       │   └── app.css
│       ├── js/
│       │   ├── bootstrap.bundle.min.js
│       │   └── app.js
│       └── img/
│
├── config/
│   ├── db.php                  # PDO connection (reads env)
│   └── constants.php           # BASE_URL, paths, etc.
│
├── src/
│   ├── models/                 # Thin model classes (DB ops)
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Favorite.php
│   │   └── Cart.php            # Session-based cart helper
│   ├── controllers/            # Request handlers
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── OrderController.php
│   │   └── AdminController.php
│   ├── middleware/
│   │   ├── AuthMiddleware.php  # requireLogin()
│   │   └── AdminMiddleware.php # requireAdmin()
│   └── lib/
│       ├── helpers.php         # flash(), redirect(), csrf_token(), priceFormat()
│       ├── session.php         # safe session_start, regenerate id
│       ├── validator.php
│       └── upload.php          # image validation & move_uploaded_file
│
├── storage/
│   └── uploads/
│       └── products/           # product images
│
├── sql/
│   ├── schema.sql
│   └── seed.sql
│
├── .env.example                # DB_HOST=..., DB_NAME=..., etc.
├── .htaccess                   # point web root to /public if needed
└── README.md
