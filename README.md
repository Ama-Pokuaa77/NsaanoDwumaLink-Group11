# NsaanoDwumaLink-Group11



## About the project
NsaanoDwumaLink is a web app that lets skilled informal workers, such as tailors, carpenters and plumbers, create profiles with photos of their work, their rates and their availability.  
Customers can search by trade and neighborhood, book a worker, and leave a review after the job.
It supports SDG 1 (No Poverty) by helping informal workers reach customers outside their neighborhood and earn more.

## Team (Group 11)

Franca : authentication, roles, route protection, project setup  
Charles: landing page, worker directory, search and filters, UI design  
Blaise: database schema, security rules, booking logic  
Eyram: worker profile, image upload, availability  
Kingsley: dashboards, reviews, ratings  

## Tech stack
HTML, CSS, JavaScript, PHP and MySQL

## How to run it on your computer
1.Install XAMPP, then start Apache and MySQL in the XAMPP Control Panel.  
2.Open Git Bash, go to the htdocs folder inside your XAMPP folder, and clone the repo:
git clone https://github.com/Ama-Pokuaa77/NsaanoDwumaLink-Group11.git  
3.Go into the project folder and copy config/config.sample.php to config/config.php.  
4.Open http://localhost/phpmyadmin and create a database named nsaano_dwuma_link.  
5.Open http://localhost/NsaanoDwumaLink-Group11/ in your browser. You should see the heading NsaanoDwumaLink, the PHP version, and the line Database: connected.  


## Setting up login and Accounts
1. After creating the `nsaano_dwuma_link` database, open phpMyAdmin and click the database.  
2. Click the **Import** tab, choose the file `sql/users.sql`, and click **Import**. This creates the `users` table.  
3. Open `http://localhost/NsaanoDwumaLink-Group11/register.php` and create a test customer account and a test worker account.  
4. To make an admin, register a normal account first. Then open the `users` table in phpMyAdmin, edit that row, and change `role` to `admin`. Admin is not on the registration form on purpose, so nobody can sign up as an admin.  
5. Log in at `http://localhost/NsaanoDwumaLink-Group11/login.php`. Each role lands on its own dashboard. If you open a page that belongs to another role, you are sent back to your dashboard with a message.  
6. If you see "Database connection failed", check that MySQL is running in XAMPP and that `DB_PORT` in your `config/config.php` matches your MySQL port.

**Important:** the project folder inside `htdocs` must be named exactly `NsaanoDwumaLink-Group11`. The redirects use `BASE_URL` in `includes/auth.php`, which is set to `/NsaanoDwumaLink-Group11`, so a different folder name will break them.



## Git rules
1.Never push directly to main.  
2.Work on your own branch named feature/your-task.  
3.Merge only through a pull request that a teammate reviews.  
4.Write commit messages that say what changed, and commit at the end of each work session.  
5.Never commit passwords. Only config.sample.php goes on GitHub.  

## Links

1.GitHub: https://github.com/Ama-Pokuaa77/NsaanoDwumaLink-Group11  
2.School server: to be added once deployed  
3.Database owner on the school server: to be added (name only, never the password)  
