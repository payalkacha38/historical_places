-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 05:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hplaces`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminid` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` enum('Admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminid`, `username`, `password`, `type`) VALUES
(1, 'Payal Kacha', 'Payal@1105', 'Admin'),
(2, 'Parthavi Ramani', 'Parthavi@350', 'Admin'),
(3, 'Lucky Aasodariya', 'Lucky@353', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(255) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(6, 'Beaches'),
(1, 'Historical'),
(5, 'Mountains'),
(3, 'Nature'),
(4, 'Temple'),
(2, 'WildLife');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `placeid` int(255) NOT NULL,
  `pname` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `imgurl` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `category_id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`placeid`, `pname`, `description`, `imgurl`, `location`, `state`, `category_id`) VALUES
(2, 'Golden Temple', 'This is the best place of Amrutsar Punjab .', 'uploads/places/1759305718_img47.jpg', 'Amrutsar', 'Punjab', 4),
(3, 'Spiti Valley', 'Spiti is a cold desert mountain valley, high up in the Himalayas, famous for stark landscapes, monasteries (like Key Monastery, Tabo, Dhankar), and trekking. Recently, it was declared India’s first cold desert biosphere reserve. \r\nThe Times of India\r\n Very high altitudes, remote routes, limited infrastructure. Best in summer (June to September). Plan acclimatization.', 'uploads/places/1759304486_img82.jpg', 'Himachal Pradesh', 'Himachal Pradesh (Trans-Himalayan region)', 2),
(4, 'Jagannath Temple', 'One of the Char Dham pilgrimage sites, the Jagannath Temple is a major Hindu temple dedicated to Lord Jagannath (a form of Krishna). Built in 12th century under the Ganga dynasty, it’s famous for its annual Rath Yatra (chariot festival).\r\n Non-Hindus are generally not allowed inside the inner sanctum, but the temple complex is huge and surroundings are lively and rich in tradition. Best time to visit is outside of monsoon or festival crowd periods.', 'uploads/places/1759305565_img18.jpg', 'Puri, Odisha', 'Puri, Odisha', 4),
(5, 'Konark / Chandrabhaga Beach', 'This beach lies about 3 km east of the famous Sun Temple in Konark. It is also known as Chandrabhaga Beach. The site is historically important, being associated with ancient pilgrimage, and in recent years the beach has been awarded the Blue Flag certification (i.e. meets international standards for cleanliness, safety, and environment) \r\n You can combine a visit to the Sun Temple and explore the beach. The eastern coast offers dramatic sunrises.', 'uploads/places/1759302435_img35.jpg', ' Puri district, Odisha', 'Odisha', 6),
(6, 'Gulmarg ', 'Gulmarg is a hill station renowned for its meadows, pine forests, and ski slopes in winter. The Gulmarg Gondola (cable car) takes you to high viewing points. In summer, wildflowers and walks are appealing.\r\n For snow and skiing, visit in winter. In summer, pleasant weather and lush meadows.', 'uploads/places/1759305431_img80.avif', 'Jammu & Kashmir', 'Baramulla district, Jammu & Kashmir (union territory)', 5),
(7, 'Cherai Beach', 'Cherai is about 25 km from Kochi city, located on Vypin Island. It stretches roughly 10 km, merging backwaters and sea scenery in one view. The waves are generally gentle, making it good for swimming. Dolphin sightings are frequent. \r\nWikipedia\r\nBecause the backwaters are nearby, you might combine a houseboat or backwater tour with your beach time.', 'uploads/places/1759305670_img12.jpg', 'Kerela', 'Vypin Island, near Kochi, Kerala', 6),
(8, 'Sundarbans', 'The Sundarbans is the world’s largest mangrove forest, intersected by many rivers and creeks. It’s home to salt-tolerant mangroves, estuarine ecosystems, diverse birdlife, reptiles, and the Royal Bengal Tiger. It is a UNESCO World Heritage Site.\r\nBoat safaris are the way to explore. Tides influence access. Best months: November to February.', 'uploads/places/1759305850_img105.jpg', 'West Bengal / Bangladesh side, but large portion in India', 'West Bengal ,', 3),
(9, 'Valley of Flowers ', 'A UNESCO World Heritage Site, this alpine valley blooms with a vast variety of wildflowers during the monsoon season (July–August). Surrounded by snow-clad peaks, with the Pushpawati river flowing through, it’s one of India’s most spectacular floral landscapes.\r\n Trekking is required (multi-day). You’ll cross forest, meadows, sometimes snow patches. Permits needed; best visited during flowering season.', 'uploads/places/1759304936_img103.jpg', 'Chamoli District', 'Uttarakhand', 3),
(10, 'Humpy', 'Hampi was the capital of the Vijayanagara Empire in the 14th–16th centuries. Its ruins, scattered over a vast area, include temples, palaces, market streets, water structures, and stone chariots. The landscape of giant boulders, hills, and the Tungabhadra River gives it a striking mix of nature history. It is also a UNESCO World Heritage Site. \r\n Expect to walk a lot; hire a guide or use a map. Sunrise view from Matanga Hill is popular.', 'uploads/places/1759310596_img19.jpg', 'Karnataka', 'Ballari (Bellary) District, Karnataka', 1),
(11, 'Haridwar', 'Haridwar, literally meaning “Gateway to God”, is one of the seven holiest cities in Hinduism. It is a major pilgrimage destination where the sacred river Ganga enters the plains from the mountains. The city is known for its vibrant ghats, spiritual energy, temples, and rituals that attract millions of devotees and tourists every year.', 'uploads/places/1759311179_img107.jpg', 'Banks of River Ganga, at the foothills of the Shivalik range of the Himalayas.', 'Uttarakhand, India', 1),
(12, 'Western Ghats', 'A biodiversity hotspot, the Western Ghats host immense diversity of flora and fauna, varied microclimates, waterfalls, forests and hill stations. Many national parks and reserves are located here (e.g. Silent Valley, Periyar, Munnar, Wayanad).\r\nChoose specific hill stations (e.g. Munnar, Ooty, Kodaikanal) or wildlife reserves (e.g. Bandipur, Silent Valley) as per interest and connectivity.', 'uploads/places/1759311498_img102.jpg', 'Maharashtra, Karnataka, Kerala, Tamil Nadu, Goa', 'Western coast mountains stretching from Gujarat / Maharashtra down to Tamil Nadu / Kerala', 3);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `rating` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `placeid` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `rating`, `comment`, `created_at`, `placeid`) VALUES
(1, 'Priyanshi Gohil', 'piya67@gmail.com', '4', 'This is the very Beautiful Place to delight the religius of sheekhas. very Faithfull , it gives a lot of peace', '2025-10-01', 2),
(5, 'Jinal Mehta', 'jini12@gmail.com', '5', 'best place for visit  , it blooming', '2025-10-01', 5),
(6, 'Rahul Rajput', 'rahul34@gmail.com', '4', 'the god fulfill all the desire , jay jagannath.', '2025-10-01', 4),
(7, 'geeta Mohan', 'geeta12@gmail.com', '5', 'this is one of the best my fav place', '2025-10-01', 9),
(8, 'kumari priya', 'piuaa12@gmail.com', '5', 'heaven of EARTH', '2025-10-01', 12),
(9, 'nisha mori', 'nish12u@gmail.com', '5', 'ths best place for visit in india', '2025-10-01', 8),
(10, 'niharika sonalika', 'niju345@gmail.com', '4', 'i love this place , every year i visit this place , in punjaab', '2025-10-01', 2),
(11, 'NISHTHA', 'nishaa12@gmail.com', '5', 'haridwar is a the gate of the mox', '2025-10-01', 11),
(12, 'niharikaa Patel', 'niha12@gmail.com', '4', 'haridwar is the one of the best places , it gives a peace ,', '2025-10-03', 11);

-- --------------------------------------------------------

--
-- Table structure for table `ticketbook`
--

CREATE TABLE `ticketbook` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `travel_date` date NOT NULL,
  `tour_type` enum('solo','group') NOT NULL,
  `people` int(255) NOT NULL,
  `booking_date` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') NOT NULL,
  `placeid` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticketbook`
--

INSERT INTO `ticketbook` (`id`, `name`, `email`, `phone`, `travel_date`, `tour_type`, `people`, `booking_date`, `status`, `placeid`) VALUES
(1, 'Mohan Patel', 'moh36@gmail.com', '9978546783', '2025-10-10', 'group', 4, '2025-10-01', 'pending', 2),
(2, 'Jinal Mehta', 'jini12@gmail.com', '9987898798', '2025-11-02', 'group', 6, '2025-10-01', 'pending', 8),
(3, 'Rahul Rajput', 'rahul68@gmail.com', '9986656925', '2025-11-03', 'group', 2, '2025-10-01', 'pending', 7),
(4, 'Amit Panchal', 'amit34@gmail.com', '8896789745', '2025-12-21', 'group', 10, '2025-10-01', 'pending', 12),
(5, 'Prinsi Patel', 'pinu34@gmail.com', '8896789789', '2025-11-02', 'group', 19, '2025-10-01', 'pending', 3),
(6, 'Dax Rathod', 'daxu54@gmail.com', '9807867867', '2025-10-26', 'group', 12, '2025-10-01', 'pending', 5),
(7, 'PATANA bIHARI', 'biharilal12@gmail.com', '8976908776', '2025-10-23', 'group', 8, '2025-10-01', 'confirmed', 6),
(8, 'Madhuri shah', 'madhuru12@gmail.com', '8967821458', '2025-10-05', 'group', 10, '2025-10-01', 'confirmed', 9);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userid` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobileno` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` enum('User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userid`, `username`, `email`, `mobileno`, `password`, `usertype`) VALUES
(1, 'Jinal Mehta', 'jini12@gmail.com', '9987898798', 'Jini@1234', 'User'),
(2, 'Priyanshi Gohil', 'piyaa67@gmail.com', '8897890678', 'Piyaa@908', 'User'),
(3, 'Rahul Rajput', 'rahul68@gmail.com', '9980656925', 'Rahul@56', 'User'),
(4, 'Mohan Patel', 'moh436@gmail.com', '9978546783', 'Mohan@541', 'User'),
(5, 'Janvi Dobariya', 'janu@67gmail.com', '7896578976', 'Janu@564', 'User'),
(6, 'Amit Panchal', 'amit34@gmail.com', '8896789764', 'Amit90@0', 'User'),
(7, 'Nisha Moradiya', 'nishu235@gmail.com', '9964560254', 'Nishu@7802', 'User'),
(8, 'Prinsi Patel', 'pinu34@gmail.com', '8895370157', 'Pinu9076@', 'User'),
(9, 'Dax Rathod', 'daxu54@gmail.com', '8967856754', 'Daxu@34p', 'User'),
(10, 'Mitali Sharma', 'mituu12@gmail.com', '9967843687', 'Mituuu@785', 'User'),
(11, 'Aayush Malam ', 'malam12@gmail.com', '9987989076', 'Malam@78', 'User'),
(12, 'Hemali Motivala', 'hemu456@gmail.com', '9985690657', 'Hemali90@', 'User');

-- --------------------------------------------------------

--
-- Table structure for table `vehiclebook`
--

CREATE TABLE `vehiclebook` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `pickup_date` date NOT NULL,
  `dropoff_date` date NOT NULL,
  `vehicle_type` enum('car','bike','van','bus') NOT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `dropoff_location` varchar(255) NOT NULL,
  `passengers` int(255) NOT NULL,
  `instructions` longtext NOT NULL,
  `booking_date` date NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') NOT NULL,
  `placeid` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehiclebook`
--

INSERT INTO `vehiclebook` (`id`, `name`, `email`, `phone`, `pickup_date`, `dropoff_date`, `vehicle_type`, `pickup_location`, `dropoff_location`, `passengers`, `instructions`, `booking_date`, `status`, `placeid`) VALUES
(1, 'Priyanshi Gohil', 'piyaa@67gmail.com', '8897890678', '2025-10-10', '2025-10-19', 'van', 'Hotel Lord Mira', 'Hotel Lord Mira', 5, 'AC Coach', '2025-10-01', 'pending', 2),
(2, 'Amit panchal', 'smit34@gmail.com', '88978967856', '2025-10-19', '2025-11-02', 'van', 'hotel kanha', 'hotel kanha', 9, 'NA', '2025-10-01', 'pending', 11),
(3, 'sonu nigam', 'sonuu@32gmail.com', '9978567865', '2025-10-31', '0000-00-00', 'bike', 'hotel mirza', 'hotel mirza', 2, 'NA', '2025-10-01', 'confirmed', 5),
(4, 'pooja bhatt', 'pooja12@gmail.com', '9987908767', '2025-10-14', '2025-10-23', 'bus', 'Taaj Hotel', 'Taaj Hotel', 30, 'AC Coach Bus', '2025-10-01', 'confirmed', 11),
(5, 'nirma shah', 'niru12@gmail.com', '8907689312', '2025-10-03', '2025-10-10', 'car', 'Kalupur', 'Railway Station', 5, 'NA', '2025-10-01', 'confirmed', 10),
(6, 'Lakhhanshingh', 'lakkhuu@gmail.com', '997575609', '2025-10-23', '2025-10-30', 'bus', 'Hotel Sarsana', 'Hotel mira', 8, 'NA', '2025-10-01', 'pending', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminid`),
  ADD UNIQUE KEY `username` (`username`,`password`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`placeid`),
  ADD UNIQUE KEY `pname` (`pname`,`description`) USING HASH,
  ADD KEY `places_ibfk_1` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `placeid` (`placeid`);

--
-- Indexes for table `ticketbook`
--
ALTER TABLE `ticketbook`
  ADD PRIMARY KEY (`id`),
  ADD KEY `placeid` (`placeid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `username` (`username`,`email`,`mobileno`);

--
-- Indexes for table `vehiclebook`
--
ALTER TABLE `vehiclebook`
  ADD PRIMARY KEY (`id`),
  ADD KEY `placeid` (`placeid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminid` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `placeid` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `ticketbook`
--
ALTER TABLE `ticketbook`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userid` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `places`
--
ALTER TABLE `places`
  ADD CONSTRAINT `places_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`placeid`) REFERENCES `places` (`placeid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ticketbook`
--
ALTER TABLE `ticketbook`
  ADD CONSTRAINT `ticketbook_ibfk_1` FOREIGN KEY (`placeid`) REFERENCES `places` (`placeid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vehiclebook`
--
ALTER TABLE `vehiclebook`
  ADD CONSTRAINT `vehiclebook_ibfk_1` FOREIGN KEY (`placeid`) REFERENCES `places` (`placeid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
