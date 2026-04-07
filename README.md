# LyzeeStore - Game Top-Up Website

LyzeeStore is a Laravel-based web application for game top-up services, integrated with Digiflazz for game purchases and Tripay for payment processing.

## Features

- **Customer Authentication**: Separate login/register for customers
- **Dashboard**: View balance and recent transactions
- **Top-Up**: Purchase game items/diamonds with integrated payment
- **Transaction History**: View and track all orders
- **Admin Panel**: Manage products, orders, and customers
- **Responsive Design**: Modern UI with Tailwind CSS

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-repo/lyzeestore.git
   cd lyzeestore
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   - Copy `.env.example` to `.env`
   - Configure your database settings
   - Update the API keys in `.env`:
     ```
     # Tripay API
     TRIPAY_MERCHANT_CODE=T45209
     TRIPAY_API_KEY=r1IFJDQUHb82PwlGXO2pFCDg2FXZomeqUHGW7UtH
     TRIPAY_PRIVATE_KEY=oWAh6-B0JQw-mPB2g-Qx3O7-1CKVE
     TRIPAY_CALLBACK_SECRET=3LGMh-icDui-vCXET-i80fI-rnWV3
     TRIPAY_CALLBACK_URL=https://lyzeestore.online/tripay/callback
     TRIPAY_API_URL=https://tripay.co.id/api

     # Digiflazz API
     DIGIFLAZZ_USERNAME=zugirogKdGwo
     DIGIFLAZZ_API_KEY=ce39f399-0b1a-56e1-85bf-4f7a8a7523f1
     DIGIFLAZZ_MODE=production
     DIGIFLAZZ_DEV_IP=103.186.30.46
     DIGIFLAZZ_PROD_IP=157.66.55.62

     MAIL_MAILER=smtp
     MAIL_HOST=mail.lyzeestore.online
     MAIL_PORT=465
     MAIL_USERNAME=admin@lyzeestore.online
     MAIL_PASSWORD=@Ahmadidris855!
     MAIL_ENCRYPTION=ssl
     MAIL_FROM_ADDRESS=admin@lyzeestore.online
     MAIL_FROM_NAME="Lyzee Store"
     ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build frontend assets**
   ```bash
   npm run dev
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

## Usage

- **Customer Access**: Visit `/login` to register/login as a customer
- **Admin Access**: Visit `/admin/login` to access the admin panel
- **API Callbacks**: Ensure callback URLs are configured in Digiflazz and Tripay dashboards

## Technologies Used

- Laravel 11
- Tailwind CSS
- Digiflazz API
- Tripay API
- MySQL

## Security

- CSRF protection enabled
- Password hashing with bcrypt
- Input validation
- Separate authentication guards for admin and customer

## License

This project is licensed under the MIT License.
