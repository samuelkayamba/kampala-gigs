# Kampala Gigs

## Building a Uganda-Focused Job and Short-Gig Marketplace with Laravel

**Project type:** Full-Stack Web Application
**Developer:** Samuel Kayamba
**Repository:** GitHub – Kampala Gigs
**Technology:** Laravel 8, PHP, SQLite, Blade, HTML, Tailwind CSS, JavaScript

1. Project Overview
Kampala Gigs is a Uganda-focused job and short-gig marketplace designed to connect job seekers with employers offering employment opportunities and temporary work.
The platform supports different user roles and provides tools for managing job listings, reviewing applications, moderating submitted listings, and promoting selected opportunities through a featured-listing payment workflow.
The project began as a learning exercise based on the LaraGigs Laravel tutorial by Traversy Media. I extended the original application through a series of development sprints to build a more complete marketplace with additional functionality, security controls, and automated tests.

2. The Problem
Finding suitable work opportunities and connecting with employers can be challenging, particularly for people looking for temporary or short-term gigs.
Kampala Gigs explores how a locally focused digital platform can make these opportunities easier to publish, discover, and manage.
The application uses Uganda-oriented examples and requirements, including local job locations, salary information in UGX, and contact details relevant to the local market.

3. My Role
I worked on the project as the developer, building on the original tutorial application and extending it through planned development sprints.
My responsibilities included:
	•	Implementing application features and user workflows.
	•	Designing and managing database relationships.
	•	Building authentication and role-based access controls.
	•	Developing listing moderation and application management.
	•	Integrating a Flutterwave sandbox payment workflow.
	•	Improving validation and security protections.
	•	Writing and running automated tests.

4. | Technology | Purpose |
|---|---|
| Laravel 8 | Backend application framework |
| PHP | Server-side programming |
| SQLite | Development database |
| Blade | Server-rendered views |
| HTML and Tailwind CSS | Page structure and styling |
| JavaScript | Client-side interactions |
| PHPUnit | Automated testing |
| Flutterwave | Sandbox payment integration |

5. Main Features
Job and gig listings
	•	Browse available job and short-gig opportunities.
	•	View individual listing details.
	•	Search and filter listings.
	•	Navigate listings through pagination.
	•	Create, edit, and manage listings.
	•	Upload listing logos.
User roles and access control
The application supports three main roles:
	•	Job seekers: Browse opportunities, submit applications, and review application history.
	•	Employers: Create and manage listings and review applications submitted to their opportunities.
	•	Administrators: Review submitted listings and manage the moderation process.
Access controls help ensure users can only perform actions permitted by their roles and ownership of the relevant records.
Listing moderation
Employers can submit listings for review. Administrators can review and approve or reject submitted listings.
The moderation workflow also accounts for changes to previously approved listings, requiring edited listings to go through review again.
Job applications
Job seekers can submit applications to available opportunities and review their application history.
Employers can view applicants for their own listings and update application statuses, including pending, shortlisted, accepted, and rejected.
Featured listings and payments
The application includes a featured-listing workflow connected to the Flutterwave sandbox environment.
Employers can initiate payment to promote a listing for a limited period. The payment workflow includes server-side verification, payment references, status tracking, webhook signature validation, and safeguards against duplicate payment processing.
Payment integration note: This project uses the Flutterwave sandbox for development and testing. It should not be presented as a live production payment service.

6. Technical Decisions and Security
As the application grew beyond the original tutorial, I focused on making its workflows more reliable and protecting sensitive operations.
Some of the areas addressed include:
	•	Role-based authorization and ownership checks.
	•	Server-side request validation.
	•	Authentication and session security improvements.
	•	Login throttling and password validation.
	•	File-upload validation.
	•	Payment verification on the server rather than relying only on browser responses.
	•	Webhook signature verification and duplicate-event protection.
	•	Automated tests for important application workflows.
These improvements helped me understand that a working feature is not enough: it must also be properly validated, authorized, and tested.

7. Development Process
I organized development into five main sprints:
Sprint 1 — Core marketplace
Built the foundational job-listing application, including listing creation, browsing, search, filtering, and pagination.
Sprint 2 — Roles and moderation
Introduced user roles, access controls, listing ownership, and administrator moderation.
Sprint 3 — Applications
Developed the job application workflow, application history, employer applicant management, and application status updates.
Sprint 4 — Security and testing
Improved validation, authentication safeguards, authorization, and automated test coverage.
Sprint 5 — Featured listings and payments
Implemented the featured-listing workflow and integrated Flutterwave sandbox payment verification and webhook safeguards.

8. Testing and Verification
I used PHPUnit to test application functionality and important security-sensitive workflows.
Latest full test-suite result:
	•	87 tests passed.
	•	231 assertions.
	•	No test failures.
The test suite was run using:
vendor/bin/phpunit --configuration phpunit.xml tests
This result reflects the test suite at the time of the latest verification.

## 9. Application Screenshots

The following screenshots demonstrate the main user interfaces and workflows implemented in Kampala Gigs.

### 1. Job Listings

![Kampala Gigs job listings](screenshots/01-job-listings.png)

### 2. Job Details

![Kampala Gigs job details](screenshots/02-job-details.png)

### 3. Application Form

![Kampala Gigs application form](screenshots/03-application-form.png)

### 4. Application History

![Kampala Gigs application history](screenshots/04-application-history.png)

### 5. Administrator Moderation

![Kampala Gigs administrator moderation](screenshots/05-admin-moderation.png)

### 6. Employer Job Management

![Kampala Gigs employer job management](screenshots/06-employer-jobs-management.png)

### 7. Employer Applicant Management

![Kampala Gigs employer applicant management](screenshots/07-employer-applicant-mgt.png)

10. Challenges and Learning Outcomes
Developing Kampala Gigs helped me move beyond following a tutorial and begin making independent decisions about application architecture and functionality.
Some of the most important lessons were:
	•	Structuring relationships between users, listings, and applications.
	•	Implementing authorization beyond simply hiding interface elements.
	•	Managing application workflows across different user roles.
	•	Handling payment verification and webhook reliability.
	•	Writing automated tests to verify expected behavior.
	•	Improving security as an application becomes more complex.
	•	Breaking a larger project into manageable development sprints.

11. Future Improvements
Potential future improvements include:
	•	Deploying the application to a production hosting environment.
	•	Configuring and testing a production payment integration.
	•	Expanding search and filtering options.
	•	Adding email and notification functionality.
	•	Improving the user interface and accessibility.
	•	Expanding automated test coverage.
	•	Adding more reporting and administrative tools.

12. Project Links
GitHub Repository:https://github.com/samuelkayamba/kampala-gigs
Project Screenshots:Available in the repository's screenshots/ directory.

13. Conclusion
Kampala Gigs represents my progression from following a Laravel tutorial to developing a more complete full-stack application.
By extending the original project with role-based access, listing moderation, job applications, employer management, security improvements, automated testing, and sandbox payment integration, I gained practical experience building and improving a multi-user web application.
The project demonstrates my ability to learn an existing codebase, plan additional functionality, implement features, test workflows, and document development decisions.
