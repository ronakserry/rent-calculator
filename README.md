## ABOUT PROJECT
The application helps users convert between rental deposit and monthly rent based on a predefined conversion rate, making it easier to estimate rental costs and compare different rental agreements.

The software architecture follows the Model–View–Controller (MVC) pattern provided by Laravel, with a Microkernel-inspired architecture to support modularity and future extensibility

##Installation and Setup

Follow these steps to install and run the Rental Calculator project locally.

1. Clone the Repository

Clone the repository and navigate to the project directory:

git clone 
cd rental-calculator

2. Install Dependencies

Install the PHP dependencies using Composer:

composer install

3. Configure Environment Variables

Create a local environment configuration file by copying the example file:

Windows PowerShell:

Copy-Item .env.example .env

Linux/macOS:

cp .env.example .env

Open the .env file and configure the required application settings, including database connection.

4. Generate the Application Key

Generate a unique application key for Laravel:

php artisan key:generate

5. Configure the Database

use sqlite3 for now 

Clear the configuration cache and run the database migrations:

php artisan config:clear
php artisan migrate

and remember to seed the Database for sample data. 

6. Install Frontend Dependencies and Run Vite

Install the JavaScript dependencies:

npm install

Start the Vite development server:

npm run dev

Keep this terminal running while developing the application.

7. Start the Laravel Development Server

Open a separate terminal, navigate to the project directory, and run:

php artisan serve

8. Open the Application

Once the development server is running, open the following URL in your browser:

http://127.0.0.1:8000

The Rental Calculator application should now be accessible locally.

