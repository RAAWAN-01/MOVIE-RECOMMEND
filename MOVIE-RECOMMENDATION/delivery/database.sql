-- Movie Recommendation System Database Schema
-- Created for University Full Stack Development Assessment

-- Create database
CREATE DATABASE IF NOT EXISTS movie_recommendation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE movie_recommendation;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS movies;

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Movies table
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    release_year INT NOT NULL,
    rating DECIMAL(3,1) NOT NULL CHECK (rating >= 0 AND rating <= 10),
    description TEXT,
    poster VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_genre (genre),
    INDEX idx_rating (rating),
    INDEX idx_release_year (release_year),
    INDEX idx_title (title),
    FULLTEXT KEY ft_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default users (passwords are hashed with bcrypt)
-- Password for 'admin123' and 'user123'
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$q2uwzarFYs/Dq67Bd7CfVe0eyHo/46ToUSfsWw3sOFCZ48zEQZoz.', 'admin'),
('user', '$2y$10$AR8Or.pptSGi3ls50dCDhejqJ/.zpgY.HdRuiVIg3jfo6T8YjPhm6', 'user');

-- Insert sample movie data (50+ movies across 5 genres)

-- ACTION MOVIES (10)
INSERT INTO movies (title, genre, release_year, rating, description, poster) VALUES
('The Dark Knight', 'Action', 2008, 9.0, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests.', 'The Dark Knight.jpg'),
('Mad Max: Fury Road', 'Action', 2015, 8.1, 'In a post-apocalyptic wasteland, a woman rebels against a tyrannical ruler in search for her homeland with the aid of a group of female prisoners.', 'MAD MAX Fury Road, Pablo Olivera.jpg'),
('John Wick', 'Action', 2014, 7.4, 'An ex-hit-man comes out of retirement to track down the gangsters that killed his dog and took everything from him.', 'John Wick.jpg'),
('Gladiator', 'Action', 2000, 8.5, 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.', 'Gladiator.jpg'),
('Die Hard', 'Action', 1988, 8.2, 'An NYPD officer tries to save his wife and several others taken hostage by German terrorists during a Christmas party at the Nakatomi Plaza.', 'Die Hard.jpg'),
('The Matrix', 'Action', 1999, 8.7, 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.', 'The Matrix.jpg'),
('Inception', 'Action', 2010, 8.8, 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea.', 'INCEPTION.jpg'),
('Casino Royale', 'Action', 2006, 8.0, 'After earning 00 status, James Bond takes on his first mission, which leads him to Le Chiffre, banker to the world\'s terrorists.', 'Casino Royale.jpg'),
('Mission: Impossible - Fallout', 'Action', 2018, 7.7, 'Ethan Hunt and his IMF team must track down stolen plutonium while being hunted by assassins and racing against time.', 'Mission_ Impossible FALLOUT.jpg'),
('The Bourne Identity', 'Action', 2002, 7.9, 'A man is picked up by a fishing boat, bullet-riddled and suffering from amnesia, before racing to elude assassins and attempting to regain his memory.', 'THE BOURNE IDENTITY.jpg'),

-- COMEDY MOVIES (10)
('The Grand Budapest Hotel', 'Comedy', 2014, 8.1, 'A writer encounters the owner of an aging high-class hotel, who tells him of his early years serving as a lobby boy.', 'The Grand Budapest Hotel.jpg'),
('Superbad', 'Comedy', 2007, 7.6, 'Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-soaked party goes awry.', 'Superbad.jpg'),
('The Hangover', 'Comedy', 2009, 7.7, 'Three buddies wake up from a bachelor party in Las Vegas, with no memory of the previous night and the bachelor missing.', 'The Hangover.jpg'),
('Bridesmaids', 'Comedy', 2011, 6.8, 'Competition between the maid of honor and a bridesmaid over who is the bride\'s best friend threatens to upend the life of an out-of-work pastry chef.', 'Bridesmaids.jpg'),
('Groundhog Day', 'Comedy', 1993, 8.0, 'A narcissistic weatherman finds himself trapped in a time loop, reliving the same day over and over again.', 'Groundhog Day.jpg'),
('Dumb and Dumber', 'Comedy', 1994, 7.3, 'After a woman leaves a briefcase at the airport terminal, a dumb limo driver and his dumber friend set out on a hilarious cross-country road trip.', 'Dumb and Dumber.jpg'),
('Step Brothers', 'Comedy', 2008, 6.9, 'Two aimless middle-aged losers still living at home are forced against their will to become roommates when their parents marry.', 'Step Brothers.jpg'),
('Anchorman', 'Comedy', 2004, 7.1, 'Ron Burgundy is San Diego\'s top-rated newsman in the male-dominated broadcasting of the 1970s, but that\'s all about to change.', 'Anchorman.jpg'),
('21 Jump Street', 'Comedy', 2012, 7.2, 'A pair of underachieving cops are sent back to a local high school to blend in and bring down a synthetic drug ring.', '21 Jump Street.jpg'),
('Airplane!', 'Comedy', 1980, 7.7, 'A man afraid to fly must ensure that a plane lands safely after the pilots become sick.', 'Airplane!.jpg'),

-- DRAMA MOVIES (10)
('The Shawshank Redemption', 'Drama', 1994, 9.3, 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', 'The Shawshank Redemption.jpg'),
('Forrest Gump', 'Drama', 1994, 8.8, 'The presidencies of Kennedy and Johnson unfold through the perspective of an Alabama man with an IQ of 75.', 'Forrest Gump.jpg'),
('The Godfather', 'Drama', 1972, 9.2, 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 'The Godfather.jpg'),
('Schindler\'s List', 'Drama', 1993, 9.0, 'In German-occupied Poland during World War II, industrialist Oskar Schindler gradually becomes concerned for his Jewish workforce.', 'Schindler\'s List.jpg'),
('12 Years a Slave', 'Drama', 2013, 8.1, 'In the antebellum United States, Solomon Northup, a free black man, is abducted and sold into slavery.', '12 Years a Slave.jpg'),
('The Green Mile', 'Drama', 1999, 8.6, 'The lives of guards on Death Row are affected by one of their charges: a black man accused of child murder who has a mysterious gift.', 'The Green Mile.jpg'),
('A Beautiful Mind', 'Drama', 2001, 8.2, 'After John Nash accepts secret work in cryptography, his life takes a turn for the worse.', 'A Beautiful Mind.jpg'),
('The Pursuit of Happyness', 'Drama', 2006, 8.0, 'A struggling salesman takes custody of his son as he\'s poised to begin a life-changing professional career.', 'The Pursuit of Happyness.jpg'),
('Good Will Hunting', 'Drama', 1997, 8.3, 'Will Hunting, a janitor at M.I.T., has a gift for mathematics, but needs help from a psychologist to find direction in his life.', 'Good Will Hunting.jpg'),
('The Pianist', 'Drama', 2002, 8.5, 'A Polish Jewish musician struggles to survive the destruction of the Warsaw ghetto of World War II.', 'The Pianist.jpg'),

-- SCI-FI MOVIES (10)
('Interstellar', 'Sci-Fi', 2014, 8.6, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', 'Interstellar.jpg'),
('Blade Runner 2049', 'Sci-Fi', 2017, 8.0, 'A young blade runner\'s discovery of a long-buried secret leads him to track down former blade runner Rick Deckard.', 'Blade Runner 2049.jpg'),
('The Martian', 'Sci-Fi', 2015, 8.0, 'An astronaut becomes stranded on Mars after his team assume him dead, and must rely on his ingenuity to find a way to signal to Earth.', 'The Martian.jpg'),
('Arrival', 'Sci-Fi', 2016, 7.9, 'A linguist works with the military to communicate with alien lifeforms after twelve mysterious spacecraft appear around the world.', 'Arrival.jpg'),
('Ex Machina', 'Sci-Fi', 2014, 7.7, 'A young programmer is selected to participate in a ground-breaking experiment in synthetic intelligence.', 'Ex Machina.jpg'),
('Gravity', 'Sci-Fi', 2013, 7.7, 'Two astronauts work together to survive after an accident leaves them stranded in space.', 'Gravity.jpg'),
('2001: A Space Odyssey', 'Sci-Fi', 1968, 8.3, 'After discovering a mysterious artifact buried beneath the Lunar surface, mankind sets off on a quest to find its origins.', 'A Space Odyssey.jpg'),
('District 9', 'Sci-Fi', 2009, 7.9, 'An extraterrestrial race forced to live in slum-like conditions on Earth suddenly finds a kindred spirit in a government agent.', 'District 9.jpg'),
('Edge of Tomorrow', 'Sci-Fi', 2014, 7.9, 'A soldier fighting aliens gets caught in a time loop of his last day in the battle, though he becomes better skilled along the way.', 'Edge of Tomorrow.jpg'),
('Looper', 'Sci-Fi', 2012, 7.4, 'In 2074, when the mob wants to get rid of someone, the target is sent into the past, where a hired gun awaits.', 'Looper.jpg'),

-- ROMANCE MOVIES (10)
('The Notebook', 'Romance', 2004, 7.8, 'A poor yet passionate young man falls in love with a rich young woman, giving her a sense of freedom, but they are soon separated.', 'The Notebook.jpg'),
('La La Land', 'Romance', 2016, 8.0, 'While navigating their careers in Los Angeles, a pianist and an actress fall in love while attempting to reconcile their aspirations.', 'La La Land.jpg'),
('Titanic', 'Romance', 1997, 7.9, 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.', 'Titanic.jpg'),
('Pride and Prejudice', 'Romance', 2005, 7.8, 'Sparks fly when spirited Elizabeth Bennet meets single, rich, and proud Mr. Darcy, but their initial dislike of each other creates obstacles.', 'Pride and Prejudice.jpg'),
('Eternal Sunshine of the Spotless Mind', 'Romance', 2004, 8.3, 'When their relationship turns sour, a couple undergoes a medical procedure to have each other erased from their memories.', 'Eternal Sunshine of the Spotless Mind.jpg'),
('About Time', 'Romance', 2013, 7.8, 'At the age of 21, Tim discovers he can travel in time and change what happens in his own life. His decision to make his world a better place.', 'About Time.jpg'),
('500 Days of Summer', 'Romance', 2009, 7.6, 'An offbeat romantic comedy about a woman who doesn\'t believe true love exists, and the young man who falls for her.', '500 Days of Summer.jpg'),
('The Fault in Our Stars', 'Romance', 2014, 7.7, 'Two teenage cancer patients begin a life-affirming journey to visit a reclusive author in Amsterdam.', 'The Fault in Our Stars.jpg'),
('Before Sunrise', 'Romance', 1995, 8.1, 'A young man and woman meet on a train in Europe, and wind up spending one evening together in Vienna.', 'Before Sunrise.jpg'),
('Silver Linings Playbook', 'Romance', 2012, 7.7, 'After a stint in a mental institution, former teacher Pat Solitano moves back in with his parents and tries to reconcile with his ex-wife.', 'Silver Linings Playbook.jpg');

-- Verification query
SELECT 'Database setup completed successfully!' AS status;
SELECT COUNT(*) AS total_movies FROM movies;
SELECT COUNT(*) AS total_users FROM users;
