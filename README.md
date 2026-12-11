# TECHVERA - Technology News (CodeIgniter)

News app built with the CodeIgniter 4 framework for the Web Technology course, Chanakya University.
It is the CodeIgniter version of the plain PHP news app.

## Team Members

| Name | Register Number |
|---|---|
| C R POORVIKA SHETTY | 24UG00348 |

## About the Project

TECHVERA is a simple technology news website. Anyone can read the news.
A logged-in user can add, edit and delete news posts.
The project follows the MVC (Model, View, Controller) pattern.

## Technologies Used

- HTML
- PHP 8.2
- CodeIgniter 4.7.6
- MySQL
- XAMPP (Apache server)

## Features

- Homepage and About page
- News page showing all posts, newest first
- Sign up, login, logout and forgot password
- Add, edit and delete posts (login required)
- Confirmation page before deleting a post

## Project Structure

| Location | Purpose |
|---|---|
| app/Config/Routes.php | Connects each URL to a controller function |
| app/Controllers/Home.php | Home and About pages |
| app/Controllers/News.php | News page |
| app/Controllers/Auth.php | Sign up, login, logout, forgot password |
| app/Controllers/Posts.php | Manage, add, edit and delete posts |
| app/Models/PostModel.php | Works with the posts table |
| app/Models/UserModel.php | Works with the users table |
| app/Views | HTML pages |
| .env | Database settings |
| techvera.sql | Database export |

## How to Run

The standard CodeIgniter folders (`system`, `writable`, `tests`) are not included in this repository.

1. Install XAMPP and start Apache and MySQL.
2. Download CodeIgniter 4.7.6 and extract it to `C:\xampp\htdocs\techvera_ci`.
3. Copy the files of this repository into that folder, replacing the existing ones.
4. Open `http://localhost/phpmyadmin`, create a database named `techvera`,
   click the Import tab and import the `techvera.sql` file.
5. Open `http://localhost/techvera_ci/public/` in the browser.