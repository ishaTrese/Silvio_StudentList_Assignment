# Student Management Application

A Laravel-based web application for displaying student information with optional ID filtering.

## Description

This application implements a student listing system that displays all students or filters by a specific student ID. The implementation follows Laravel best practices using MVC architecture:

- **Database**: SQLite database with a `students` table containing name, age, course, year_level, and gender fields
- **Controller**: `StudentController` with an `index` method that handles optional ID parameter
- **Routes**: RESTful routes supporting both full list and filtered views
- **Views**: Blade template using `@foreach` to iterate and display student data with gender-based color coding

## Task Implementation

The application was built following these steps:

1. **Database Configuration**: Configured `config/database.php` to use SQLite as the default database connection
2. **Schema Creation**: Created migration file to define the `students` table structure
3. **Model & Controller**: Generated `Student` model and `StudentController` using Laravel artisan commands
4. **Routing**: Defined route with optional ID parameter: `/students/{student_id?}` pointing to `StudentController@index`
5. **Controller Logic**: Implemented `index` method that:
   - Accepts optional `studentId` parameter
   - Retrieves all students if no ID provided, or filters by ID if provided
   - Returns view with students array
6. **View Display**: Created Blade template that uses `@foreach` to loop through and display student information

## Setup Instructions

### Prerequisites
- PHP 8.1 or higher
- Composer installed
- SQLite extension enabled

### Installation Steps

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Configure Environment**
   - The application uses SQLite by default (configured in `config/database.php`)
   - Database file location: `database/database.sqlite`

3. **Run Migrations**
   ```bash
   php artisan migrate
   ```
   This will create the `students` table and add the `gender` column.

4. **Start Development Server**
   ```bash
   php artisan serve
   ```

5. **Access the Application**
   - View all students: `http://localhost:8000/` or `http://localhost:8000/students`
   - View specific student: `http://localhost:8000/students/{id}` (replace `{id}` with actual student ID)

## Features

- **Gender-based Color Coding**: Female students display with pink accents, male students with blue accents
- **Optional ID Filtering**: Supports viewing all students or filtering by specific ID
- **Responsive Design**: Clean, modern UI with card-based layout
- **Empty State Handling**: Displays appropriate message when no students are found

