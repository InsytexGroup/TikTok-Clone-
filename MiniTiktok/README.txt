MiniTikTok — Instructions

1. Copy the entire project folder into your XAMPP `htdocs` directory:
   e.g., C:\xampp\htdocs\MiniTikTok\

2. Make sure the sub-folder `videos/` exists and is writable.
   On Windows, typically OK. On Linux, you may set `chmod 777 videos/`.

3. Start Apache & MySQL via XAMPP Control Panel.

4. Go to phpMyAdmin and create database + tables:

   CREATE DATABASE minitiktok;
   USE minitiktok;

   -- Users table
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) UNIQUE NOT NULL,
       email VARCHAR(100) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Videos table
   CREATE TABLE videos (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       video_path VARCHAR(255) NOT NULL,
       title VARCHAR(255),
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id)
   );

   -- Comments table
   CREATE TABLE comments (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       video_id INT NOT NULL,
       comment TEXT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (user_id) REFERENCES users(id),
       FOREIGN KEY (video_id) REFERENCES videos(id)
   );

   -- Likes table
   CREATE TABLE likes (
       id INT AUTO_INCREMENT PRIMARY KEY,
       user_id INT NOT NULL,
       video_id INT NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       UNIQUE(user_id, video_id),
       FOREIGN KEY (user_id) REFERENCES users(id),
       FOREIGN KEY (video_id) REFERENCES videos(id)
   );

5. Open browser: http://localhost/MiniTikTok/

6. Register / Login → Upload videos / Like / Comment / View profile.

Enjoy! 🎉
