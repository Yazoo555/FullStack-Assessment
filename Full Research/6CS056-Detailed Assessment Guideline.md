# Assessment 1: Laravel Website Development – Detailed Assessment Requirements

The following is a student guidance for Assessment 1\. It is based on the assessment brief and the technical requirements discussed for the module.

# 1\. Assessment overview

| Item | Details |
| ----- | ----- |
| Module | Advanced Full Stack Development |
| Assessment | Assessment 1: Laravel Website Development |
| Assessment type | Individual website development |
| Total Available Points | 100 pts |
| Passing Grade | 40% of the total points  (It is mandatory to pass this assessment to pass the module) |
| Total Contribution | 50% to the final grade |
| Hosting platform | Advanced Full-Stack College Server |
| Server address | [https\://advfullstack.heraldcollege.edu.np/](https://advfullstack.heraldcollege.edu.np/)  |
| Important Dates: | **Internal Submission Deadline:** **31 January 2027, 11:30 PM. Demonstration**: After Internal Submission (Schedule will be sent by RTE) **Final Submission Deadline: 15 February 2027, 11:45 PM.** |

**Assessment task:** Develop a dynamic, database-driven website using the technologies covered in the module. Students may choose their own topic, provided they obtain approval from their tutor before proceeding.

# 

# 2\. Detailed assessment requirements

| No. | Requirements | Detailed expectations |
| :---: | ----- | ----- |
| 1 | Website architecture and implementation | Appropriate application structure using the **Laravel PHP framework**; correct implementation of Laravel's MVC architecture; clear separation of application logic, data handling and presentation using Models, Views and Controllers; effective use of Laravel features such as routing, middleware, Eloquent ORM and Blade templating; maintainable, reusable and well-organised code following Laravel conventions.  |
| 2 | Database design and implementation | MySQL database with at least two meaningful entities/tables; appropriate relationships; suitable primary and foreign keys; correct data types and constraints; database connectivity; effective data retrieval and storage. |
| 3 | Core website functionality and CRUD | Functional Create, Read, Update and Delete operations; working forms; server-side validation; appropriate handling of user input; meaningful use of database records throughout the website. |
| 4 | Authentication and authorisation | User registration, login and logout; secure password handling; session management; at least two user roles; role-based access restrictions; appropriate protection of restricted pages and actions. |
| 5 | Third-party API integration | Integration of a relevant external API; programmatic API requests using PHP or JavaScript; appropriate handling of API responses; meaningful presentation of API data; error handling and secure API-key management. |
| 6 | Rich Internet Application (RIA) and asynchronous functionality | Use of AJAX, Fetch API or similar techniques; dynamic content updates without full-page reloads; live search, filtering, autocomplete, pagination, infinite scrolling or other relevant interactive functionality; loading and error handling. |
| 7 | Responsive design and user experience | Mobile-friendly layout; appropriate use of CSS, Tailwind, Bootstrap or other frameworks; consistent navigation; readable ontent; accessible forms and controls; appropriate layouts across desktop, tablet and mobile devices. |
| 8 | Hardware and browser Web APIs | Meaningful implementation of suitable browser/device capabilities, such as Geolocation, Camera, Vibration, Battery Status or browser storage; appropriate permission handling; useful integration into the website. |
| 9 | Version control and GitHub practices | Regular commits throughout development; meaningful commit messages; appropriate use of GitHub repository, Issues, labels and milestones; clear repository organisation; appropriate `.gitignore` and `.env.example` files. |
| 10 | Code quality, security and reliability | Readable and consistent code; suitable naming conventions; protection against common vulnerabilities; validation and sanitisation; secure database queries; appropriate error handling; stable website operation. |
| 11 | Working application deployed to the student server | After completion, students should deploy their working application to the student server. During the demonstration of the application, students will demonstrate from the deployed application url [https\://advfullstack.heraldcollege.edu.np/](https://advfullstack.heraldcollege.edu.np/) |

# 3\. Detailed expectations for each requirement

## 3.1 Website architecture and implementation

Students should demonstrate that they can organise and develop a structured PHP-based web application.

**Expected implementation:**

* Use of Laravel's built-in MVC architecture   
* Separate application logic from presentation.  
* Organise routes, controllers, models, views and other application components appropriately.  
* Use reusable layouts, components or templates where suitable.  
* Maintain consistent naming conventions and a logical folder structure.  
* Avoid placing all application logic in a single PHP file.

**For  projects:**

* Use Eloquent models for database entities.  
* Use controllers to handle application requests.  
* Use Blade templates for the presentation layer.  
* Use named routes and resource controllers where appropriate.  
* Keep controllers organised and avoid unnecessarily complex methods.  
* Define relationships between models using Eloquent relationships such as `hasMany`, `belongsTo` and `belongsToMany`.

The application should demonstrate a clear understanding of how its different components work together.

## 3.2 Database design and implementation

The website must use a MySQL database to store and retrieve application data.

**Expected implementation:**

* Design a database relevant to the selected website topic.  
* Include at least two meaningful entities/tables.  
* Define appropriate relationships between entities.  
* Use primary keys and foreign keys correctly.  
* Select appropriate data types and constraints.  
* Implement database connectivity.  
* Store and retrieve actual application data instead of relying entirely on hardcoded content.  
* Use appropriate database queries and relationships.

**Example: Online Bookstore**

| Entity | Example fields |
| :---: | ----- |
| Users | id, name, email, password |
| Books | id, title, author, price, category\_id |
| Categories | id, name, description |
| Orders | id, user\_id, order\_date, total\_amount |

Possible relationships:

* A category can contain many books.  
* A book belongs to a category.  
* A user can place multiple orders.  
* An order belongs to a user.

Students should select entities and relationships that make sense for their own application.

## 3.3 Core website functionality and CRUD

The website should provide meaningful functionality based on its selected topic.

**Students are expected to implement:**

* Create: Add new records through forms.  
* Read: Display records retrieved from the database.  
* Update: Edit existing records.  
* Delete: Remove records appropriately.  
* Search and filter records where relevant.  
* Validate user input on the server side.  
* Display appropriate success and error messages.  
* Handle missing records and invalid requests.  
* Ensure that database operations work correctly.

CRUD functionality should be demonstrated across relevant entities, rather than being limited to one simple table.

## 3.4 Authentication and authorisation

The application should include a working authentication and authorisation system.

**Expected functionality:**

* User registration.  
* User login.  
* User logout.  
* Secure password storage using appropriate password hashing.  
* Session management.  
* At least two user roles.  
* Role-based access control.  
* Restriction of pages and actions according to user permissions.

**Example: Online Learning Platform**

| Role | Possible functionality |
| ----- | ----- |
| Administrator | Manage users, courses, categories and platform content. |
| Instructor | Create courses, update course content and manage enrolled students. |
| Student | Browse courses, enrol in courses and view learning materials. |

Students should ensure that restricted functionality cannot be accessed simply by entering a URL directly.

## 3.5 Third-party API integration

Students must integrate an external API that is relevant to their selected website topic and provides additional value.

**Expected implementation:**

* Select an API relevant to the website's topic that adds meaningful functionality.  
* Consume the API programmatically using Laravel HTTP Client or JavaScript Fetch API; simply embedding or copying external code is not sufficient.  
* Store API keys and credentials securely in the `.env` file; never hardcode them in the source code.  
* Read the official API documentation and understand its endpoints, authentication and response formats.  
* Check API pricing, free-tier availability, rate limits and usage restrictions.  
* Process and display API responses appropriately within the website.  
* Implement proper error handling for failed requests, timeouts and unavailable services.  
* Provide suitable fallback messages or alternative functionality when the API is unavailable.  
* Use caching where appropriate to reduce unnecessary API requests.

For Laravel, students may use the HTTP client or a service class to communicate with external APIs.

**Possible examples:**

| Website topic | Possible API integration | Example functionality |
| ----- | ----- | ----- |
| Travel website | Weather API | Display weather information for selected destinations. |
| Fitness application | Nutrition API | Retrieve nutritional information about food items. |
| Movie website | Movie database API | Retrieve movie information, ratings and posters. |
| Online bookstore | Book information API | Retrieve book details and publication information. |
| Sports website | Sports data API | Display fixtures, team information and match results. |
| Recipe website | Food or recipe API | Retrieve recipes and ingredient information. |

Simply embedding an external website or displaying a static widget should not be considered a complete API integration. Students should demonstrate that their application communicates with the API and processes the returned data.

## 3.6 Rich Internet Application (RIA) and asynchronous functionality

Students should use asynchronous techniques to improve the website's interactivity and user experience.

Suitable technologies include:

* JavaScript Fetch API.  
* AJAX.  
* jQuery AJAX.  
* WebSockets.  
* Server-Sent Events.

**Possible functionality:**

| Feature | Expected behaviour |
| ----- | ----- |
| Live search | Search results update as the user types. |
| Autocomplete | Relevant suggestions appear while entering information. |
| Dynamic filtering | Results update according to selected filters. |
| Pagination | Load another set of records without reloading the entire page. |
| Infinite scrolling | Additional records load when the user reaches the bottom of the page. |
| Like or favourite | Update the user's selection asynchronously. |
| Form submission | Submit information and display the response without a full-page reload. |
| Dynamic comments | Add or retrieve comments without refreshing the page. |

Students should also demonstrate:

* Appropriate loading indicators.  
* Error handling.  
* Meaningful user feedback.  
* Correct handling of JSON responses.  
* CSRF protection for state-changing requests in Laravel.  
* Proper server-side validation.

The chosen RIA features should be relevant to the application rather than implemented only for demonstration.

## 3.7 Responsive design and user experience

The website must provide a consistent experience across different screen sizes and devices.

**Expected implementation:**

* Responsive layouts for desktop, tablet and mobile.  
* Appropriate use of CSS, Flexbox, Grid or CSS frameworks.  
* Responsive navigation.  
* Readable font sizes and suitable spacing.  
* Mobile-friendly forms and buttons.  
* Consistent colours, typography and visual presentation.  
* Appropriate handling of images and other media.  
* No unnecessary horizontal scrolling.  
* Clear navigation and meaningful user feedback.

Students should test their website using browser developer tools and, where possible, real mobile devices.

## 3.8 Hardware and browser Web APIs

Students should explore suitable browser or device capabilities that improve the functionality of their application.

Possible APIs and features include:

| API / Technology | Possible application |
| :---: | ----- |
| Geolocation API | Identify the user's location and display nearby services or locations. |
| Camera API | Capture images for profile pictures, product listings or document uploads. |
| Vibration API | Provide feedback after certain user interactions on supported devices. |
| Battery Status API | Display battery information where the browser supports it. |
| Local Storage | Store preferences, favourites or temporary application data. |
| Session Storage | Maintain temporary information during a browser session. |
| IndexedDB | Store larger amounts of structured data locally in the browser. |

Students should:

* Explain the purpose of the selected API through its implementation.  
* Integrate it into a relevant application feature.  
* Handle user permissions appropriately.  
* Consider browser and device compatibility.  
* Provide a suitable fallback when an API is unavailable.

Not all browser APIs are supported by every browser or device. Students should test their chosen implementation and handle unsupported features gracefully.

## 3.9 Version control and GitHub practices

Students must demonstrate continuous use of version control throughout development.

**Expected practices:**

* Create and maintain a GitHub repository.  
* Commit changes regularly.  
* Use meaningful commit messages.  
* Maintain a clear project history.  
* Use GitHub Issues to track bugs and features.  
* Use suitable labels, such as `bug`, `feature`, `enhancement` and `documentation`.  
* Use milestones to organise development tasks.  
* Use branches where appropriate.  
* Include `.env.example` where required.  
* Ensure sensitive information and unnecessary dependencies are not committed.

**Examples of good commit messages:**

* Create student registration functionality  
* Add database relationships for courses and categories  
* Implement asynchronous search using Fetch API  
* Integrate weather API into destination page  
* Improve responsive navigation for mobile devices

Avoid vague messages such as `update`, `changes` or `final work`.

## 3.10 Code quality, security and reliability

Students should demonstrate good development practices throughout the application.

**Expected practices:**

* Readable and well-organised source code.  
* Consistent naming conventions.  
* Appropriate separation of concerns.  
* Server-side input validation.  
* Protection against SQL injection through parameterised queries or Eloquent.  
* Protection against cross-site scripting through appropriate output escaping.  
* Secure password handling.  
* Appropriate session management.  
* Secure handling of API keys and credentials.  
* Appropriate error handling.  
* A stable application without major broken functionality.

# 4\. Guidance on Tools and Technologies

Students are required to use the Laravel PHP framework as the primary framework for developing their website. The following table outlines the required and recommended technologies and tools.

| Technology / Tool | Purpose / Description |
| :---: | ----- |
| **PHP** | Server-side programming language used with Laravel. |
| **Laravel** | PHP framework used to develop the application using MVC architecture. |
| **Composer** | Dependency manager used to install and manage Laravel packages. |
| **MySQL** | Relational database used to store and manage application data. |
| **HTML5** | Defines the structure and content of web pages. |
| **CSS3** | Styles and layouts the website. |
| **JavaScript** | Implements client-side interactivity and dynamic functionality. |
| **Blade Template Engine** | Laravel's templating engine used to create reusable views, layouts and components. |
| **Tailwind CSS** | CSS framework for developing responsive and consistent user interfaces. |
| **Fetch API / AJAX** | Implements asynchronous communication between the frontend and Laravel backend. |
| **Git** | Tracks source code changes throughout development. |
| **GitHub** | Hosts the project repository and supports version control collaboration and tracking. |
| **Visual Studio Code**  | Development environments for writing and managing application code. |
| **Postman** | Testing API endpoints and HTTP requests. |
| **Hosting Server** | [https\://advfullstack.heraldcollege.edu.np/](https://advfullstack.heraldcollege.edu.np/)  |
| **Deployment Guide** | [Student Server Deployment Guide](https://docs.google.com/document/d/1cMZ2jB4O1vx1zPkloIKCwbqIk8fbyUo1CkmhPL8rzLo/edit?usp=drive_link) |
| **GitHub Guidelines**  | [Student Server Deployment Guide](https://docs.google.com/document/d/1cMZ2jB4O1vx1zPkloIKCwbqIk8fbyUo1CkmhPL8rzLo/edit?usp=drive_link) |

**Important requirements:**

1. Students must develop their website using Laravel.   
2. Students must use MySQL for database management.  
3. Students may use additional JavaScript libraries, packages and tools where appropriate.  
4. Students must use Git and GitHub throughout the development process.  
5. The completed website must be deployed on the college student server

# 5\. How to Submit

Students are required to submit their coursework through the designated submission portals at the specified stages of the assessment.

The submission process consists of three stages: Internal Submission, Demonstration and Final Submission.

## 5.1 Internal Submission (Canvas Portal)

Students must complete the following requirements before the internal submission deadline:

* Deploy the completed application to the Advanced Full Stack Student Server.  
* Push the application source code to GitHub.  
* Ensure that the deployed application is accessible and ready for demonstration.

Students must submit the following files through the Canvas Portal:

**1\.** **Git Log File:** A file containing the Git commit history of the project.  
**2\.** **Project URLs:** A file containing the GitHub repository URL and the deployed application URL.  
**3\.** **Project ZIP Archive:** A ZIP archive of the Laravel project, excluding the vendor directory.

**Internal Submission Deadline: 31 January 2027, 11:30 PM.**

**Important:** Internal submission is mandatory for students to be eligible for the coursework demonstration. Failure to deploy the application to the student server will result in a grade of   
**0 NS (Fail)** for the assessment.

## 

## 5.2 Demonstration

Students are required to attend and demonstrate their completed website on their assigned dates.  
During the demonstration, students should:

* Present their website and explain its purpose.  
* Highlight the key features and functionality of their application.  
* Demonstrate the application running on the Advanced Full Stack Student Server.  
* Answer technical questions from the tutors regarding their implementation.

The demonstration schedule will be shared by RTE.

**Verification of Individual Work**  
The lecturer will also use the demonstration to assess whether the submitted work was developed by the student. This may involve:

* Asking technical questions about the application and its implementation.  
* Consulting student attendance records.  
* Reviewing GitHub commit history.

Students must be able to explain and demonstrate their own implementation.

Failure to satisfy the above verification requirements may result in a grade of **0**, in accordance with the assessment requirements.

**Important**: Students will have only one opportunity to present their work.  
Failure to attend the scheduled demonstration will result in a grade of **0 NS (Fail)** for the assessment.

## 5.3 Final Submission (STAR Portal Canvas)

Following the demonstration, students should incorporate any feedback provided by the tutors and make the necessary improvements to their applications.

Students must then submit the final version of their coursework through the STAR Portal in Canvas.

The final submission must include:

**1\.** **Git Log File:** A file containing the Git commit history of the project.  
**2\.** **Project URLs:** A file containing the GitHub repository URL and the deployed application URL.  
**3\.** **Project ZIP Archive:** A ZIP archive of the Laravel project, excluding the vendor directory.

Students must ensure that the submitted files reflect the final version of their application, including any improvements made following the demonstration.

**Important:** Final submission is mandatory failure to submit will result in a grade of **0 NS (Fail)** for the assessment.

**Final Submission Deadline: 15 February 2027, 11:45 PM.**
