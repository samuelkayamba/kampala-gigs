# Kampala Gigs

**A Uganda-focused job and short-gig marketplace built with Laravel.**

Kampala Gigs is a web application designed to make it easier for people in Uganda to discover local employment opportunities and short-term work.

The application supports employers, job seekers and administrators through job listing management, application workflows, listing moderation and featured listings.

**Live Application:** https://kampala-gigs.onrender.com

**GitHub Repository:** https://github.com/samuelkayamba/kampala-gigs

## Background

This project started as a learning project based on the Laravel LaraGigs tutorial by Traversy Media.

I used the original job-listing application as a starting point and extended it with features such as user roles, listing moderation and a job application workflow. I also adapted the project to include Ugandan locations, job categories, job types and salary information in Ugandan Shillings (UGX).

The project has been developed in stages, with each sprint adding and testing a new part of the application.

## Screenshots

The following screenshots show the main areas of the application, including public job listings, the job seeker workflow, employer management and admin moderation.

### 1. Public Job Listings
![Public Job Listings](screenshots/01-job-listings.png)

### 2. Job Details
![Job Details](screenshots/02-job-details.png)

### 3. Job Seeker - Application Form
![Application Form](screenshots/03-application-form.png)

### 4. Job Seeker - Application History
![Application History](screenshots/04-application-history.png)

### 5. Admin - Listing Moderation
![Admin Moderation](screenshots/05-admin-moderation.png)

### 6. Employer - Job Management
![Employer Job Management](screenshots/06-employer-jobs-management.png)

### 7. Employer - Applicant Management
![Employer Applicant Management](screenshots/07-employer-applicant-mgt.png)

## Features

### Job Listings

- Browse available job listings.
- View individual listing details.
- Filter listings using search and tags.
- Create, edit, delete and manage listings according to user permissions.
- Store Uganda-specific information, including district, job type, salary and WhatsApp contact number.

### User Roles and Access Control

The application supports three user roles:

| Role | Responsibilities
| Admin | Review, approve and reject job listings.
| Employer | Create and manage listings and review applications.
| Job Seeker | Browse opportunities, apply for jobs and view application history.

Role-based middleware protects restricted application routes.

### Listing Moderation

- Newly created listings require approval.
- Administrators can approve or reject listings.
- Only approved listings are publicly visible.
- Editing an approved listing returns it to pending moderation.

### Job Applications

- Job seekers can apply for approved listings.
- Duplicate applications are prevented.
- Job seekers can view their application history.
- Employers can view applications submitted to their own listings.
- Employers can view applicant details and update application statuses.
- Application statuses include pending, shortlisted, accepted and rejected.
- Ownership checks prevent employers from accessing applications belonging to other employers.

### Featured Listings and Payments

- Employers can pay to feature their own approved listings.
- Flutterwave sandbox Mobile Money integration.
- Successful verified payments activate featured status for seven days.
- Payment records track pending, successful and failed transactions.
- Webhook signature validation and duplicate-payment protection.

## Uganda-Specific Features

### Job Types

- Full-time
- Short Gig
- Internship

### Listing Categories

- Technology
- Design
- Construction
- Delivery
- Hospitality
- Sales
- Administration
- Education
- Other

### Location Support

The application includes Kampala's five divisions and other Ugandan locations, including Wakiso, Mukono, Jinja, Mbarara, Masaka, Gulu, Mbale, Lira, Arua and Hoima.

Salary information is represented in UGX (Ugandan Shillings).

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel 8 | Web application framework |
| SQLite | Local development database |
| PostgreSQL (Neon) | Production database |
| Render | Application hosting |
| HTML and CSS | Frontend structure and styling |
| JavaScript | Frontend functionality |
| Laravel Mix 6 | Frontend asset compilation |
| PHPUnit 9 | Automated testing |
| Flutterwave | Sandbox Mobile Money payment integration |

## Deployment

Kampala Gigs is deployed as a Docker-based web application on Render.

### Production Environment

| Service | Purpose |
|---|---|
| Render | Hosts the Laravel application |
| Neon PostgreSQL | Production database |
| GitHub | Source code repository and deployment workflow |

### Deployment Process

The application was prepared for production deployment using Docker and configured to connect to a hosted PostgreSQL database.

The deployment process included:

- Configuring the Laravel application for production.
- Setting production environment variables through Render.
- Connecting the application to Neon PostgreSQL.
- Running database migrations through GitHub Actions.
- Importing existing development records into the production database.
- Verifying the deployed application and its database records.

### Live Environment

**Application:** https://kampala-gigs.onrender.com

**Source Code:** https://github.com/samuelkayamba/kampala-gigs

## Getting Started

### Requirements

- PHP version supported by the project's Composer constraints.
- Composer
- Node.js and npm, for frontend asset compilation.
- SQLite for the documented local development setup.

The project was developed and tested using PHP 7.3.24 and Laravel 8.83.29.

### 1. Clone the repository

```bash
git clone https://github.com/samuelkayamba/kampala-gigs.git
cd kampala-gigs
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment variables

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure SQLite

The example environment file is configured to use SQLite. Create the database file before running migrations:

```bash
touch database/database.sqlite
```

Update the database settings in `.env`:

```env
DB_CONNECTION=sqlite
```

Remove or comment out the MySQL-specific database settings if present.

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Create the public storage link

```bash
php artisan storage:link
```

### 7. Generate sample data (optional)

```bash
php artisan db:seed
```

The current `ListingSeeder` generates 20 sample listings through the listing factory. The factory also creates associated users.

These are development sample records, not real job opportunities or documented demo accounts.

### 8. Install and compile frontend assets

Install frontend dependencies:

```bash
npm install
```

Compile assets for development:

```bash
npm run dev
```

For production asset compilation:

```bash
npm run prod
```

Laravel Mix compiles:

- `resources/js/app.js` into `public/js`.
- `resources/css/app.css` into `public/css`.

### 9. Start the development server

```bash
php artisan serve
```

Open the local address displayed by Laravel, usually:

http://127.0.0.1:8000

## Running Tests

The project uses PHPUnit for automated testing.

Run the complete test suite:

```bash
vendor/bin/phpunit --configuration phpunit.xml tests
```

### Latest verified test results

- **Last verified full-suite result:** 87 tests passed.
- **Last verified full-suite assertions:** 231 assertions.
- **Last verified full-suite failures:** 0.
- **Latest payment-suite result:** 34 tests passed, 96 assertions.
- **PHPUnit 9.6.38**

The full-suite figures above predate the latest duplicate-webhook test. Run the complete suite again to establish the updated total.

### Test coverage includes

- Listing authorization
- Listing filtering
- Listing moderation
- Registration role restrictions
- Job seeker application submission
- Duplicate application prevention
- Job seeker application history
- Employer application access and ownership
- Application status updates
- Job application relationships
- Authentication and login security
- Login throttling
- Session regeneration and logout
- Registration password validation
- Payment verification and webhook handling
- Duplicate webhook protection

## Project Structure

```text
kampala-gigs/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── config/
│   └── gigs.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json
├── package.json
├── phpunit.xml
└── webpack.mix.js
```


## Development Progress

I developed the application through five development sprints:

- **Sprint 1:** Built the core job-listing application using the LaraGigs tutorial as a starting point.
- **Sprint 2:** Added user roles, authorization and listing moderation.
- **Sprint 3:** Added job application submission, application history and employer application management.
- **Sprint 4:** Strengthened application security through authorization checks, upload validation, payment verification safeguards and sensitive-file protections. Expanded automated security testing.
- **Sprint 5:** Implemented Flutterwave sandbox Mobile Money payments and seven-day featured listings, including payment verification and webhook handling.

## Future Improvements

Although the application is deployed and functional, there are several areas planned for further development:

- Improve job search with additional filtering options, including district and job type.
- Add employer and job seeker profile management.
- Implement persistent storage for uploaded listing logos.
- Expand payment testing before enabling live transactions.
- Improve application performance, monitoring and reliability.

## License

No project-specific license file is currently included.