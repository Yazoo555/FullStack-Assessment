<!-- Slide number: 1 -->
‹#›
# REST APIs In Laravel
Tutorial | Week 3
Prepared By: Bibek Thapa & Aashutosh Dhungana
6CS056 - Advanced Full Stack Development

### Notes:

<!-- Slide number: 2 -->
# Agenda
Recap MVC by exploring the Starter Code
Understand HTTP Status Codes and JSON
Create REST API Controller in Laravel
Test the REST API
‹#›

### Notes:

<!-- Slide number: 3 -->
# Recap: The MVC Request Flow
MVC architecture works well for server-rendered web applications
The Controller always return HTML to the browser which the browser can render
Returning HTML might not be suitable for certain scenarios
‹#›

![Google Shape;64;he765ffb9fbc34d7_0_1](GoogleShape64he765ffb9fbc34d7_0_1.jpg)

### Notes:

<!-- Slide number: 4 -->
# Limitations of Traditional MVC
The starter application is adequate for a traditional application
However, modern applications often have multiple clients which access the same application data
Consider the following scenarios
Replacing Blade with SPAs or building backend for Mobile Applications
Asynchronously loading the UI
Integrating with External Applications etc.
These scenarios need a standard and lightweight method of communication instead of parsing HTML Response
‹#›

### Notes:

<!-- Slide number: 5 -->
# Introducing REST
REST stands for Representational State Transfer
It is an architectural style for designing network-based applications
REST architecture helps us design uniform interface client-server communication
Instead of returning HTML pages, our backend exposes resources and allows clients to interact with those resources using HTTP methods
‹#›

### Notes:

<!-- Slide number: 6 -->
# Why REST is suitable for Web Services?
Client Server Separation
Client and server have separate responsibilities in REST
Client is responsible for presenting information and UI
The Server is responsible for business logic, data processing, validation and persistence
Neither client nor server needs to know about internal implementation of each other
‹#›
Platform Independence
The client does not need to built using the same technology as backend
Standardized Communication
HTTP provides standardized methods, status codes and headers
Clients understand the meaning of request and response without knowledge of backend implementation
REST generally use JSON to pass data which can be understood by both server and client

### Notes:

<!-- Slide number: 7 -->
# Why REST is suitable for Web Services?

Resource-oriented design
REST encourages to think data as resource
Each resources can be identified through a URI
Resources are manipulated or accessed based on HTTP methods
For eg: Tasks is a resource identified by /api/tasks URI
‹#›
Stateless communication
Each REST API request contains all the information required to handle the request
The server does not depend on previous state or sessions to handle requests
Statelessness of REST API makes the service easy to scale and distribute API requests over multiple servers
Statelessness however, does not mean server does not store any information

### Notes:

<!-- Slide number: 8 -->
# Some Fundamental Concepts Before We Start
‹#›

### Notes:

<!-- Slide number: 9 -->
# HTTP Methods and Resource Operations
REST APIs commonly use HTTP methods to communicate the intended operation on a resource.
Consider the Task resource:
‹#›

| HTTP Method | Endpoint | Operation |
| --- | --- | --- |
| GET | /api/tasks | Retrieve all tasks |
| POST | /api/tasks | Create a task |
| GET | /api/tasks/1 | Retrieve a specific task |
| PUT | /api/tasks/1 | Replace a task |
| PATCH | /api/tasks/1 | Partially update a task |
| DELETE | /api/tasks/1 | Delete a task |

### Notes:

<!-- Slide number: 10 -->
# HTTP Status Codes
An HTTP response along with data, also contains status code indicating result of the request
REST utilizes these status codes to properly communicate result to the clients
Status codes are grouped as follows:
‹#›

| Category | Meaning |
| --- | --- |
| 1xx | Informational |
| 2xx | Successful |
| 3xx | Redirection |
| 4xx | Client error |
| 5xx | Server error |

### Notes:

<!-- Slide number: 11 -->
# Commonly Used Status Codes
‹#›

![Google Shape;123;he765ffb9fbc34d7_0_45](GoogleShape123he765ffb9fbc34d7_0_45.jpg)

### Notes:

<!-- Slide number: 12 -->
# Understanding JSON
JSON stands for JavaScript Object Notation
It is a lightweight data-exchange format commonly used for communication between client and servers
JSON is programming-language independent and can be processed by most modern programming languages
‹#›
{
   "id": 1,
   "title": "Learn Laravel",
   "description": "Build a REST API",
   "exampleArray" : [
       {
           "property": "Value"
       }
   ],
   "completed": false
}

### Notes:

<!-- Slide number: 13 -->
# Content-Type and Accept Headers

HTTP headers provide additional information about request or response
Content-Type Header:
This header describes the format of the request body
Accept Header
This header indicates the response format the client expects
‹#›
// Content-Type for JSON body
Content-Type: application/json

// Accept header for indicating JSON response required

Accept: application/json

### Notes:

<!-- Slide number: 14 -->
# Setting up REST API in Laravel
‹#›

### Notes:

<!-- Slide number: 15 -->
# Starter Template
https://github.com/aashutoshdhungana-herald/Tutorial3-Starter
Clone the repository and start the application following instructions from readme file
Explore the codebase and recap the concepts from previous week
Eloquent Models & Migration
Blade components
Resource Controllers in Laravel
We are going to expose the Tasks Resource through an REST API and test it
‹#›

### Notes:

<!-- Slide number: 16 -->
# Installing the API Component
The API component of laravel is installed separately from the default web routing setup
To enable API routing, run the following
php artisan install:api
This command:
Installs Laravel Sanctum
Creates the routes/api.php file
Sets up API routing infrastructure and enables API Routing
‹#›

### Notes:

<!-- Slide number: 17 -->
# Web Routes and API Routes
Web routes are defined in:
routes/web.php
They are intended for browser-based interaction
These routes use web middleware groups
The web middleware provides session management, cookie handling, CSRF Protection etc.
‹#›
API routes are defined in:
routes/api.php
They are intended for stateless HTTP-based communication
They use Laravel’s api middleware group
API middleware stack is designed for API request and does not automatically start session
API routes receive /api/ prefix in the URL automatically

### Notes:

<!-- Slide number: 18 -->
# Why are API Routes separate
Web Routes and API Routes have differing requirements:
Web Routes generally use session for stateful HTTP where as API routes do not
Web Routes return HTML while API Routes commonly return JSON
Often redirection are returned for web where as API routes return status code and data
These differing requirements mean, different middleware pipelines are required for Web Routes and API routes
The separation of Routes allows Laravel to apply different middleware and request-handling behaviour depending on type of client
‹#›

### Notes:

<!-- Slide number: 19 -->
# Creating REST API Controllers
In the previous week, we created a resource controller using:
php artisan make:controller TaskController --resource
This created a controller with methods suitable for web-oriented resource operations
For APIs, Laravel proves the --api option. Execute:
php artisan make:controller Api/TaskController --api
This creates controller under:
app/Http/Controllers/Api/TaskController.php
‹#›

### Notes:

<!-- Slide number: 20 -->
# Creating REST API Controllers
In the previous week, we created a resource controller using:
php artisan make:controller TaskController --resource
This created a controller with methods suitable for web-oriented resource operations
For APIs, Laravel proves the --api option. Execute:
php artisan make:controller Api/TaskController --api
This creates controller under:
app/Http/Controllers/Api/TaskController.php
‹#›

### Notes:

<!-- Slide number: 21 -->
# API Controller Methods
class TaskController extends Controller
{
   public function index()
   {
       //
   }
   public function store(Request $request)
   {
       //
   }
   public function show(string $id)
   {
       //
   }
   public function update(Request $request, string $id)
   {
       //
   }
   public function destroy(string $id)
   {
       //
   }
}
‹#›
API controllers generate 5 methods instead of 7 in MVC controllers
The create and edit method are not included as they are primarily responsible for showing the UI
Similar to MVC:
index: for retrieving the collection of tasks
create: for creating a new task
show: for displaying the task by id
update: for modifying existing task
destroy: responsible for deleting tasks

### Notes:

<!-- Slide number: 22 -->
# Registering the API Routes
// In routes/api.php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\TaskController;

Route::apiResource('tasks', TaskController::class);

‹#›
You need map the Controller methods to URL endpoints
Laravel provides a convenient method for registering the RESTful API routes
In the routes/api.php file, you need to add the following:
Route::apiResource(“routename”, ControllerName:class);
This automatically registers the routes

### Notes:

<!-- Slide number: 23 -->
# Check the Registered routes
‹#›
Execute:
php artisan route:list --path=api
This command shows all the registered api routes in the application
You should see something similar to the table
Notice /api/ prefix is automatically added to the api routes
Now we will implement the Controller methods

| HTTP Method | URI | Controller Method |
| --- | --- | --- |
| GET | /api/tasks | index |
| POST | /api/tasks | store |
| GET | /api/tasks/{task} | show |
| PUT/PATCH | /api/tasks/{task} | update |
| DELETE | /api/tasks/{task} | destroy |

### Notes:

<!-- Slide number: 24 -->
# Request and Resources
‹#›

### Notes:

<!-- Slide number: 25 -->
# Laravel Form Request
We previously created a MVC controller for Task
While creating the API controller for Task we have to rewrite the validation rules, repeating the same validation rule in different places is not a good idea
Laravel allows us to move validation logic into dedicated Request classes
Request classes can be generated using:
php artisan make:request RequestClassName
A Form Request class can contain:
Authorization rules
Validation rules
Custom validation messages
Preparation logic for input before validation
‹#›

### Notes:

<!-- Slide number: 26 -->
# From Request for store
Execute:
php artisan make:request StoreTaskRequest
This will generate the file:
app/Http/Request/StoreTaskRequest.php
The file has two functions auto-generated:
authorize
rules
 You can remove the authorize function
Add the validation rules from the MVC controller instead of the empty rules array
Generate a similar request for UpdateTaskRequest
‹#›
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class StoreTaskRequest extends FormRequest
{
   /**
    * Get the validation rules that apply to the request.
    *
    * @return array<string, ValidationRule|array<mixed>|string>
    */
   public function rules(): array
   {
       return [
           'title' => 'required|string|max:255',
           'description' => 'nullable|string',
           'status' => 'required|in:pending,in_progress,completed',
           'due_date' => 'nullable|date'
       ];
   }
}

### Notes:

<!-- Slide number: 27 -->
# Using the request in the MVC Controller
‹#›
   public function store(StoreTaskRequest $request)
   {
       $validated = $request->validated();

       Task::create($validated);

       return redirect()
           ->route('tasks.index')
           ->with('success', 'Task created successfully');
   }
Instead of type hinting with Request class, use the StoreTaskRequest class to type hint the $request object
The Controller can now call the $validated() function from the $request
The architectural idea here is the Separation of Concerns
The controller coordinates the application operation while the Form Request handles the validation requirements for the request
Change the update function to use UpdateTaskRequest similarly

### Notes:

<!-- Slide number: 28 -->
# API Resource
When building an API, you may need a transformation layer that sits between the Eloquent model and the JSON responses
For example: You may wish to display the whole information for admin users, but may need to hide some columns for normal users
Eloquent’s resource classes allow you to expressively and easily transform your models and model collections into JSON
The resource defines which information should be included in the response

To Generate a Resource you use the make:resource Artisan command
Example:
php artisan make:resource ResourceName
‹#›

### Notes:

<!-- Slide number: 29 -->
# Why Not Return the Model Directly?
For example:
We could return
Task:all();
Laravel automatically serializes Eloquent model into JSON
However, returning models directly makes the API response more closely dependent on the model’s structure
API Resource provides more control and enables:
Controlling exposed fields
Consistent response structure
Formatting values
Including or excluding relationships
Hiding internal information
Maintaining a stable API even though internal database model changes
‹#›

### Notes:

<!-- Slide number: 30 -->
# Creating a TaskResource
Execute the following:
php artisan make:resource TaskResource
This will create the file:
app/Http/Resources/TaskResources.php
The TaskResource class already contains the function toArray
Update the code to return appropriate values
This resource maps the Eloquent model to the JSON structure as defined in toArray
‹#›
class TaskResource extends JsonResource
{
   public function toArray(Request $request): array
   {
       return [
           'id' => $this->id,
           'title' => $this->title,
           'description' => $this->description,
           'completed' => $this->completed,
       ];
   }
}

### Notes:

<!-- Slide number: 31 -->
# Returning Response with Resources
In the controller methods, you can now return an instance of TaskResource opposed to the instance of Task Model
When initializing the resource, you pass the model instance into the constructor
Task resources maps the model and laravel converts the response to JSON
‹#›
   public function show(Task $task)
   {
       return new TaskResource($task);
   }

### Notes:

<!-- Slide number: 32 -->
#
In the controller methods, you can now return an instance of TaskResource opposed to the instance of Task Model
When initializing the resource, you pass the model instance into the constructor
Task resources maps the model and laravel converts the response to JSON
‹#›
   public function show(Task $task)
   {
       return new TaskResource($task);
   }

### Notes:

<!-- Slide number: 33 -->
# Finishing the API and Testing
‹#›

### Notes:

<!-- Slide number: 34 -->
After implementing the learned things in the REST API Controller you should have something similar to this:
https://github.com/aashutoshdhungana-herald/Tutorial3-Starter/tree/completed
Now we need to test the api
‹#›

### Notes:

<!-- Slide number: 35 -->
# Testing the API
Send request to each of the endpoints of the API and check if the response is as expected
To test the API you can use any of the following tools:
Postman (Most popular)or,
Thunder Client (a VSCode extension)
‹#›

### Notes:

<!-- Slide number: 36 -->
# Any Questions?
‹#›

![question mark (Provided by Getty Images)](GoogleShape305g409cf38fab4_0_480.jpg)

### Notes:

<!-- Slide number: 37 -->
# Thank You!
‹#›

### Notes:
