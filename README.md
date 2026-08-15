<h1 align="center">NephroAsia Dialysis Center Inc.</h1>

# Introduction

##  What is a Company Profile Website?
A Company Profile Website is a website that introduces a company, its services, and the people behind it. It gives visitors basic information about the company and helps them understand what the business offers.

## Why businesses need one.
Businesses need a website because it makes it easier for customers to find information about them online. It also helps build trust and gives the company a professional image.

## Purpose of the Project
The purpose of this project is to create a Company Profile Website for NephroAsia Dialysis. The website will provide information about the dialysis center, its services, and contact details in a simple and user-friendly way.

# Objectives

- To create a professional and user-friendly company profile website for NephroAsia Dialysis.
- To provide clear information about the company, services, and contact details.
- To create an organized and easy-to-navigate Home, About, Services, and Contact section.
- To apply HTML and CSS in designing and developing the website.
- To create a website that gives visitors a clear and professional impression of NephroAsia Dialysis.

# MVC Architecture

## What is MVC?
MVC stands for Model-View-Controller. It is a way of organizing a web application into three parts. Each part has its own job, which makes the project easier to manage and understand.
- Model – Handles the data and database.
- View – Handles what the user sees on the website.
- Controller – Connects the Model and View and handles the user's requests.

## Why Laravel Uses MVC
Laravel uses MVC because it helps developers keep the different parts of the application organized. Instead of putting the design, database operations, and application logic in one file, Laravel separates them into different parts. This makes the code easier to update, fix, and maintain.

## Advantages of MVC in Software Development
- Organized code – Each part has a specific responsibility.
- Easier to maintain – Changes can be made without affecting the whole application.
- Easier to debug – Errors are easier to find because the code is separated.
- Reusable components – Some parts of the application can be reused.
- Better teamwork – Developers can work on different parts of the system at the same time.

# Laravel Routing

## What is Routing?
Routing in Laravel is the process of deciding what should happen when a user visits a specific URL. It connects the URL to a specific page, function, or controller in the application. For example, when a user visits /services, Laravel can display the Services page.

## Named Routes
Named routes are routes that are given a specific name. Instead of using the URL directly, we can use the route name when creating links in the application. This makes the code easier to manage, especially when the URL needs to be changed later.

## GET Requests
A GET request is used when a user wants to access or view information from a website. In Laravel, Route::get() is commonly used to create routes for pages such as Home, About, Services, and Contact.

## Route Definitions
Route definitions are the instructions written in Laravel's web.php file that tell the application what to do for each URL.

# Controllers

## Purpose of Controllers
Controller is responsible for handling the requests made by users in a Laravel application. It receives the request from the route, processes what needs to be done, and then returns the appropriate response or view. This helps keep the routes clean and organized.

For the NephroAsia Dialysis project, the CompanyController.php can be used to handle the different pages of the company website, such as Home, About, Services, and Contact.

## Benefits of Controllers
Controllers provide several benefits in Laravel:

- Organizes the code – The application logic is placed in one organized location.
- Keeps routes clean – Routes do not need to contain too much code.
- Easier to maintain – Changes can be made more easily.
- Reusable methods – A controller can contain multiple methods for different pages.
- Easier debugging – It is easier to find and fix problems when the code is organized.

## Controller Methods
Controller methods are functions inside a controller that perform specific tasks. Each method can return a particular view or handle a specific request.

# Blade Templating Engine
Blade is Laravel's built-in templating engine. It is used to create the website's pages while keeping the HTML code organized and reusable. Blade also allows developers to create layouts and reuse parts of a webpage, such as the navbar and footer.

## Blade Layouts
A Blade Layout is a main template that can be shared by different pages. For example, the NephroAsia website can have one main layout containing the navbar, content area, and footer. Other pages can use this layout instead of writing the same code repeatedly.

## Blade Components
Blade Components are reusable parts of a webpage. They can be used for elements that appear on multiple pages, such as buttons, cards, navigation bars, or alerts.

- @extends
The @extends directive allows a Blade page to use an existing layout.
- @section
The @section directive is used to add content to a specific section of the layout.
- @yield
The @yield directive creates a space in the main layout where page-specific content will appear.
- @include
The @include directive allows you to insert another Blade file into the current page. This is useful for common parts of the website, such as the navbar and footer.

**Screenshot:**

# Laravel Folder Structure
Laravel has a specific folder structure that helps keep the project organized. Each folder has a different purpose and is responsible for a specific part of the application.

- **app/** - The app/ folder contains the main application code. This includes important files such as Controllers, Models, and other classes used to handle the application's logic.
- **routes/** - The routes/ folder contains the routes of the Laravel application. The web.php file is commonly used to define routes for web pages.
- **resources/** - The resources/ folder contains the files used to create the application's interface. This includes Blade views, CSS, and JavaScript files.
- **public/** - The public/ folder contains files that can be accessed directly by the browser. It commonly contains the application's main entry point, images, compiled CSS, JavaScript, and other public assets.
- **bootstrap/** - The bootstrap/ folder contains files that help start and load the Laravel application. It prepares the framework and loads the necessary parts of the application when Laravel runs.

It also contains the cache folder, which stores framework-generated cache files.
- **config/** - The config/ folder contains the configuration files of the Laravel application. These files control different settings such as the database, application name, mail, and other services.

# Problems Encountered
- CSS Not Applying
- Homepage Content Was Not Showing
- Blade Syntax Error

# Solutions
While creating the homepage, I encountered some problems such as CSS not applying, homepage content not showing, and Blade syntax errors. For the CSS issue, I checked the CSS file path and made sure it was properly connected to my Blade file. When the homepage content was not showing, I checked my @yield('content') and @section('content') to make sure they were properly written. I also fixed the Blade syntax error by checking for missing or incorrect commands like @endsection. After checking and correcting these parts, the homepage worked properly.

# Reflection
Working on the NephroAsia Dialysis website helped me understand MVC in a more practical way. At first, I was confused about what Model, View, and Controller actually did, but while working with Laravel, I slowly understood their roles. The Model is for handling data, the View is what the users see, and the Controller handles the process between them. Seeing how these parts work together made Laravel easier for me to understand.

I also learned why separation of concerns is important. If all the code was placed in one file, it would be difficult to find errors and make changes. By separating the different parts, I can work on the design without affecting the other parts of the system. I experienced this while creating the homepage because I could change the CSS and Blade files without having to change everything else.

I also learned how routes, controllers, and views work together. The route is like the starting point because it receives the request when someone visits a page. It then connects to the controller, which decides what should happen, and the controller returns the correct view for the user. For example, when someone visits the Services page of NephroAsia, the route receives the request, the controller handles it, and the Blade view displays the Services page.

Another thing I realized is that this kind of structure can be useful for larger systems too. If a company has a website with many pages, users, and features, having everything organized can make the system easier to manage. Different developers can work on different parts without getting in each other's way. It also makes it easier to find and fix problems when something goes wrong.

Overall, this project gave me a better understanding of how Laravel works and how MVC is used in web development. I did encounter some errors while creating the website, especially with CSS, Blade, and displaying the homepage, but solving them helped me learn more. It was challenging at first, but I became more comfortable with Laravel as I continued working on the project.

# 13. References
Laravel. (n.d.). *Laravel documentation*. https://laravel.com/docs

MDN Web Docs. (n.d.). *MDN Web Docs*. Mozilla. https://developer.mozilla.org/

PHP Documentation Group. (n.d.). *PHP documentation*. https://www.php.net/docs.php

Tailwind Labs. (n.d.). *Tailwind CSS documentation*. https://tailwindcss.com/docs
