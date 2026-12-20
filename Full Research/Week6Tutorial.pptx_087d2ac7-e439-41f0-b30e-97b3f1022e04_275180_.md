### Styling a Laravel Application with Tailwind

<u>CSS</u>

#### 6CS056 - Advanced Full Stack Development

##### Tutorial | Week 6

##### Prepared By: Aashutosh Dhungana

#### Objectives

##### By the end of this tutorial, students should be able to:

- Explain the utility-first approach used by Tailwind CSS
- Set up Tailwind CSS in an existing Laravel application.
- Use utility classes to style common interface elements.
- Apply consistent styling across reusable Blade components.
- Build responsive layouts using Tailwind CSS.
- **** Style forms, tables, buttons, alerts, and navigation.

#### Understanding Tailwind Utility Classes Try the examples here:

**[https://play.tailwindcss.com/**](https://play.tailwindcss.com/**)

#### Introduction to Tailwind CSS

- Tailwind CSS is a utility-first CSS framework
- Instead of writing custom CSS classes for every component, Tailwind provides small utility classes that represent individual styling decisions
##### Example:

p-4 Padding mt-4 Margin top bg-blue-500 Background colour text-lg Font size font-semibold Font weight rounded-lg Border radius shadow-md Box shadow flex Flexbox layout

#### Example: Styling a Button

||Without TailWind CSS|
|---|---|
|<button|class="primary-button"> Save Task I6button>|
|<style>|.primary-button { background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; border: none;|
|}|</style>|

||With TailWind CSS|
|---|---|
||<button class="bg-blue-600 text-white|
||px-4|
||py-2 rounded-md"|
||> Save Task </button>|

The utility classes describe the styling directly in the markup.

#### Spacing

Tailwind provides utilities for controlling margin and padding

Common prefixes: <div class="p-4">

- p-*: Padding
Padding on all sides I6div>

- px-*: Horizontal padding
- py-*: Vertical padding<div class="mt-4 mb-2">
Margin top and bottom

- m-*: Margin
I6div>

- mt-*: Margin top
<div class="px-6 py-3">

- mb-*: Margin bottom Horizontal and vertical padding
</div>

- mx-*: Horizontal margin

#### Colors

- Use background, text, and border utilities to

|<div|class="bg-blue-100 text-blue-800">|
|---|---|
||Information message I6div>|
|<p I6p>|class="text-gray-600"> Supporting text <button class="bg-green-600 text-white">|
||Save </button>|
 control color
- Tailwind includes color shades such as 50, 100, 200, through to 950

#### Typography

##### Tailwind provides utilities for text appearance

|<div|class="bg-blue-100 text-blue-800">|
|---|---|
||Information message I6div>|
|<p I6p>|class="text-gray-600"> Supporting text <button class="bg-green-600 text-white">|
||Save </button>|

##### Common Utilities:

- text-sm, text-base, text-lg, text-xl, text-2xl
- font-normal, font-medium, font-semibold, font-bold
- text-left, text-center, text-right
- leading-relaxed
- tracking-wide

#### Borders, Radius and Shadows

##### Common Utilities

|● border|<div class="border|
|---|---|
||border-gray-200|
|● border-gray-200|rounded-lg shadow-sm|
|● rounded-md|p-4">|
|● rounded-lg ● shadow-sm|A simple card I6div>|

- shadow-md

#### Hover and Focus States

<button class="bg-blue-600 Tailwind uses variants to apply styles under hover:bg-blue-700 specific conditions text-white px-4 For example: py-2 The hover: and focus: prefixes apply styles when rounded-md"> the corresponding state is active. Save Task I6button>

<input class="border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

#### Responsive Utilities

Tailwind uses breakpoint prefixes to apply styles <div class="p-4 md:p-6 lg:p-8"> at different screen sizes. Responsive padding I6div> Common breakpoints:

||<div class="grid grid-cols-1|
|---|---|
||md:grid-cols-2 lg:grid-cols-3 gap-4">|
||... </div> This creates one column on small screens, two columns on medium screens, and three columns on large screens.|

- sm: Small screens and above
- md: Medium screens and above
- lg: Large screens and above
- xl: Extra-large screens and above

#### Understanding Tailwind Design Tokens

Tailwind provides predefined design values for common styling properties.

These include:

- Spacing values
- Colour palettes
- Font sizes
- Font weights
- Border radius
- Shadows
- Breakpoints
These values help maintain consistency across an application.

#### Customising the Theme

Tailwind CSS v4 allows theme customisation using the @theme directive

||@import "tailwindcss";|
|---|---|
||@theme { --color-brand-500: #2563eb; --color-brand-600: #1d4ed8; --font-display: "Instrument Sans", sans-serif;|
|}||

These variables create corresponding utilities, such as:

<button class="bg-brand-500 hover:bg-brand-600 font-display"> Save Task </button>

Use theme variables when an application needs consistent custom design values

#### Setting Up Tailwind in the Laravel Project

Laravel’s project template already includes:

- Tailwind CSS v4
- The Tailwind Vite plugin
- Laravel Vite integration
- resources/css/app.css
- resources/js/app.js
The starter code is on this repository: <u>[https://github.com/aashutoshdhungana-herald/6CS056-Tutorial](https://github.com/aashutoshdhungana-herald/6CS056-Tutorial)</u>

##### Checkout to branch Tutorial6

#### Installing and Configuring Tailwind CSS

1. Install Dependencies for Tailwind From the project root, run:
- npm install
2. Configure Tailwind Open: /resources/css/app.css Replace the existing CSS with:
- @import "tailwindcss";
This imports Tailwind’s base styles, theme and utility classes.

#### Load the CSS Through Laravel Vite

##### Open /resources/views/components/layouts/app.blade.php

Add the Vite directive inside the <head> element

- @vite(['resources/css/app.css', 'resources/js/app.js'])

|<head>||
|---|---|
|<meta|charset="UTF-8">|
|<meta|name="viewport" content="width=device-width, initial-scale=1.0">|

<title>{{ $title ?? 'Task Manager' }}</title>

@vite(['resources/css/app.css', 'resources/js/app.js']) </head>

#### Start the Development Server

For development:

- npm run dev
Keep the Vite development server running while working on the application.

For production application:

- You need to generate production assets using:
- npm run build
- The assets will be added to the /public/build folders,
- The @vite directly can automatically map to the generated production builds

#### Task 1. Creating a consistent Layout

##### File: resources/views/components/layouts/app.blade.php

Start by styling the shared application layout. The layout is used by all pages, so changes here will affect the entire application.

Instructions:

- Give the body a light background and a consistent text colour.
- Make the main application container occupy at least the full viewport height.
- Use a flex layout on medium and larger screens to position the navigation beside the content.
- Allow the content area to occupy the remaining available width.
- Give the header a white background, bottom border, and appropriate padding.
- Add consistent padding around the main content area.
Try to find the suitable utility classes to use for these requirements and update the app.blade.php

#### Task 1. Creating a consistent Layout

##### File: resources/views/components/layouts/app.blade.php

Start by styling the shared application layout. The layout is used by all pages, so changes here will affect the entire application.

Instructions:

- Give the body a light background and a consistent text colour.
- Make the main application container occupy at least the full viewport height.
- Use a flex layout on medium and larger screens to position the navigation beside the content.
- Allow the content area to occupy the remaining available width.
- Give the header a white background, bottom border, and appropriate padding.
- Add consistent padding around the main content area.
Try to find the suitable utility classes to use for these requirements and update the app.blade.php

#### Task 2. Styling the Navigation Component

##### File: resources/views/components/navigation.blade.php

The navigation component contains the application title, navigation links, and authentication-related actions.

Instructions

- Give the navigation area a dark background and light text.
- Make it full-width on smaller screens and a fixed-width sidebar on medium and larger screens.
- Style the application title to make it visually distinct.
- Display navigation links as block elements with consistent padding.
- Add a hover effect to navigation links.
- Separate the logged-in user's information and logout action from the navigation links.
- Ensure the login and registration links are styled consistently for guests.
Try to find the suitable utility classes to use for these requirements and update the app.blade.php

#### Task 3. Create a Task Card Component

##### File: resources/views/components/task-card.blade.php

Instructions

- Create a new Blade component named task-card
- Display the task title prominently at the top of the card
- Display the task description below the title. Keep the text readable and limit its visual space if the description is long
- Display the task status as a badge. Use different background and text colours for pending, in-progress, and completed tasks.
- Display the task's due date
- Add actions for viewing, editing, and deleting the task
- Keep the existing routes, links, and delete confirmation behaviour unchanged
Try to find the suitable utility classes to use for these requirements and update the app.blade.php

#### Task 4. Create the Task List Grid (Replace Table)

**Replace the existing task table in resources/views/tasks/index.blade.php with a responsive grid of task cards.**

**Instructions**

- Remove the existing HTML table used to display tasks.
- Create a container for the task cards.
- Use a responsive CSS grid:
- Display one card per row on small screens.
- Display two cards per row on medium screens.
- Display three cards per row on larger screens.
- Use the @foreach loop to display a task card for each task.
- Pass the current task to the reusable task-card component.
- Keep the existing search input, pagination, and empty-state behaviour.
- Ensure the empty state is displayed when no tasks are available.
- Update the HTML generated by public/js/tasks.js so that search results use the same card structure and styling.
- Preserve the existing search functionality, delete confirmation, and AJAX behaviour.
Try to find the suitable utility classes to use for these requirements and update the app.blade.php

## Any Questions?

# Thank You!
