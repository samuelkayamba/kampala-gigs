# Kampala Gigs

## Building a Uganda-Focused Job and Short-Gig Marketplace with Laravel

**Project Type:** Full-Stack Web Application

**Developer:** Samuel Kayamba

**Repository:** [GitHub – Kampala Gigs](https://github.com/samuelkayamba/kampala-gigs)

**Technology:** Laravel 8, PHP, SQLite, PostgreSQL (Neon), Blade, HTML, Tailwind CSS, JavaScript

## 1. Project Overview

Kampala Gigs is a Uganda-focused job and short-gig marketplace designed to connect job seekers with employers offering employment opportunities and temporary work.

The platform provides functionality for publishing and discovering opportunities, managing applications, moderating listings, and promoting selected opportunities through a featured-listing payment workflow.

The project began as a learning exercise based on the LaraGigs Laravel tutorial by Traversy Media. I extended the original application through six development sprints, adding functionality, security controls, automated tests, and a REST API.

The result is a Laravel-based marketplace that combines a server-rendered web application with API endpoints for selected marketplace operations.

## 2. Problem Statement

Finding suitable work opportunities and connecting with employers can be challenging, particularly for people looking for temporary or short-term gigs.

Kampala Gigs explores how a locally focused digital platform can make these opportunities easier to publish, discover, and manage.

The application incorporates Uganda-oriented requirements and examples, including local job locations, salary information in Ugandan shillings (UGX), and contact details relevant to the local market.

## 3. Project Goals

The main goals of the project were to:

- Build a marketplace for employment opportunities and short-term gigs.
- Provide separate workflows for job seekers, employers, and administrators.
- Introduce listing moderation to control which opportunities become publicly available.
- Enable job seekers to apply for opportunities and track their applications.
- Allow employers to manage applications submitted to their listings.
- Explore featured listings through a sandbox payment integration.
- Provide API access to selected marketplace functionality.
- Apply authentication, authorization, validation, and automated testing.

## 4. My Role and Responsibilities

I worked on the project as the developer, extending the original tutorial application through planned development sprints.

My responsibilities included:

- Implementing application features and user workflows.
- Designing and managing database relationships.
- Developing authentication and role-based access controls.
- Implementing listing moderation and application management.
- Integrating a Flutterwave sandbox payment workflow.
- Developing REST API endpoints and API resources.
- Implementing API authentication and authorization.
- Improving request validation and security protections.
- Writing and running automated tests.
- Documenting application functionality and API endpoints.

## 5. Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 8 | Backend application framework |
| PHP | Server-side programming |
| SQLite | Development database |
| PostgreSQL (Neon) | Production database configuration |
| Render | Live application hosting |
| Blade | Server-rendered views |
| HTML and Tailwind CSS | Page structure and styling |
| JavaScript | Client-side interactions |
| Laravel Sanctum | API token authentication |
| PHPUnit | Automated testing |
| Flutterwave | Sandbox payment integration |

The application is deployed on Render and uses Neon PostgreSQL as its production database. SQLite is used for local development.

## 6. Core Application Features

### 6.1 Job and Gig Listings

The marketplace allows users to discover employment opportunities and short-term gigs.

Implemented functionality includes:

- Browsing available listings.
- Viewing individual listing details.
- Searching and filtering opportunities.
- Filtering by district and job type.
- Navigating results through pagination.
- Creating and editing employer listings.
- Uploading listing logos.

### 6.2 User Roles and Access Control

The application supports three main user roles:

**Job seekers**

- Browse available opportunities.
- Submit job applications.
- View their application history.

**Employers**

- Create and manage their own listings.
- Review applicants for their opportunities.
- Update application statuses.

**Administrators**

- Review submitted listings.
- Approve or reject listings.
- Manage the listing moderation process.

Role-based authorization and ownership checks restrict access to operations according to the authenticated user's permissions.

### 6.3 Listing Moderation

New employer listings are submitted for administrator review before becoming publicly available.

Administrators can approve or reject submitted listings.

The moderation workflow also accounts for changes to previously approved listings, requiring edited listings to undergo review again.

This helps prevent employers from directly publishing unreviewed opportunities.

### 6.4 Job Applications

Job seekers can submit applications to approved opportunities and view their application history.

Employers can review applications submitted to their own listings and update application statuses.

The application workflow supports statuses including:

- Pending
- Shortlisted
- Accepted
- Rejected

The application also includes restrictions against duplicate applications and applications submitted for listings that have not been approved.

### 6.5 Featured Listings and Payments

The application includes a featured-listing workflow integrated with the Flutterwave sandbox environment.

Employers can initiate payment to promote a listing for a limited period.

The payment implementation includes:

- Payment references and status tracking.
- Server-side payment verification.
- Webhook signature validation.
- Protection against duplicate payment processing.
- Tracking payment attempts and payment outcomes.

**Payment integration note:** Flutterwave is integrated in sandbox mode for development and testing. This project should not be presented as a live production payment service.

## 7. REST API Development

During Sprint 6, I extended the Laravel application with REST API endpoints to expose selected marketplace functionality to external clients.

The API uses Laravel Sanctum for token-based authentication and Laravel API Resources to structure listing responses.

### 7.1 Authentication

The API supports:

- User registration.
- User login.
- Bearer token authentication.
- Authenticated user information.
- Logout and current-token revocation.

Public registration supports employer and job-seeker accounts. Administrator registration is restricted.

Login and registration endpoints include request throttling.

### 7.2 Public Listing Access

Unauthenticated clients can:

- Retrieve paginated public listings.
- View individual listings.
- Use available search and filtering parameters.

Public listing access is restricted to approved opportunities.

### 7.3 Job Seeker API

Authenticated job seekers can:

- Submit applications through the API.
- Retrieve their application records.
- View individual application details.

The application endpoints enforce authentication, role restrictions, and application ownership.

### 7.4 Employer API

Authenticated employers can:

- Retrieve applications associated with their opportunities.
- View individual applications.
- Update application statuses.

Ownership checks restrict employers to applications associated with their own listings.

### 7.5 Administrator API

Authenticated administrators can:

- Retrieve pending listings.
- Approve submitted listings.
- Reject submitted listings.

Administrator operations are protected by Sanctum authentication and administrator role-based authorization.

**API scope:** The API exposes selected authentication, listing, application, employer, and administrator operations. It does not currently provide API endpoints for every feature available in the web application.

## 8. Security and Technical Decisions

As the application expanded, I focused on protecting sensitive operations and ensuring that users could only access resources they were authorized to use.

Key areas included:

- Role-based authorization and ownership checks.
- Server-side request validation.
- Authentication and session security improvements.
- Login and registration throttling.
- File-upload validation.
- Server-side payment verification.
- Webhook signature verification.
- Protection against duplicate payment processing.
- Sanctum token authentication and API authorization.
- Automated tests for important application workflows.

These improvements reinforced the importance of validating, authorizing, and testing functionality rather than focusing only on whether a feature works.

## 9. Development Process

I organized development into six main sprints:

**Sprint 1 — Core Marketplace**

Built the foundational job-listing application, including listing creation, browsing, search, filtering, and pagination.

**Sprint 2 — Roles and Moderation**

Introduced user roles, access controls, listing ownership, and administrator moderation.

**Sprint 3 — Applications**

Developed job applications, application history, employer applicant management, and application status updates.

**Sprint 4 — Security and Testing**

Improved validation, authentication safeguards, authorization, and automated test coverage.

**Sprint 5 — Featured Listings and Payments**

Implemented featured listings and Flutterwave sandbox payment verification and webhook safeguards.

**Sprint 6 — REST API**

Introduced API authentication, public listing endpoints, job seeker application endpoints, employer application management, and administrator listing moderation.

## 10. Testing and Verification

I used PHPUnit to test application functionality, API endpoints, authorization rules, and important security-sensitive workflows.

Latest full test-suite result:

- **125 tests passed.**
- **304 assertions.**
- **No test failures.**

The test suite was run using:

```bash
vendor/bin/phpunit --configuration phpunit.xml tests
```

This result reflects the latest full test-suite verification performed during development.

## 11. Application Screenshots

The following screenshots demonstrate selected workflows and interfaces implemented in Kampala Gigs.

### 11.1 Job Listings

![Job Listings](screenshots/01-job-listings.png)

### 11.2 Job Details

![Job Details](screenshots/02-job-details.png)

### 11.3 Application Form

![Application Form](screenshots/03-application-form.png)

### 11.4 Application History

![Application History](screenshots/04-application-history.png)

### 11.5 Administrator Moderation

![Administrator Moderation](screenshots/05-admin-moderation.png)

### 11.6 Employer Job Management

![Employer Job Management](screenshots/06-employer-jobs-management.png)

### 11.7 Employer Applicant Management

![Employer Applicant Management](screenshots/07-employer-applicant-mgt.png)

## 12. Challenges and Learning Outcomes

Developing Kampala Gigs helped me move beyond following a tutorial and begin making independent decisions about application architecture, functionality, and security.

Some of the most important lessons were:

- **Database relationships:** Structuring relationships between users, listings, and applications.
- **Authorization:** Implementing server-side permissions and ownership checks rather than relying only on interface restrictions.
- **Multi-role workflows:** Managing different operations and permissions for job seekers, employers, and administrators.
- **Payment integration:** Understanding payment references, server-side verification, webhook validation, and duplicate-event protection.
- **API development:** Implementing token authentication, API resources, request validation, and role-based access controls.
- **Automated testing:** Writing tests to verify expected behavior and identify security-related issues.
- **Project organization:** Breaking a larger application into manageable development sprints.

The project strengthened my understanding of how backend functionality, database design, security, testing, and user workflows work together in a full-stack application.

## 13. Future Improvements

Potential future improvements include:

- Adding email notifications and in-app notifications.
- Improving user interface consistency and accessibility.
- Expanding search and filtering capabilities.
- Adding more administrative reporting and management tools.
- Expanding API coverage as additional application requirements emerge.
- Conducting further production-environment testing and monitoring.

These are possible future enhancements and are not presented as completed functionality.

## 14. Project Links

**GitHub Repository:**

[https://github.com/samuelkayamba/kampala-gigs](https://github.com/samuelkayamba/kampala-gigs)

**Live Application:**

https://kampala-gigs.onrender.com

**Project Screenshots:**

Available in the repository's `screenshots/` directory.

**API Documentation:**

Available in `docs/api-design.md`.

## 15. Conclusion

Kampala Gigs represents my progression from following a Laravel tutorial to developing and extending a more complete full-stack application.

By extending the original project with role-based access, listing moderation, job applications, employer management, security improvements, automated testing, sandbox payment integration, and REST API functionality, I gained practical experience building and improving a multi-user web application.

The project demonstrates my ability to understand an existing codebase, plan and implement additional functionality, work with database relationships, protect application workflows, test features, and document technical decisions.

It also represents an important step in my development as a full-stack developer, particularly in building practical applications around real-world requirements.
