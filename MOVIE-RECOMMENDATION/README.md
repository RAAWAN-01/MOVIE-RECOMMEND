# Movie Recommendation System

## 🔗 Live Application
**Server URL:** [http://np03cs4a240289.com/MOVIE-RECOMMENDATION](http://np03cs4a240289.com/MOVIE-RECOMMENDATION)  
*(Please replace with your actual student server URL if different)*

## 🔑 Login Credentials

| Role | Username | Password |
|------|----------|----------|
| **Admin** | `admin` | `admin123` |
| **User** | `user` | `user123` |

## 📂 GitHub Repository
**Repository Link:** [https://github.com/yourusername/movie-recommendation](https://github.com/yourusername/movie-recommendation)  
*(Please replace with your actual GitHub repository URL)*

## 🛠 Set Up Instructions for Local Development
1. **Clone the repository** to your local machine.
   ```bash
   git clone <repository_url>
   ```
2. **Move the folder** to your XAMPP `htdocs` directory: `C:\xampp\htdocs\MOVIE-RECOMMENDATION`
3. **Start Apache and MySQL** in XAMPP Control Panel.
4. **Import Database:**
   - Open PHPMyAdmin (`http://localhost/phpmyadmin`).
   - Create a database named `movie_recommendation`.
   - Import the `database.sql` file located in the project root.
5. **Configure Database Connection:**
   - Ensure `assets/config/db.php` has the correct settings for your local environment (defaults provided for XAMPP `root` user with empty password).

## ✨ Features Implemented
- **User Authentication:** Secure Login and Registration system with password hashing.
- **Movie Browsing:** Browse movies by Genre (Action, Comedy, Drama, Sci-Fi, Romance).
- **Search Functionality:** Search for movies by title.
- **Movie Details:** View detailed information including description, rating, release year, and duration.
- **Responsive Design:** Optimized for various screen sizes using modern CSS.
- **Recommendation Engine:** (Describe your specific recommendation logic here, e.g., "Recommendations based on genre and ratings").
- **Admin Panel:** (If applicable) Manage movies and users.

## 🐛 Known Issues/Bugs
- **Poster Availability:** Some movie posters might be missing if not present in the `assets/posters` directory; a fallback image is displayed.
- **Search Precision:** Search currently requires exact keyword matching (if applicable to your implementation).

## 📸 Screenshots

### Home Page
![Home Page](assets/screenshots/home.png)
*(Place your screenshot here)*

### Login Page
![Login Page](assets/screenshots/login.png)
*(Place your screenshot here)*

### Movie Details
![Movie Details](assets/screenshots/details.png)
*(Place your screenshot here)*
